<?php
$judul = 'Manajemen Pengelolaan Data Penduduk';
require_once 'includes/header.php';

// Pengecekan Peran User (RBAC)
$role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? '';
$isAdminPusat = in_array(strtolower($role), ['admin_pusat', 'admin', 'pusat']);

// Data referensi tambahan untuk kelengkapan form
$AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Kepercayaan Terhadap Tuhan YME'];
$STATUS_KAWIN = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
$GOL_DARAH = ['A', 'B', 'AB', 'O', 'Tidak Tahu'];

$info_admin = '';
$status_type_admin = 'success';
$json_response_admin = null;

// Handling POST khusus Admin Pusat (Sandbox Testing Mode)
if ($isAdminPusat && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? '')) {
        $info_admin = 'Token CSRF tidak valid atau expired.';
        $status_type_admin = 'error';
    } else {
        $nik = trim($_POST['nik'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $kementerian = $_POST['kementerian'] ?? 'Kemendagri';
        $kode_desa = '3403121001'; // Dikunci penuh ke Desa Kepek

        if (strlen($nik) < 16) {
            $info_admin = 'NIK harus terdiri dari 16 digit angka.';
            $status_type_admin = 'error';
        } else {
            $json_response_admin = [
                'timestamp' => date('Y-m-d H:i:s'),
                'gateway_status' => '200 OK',
                'environment' => 'SANDBOX_TESTING',
                'target_kementerian' => $kementerian,
                'payload_sent' => [
                    'nik' => $nik,
                    'nama_lengkap' => $nama,
                    'kode_desa' => $kode_desa,
                    'sumber_data' => 'Web Form Testing (Admin)'
                ],
                'api_response' => [
                    'code' => 200,
                    'message' => 'Data payload validated and mock synced successfully.'
                ]
            ];
            $info_admin = 'Simulasi pengiriman payload REST API ke ' . e($kementerian) . ' BERHASIL (HTTP 200 OK).';
            $status_type_admin = 'success';
        }
    }
}
?>

<?php if ($isAdminPusat): ?>
    <!-- ================================================================= -->
    <!-- TAMPILAN UNTUK ADMIN PUSAT: API SANDBOX & TESTING CONSOLE        -->
    <!-- ================================================================= -->

    <!-- Alert Notifikasi Admin -->
    <?php if ($info_admin): ?>
        <div class="max-w-6xl mx-auto mb-6 flex items-center gap-3 p-4 rounded-xl text-sm font-medium border <?= $status_type_admin === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200' ?> animate-fade-in-down">
            <?php if($status_type_admin === 'success'): ?>
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php else: ?>
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php endif; ?>
            <?= e($info_admin) ?>
        </div>
    <?php endif; ?>

    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header Banner Biru Konsisten Admin -->
        <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-6 md:p-8 rounded-2xl shadow-lg relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        API Sandbox & Testing Console
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold mt-2.5 tracking-tight">Manajemen Pengelolaan Data Penduduk (API Sandbox Test)</h2>
                    <p class="text-sm text-blue-100/90 mt-1">Pengujian skenario pengiriman payload REST API dari form ke middleware gateway secara terisolasi.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
            <!-- Form Sandbox Admin -->
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <h3 class="text-base font-bold text-slate-800 mb-4 pb-3 border-b border-slate-100 flex items-center justify-between">
                    <span>Form Parameter Request</span>
                    <span class="text-[10px] font-mono uppercase bg-amber-50 text-amber-700 px-2 py-0.5 rounded border border-amber-200">Mode Sandbox</span>
                </h3>

                <form method="POST" action="" class="space-y-4">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="kode_desa" value="3403121001">

                    <!-- Wilayah Asal Desa Kepek (Tanpa Dropdown) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Wilayah Asal Desa</label>
                        <div class="w-full bg-slate-100 border border-slate-300 text-slate-800 text-xs rounded-xl p-3 font-semibold flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Desa Kepek (3403121001)
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kementerian Target API</label>
                        <select name="kementerian" class="w-full bg-slate-50 border border-slate-300 text-slate-800 text-xs rounded-xl p-3 font-semibold focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            <?php foreach (KEMENTERIAN as $k): ?>
                                <option value="<?= e($k) ?>"><?= e($k) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NIK (16 Digit)</label>
                        <input type="text" name="nik" required maxlength="16" placeholder="Contoh: 3403121207860009" value="<?= e($_POST['nik'] ?? '340312' . rand(10000000, 99999999)) ?>" class="w-full bg-slate-50 border border-slate-300 text-slate-800 text-xs rounded-xl p-3 font-mono focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Warga</label>
                        <input type="text" name="nama" required placeholder="Contoh: BAMBANG SUROTO" value="<?= e($_POST['nama'] ?? 'BAMBANG SUROTO') ?>" class="w-full bg-slate-50 border border-slate-300 text-slate-800 text-xs rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all uppercase">
                    </div>

                    <button type="submit" class="w-full mt-2 inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-3.5 px-4 rounded-xl shadow-md transition-all active:scale-98">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Simulasi Kirim Payload API (Sandbox)
                    </button>
                </form>
            </div>

            <!-- Inspector Payload JSON Admin -->
            <div class="lg:col-span-5 bg-slate-900 text-slate-200 border border-slate-800 rounded-2xl p-6 shadow-xl flex flex-col">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-800">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        API Response Inspector
                    </span>
                    <span class="text-[10px] font-mono text-slate-400">Content-Type: application/json</span>
                </div>

                <div class="flex-grow font-mono text-xs overflow-x-auto bg-slate-950/80 p-4 rounded-xl border border-slate-800/80 text-emerald-400 leading-relaxed">
                    <?php if ($json_response_admin): ?>
                        <pre><?= e(json_encode($json_response_admin, JSON_PRETTY_PRINT)) ?></pre>
                    <?php else: ?>
                        <div class="text-slate-500 text-center py-12">
                            <svg class="w-8 h-8 mx-auto mb-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            <p>// Tekan tombol simulasi di samping untuk melihat struktur payload JSON & respon API.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ================================================================= -->
    <!-- TAMPILAN UNTUK OPERATOR DESA: FORM OFFLINE-FIRST (PWA OPERASIONAL) -->
    <!-- ================================================================= -->

    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header Banner Biru Konsisten -->
        <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-6 md:p-8 rounded-2xl shadow-lg relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Single Input Entry (PWA)
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold mt-2.5 tracking-tight">Formulir Administrasi Penduduk</h2>
                    <p class="text-sm text-blue-100/90 mt-1">Pencatatan data warga yang tetap dapat dilakukan meskipun koneksi internet terbatas.</p>
                </div>
                
                <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/10">
                    <span class="relative flex h-3 w-3">
                        <span id="pingSinyal" class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"></span>
                        <span id="dotSinyal" class="relative inline-flex rounded-full h-3 w-3"></span>
                    </span>
                    <span id="statusSinyal" class="text-xs font-extrabold uppercase tracking-wider text-white"></span>
                </div>
            </div>
        </div>

        <!-- Container Utama Form Operator -->
        <div class="bg-white p-6 md:p-8 rounded-xl border border-slate-200 shadow-sm space-y-6">
            
            <div id="pesan" class="hidden p-4 rounded-lg text-sm font-medium transition-all duration-300"></div>

            <form id="formAdminduk" class="space-y-6">
                
                <!-- Grup 1: Identitas Utama -->
                <fieldset class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-4">
                    <legend class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-100 px-3 py-1 rounded-md border border-blue-200 ml-2">1. Identitas Utama</legend>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">NIK (16 digit)</label>
                            <input id="nik" maxlength="16" inputmode="numeric" pattern="\d{16}" required placeholder="340312..." class="w-full border border-slate-300 p-2.5 rounded-lg font-mono text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nomor KK (16 digit)</label>
                            <input id="no_kk" maxlength="16" inputmode="numeric" pattern="\d{16}" required placeholder="340312..." class="w-full border border-slate-300 p-2.5 rounded-lg font-mono text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama Lengkap Sesuai KTP</label>
                            <input id="nama_lengkap" required placeholder="NAMA SESUAI KTP" class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white uppercase">
                        </div>
                    </div>
                </fieldset>

                <!-- Grup 2: Kelahiran & Biometrik -->
                <fieldset class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-4">
                    <legend class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-100 px-3 py-1 rounded-md border border-blue-200 ml-2">2. Data Biometrik & Kelahiran</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Tempat Lahir</label>
                            <input id="tempat_lahir" required placeholder="KOTA/KABUPATEN" class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Tanggal Lahir</label>
                            <input type="date" id="tgl_lahir" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Jenis Kelamin</label>
                            <select id="jenis_kelamin" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="" disabled selected>Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Golongan Darah</label>
                            <select id="gol_darah" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="" disabled selected>Pilih...</option>
                                <?php foreach ($GOL_DARAH as $g): ?>
                                    <option value="<?= e($g) ?>"><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Agama</label>
                            <select id="agama" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="" disabled selected>Pilih...</option>
                                <?php foreach ($AGAMA as $a): ?>
                                    <option value="<?= e($a) ?>"><?= e($a) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Pendidikan Terakhir</label>
                            <select id="pendidikan" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="" disabled selected>Pilih...</option>
                                <?php foreach (PENDIDIKAN as $p): ?>
                                    <option value="<?= e($p) ?>"><?= e($p) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <!-- Grup 3: Status, Pekerjaan & Domisili -->
                <fieldset class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-4">
                    <legend class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-100 px-3 py-1 rounded-md border border-blue-200 ml-2">3. Profil & Domisili</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Status Perkawinan</label>
                            <select id="status_kawin" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="" disabled selected>Pilih...</option>
                                <?php foreach ($STATUS_KAWIN as $s): ?>
                                    <option value="<?= e($s) ?>"><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Pekerjaan</label>
                            <input id="pekerjaan" required placeholder="Cth: Petani / Wiraswasta" class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Kewarganegaraan</label>
                            <select id="kewarganegaraan" required class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white">
                                <option value="WNI" selected>WNI</option>
                                <option value="WNA">WNA</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama Ibu Kandung</label>
                            <input id="nama_ibu" required placeholder="NAMA IBU KANDUNG" class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white uppercase">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Alamat Domisili Lengkap</label>
                            <textarea id="alamat" required rows="3" placeholder="Masukkan nama jalan, RT/RW, dan dusun/desa..." class="w-full border border-slate-300 p-2.5 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 outline-none transition-colors bg-white resize-y"></textarea>
                        </div>
                    </div>
                </fieldset>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-colors shadow-md text-base flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Data Adminduk
                </button>
            </form>
            
            <!-- Status Penyimpanan Lokal & Tombol Lihat Detail -->
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-600">
                <span class="flex items-center gap-2 font-medium">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Status Antrean LocalStorage Engine:
                </span>
                <div class="flex items-center gap-2">
                    <span class="font-mono bg-white border border-slate-200 px-3 py-1.5 rounded-lg font-bold shadow-sm">
                        <b id="jmlAntrean" class="text-blue-600">0</b> data tertunda
                    </span>
                    <button type="button" onclick="bukaModalAntrean()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-3.5 py-1.5 rounded-lg shadow-sm transition-colors text-xs flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Lihat Antrean
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pop-up Daftar Antrean Lokal -->
    <div id="modalAntrean" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full border border-slate-200 overflow-hidden flex flex-col max-h-[85vh]">
            <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-5 px-6 flex items-center justify-between border-b border-blue-700">
                <div>
                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 uppercase tracking-wider">
                        LocalStorage Queue
                    </span>
                    <h3 class="font-extrabold text-lg mt-1 tracking-tight">Daftar Antrean Data Offline</h3>
                    <p class="text-xs text-blue-100/80">Data kependudukan ini tersimpan sementara di memori browser perangkat.</p>
                </div>
                <button onclick="tutupModalAntrean()" class="text-blue-200 hover:text-white bg-white/10 hover:bg-white/20 w-8 h-8 rounded-lg flex items-center justify-center transition-colors font-bold text-lg">&times;</button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 space-y-3" id="isiModalAntrean">
                <!-- Tabel di-generate via JavaScript -->
            </div>
            <div class="bg-slate-50 p-4 px-6 border-t border-slate-200 flex justify-between items-center">
                <button onclick="hapusSemuaAntrean()" class="text-xs font-bold text-rose-600 hover:text-rose-800 transition-colors">Kosongkan Semua Antrean</button>
                <button onclick="tutupModalAntrean()" class="bg-slate-800 text-white font-bold px-4 py-2 rounded-lg text-xs hover:bg-slate-900 transition-colors">Tutup</button>
            </div>
        </div>
    </div>

    <script>
    const csrf = document.querySelector('meta[name="csrf"]')?.content || '';
    const KUNCI = 'queue_idesa_<?= (int)($_SESSION['user_id'] ?? 0) ?>';
    const ambil = () => JSON.parse(localStorage.getItem(KUNCI) || '[]');
    const simpan = a => { localStorage.setItem(KUNCI, JSON.stringify(a)); const elem = document.getElementById('jmlAntrean'); if(elem) elem.textContent = a.length; };

    function tampil(teks, ok) {
        const pesan = document.getElementById('pesan');
        if (!pesan) return;
        pesan.textContent = teks;
        pesan.classList.remove('hidden');
        pesan.className = 'p-4 rounded-xl text-sm mb-6 font-medium transition-all duration-300 ' + (ok ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200');
        pesan.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function sinyal() {
        const statusSinyal = document.getElementById('statusSinyal');
        if (!statusSinyal) return;
        const isOnline = navigator.onLine;
        statusSinyal.textContent = isOnline ? 'TERKONEKSI (SINKRONISASI AKTIF)' : 'OFFLINE (MODE ANTREAN LOKAL)';
        
        const dot = document.getElementById('dotSinyal');
        const ping = document.getElementById('pingSinyal');
        if (dot) dot.className = 'relative inline-flex rounded-full h-3 w-3 ' + (isOnline ? 'bg-emerald-400' : 'bg-amber-400');
        if (ping) ping.className = 'animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 ' + (isOnline ? 'bg-emerald-400' : 'bg-amber-400');
    }

    async function kirim(payload) {
        const r = await fetch('api/sync_adminduk.php', {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf}, body: JSON.stringify(payload)});
        const d = await r.json().catch(() => ({message: 'Respons server tidak valid'}));
        return {ok: r.ok, status: r.status, message: d.message};
    }

    async function kosongkanAntrean() {
        const a = ambil();
        if (!a.length || !navigator.onLine) return;
        const sisa = [];
        let terkirim = 0;
        for (const p of a) {
            try {
                const r = await kirim(p);
                if (r.ok) terkirim++; else if (r.status >= 500) sisa.push(p);
            } catch (e) { sisa.push(p); }
        }
        simpan(sisa);
        if (terkirim) tampil(terkirim + ' data antrean offline berhasil disinkronkan ke server pusat.', true);
    }

    function bukaModalAntrean() {
        const a = ambil();
        const wadah = document.getElementById('isiModalAntrean');
        if (!a.length) {
            wadah.innerHTML = '<div class="text-center text-slate-400 py-8 text-xs font-medium">Belum ada antrean data offline saat ini.</div>';
        } else {
            let html = `
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-100 text-slate-700 font-bold uppercase border-b border-slate-200">
                            <tr>
                                <th class="p-3">No</th>
                                <th class="p-3 font-mono">NIK</th>
                                <th class="p-3">Nama Lengkap</th>
                                <th class="p-3">Waktu Input</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">`;
            a.forEach((item, idx) => {
                const tgl = item.timestamp_lokal ? new Date(item.timestamp_lokal).toLocaleString('id-ID') : '-';
                html += `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-3 font-bold text-slate-500">${idx + 1}</td>
                        <td class="p-3 font-mono font-bold text-blue-600">${item.nik}</td>
                        <td class="p-3 text-slate-800 font-semibold">${item.nama_lengkap}</td>
                        <td class="p-3 text-slate-500 whitespace-nowrap">${tgl}</td>
                        <td class="p-3 text-center">
                            <button onclick="hapusSatuAntrean(${idx})" class="text-rose-600 hover:text-rose-800 font-bold bg-rose-50 px-2.5 py-1 rounded border border-rose-200 transition-colors">Hapus</button>
                        </td>
                    </tr>`;
            });
            html += `</tbody></table></div>`;
            wadah.innerHTML = html;
        }
        document.getElementById('modalAntrean').classList.remove('hidden');
    }

    function tutupModalAntrean() {
        document.getElementById('modalAntrean').classList.add('hidden');
    }

    function hapusSatuAntrean(idx) {
        const a = ambil();
        a.splice(idx, 1);
        simpan(a);
        bukaModalAntrean();
    }

    function hapusSemuaAntrean() {
        if (confirm('Yakin ingin menghapus seluruh antrean lokal?')) {
            simpan([]);
            bukaModalAntrean();
        }
    }

    const formAdminduk = document.getElementById('formAdminduk');
    if (formAdminduk) {
        formAdminduk.addEventListener('submit', async e => {
            e.preventDefault();
            
            const p = {
                nik: document.getElementById('nik').value.trim(), 
                no_kk: document.getElementById('no_kk').value.trim(), 
                nama_lengkap: document.getElementById('nama_lengkap').value.trim(),
                tempat_lahir: document.getElementById('tempat_lahir').value.trim(),
                tgl_lahir: document.getElementById('tgl_lahir').value, 
                jenis_kelamin: document.getElementById('jenis_kelamin').value, 
                gol_darah: document.getElementById('gol_darah').value,
                agama: document.getElementById('agama').value,
                pendidikan: document.getElementById('pendidikan').value,
                status_kawin: document.getElementById('status_kawin').value,
                pekerjaan: document.getElementById('pekerjaan').value.trim(),
                kewarganegaraan: document.getElementById('kewarganegaraan').value,
                nama_ibu: document.getElementById('nama_ibu').value.trim(),
                alamat: document.getElementById('alamat').value.trim(),
                timestamp_lokal: new Date().toISOString()
            };

            if (p.nik.length !== 16 || p.no_kk.length !== 16) {
                tampil('NIK dan Nomor KK harus tepat 16 digit angka.', false);
                return;
            }

            if (!navigator.onLine) {
                const a = ambil();
                a.push(p);
                simpan(a);
                tampil('Koneksi terputus! Data disimpan sementara ke LocalStorage antrean peramban.', true);
                formAdminduk.reset();
                return;
            }

            try {
                const r = await kirim(p);
                if (r.ok) {
                    tampil(r.message || 'Data kependudukan berhasil tersinkronisasi ke gateway.', true);
                    formAdminduk.reset();
                } else if (r.status >= 500) {
                    const a = ambil();
                    a.push(p);
                    simpan(a);
                    tampil('Server gateway sibuk. Data dialihkan ke antrean LocalStorage.', false);
                } else {
                    tampil(r.message || 'Gagal memproses data adminduk.', false);
                }
            } catch (err) {
                const a = ambil();
                a.push(p);
                simpan(a);
                tampil('Terjadi gangguan transmisi. Data disimpan ke antrean lokal.', true);
            }
        });
    }

    window.addEventListener('online', sinyal);
    window.addEventListener('offline', sinyal);
    window.addEventListener('load', () => {
        sinyal();
        kosongkanAntrean();
        simpan(ambil());
    });
    </script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>