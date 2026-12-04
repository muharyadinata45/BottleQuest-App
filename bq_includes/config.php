<?php
// Konfigurasi BottleQuest
define('DB_HOST', 'localhost');
define('DB_NAME', 'bq_bottlequest');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'BottleQuest');
define('REWARD_TARGET', 5000);

// Deteksi otomatis base URL (mis. /bottlequest)
$__root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$__doc  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', ($__doc && strpos($__root, $__doc) === 0) ? substr($__root, strlen($__doc)) : '');

if (session_status() === PHP_SESSION_NONE) {
    session_name('bq_session');
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan database sudah diimpor dan config.php benar.');
}

require_once __DIR__ . '/functions.php';
