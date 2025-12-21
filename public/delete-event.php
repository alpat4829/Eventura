<?php
// public/delete-event.php
require_once '../includes/functions.php';
start_session_and_check_login();

$event_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] === 'admin');
$redirect_param = $_GET['redirect'] ?? 'profile';

if ($event_id) {
    $pdo = get_pdo();
    
    try {
        // 1. Cek keberadaan event dan hak akses
        // Jika admin, abaikan pengecekan organizer_id
        if ($is_admin) {
            $stmt = $pdo->prepare("SELECT image_url FROM events WHERE id = ?");
            $stmt->execute([$event_id]);
        } else {
            $stmt = $pdo->prepare("SELECT image_url FROM events WHERE id = ? AND organizer_id = ?");
            $stmt->execute([$event_id, $user_id]);
        }
        
        $event = $stmt->fetch();

        if ($event) {
            // Mulai transaksi agar penghapusan bersih
            $pdo->beginTransaction();

            // 2. Hapus data pendaftaran terkait agar tidak error foreign key
            $stmtReg = $pdo->prepare("DELETE FROM registrations WHERE event_id = ?");
            $stmtReg->execute([$event_id]);

            // 3. Hapus data event dari database
            $deleteStmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
            $deleteStmt->execute([$event_id]);

            // 4. Hapus file gambar dari server jika ada
            if (!empty($event['image_url']) && file_exists($event['image_url'])) {
                unlink($event['image_url']);
            }

            $pdo->commit();
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // Log error jika diperlukan atau tampilkan pesan
        die("Gagal menghapus event: " . $e->getMessage());
    }
}

// 5. Logika Redirect Dinamis
if ($redirect_param === 'dashboard' && $is_admin) {
    header("Location: admin-dashboard.php?msg=deleted");
} else {
    header("Location: my-profile.php?msg=deleted");
}
exit;
?>