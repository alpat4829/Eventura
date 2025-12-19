<?php
require_once '../includes/functions.php';
start_session_and_check_login();

$pdo = get_pdo();
$error = '';
$success = '';
$event_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

// 1. Ambil Data Event Lama
if (!$event_id) {
    header("Location: my-profile.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND organizer_id = ?");
$stmt->execute([$event_id, $user_id]);
$event = $stmt->fetch();

if (!$event) {
    echo "Event tidak ditemukan atau Anda tidak memiliki akses."; exit;
}

// Ambil Kategori
$stmtCat = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmtCat->fetchAll();

// 2. Proses Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $start_date_time = $_POST['start_date_time'];
    $end_date_time = $_POST['end_date_time'];
    $price = $_POST['price'] ?? 0;
    $is_free = isset($_POST['is_free']) ? 1 : 0;
    $category_id = $_POST['category_id'];
    $url = $_POST['url'];
    $image_url = $event['image_url']; // Default gambar lama

    // Cek jika ada upload gambar baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $file_name = uniqid() . '.' . $file_ext;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
            $image_url = "uploads/" . $file_name;
            // Hapus gambar lama jika ada dan bukan default
            if (file_exists($event['image_url'])) unlink($event['image_url']);
        }
    }

    try {
        $sql = "UPDATE events SET category_id=?, title=?, description=?, location=?, start_date_time=?, end_date_time=?, price=?, is_free=?, image_url=?, url=?, updated_at=NOW() WHERE id=? AND organizer_id=?";
        $stmtUpdate = $pdo->prepare($sql);
        $stmtUpdate->execute([
            $category_id, $title, $description, $location, $start_date_time, $end_date_time, 
            $is_free ? 0 : $price, $is_free, $image_url, $url, $event_id, $user_id
        ]);
        $success = "Event berhasil diperbarui!";
        // Refresh data
        $stmt->execute([$event_id, $user_id]);
        $event = $stmt->fetch();
    } catch (Exception $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}

include '../includes/header.php';
?>

<!-- Gunakan style yang sama dengan create-event -->
<style>input:focus, textarea:focus, select:focus, button:focus { outline: none !important; box-shadow: none !important; }</style>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-4xl font-bold text-gray-900">Edit Event</h1>
        <a href="my-profile.php" class="text-indigo-600 hover:underline">Kembali ke Profil</a>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm"><p><?php echo $success; ?></p></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        
        <!-- Judul & Kategori -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-3">
                <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 text-lg" placeholder="Nama Event">
            </div>
            <div class="bg-gray-50 rounded-2xl px-5 py-3">
                <select name="category_id" required class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 text-lg">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $event['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Deskripsi & Gambar -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl p-5 h-full">
                <textarea name="description" required rows="10" class="w-full h-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 resize-none"><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>
            <div class="bg-gray-50 rounded-2xl p-8 flex flex-col items-center justify-center text-center relative">
                <img src="<?php echo htmlspecialchars($event['image_url']); ?>" class="mb-4 h-40 object-cover rounded-lg shadow-sm">
                <p class="text-xs text-gray-500 mb-2">Ganti gambar (opsional):</p>
                <input type="file" name="image" accept="image/*" class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
        </div>

        <!-- Lokasi -->
        <div class="bg-gray-50 rounded-2xl px-5 py-4">
            <input type="text" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900" placeholder="Lokasi">
        </div>

        <!-- Tanggal -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-4">
                <span class="text-gray-500 text-sm block mb-1">Mulai</span>
                <input type="datetime-local" name="start_date_time" value="<?php echo date('Y-m-d\TH:i', strtotime($event['start_date_time'])); ?>" required class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900">
            </div>
            <div class="bg-gray-50 rounded-2xl px-5 py-4">
                <span class="text-gray-500 text-sm block mb-1">Berakhir</span>
                <input type="datetime-local" name="end_date_time" value="<?php echo date('Y-m-d\TH:i', strtotime($event['end_date_time'])); ?>" required class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900">
            </div>
        </div>

        <!-- Biaya & URL -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center justify-between">
                <div class="flex items-center flex-1">
                    <span class="text-gray-400 text-lg mr-2">$</span>
                    <input type="number" name="price" value="<?php echo $event['price']; ?>" class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900" placeholder="Biaya">
                </div>
                <div class="flex items-center ml-4 border-l pl-4">
                    <label class="mr-2 text-gray-600">Free</label>
                    <input type="checkbox" name="is_free" value="1" <?php echo $event['is_free'] ? 'checked' : ''; ?>>
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl px-5 py-4">
                <input type="url" name="url" value="<?php echo htmlspecialchars($event['url']); ?>" class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900" placeholder="URL">
            </div>
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-full shadow-lg transition text-lg mt-4">Update Event</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>