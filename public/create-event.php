<?php
// public/create-event.php
require_once '../includes/functions.php';
start_session_and_check_login(); // Memastikan user sudah login

$pdo = get_pdo();
$error = '';
$success = '';
$categories = [];

// Ambil kategori untuk dropdown
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Gagal memuat kategori.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error)) {
    // 1. Ambil data
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $location = $_POST['location'] ?? '';
    $start_date_time = $_POST['start_date_time'] ?? '';
    $end_date_time = $_POST['end_date_time'] ?? '';
    $price = $_POST['price'] ?? 0;
    $is_free = isset($_POST['is_free']) ? 1 : 0;
    $category_id = $_POST['category_id'] ?? null;
    $url = $_POST['url'] ?? null;
    $organizer_id = $_SESSION['user_id'];
    $image_url = '';

    // 2. Proses Upload Gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        // Pastikan folder uploads ada
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'svg', 'webp'];

        if (in_array($file_ext, $allowed_ext)) {
            $file_name = uniqid() . '.' . $file_ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = "uploads/" . $file_name;
            } else {
                $error = "Gagal mengunggah gambar ke server.";
            }
        } else {
            $error = "Format file tidak valid. Gunakan JPG, PNG, atau SVG.";
        }
    } else {
        $error = "Gambar event wajib diunggah.";
    }

    // 3. Simpan ke Database
    if (empty($error)) {
        try {
            // Tambahkan kolom 'status' di query insert
            $sql = "INSERT INTO events 
                    (organizer_id, category_id, title, description, location, start_date_time, end_date_time, price, is_free, image_url, url, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $organizer_id,
                $category_id,
                $title,
                $description,
                $location,
                $start_date_time,
                $end_date_time,
                $is_free ? 0 : $price,
                $is_free,
                $image_url,
                $url
            ]);

            // Ubah pesan sukses agar user tahu event butuh moderasi
            $success = "Event berhasil dibuat! Menunggu persetujuan Admin sebelum tampil.";
        } catch (Exception $e) {
            $error = "Gagal menyimpan event: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<!-- CSS Kustom -->
<style>
    /* Menghilangkan outline saat elemen input, textarea, select, dan button ditekan (fokus) */
    input:focus,
    textarea:focus,
    select:focus,
    button:focus {
        outline: none !important;
        box-shadow: none !important;
    }

    /* Style Kustom untuk Toggle Switch */
    .toggle-checkbox:checked {
        border-color: #6366F1;
    }

    .toggle-checkbox:checked+.toggle-label {
        background-color: #6366F1;
    }

    /* Animasi Modal */
    .modal-enter {
        opacity: 0;
        transform: scale(0.95);
    }

    .modal-enter-active {
        opacity: 1;
        transform: scale(1);
        transition: opacity 300ms, transform 300ms;
    }

    .modal-exit {
        opacity: 1;
        transform: scale(1);
    }

    .modal-exit-active {
        opacity: 0;
        transform: scale(0.95);
        transition: opacity 200ms, transform 200ms;
    }
</style>

<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-4xl font-bold text-gray-900 mb-10">Buat Event</h1>

    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Berhasil!</p>
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Error</p>
            <p><?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">

        <!-- Row 1 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-3">
                <input type="text" name="title" required
                    class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 placeholder-gray-500 text-lg"
                    placeholder="Nama Event">
            </div>

            <!-- Kategori Dropdown -->
            <div class="relative" id="category-dropdown">
                <input type="hidden" name="category_id" id="category_id" required>
                <button type="button" onclick="toggleDropdown()"
                    class="w-full bg-gray-50 rounded-2xl px-5 py-3 text-left flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150">
                    <span id="selected-category-text" class="text-gray-500 text-lg">Category</span>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- List Kategori -->
                <!-- PERBAIKAN: z-50 (sebelumnya z-10) agar muncul di atas area upload -->
                <div id="category-options" class="absolute z-50 mt-2 w-full bg-white rounded-xl shadow-lg border border-gray-100 hidden overflow-hidden">
                    <ul class="max-h-60 overflow-y-auto py-2" id="category-list-ul">
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <button type="button"
                                    onclick="selectCategory('<?php echo $cat['id']; ?>', '<?php echo htmlspecialchars($cat['name']); ?>')"
                                    class="w-full text-left px-5 py-3 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition duration-150 text-lg">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </button>
                            </li>
                        <?php endforeach; ?>

                        <!-- Tombol Add New Category (Memanggil Modal) -->
                        <li class="border-t border-gray-100 mt-1 pt-1">
                            <button type="button" onclick="openModal()"
                                class="w-full text-left px-5 py-3 text-indigo-600 font-medium hover:bg-indigo-50 transition duration-150">
                                + Add new category
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Row 2 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl p-5 h-full">
                <textarea name="description" required rows="10"
                    class="w-full h-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 placeholder-gray-500 resize-none text-lg"
                    placeholder="Deskripsi"></textarea>
            </div>
            <div class="bg-gray-50 rounded-2xl p-8 flex flex-col items-center justify-center text-center h-full min-h-[300px] relative group hover:bg-gray-100 transition border-2 border-dashed border-transparent hover:border-indigo-200">
                <input type="file" name="image" id="image" accept="image/*" required
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                    onchange="previewFileName(this)">
                <div class="bg-gray-200 p-4 rounded-full mb-4 transition group-hover:scale-110 duration-300">
                    <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                </div>
                <p class="text-gray-600 font-medium mb-1 text-lg">Drag photo here</p>
                <p class="text-xs text-gray-400 mb-6">SVG, PNG, JPG</p>
                <span class="bg-indigo-600 text-white px-6 py-2.5 rounded-full text-sm font-medium shadow-md group-hover:bg-indigo-700 transition hover:shadow-lg">
                    Select from computer
                </span>
                <p id="file-name-display" class="mt-4 text-sm text-indigo-600 font-medium truncate max-w-[80%] hidden"></p>
            </div>
        </div>

        <!-- Row 3 -->
        <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center">
            <svg class="w-6 h-6 text-gray-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
            </svg>
            <input type="text" name="location" required
                class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 placeholder-gray-500 text-lg"
                placeholder="Lokasi Event / Online">
        </div>

        <!-- Row 4 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center">
                <svg class="w-6 h-6 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div class="flex-1 flex items-center">
                    <span class="text-gray-500 text-sm mr-2 whitespace-nowrap font-medium">Tanggal Mulai:</span>
                    <input type="datetime-local" name="start_date_time" required
                        class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 text-base cursor-pointer">
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center">
                <svg class="w-6 h-6 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div class="flex-1 flex items-center">
                    <span class="text-gray-500 text-sm mr-2 whitespace-nowrap font-medium">Tanggal Berakhir:</span>
                    <input type="datetime-local" name="end_date_time" required
                        class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 text-base cursor-pointer">
                </div>
            </div>
        </div>

        <!-- Row 5 -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center justify-between">
                <div class="flex items-center flex-1">
                    <span class="text-gray-400 text-lg mr-2 font-semibold">$</span>
                    <input type="number" name="price" id="price" min="0"
                        class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 placeholder-gray-500 text-lg"
                        placeholder="Biaya">
                </div>
                <div class="flex items-center ml-4 border-l border-gray-200 pl-4">
                    <label for="is_free" class="text-gray-700 font-medium mr-3 cursor-pointer select-none">Free</label>
                    <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" name="is_free" id="is_free" value="1"
                            class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-transform duration-200 ease-in-out transform translate-x-0 checked:translate-x-full border-gray-300 checked:border-indigo-600"
                            onchange="togglePrice(this)" />
                        <label for="is_free" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-200 ease-in-out"></label>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 rounded-2xl px-5 py-4 flex items-center">
                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
                <input type="url" name="url"
                    class="w-full bg-transparent border-none focus:ring-0 p-0 text-gray-900 placeholder-gray-500 text-lg"
                    placeholder="URL">
            </div>
        </div>

        <button type="submit" class="w-full bg-[#6366F1] hover:bg-indigo-700 text-white font-bold py-4 rounded-full shadow-lg transition duration-300 text-xl mt-4 transform hover:-translate-y-1">
            Create Event
        </button>
    </form>
</div>

<!-- 🟢 MODAL ADD NEW CATEGORY 🟢 -->
<div id="add-category-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">

        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-50 backdrop-blur-sm" aria-hidden="true" onclick="closeModal()"></div>

        <!-- Posisi tengah -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Konten Modal -->
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl rounded-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="px-6 pt-6 pb-4 bg-white">
                <h3 class="text-xl font-bold leading-6 text-gray-900" id="modal-title">New Category</h3>
                <div class="mt-4">
                    <input type="text" id="new-category-name"
                        class="w-full p-4 bg-gray-50 rounded-xl text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition duration-200 border border-transparent focus:border-indigo-200"
                        placeholder="Category name">
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                <button type="button" onclick="closeModal()"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none">
                    Cancel
                </button>
                <button type="button" onclick="saveNewCategory()"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-[#6366F1] border border-transparent rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none">
                    Add
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // --- Logic Dropdown ---
    const dropdownMenu = document.getElementById('category-options');
    const selectedText = document.getElementById('selected-category-text');
    const hiddenInput = document.getElementById('category_id');

    function toggleDropdown() {
        dropdownMenu.classList.toggle('hidden');
    }

    function selectCategory(id, name) {
        hiddenInput.value = id;
        selectedText.textContent = name;
        selectedText.classList.remove('text-gray-500');
        selectedText.classList.add('text-gray-900');
        dropdownMenu.classList.add('hidden');
    }

    window.addEventListener('click', function(e) {
        if (!document.getElementById('category-dropdown').contains(e.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // --- Logic Toggle Price & File ---
    function togglePrice(checkbox) {
        const priceInput = document.getElementById('price');
        if (checkbox.checked) {
            priceInput.value = 0;
            priceInput.disabled = true;
            priceInput.classList.add('text-gray-400');
            priceInput.placeholder = "0";
        } else {
            priceInput.disabled = false;
            priceInput.classList.remove('text-gray-400');
            priceInput.placeholder = "Biaya";
        }
    }

    function previewFileName(input) {
        const display = document.getElementById('file-name-display');
        if (input.files && input.files[0]) {
            display.textContent = "File selected: " + input.files[0].name;
            display.classList.remove('hidden');
        } else {
            display.classList.add('hidden');
        }
    }

    // --- Logic Modal Add Category ---
    function openModal() {
        document.getElementById('add-category-modal').classList.remove('hidden');
        // Tutup dropdown agar rapi
        dropdownMenu.classList.add('hidden');
        // Fokus ke input
        setTimeout(() => document.getElementById('new-category-name').focus(), 100);
    }

    function closeModal() {
        document.getElementById('add-category-modal').classList.add('hidden');
        document.getElementById('new-category-name').value = '';
    }

    async function saveNewCategory() {
        const nameInput = document.getElementById('new-category-name');
        const name = nameInput.value.trim();

        if (!name) return;

        try {
            const response = await fetch('api/add_category.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    name: name
                })
            });

            const result = await response.json();

            if (result.success) {
                // Tambahkan ke list dropdown
                const ul = document.getElementById('category-list-ul');
                const li = document.createElement('li');
                li.innerHTML = `
                    <button type="button" 
                        onclick="selectCategory('${result.id}', '${result.name}')"
                        class="w-full text-left px-5 py-3 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition duration-150 text-lg">
                        ${result.name}
                    </button>
                `;

                // Masukkan sebelum tombol "Add new" (yang ada di li terakhir)
                const addBtnLi = ul.lastElementChild;
                ul.insertBefore(li, addBtnLi);

                closeModal();
            } else {
                alert(result.message || 'Gagal menambahkan kategori');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghubungi server');
        }
    }
</script>

<?php include '../includes/footer.php'; ?>