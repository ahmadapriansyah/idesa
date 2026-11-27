<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Koneksi langsung ke database
$conn = @mysqli_connect('localhost', 'root', '', 'db_idesa');

if (!$conn) {
    if (file_exists(__DIR__ . '/includes/koneksi.php')) {
        require_once __DIR__ . '/includes/koneksi.php';
    }
}

// Fallback helper e()
if (!function_exists('e')) {
    function e($str) {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Jika user SUDAH login, lempar sesuai rolenya
if (isset($_SESSION['user_id'])) {
    if (strtolower($_SESSION['role'] ?? '') === 'kades' || strtolower($_SESSION['username'] ?? '') === 'lurah_ngestirejo') {
        header('Location: laporan.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$error = '';

// 2. Eksekusi Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } elseif ($conn) {
        $sql = "SELECT u.id, u.username, u.nama_operator, u.password, u.role, u.kode_desa, 
                       COALESCE(m.nama_desa, u.kode_desa, 'Pusat') AS nama_desa 
                FROM users u 
                LEFT JOIN master_desa m ON u.kode_desa = m.kode_desa 
                WHERE u.username = ? LIMIT 1";
                
        $st = $conn->prepare($sql);
        $st->bind_param('s', $username);
        $st->execute();
        $user = $st->get_result()->fetch_assoc();
        $st->close();
        
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'] || md5($password) === $user['password'])) {
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['username']      = $user['username'];
            $_SESSION['nama_operator'] = !empty($user['nama_operator']) ? $user['nama_operator'] : $user['username'];
            $_SESSION['role']          = strtolower($user['role']);
            $_SESSION['kode_desa']     = $user['kode_desa'];
            $_SESSION['nama_desa']     = $user['nama_desa'];
            
            // REDIRECT BERBASIS ROLE (RBAC)
            if ($_SESSION['role'] === 'kades' || strtolower($_SESSION['username']) === 'lurah_ngestirejo') {
                header('Location: laporan.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        } else {
            $error = 'Username atau password tidak valid.';
        }
    } else {
        $error = 'Gagal terhubung ke MySQL database (db_idesa).';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Unified SSO - iDesa Gateway</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
        
        <!-- Header Banner Biru Gradasi -->
        <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white p-6 md:p-8 text-center relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 flex items-center justify-center mx-auto mb-3 shadow-inner">
                    <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11R4 4 0 004 7H3m15 7v-2a4 4 0 00-4-4H9m7 4v2a4 4 0 01-4 4H9m11-11v2a4 4 0 01-4 4h-1m-7 4h1m-1 4h1"></path></svg>
                </div>
                <h2 class="text-2xl font-extrabold tracking-tight">iDesa Portal SSO</h2>
                <p class="text-xs text-blue-200 mt-1">Integrasi Data Adminduk & Unified SSO Kependudukan</p>
            </div>
        </div>

        <!-- Form Login -->
        <div class="p-6 md:p-8 space-y-5">
            
            <?php if (!empty($error)): ?>
                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-3.5 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form id="formLogin" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Username Account</label>
                    <input type="text" id="inputUsername" name="username" required placeholder="Masukkan username operator" value="<?= e($_POST['username'] ?? '') ?>" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-medium focus:ring-2 focus:ring-blue-500 outline-none transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" id="inputPassword" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-medium focus:ring-2 focus:ring-blue-500 outline-none transition-colors pr-10">
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="btnSubmit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-md transition-colors text-sm flex justify-center items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Login Unified SSO
                </button>
            </form>

            <!-- Quick Demo Login 3 Roles -->
            <div class="pt-3 border-t border-slate-200">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2.5 text-center">Akun Uji Coba Cepat (Quick Login)</span>
                <div class="grid grid-cols-3 gap-2">
                    <!-- 1. Operator Kalurahan Ngestirejo -->
                    <button type="button" onclick="quickLogin('operator_ngestirejo', '123456')" 
                            class="flex flex-col items-center justify-center gap-1 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold py-2.5 px-2 rounded-xl text-[11px] border border-slate-200 hover:border-blue-300 transition-all shadow-sm">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Operator Desa</span>
                    </button>

                    <!-- 2. Lurah / Kepala Desa Ngestirejo -->
                    <button type="button" onclick="quickLogin('lurah_ngestirejo', '123456')" 
                            class="flex flex-col items-center justify-center gap-1 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold py-2.5 px-2 rounded-xl text-[11px] border border-slate-200 hover:border-blue-300 transition-all shadow-sm">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Kepala Desa</span>
                    </button>

                    <!-- 3. Admin Pusat -->
                    <button type="button" onclick="quickLogin('admin_pusat', '123456')" 
                            class="flex flex-col items-center justify-center gap-1 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold py-2.5 px-2 rounded-xl text-[11px] border border-slate-200 hover:border-blue-300 transition-all shadow-sm">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Admin Pusat</span>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="bg-slate-50 px-6 py-3 border-t border-slate-200 text-center text-[11px] text-slate-400">
            &copy; 2026 iDesa Gateway &bull; Sistem Informasi UDB Surakarta
        </div>
    </div>

<script>
function quickLogin(u, p) {
    const elUser = document.getElementById('inputUsername');
    const elPass = document.getElementById('inputPassword');
    const elBtn = document.getElementById('btnSubmit');
    const elForm = document.getElementById('formLogin');

    if (elUser) elUser.value = u;
    if (elPass) elPass.value = p;
    if (elBtn) elBtn.innerHTML = 'Memproses Login...';
    if (elForm) elForm.submit();
}

function togglePassword() {
    const pwd = document.getElementById('inputPassword');
    if (pwd) {
        pwd.type = pwd.type === 'password' ? 'text' : 'password';
    }
}
</script>

</body>
</html>