<?php
// public/view-participants.php
require_once '../includes/functions.php';
start_session_and_check_login();

$pdo = get_pdo();
$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'] ?? null;

if (!$event_id) {
    header("Location: my-profile.php");
    exit;
}

try {
    // 1. Verifikasi bahwa User ini memang Organizer dari event tersebut
    $stmt_verify = $pdo->prepare("SELECT title FROM events WHERE id = ? AND organizer_id = ?");
    $stmt_verify->execute([$event_id, $user_id]);
    $event = $stmt_verify->fetch();

    if (!$event) {
        die("Anda tidak memiliki izin untuk melihat data ini.");
    }

    // 2. Ambil Daftar Peserta (Hanya yang payment_status = 'completed')
    $stmt = $pdo->prepare("
        SELECT 
            u.username, 
            u.email, 
            u.first_name, 
            u.last_name, 
            r.registration_date
        FROM registrations r
        JOIN users u ON r.user_id = u.id
        WHERE r.event_id = ? AND r.payment_status = 'completed'
        ORDER BY r.registration_date DESC
    ");
    $stmt->execute([$event_id]);
    $participants = $stmt->fetchAll();

} catch (Exception $e) {
    die("Terjadi kesalahan sistem.");
}

include '../includes/header.php';
?>

<div class="container py-10">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-500 mb-6">
        <ol class="inline-flex items-center space-x-2">
            <li><a href="my-profile.php" class="hover:text-indigo-600">Profil Saya</a></li>
            <li><span>/</span></li>
            <li class="text-gray-900 font-medium">Daftar Peserta</li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Peserta Terdaftar</h1>
            <p class="text-gray-500 mt-1">Event: <span class="text-indigo-600 font-semibold"><?php echo htmlspecialchars($event['title']); ?></span></p>
        </div>
        <div class="bg-indigo-50 px-6 py-3 rounded-2xl border border-indigo-100 flex items-center gap-3">
            <span class="text-indigo-600 font-bold text-2xl"><?php echo count($participants); ?></span>
            <span class="text-indigo-500 text-sm font-medium">Peserta<br>Tersertifikasi</span>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if (empty($participants)): ?>
            <div class="p-20 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa fa-users-slash text-3xl text-gray-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Belum ada peserta lunas</h3>
                <p class="text-gray-500 mt-2">Peserta akan muncul di sini setelah pembayaran mereka berhasil dikonfirmasi.</p>
                <a href="my-profile.php" class="mt-8 inline-block text-indigo-600 font-bold hover:underline">Kembali ke Profil</a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Lengkap</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Username</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-wider">Tgl Daftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($participants as $p): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                            <?php echo strtoupper(substr($p['first_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900"><?php echo htmlspecialchars($p['first_name'] . ' ' . $p['last_name']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm text-gray-600 font-medium">@<?php echo htmlspecialchars($p['username']); ?></td>
                                <td class="px-8 py-5 text-sm text-gray-600"><?php echo htmlspecialchars($p['email']); ?></td>
                                <td class="px-8 py-5 text-xs text-gray-400">
                                    <?php echo date('d M Y, H:i', strtotime($p['registration_date'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="mt-8">
        <a href="my-profile.php" class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-indigo-600 transition">
            <i class="fa fa-arrow-left"></i> Kembali ke Profil Saya
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>