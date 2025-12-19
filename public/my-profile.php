<?php
// public/my-profile.php
require_once '../includes/functions.php';
start_session_and_check_login();

$pdo = get_pdo();
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['first_name'];

// 1. Ambil Event yang Dibuat (Organizer)
$events_created = [];
try {
    $stmt = $pdo->prepare("
        SELECT e.*, c.name AS category_name
        FROM events e
        JOIN categories c ON e.category_id = c.id
        WHERE e.organizer_id = ?
        ORDER BY e.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $events_created = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error
}

// 2. Ambil Event yang Diikuti (Peserta)
$events_joined = [];
try {
    $stmt = $pdo->prepare("
        SELECT 
            e.*, 
            c.name AS category_name,
            u.first_name AS organizer_name,
            r.payment_status,
            r.registration_date
        FROM registrations r
        JOIN events e ON r.event_id = e.id
        JOIN categories c ON e.category_id = c.id
        JOIN users u ON e.organizer_id = u.id
        WHERE r.user_id = ?
        ORDER BY r.registration_date DESC
    ");
    $stmt->execute([$user_id]);
    $events_joined = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error
}

include '../includes/header.php';
?>

<div class="container py-10">
    
    <!-- Header Profil -->
    <div class="mb-10">
        <h1 class="text-4xl font-bold text-gray-900">Halo, <?php echo htmlspecialchars($user_name); ?>! </h1>
        <p class="text-gray-500 mt-2">Kelola event yang Anda buat dan lihat event yang Anda ikuti di sini.</p>
    </div>

    <!-- SECTION 1: EVENT YANG DIIKUTI -->
    <div class="mb-16">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Event yang diikuti</h2>
            <a href="index.php#events-section" class="px-6 py-2.5 bg-indigo-600 text-white rounded-full text-sm font-medium hover:bg-indigo-700 transition shadow-md">
                Jelajahi Event
            </a>
        </div>

        <?php if (empty($events_joined)): ?>
            <!-- EMPTY STATE -->
            <div class="bg-gray-50 rounded-2xl p-12 text-center border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum ada event yang diikuti</h3>
                <p class="text-gray-500 mb-6">Tidak perlu khawatir - Banyak event menarik untuk di explore</p>
            </div>
        <?php else: ?>
            <!-- LIST EVENT -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($events_joined as $event): ?>
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col h-full">
                        <div class="relative h-48">
                            <img src="<?php echo htmlspecialchars($event['image_url']); ?>" class="w-full h-full object-cover">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur px-3 py-1 rounded-lg text-xs font-bold 
                                <?php echo $event['payment_status'] == 'completed' ? 'text-green-600' : 'text-orange-500'; ?>">
                                <?php echo strtoupper($event['payment_status']); ?>
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col">
                            <div class="text-xs text-indigo-600 font-bold mb-2 uppercase tracking-wide">
                                <?php echo htmlspecialchars($event['category_name']); ?>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                                <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="hover:text-indigo-600 transition">
                                    <?php echo htmlspecialchars($event['title']); ?>
                                </a>
                            </h3>
                            <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-sm text-gray-500">
                                <i class="fa fa-calendar-alt mr-2"></i>
                                <?php echo date('d M Y', strtotime($event['start_date_time'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- SECTION 2: EVENT YANG DISELENGGARAKAN -->
    <div class="mb-10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Events yang diselenggarakan</h2>
            <a href="create-event.php" class="px-6 py-2.5 bg-indigo-600 text-white rounded-full text-sm font-medium hover:bg-indigo-700 transition shadow-md">
                Buat Event baru
            </a>
        </div>

        <?php if (empty($events_created)): ?>
            <!-- EMPTY STATE -->
            <div class="bg-gray-50 rounded-2xl p-12 text-center border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum ada event yang diselenggarakan</h3>
                <p class="text-gray-500 mb-6">Ayo buat sekarang!</p>
            </div>
        <?php else: ?>
            <!-- LIST EVENT CREATED -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($events_created as $event): ?>
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col h-full group">
                        <div class="relative h-48">
                            <img src="<?php echo htmlspecialchars($event['image_url']); ?>" class="w-full h-full object-cover">
                            <!-- Action Buttons Overlay -->
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                                <a href="edit-event.php?id=<?php echo $event['id']; ?>" class="p-2 bg-white rounded-full text-gray-800 hover:text-indigo-600 transition" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="delete-event.php?id=<?php echo $event['id']; ?>" class="p-2 bg-white rounded-full text-gray-800 hover:text-red-600 transition" onclick="return confirm('Yakin hapus event ini? Data tidak bisa kembali.')" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </a>
                                <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="p-2 bg-white rounded-full text-gray-800 hover:text-green-600 transition" title="Lihat">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">
                                <?php echo htmlspecialchars($event['title']); ?>
                            </h3>
                            <p class="text-sm text-gray-500 mb-4">
                                <?php echo htmlspecialchars($event['category_name']); ?> • 
                                <?php echo $event['is_free'] ? 'Gratis' : 'Rp ' . number_format($event['price']); ?>
                            </p>
                            
                            <!-- ACTIONS GRID -->
                            <div class="mt-auto grid grid-cols-3 gap-2">
                                <a href="edit-event.php?id=<?php echo $event['id']; ?>" class="py-2 text-center border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-50 hover:text-indigo-600 transition">
                                    Edit
                                </a>
                                <a href="view-participants.php?id=<?php echo $event['id']; ?>" class="py-2 text-center bg-indigo-50 border border-indigo-100 rounded-lg text-xs font-bold text-indigo-600 hover:bg-indigo-600 hover:text-white transition">
                                    Peserta
                                </a>
                                <a href="delete-event.php?id=<?php echo $event['id']; ?>" onclick="return confirm('Hapus event ini?')" class="py-2 text-center border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition">
                                    Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include '../includes/footer.php'; ?>