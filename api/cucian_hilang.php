<?php
// api/cucian_hilang.php - Proses 5.0: Kelola Cucian Tanpa Pemilik (D4)
// + Endpoint Publik Tersamar & Pengajuan Klaim 2-Lapis untuk Pelanggan (Proses 4.0)
require_once __DIR__ . '/../config.php';

$pdo = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];

// Pastikan kolom klaim tersedia di tabel D4 (aman untuk database lama tanpa re-import)
function ensureClaimColumns($pdo) {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    $stmt = $pdo->query("SHOW COLUMNS FROM cucian_tanpa_pemilik LIKE 'klaim_ciri'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE cucian_tanpa_pemilik
            ADD COLUMN klaim_nama VARCHAR(100) DEFAULT NULL,
            ADD COLUMN klaim_no_hp VARCHAR(25) DEFAULT NULL,
            ADD COLUMN klaim_no_pesanan VARCHAR(50) DEFAULT NULL,
            ADD COLUMN klaim_ciri TEXT DEFAULT NULL,
            ADD COLUMN klaim_waktu DATETIME DEFAULT NULL");
    }
}
ensureClaimColumns($pdo);

// Helper menyamarkan deskripsi barang untuk tampilan publik (hanya 2 huruf awal per kata)
function maskLostItemHint($text) {
    $words = preg_split('/\s+/', trim((string)$text));
    $masked = [];
    // Batasi maksimal 6 kata pertama agar detail panjang tidak bocor
    $slice = array_slice($words, 0, 6);
    foreach ($slice as $idx => $w) {
        $clean = preg_replace('/[^\p{L}\p{N}]/u', '', $w);
        $len = mb_strlen($clean, 'UTF-8');
        if ($idx === 0 && $len >= 3) {
            // Kata pertama (biasanya jenis barang, misal "Sajadah") tampil 3 huruf awal
            $masked[] = mb_substr($clean, 0, 3, 'UTF-8') . str_repeat('*', max(2, $len - 3));
        } elseif ($len <= 2) {
            $masked[] = mb_substr($clean, 0, 1, 'UTF-8') . '*';
        } else {
            $masked[] = mb_substr($clean, 0, 2, 'UTF-8') . str_repeat('*', $len - 2);
        }
    }
    if (count($words) > 6) {
        $masked[] = '...';
    }
    return implode(' ', $masked);
}

// --------------------------------------------------------------------
// A. ENDPOINT PUBLIK (TANPA LOGIN): INFO BARANG TERTINGGAL TERSAMAR
// --------------------------------------------------------------------
if ($method === 'GET' && isset($_GET['public']) && $_GET['public'] == '1') {
    $stmt = $pdo->query("SELECT id, deskripsi_barang, waktu_ditemukan, klaim_waktu FROM cucian_tanpa_pemilik WHERE status = 'Ditemukan' ORDER BY id DESC");
    $rows = $stmt->fetchAll();

    $publicItems = [];
    foreach ($rows as $r) {
        $publicItems[] = [
            'id'              => (int)$r['id'],
            'petunjuk_umum'   => maskLostItemHint($r['deskripsi_barang']),
            'waktu_ditemukan' => date('d M Y', strtotime($r['waktu_ditemukan'])),
            'sedang_diklaim'  => !empty($r['klaim_waktu'])
        ];
    }

    sendJsonResponse([
        'success' => true,
        'total'   => count($publicItems),
        'data'    => $publicItems
    ]);
}

