<?php
require_once '../includes/functions.php';
require_once '../includes/midtrans-config.php';
start_session_and_check_login();

$order_id = $_GET['order_id'];
$pdo = get_pdo();

// Ambil token dari DB
$stmt = $pdo->prepare("SELECT r.*, e.title FROM registrations r JOIN events e ON r.event_id = e.id WHERE r.order_id = ?");
$stmt->execute([$order_id]);
$reg = $stmt->fetch();

if (!$reg) die("Data tidak ditemukan.");

include '../includes/header.php';
?>

<div class="container py-10 text-center">
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold mb-4">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 mb-6">Anda akan mendaftar pada event: <br><strong><?php echo $reg['title']; ?></strong></p>
        
        <button id="pay-button" class="w-full py-4 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">
            Bayar Sekarang
        </button>
    </div>
</div>

<!-- SDK Midtrans Snap -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="MIDTRANS_CLIENT_KEY"></script>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('<?php echo $reg['snap_token']; ?>', {
            onSuccess: function(result) {
                window.location.href = "my-profile.php?status=success";
            },
            onPending: function(result) {
                window.location.href = "my-profile.php?status=pending";
            },
            onError: function(result) {
                window.location.href = "my-profile.php?status=error";
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>