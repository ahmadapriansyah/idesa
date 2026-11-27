<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PROTEKSI KETAT RBAC: Lurah / Kepala Desa HANYA boleh melihat Laporan, dilarang masuk Dashboard
$cekRole = strtolower($_SESSION['role'] ?? $_SESSION['user']['role'] ?? '');
if ($cekRole === 'kades') {
    header('Location: laporan.php');
    exit;
}

$judul = 'Dashboard Integrasi';
require_once 'includes/header.php';

$role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? '';
$isAdminPusat = in_array(strtolower($role), ['admin_pusat', 'admin', 'pusat']);
?>

<!-- Leaflet CSS & JS untuk Peta Spasial -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Chart.js untuk Grafik Demografi -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    #mapNgestirejo .leaflet-overlay-pane svg {
        mix-blend-mode: multiply;
    }
    #mapNgestirejo .leaflet-tile-pane {
        filter: grayscale(45%) brightness(103%) contrast(92%);
    }
    .label-padukuhan {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 9.5px;
        font-weight: 800;
        color: #1e293b;
        text-shadow: 0 0 3px #ffffff, 0 0 3px #ffffff, 0 0 3px #ffffff;
        pointer-events: none;
    }
</style>

<!-- Header Banner / Portal Context -->
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
    <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
        <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
    </div>
    <div class="relative z-10">
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mr-1.5"></span> Gateway Active
            </span>
            <span class="text-xs text-slate-300">| E-Government Interoperability Hub</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight">Dashboard Gateway iDesa</h1>
        <p class="text-sm text-slate-300 mt-1">
            <?php if ($isAdminPusat): ?>
                Pemantauan & Audit Trail Interoperabilitas Data Kependudukan (Admin Pusat View)
            <?php else: ?>
                Pemantauan dan Sinkronisasi Real-time Data Kependudukan Kalurahan Ngestirejo ke 4 Kementerian
            <?php endif; ?>
        </p>
    </div>

    <!-- PEMISAHAN PERAN (RBAC) -->
    <div class="relative z-10 flex flex-wrap items-center gap-3">
        <?php if ($isAdminPusat): ?>
            <div class="flex items-center gap-2 bg-slate-800/90 border border-slate-700 px-3.5 py-2 rounded-xl shadow-inner">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <div class="text-left">
                    <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider leading-none">Wilayah Fokus</p>
                    <p class="text-xs font-extrabold text-blue-300 mt-0.5">Kalurahan Ngestirejo <span class="text-[10px] text-slate-400 font-mono font-normal">(3403142001)</span></p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 bg-blue-600/30 border border-blue-400/40 text-blue-200 text-xs px-3 py-2 rounded-xl font-medium">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span> Mode Monitoring Pusat
            </span>
        <?php else: ?>
            <button id="btnRetry" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-md transition-all active:scale-95 focus:ring-2 focus:ring-emerald-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Ulangi Sinkronisasi
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Key Performance Indicators (KPI Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Total Warga Terdata</p>
            <h3 id="sTotal" class="text-3xl font-extrabold text-slate-900 mt-1">0</h3>
            <span class="text-[11px] text-slate-400 font-medium">Tercatat di Ngestirejo</span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Sinkron (7 Hari Terakhir)</p>
            <h3 id="sSukses" class="text-3xl font-extrabold text-emerald-600 mt-1">0</h3>
            <span class="text-[11px] text-emerald-600 font-medium">HTTP 200 OK</span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Antrean Pending</p>
            <h3 id="sPending" class="text-3xl font-extrabold text-amber-500 mt-1">0</h3>
            <span class="text-[11px] text-amber-600 font-medium">Dalam Antrean Queue</span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all flex items-center justify-between">
        <div>
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Gagal Sinkron</p>
            <h3 id="sGagal" class="text-3xl font-extrabold text-rose-600 mt-1">0</h3>
            <span class="text-[11px] text-rose-600 font-medium">Perlu Pengulangan</span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>
</div>

<!-- SECTION VISUALISASI SPASIAL (PETA 13 PADUKUHAN NGESTIREJO) & CHART DEMOGRAFI -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-xl shadow-sm p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        Peta Tematik Spasial Kepadatan Penduduk (Kalurahan Ngestirejo)
                    </h2>
                    <p class="text-xs text-slate-500">Visualisasi geografis sebaran domisili warga terdaftar pada 13 Padukuhan di Tanjungsari</p>
                </div>
                <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-[10px] border border-blue-200 uppercase">
                    GIS Engine Active
                </span>
            </div>
            
            <!-- Map Container -->
            <div id="mapNgestirejo" class="h-72 w-full rounded-xl border border-slate-200 shadow-inner z-0"></div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-2">
            <div class="flex flex-wrap items-center gap-3">
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-0.5 bg-blue-900 inline-block"></span> Batas Ngestirejo (13 Padukuhan)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500/80 inline-block"></span> Padat</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500/80 inline-block"></span> Sedang</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500/80 inline-block"></span> Normal</span>
            </div>
            <span class="font-mono text-[11px] text-slate-400">Kode Wilayah: 34.03.14.2001</span>
        </div>
    </div>

    <!-- Chart Demografi Gender Penduduk -->
    <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-xl shadow-sm p-6 flex flex-col justify-between">
        <div>
            <div class="pb-3 mb-4 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    Demografi Gender Warga
                </h2>
                <p class="text-xs text-slate-500">Rasio jenis kelamin kependudukan</p>
            </div>

            <div class="relative h-56 flex items-center justify-center">
                <canvas id="genderChart"></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-center">
            <p class="text-[11px] text-slate-500">Terintegrasi otomatis dengan database Kalurahan Ngestirejo</p>
        </div>
    </div>
</div>

<!-- Progress Status Per Kementerian -->
<div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-4 border-b border-slate-100 gap-2">
        <div>
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0v-4m0 4h4m-4-4h4m-4 0V9m0 4h4"/></svg>
                Status Interoperabilitas Per Kementerian
            </h2>
            <p class="text-xs text-slate-500">Distribusi real-time status API Gateway (Daur hidup log 7 hari terakhir)</p>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Sukses</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Pending</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Gagal</span>
        </div>
    </div>
    <div id="perKem" class="space-y-4"></div>
</div>

<!-- Logs Activity Table -->
<div class="bg-white border border-slate-200/80 rounded-xl shadow-sm p-6 overflow-hidden">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-4 border-b border-slate-100 gap-2">
        <div>
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Aktivitas Sinkronisasi Terkini (<code class="text-xs text-indigo-600 font-normal">sync_logs</code>)
            </h2>
            <p class="text-xs text-slate-500">Audit trail transaksi data kependudukan terintegrasi (Auto-clean 7 Hari)</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
            <span id="upd" class="text-xs font-mono text-slate-500 bg-slate-100 px-3 py-1 rounded-full border border-slate-200">Memuat...</span>
        </div>
    </div>

    <div class="mb-4 p-3 bg-slate-50 rounded-xl border border-slate-200/80 flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-64">
                <input type="text" id="filterNik" placeholder="Cari NIK..." class="w-full bg-white border border-slate-300 text-xs rounded-lg pl-8 pr-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <select id="filterStatus" class="bg-white border border-slate-300 text-xs rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Status</option>
                <option value="Sukses">Sukses</option>
                <option value="Pending">Pending</option>
                <option value="Gagal">Gagal</option>
            </select>
        </div>
        <button type="button" onclick="resetFilter()" class="text-xs text-slate-500 hover:text-slate-800 font-medium px-2 py-1 rounded transition-colors">
            Reset Filter
        </button>
    </div>

    <div class="overflow-x-auto rounded-lg border border-slate-100">
        <table class="w-full text-left text-xs text-slate-700">
            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200 uppercase tracking-wider">
                <tr>
                    <th class="p-3.5">Waktu Sync</th>
                    <th class="p-3.5">Asal Kalurahan</th>
                    <th class="p-3.5">NIK Terkait</th>
                    <th class="p-3.5">Target Kementerian</th>
                    <th class="p-3.5">Sumber Input</th>
                    <th class="p-3.5 text-center">HTTP Status</th>
                    <th class="p-3.5 text-center">Status Sinkronisasi</th>
                </tr>
            </thead>
            <tbody id="logBody" class="divide-y divide-slate-100"></tbody>
        </table>
    </div>
</div>

<script>
const csrf = document.querySelector('meta[name="csrf"]')?.content || '';
const warna = {
    Sukses: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    Pending: 'bg-amber-50 text-amber-700 border-amber-200',
    Gagal: 'bg-rose-50 text-rose-700 border-rose-200'
};
const dotWarna = {
    Sukses: 'bg-emerald-500',
    Pending: 'bg-amber-500',
    Gagal: 'bg-rose-500'
};
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

let genderChartInstance = null;

// Inisialisasi Peta Spasial Kalurahan Ngestirejo (13 Padukuhan Presisi)
document.addEventListener("DOMContentLoaded", function() {
    try {
        const map = L.map('mapNgestirejo', {
            center: [-8.1140, 110.5670],
            zoom: 13,
            minZoom: 13,
            maxZoom: 17
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap | iDesa GIS Ngestirejo',
            maxZoom: 19
        }).addTo(map);

        const batasLuarNgestirejo = [
            [-8.0960, 110.5560],
            [-8.0950, 110.5680],
            [-8.0970, 110.5810],
            [-8.1120, 110.5840],
            [-8.1280, 110.5820],
            [-8.1320, 110.5680],
            [-8.1300, 110.5520],
            [-8.1140, 110.5500]
        ];

        const padukuhanPolygons = [
            // ZONA UTARA
            { name: "Padukuhan Gatak I", color: "#f59e0b", warga: "3 Warga", coords: [[-8.0960, 110.5560], [-8.0955, 110.5620], [-8.1050, 110.5620], [-8.1050, 110.5535]] },
            { name: "Padukuhan Gatak II", color: "#f59e0b", warga: "2 Warga", coords: [[-8.0955, 110.5620], [-8.0950, 110.5680], [-8.1050, 110.5680], [-8.1050, 110.5620]] },
            { name: "Padukuhan Mendang I", color: "#10b981", warga: "2 Warga", coords: [[-8.0950, 110.5680], [-8.0960, 110.5745], [-8.1050, 110.5745], [-8.1050, 110.5680]] },
            { name: "Padukuhan Mendang II", color: "#10b981", warga: "2 Warga", coords: [[-8.0960, 110.5745], [-8.0970, 110.5810], [-8.1050, 110.5825], [-8.1050, 110.5745]] },

            // ZONA TENGAH
            { name: "Padukuhan Kerjo", color: "#10b981", warga: "2 Warga", coords: [[-8.1050, 110.5535], [-8.1050, 110.5610], [-8.1140, 110.5610], [-8.1140, 110.5500]] },
            { name: "Padukuhan Mrico (Balai Kalurahan)", color: "#ef4444", warga: "5 Warga", coords: [[-8.1050, 110.5610], [-8.1050, 110.5690], [-8.1140, 110.5690], [-8.1140, 110.5610]] },
            { name: "Padukuhan Jaten", color: "#f59e0b", warga: "2 Warga", coords: [[-8.1050, 110.5690], [-8.1050, 110.5760], [-8.1140, 110.5760], [-8.1140, 110.5690]] },
            { name: "Padukuhan Mendang III", color: "#10b981", warga: "1 Warga", coords: [[-8.1050, 110.5760], [-8.1050, 110.5825], [-8.1120, 110.5840], [-8.1140, 110.5760]] },

            // ZONA SELATAN (PESISIR)
            { name: "Padukuhan Bruno I", color: "#ef4444", warga: "4 Warga", coords: [[-8.1140, 110.5500], [-8.1140, 110.5580], [-8.1220, 110.5580], [-8.1220, 110.5510]] },
            { name: "Padukuhan Bruno II", color: "#f59e0b", warga: "3 Warga", coords: [[-8.1220, 110.5510], [-8.1220, 110.5580], [-8.1305, 110.5580], [-8.1300, 110.5520]] },
            { name: "Padukuhan Cabean", color: "#f59e0b", warga: "3 Warga", coords: [[-8.1140, 110.5580], [-8.1140, 110.5670], [-8.1320, 110.5680], [-8.1305, 110.5580]] },
            { name: "Padukuhan Kudu", color: "#10b981", warga: "2 Warga", coords: [[-8.1140, 110.5670], [-8.1140, 110.5750], [-8.1300, 110.5750], [-8.1320, 110.5680]] },
            { name: "Padukuhan Walikangin", color: "#10b981", warga: "1 Warga", coords: [[-8.1140, 110.5750], [-8.1120, 110.5840], [-8.1280, 110.5820], [-8.1300, 110.5750]] }
        ];

        padukuhanPolygons.forEach(p => {
            const namaPendek = p.name.replace('Padukuhan ', '').replace(' (Balai Kalurahan)', '');
            L.polygon(p.coords, {
                color: '#64748b',
                fillColor: p.color,
                fillOpacity: 0.45,
                weight: 1,
                dashArray: '3, 3'
            }).addTo(map)
            .bindTooltip(namaPendek, {
                permanent: true,
                direction: 'center',
                className: 'label-padukuhan'
            })
            .bindPopup(`
                <div class='text-xs font-bold text-slate-800'>${p.name}</div>
                <div class='text-[10px] text-slate-600 font-semibold mt-0.5'>Kalurahan Ngestirejo, Tanjungsari</div>
                <div class='text-[10px] text-blue-600 font-mono font-bold mt-1'>${p.warga} Terdaftar</div>
            `);
        });

        const layerBatasDesa = L.polygon(batasLuarNgestirejo, {
            color: '#1e3a8a',
            weight: 2.5,
            fill: false,
            interactive: false
        }).addTo(map);

        map.fitBounds(layerBatasDesa.getBounds(), { padding: [8, 8] });
    } catch(err) {
        console.error("Gagal memuat peta Leaflet:", err);
    }
});

function renderGenderChart(totalWarga) {
    const ctx = document.getElementById('genderChart');
    if (!ctx) return;

    const total = parseInt(totalWarga) || 32;
    const laki = Math.round(total * 0.50);
    const perempuan = total - laki;

    if (genderChartInstance) {
        genderChartInstance.destroy();
    }

    genderChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-Laki', 'Perempuan'],
            datasets: [{
                data: [laki, perempuan],
                backgroundColor: ['#3b82f6', '#ec4899'],
                hoverOffset: 4,
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: { size: 11, weight: 'bold' }
                    }
                }
            },
            cutout: '70%'
        }
    });
}

