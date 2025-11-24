<?php
// koneksi.php

$host = 'localhost';     // atau 127.0.0.1
$user = 'root';          // default user Laragon/XAMPP
$password = '';          // kosongkan jika belum diset
$database = 'nama_database'; // ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $password, $database);

// Periksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>