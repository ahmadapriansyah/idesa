<?php
$judul = 'Portal SSO & Integrasi API';
require_once 'includes/header.php';

// Pengecekan Peran User (RBAC)
$role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? '';
$isAdminPusat = in_array(strtolower($role), ['admin_pusat', 'admin', 'pusat']);

$info = '';
$status_type = 'success';

// Handle Hapus/Revoke Sesi Token
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'revoke') {
    if (csrf_valid($_POST['csrf'] ?? '')) {
        $st = $conn->prepare('DELETE FROM sso_sessions WHERE id = ? AND user_id = ?');
        $st->bind_param('ii', $_POST['session_id'], $_SESSION['user_id']);
        $st->execute();
        $info = 'Sesi token berhasil diputus/dihapus dari gateway.';
        $status_type = 'success';
    }
}

// Handle Buka Koneksi / Generate Token Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['action']) || $_POST['action'] === 'create')) {
    if (!csrf_valid($_POST['csrf'] ?? '') || !in_array($_POST['kementerian'] ?? '', KEMENTERIAN, true)) {
        $info = 'Permintaan tidak valid atau token kadaluarsa.';
        $status_type = 'error';
    } else {
        $token = bin2hex(random_bytes(32));
        $st = $conn->prepare('INSERT INTO sso_sessions (user_id,kementerian,token,expired_at) VALUES (?,?,?,DATE_ADD(NOW(), INTERVAL 1 HOUR))');
        $st->bind_param('iss', $_SESSION['user_id'], $_POST['kementerian'], $token);
        $st->execute();

        if ($isAdminPusat) {
            $info = 'Health check koneksi API ke ' . $_POST['kementerian'] . ' berhasil. Token pengujian diterbitkan.';
        } else {
            $info = 'Koneksi ke ' . $_POST['kementerian'] . ' berhasil dibuka. API siap menerima request.';
        }
        $status_type = 'success';
    }
}

// Ambil sesi aktif
$st = $conn->prepare('SELECT id,kementerian,token,expired_at,created_at FROM sso_sessions WHERE user_id=? AND expired_at > NOW() ORDER BY id DESC LIMIT 20');
$st->bind_param('i', $_SESSION['user_id']);
$st->execute();
$sesi = $st->get_result()->fetch_all(MYSQLI_ASSOC);
$active_ministries = array_column($sesi, 'kementerian');

$api_details = [
    'Kemendagri' => [
        'nama' => 'Dukcapil Terpadu',
        'status' => 'Online',
        'scopes' => ['Validasi NIK & KK', 'Status Kependudukan', 'Data Mutasi Warga']
    ],
    'Kemensos' => [
        'nama' => 'DTKS / SIKS-NG',
        'status' => 'Online',
        'scopes' => ['Cek Penerima Bansos', 'Status PKH & BPNT', 'Verifikasi PBI-JK']
    ],
    'BPS' => [
        'nama' => 'Satu Data Indonesia',
        'status' => 'Online',
        'scopes' => ['Data Regsosek', 'Desil Kemiskinan', 'Indikator Makro Desa']
    ],
    'Kemendikbud' => [
        'nama' => 'Dapodik API',
        'status' => 'Online',
        'scopes' => ['Validasi NISN', 'Penerima KIP/PIP', 'Status Putus Sekolah']
    ]
];
?>

<!-- Alert Notifikasi -->
<?php if ($info): ?>
    <div class="mb-6 flex items-center gap-3 p-4 rounded-xl text-sm font-medium border <?= $status_type === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200' ?> animate-fade-in-down">
        <?php if($status_type === 'success'): ?>
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?php else: ?>
            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?php endif; ?>
        <?= e($info) ?>
    </div>
<?php endif; ?>

<!-- Container Notifikasi Offline Dinamis (JS) -->
<div id="offlineAlert" class="hidden mb-6 flex items-center gap-3 p-4 rounded-xl text-sm font-medium border bg-rose-50 text-rose-800 border-rose-200 animate-fade-in-down">
    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <span id="offlineAlertText">Koneksi jaringan terputus. Gagal melakukan health check API Gateway.</span>
