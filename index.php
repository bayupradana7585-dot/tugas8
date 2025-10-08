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
  <title>Data Dosen</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #2196F3, #E3F2FD);
      margin: 0; padding: 0;
    }
    h1 { text-align: center; color: white; margin-top: 40px; }
    .container { width: 90%; margin: 30px auto; text-align: center; }
    a.btn {
      display: inline-block; background: #1976D2; color: white;
      padding: 10px 20px; border-radius: 8px; text-decoration: none;
      font-weight: bold; margin: 5px; transition: 0.3s;
    }
    a.btn:hover { background: #1565C0; }
    table {
      margin-top: 20px; border-collapse: collapse; width: 100%;
      background-color: white; border-radius: 12px;
      overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td { padding: 12px 15px; text-align: left; }
    th { background: #1976D2; color: white; }
    tr:nth-child(even) { background: #E3F2FD; }
    tr:hover { background-color: #BBDEFB; transition: 0.3s; }
    .aksi a { margin: 0 5px; color: white; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 14px; }
    .edit { background: #0288D1; }
    .hapus { background: #D32F2F; }
  </style>
</head>
<body>

<h1>Data Dosen Kampus</h1>
<div class="container">
  <a href="tambah.php" class="btn">+ Tambah Dosen</a>
  <a href="logout.php" class="btn" style="background:#D32F2F;">Logout</a>

  <table>
    <tr>
      <th>No</th>
      <th>NIP</th>
      <th>Nama Dosen</th>
      <th>Jenis Kelamin</th>
      <th>Mata Kuliah</th>
      <th>No Telepon</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $data = $koneksi->query("SELECT * FROM dosen");
    while($row = $data->fetch_assoc()):
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nip'] ?></td>
      <td><?= $row['nama_dosen'] ?></td>
      <td><?= $row['jenis_kelamin'] ?></td>
      <td><?= $row['mata_kuliah'] ?></td>
      <td><?= $row['no_telp'] ?></td>
      <td><?= $row['email'] ?></td>
      <td class="aksi">
        <a href="edit.php?id=<?= $row['id_dosen'] ?>" class="edit">Edit</a>
        <a href="hapus.php?id=<?= $row['id_dosen'] ?>" class="hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>

