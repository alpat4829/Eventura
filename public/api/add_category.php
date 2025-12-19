<?php
// public/api/add_category.php
require_once '../../includes/functions.php';

// Mulai sesi untuk cek login (keamanan)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set header JSON
header('Content-Type: application/json');

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

// Ambil data input JSON
$input = json_decode(file_get_contents('php://input'), true);
$name = trim($input['name'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Nama kategori tidak boleh kosong']);
    exit;
}

$pdo = get_pdo();

try {
    // 1. Cek apakah kategori sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
    $stmt->execute([$name]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'Kategori sudah ada']);
        exit;
    }

    // 2. Tambah kategori baru
    // Kita buat slug sederhana dari nama (opsional, jika kolom slug ada di DB)
    // $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    
    // Sesuaikan query ini dengan struktur tabel categories Anda
    // Jika tabel Anda punya kolom 'slug', tambahkan. Jika tidak, cukup 'name'.
    // Asumsi tabel: id, name, created_at
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
    
    $newId = $pdo->lastInsertId();

    echo json_encode([
        'success' => true, 
        'id' => $newId, 
        'name' => $name
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>