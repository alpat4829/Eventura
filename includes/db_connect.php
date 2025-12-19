<?php
// includes/db_connect.php (DEBUG MODE)
global $pdo;

$host = 'localhost';
$db   = 'eventura_db';
$user = 'root';        // Cek lagi
$pass = '';            // Cek lagi (Harus kosong jika default XAMPP)
$charset = 'utf8mb4';

// Coba definisikan PORT jika default (3306) tidak bekerja.
// $dsn = "mysql:host=$host;port=3306;dbname=$db;charset=$charset"; 
$dsn = "mysql:host=$host;dbname=$db;charset=$charset"; 

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 2. Inisialisasi variabel global $pdo
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jika koneksi gagal, kita akan mematikan skrip dan menampilkan error
    die("PDO KONEKSI GAGAL! PESAN LENGKAP: " . $e->getMessage()); 
}
?>