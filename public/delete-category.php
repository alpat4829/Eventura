<?php
// public/delete-category.php
require_once '../includes/functions.php';
start_session_and_check_login();

// Pastikan hanya admin yang bisa menghapus
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pdo = get_pdo();
$cat_id = $_GET['id'] ?? null;

if ($cat_id) {
    try {
        // 1. Cek apakah kategori masih digunakan oleh event
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM events WHERE category_id = ?");
        $stmt_check->execute([$cat_id]);
        $count = $stmt_check->fetchColumn();

        if ($count > 0) {
            // Jika masih digunakan, jangan hapus
            header("Location: admin-categories.php?msg=error");
            exit;
        }

        // 2. Jika aman, lakukan penghapusan
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$cat_id]);

        header("Location: admin-categories.php?msg=deleted");
        exit;

    } catch (Exception $e) {
        header("Location: admin-categories.php?msg=error");
        exit;
    }
} else {
    header("Location: admin-categories.php");
    exit;
}