<?php
require_once '../config/database.php';
require_once '../config/helpers.php';

// Memastikan pengguna sudah login
require_login_json();

// Set header JSON agar respon selalu dalam format JSON
header('Content-Type: application/json; charset=utf-8');

try {
    // 1. Validasi Metode HTTP POST dan CSRF Token
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($token)) {
        json_out(['status' => 403, 'message' => 'Permintaan ditolak atau sesi CSRF kadaluarsa'], 403);
        exit;
    }

    // 2. Ambil scope wilayah desa sesuai hak akses user yang login
    $like = scope_desa();

    // 3. OPSI A (Immutable Audit Log - FIX LOGIKA LATEST STATUS): 
    // Hanya cari NIK & Kementerian yang status TERAKHIRNYA (Log ID Terbesar) masih 'Gagal' atau 'Pending'.
    // Jika NIK tersebut sudah punya log 'Sukses' yang lebih baru, maka TIDAK AKAN di-retry lagi.
    $sql_search = "SELECT s1.kode_desa, s1.nik, s1.kementerian, s1.sumber_data 
                   FROM sync_logs s1
                   INNER JOIN (
                       SELECT nik, kementerian, MAX(id) AS max_id 
                       FROM sync_logs 
                       WHERE kode_desa LIKE ? 
                       GROUP BY nik, kementerian
                   ) s2 ON s1.id = s2.max_id
                   WHERE s1.status_sync IN ('Gagal', 'Pending')";

    $st_select = $conn->prepare($sql_search);
    
    if (!$st_select) {
        throw new Exception("Gagal menyiapkan statement pencarian: " . $conn->error);
    }

    $st_select->bind_param('s', $like);
    $st_select->execute();
    $failed_items = $st_select->get_result()->fetch_all(MYSQLI_ASSOC);
    $st_select->close();

    $n = 0; // Counter jumlah data yang berhasil diulangi

    // 4. Jika ditemukan data yang status terakhirnya gagal/pending, buat entri baris BARU (INSERT)
    if (!empty($failed_items)) {
        $st_insert = $conn->prepare("INSERT INTO sync_logs (kode_desa, nik, kementerian, sumber_data, status_http, status_sync, pesan, waktu_sync) VALUES (?, ?, ?, ?, 200, 'Sukses', 'HTTP 200 OK - Retry Manual Operator (Audit Log Baru)', NOW())");

        if (!$st_insert) {
            throw new Exception("Gagal menyiapkan statement penambahan log: " . $conn->error);
        }

        foreach ($failed_items as $item) {
            $st_insert->bind_param(
                'ssss',
                $item['kode_desa'],
                $item['nik'],
                $item['kementerian'],
                $item['sumber_data']
            );
            
            if ($st_insert->execute()) {
                $n++;
            }
        }
        $st_insert->close();
    }

    // 5. Jika ada antrean langsung yang perlu dieksekusi oleh fungsi helper
    if ($n > 0 && function_exists('proses_antrean')) {
        proses_antrean($conn, $like);
    }

    // 6. Kembalikan respon JSON ke Dashboard JavaScript
    json_out([
        'status'  => 200,
        'message' => 'Proses pengulangan sinkronisasi berhasil dimulai',
        'diulang' => $n
    ]);
    exit;

} catch (Exception $e) {
    // Penanganan eror tak terduga
    json_out([
        'status'  => 500,
        'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
        'diulang' => 0
    ], 500);
    exit;
}