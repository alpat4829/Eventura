<?php
// public/admin-dashboard.php
require_once '../includes/functions.php';
$pdo = get_pdo();

// --- 1. LOGIKA PAGING & FILTER ---
$limit = 5; // Jumlah event per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$category_filter = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;

// --- 2. MENGAMBIL DATA STATISTIK (Tetap Sama) ---
$stmt = $pdo->query("SELECT COUNT(*) FROM events");
$total_events_count = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM events WHERE start_date_time > NOW()");
$active_events = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM categories");
$total_categories_count = $stmt->fetchColumn();

// Ambil semua kategori untuk dropdown filter
$stmt_cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$all_categories = $stmt_cats->fetchAll();

// --- 3. MENGAMBIL DAFTAR EVENT DENGAN FILTER & PAGING ---
$where_clause = "";
$params = [];
if ($category_filter) {
    $where_clause = " WHERE e.category_id = ? ";
    $params[] = $category_filter;
}

// Hitung total event setelah filter untuk keperluan paging
$count_sql = "SELECT COUNT(*) FROM events e" . $where_clause;
$stmt_count = $pdo->prepare($count_sql);
$stmt_count->execute($params);
$total_filtered_events = $stmt_count->fetchColumn();
$total_pages = ceil($total_filtered_events / $limit);

// Ambil data event
$sql = "
    SELECT e.*, u.first_name AS organizer_name, c.name AS category_name
    FROM events e
    JOIN users u ON e.organizer_id = u.id
    JOIN categories c ON e.category_id = c.id
    $where_clause
    ORDER BY e.created_at DESC
    LIMIT $limit OFFSET $offset
";
$stmt_events = $pdo->prepare($sql);
$stmt_events->execute($params);
$recent_events = $stmt_events->fetchAll();

// INCLUDE HEADER ADMIN
include '../includes/admin-header.php';
?>

<!-- KONTEN DASHBOARD -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1: Total Event -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Event</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_events_count; ?></h3>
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
                <h3 class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_categories_count; ?></h3>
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
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <h3 class="text-lg font-bold text-gray-900">Event Terbaru</h3>
            
            <!-- FILTER DROPDOWN -->
            <form action="" method="GET" class="flex items-center gap-2">
                <select name="category_id" onchange="this.form.submit()" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($all_categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="pb-3 font-semibold">Nama Event</th>
                        <th class="pb-3 font-semibold">Kategori</th>
                        <th class="pb-3 font-semibold">Status</th>
                        <th class="pb-3 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    <?php if (empty($recent_events)): ?>
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-400">Tidak ada event ditemukan.</td>
                        </tr>
                    <?php else: ?>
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
                            <td class="py-4 text-center">
                                <a href="delete-event.php?id=<?php echo $event['id']; ?>&redirect=dashboard" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?')" 
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition">
                                    <i class="fa fa-trash-alt text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION CONTROLS -->
        <?php if ($total_pages > 1): ?>
        <div class="mt-6 flex justify-center items-center gap-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?><?php echo $category_filter ? '&category_id='.$category_filter : ''; ?>" class="px-3 py-1 bg-gray-100 rounded-lg text-sm text-gray-600 hover:bg-indigo-600 hover:text-white transition">Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?><?php echo $category_filter ? '&category_id='.$category_filter : ''; ?>" class="px-3 py-1 rounded-lg text-sm transition <?php echo $i === $page ? 'bg-indigo-600 text-white font-bold' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo $category_filter ? '&category_id='.$category_filter : ''; ?>" class="px-3 py-1 bg-gray-100 rounded-lg text-sm text-gray-600 hover:bg-indigo-600 hover:text-white transition">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- STATUS PLATFORM (Tetap Sama) -->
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

<?php include '../includes/admin-footer.php'; ?>