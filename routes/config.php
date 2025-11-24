<!-- config.php -->
<?php
    // config.php 
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "sippti_plus";
    
    $conn = new mysqli($host, $user, $password, $database);
    
    
if ($conn->connect_error) {
    die("Gagal konek: " . $conn->connect_error);
} else {
    echo "Berhasil terkoneksi dengan database!";
}
?>