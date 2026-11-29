<?php
// api/dashboard.php - Ringkasan Dashboard untuk Pemilik & Petugas Operasional
require_once __DIR__ . '/../config.php';

$currentUser = requireLogin();
$pdo = getDBConnection();

$today = date('Y-m-d');
$thisMonth = date('Y-m');

// Ringkasan jumlah pesanan berdasarkan status
$stmtCounts = $pdo->query("
    SELECT
        COUNT(*) AS total_pesanan,
        SUM(CASE WHEN tanggal_titip = '$today' THEN 1 ELSE 0 END) AS pesanan_hari_ini,
        SUM(CASE WHEN status_pengerjaan = 'Diterima' THEN 1 ELSE 0 END) AS perlu_dicuci,
        SUM(CASE WHEN status_pengerjaan IN ('Dicuci', 'Disetrika') THEN 1 ELSE 0 END) AS sedang_diproses,
        SUM(CASE WHEN status_pengerjaan = 'Siap Diambil/Diantar' THEN 1 ELSE 0 END) AS siap_diambil,
        SUM(CASE WHEN status_pengerjaan = 'Selesai' THEN 1 ELSE 0 END) AS selesai_total
    FROM pesanan
");
$counts = $stmtCounts->fetch() ?: [];

// Jumlah antar-jemput aktif
$stmtAJ = $pdo->query("SELECT COUNT(*) AS aktif FROM antar_jemput WHERE status != 'Selesai'");
$ajAktif = (int)($stmtAJ->fetch()['aktif'] ?? 0);

// Ringkasan omzet (Khusus Pemilik)
$pendapatanHariIni = 0;
$pendapatanBulanIni = 0;
if ($currentUser['peran'] === 'Pemilik') {
    $stmtRevDay = $pdo->prepare("SELECT COALESCE(SUM(total_harga), 0) AS total FROM pesanan WHERE tanggal_titip = ?");
    $stmtRevDay->execute([$today]);
    $pendapatanHariIni = (float)$stmtRevDay->fetch()['total'];

    $stmtRevMonth = $pdo->prepare("SELECT COALESCE(SUM(total_harga), 0) AS total FROM pesanan WHERE DATE_FORMAT(tanggal_titip, '%Y-%m') = ?");
    $stmtRevMonth->execute([$thisMonth]);
    $pendapatanBulanIni = (float)$stmtRevMonth->fetch()['total'];
}

// Ambil 3 pesanan aktif terbaru (ringkas, tidak menampilkan semua pesanan)
$stmtRecent = $pdo->query("
    SELECT p.id, p.no_pesanan, p.tanggal_titip, p.jenis_layanan, p.berat, p.total_harga, p.status_pengerjaan,
           c.nama AS nama_pelanggan
    FROM pesanan p
    JOIN pelanggan c ON p.pelanggan_id = c.id
    WHERE p.status_pengerjaan != 'Selesai'
    ORDER BY p.id DESC
    LIMIT 3
");
$recentActive = $stmtRecent->fetchAll();

sendJsonResponse([
    'success' => true,
    'data' => [
        'peran'                => $currentUser['peran'],
        'username'             => $currentUser['username'],
        'total_pesanan'        => (int)($counts['total_pesanan'] ?? 0),
        'pesanan_hari_ini'     => (int)($counts['pesanan_hari_ini'] ?? 0),
        'perlu_dicuci'         => (int)($counts['perlu_dicuci'] ?? 0),
        'sedang_diproses'      => (int)($counts['sedang_diproses'] ?? 0),
        'siap_diambil'         => (int)($counts['siap_diambil'] ?? 0),
        'selesai_total'        => (int)($counts['selesai_total'] ?? 0),
        'antar_jemput_aktif'   => $ajAktif,
        'pendapatan_hari_ini'  => $pendapatanHariIni,
        'pendapatan_bulan_ini' => $pendapatanBulanIni,
        'pesanan_aktif_terbaru'=> $recentActive
    ]
]);
