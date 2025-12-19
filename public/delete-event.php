<?php
require_once '../includes/functions.php';
start_session_and_check_login();

$event_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if ($event_id) {
    $pdo = get_pdo();
    
    // Cek apakah event ini milik user yang sedang login
    $stmt = $pdo->prepare("SELECT image_url FROM events WHERE id = ? AND organizer_id = ?");
    $stmt->execute([$event_id, $user_id]);
    $event = $stmt->fetch();

    if ($event) {
        // Hapus file gambar jika ada
        if (file_exists($event['image_url'])) {
            unlink($event['image_url']);
        }

        // Hapus data dari database
        $deleteStmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $deleteStmt->execute([$event_id]);
    }
}

// Redirect kembali ke profil
header("Location: my-profile.php");
exit;
?>