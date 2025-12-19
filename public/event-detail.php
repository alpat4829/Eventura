<?php
// public/event-detail.php
require_once '../includes/functions.php';
$pdo = get_pdo();

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Ambil ID Event dari URL
$event_id = $_GET['id'] ?? null;

if (!$event_id) {
    header("Location: index.php");
    exit;
}

// 2. Ambil Detail Event Utama
try {
    $stmt = $pdo->prepare("
        SELECT 
            e.*, 
            u.first_name AS organizer_name, 
            c.name AS category_name,
            c.id as cat_id
        FROM events e
        JOIN users u ON e.organizer_id = u.id
        JOIN categories c ON e.category_id = c.id
        WHERE e.id = ?
    ");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        echo "Event tidak ditemukan.";
        exit;
    }

    // 3. Ambil Related Events
    $stmt_related = $pdo->prepare("
        SELECT 
            e.*, 
            u.first_name AS organizer_name, 
            c.name AS category_name
        FROM events e
        JOIN users u ON e.organizer_id = u.id
        JOIN categories c ON e.category_id = c.id
        WHERE e.category_id = ? AND e.id != ?
        ORDER BY e.start_date_time ASC
        LIMIT 3
    ");
    $stmt_related->execute([$event['cat_id'], $event_id]);
    $related_events = $stmt_related->fetchAll();

    // 4. CEK APAKAH USER SUDAH TERDAFTAR (Logika Midtrans)
    $is_registered = false;
    $registration_status = '';
    $order_id = '';

    if (isset($_SESSION['user_id'])) {
        $stmt_check = $pdo->prepare("SELECT order_id, payment_status FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt_check->execute([$_SESSION['user_id'], $event_id]);
        $existing_reg = $stmt_check->fetch();

        if ($existing_reg) {
            $is_registered = true;
            $registration_status = $existing_reg['payment_status'];
            $order_id = $existing_reg['order_id'];
        }
    }

} catch (Exception $e) {
    echo "Terjadi kesalahan sistem.";
    exit;
}

include '../includes/header.php'; 
?>

<style>
    body { background-color: #f9fafb; }
    .event-banner {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .sidebar-card {
        position: sticky;
        top: 100px;
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        border: 1px solid #f3f4f6;
    }
    .related-card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: white;
        border: 1px solid #f3f4f6;
    }
    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    /* Tab Active Styles */
    .tab-btn.active {
        color: #4f46e5; /* Indigo-600 */
        border-bottom: 2px solid #4f46e5;
        background-color: #eef2ff; /* Indigo-50 */
        font-weight: 700;
    }
    /* Konten Tab */
    .tab-content { display: none; }
    .tab-content.active { display: block; }
</style>

<div class="container py-5">
    
    <!-- BREADCRUMB -->
    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="index.php" class="hover:text-indigo-600">Home</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="mx-2">></span>
                    <span class="text-gray-500">Event</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="mx-2">></span>
                    <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($event['title']); ?></span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- HEADER INFO -->
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight"><?php echo htmlspecialchars($event['title']); ?></h1>
        
        <div class="flex flex-col md:flex-row gap-4 md:gap-8 text-gray-600 text-sm md:text-base">
            <div class="flex items-center gap-2">
                <i class="fa fa-clock text-indigo-500"></i>
                <span>
                    <?php 
                        $start = strtotime($event['start_date_time']);
                        $end = strtotime($event['end_date_time']);
                        echo date('d M Y, H:i', $start) . ' WIB - ' . date('d M Y, H:i', $end) . ' WIB';
                    ?>
                </span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa fa-map-marker-alt text-indigo-500"></i>
                <span><?php echo htmlspecialchars($event['location']); ?></span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa fa-user text-indigo-500"></i>
                <span>By <?php echo htmlspecialchars($event['organizer_name']); ?></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-16">
        
        <!-- KOLOM KIRI (GAMBAR & DESKRIPSI) -->
        <div class="lg:col-span-2">
            <div class="relative mb-10 group">
                <img src="<?php echo htmlspecialchars($event['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($event['title']); ?>" 
                     class="event-banner">
                
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-sm font-bold text-indigo-600 shadow-sm">
                    <?php echo htmlspecialchars($event['category_name']); ?>
                </div>
            </div>

            <!-- TAB NAVIGASI INTERAKTIF -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex border-b border-gray-100">
                    <button onclick="switchTab('desc')" id="tab-desc" 
                            class="tab-btn active flex-1 py-4 text-center font-medium text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition">
                        Description
                    </button>
                    
                    <button onclick="switchTab('ticket')" id="tab-ticket" 
                            class="tab-btn flex-1 py-4 text-center font-medium text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition">
                        URL Info
                    </button>
                </div>
                
                <!-- KONTEN DESKRIPSI (Default Active) -->
                <div id="content-desc" class="tab-content active p-8 animate-fade-in">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">About Event</h3>
                    <div class="prose max-w-none text-gray-600 leading-relaxed whitespace-pre-line">
                        <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                    </div>
                </div>

                <!-- KONTEN TICKET URL (Hidden by default) -->
                <div id="content-ticket" class="tab-content p-8 animate-fade-in text-center">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">External Link</h3>
                    
                    <?php if (!empty($event['url'])): ?>
                        <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100 inline-block w-full text-left">
                            <p class="text-gray-600 mb-2">Event ini memiliki halaman pendaftaran atau informasi eksternal. Silakan kunjungi tautan berikut:</p>
                            
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg border border-gray-200 mb-4">
                                <i class="fas fa-link text-indigo-500"></i>
                                <span class="text-sm text-gray-500 truncate font-mono select-all">
                                    <?php echo htmlspecialchars($event['url']); ?>
                                </span>
                            </div>

                            <a href="<?php echo htmlspecialchars($event['url']); ?>" target="_blank" 
                               class="block w-full text-center py-3 rounded-lg bg-indigo-600 text-white font-bold shadow-md hover:bg-indigo-700 transition transform hover:-translate-y-0.5">
                                Kunjungi URL Event <i class="fas fa-external-link-alt ml-2"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="bg-gray-50 rounded-xl p-8 border border-gray-200 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-200 mb-4">
                                <i class="fas fa-link-slash text-gray-400 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-700 mb-2">Tidak Ada Tautan Eksternal</h4>
                            <p class="text-gray-500 text-sm">Penyelenggara tidak menyertakan URL eksternal untuk event ini.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- KOLOM KANAN (SIDEBAR) -->
        <div class="lg:col-span-1">
            <div class="sidebar-card">
                <div class="text-center">
                    <p class="text-gray-500 mb-2">Biaya Registrasi</p>
                    <h2 class="text-4xl font-extrabold text-indigo-600 mb-6">
                        <?php echo $event['is_free'] ? 'GRATIS' : 'Rp ' . number_format($event['price'], 0, ',', '.'); ?>
                    </h2>

                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <!-- Belum Login -->
                        <p class="text-gray-600 mb-6 font-medium">Login terlebih dahulu untuk registrasi Event</p>
                        <a href="login.php" class="block w-full py-3.5 rounded-xl bg-[#0077b6] text-white font-bold text-base shadow-md hover:bg-[#023e8a] transition duration-300">
                            Login untuk mendaftar event
                        </a>
                        <div class="mt-4 text-sm text-gray-500">
                            Belum punya akun? <a href="register.php" class="text-indigo-600 font-bold hover:underline">Daftar</a>
                        </div>
                    <?php elseif ($is_registered): ?>
                        <!-- Sudah Terdaftar -->
                        <?php if ($registration_status === 'completed'): ?>
                            <button class="w-full py-4 rounded-xl bg-green-500 text-white font-bold text-lg shadow-lg cursor-not-allowed opacity-80" disabled>
                                <i class="fa fa-check-circle me-2"></i>Anda sudah terdaftar
                            </button>
                            <p class="text-green-600 mt-3 text-sm font-medium">Tiket Anda sudah aktif.</p>
                        <?php elseif ($registration_status === 'pending'): ?>
                            <a href="checkout.php?order_id=<?php echo $order_id; ?>" class="block w-full py-4 rounded-xl bg-orange-500 text-white font-bold text-lg shadow-lg hover:bg-orange-600 transition transform hover:-translate-y-1">
                                <i class="fa fa-clock me-2"></i>Lanjutkan Pembayaran
                            </a>
                            <p class="text-orange-500 mt-3 text-sm font-medium">Segera selesaikan pembayaran Anda.</p>
                        <?php else: ?>
                            <!-- Status Lain (Gagal/Batal) -->
                            <form action="process-booking.php" method="POST">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <button type="submit" class="w-full py-4 rounded-xl bg-indigo-600 text-white font-bold text-lg shadow-lg hover:bg-indigo-700 transition">
                                    Coba Daftar Lagi
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Belum Terdaftar -->
                        <p class="text-xs text-gray-400 mb-4">Klik tombol di bawah untuk registrasi ke event ini.</p>
                        <form action="process-booking.php" method="POST">
                            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                            <button type="submit" class="w-full py-4 rounded-xl bg-indigo-600 text-white font-bold text-lg shadow-lg hover:bg-indigo-700 hover:shadow-xl transition transform hover:-translate-y-1">
                                <?php echo $event['is_free'] ? 'Daftar Sekarang (Gratis)' : 'Daftar Event'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- RELATED EVENTS -->
    <?php if (!empty($related_events)): ?>
        <div class="mt-16 pt-10 border-t border-gray-200">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Event yang Relate</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($related_events as $rel_event): ?>
                    <div class="related-card shadow-sm hover:shadow-md transition duration-300 flex flex-col h-full">
                        <div class="relative overflow-hidden group h-48">
                            <img src="<?php echo htmlspecialchars($rel_event['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($rel_event['title']); ?>" 
                                 class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm">
                                <?php echo htmlspecialchars($rel_event['category_name']); ?>
                            </div>
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                <a href="event-detail.php?id=<?php echo $rel_event['id']; ?>" class="px-4 py-2 bg-white text-gray-900 rounded-full font-bold text-xs hover:bg-gray-100 transition transform hover:scale-105">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col">
                            <div class="mb-2">
                                <h3 class="text-lg font-bold text-indigo-600">
                                    <?php echo $rel_event['is_free'] ? 'Gratis' : 'Rp ' . number_format($rel_event['price'], 0, ',', '.'); ?>
                                </h3>
                            </div>
                            <h5 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 leading-tight hover:text-indigo-600 transition cursor-pointer">
                                <a href="event-detail.php?id=<?php echo $rel_event['id']; ?>">
                                    <?php echo htmlspecialchars($rel_event['title']); ?>
                                </a>
                            </h5>
                            <div class="mt-auto space-y-2 pt-3 border-t border-gray-100 text-gray-500 text-xs">
                                <div class="flex items-center">
                                    <i class="fa fa-calendar-alt text-indigo-400 w-4 mr-2"></i>
                                    <span><?php echo date('d M Y, H:i', strtotime($rel_event['start_date_time'])); ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fa fa-user text-indigo-400 w-4 mr-2"></i>
                                    <span class="truncate">By <?php echo htmlspecialchars($rel_event['organizer_name']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- JavaScript untuk Tab Switching -->
<script>
    function switchTab(tabName) {
        // 1. Reset semua tombol tab
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active', 'text-indigo-600', 'border-b-2', 'border-indigo-600', 'bg-indigo-50');
            btn.classList.add('text-gray-500');
        });

        // 2. Sembunyikan semua konten
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });

        // 3. Aktifkan tombol yang diklik
        const activeBtn = document.getElementById('tab-' + tabName);
        if(activeBtn) {
            activeBtn.classList.add('active', 'text-indigo-600', 'border-b-2', 'border-indigo-600', 'bg-indigo-50');
            activeBtn.classList.remove('text-gray-500');
        }

        // 4. Tampilkan konten yang sesuai
        const activeContent = document.getElementById('content-' + tabName);
        if(activeContent) {
            activeContent.classList.add('active');
        }
    }
</script>

<?php include '../includes/footer.php'; ?>