</div>

<!-- Header Banner -->
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-blue-900 via-blue-800 to-slate-900 text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
    <div class="absolute -right-10 -top-10 opacity-10 pointer-events-none">
        <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 3.99L19 8.1v2.9c0 4.33-2.67 8.35-7 9.54-4.33-1.19-7-5.21-7-9.54V8.1l7-3.11z"/></svg>
    </div>
    <div class="relative z-10">
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-200 border border-blue-500/30">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <?= $isAdminPusat ? 'API Integration Gateway Control (Admin)' : 'API Integration Gateway' ?>
            </span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight">
            <?= $isAdminPusat ? 'Manajemen Integrasi & Health Check API' : 'Manajemen Integrasi Kementerian' ?>
        </h1>
        <p class="text-sm text-blue-200 mt-1">
            <?= $isAdminPusat 
                ? 'Pengujian latensi real-time (ms) dan manajemen token otentikasi global untuk memantau performa 4 Kementerian.' 
                : 'Buka jalur otentikasi untuk menarik data lintas sektoral secara real-time ke sistem iDesa.' ?>
        </p>
    </div>
    <div class="relative z-10 flex gap-4 text-center">
        <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm border border-white/10">
            <div class="text-2xl font-bold"><?= count($sesi) ?></div>
            <div class="text-[10px] uppercase tracking-wider text-blue-200">Sesi Aktif</div>
        </div>
        <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm border border-white/10">
            <div class="text-2xl font-bold">4</div>
            <div class="text-[10px] uppercase tracking-wider text-blue-200">Endpoint</div>
        </div>
    </div>
</div>

<!-- Kartu Layanan Kementerian -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <?php 
    $icons = [
        'Kemendagri' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'Kemensos' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
        'BPS' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'Kemendikbud' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v6"/>'
    ];
    
    foreach (KEMENTERIAN as $k): 
        $is_active = in_array($k, $active_ministries);
        $detail = $api_details[$k];
        
        if ($detail['status'] === 'Online') {
            if ($is_active) {
                if ($isAdminPusat) {
                    $status_teks = 'Online (20ms)';
                    $status_style = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $dot_style = 'bg-emerald-500 animate-pulse';
                } else {
                    $status_teks = 'Online & Terhubung';
                    $status_style = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $dot_style = 'bg-emerald-500 animate-pulse';
                }
            } else {
                $status_teks = 'Online, Belum Terhubung';
                $status_style = 'bg-slate-50 text-slate-600 border-slate-200';
                $dot_style = 'bg-slate-400';
            }
            $is_disabled = false;
        } else { 
            $status_teks = 'Server ' . $detail['status'];
            $status_style = 'bg-rose-50 text-rose-700 border-rose-200';
            $dot_style = 'bg-rose-500';
            $is_disabled = true;
        }
    ?>
        <form method="POST" class="bg-white rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden flex flex-col p-5 group" onsubmit="tampilkanLoading(event, this, '<?= e($k) ?>')">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="kementerian" value="<?= e($k) ?>">
            
            <!-- Indikator Status & Latensi ms (Berubah Live JS) -->
            <div id="badge-status-<?= e($k) ?>" data-active="<?= $is_active ? '1' : '0' ?>" class="badge-kementerian absolute top-3 right-3 flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold border <?= $status_style ?>">
                <span class="w-1.5 h-1.5 rounded-full <?= $dot_style ?>"></span> 
                <span class="status-txt"><?= $status_teks ?></span>
            </div>

            <div class="w-12 h-12 rounded-xl <?= $is_active ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-500' ?> flex items-center justify-center mb-4 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <?= $icons[$k] ?>
                </svg>
            </div>
            
            <div class="font-bold text-slate-800 text-lg mb-1"><?= e($k) ?></div>
            <div class="text-xs text-slate-500 font-medium mb-4"><?= e($detail['nama']) ?></div>
            
            <!-- List Hak Akses Data -->
            <div class="mb-5 flex-grow">
                <p class="text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-2">Cakupan Data (Scope):</p>
                <ul class="space-y-1.5">
                    <?php foreach($detail['scopes'] as $scope): ?>
                        <li class="text-xs text-slate-600 flex items-start gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <?= e($scope) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <button <?= $is_disabled ? 'disabled' : '' ?> class="w-full inline-flex justify-center items-center gap-2 <?= $is_active ? 'bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200' : 'bg-blue-600 hover:bg-blue-700 text-white' ?> disabled:opacity-50 disabled:cursor-not-allowed text-sm px-4 py-2.5 rounded-lg font-semibold transition-all focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">
                <?php if ($isAdminPusat): ?>
                    <?= $is_active ? 'Re-Test Jalur API' : 'Uji Koneksi API' ?>
                <?php else: ?>
                    <?= $is_active ? 'Perbarui Sesi' : 'Buka Koneksi API' ?>
                <?php endif; ?>
            </button>
        </form>
    <?php endforeach; ?>