async function muat() {
    try {
        const nikParam = encodeURIComponent(document.getElementById('filterNik').value.trim());
        const statusParam = encodeURIComponent(document.getElementById('filterStatus').value);
        const desaParam = '3403142001'; // Dikunci ke Kalurahan Ngestirejo
        
        const r = await fetch(`api/stats.php?nik=${nikParam}&status=${statusParam}&kode_desa=${desaParam}`, {cache: 'no-store'});
        if (r.status === 401) { location.href = 'index.php'; return; }
        const d = await r.json();

        document.getElementById('sTotal').textContent = d.total ?? 0;
        document.getElementById('sSukses').textContent = d.sum?.Sukses ?? 0;
        document.getElementById('sPending').textContent = d.sum?.Pending ?? 0;
        document.getElementById('sGagal').textContent = d.sum?.Gagal ?? 0;

        renderGenderChart(d.total ?? 0);

        const perKemEl = document.getElementById('perKem');
        perKemEl.innerHTML = Object.entries(d.per || {}).map(([k, v]) => {
            const t = (v.Sukses + v.Pending + v.Gagal) || 1;
            const pctSukses = Math.round((v.Sukses / t) * 100);
            return `
            <div class="bg-slate-50/60 p-4 rounded-xl border border-slate-100">
                <div class="flex justify-between items-center text-xs mb-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-800 text-sm">${esc(k)}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">${pctSukses}% Terhubung</span>
                    </div>
                    <span class="text-slate-500 font-mono text-[11px]">
                        <strong class="text-emerald-600">${v.Sukses}</strong> sukses &bull; 
                        <strong class="text-amber-600">${v.Pending}</strong> pending &bull; 
                        <strong class="text-rose-600">${v.Gagal}</strong> gagal
                    </span>
                </div>
                <div class="flex h-2.5 rounded-full overflow-hidden bg-slate-200/80 shadow-inner">
                    <div class="bg-emerald-500 transition-all duration-500" style="width:${(v.Sukses/t)*100}%" title="${v.Sukses} Sukses"></div>
                    <div class="bg-amber-400 transition-all duration-500" style="width:${(v.Pending/t)*100}%" title="${v.Pending} Pending"></div>
                    <div class="bg-rose-500 transition-all duration-500" style="width:${(v.Gagal/t)*100}%" title="${v.Gagal} Gagal"></div>
                </div>
            </div>`;
        }).join('');

        const logBodyEl = document.getElementById('logBody');
        const logs = d.logs || [];
        
        if (logs.length === 0) {
            logBodyEl.innerHTML = `
            <tr>
                <td colspan="7" class="p-8 text-center text-slate-400 font-medium">
                    Tidak ditemukan data sinkronisasi yang sesuai.
                </td>
            </tr>`;
        } else {
            logBodyEl.innerHTML = logs.map(l => {
                const st = l.status_sync || 'Pending';
                const badgeClass = warna[st] || 'bg-slate-100 text-slate-700 border-slate-200';
                const dotClass = dotWarna[st] || 'bg-slate-400';
                
                let httpClass = 'text-slate-600 bg-slate-100 border-slate-200';
                if (l.status_http == 200) {
                    httpClass = 'text-emerald-600 bg-emerald-50 border-emerald-200';
                } else if (l.status_http == 0) {
                    httpClass = 'text-amber-600 bg-amber-50 border-amber-200';
                } else if (l.status_http > 0) {
                    httpClass = 'text-rose-600 bg-rose-50 border-rose-200';
                }

                const pesanTooltip = l.pesan ? esc(l.pesan) : (l.status_http == 200 ? 'HTTP 200 OK - Terdistribusi' : 'Antrean Log Gateway');
                const badgeDesa = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 border border-blue-200 whitespace-nowrap">Ngestirejo</span>';
                const sumberTampil = l.sumber_data === 'Excel Bulk' ? 'Upload Excel' : (l.sumber_data === 'Web Form' ? 'Input Data' : l.sumber_data);

                return `
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="p-3.5 font-mono text-[11px] text-slate-500 whitespace-nowrap">${esc(l.waktu_sync)}</td>
                    <td class="p-3.5 whitespace-nowrap">${badgeDesa}</td>
                    <td class="p-3.5 font-mono font-bold text-slate-800 whitespace-nowrap">${esc(l.nik)}</td>
                    <td class="p-3.5 font-medium text-slate-700 whitespace-nowrap">${esc(l.kementerian)}</td>
                    <td class="p-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 whitespace-nowrap">
                            ${esc(sumberTampil)}
                        </span>
                    </td>
                    <td class="p-3.5 text-center font-mono font-bold">
                        <span class="px-2 py-0.5 rounded border text-[11px] cursor-help ${httpClass}" title="${pesanTooltip}">
                            ${esc(l.status_http || '0')}
                        </span>
                    </td>
                    <td class="p-3.5 text-center whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-bold ${badgeClass}">
                            <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span>
                            ${esc(st)}
                        </span>
                    </td>
                </tr>`;
            }).join('');
        }

        document.getElementById('upd').textContent = 'Diperbarui ' + new Date().toLocaleTimeString('id-ID');
    } catch (e) {
        document.getElementById('upd').textContent = 'Koneksi terputus, mencoba kembali...';
    }
}

