<?php
// public/midtrans-notification.php
require_once '../includes/midtrans-config.php';

$notif = new \Midtrans\Notification();
$pdo = get_pdo();

$transaction = $notif->transaction_status;
$type = $notif->payment_type;
$order_id = $notif->order_id;
$fraud = $notif->fraud_status;

$status = 'pending';

if ($transaction == 'settlement') {
    $status = 'completed';
} else if ($transaction == 'pending') {
    $status = 'pending';
} else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
    $status = 'failed';
}

// Update status pendaftaran di database
$stmt = $pdo->prepare("UPDATE registrations SET payment_status = ? WHERE order_id = ?");
$stmt->execute([$status, $order_id]);

http_response_code(200);