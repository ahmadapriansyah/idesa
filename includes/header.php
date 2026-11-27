<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();

$halaman  = basename($_SERVER['SCRIPT_NAME']);
$role     = strtolower(trim($_SESSION['role'] ?? ''));
$username = strtolower(trim($_SESSION['username'] ?? ''));

// DOUBLE-LOCK RBAC: Kunci berdasarkan role 'kades' ATAU username 'lurah_ngestirejo'
if ($role === 'kades' || $username === 'lurah_ngestirejo') {
    if ($halaman !== 'laporan.php') {
        header('Location: laporan.php');
        exit;
    }
    $menu = [
        'laporan.php' => 'Laporan',
    ];
} else {
    $menu = [
        'dashboard.php'       => 'Dashboard',
        'sso_portal.php'      => 'Portal SSO',
        'form_web_ringan.php' => 'Manajemen Pengelolaan Data Penduduk',
        'form_excel.php'      => 'Upload Data Penduduk Berbasis Excel',
        'laporan.php'         => 'Laporan',
        'docs_api.php'        => 'Spesifikasi API',
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf" content="<?= e(csrf_token()) ?>">
    <title><?= e($judul ?? 'iDesa') ?> - iDesa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
<nav class="bg-blue-800 text-white px-6 py-4 flex flex-wrap justify-between items-center gap-2 shadow">
    <h1 class="text-xl font-bold">iDesa Gateway</h1>
    <div class="text-sm">
        <?= e($_SESSION['nama_operator'] ?? $_SESSION['username'] ?? 'User') ?> (<b><?= e($_SESSION['nama_desa'] ?? 'Kalurahan Ngestirejo') ?></b>)
        <a href="logout.php" class="text-red-300 font-semibold underline ml-2">Logout</a>
    </div>
</nav>
<div class="p-6 max-w-7xl mx-auto">
    <div class="flex flex-wrap gap-2 mb-6">
        <?php foreach ($menu as $f => $t): ?>
            <a href="<?= $f ?>" class="px-4 py-2 rounded font-semibold text-sm <?= $halaman === $f ? 'bg-blue-600 text-white' : 'bg-white border text-gray-700 hover:bg-gray-50' ?>"><?= $t ?></a>
        <?php endforeach; ?>
    </div>