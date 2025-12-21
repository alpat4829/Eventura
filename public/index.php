<?php
// public/index.php
require_once '../includes/functions.php';
$pdo = get_pdo();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- 1. LOGIKA AJAX HANDLER ---
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    $search = $_GET['search'] ?? '';
    $category_id = $_GET['category'] ?? '';
    $sort = $_GET['sort'] ?? 'newest';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 6;
    $offset = ($page - 1) * $limit;

    $where = ["e.status = 'approved'"];
    $params = [];

    if (!empty($search)) {
        $where[] = "e.title LIKE ?";
        $params[] = "%$search%";
    }
    if (!empty($category_id)) {
        $where[] = "e.category_id = ?";
        $params[] = $category_id;
    }

    $order_by = "e.created_at DESC";
    if ($sort == 'near') $order_by = "e.start_date_time ASC";
    if ($sort == 'cheap') $order_by = "e.price ASC";

    $where_sql = implode(" AND ", $where);

    $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM events e WHERE $where_sql");
    $stmt_count->execute($params);
    $total_events = $stmt_count->fetchColumn();
    $total_pages = ceil($total_events / $limit);

    $sql = "SELECT e.*, u.first_name AS organizer_name, c.name AS category_name
            FROM events e
            JOIN users u ON e.organizer_id = u.id
            JOIN categories c ON e.category_id = c.id
            WHERE $where_sql
            ORDER BY $order_by
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $ajax_events = $stmt->fetchAll();

    if (empty($ajax_events)) {
        echo '<div class="col-12 text-center py-5"><h4 class="text-muted">Event tidak ditemukan.</h4></div>';
    } else {
        foreach ($ajax_events as $event) {
            $price = $event['is_free'] ? 'Gratis' : 'Rp ' . number_format($event['price'], 0, ',', '.');
            $date = date('d M, H:i', strtotime($event['start_date_time']));
?>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="course-item bg-light h-100 shadow-sm overflow-hidden" style="border-radius: 15px;">
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid w-100" src="<?php echo htmlspecialchars($event['image_url']); ?>" style="height: 240px; object-fit: cover;">
                        <div class="bg-white text-primary fw-bold position-absolute top-0 start-0 m-3 py-1 px-3 rounded-pill" style="font-size: 0.8rem;">
                            <?php echo htmlspecialchars($event['category_name']); ?>
                        </div>
                        <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                            <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Detail</a>
                            <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;"><?php echo isset($_SESSION['user_id']) ? 'Gabung' : 'Masuk'; ?></a>
                        </div>
                    </div>
                    <div class="text-center p-4 pb-0">
                        <h3 class="mb-2 text-primary"><?php echo $price; ?></h3>
                        <h5 class="mb-4 text-truncate"><?php echo htmlspecialchars($event['title']); ?></h5>
                    </div>
                    <div class="d-flex border-top bg-white">
                        <small class="flex-fill text-center border-end py-2"><i class="fa fa-calendar-alt text-primary me-2"></i><?php echo $date; ?></small>
                        <small class="flex-fill text-center border-end py-2 text-truncate px-2"><i class="fa fa-map-marker-alt text-primary me-2"></i><?php echo htmlspecialchars($event['location']); ?></small>
                        <small class="flex-fill text-center py-2 text-truncate px-2"><i class="fa fa-user text-primary me-2"></i><?php echo htmlspecialchars($event['organizer_name']); ?></small>
                    </div>
                </div>
            </div>
<?php
        }
        echo "<input type='hidden' id='ajax-total-pages' value='$total_pages'>";
        echo "<input type='hidden' id='ajax-current-page' value='$page'>";
    }
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Eventura - Petualangan Event</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="icon" href="assets/img/thislogo.png" type="image/png">

    <!-- Google Web Fonts -->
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
    <style>
        /* 🟢 MODERN DROPDOWN & FILTER CSS */
        .filter-section-container {
            background: #ffffff;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 40px;
            position: relative;
            z-index: 10;
            border: 1px solid #f0f0f0;
        }

        .input-icon-wrapper {
            position: relative;
            width: 100%;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #06BBCC;
            z-index: 10;
        }

        .modern-filter-control {
            border-radius: 50px !important;
            height: 55px !important;
            padding-left: 50px !important;
            padding-right: 20px !important;
            border: 1px solid #eef0f2 !important;
            background-color: #f8f9fa !important;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .modern-filter-control:focus {
            background-color: #fff !important;
            border-color: #06BBCC !important;
            box-shadow: 0 0 0 4px rgba(6, 187, 204, 0.1) !important;
        }

        /* Customizing the Select arrows */
        select.modern-filter-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 16px 12px;
            padding-right: 45px !important;
        }

        /* Pagination Style */
        .pagination .page-link {
            border-radius: 50px;
            margin: 0 4px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #444;
            border: 1px solid #eee;
        }

        .pagination .page-item.active .page-link {
            background-color: #06BBCC;
            border-color: #06BBCC;
            color: #fff;
            box-shadow: 0 4px 10px rgba(6, 187, 204, 0.3);
        }

        #loader {
            display: none;
            text-align: center;
            width: 100%;
            padding: 40px;
        }

        .course-item:hover {
            transform: translateY(-8px);
        }
    </style>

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
    <!-- Event Listing Section -->
    <div class="container-xxl py-5" id="events-section">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Daftar Event</h6>
                <h1 class="mb-5">Event Terbaru & Populer</h1>
            </div>

            <!-- 🟢 FILTER & SEARCH MODERN (INSTANT) -->
            <div class="filter-section-container wow fadeInUp" data-wow-delay="0.2s">
                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="input-icon-wrapper">
                            <i class="fa fa-search"></i>
                            <input type="text" id="search-input" class="form-control modern-filter-control" placeholder="Cari nama event...">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="input-icon-wrapper">
                            <i class="fa fa-th-large"></i>
                            <select id="category-select" class="form-select modern-filter-control">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="input-icon-wrapper">
                            <i class="fa fa-sort-amount-down"></i>
                            <select id="sort-select" class="form-select modern-filter-control">
                                <option value="newest">Terbaru</option>
                                <option value="near">Waktu Terdekat</option>
                                <option value="cheap">Harga Termurah</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <button onclick="resetFilters()" class="btn btn-outline-primary w-100 h-100 rounded-pill fw-bold transition">Reset</button>
                    </div>
                </div>
            </div>

            <div id="loader">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-secondary">Sedang mencari...</p>
            </div>

            <div class="row g-4 justify-content-center" id="event-grid-container">
                <!-- Hasil AJAX Masuk Sini -->
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <ul class="pagination justify-content-center" id="paging-container"></ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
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
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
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
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">&copy; <a class="border-bottom" href="#">Eventura Project</a>, All Right Reserved.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/wow/wow.min.js"></script>
    <script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        let typingTimer;

        function loadEvents(page = 1) {
            const search = $('#search-input').val();
            const category = $('#category-select').val();
            const sort = $('#sort-select').val();
            const grid = $('#event-grid-container');
            const loader = $('#loader');
            loader.show();
            grid.css('opacity', '0.5');
            $.ajax({
                url: 'index.php',
                type: 'GET',
                data: {
                    ajax: 1,
                    search: search,
                    category: category,
                    sort: sort,
                    page: page
                },
                success: function(response) {
                    loader.hide();
                    grid.css('opacity', '1');
                    grid.html(response);
                    const totalPages = $('#ajax-total-pages').val();
                    renderPaging(parseInt(totalPages), page);
                    new WOW().init();
                }
            });
        }

        function renderPaging(total, current) {
            const container = $('#paging-container');
            let html = '';
            if (total <= 1) {
                container.html('');
                return;
            }
            for (let i = 1; i <= total; i++) {
                html += `<li class="page-item ${i === current ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0)" onclick="loadEvents(${i})">${i}</a>
                         </li>`;
            }
            container.html(html);
        }

        function resetFilters() {
            $('#search-input').val('');
            $('#category-select').val('');
            $('#sort-select').val('newest');
            loadEvents(1);
        }
        $(document).ready(function() {
            loadEvents(1);
            $('#search-input').on('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => loadEvents(1), 500);
            });
            $('#category-select, #sort-select').on('change', () => loadEvents(1));
        });
    </script>

    <?php if (isset($_SESSION['login_success'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire('Berhasil!', 'Selamat datang kembali!', 'success');
        </script>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>
</body>

</html>