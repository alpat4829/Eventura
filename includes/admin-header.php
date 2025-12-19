<?php
// includes/admin-header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Halaman Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Eventura</title>
     <link rel="icon" href="../public/assets/img/thislogo.png" type="image/png">
    <!-- Font Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome & Tailwind -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F3F4F6; }
        /* Scrollbar Halus */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Menghindari konflik Bootstrap jika terpanggil */
        .container { max-width: none !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
    </style>
</head>
<body class="flex h-screen overflow-hidden m-0 p-0">

    <!-- 🟢 SIDEBAR (KIRI - Lebar Tetap) -->
    <aside class="w-72 bg-white border-r border-gray-200 hidden md:flex flex-col flex-shrink-0">
        <!-- Logo Area -->
        <div class="h-20 flex items-center px-8 border-b border-gray-100 flex-shrink-0">
            <h1 class="text-2xl font-extrabold text-indigo-600 tracking-tight flex items-center gap-2">
                <i class="fa fa-calendar-check"></i> Eventura
            </h1>
        </div>

        <!-- Menu Items -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="admin-dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition <?php echo ($current_page == 'admin-dashboard.php') ? 'bg-green-50 text-green-700' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'; ?>">
                <i class="fa fa-th-large w-5 text-center"></i>
                Dashboard
            </a>

            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Manajemen</p>
            
            <a href="admin-events.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition <?php echo ($current_page == 'admin-events.php') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'; ?>">
                <i class="fa fa-calendar-alt w-5 text-center"></i>
                Kelola Event
            </a>

            <a href="admin-users.php" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition">
                <i class="fa fa-users w-5 text-center"></i>
                Kelola User
            </a>

            <a href="admin-categories.php" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition">
                <i class="fa fa-tags w-5 text-center"></i>
                Kategori
            </a>

            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Akun</p>
            
            <a href="index.php" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition">
                <i class="fa fa-home w-5 text-center"></i>
                Halaman Utama
            </a>
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 hover:text-red-700 rounded-xl font-medium transition">
                <i class="fa fa-sign-out-alt w-5 text-center"></i>
                Logout
            </a>
        </nav>

        <!-- User Mini Profile -->
        <div class="p-4 border-t border-gray-100 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                    <?php echo substr($_SESSION['first_name'], 0, 1); ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-gray-900 truncate"><?php echo htmlspecialchars($_SESSION['first_name']); ?></p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- 🟢 KONTEN UTAMA WRAPPER (KANAN - Melebar Sesuai Sisa Ruang) -->
    <main class="flex-1 flex flex-col min-w-0 bg-gray-50">
        
        <!-- Top Bar -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-gray-500 focus:outline-none">
                    <i class="fa fa-bars text-xl"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800 truncate">
                    <?php 
                        if ($current_page == 'admin-dashboard.php') echo "Dashboard Overview";
                        elseif ($current_page == 'admin-events.php') echo "Kelola Registrasi Event";
                        else echo "Admin Panel";
                    ?>
                </h2>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden lg:block">
                    <i class="fa fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Cari data..." class="pl-10 pr-4 py-2 bg-gray-100 border-none rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition w-64">
                </div>
                <button class="relative text-gray-500 hover:text-gray-700 transition">
                    <i class="fa fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
            </div>
        </header>

        <!-- Area Scroll Konten -->
        <div class="flex-1 overflow-y-auto p-8 min-w-0">