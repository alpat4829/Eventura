<?php
// public/delete-user.php
require_once '../includes/functions.php';
start_session_and_check_login();

// Pastikan hanya admin yang bisa menghapus
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pdo = get_pdo();
$user_id = $_GET['id'] ?? null;

// Jangan izinkan admin menghapus dirinya sendiri dari sini
if ($user_id == $_SESSION['user_id']) {
    die("Anda tidak bisa menghapus akun sendiri melalui halaman ini.");
}

if ($user_id) {
    try {
        // Mulai Transaksi untuk keamanan data
        $pdo->beginTransaction();

        // 1. Hapus pendaftaran (registrations) milik user
        $stmt1 = $pdo->prepare("DELETE FROM registrations WHERE user_id = ?");
        $stmt1->execute([$user_id]);

        // 2. Hapus pendaftaran pada event yang dibuat user ini
        $stmt2 = $pdo->prepare("DELETE FROM registrations WHERE event_id IN (SELECT id FROM events WHERE organizer_id = ?)");
        $stmt2->execute([$user_id]);

        // 3. Hapus event (events) yang dibuat user
        $stmt3 = $pdo->prepare("DELETE FROM events WHERE organizer_id = ?");
        $stmt3->execute([$user_id]);

        // 4. Hapus user utama
        $stmt4 = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt4->execute([$user_id]);

        $pdo->commit();
        header("Location: admin-users.php?msg=user_deleted");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal menghapus user: " . $e->getMessage());
    }
} else {
    header("Location: admin-users.php");
    exit;
}