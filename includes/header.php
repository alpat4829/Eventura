<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = $is_logged_in && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Eventura - Petualangan Event</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="icon" href="../public/assets/img/thislogo.png" type="image/png">

    <!-- Google Web Fonts (Sesuai Template) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- 🟢 PENTING: Tambahkan Kembali Tailwind CSS -->
    <!-- Diperlukan agar halaman Create Event & Login/Register tetap bagus -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi agar Tailwind tidak merusak style Bootstrap (Opsional tapi disarankan) -->
    <script>
        tailwind.config = {
            // Prefix 'tw-' bisa digunakan jika ingin memisahkan class, tapi karena kode create-event
            // sudah pakai class biasa, kita biarkan default.
            // corePlugins: {
            //    preflight: false, // Set true jika tampilan create-event hancur, set false jika landing page hancur
            // }
        }
    </script>
    
    <style>
        /* Perbaikan konflik kecil antara Bootstrap dan Tailwind */
        .navbar { z-index: 50; } /* Pastikan navbar selalu di atas */
        
        /* Kembalikan style link default yang mungkin di-reset Tailwind */
        a { text-decoration: none; }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary">Eventura</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link active">Home</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="create-event.php" class="nav-item nav-link">Buat Event</a>
                    <a href="my-profile.php" class="nav-item nav-link">Profil Saya</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin-dashboard.php" class="nav-item nav-link text-danger">Admin</a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-item nav-link">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="nav-item nav-link">Masuk</a>
                <?php endif; ?>
            </div>
            <!-- Tombol Daftar hanya muncul jika belum login -->
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Daftar Sekarang<i class="fa fa-arrow-right ms-3"></i></a>
            <?php endif; ?>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Container Utama -->
    <!-- Kita hapus class 'container' Bootstrap di sini karena di index.php (Hero Section) 
         kita butuh lebar penuh (full width). Halaman lain bisa mengatur containernya sendiri. -->
    <div class="mt-0">