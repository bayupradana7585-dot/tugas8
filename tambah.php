<?php
include 'config.php';
if (!isset($_SESSION['user'])) {
  echo "<script>alert('Silakan login dulu!');window.location='login.php';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Dosen</title>
<style>
  body {font-family:'Segoe UI'; background:linear-gradient(135deg,#2196F3,#E3F2FD);}
  .form-box {width:400px;margin:80px auto;background:white;padding:25px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
  h2 {text-align:center;color:#1976D2;}
  input,select {width:100%;padding:10px;margin:8px 0;border:1px solid #90CAF9;border-radius:6px;}
  button {width:100%;padding:10px;background:#1976D2;color:white;border:none;border-radius:6px;cursor:pointer;}
  button:hover {background:#0D47A1;}
  a {display:block;text-align:center;margin-top:10px;color:#1976D2;text-decoration:none;}
</style>
</head>
<body>

<div class="form-box">
<h2>Tambah Dosen</h2>
<form method="post">
  <input type="text" name="nip" placeholder="NIP" required>
  <input type="text" name="nama_dosen" placeholder="Nama Dosen" required>
  <select name="jenis_kelamin" required>
    <option value="">-- Jenis Kelamin --</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
  </select>
  <input type="text" name="mata_kuliah" placeholder="Mata Kuliah" required>
  <input type="text" name="no_telp" placeholder="No Telepon" required>
  <input type="email" name="email" placeholder="Email" required>
  <button type="submit" name="simpan">Simpan</button>
</form>
<a href="index.php">← Kembali</a>
</div>

<?php
if (isset($_POST['simpan'])) {
  $koneksi->query("INSERT INTO dosen (nip, nama_dosen, jenis_kelamin, mata_kuliah, no_telp, email)
  VALUES ('$_POST[nip]','$_POST[nama_dosen]','$_POST[jenis_kelamin]','$_POST[mata_kuliah]','$_POST[no_telp]','$_POST[email]')");
  echo "<script>alert('Data berhasil ditambahkan!');window.location='index.php';</script>";
}
?>
</body>
</html>

