<?php
// api/export.php - Ekspor Data ke CSV (Siap Buka di Google Sheets / Excel)
require_once __DIR__ . '/../config.php';

$currentUser = requireRole('Pemilik');
$pdo = getDBConnection();

$type = $_GET['type'] ?? 'pesanan';
$today = date('Y-m-d');

if ($type === 'pelanggan') {
    $filename = "Raisya_Laundry_Pelanggan_{$today}.csv";
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=\"{$filename}\"");
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // UTF-8 BOM agar karakter terbaca rapi di Google Sheets & Excel
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($output, ['No', 'Nama Pelanggan', 'Nomor HP', 'Alamat', 'Tanggal Terdaftar']);

    $stmt = $pdo->query("SELECT nama, no_hp, alamat, created_at FROM pelanggan ORDER BY id DESC");
    $no = 1;
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $no++,
            $row['nama'],
            "'" . $row['no_hp'], // Prefix agar angka 0 di depan No HP tidak hilang di spreadsheet
            $row['alamat'],
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;
}

// Default: Ekspor Semua Data Pesanan
$filename = "Raisya_Laundry_Pesanan_{$today}.csv";
header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=\"{$filename}\"");
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($output, [
    'No',
    'Nomor Pesanan',
    'Tanggal Masuk',
    'Estimasi Selesai',
    'Nama Pelanggan',
    'Nomor HP',
    'Alamat',
    'Jenis Layanan',
    'Berat (Kg)',
    'Total Pembayaran (Rp)',
    'Status Cucian',
    'Antar-Jemput',
    'Pembaruan Terakhir'
]);

$sql = "SELECT p.no_pesanan, p.tanggal_titip, p.berat, p.jenis_layanan,
               p.lama_pengerjaan, p.total_harga, p.status_pengerjaan, p.waktu_pembaruan,
               c.nama AS nama_pelanggan, c.no_hp, c.alamat,
               aj.status AS status_antar_jemput
        FROM pesanan p
        JOIN pelanggan c ON p.pelanggan_id = c.id
        LEFT JOIN antar_jemput aj ON aj.pesanan_id = p.id
        ORDER BY p.id DESC";

$stmt = $pdo->query($sql);
$no = 1;
while ($row = $stmt->fetch()) {
    $estimasi = hitungEstimasiSelesai($row['tanggal_titip'], $row['jenis_layanan'], $row['lama_pengerjaan']);
    fputcsv($output, [
        $no++,
        $row['no_pesanan'],
        $row['tanggal_titip'],
        $estimasi,
        $row['nama_pelanggan'],
        "'" . $row['no_hp'],
        $row['alamat'],
        $row['jenis_layanan'],
        number_format((float)$row['berat'], 1, '.', ''),
        (int)round((float)$row['total_harga']),
        $row['status_pengerjaan'],
        $row['status_antar_jemput'] ?: '-',
        $row['waktu_pembaruan']
    ]);
}

fclose($output);
exit;