// --------------------------------------------------------------------
// B. ENDPOINT PUBLIK (TANPA LOGIN): AJUKAN KLAIM 2-LAPIS
// --------------------------------------------------------------------
if ($method === 'POST') {
    $rawInput = file_get_contents('php://input');
    $jsonInput = json_decode($rawInput, true);
    $action = $_POST['action'] ?? ($jsonInput['action'] ?? ($_GET['action'] ?? 'tambah'));

    if ($action === 'klaim') {
        $data = is_array($jsonInput) ? $jsonInput : $_POST;
        $id        = isset($data['id']) ? (int)$data['id'] : 0;
        $noHp      = trim($data['no_hp'] ?? '');
        $noPesanan = trim($data['no_pesanan'] ?? '');
        $ciriKlaim = trim($data['ciri_klaim'] ?? '');

        if ($id <= 0 || empty($noHp) || empty($ciriKlaim)) {
            sendJsonResponse([
                'success' => false,
                'message' => 'Nomor HP dan ciri khusus barang wajib diisi untuk validasi kepemilikan.'
            ], 400);
        }

        if (mb_strlen($ciriKlaim, 'UTF-8') < 5) {
            sendJsonResponse([
                'success' => false,
                'message' => 'Tuliskan ciri barang lebih lengkap (minimal 5 karakter, misal warna/merek/ukuran).'
            ], 400);
        }

        // Cek apakah barang D4 ada dan masih berstatus Ditemukan
        $stmtItem = $pdo->prepare("SELECT id, status FROM cucian_tanpa_pemilik WHERE id = ? LIMIT 1");
        $stmtItem->execute([$id]);
        $itemD4 = $stmtItem->fetch();

        if (!$itemD4 || $itemD4['status'] !== 'Ditemukan') {
            sendJsonResponse([
                'success' => false,
                'message' => 'Barang tidak ditemukan atau sudah diserahkan ke pemiliknya.'
            ], 404);
        }

        // Lapis 1: Verifikasi ke D1 Pelanggan & D2 Pesanan bahwa pengklaim benar pelanggan asli
        $cleanHp = preg_replace('/[^0-9]/', '', $noHp);
        $sqlCust = "SELECT c.id, c.nama, c.no_hp, p.no_pesanan
                    FROM pelanggan c
                    JOIN pesanan p ON p.pelanggan_id = c.id
                    WHERE (c.no_hp = :no_hp OR REPLACE(REPLACE(c.no_hp, '-', ''), ' ', '') = :clean_hp)";
        $params = [':no_hp' => $noHp, ':clean_hp' => $cleanHp];

        if (!empty($noPesanan)) {
            $sqlCust .= " AND p.no_pesanan = :no_pesanan";
            $params[':no_pesanan'] = $noPesanan;
        }
        $sqlCust .= " ORDER BY p.id DESC LIMIT 1";

        $stmtCust = $pdo->prepare($sqlCust);
        $stmtCust->execute($params);
        $custOrder = $stmtCust->fetch();

        if (!$custOrder) {
            sendJsonResponse([
                'success' => false,
                'message' => !empty($noPesanan)
                    ? 'Nomor HP dan Nomor Pesanan tidak cocok dengan riwayat pelanggan Raisya Laundry.'
                    : 'Nomor HP tidak terdaftar dalam riwayat pelanggan Raisya Laundry.'
            ], 403);
        }

        // Simpan pengajuan klaim ke D4 untuk diverifikasi Pemilik dengan foto & barang fisik
        $klaimWaktu = date('Y-m-d H:i:s');
        $usedOrderNo = !empty($noPesanan) ? $custOrder['no_pesanan'] : ($custOrder['no_pesanan'] . ' (Terakhir)');

        $stmtUpd = $pdo->prepare("UPDATE cucian_tanpa_pemilik
                                  SET klaim_nama = ?, klaim_no_hp = ?, klaim_no_pesanan = ?, klaim_ciri = ?, klaim_waktu = ?
                                  WHERE id = ?");
        $stmtUpd->execute([
            $custOrder['nama'],
            $custOrder['no_hp'],
            $usedOrderNo,
            $ciriKlaim,
            $klaimWaktu,
            $id
        ]);

        $waText = "Halo Raisya Laundry, saya ingin mengklaim barang tertinggal (ID #{$id}).\n"
                . "Nama: {$custOrder['nama']}\n"
                . "No. HP: {$custOrder['no_hp']}\n"
                . "No. Pesanan: {$usedOrderNo}\n"
                . "Ciri Barang: {$ciriKlaim}";
        $waUrl = "https://wa.me/6285770561561?text=" . rawurlencode($waText);

        sendJsonResponse([
            'success' => true,
            'message' => 'Pengajuan klaim berhasil dicatat! Pemilik akan mencocokkan ciri barang Anda dengan foto asli.',
            'data'    => [
                'wa_url'      => $waUrl,
                'klaim_waktu' => $klaimWaktu
            ]
        ]);
    }
}

// --------------------------------------------------------------------
// C. ENDPOINT KHUSUS PEMILIK (WAJIB LOGIN PERAN 'Pemilik')
// --------------------------------------------------------------------
$currentUser = requireRole('Pemilik');

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT id, deskripsi_barang, foto, status, waktu_ditemukan, waktu_diserahkan,
                                klaim_nama, klaim_no_hp, klaim_no_pesanan, klaim_ciri, klaim_waktu
                         FROM cucian_tanpa_pemilik
                         ORDER BY id DESC");
    $items = $stmt->fetchAll();

    sendJsonResponse([
        'success' => true,
        'data'    => $items
    ]);
}

