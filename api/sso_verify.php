<?php
define('NO_SESSION', true);
require_once '../config/database.php';
require_once '../config/helpers.php';

$token = $_GET['token'] ?? '';
$st = $conn->prepare('SELECT s.kementerian,s.expired_at,u.username,u.nama_operator,u.role,u.kode_desa
    FROM sso_sessions s JOIN users u ON u.id=s.user_id WHERE s.token=? AND s.expired_at > NOW()');
$st->bind_param('s', $token);
$st->execute();
$r = $st->get_result()->fetch_assoc();
if (!$r) { json_out(['status' => 401, 'message' => 'Token SSO tidak valid atau kedaluwarsa'], 401); }
json_out(['status' => 200, 'valid' => true] + $r);
