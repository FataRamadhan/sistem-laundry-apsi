<?php
// config.php - Konfigurasi Database & Helper Sistem Laundry APSI

// Set zona waktu ke WIB (Asia/Jakarta) agar konsisten di hosting maupun lokal
date_default_timezone_set('Asia/Jakarta');

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Loader file .env ringan tanpa Composer (kompatibel penuh dengan InfinityFree & XAMPP)
function loadEnvFile($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
            continue;
        }
        list($name, $value) = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value);
        // Hapus tanda kutip pembungkus jika ada
        if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
            (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
            $value = substr($value, 1, -1);
        }
        $_ENV[$name] = $value;
        putenv("$name=$value");
    }
}

loadEnvFile(__DIR__ . '/.env');

function envValue($key, $default = '') {
    if (isset($_ENV[$key])) {
        return $_ENV[$key];
    }
    $val = getenv($key);
    return ($val !== false) ? $val : $default;
}

// Deteksi lingkungan: Lokal (XAMPP) vs Hosting (InfinityFree)
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isLocal  = (
    strpos($httpHost, 'localhost') !== false ||
    strpos($httpHost, '127.0.0.1') !== false ||
    php_sapi_name() === 'cli'
);

if ($isLocal) {
    // Konfigurasi Database XAMPP Lokal dari .env
    define('DB_HOST', envValue('LOCAL_DB_HOST', 'localhost'));
    define('DB_NAME', envValue('LOCAL_DB_NAME', 'db_laundry_apsi'));
    define('DB_USER', envValue('LOCAL_DB_USER', 'root'));
    define('DB_PASS', envValue('LOCAL_DB_PASS', ''));
    define('DB_PORT', (int)envValue('LOCAL_DB_PORT', 3306));
} else {
    // Konfigurasi Database Hosting InfinityFree dari .env
    define('DB_HOST', envValue('PROD_DB_HOST'));
    define('DB_NAME', envValue('PROD_DB_NAME'));
    define('DB_USER', envValue('PROD_DB_USER'));
    define('DB_PASS', envValue('PROD_DB_PASS'));
    define('DB_PORT', (int)envValue('PROD_DB_PORT', 3306));
}

// Folder Upload Foto Cucian Tanpa Pemilik (D4) & Pesanan (D2)
define('UPLOAD_DIR', __DIR__ . '/uploads/');
if (!file_exists(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0755, true);
}

// Koneksi PDO
function getDBConnection() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal koneksi ke database: ' . $e->getMessage()
            ]);
            exit;
        }
    }
    return $pdo;
}

// Helper Response JSON
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Helper Mendapatkan User Login Saat Ini (D6)
function getCurrentUser() {
    if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    return null;
}

// Helper Verifikasi Login (Pemilik atau Petugas Operasional)
function requireLogin() {
    $user = getCurrentUser();
    if (!$user) {
        sendJsonResponse([
            'success' => false,
            'message' => 'Akses ditolak. Silakan login terlebih dahulu.'
        ], 401);
    }
    return $user;
}

// Helper Verifikasi Hak Akses Berdasarkan Peran Aktor
function requireRole($allowedRoles = []) {
    $user = requireLogin();
    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }
    if (!in_array($user['peran'], $allowedRoles)) {
        sendJsonResponse([
            'success' => false,
            'message' => 'Akses ditolak. Peran ' . $user['peran'] . ' tidak memiliki wewenang untuk tindakan ini.'
        ], 403);
    }
    return $user;
}

// Helper Sanitasi Input
function cleanInput($data) {
    if (is_array($data)) {
        return array_map('cleanInput', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

// Helper Hitung Estimasi Selesai Pesanan
function hitungEstimasiSelesai($tanggalTitip, $jenisLayanan = '', $lamaPengerjaan = '') {
    $baseTime = strtotime($tanggalTitip ?: date('Y-m-d'));
    if ($baseTime === false) {
        $baseTime = time();
    }
    $combined = strtolower($jenisLayanan . ' ' . $lamaPengerjaan);

    if (strpos($combined, 'ekspress') !== false || strpos($combined, 'express') !== false || strpos($combined, '6 jam') !== false) {
        return date('Y-m-d', $baseTime) . ' (6 Jam)';
    }
    if (strpos($combined, 'kilat') !== false || strpos($combined, '1 hari') !== false || strpos($combined, 'setrika lipat') !== false) {
        return date('Y-m-d', strtotime('+1 day', $baseTime));
    }
    // Default Reguler (2 Hari)
    return date('Y-m-d', strtotime('+2 days', $baseTime));
}
