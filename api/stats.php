<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
require_login_json();

// 1. Ambil Scope Desa Default User
$like = scope_desa();

// PERBAIKAN DUKUNGAN ADMIN PUSAT: 
// Jika yang login Admin Pusat (scope_desa() bernilai '%') dan memilih filter desa tertentu dari dropdown
$reqDesa = $_GET['kode_desa'] ?? '';
if ($reqDesa !== '') {
    $like = $reqDesa;
}

// 2. AUTO-CLEAN: Hapus log yang usianya lebih dari 7 hari
$conn->query("DELETE FROM sync_logs WHERE waktu_sync < (NOW() - INTERVAL 7 DAY)");


// 3. QUERY TOTAL PENDUDUK
$st = $conn->prepare('SELECT COUNT(*) c FROM penduduk WHERE kode_desa LIKE ?');
$st->bind_param('s', $like);
$st->execute();
$total = (int)$st->get_result()->fetch_assoc()['c'];


// 4. QUERY STATISTIK (Menghitung berdasarkan Status TERAKHIR dari tiap NIK & Kementerian)
$sql_stats = "SELECT s1.kementerian, s1.status_sync, COUNT(*) AS c
              FROM sync_logs s1
              INNER JOIN (
                  SELECT nik, kementerian, MAX(id) AS max_id 
                  FROM sync_logs 
                  WHERE kode_desa LIKE ? 
                  GROUP BY nik, kementerian
              ) s2 ON s1.id = s2.max_id
              GROUP BY s1.kementerian, s1.status_sync";

$st = $conn->prepare($sql_stats);
$st->bind_param('s', $like);
$st->execute();

$per = [];
foreach (KEMENTERIAN as $k) { $per[$k] = ['Sukses' => 0, 'Pending' => 0, 'Gagal' => 0]; }
$sum = ['Sukses' => 0, 'Pending' => 0, 'Gagal' => 0];

foreach ($st->get_result() as $r) {
    $per[$r['kementerian']][$r['status_sync']] = (int)$r['c'];
    $sum[$r['status_sync']] += (int)$r['c'];
}


// 5. QUERY LOGS DENGAN PENCARIAN & FILTER (FIX: Memuat kode_desa agar badge UI presisi)
$searchNik = $_GET['nik'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Tambahkan `kode_desa` pada SELECT agar JavaScript tahu asal desa tiap transaksi log
$sqlLogs = 'SELECT kode_desa, nik, kementerian, sumber_data, status_http, status_sync, waktu_sync 
            FROM sync_logs 
            WHERE kode_desa LIKE ?';
$params = [$like];
$types = 's';

// Tambahkan filter jika user melakukan pencarian NIK
if ($searchNik !== '') {
    $sqlLogs .= ' AND nik LIKE ?';
    $params[] = "%$searchNik%";
    $types .= 's';
}

// Tambahkan filter jika user memilih dropdown status (Sukses/Pending/Gagal)
if ($filterStatus !== '') {
    $sqlLogs .= ' AND status_sync = ?';
    $params[] = $filterStatus;
    $types .= 's';
}

$sqlLogs .= ' ORDER BY id DESC LIMIT 50';

$st = $conn->prepare($sqlLogs);
$st->bind_param($types, ...$params);
$st->execute();
$logs = $st->get_result()->fetch_all(MYSQLI_ASSOC);

json_out(['total' => $total, 'sum' => $sum, 'per' => $per, 'logs' => $logs]);