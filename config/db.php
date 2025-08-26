<?php
// ==== Konfigurasi URL dasar ====
// Ganti sesuai folder project kamu di htdocs
// Misal: kalau project di htdocs/ga-crud → '/ga-crud/'
// kalau langsung di htdocs tanpa folder → '/'
define('BASE_URL', '/ga_crud_app/');

// ==== Konfigurasi Database ====
$host = "localhost";        // biasanya localhost
$user = "root";             // username MySQL
$pass = "";                 // password MySQL (XAMPP biasanya kosong)
$db   = "general_affair";   // nama database

// ==== Buat koneksi ====
$conn = new mysqli($host, $user, $pass, $db);

// ==== Cek koneksi ====
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset agar aman untuk UTF-8 (emoji, bahasa asing, dll)
$conn->set_charset("utf8mb4");