<?php
// public/register.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../includes/functions.php';
$pdo = get_pdo();

$error = '';
$success = false;

$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($first_name) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Mohon lengkapi semua data.";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak sesuai.";
    } elseif (strlen($password) < 6) {
        $error = "Password harus minimal 6 karakter.";
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetchColumn() > 0) {
                $error = "Username atau Email sudah terdaftar.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (first_name, last_name, username, email, password, role) VALUES (?, ?, ?, ?, ?, 'user')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$first_name, $last_name, $username, $email, $hashed_password]);

                $success = true; 
                $first_name = $last_name = $username = $email = '';
            }
        } catch (Exception $e) {
            $error = "Terjadi kesalahan sistem. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventura - Daftar Akun</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

<!-- BACKGROUND: SPLASH.JPG -->
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 
            bg-[url('assets/img/splash.jpg')] bg-cover bg-center bg-no-repeat fixed inset-0 z-0">
    <!-- Overlay Putih dengan Blur -->
    <div class="absolute inset-0 bg-white/30 backdrop-blur-md"></div>
</div>

<!-- KARTU UTAMA -->
<!-- 🟢 DIPERBAIKI: Ditambahkan 'flex items-center justify-center min-h-screen' agar di tengah vertikal -->
<!-- Ditambahkan px-4 agar ada jarak di layar mobile -->
<div class="relative z-10 w-full max-w-4xl mx-auto flex items-center justify-center min-h-screen px-4">
    
    <div class="w-full flex bg-white rounded-3xl shadow-2xl overflow-hidden border border-white/50 min-h-[550px]">

        <?php if ($success): ?>
            <!-- TAMPILAN SUKSES -->
            <div class="w-full flex flex-col items-center justify-center text-center p-12 animate-fade-in-up">
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6 shadow-inner">
                    <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-3">Pendaftaran Berhasil!</h2>
                <p class="text-lg text-gray-500 mb-8 max-w-md">
                    Akun Eventura Anda telah siap. Silakan masuk untuk memulai perjalanan event Anda.
                </p>
                <a href="login.php" class="px-10 py-3 rounded-full bg-green-600 text-white font-bold text-lg shadow-lg hover:bg-green-700 transition duration-300 transform hover:-translate-y-1">
                    MASUK SEKARANG →
                </a>
            </div>

        <?php else: ?>
            <!-- TAMPILAN FORM -->
            
            <!-- Bagian Kiri: Ilustrasi & Logo -->
            <div class="hidden md:flex w-5/12 bg-indigo-50 items-center justify-center p-8 relative overflow-hidden">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-purple-200 rounded-full mix-blend-multiply filter blur-2xl opacity-60"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-indigo-200 rounded-full mix-blend-multiply filter blur-2xl opacity-60"></div>
                
                <div class="relative z-10 text-center">
                    <div class="w-40 h-40 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl mx-auto mb-6 overflow-hidden">
                         <img src="assets/img/thislogo.png" alt="Logo Eventura" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-2xl font-bold text-indigo-900 mb-1">Gabung ke Eventura</h3>
                    <p class="text-sm text-indigo-600 font-medium">Platform event terbaik.</p>
                </div>
            </div>

            <!-- Bagian Kanan: Form Input -->
            <div class="w-full md:w-7/12 p-8 lg:p-10 bg-white/95">
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Daftar Akun</h2>
                    <p class="text-gray-500 mt-1 text-sm">Lengkapi data diri untuk mendaftar ke Eventura.</p>
                </div>

                <?php if ($error): ?>
                    <div class="mb-5 bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded shadow-sm">
                        <p class="font-bold text-xs uppercase mb-1">Gagal Mendaftar</p>
                        <p class="text-sm"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Nama Depan</label>
                            <input type="text" name="first_name" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="Joko" value="<?php echo htmlspecialchars($first_name); ?>">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Nama Belakang</label>
                            <input type="text" name="last_name" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="Widodo" value="<?php echo htmlspecialchars($last_name); ?>">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Username</label>
                        <input type="text" name="username" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="joko_keren123" value="<?php echo htmlspecialchars($username); ?>">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="nama@email.com" value="<?php echo htmlspecialchars($email); ?>">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Password</label>
                            <input type="password" name="password" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="********">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Konfirmasi</label>
                            <input type="password" name="confirm_password" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white focus:ring-0 transition text-sm" ="********">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-3.5 px-6 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5 tracking-wide">
                            DAFTAR SEKARANG
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Sudah punya akun? 
                    <a href="login.php" class="font-bold text-indigo-600 hover:text-indigo-800 transition underline decoration-2 underline-offset-4">Masuk di sini</a>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>