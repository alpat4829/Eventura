<?php
// public/admin-users.php
require_once '../includes/functions.php';
require_once '../includes/admin-header.php'; // Menggunakan header admin agar desain konsisten

$pdo = get_pdo();

// 1. Ambil Semua Data User
$users = [];
try {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error
}
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Pengguna</h1>
    <p class="text-gray-500 mt-1">Daftar seluruh pengguna yang terdaftar di platform Eventura.</p>
</div>

<!-- Statistik Singkat -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
            <i class="fa fa-users text-xl"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Total User</p>
            <h3 class="text-2xl font-black text-gray-900"><?php echo count($users); ?></h3>
        </div>
    </div>
</div>

<!-- Tabel User -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">User</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Role</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-8 py-5 text-sm font-bold text-gray-400">#<?php echo $user['id']; ?></td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                    <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 leading-none"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                                    <p class="text-xs text-gray-400 mt-1">@<?php echo htmlspecialchars($user['username']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-sm text-gray-600"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="px-8 py-5 text-sm">
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-bold uppercase tracking-widest">Admin</span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-widest">User</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="delete-user.php?id=<?php echo $user['id']; ?>" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus user ini? Semua data pendaftaran dan event miliknya mungkin akan terpengaruh.')"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition shadow-sm border border-red-100">
                                    <i class="fa fa-trash text-sm"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-xs text-gray-300 italic">Akun Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/admin-footer.php'; ?>