<?php
include 'config.php';
if (!isset($_SESSION['user'])) {
  echo "<script>alert('Silakan login dulu!');window.location='login.php';</script>";
  exit;
}

$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM dosen WHERE id_dosen='$id'")->fetch_assoc();

if (isset($_POST['ubah'])) {
  $koneksi->query("UPDATE dosen SET
    nip='$_POST[nip]',
    nama_dosen='$_POST[nama_dosen]',
    jenis_kelamin='$_POST[jenis_kelamin]',
    mata_kuliah='$_POST[mata_kuliah]',
    no_telp='$_POST[no_telp]',
    email='$_POST[email]'
    WHERE id_dosen='$id'");
  echo "<script>alert('Data berhasil diubah!');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Dosen</title>
<style>
  body{font-family:'Segoe UI';background:linear-gradient(135deg,#2196F3,#E3F2FD);}
  .form-box{width:400px;margin:80px auto;background:white;padding:25px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
  h2{text-align:center;color:#1976D2;}
  input,select{width:100%;padding:10px;margin:8px 0;border:1px solid #90CAF9;border-radius:6px;}
  button{width:100%;padding:10px;background:#0288D1;color:white;border:none;border-radius:6px;}
  button:hover{background:#0277BD;}
  a{display:block;text-align:center;margin-top:10px;color:#1976D2;text-decoration:none;}
</style>
</head>
<body>

<div class="form-box">
<h2>Edit Dosen</h2>
<form method="post">
  <input type="text" name="nip" value="<?= $data['nip'] ?>" required>
  <input type="text" name="nama_dosen" value="<?= $data['nama_dosen'] ?>" required>
  <select name="jenis_kelamin" required>
    <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
    <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
  </select>
  <input type="text" name="mata_kuliah" value="<?= $data['mata_kuliah'] ?>" required>
  <input type="text" name="no_telp" value="<?= $data['no_telp'] ?>" required>
  <input type="email" name="email" value="<?= $data['email'] ?>" required>
  <button type="submit" name="ubah">Ubah</button>
</form>
<a href="index.php">← Kembali</a>
</div>
</body>
</html>

