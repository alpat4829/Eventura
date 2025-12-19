<?php
// includes/midtrans-config.php
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Memuat .env
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Pengaturan Midtrans
// Pastikan variabel $_ENV['MIDTRANS_SERVER_KEY'] ada di file .env Anda
\Midtrans\Config::$serverKey = $_ENV['MIDTRANS_SERVER_KEY'];
\Midtrans\Config::$clientKey = $_ENV['MIDTRANS_CLIENT_KEY'];

// PERBAIKAN KRUSIAL: Ubah string "false" menjadi boolean false asli
// Jika di .env tertulis false, perbandingan ini menghasilkan boolean false
\Midtrans\Config::$isProduction = ($_ENV['MIDTRANS_IS_PRODUCTION'] === 'true');

\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// Sertakan fungsi database jika diperlukan
require_once 'functions.php';