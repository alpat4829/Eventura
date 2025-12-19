    <?php
// includes/functions.php

    /**
     * Memulai sesi dan memastikan user_id ada
     */
    function start_session_and_check_login()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    /**
     * Memulai sesi dan memeriksa apakah user adalah Admin
     */
    function start_session_and_check_admin()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            // Redireksi ke halaman login atau halaman utama
            header("Location: index.php");
            exit;
        }
    }

    /**
     * Mendapatkan koneksi PDO dari db_connect.php
     */
    function get_pdo()
    {
        // Memastikan koneksi dimuat (variabel $pdo dibuat)
        require_once 'db_connect.php';

        // PENTING: Panggil global $pdo agar variabel yang dibuat di db_connect.php
        // tersedia di dalam fungsi ini.
        global $pdo;

        // Periksa apakah $pdo berhasil diakses
        if (!isset($pdo) || !$pdo) {
            // Jika ini muncul, berarti ada masalah serius pada environment atau include.
            die("VARIABEL \$pdo HILANG. Cek global di db_connect.php.");
        }

        return $pdo;
    }   
    ?>