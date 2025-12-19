<?php
// public/admin-dashboard.php
require_once '../includes/functions.php';
// Header admin sudah melakukan start_session_and_check_admin()
// Tapi kita panggil fungsi helper DB di sini
$pdo = get_pdo();

// --- 1. MENGAMBIL DATA STATISTIK ---
$stmt = $pdo->query("SELECT COUNT(*) FROM events");
$total_events = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM events WHERE start_date_time > NOW()");
$active_events = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM categories");
$total_categories = $stmt->fetchColumn();

// --- 2. MENGAMBIL DAFTAR EVENT TERBARU ---
$stmt = $pdo->query("
    SELECT e.*, u.first_name AS organizer_name, c.name AS category_name
    FROM events e
    JOIN users u ON e.organizer_id = u.id
    JOIN categories c ON e.category_id = c.id
    ORDER BY e.created_at DESC
    LIMIT 5
");
$recent_events = $stmt->fetchAll();

// INCLUDE HEADER ADMIN (Berisi Sidebar & Topbar)
include '../includes/admin-header.php';
?>

<!-- KONTEN DASHBOARD -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1: Total Event -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Event</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_events; ?></h3>
            </div>
            <div class="p-3 bg-green-50 rounded-xl text-green-600">
                <i class="fa fa-calendar-check text-xl"></i>
            </div>
        </div>
        <div class="flex items-center text-xs text-gray-400 mt-4">
            <span class="text-green-600 font-bold flex items-center mr-2">
                <i class="fa fa-arrow-up mr-1"></i> +2
            </span>
            <span>Bulan ini</span>
        </div>
    </div>

    <!-- Card 2: Total User -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Total User</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_users; ?></h3>
            </div>
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i class="fa fa-users text-xl"></i>
            </div>
        </div>
        <div class="flex items-center text-xs text-gray-400 mt-4">
            <span class="text-blue-600 font-bold flex items-center mr-2">
                <i class="fa fa-plus mr-1"></i> Baru
            </span>
            <span>Bergabung</span>
        </div>
    </div>

    <!-- Card 3: Event Aktif -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Event Aktif</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $active_events; ?></h3>
            </div>
            <div class="p-3 bg-orange-50 rounded-xl text-orange-600">
                <i class="fa fa-clock text-xl"></i>
            </div>
        </div>
        <div class="text-xs text-gray-400 mt-4">
            Sedang berlangsung / Akan datang
        </div>
    </div>

    <!-- Card 4: Kategori -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Kategori</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_categories; ?></h3>
            </div>
            <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                <i class="fa fa-tags text-xl"></i>
            </div>
        </div>
        <div class="text-xs text-gray-400 mt-4">
            Topik tersedia
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- TABEL EVENT TERBARU -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Event Terbaru</h3>
            <a href="admin-events.php" class="text-sm text-indigo-600 font-semibold hover:underline">Lihat Semua</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="pb-3 font-semibold">Nama Event</th>
                        <th class="pb-3 font-semibold">Kategori</th>
                        <th class="pb-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    <?php foreach ($recent_events as $event): 
                        $status_colors = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'approved' => 'bg-green-100 text-green-700',
                            'rejected' => 'bg-red-100 text-red-700'
                        ];
                        $status_class = $status_colors[$event['status']] ?? 'bg-gray-100 text-gray-600';
                    ?>
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-200 overflow-hidden">
                                    <img src="<?php echo htmlspecialchars($event['image_url']); ?>" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 line-clamp-1"><?php echo htmlspecialchars($event['title']); ?></p>
                                    <p class="text-xs text-gray-500">Oleh: <?php echo htmlspecialchars($event['organizer_name']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            <span class="font-medium text-gray-600"><?php echo htmlspecialchars($event['category_name']); ?></span>
                        </td>
                        <td class="py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $status_class; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- STATUS PLATFORM -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Status Platform</h3>
        
        <div class="space-y-6">
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-semibold text-gray-700">Kapasitas Server</span>
                    <span class="font-bold text-gray-900">24%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-indigo-500 h-2 rounded-full" style="width: 24%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-semibold text-gray-700">Pertumbuhan User</span>
                    <span class="font-bold text-gray-900">75%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: 75%"></div>
                </div>
            </div>
        </div>

        <div class="mt-8 bg-gradient-to-r from-teal-500 to-emerald-500 rounded-2xl p-6 text-white text-center relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="font-bold text-lg mb-1">Butuh Bantuan?</h4>
                <p class="text-sm text-teal-100 mb-4">Hubungi tim developer.</p>
                <button class="bg-white text-teal-600 px-4 py-2 rounded-lg text-sm font-bold shadow-md hover:bg-gray-50 transition">
                    Hubungi Kami
                </button>
            </div>
            <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-10 rounded-full -mr-10 -mt-10"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 bg-white opacity-10 rounded-full -ml-8 -mb-8"></div>
        </div>
    </div>
</div>
