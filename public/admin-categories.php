<?php
// public/admin-categories.php
require_once '../includes/functions.php';
require_once '../includes/admin-header.php';

$pdo = get_pdo();

// 1. Ambil Semua Kategori beserta jumlah event di dalamnya
$categories = [];
try {
    $stmt = $pdo->query("
        SELECT c.*, COUNT(e.id) as total_events 
        FROM categories c 
        LEFT JOIN events e ON c.id = e.category_id 
        GROUP BY c.id 
        ORDER BY c.name ASC
    ");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error
}
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Kelola Kategori</h1>
        <p class="text-gray-500 mt-1">Kelola klasifikasi event yang tersedia di platform.</p>
    </div>
    <!-- Tombol Tambah Kategori (Opsional untuk pengembangan lanjut) -->
   
</div>

<!-- Grid Statistik Kategori -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
            <i class="fa fa-tags text-xl"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Total Kategori</p>
            <h3 class="text-2xl font-black text-gray-900"><?php echo count($categories); ?></h3>
        </div>
    </div>
</div>

<!-- Daftar Kategori -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah Event</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-gray-500 italic">Belum ada kategori yang terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-8 py-5 text-sm font-bold text-gray-400">#<?php echo $cat['id']; ?></td>
                            <td class="px-8 py-5">
                                <span class="font-bold text-gray-900"><?php echo htmlspecialchars($cat['name']); ?></span>
                            </td>
                            <td class="px-8 py-5 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                                    <span class="text-gray-600 font-medium"><?php echo $cat['total_events']; ?> Event</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <?php if ($cat['total_events'] > 0): ?>
                                    <!-- Jika ada event, tombol delete dinonaktifkan untuk keamanan -->
                                    <button title="Kategori sedang digunakan oleh event" 
                                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 text-gray-300 cursor-not-allowed border border-gray-200">
                                        <i class="fa fa-trash text-sm"></i>
                                    </button>
                                <?php else: ?>
                                    <a href="delete-category.php?id=<?php echo $cat['id']; ?>" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                       class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition shadow-sm border border-red-100">
                                        <i class="fa fa-trash text-sm"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'deleted'): ?>
        <div class="mt-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl text-sm font-bold flex items-center gap-3 animate-bounce">
            <i class="fa fa-check-circle"></i> Kategori berhasil dihapus!
        </div>
    <?php elseif ($_GET['msg'] === 'error'): ?>
        <div class="mt-6 p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl text-sm font-bold flex items-center gap-3">
            <i class="fa fa-exclamation-triangle"></i> Gagal menghapus! Kategori mungkin sedang digunakan.
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include '../includes/admin-footer.php'; ?>