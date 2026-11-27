<?php
require_once '../config/database.php';
require_once '../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_out(['status' => 405, 'message' => 'Gunakan metode POST'], 405); }

$h = array_change_key_case(function_exists('getallheaders') ? getallheaders() : [], CASE_LOWER);
$key = $h['x-api-key'] ?? '';
$st = $conn->prepare('SELECT kode_desa,sumber FROM connector_keys WHERE api_key=? AND aktif=1');
$st->bind_param('s', $key);
$st->execute();
$kc = $st->get_result()->fetch_assoc();
if (!$kc) { json_out(['status' => 401, 'message' => 'API key konektor tidak valid'], 401); }

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { json_out(['status' => 400, 'message' => 'Format JSON tidak valid'], 400); }

if ($kc['sumber'] === 'OpenSID') {
    $d = [
        'nik' => $in['nik'] ?? '',
        'no_kk' => $in['no_kk'] ?? '',
        'nama_lengkap' => $in['nama'] ?? '',
        'jenis_kelamin' => ((int)($in['sex'] ?? 0)) === 1 ? 'L' : 'P',
        'tgl_lahir' => $in['tanggallahir'] ?? '',
        'pendidikan' => $in['pendidikan_kk'] ?? 'SMA',
        'alamat' => $in['alamat_sekarang'] ?? '',
    ];
} else {
    $d = [
        'nik' => $in['nik'] ?? '',
        'no_kk' => $in['nomor_kk'] ?? '',
        'nama_lengkap' => $in['nama_lengkap'] ?? '',
        'jenis_kelamin' => strtoupper(substr($in['jenis_kelamin'] ?? '', 0, 1)) === 'L' ? 'L' : 'P',
        'tgl_lahir' => $in['tanggal_lahir'] ?? '',
        'pendidikan' => $in['pendidikan'] ?? 'SMA',
        'alamat' => $in['alamat'] ?? '',
    ];
}

$r = simpan_dan_distribusi($conn, $d, $kc['kode_desa'], $kc['sumber']);
if (!$r['ok']) { json_out(['status' => 422, 'message' => $r['message']], 422); }
json_out(['status' => 200] + $r);