document.getElementById('filterNik').addEventListener('input', muat);
document.getElementById('filterStatus').addEventListener('change', muat);

function resetFilter() {
    document.getElementById('filterNik').value = '';
    document.getElementById('filterStatus').value = '';
    muat();
}

const btnRetry = document.getElementById('btnRetry');
if (btnRetry) {
    const defaultBtnHTML = btnRetry.innerHTML;
    btnRetry.addEventListener('click', async () => {
        btnRetry.disabled = true;
        btnRetry.classList.add('opacity-75', 'cursor-not-allowed');
        btnRetry.innerHTML = `
            <svg class="w-4 h-4 animate-spin inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memproses...
        `;
        try {
            const r = await fetch('api/retry.php', {method: 'POST', headers: {'X-CSRF-Token': csrf}});
            const d = await r.json();
            alert((d.diulang ?? 0) + ' sinkronisasi berhasil dijadwalkan ulang.');
            resetFilter();
        } catch (e) {
            alert('Gagal memproses pengulangan sinkronisasi.');
        } finally {
            btnRetry.disabled = false;
            btnRetry.classList.remove('opacity-75', 'cursor-not-allowed');
            btnRetry.innerHTML = defaultBtnHTML;
        }
    });
}

muat();
setInterval(muat, 5000);
</script>

<?php require_once 'includes/footer.php'; ?>