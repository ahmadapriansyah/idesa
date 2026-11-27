<?php
require_once '../config/database.php';
require_once '../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_out(['status' => 405, 'message' => 'Gunakan metode POST'], 405); }
require_login_json();
if (!csrf_valid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) { json_out(['status' => 403, 'message' => 'Token CSRF tidak valid'], 403); }
if (is_admin()) { json_out(['status' => 403, 'message' => 'Admin pusat tidak dapat menginput data desa'], 403); }

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { json_out(['status' => 400, 'message' => 'Format JSON tidak valid'], 400); }

$d = [
    'nik' => trim($in['nik'] ?? ''),
    'no_kk' => trim($in['no_kk'] ?? ''),
    'nama_lengkap' => trim($in['nama_lengkap'] ?? ''),
    'jenis_kelamin' => $in['jenis_kelamin'] ?? '',
    'tgl_lahir' => $in['tgl_lahir'] ?? '',
    'pendidikan' => $in['pendidikan'] ?? 'SMA',
    'alamat' => trim($in['alamat'] ?? ''),
];
$sumber = ($in['sumber_data'] ?? '') === 'Excel Bulk' ? 'Excel Bulk' : 'Web Form';

$r = simpan_dan_distribusi($conn, $d, $_SESSION['kode_desa'], $sumber);
if (!$r['ok']) { json_out(['status' => 422, 'message' => $r['message']], 422); }
json_out(['status' => 200] + $r);