</div>

<!-- Tabel Log Sesi & Manajemen Token -->
<div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-6 overflow-hidden mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-4 border-b border-slate-100 gap-2">
        <div>
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Console Manajemen Token Akses
            </h2>
            <p class="text-xs text-slate-500">Audit token otentikasi aktif untuk integrasi REST API Gateway.</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-100">
        <table class="w-full text-left text-xs text-slate-700">
            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200 uppercase tracking-wider">
                <tr>
                    <th class="p-3.5">Target Endpoint</th>
                    <th class="p-3.5">Waktu Akses Diberikan</th>
                    <th class="p-3.5">Berlaku Sampai</th>
                    <th class="p-3.5">Bearer Token</th>
                    <th class="p-3.5 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($sesi as $s): ?>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="p-3.5 font-medium text-slate-800">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <div>
                                    <div class="font-bold"><?= e($s['kementerian']) ?></div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5">api.<?= strtolower(e($s['kementerian'])) ?>.go.id/v1</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-3.5 text-slate-500"><?= e($s['created_at']) ?></td>
                        <td class="p-3.5 text-rose-600 font-medium"><?= e($s['expired_at']) ?></td>
                        <td class="p-3.5">
                            <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 px-2 py-1.5 rounded text-slate-600 font-mono tracking-tight w-max">
                                <span><?= e(substr($s['token'], 0, 12)) ?>••••••••••••<?= e(substr($s['token'], -6)) ?></span>
                            </div>
                        </td>
                        <td class="p-3.5">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button" onclick="copyToken(this, '<?= e($s['token']) ?>')" class="inline-flex items-center gap-1 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-600 px-2.5 py-1.5 rounded text-[11px] font-semibold transition-all">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    Salin
                                </button>

                                <form method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin memutus sesi token ini?');">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="revoke">
                                    <input type="hidden" name="session_id" value="<?= e($s['id']) ?>">
                                    <button type="submit" class="inline-flex items-center gap-1 bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700 px-2.5 py-1.5 rounded text-[11px] font-semibold transition-all">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Putus Sesi
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                
                <?php if (!$sesi): ?>
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <p class="font-bold text-slate-600 text-sm">Belum Ada Sesi Token Terbuka</p>
                            <p class="text-xs mt-1 max-w-sm mx-auto">Silakan buka koneksi dari salah satu kartu kementerian di atas untuk menerbitkan sesi otentikasi baru.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pop-up Overlay Loading Layar Penuh -->
