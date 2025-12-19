<?php
// public/admin-events.php
require_once '../includes/functions.php';
start_session_and_check_admin(); // Wajib Admin

$pdo = get_pdo();

// Proses Approve/Reject jika ada request POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['event_id'])) {
    $event_id = $_POST['event_id'];
    $action = $_POST['action'];
    
    // Validasi action
    $new_status = null;
    if ($action === 'approve') {
        $new_status = 'approved';
    } elseif ($action === 'reject') {
        $new_status = 'rejected';
    }

    if ($new_status) {
        $stmt = $pdo->prepare("UPDATE events SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $event_id]);
    }
    
    // Redirect agar tidak resubmit form
    header("Location: admin-events.php");
    exit;
}

// Ambil Event yang Pending
$stmt = $pdo->query("
    SELECT e.*, u.first_name AS organizer_name, c.name AS category_name
    FROM events e
    JOIN users u ON e.organizer_id = u.id
    JOIN categories c ON e.category_id = c.id
    WHERE e.status = 'pending'
    ORDER BY e.created_at ASC
");
$pending_events = $stmt->fetchAll();

// INCLUDE ADMIN HEADER
include '../includes/admin-header.php';
?>

<!-- KONTEN ADMIN EVENTS -->
<h2 class="text-2xl font-bold text-gray-800 mb-6">Antrean Verifikasi Event</h2>

<?php if (empty($pending_events)): ?>
    <div class="bg-white rounded-2xl p-10 text-center shadow-sm border border-gray-100">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
            <i class="fa fa-check text-green-600 text-2xl"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-900">Tidak ada antrean</h3>
        <p class="text-gray-500">Semua event telah diverifikasi.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-6">
        <?php foreach ($pending_events as $event): ?>
            <!-- CARD EVENT UNTUK ADMIN -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row">
                <div class="w-full md:w-48 h-48 md:h-auto bg-gray-200">
                    <img src="<?php echo htmlspecialchars($event['image_url']); ?>" class="w-full h-full object-cover">
                </div>
                
                <div class="p-6 flex-1 flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-2">
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded">
                            <?php echo htmlspecialchars($event['category_name']); ?>
                        </span>
                        <span class="text-sm text-gray-500">
                            <?php echo date('d M Y, H:i', strtotime($event['created_at'])); ?>
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p class="text-sm text-gray-600 mb-4">Oleh: <b><?php echo htmlspecialchars($event['organizer_name']); ?></b></p>
                    
                    <div class="flex gap-4 text-sm text-gray-500 mb-4">
                        <span><i class="fa fa-calendar mr-1"></i> <?php echo date('d M Y', strtotime($event['start_date_time'])); ?></span>
                        <span><i class="fa fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                    </div>

                    <div class="flex gap-3 mt-auto">
                        <form method="POST" onsubmit="return confirm('Setujui event ini?');">
                            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition">
                                <i class="fa fa-check mr-1"></i> Setujui
                            </button>
                        </form>
                        <form method="POST" onsubmit="return confirm('Tolak event ini?');">
                            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition">
                                <i class="fa fa-times mr-1"></i> Tolak
                            </button>
                        </form>
                        <a href="../event-detail.php?id=<?php echo $event['id']; ?>" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-bold transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

