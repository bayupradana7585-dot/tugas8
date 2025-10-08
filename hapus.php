<?php
include 'config.php';
if (!isset($_SESSION['user'])) {
  echo "<script>alert('Silakan login dulu!');window.location='login.php';</script>";
  exit;
}
$id = $_GET['id'];
$koneksi->query("DELETE FROM dosen WHERE id_dosen='$id'");
echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
?>

