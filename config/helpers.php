<?php
const KEMENTERIAN = ['Kemendagri', 'Kemensos', 'BPS', 'Kemendikbud'];
const PENDIDIKAN = ['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function csrf_token() {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}

function csrf_valid($token) {
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }

function require_login() {
    if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
}

function require_login_json() {
    if (empty($_SESSION['user_id'])) { json_out(['status' => 401, 'message' => 'Sesi berakhir'], 401); }
}

function scope_desa() { return is_admin() ? '%' : ($_SESSION['kode_desa'] ?? ''); }

function json_out($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function validasi_penduduk(array $d) {
    if (!preg_match('/^\d{16}$/', $d['nik'] ?? '')) return 'NIK harus 16 digit angka';
    if (!preg_match('/^\d{16}$/', $d['no_kk'] ?? '')) return 'No KK harus 16 digit angka';
    if (trim($d['nama_lengkap'] ?? '') === '') return 'Nama lengkap wajib diisi';
    if (!in_array($d['jenis_kelamin'] ?? '', ['L', 'P'], true)) return 'Jenis kelamin harus L atau P';
    $t = DateTime::createFromFormat('Y-m-d', $d['tgl_lahir'] ?? '');
    if (!$t || $t->format('Y-m-d') !== $d['tgl_lahir'] || $t > new DateTime()) return 'Tanggal lahir tidak valid (format YYYY-MM-DD)';
    if (!in_array($d['pendidikan'] ?? '', PENDIDIKAN, true)) return 'Pendidikan tidak dikenal';
    if (trim($d['alamat'] ?? '') === '') return 'Alamat wajib diisi';
    return '';
}

function map_payload($kementerian, array $d, $kode_desa) {
    switch ($kementerian) {
        case 'Kemendagri':
            return ['nik' => $d['nik'], 'no_kk' => $d['no_kk'], 'nama_lengkap' => $d['nama_lengkap'], 'alamat' => $d['alamat'], 'kode_desa' => $kode_desa];
        case 'Kemensos':
            return ['nik' => $d['nik'], 'nama' => $d['nama_lengkap'], 'id_dtks_ref' => 'DTKS-' . substr($d['nik'], -6), 'kode_desa' => $kode_desa];
        case 'BPS':
            return ['nik' => $d['nik'], 'jenis_kelamin' => $d['jenis_kelamin'], 'tanggal_lahir' => $d['tgl_lahir'], 'wilayah' => $kode_desa];
        default:
            return ['nik' => $d['nik'], 'nama' => $d['nama_lengkap'], 'jenjang_pendidikan' => $d['pendidikan']];
    }
}

function simpan_dan_distribusi(mysqli $conn, array $d, $kode_desa, $sumber) {
    $err = validasi_penduduk($d);
    if ($err) return ['ok' => false, 'message' => $err];

    $st = $conn->prepare('INSERT INTO penduduk (nik,no_kk,nama_lengkap,jenis_kelamin,tgl_lahir,pendidikan,alamat,kode_desa) VALUES (?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE no_kk=VALUES(no_kk), nama_lengkap=VALUES(nama_lengkap), jenis_kelamin=VALUES(jenis_kelamin), tgl_lahir=VALUES(tgl_lahir), pendidikan=VALUES(pendidikan), alamat=VALUES(alamat)');
    $st->bind_param('ssssssss', $d['nik'], $d['no_kk'], $d['nama_lengkap'], $d['jenis_kelamin'], $d['tgl_lahir'], $d['pendidikan'], $d['alamat'], $kode_desa);
    $st->execute();

    $ids = [];
    $ins = $conn->prepare("INSERT INTO sync_logs (nik,kode_desa,kementerian,status_sync,sumber_data) VALUES (?,?,?,'Pending',?)");
    foreach (KEMENTERIAN as $k) {
        $ins->bind_param('ssss', $d['nik'], $kode_desa, $k, $sumber);
        $ins->execute();
        $ids[] = $conn->insert_id;
    }
    foreach ($ids as $id) { kirim_log($conn, $id); }
    return ['ok' => true, 'message' => 'Data diterima dan didistribusikan ke 4 kementerian', 'nik' => $d['nik'], 'distributed_to' => KEMENTERIAN];
}

function kirim_log(mysqli $conn, $log_id) {
    $st = $conn->prepare('SELECT l.id,l.kementerian,l.retry_count,l.kode_desa,p.* FROM sync_logs l JOIN penduduk p ON p.nik=l.nik WHERE l.id=?');
    $st->bind_param('i', $log_id);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if (!$row) return;

    $payload = map_payload($row['kementerian'], $row, $row['kode_desa']);
    $url = BASE_URL . '/api/mock_kementerian.php?k=' . strtolower($row['kementerian']);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . KEMENTERIAN_TOKEN],
        CURLOPT_TIMEOUT => 8,
    ]);
    $resp = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $cerr = curl_error($ch);
    curl_close($ch);

    if ($resp !== false && $http >= 200 && $http < 300) {
        $status = 'Sukses'; $pesan = 'Diterima kementerian'; $retry = $row['retry_count'];
    } else {
        $retry = $row['retry_count'] + 1;
        $status = $retry >= MAX_RETRY ? 'Gagal' : 'Pending';
        $pesan = substr($cerr ?: 'HTTP ' . $http, 0, 250);
    }
    $up = $conn->prepare('UPDATE sync_logs SET status_http=?, status_sync=?, retry_count=?, pesan=?, waktu_sync=NOW() WHERE id=?');
    $up->bind_param('isisi', $http, $status, $retry, $pesan, $log_id);
    $up->execute();
}

function proses_antrean(mysqli $conn, $like) {
    $st = $conn->prepare("SELECT id FROM sync_logs WHERE status_sync='Pending' AND kode_desa LIKE ? ORDER BY id LIMIT 20");
    $st->bind_param('s', $like);
    $st->execute();
    $ids = array_column($st->get_result()->fetch_all(MYSQLI_ASSOC), 'id');
    foreach ($ids as $id) { kirim_log($conn, $id); }
    return count($ids);
}

function badge_status($s) {
    $c = ['Sukses' => 'bg-emerald-100 text-emerald-800', 'Gagal' => 'bg-red-100 text-red-800', 'Pending' => 'bg-amber-100 text-amber-800'][$s] ?? 'bg-slate-100 text-slate-700';
    return '<span class="px-2 py-1 rounded text-xs font-bold ' . $c . '">' . e($s) . '</span>';
}
