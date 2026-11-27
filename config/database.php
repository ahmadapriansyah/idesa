<?php
define('BASE_URL', 'http://127.0.0.1/idesa');
define('KEMENTERIAN_TOKEN', 'idesa-gateway-secret-2026');
define('MAX_RETRY', 3);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'db_idesa');
$conn->set_charset('utf8mb4');

if (!defined('NO_SESSION') && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
