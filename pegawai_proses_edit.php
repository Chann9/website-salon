<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] != 'admin') {
    header("Location: login_pegawai.php");
    exit();
}

// Ambil data dari form
$id             = mysqli_real_escape_string($koneksi, $_POST['id_pegawai']);
$nama_pegawai   = mysqli_real_escape_string($koneksi, $_POST['nama_pegawai']);
$username       = mysqli_real_escape_string($koneksi, $_POST['username']);
$password       = trim($_POST['password']);
$divisi         = mysqli_real_escape_string($koneksi, $_POST['divisi']);

// Cek username apakah sudah dipakai pegawai lain
$cek = mysqli_query($koneksi,"
SELECT *
FROM pegawai
WHERE username='$username'
AND id_pegawai != '$id'
");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
            alert('Username sudah digunakan oleh pegawai lain!');
            window.history.back();
          </script>";

    exit();
}

// Jika password dikosongkan
if($password == ""){

    $query = mysqli_query($koneksi,"
    UPDATE pegawai
    SET
        nama_pegawai='$nama_pegawai',
        username='$username',
        divisi='$divisi'
    WHERE id_pegawai='$id'
    ");

}else{

    // Kalau login kamu masih plain text, gunakan ini
    $password = mysqli_real_escape_string($koneksi,$password);

    // Kalau nanti login sudah memakai password_hash(),
    // ganti baris di atas menjadi:
    // $password = password_hash($password, PASSWORD_DEFAULT);

    $query = mysqli_query($koneksi,"
    UPDATE pegawai
    SET
        nama_pegawai='$nama_pegawai',
        username='$username',
        password='$password',
        divisi='$divisi'
    WHERE id_pegawai='$id'
    ");

}

// Hasil update
if($query){

    echo "<script>
            alert('Data pegawai berhasil diperbarui.');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";

}else{

    echo "<script>
            alert('Gagal memperbarui data pegawai!');
            window.history.back();
          </script>";

}
?>