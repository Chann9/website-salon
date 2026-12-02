<?php
session_start();
include 'koneksi.php';

// Proteksi halaman (hanya admin)
if (!isset($_SESSION['pegawai_valid']) || $_SESSION['pegawai_valid']['divisi'] != 'admin') {
    header("Location: login_pegawai.php");
    exit();
}

// Cek apakah parameter id ada
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php?page=pegawai");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Cek apakah data pegawai ada
$cek = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE id_pegawai='$id'");

if (mysqli_num_rows($cek) == 0) {
    echo "<script>
            alert('Data pegawai tidak ditemukan!');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";
    exit();
}

// Mencegah admin menghapus akun yang sedang login
if ($_SESSION['pegawai_valid']['id_pegawai'] == $id) {
    echo "<script>
            alert('Anda tidak dapat menghapus akun yang sedang digunakan!');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";
    exit();
}

// Hapus data
$query = mysqli_query($koneksi, "DELETE FROM pegawai WHERE id_pegawai='$id'");

if ($query) {

    echo "<script>
            alert('Data pegawai berhasil dihapus.');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";

} else {

    echo "<script>
            alert('Data pegawai gagal dihapus!');
            window.location='admin_dashboard.php?page=pegawai';
          </script>";

}
?>