if ($method === 'POST') {
    $action = $_POST['action'] ?? $_GET['action'] ?? 'tambah';

    // 1. Tambah Data Cucian Tanpa Pemilik (Deskripsi + Upload Foto)
    if ($action === 'tambah') {
        $deskripsi = trim($_POST['deskripsi_barang'] ?? '');

        if (empty($deskripsi)) {
            sendJsonResponse([
                'success' => false,
                'message' => 'Deskripsi barang cucian tanpa pemilik wajib diisi.'
            ], 400);
        }

        $fotoNama = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath   = $_FILES['foto']['tmp_name'];
            $fileName      = $_FILES['foto']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($fileExtension, $allowedExtensions)) {
                sendJsonResponse([
                    'success' => false,
                    'message' => 'Format file foto harus berupa JPG, PNG, atau WEBP.'
                ], 400);
            }

            $newFileName = 'cucian_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $fileExtension;
            $destPath = UPLOAD_DIR . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $fotoNama = $newFileName;
            } else {
                sendJsonResponse([
                    'success' => false,
                    'message' => 'Gagal mengunggah foto.'
                ], 500);
            }
        }

        $statusAwal = 'Ditemukan';
        $waktuDitemukan = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO cucian_tanpa_pemilik (deskripsi_barang, foto, status, waktu_ditemukan) VALUES (?, ?, ?, ?)");
        $stmt->execute([$deskripsi, $fotoNama, $statusAwal, $waktuDitemukan]);

        sendJsonResponse([
            'success' => true,
            'message' => 'Data cucian tanpa pemilik berhasil disimpan.',
            'data'    => [
                'id'               => (int)$pdo->lastInsertId(),
                'deskripsi_barang' => $deskripsi,
                'foto'             => $fotoNama,
                'status'           => $statusAwal,
                'waktu_ditemukan'  => $waktuDitemukan
            ]
        ], 201);
    }

    // 2. Ubah Status Cucian (Ditemukan / Diserahkan)
    elseif ($action === 'update_status') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $statusBaru = trim($_POST['status'] ?? '');

        if ($id <= 0 || !in_array($statusBaru, ['Ditemukan', 'Diserahkan'])) {
            sendJsonResponse([
                'success' => false,
                'message' => 'ID atau status tidak valid (Pilihan: Ditemukan / Diserahkan).'
            ], 400);
        }

        $waktuDiserahkan = ($statusBaru === 'Diserahkan') ? date('Y-m-d H:i:s') : null;

        $stmt = $pdo->prepare("UPDATE cucian_tanpa_pemilik SET status = ?, waktu_diserahkan = ? WHERE id = ?");
        $stmt->execute([$statusBaru, $waktuDiserahkan, $id]);

        sendJsonResponse([
            'success' => true,
            'message' => 'Status cucian berhasil diubah menjadi "' . $statusBaru . '".',
            'data'    => [
                'id'               => $id,
                'status'           => $statusBaru,
                'waktu_diserahkan' => $waktuDiserahkan
            ]
        ]);
    }

    // 3. Tolak Klaim Tidak Cocok (Reset Data Klaim)
    elseif ($action === 'tolak_klaim') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            sendJsonResponse(['success' => false, 'message' => 'ID barang tidak valid.'], 400);
        }

        $stmt = $pdo->prepare("UPDATE cucian_tanpa_pemilik
                               SET klaim_nama = NULL, klaim_no_hp = NULL, klaim_no_pesanan = NULL, klaim_ciri = NULL, klaim_waktu = NULL
                               WHERE id = ?");
        $stmt->execute([$id]);

        sendJsonResponse([
            'success' => true,
            'message' => 'Klaim ditolak. Barang kembali tersedia untuk pemilik aslinya.'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Aksi POST tidak valid.'], 400);
    }
}

sendJsonResponse(['success' => false, 'message' => 'Metode HTTP tidak didukung.'], 405);
