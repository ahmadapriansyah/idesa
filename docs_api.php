<?php
$judul = 'Spesifikasi API';
require_once 'includes/header.php';

$ep = [
    ['POST', 'api/sync_adminduk.php', 'Sesi operator + header X-CSRF-Token', 'Single Input, Multi-Output ke 4 kementerian'],
    ['POST', 'api/connector.php', 'Header X-API-Key (OpenSID / DIGIDES)', 'Webhook konektor aplikasi desa'],
    ['GET', 'api/stats.php', 'Sesi login', 'Ringkasan status sinkronisasi (dipakai dashboard)'],
    ['POST', 'api/retry.php', 'Sesi login + header X-CSRF-Token', 'Mengulang sinkronisasi berstatus Gagal'],
    ['GET', 'api/sso_verify.php?token=', 'Token SSO', 'Verifikasi token SSO oleh aplikasi kementerian'],
    ['POST', 'api/mock_kementerian.php?k=', 'Bearer token gateway', 'Penerima simulasi untuk pengembangan dan pengujian'],
];

$contoh = json_encode([
    'nik'           => '3403121508980003', 
    'no_kk'         => '3403121508980000', 
    'nama_lengkap'  => 'Contoh Nama', 
    'jenis_kelamin' => 'L', 
    'tgl_lahir'     => '1998-08-15', 
    'pendidikan'    => 'SMA', 
    'alamat'        => 'RT 01 RW 02 Kepek'
], JSON_PRETTY_PRINT);

$resp = json_encode([
    'status'         => 200, 
    'message'        => 'Data diterima dan didistribusikan ke 4 kementerian', 
    'nik'            => '3403121508980003', 
    'distributed_to' => defined('KEMENTERIAN') ? KEMENTERIAN : ['Kemendagri', 'Kemensos', 'BPS', 'Kemendikbud']
], JSON_PRETTY_PRINT);
?>

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header Banner Biru Konsisten -->
    <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-6 md:p-8 rounded-2xl shadow-lg relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    Developer Documentation
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold mt-2.5 tracking-tight">Spesifikasi REST API Gateway</h2>
                <p class="text-sm text-blue-100/90 mt-1">Dokumentasi teknis interoperabilitas iDesa untuk OpenSID, DIGIDES, dan Portal Kementerian.</p>
            </div>
            
            <div>
                <span class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 backdrop-blur-md">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse mr-2"></span> Active OpenAPI 3.0
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Endpoint API -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Daftar Endpoint API Gateway
        </h3>
        
        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-600 font-semibold uppercase border-b border-slate-200">
                    <tr>
                        <th class="p-3.5 w-24">Metode</th>
                        <th class="p-3.5 font-mono">Endpoint</th>
                        <th class="p-3.5">Autentikasi</th>
                        <th class="p-3.5">Fungsi / Kegunaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <?php foreach ($ep as $r): ?>
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-3.5">
                                <?php if ($r[0] === 'POST'): ?>
                                    <span class="px-2.5 py-1 rounded font-bold text-[11px] bg-blue-100 text-blue-700 border border-blue-200">POST</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 rounded font-bold text-[11px] bg-emerald-100 text-emerald-700 border border-emerald-200">GET</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3.5 font-mono text-blue-600 font-bold"><?= e($r[1]) ?></td>
                            <td class="p-3.5 text-slate-600"><?= e($r[2]) ?></td>
                            <td class="p-3.5 text-slate-800"><?= e($r[3]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payload Request & Response Sample -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Contoh Request Payload -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Contoh Permintaan (Request Body)
                    </h3>
                    <button onclick="salinJson('reqPayload')" class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Salin JSON
                    </button>
                </div>
                <pre id="reqPayload" class="bg-slate-900 text-emerald-400 p-4 rounded-lg text-xs font-mono overflow-x-auto leading-relaxed border border-slate-800 shadow-inner"><?= e($contoh) ?></pre>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Payload JSON dikirim melalui metode POST dengan header <code class="text-slate-600 font-mono">Content-Type: application/json</code>.</p>
        </div>

        <!-- Contoh Response Payload -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Contoh Respons Server (HTTP 200)
                    </h3>
                    <button onclick="salinJson('resPayload')" class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Salin JSON
                    </button>
                </div>
                <pre id="resPayload" class="bg-slate-900 text-blue-300 p-4 rounded-lg text-xs font-mono overflow-x-auto leading-relaxed border border-slate-800 shadow-inner"><?= e($resp) ?></pre>
            </div>
            <p class="text-[11px] text-slate-400 mt-3">Respons mengonfirmasi status distribusi Single Input ke 4 kementerian tujuan.</p>
        </div>
    </div>
</div>

<script>
function salinJson(elementId) {
    const teks = document.getElementById(elementId).innerText;
    navigator.clipboard.writeText(teks).then(() => {
        alert('Teks JSON berhasil disalin!');
    }).catch(err => {
        console.error('Gagal menyalin teks: ', err);
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>