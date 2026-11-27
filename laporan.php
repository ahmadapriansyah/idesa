<?php
$judul = 'Laporan Rekapitulasi Integrasi';
require_once 'includes/header.php';

// Pengecekan RBAC & Scope Desa (Terkunci ke Kalurahan Ngestirejo)
$role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? '';
$isAdminPusat = in_array(strtolower($role), ['admin_pusat', 'admin', 'pusat']);

// Kunci scope wilayah murni ke Kalurahan Ngestirejo, Tanjungsari
$like = '3403142001%';

// 1. Ambil Demografi Gender Penduduk Langsung dari Tabel Penduduk
$st_penduduk = $conn->prepare("
    SELECT 
        COUNT(nik) AS total,
        SUM(CASE WHEN jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS l,
        SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS p
    FROM penduduk
    WHERE kode_desa LIKE ?
");
$st_penduduk->bind_param('s', $like);
$st_penduduk->execute();
$demo = $st_penduduk->get_result()->fetch_assoc();
$st_penduduk->close();

$total_warga = (int)($demo['total'] ?? 0);
$total_l = (int)($demo['l'] ?? 0);
$total_p = (int)($demo['p'] ?? 0);

// 2. Ambil Rekap Sinkronisasi per Kementerian
$rekap_kem = [];
foreach (KEMENTERIAN as $kem) {
    $st_k = $conn->prepare("
        SELECT 
            SUM(CASE WHEN status_sync = 'Sukses' THEN 1 ELSE 0 END) AS sukses,
            SUM(CASE WHEN status_sync = 'Pending' THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status_sync = 'Gagal' THEN 1 ELSE 0 END) AS gagal
        FROM sync_logs
        WHERE kode_desa LIKE ? AND kementerian = ?
    ");
    $st_k->bind_param('ss', $like, $kem);
    $st_k->execute();
    $res = $st_k->get_result()->fetch_assoc();
    $rekap_kem[$kem] = [
        'sukses'  => (int)($res['sukses'] ?? 0),
        'pending' => (int)($res['pending'] ?? 0),
        'gagal'   => (int)($res['gagal'] ?? 0),
    ];
    $st_k->close();
}

// 3. Filter Riwayat Sinkronisasi
$q_nik       = trim($_GET['nik'] ?? '');
$q_kem       = trim($_GET['kementerian'] ?? '');
$q_status    = trim($_GET['status'] ?? '');
$q_tgl_mulai = trim($_GET['tgl_mulai'] ?? '');
$q_tgl_akhir = trim($_GET['tgl_akhir'] ?? '');

$sql = "
    SELECT s.*, p.nama_lengkap, p.padukuhan 
    FROM sync_logs s
    LEFT JOIN penduduk p ON s.nik = p.nik
    WHERE s.kode_desa LIKE ?
";
$params = [$like];
$types   = 's';

if ($q_nik !== '') {
    $sql .= " AND (s.nik LIKE ? OR p.nama_lengkap LIKE ? OR p.padukuhan LIKE ?)";
    $like_nik = "%$q_nik%";
    $params[] = $like_nik;
    $params[] = $like_nik;
    $params[] = $like_nik;
    $types   .= 'sss';
}

if ($q_kem !== '') {
    $sql .= " AND s.kementerian = ?";
    $params[] = $q_kem;
    $types   .= 's';
}

if ($q_status !== '') {
    $sql .= " AND s.status_sync = ?";
    $params[] = $q_status;
    $types   .= 's';
}

if ($q_tgl_mulai !== '') {
    $sql .= " AND DATE(s.waktu_sync) >= ?";
    $params[] = $q_tgl_mulai;
    $types   .= 's';
}

if ($q_tgl_akhir !== '') {
    $sql .= " AND DATE(s.waktu_sync) <= ?";
    $params[] = $q_tgl_akhir;
    $types   .= 's';
}

$sql .= " ORDER BY s.waktu_sync DESC LIMIT 100";

$st_riwayat = $conn->prepare($sql);
if (!empty($params)) {
    $st_riwayat->bind_param($types, ...$params);
}
$st_riwayat->execute();
$riwayat_logs = $st_riwayat->get_result()->fetch_all(MYSQLI_ASSOC);
$st_riwayat->close();

$total_logs_all = count($riwayat_logs);
?>

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header Banner Biru Modern -->
    <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-6 md:p-8 rounded-2xl shadow-lg relative overflow-hidden">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Audit Trail & Rekapitulasi
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold mt-2.5 tracking-tight">Laporan Rekapitulasi Integrasi</h2>
                <p class="text-sm text-blue-100/90 mt-1">Audit log lalu lintas data kependudukan Kalurahan Ngestirejo ke 4 kementerian pusat.</p>
            </div>
            
            <!-- Stat Cards di Banner -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-white/10 backdrop-blur-md p-3.5 rounded-xl border border-white/10 text-center flex flex-col justify-between min-h-[82px]">
                    <span class="text-[10px] uppercase tracking-wider text-blue-200 font-bold whitespace-nowrap block">Total Warga</span>
                    <span class="text-2xl font-black text-white block leading-none my-auto"><?= number_format($total_warga) ?></span>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-3.5 rounded-xl border border-white/10 text-center flex flex-col justify-between min-h-[82px]">
                    <span class="text-[10px] uppercase tracking-wider text-blue-200 font-bold whitespace-nowrap block">Laki-Laki</span>
                    <span class="text-2xl font-black text-blue-200 block leading-none my-auto"><?= number_format($total_l) ?></span>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-3.5 rounded-xl border border-white/10 text-center flex flex-col justify-between min-h-[82px]">
                    <span class="text-[10px] uppercase tracking-wider text-blue-200 font-bold whitespace-nowrap block">Perempuan</span>
                    <span class="text-2xl font-black text-pink-200 block leading-none my-auto"><?= number_format($total_p) ?></span>
                </div>
                <div class="bg-white/10 backdrop-blur-md p-3.5 rounded-xl border border-white/10 text-center flex flex-col justify-between min-h-[82px]">
                    <span class="text-[10px] uppercase tracking-wider text-blue-200 font-bold whitespace-nowrap block">Log Audit</span>
                    <span class="text-2xl font-black text-emerald-300 block leading-none my-auto"><?= number_format($total_logs_all) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Wilayah Kalurahan Ngestirejo (Khusus Admin Pusat) -->
    <?php if ($isAdminPusat): ?>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Cakupan Rekapitulasi Wilayah (Admin Pusat):</span>
            </div>
            <div class="bg-blue-50 border border-blue-200 text-blue-900 text-xs font-extrabold px-4 py-2 rounded-xl flex items-center gap-2 shadow-sm w-full sm:w-auto justify-center">
                <span>Kalurahan Ngestirejo, Tanjungsari (3403142001)</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Rekapitulasi per Kementerian -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-3">
        <h3 class="text-base font-bold text-slate-800">Rekapitulasi Sinkronisasi per Kementerian</h3>
        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-600 font-semibold uppercase border-b border-slate-200">
                    <tr>
                        <th class="p-3">Kementerian</th>
                        <th class="p-3 text-emerald-700">Sukses</th>
                        <th class="p-3 text-amber-700">Pending</th>
                        <th class="p-3 text-rose-700">Gagal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <?php foreach ($rekap_kem as $kem => $stat): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-semibold text-slate-800"><?= e($kem) ?></td>
                            <td class="p-3 text-emerald-600 font-bold"><?= number_format($stat['sukses']) ?></td>
                            <td class="p-3 text-amber-600 font-bold"><?= number_format($stat['pending']) ?></td>
                            <td class="p-3 text-rose-600 font-bold"><?= number_format($stat['gagal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Integrasi Data Kependudukan -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b pb-4">
            <h3 class="text-base font-bold text-slate-800">Riwayat Integrasi Data Kependudukan</h3>
            <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-3.5 py-2 rounded-lg transition-colors flex items-center gap-1.5 w-fit shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Cari NIK / Nama / Padukuhan</label>
                <input type="text" name="nik" value="<?= e($q_nik) ?>" placeholder="NIK / Nama / Padukuhan..." class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Kementerian</label>
                <select name="kementerian" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua Kementerian</option>
                    <?php foreach (KEMENTERIAN as $k): ?>
                        <option value="<?= e($k) ?>" <?= $q_kem === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua Status</option>
                    <option value="Sukses" <?= $q_status === 'Sukses' ? 'selected' : '' ?>>Sukses</option>
                    <option value="Pending" <?= $q_status === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Gagal" <?= $q_status === 'Gagal' ? 'selected' : '' ?>>Gagal</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" value="<?= e($q_tgl_mulai) ?>" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-3 rounded-lg text-xs transition-colors shadow-sm">
                    Terapkan
                </button>
                <a href="laporan.php" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-2 px-3 rounded-lg text-xs transition-colors">
                    Reset
                </a>
            </div>
        </form>

        <!-- Tabel Log Audit -->
        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-600 font-semibold uppercase border-b border-slate-200">
                    <tr>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">NIK</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Padukuhan</th>
                        <th class="p-3">Target</th>
                        <th class="p-3">Sumber</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">HTTP</th>
                        <th class="p-3">Pesan Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <?php if (empty($riwayat_logs)): ?>
                        <tr>
                            <td colspan="9" class="p-6 text-center text-slate-400">Tidak ada riwayat sinkronisasi data yang sesuai dengan filter.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayat_logs as $log): ?>
                            <?php
                                $sumberLabel = match ($log['sumber_data']) {
                                    'Excel Bulk' => 'Upload Excel',
                                    'Web Form'   => 'Input Data',
                                    default      => $log['sumber_data']
                                };
                            ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-3 text-slate-500 whitespace-nowrap"><?= e($log['waktu_sync']) ?></td>
                                <td class="p-3 font-mono font-bold text-slate-800 whitespace-nowrap"><?= e($log['nik']) ?></td>
                                <td class="p-3 text-slate-800 whitespace-nowrap"><?= e($log['nama_lengkap'] ?? '-') ?></td>
                                <td class="p-3 text-slate-600 whitespace-nowrap"><?= e($log['padukuhan'] ?? '-') ?></td>
                                <td class="p-3 font-semibold text-blue-600 whitespace-nowrap"><?= e($log['kementerian']) ?></td>
                                <td class="p-3 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-[11px] inline-block whitespace-nowrap">
                                        <?= e($sumberLabel) ?>
                                    </span>
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    <?php if ($log['status_sync'] === 'Sukses'): ?>
                                        <span class="px-2 py-0.5 rounded font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Sukses</span>
                                    <?php elseif ($log['status_sync'] === 'Pending'): ?>
                                        <span class="px-2 py-0.5 rounded font-bold bg-amber-100 text-amber-700 border border-amber-200">Pending</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded font-bold bg-rose-100 text-rose-700 border border-rose-200">Gagal</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-3 font-mono font-bold"><?= (int)$log['status_http'] ?></td>
                                <td class="p-3 text-slate-500 max-w-xs truncate" title="<?= e($log['pesan']) ?>"><?= e($log['pesan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    header, nav, button, form, .border-b { display: none !important; }
    body { background: white !important; }
    .shadow-lg, .shadow-sm { box-shadow: none !important; }
}
</style>

<?php require_once 'includes/footer.php'; ?>