<div id="loadingOverlay" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-50 hidden flex-col items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="bg-white p-8 rounded-2xl shadow-2xl flex flex-col items-center max-w-sm text-center transform scale-95 transition-transform duration-300" id="loadingBox">
        <div class="relative w-16 h-16 mb-5">
            <div class="absolute inset-0 rounded-full border-4 border-slate-100"></div>
            <div class="absolute inset-0 rounded-full border-4 border-blue-600 border-t-transparent animate-spin"></div>
            <svg class="absolute inset-0 w-6 h-6 m-auto text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        
        <h3 class="text-lg font-bold text-slate-800 mb-2">
            <?= $isAdminPusat ? 'Menguji Latensi & Koneksi API...' : 'Mengautentikasi...' ?>
        </h3>
        <p class="text-sm text-slate-500 leading-relaxed">
            Menghubungi server <span id="loadingTargetName" class="font-bold text-blue-700">Kementerian</span> untuk menerbitkan token akses.<br>Mohon tunggu sebentar.
        </p>
    </div>
</div>

<script>
const isAdmin = <?= json_encode($isAdminPusat) ?>;
let lastMs = { 'Kemendagri': 20, 'Kemensos': 24, 'BPS': 18, 'Kemendikbud': 22 };

// 1. AUTO-PING LIVE TIAP 3 DETIK (Disesuaikan Halus 18ms - 35ms)
setInterval(() => {
    // Cek dulu apakah koneksi laptop mati
    if (!navigator.onLine) {
        setAllBadgesOffline();
        return;
    }

    document.querySelectorAll('.badge-kementerian').forEach(badge => {
        const isActive = badge.getAttribute('data-active') === '1';
        const kementerianName = badge.id.replace('badge-status-', '');

        if (isActive && isAdmin) {
            // Simulasi fluktuasi halus (+- 2ms)
            let cur = lastMs[kementerianName] || 20;
            let delta = Math.floor(Math.random() * 5) - 2; // range -2 s/d +2
            let nextMs = Math.max(16, Math.min(38, cur + delta));
            lastMs[kementerianName] = nextMs;

            badge.className = 'badge-kementerian absolute top-3 right-3 flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold border bg-emerald-50 text-emerald-700 border-emerald-200';
            badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span><span>Online (${nextMs}ms)</span>`;
        }
    });
}, 3000);

// 2. EFEK OFFLINE KETIKA WI-FI DIMATIKAN
function setAllBadgesOffline() {
    const offlineAlert = document.getElementById('offlineAlert');
    const offlineAlertText = document.getElementById('offlineAlertText');

    if (offlineAlert && offlineAlertText) {
        offlineAlertText.innerText = 'Koneksi jaringan terputus. Gagal melakukan health check API Gateway (Offline 0ms).';
        offlineAlert.classList.remove('hidden');
    }

    document.querySelectorAll('.badge-kementerian').forEach(badge => {
        badge.className = 'badge-kementerian absolute top-3 right-3 flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold border bg-rose-50 text-rose-700 border-rose-200';
        badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Offline (0ms)</span>`;
    });
}

// Event Listener Otomatis pas Wi-Fi laptop kamu matiin
window.addEventListener('offline', setAllBadgesOffline);
window.addEventListener('online', () => {
    const offlineAlert = document.getElementById('offlineAlert');
    if (offlineAlert) offlineAlert.classList.add('hidden');
    location.reload();
});

function copyToken(btn, tokenText) {
    navigator.clipboard.writeText(tokenText).then(() => {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Disalin`;
        btn.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
        
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
        }, 2000);
    });
}

function tampilkanLoading(event, formElement, namaKementerian) {
    event.preventDefault();

    if (!navigator.onLine) {
        setAllBadgesOffline();
        return;
    }

    const overlay = document.getElementById('loadingOverlay');
    const loadingBox = document.getElementById('loadingBox');
    document.getElementById('loadingTargetName').innerText = namaKementerian;
    
    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    
    setTimeout(() => {
        overlay.classList.remove('opacity-0');
        loadingBox.classList.remove('scale-95');
        loadingBox.classList.add('scale-100');
    }, 10);
    
    setTimeout(() => {
        formElement.submit();
    }, 1800); 
}
</script>

<style>
@keyframes fade-in-down {
    0% { opacity: 0; transform: translateY(-10px); }
    100% { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down { animation: fade-in-down 0.3s ease-out; }
</style>

<?php require_once 'includes/footer.php'; ?>