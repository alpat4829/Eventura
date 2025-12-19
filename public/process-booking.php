<?php
// public/process-booking.php
require_once '../includes/functions.php';
require_once '../includes/midtrans-config.php';

if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    die("Silakan login terlebih dahulu.");
}

$pdo = get_pdo();
$user_id = $_SESSION['user_id'];
$event_id = $_POST['event_id'] ?? null;

if (!$event_id) {
    header("Location: index.php");
    exit;
}

try {
    // 1. Ambil detail event
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) throw new Exception("Event tidak ditemukan.");

    // 2. CEK APAKAH SUDAH PERNAH MENDAFTAR (Mencegah Duplicate Entry)
    $stmt_check = $pdo->prepare("SELECT order_id, payment_status FROM registrations WHERE user_id = ? AND event_id = ?");
    $stmt_check->execute([$user_id, $event_id]);
    $existing = $stmt_check->fetch();

    if ($existing) {
        // Jika sudah terdaftar dan statusnya 'completed', kembalikan ke detail
        if ($existing['payment_status'] === 'completed') {
            header("Location: event-detail.php?id=$event_id&msg=already_registered");
            exit;
        } 
        // Jika statusnya masih 'pending', arahkan kembali ke pembayaran (jika bukan event gratis)
        if ($existing['payment_status'] === 'pending' && $event['price'] > 0) {
            header("Location: checkout.php?order_id=" . $existing['order_id']);
            exit;
        }
    }

    // 3. LOGIKA UNTUK EVENT GRATIS (Price = 0)
    if ($event['price'] == 0 || $event['is_free'] == 1) {
        $order_id = 'FREE-' . $event_id . '-' . $user_id . '-' . time();
        
        // Simpan langsung sebagai 'completed' karena gratis
        $sql = "INSERT INTO registrations (user_id, event_id, order_id, payment_status, registration_date) 
                VALUES (?, ?, ?, 'completed', NOW())";
        $stmtIns = $pdo->prepare($sql);
        $stmtIns->execute([$user_id, $event_id, $order_id]);

        // Langsung arahkan ke profil dengan sukses
        header("Location: my-profile.php?status=success_free");
        exit;
    }

    // 4. LOGIKA UNTUK EVENT BERBAYAR (MIDTRANS)
    $order_id = 'EVT-' . $event_id . '-' . $user_id . '-' . time();
    $total_price = (int)$event['price'];

    $params = [
        'transaction_details' => [
            'order_id' => $order_id,
            'gross_amount' => $total_price,
        ],
        'customer_details' => [
            'first_name' => $_SESSION['first_name'] ?? 'User',
            'email' => $_SESSION['email'] ?? 'user@eventura.com',
        ],
    ];

    // Dapatkan Snap Token
    $snapToken = \Midtrans\Snap::getSnapToken($params);

    // Simpan pendaftaran baru dengan status pending
    $sql = "INSERT INTO registrations (user_id, event_id, order_id, payment_status, snap_token, registration_date) 
            VALUES (?, ?, ?, 'pending', ?, NOW())";
    $stmtIns = $pdo->prepare($sql);
    $stmtIns->execute([$user_id, $event_id, $order_id, $snapToken]);

    header("Location: checkout.php?order_id=" . $order_id);
    exit;

} catch (Exception $e) {
    die("Kesalahan: " . $e->getMessage());
}