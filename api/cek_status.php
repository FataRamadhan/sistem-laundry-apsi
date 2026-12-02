<?php
// api/cek_status.php - Proses 4.0: Lihat Status Pesanan (Pelanggan - Publik Tanpa Login)
// Mendukung pencarian cukup dengan Nomor HP (tampil semua riwayat, terbaru di atas, data sensitif disamarkan)
// serta verifikasi opsional Nomor Pesanan untuk membuka detail lengkap.
require_once __DIR__ . '/../config.php';

$pdo = getDBConnection();

$noHp      = trim($_REQUEST['no_hp'] ?? '');
$noPesanan = trim($_REQUEST['no_pesanan'] ?? '');

if (empty($noHp)) {
    sendJsonResponse([
        'success' => false,
        'message' => 'Nomor HP wajib diisi.'
    ], 400);
}

// Format nomor HP agar perbandingan fleksibel (menghilangkan spasi dan tanda minus)
$cleanHp = preg_replace('/[^0-9]/', '', $noHp);

// Helper menyamarkan teks (misal Nama & Alamat) agar tetap bisa dikira-kira pelanggan
function maskWords($text, $keepStart = 2) {
    $words = preg_split('/\s+/', trim((string)$text));
    $masked = [];
    foreach ($words as $w) {
        $len = mb_strlen($w, 'UTF-8');
        if ($len <= $keepStart) {
            $masked[] = mb_substr($w, 0, 1, 'UTF-8') . str_repeat('*', max(1, $len - 1));
        } else {
            $masked[] = mb_substr($w, 0, $keepStart, 'UTF-8') . str_repeat('*', $len - $keepStart);
        }
    }
    return implode(' ', $masked);
}

// Helper menyamarkan Nomor Pesanan (contoh: LND-20261120-001 -> LND-••••••••-001)
function maskOrderNumber($no) {
    $len = strlen($no);
    if ($len <= 6) {
        return substr($no, 0, 2) . str_repeat('•', max(2, $len - 2));
    }
    return substr($no, 0, 4) . str_repeat('•', $len - 7) . substr($no, -3);
}

// Ambil seluruh pesanan milik Nomor HP tersebut dari D1 & D2, diurutkan TERBARU di paling atas
$sql = "SELECT p.*,
               c.nama AS nama_pelanggan, c.no_hp, c.alamat AS alamat_pelanggan
        FROM pesanan p
        JOIN pelanggan c ON p.pelanggan_id = c.id
        WHERE (c.no_hp = :no_hp OR REPLACE(REPLACE(c.no_hp, '-', ''), ' ', '') = :clean_hp)
        ORDER BY p.tanggal_titip DESC, p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':no_hp'    => $noHp,
    ':clean_hp' => $cleanHp
]);

$rows = $stmt->fetchAll();

// Bila tidak ada data cocok, kirimkan pesan baku sesuai DFD: "Data tidak tersedia"
if (empty($rows)) {
    sendJsonResponse([
        'success' => false,
        'message' => 'Data tidak tersedia'
    ], 404);
}

// Jika pelanggan memasukkan no_pesanan untuk membuka detail, cek apakah cocok dengan salah satu pesanannya
$hasVerifiedMatch = false;
$orders = [];

foreach ($rows as $row) {
    $isVerified = (!empty($noPesanan) && strcasecmp($row['no_pesanan'], $noPesanan) === 0);
    if ($isVerified) {
        $hasVerifiedMatch = true;
    }

    // Ambil D5: Status Antar-Jemput (jika ada)
    $stmtD5 = $pdo->prepare("SELECT jenis_layanan, alamat, berat_cucian, status, waktu_pembaruan FROM antar_jemput WHERE pesanan_id = ? LIMIT 1");
    $stmtD5->execute([$row['id']]);
    $antarJemput = $stmtD5->fetch() ?: null;

    // Ambil D7: Riwayat Perubahan Status untuk Timeline
    $stmtD7 = $pdo->prepare("SELECT status, waktu_pembaruan FROM riwayat_status WHERE pesanan_id = ? ORDER BY id ASC");
    $stmtD7->execute([$row['id']]);
    $riwayatStatus = $stmtD7->fetchAll();

    $estimasiSelesai = hitungEstimasiSelesai($row['tanggal_titip'], $row['jenis_layanan'], $row['lama_pengerjaan']);

    if ($isVerified) {
        // Mode Terverifikasi: tampilkan seluruh detail lengkap tanpa penyamaran
        $stmtD3 = $pdo->prepare("SELECT jenis, jumlah, ciri_barang FROM rincian_item WHERE pesanan_id = ?");
        $stmtD3->execute([$row['id']]);
        $rincianItem = $stmtD3->fetchAll();

        $orders[] = [
            'id'                => (int)$row['id'],
            'is_verified'       => true,
            'no_pesanan'        => $row['no_pesanan'],
            'no_pesanan_tampil' => $row['no_pesanan'],
            'nama_pelanggan'    => $row['nama_pelanggan'],
            'alamat_pelanggan'  => $row['alamat_pelanggan'],
            'tanggal_titip'     => $row['tanggal_titip'],
            'berat'             => $row['berat'],
            'jenis_layanan'     => $row['jenis_layanan'],
            'lama_pengerjaan'   => $row['lama_pengerjaan'],
            'estimasi_selesai'  => $estimasiSelesai,
            'total_harga'       => $row['total_harga'],
            'foto'              => $row['foto'] ?? null,
            'status_pengerjaan' => $row['status_pengerjaan'],
            'waktu_pembaruan'   => $row['waktu_pembaruan'],
            'rincian_item'      => $rincianItem,
            'antar_jemput'      => $antarJemput,
            'riwayat_status'    => $riwayatStatus
        ];
    } else {
        // Mode Publik (Hanya No. HP): samarkan data sensitif namun tetap bisa dikira-kira pelanggan
        if ($antarJemput) {
            $antarJemput['alamat'] = maskWords($antarJemput['alamat'], 3);
        }

        $orders[] = [
            'id'                => (int)$row['id'],
            'is_verified'       => false,
            'no_pesanan'        => null,
            'no_pesanan_tampil' => maskOrderNumber($row['no_pesanan']),
            'nama_pelanggan'    => maskWords($row['nama_pelanggan'], 2),
            'alamat_pelanggan'  => maskWords($row['alamat_pelanggan'], 3),
            'tanggal_titip'     => $row['tanggal_titip'],
            'berat'             => $row['berat'],
            'jenis_layanan'     => $row['jenis_layanan'],
            'lama_pengerjaan'   => $row['lama_pengerjaan'],
            'estimasi_selesai'  => $estimasiSelesai,
            'total_harga'       => null,
            'foto'              => null,
            'status_pengerjaan' => $row['status_pengerjaan'],
            'waktu_pembaruan'   => $row['waktu_pembaruan'],
            'rincian_item'      => [],
            'antar_jemput'      => $antarJemput,
            'riwayat_status'    => $riwayatStatus
        ];
    }
}

// Jika pelanggan mengirim no_pesanan tapi tidak ada yang cocok di antara pesanannya
if (!empty($noPesanan) && !$hasVerifiedMatch) {
    sendJsonResponse([
        'success' => false,
        'message' => 'Nomor Pesanan tidak cocok dengan Nomor HP tersebut.'
    ], 404);
}

sendJsonResponse([
    'success' => true,
    'message' => 'Riwayat pesanan ditemukan.',
    'total'   => count($orders),
    'data'    => $orders
]);
