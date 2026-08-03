<?php
session_start();
// Proteksi: Hanya role 'admin' yang bisa mengeksekusi file ini
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Admin yang boleh menghapus data.'); window.location='index.php';</script>";
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses ditolak! Anda tidak memiliki izin untuk menghapus data.');
            window.location.href = 'index.php';
          </script>";
    exit;
}

include('koneksi.php');

$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM surat WHERE id='$id'");

if ($query) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>