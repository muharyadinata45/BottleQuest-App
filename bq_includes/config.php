<?php
// Konfigurasi BottleQuest
define('DB_HOST', 'gateway01.ap-northeast-1.prod.aws.tidbcloud.com');
define('DB_PORT', '4000');
define('DB_NAME', 'bq_bottlequest');
define('DB_USER', '3i2MpA3ZxLiDsYg.root');
define('DB_PASS', 'zLqXeulBys6bt7eW');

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
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/cert.pem',
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Silakan coba lagi nanti.');
}

require_once __DIR__ . '/functions.php';
