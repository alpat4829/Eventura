<?php
// public/index.php
require_once '../includes/functions.php';
$pdo = get_pdo();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Ambil Parameter Pencarian (Opsional)
$search = $_GET['search'] ?? '';

// 2. Ambil Data Event dari Database dengan filter STATUS 'approved'
$events = [];
try {
    // Menambahkan filter e.status = 'approved' agar event pending tidak tampil
    $sql = "
        SELECT 
            e.*, 
            u.first_name AS organizer_name, 
            c.name AS category_name
        FROM events e
        JOIN users u ON e.organizer_id = u.id
        JOIN categories c ON e.category_id = c.id
        WHERE e.status = 'approved'
    ";

    // Logika jika ada pencarian judul
    if (!empty($search)) {
        $sql .= " AND e.title LIKE :search";
    }

    $sql .= " ORDER BY e.start_date_time ASC";

    $stmt = $pdo->prepare($sql);

    if (!empty($search)) {
        $stmt->bindValue(':search', '%' . $search . '%');
    }

    $stmt->execute();
    $events = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error diam-diam
}

?>
<!DOCTYPE html>
<html lang="en">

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
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Daftar Sekarang<i class="fa fa-arrow-right ms-3"></i></a>
            <?php endif; ?>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Carousel Start (Hero Section dari Template) -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="assets/img/eventa.png" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Eventura </h5>
                                <h1 class="display-3 text-white animated slideInDown">Manajemen Event Platform Terbaik</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Temukan event event menarik, abadikan moment, dan jadilah bagian dari komunitas.</p>
                                <a href="#events-section" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft rounded-pill">Explore Sekarang</a>
                                <a href="register.php" class="btn btn-light py-md-3 px-md-5 animated slideInRight rounded-pill">Join Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="assets/img/image.png" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Education</h5>
                                <h1 class="display-3 text-white animated slideInDown">Dapatkan Ilmu dan Pengalaman Menarik</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Ikuti berbagai seminar dan workshop dari orang-orang berpengalaman</p>
                                <a href="#events-section" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft rounded-pill">Explore Sekarang</a>
                                <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight rounded-pill">Join Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="assets/img/sekolah.png" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Komunitas</h5>
                                <h1 class="display-3 text-white animated slideInDown">Terhubung dan Berkembang</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Bergabunglah dengan komunitas orang-orang yang memiliki minat yang sama</p>
                                <a href="#events-section" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft rounded-pill">Explore Sekarang</a>
                                <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight rounded-pill">Join Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Service Start (Fitur Unggulan) -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <h5 class="mb-3">Event Edukasi</h5>
                            <p>Temukan berbagai seminar dan workshop untuk meningkatkan skill Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <h5 class="mb-3">Akses Online</h5>
                            <p>Ikuti webinar dan event virtual dari mana saja dengan mudah.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-users text-primary mb-4"></i>
                            <h5 class="mb-3">Komunitas</h5>
                            <p>Terhubung dengan orang-orang yang memiliki minat yang sama.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-calendar-alt text-primary mb-4"></i>
                            <h5 class="mb-3">Jadwal Rapi</h5>
                            <p>Atur jadwal kegiatanmu dengan sistem manajemen event yang efisien.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100 " src="assets/img/thislogo.png" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to Eventura</h1>
                    <p class="mb-4">Eventura, sebuah aplikasi web, diusulkan sebagai solusi terpusat untuk mempermudah penyelenggaraan event. Aplikasi ini memiliki fitur manajemen, dukungan untuk event gratis dan berbayar, serta kontrol penuh bagi pengguna terhadap event yang mereka buat. Tujuan utamanya adalah untuk meningkatkan efisiensi proses event, baik bagi penyelenggara maupun peserta.</p>

                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Sentralisasi Informasi Event</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Manajemen Event </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Monetisasi </p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Otomasi Pendaftaran</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Ilmu dan Pengalaman</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Penjadwalan tepat</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2 rounded-pill" href="#events-section">Explore sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 🟢 EVENT LISTING DARI PHP (Digabung dengan Style Template) -->
    <div class="container-xxl py-5" id="events-section">
        <div class="container">

            <!-- Judul Section -->
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Daftar Event</h6>
                <h1 class="mb-5">Event Terbaru & Populer</h1>
            </div>

            <!-- Grid Card Event -->
            <div class="row g-4 justify-content-center">

                <?php if (empty($events)): ?>
                    <div class="col-12 text-center">
                        <div class="alert alert-info" role="alert">
                            <h4 class="alert-heading">Belum ada event!</h4>
                            <p>Saat ini belum ada event yang tersedia atau diverifikasi. Jadilah yang pertama membuat event!</p>
                            <hr>
                            <a href="create-event.php" class="btn btn-primary">Buat Event Sekarang</a>
                        </div>
                    </div>
                <?php else: ?>

                    <?php foreach ($events as $event): ?>
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="course-item bg-light h-100 shadow-sm overflow-hidden" style="border-radius: 15px;">

                                <!-- 1. Gambar Event -->
                                <div class="position-relative overflow-hidden">
                                    <img class="img-fluid w-100" src="<?php echo htmlspecialchars($event['image_url']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" style="height: 240px; object-fit: cover;">

                                    <!-- Badge Kategori di Atas Gambar -->
                                    <div class="bg-white text-primary fw-bold position-absolute top-0 start-0 m-3 py-1 px-3 rounded-pill" style="border-radius: 8px;">
                                        <?php echo htmlspecialchars($event['category_name']); ?>
                                    </div>

                                    <!-- Overlay Tombol -->
                                    <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                        <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Lihat Detail</a>
                                        <?php if (isset($_SESSION['user_id'])): ?>
                                            <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Gabung</a>
                                        <?php else: ?>
                                            <a href="login.php" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Masuk</a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- 2. Konten Card -->
                                <div class="text-center p-4 pb-0">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h3 class="mb-0 text-primary">
                                            <?php echo $event['is_free'] ? 'Gratis' : 'Rp ' . number_format($event['price'], 0, ',', '.'); ?>
                                        </h3>
                                    </div>

                                    <!-- Judul Event -->
                                    <h5 class="mb-4 text-truncate" title="<?php echo htmlspecialchars($event['title']); ?>">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                    </h5>
                                </div>

                                <!-- 3. Footer Card (Info Tambahan) -->
                                <div class="d-flex border-top bg-white">
                                    <!-- Tanggal -->
                                    <small class="flex-fill text-center border-end py-2">
                                        <i class="fa fa-calendar-alt text-primary me-2"></i>
                                        <?php echo date('d M, H:i', strtotime($event['start_date_time'])); ?>
                                    </small>

                                    <!-- Lokasi -->
                                    <small class="flex-fill text-center border-end py-2 text-truncate" style="max-width: 100px;" title="<?php echo htmlspecialchars($event['location']); ?>">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i>
                                        <?php echo htmlspecialchars($event['location']); ?>
                                    </small>

                                    <!-- Organizer -->
                                    <small class="flex-fill text-center py-2 text-truncate" style="max-width: 100px;">
                                        <i class="fa fa-user text-primary me-2"></i>
                                        <?php echo htmlspecialchars($event['organizer_name']); ?>
                                    </small>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Jalan Eventura No. 123, Padang</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+62 8526 3404 655</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>eventura@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Dapatkan info event terbaru langsung di inbox Anda.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Email Anda">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Daftar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">Eventura Project</a>, All Right Reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/wow/wow.min.js"></script>
    <script src="assets/lib/easing/easing.min.js"></script>
    <script src="assets/lib/waypoints/waypoints.min.js"></script>
    <script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="assets/js/main.js"></script>

    <!-- 🟢 NOTIFIKASI LOGIN -->
    <?php if (isset($_SESSION['login_success']) && $_SESSION['login_success']): ?>
        <?php unset($_SESSION['login_success']); ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: 'Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!'
                });
            });
        </script>
    <?php endif; ?>
</body>

</html>