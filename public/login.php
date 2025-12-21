<?php
// public/login.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Tidak perlu require header.php atau footer.php
require_once '../includes/functions.php';
$pdo = get_pdo();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT id, first_name, password, role FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['role'] = $user['role'];

                // 🟢 TAMBAHAN: Set Flash Message untuk Notifikasi Sukses
                $_SESSION['login_success'] = true;

                if ($user['role'] === 'admin') {
                    header("Location: admin-dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $error = "Username atau password salah.";
            }
        } catch (Exception $e) {
            $error = "Terjadi kesalahan sistem. Coba lagi.";
        }
    } else {
        $error = "Semua field harus diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventura - Member Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="assets/img/thislogo.png" type="image/png">
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- BACKGROUND BARU: SPLASH.JPG -->
    <!-- Menggunakan assets/img/splash.jpg sebagai background fixed -->
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 
            bg-[url('assets/img/splash.jpg')] bg-cover bg-center bg-no-repeat fixed inset-0 z-0">
        <!-- Overlay Blur & Warna Putih Transparan untuk Keterbacaan -->
        <div class="absolute inset-0 bg-white/30 backdrop-blur-md"></div>
    </div>

    <!-- KARTU LOGIN (Relative z-10 agar di atas background) -->
    <div class="relative z-10 w-full max-w-4xl mx-auto flex items-center justify-center min-h-screen">

        <div class="w-full flex bg-white rounded-3xl shadow-2xl overflow-hidden border border-white/60">

            <!-- BAGIAN LOGO (KIRI) -->
            <div class="hidden md:flex w-1/2 p-12 bg-indigo-50 items-center justify-center relative">
                <!-- Efek Dekorasi Belakang Logo -->
                <div class="absolute w-64 h-64 bg-purple-300 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-blob"></div>
                <div class="absolute w-64 h-64 bg-indigo-300 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-blob animation-delay-2000 bottom-10 right-10"></div>

                <div class="relative w-48 h-48 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl overflow-hidden z-10">
                    <!-- Pastikan file thislogo.png ada di public/assets/img/ -->
                    <img src="assets/img/thislogo.png" alt="Logo Eventura" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- BAGIAN FORM (KANAN) -->
            <div class="w-full md:w-1/2 p-12 space-y-6 bg-white/90 backdrop-blur-sm">
                <div class="text-left">
                    <h2 class="text-4xl font-bold text-gray-900 tracking-tight">Login Website</h2>
                    <p class="text-sm text-gray-500 mt-2">Masuk ke Eventura</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm" role="alert">
                        <p class="font-bold text-xs uppercase">Error</p>
                        <p class="text-sm"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                                </svg>
                            </span>
                            <input id="username" name="username" type="text" autocomplete="username" required
                                class="block w-full pl-10 pr-4 py-3 border-gray-200 rounded-lg bg-gray-50 text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1s3.1 1.39 3.1 3.1v2z"></path>
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="block w-full pl-10 pr-4 py-3 border-gray-200 rounded-lg bg-gray-50 text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors"
                                placeholder="********">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-4 border border-transparent rounded-lg shadow-lg text-sm font-bold text-white bg-green-500 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all transform hover:-translate-y-0.5">
                            LOGIN SEKARANG
                        </button>
                    </div>
                </form>

                <div class="text-center pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-600">
                        Belum punya akun?
                        <a href="register.php" class="text-indigo-600 hover:text-indigo-800 font-bold transition-colors">
                            Buat Akun Baru →
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>