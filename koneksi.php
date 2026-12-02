<?php
$host     = "localhost";
$username = "root";       // Bawaan XAMPP biasanya root
$password = "";           // Bawaan XAMPP biasanya kosong
$database = "salon_db";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>