<?php
define('NO_SESSION', true);
require_once '../config/database.php';
require_once '../config/helpers.php';

$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
if (!$auth && function_exists('apache_request_headers')) {
    $h = array_change_key_case(apache_request_headers(), CASE_LOWER);
    $auth = $h['authorization'] ?? '';
}
if (!hash_equals('Bearer ' . KEMENTERIAN_TOKEN, $auth)) {
    json_out(['status' => 401, 'message' => 'Token kementerian tidak valid'], 401);
}

$map = ['kemendagri' => 'Kemendagri', 'kemensos' => 'Kemensos', 'bps' => 'BPS', 'kemendikbud' => 'Kemendikbud'];
$k = $map[$_GET['k'] ?? ''] ?? null;
$in = json_decode(file_get_contents('php://input'), true);
if (!$k || !is_array($in) || empty($in['nik'])) {
    json_out(['status' => 400, 'message' => 'Permintaan tidak valid'], 400);
}

$json = json_encode($in, JSON_UNESCAPED_UNICODE);
$st = $conn->prepare('INSERT INTO data_kementerian (kementerian,nik,payload) VALUES (?,?,?) ON DUPLICATE KEY UPDATE payload=VALUES(payload), diterima_at=NOW()');
$st->bind_param('sss', $k, $in['nik'], $json);
$st->execute();
json_out(['status' => 200, 'kementerian' => $k, 'message' => 'Data diterima']);
