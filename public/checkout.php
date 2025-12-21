<?php
require_once '../includes/functions.php';
require_once '../includes/midtrans-config.php';
start_session_and_check_login();

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) die("Order ID tidak valid.");

$pdo = get_pdo();

// Ambil token dari DB
$stmt = $pdo->prepare("SELECT r.*, e.title FROM registrations r JOIN events e ON r.event_id = e.id WHERE r.order_id = ?");
$stmt->execute([$order_id]);
$reg = $stmt->fetch();

if (!$reg) die("Data tidak ditemukan.");

include '../includes/header.php';
?>

<style>
    /* Menjamin tombol berada di lapisan paling atas dan bisa diklik */
    #pay-button {
        position: relative;
        z-index: 50;
        cursor: pointer !important;
        pointer-events: auto !important;
    }

    .checkout-card {
        position: relative;
        z-index: 40;
    }
</style>

<div class="container py-10 text-center">
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100 checkout-card">
        <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fa fa-credit-card text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 mb-8">Anda akan mendaftar pada event: <br><strong class="text-gray-900"><?php echo htmlspecialchars($reg['title']); ?></strong></p>

        <button id="pay-button" class="w-full py-4 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition-all active:scale-95">
            Bayar Sekarang
        </button>

        <p class="text-xs text-gray-400 mt-6 italic">Aman & Terenkripsi oleh Midtrans</p>
    </div>
</div>

<!-- 🟢 PERBAIKAN: Mengambil Client Key langsung dari $_ENV yang sudah di-load di midtrans-config.php -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $_ENV['MIDTRANS_CLIENT_KEY'] ?? ''; ?>"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const payButton = document.getElementById('pay-button');

        if (payButton) {
            payButton.addEventListener('click', function(e) {
                e.preventDefault();

                // Pastikan snap sudah terload
                if (typeof window.snap === 'undefined') {
                    console.error("Snap.js belum terload sempurna.");
                    return;
                }

                window.snap.pay('<?php echo $reg['snap_token']; ?>', {
                    onSuccess: function(result) {
                        window.location.href = "my-profile.php?status=success";
                    },
                    onPending: function(result) {
                        window.location.href = "my-profile.php?status=pending";
                    },
                    onError: function(result) {
                        window.location.href = "my-profile.php?status=error";
                    },
                    onClose: function() {
                        console.log('Customer menutup popup tanpa menyelesaikan pembayaran');
                    }
                });
            });
        }
    });
</script>

<?php include '../includes/footer.php'; ?>