<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Africa/Douala');

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '', 2), '/'));

function avadel_base_url() {
    $script = $_SERVER['SCRIPT_NAME'] ?? '/';
    $parts = explode('/', trim($script, '/'));
    array_pop($parts);

    $known = ['admin', 'student', 'public', 'api'];
    $cutAt = null;
    foreach ($parts as $i => $part) {
        if (in_array($part, $known, true)) { $cutAt = $i; break; }
    }
    if ($cutAt !== null) {
        $parts = array_slice($parts, 0, $cutAt);
    }

    $path = '/' . implode('/', $parts);
    $path = rtrim($path, '/');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . $path;
}
define('APP_URL', avadel_base_url());

define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', APP_URL . '/uploads');

define('APP_NAME', 'Avadel');
define('APP_SLOGAN', 'La confiance, certifiée.');
define('APP_CHAIN_NAME', 'AvadelChain');
define('APP_SMART_CONTRACT', '0x742d35Cc6634C0532925a3b844Bc454e4438f44e');
define('APP_NETWORK', 'AvadelChain (réseau de certification distribué)');

define('CHAIN_SECRET_SALT', 'AVADEL-2026-8f3d9c2a1b7e6f4d0c5a9b8e7f1d3c2a');

define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024);
define('ALLOWED_DOC_TYPES', ['pdf']);
define('ALLOWED_IMG_TYPES', ['jpg', 'jpeg', 'png', 'webp']);

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/functions.php';
require_once ROOT_PATH . '/includes/BlockchainSimulator.php';
require_once ROOT_PATH . '/includes/AIPersonalizer.php';
require_once ROOT_PATH . '/includes/CsvImporter.php';
require_once ROOT_PATH . '/includes/auth.php';
