<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #2196F3, #E3F2FD);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }
    h2 { color: #1976D2; margin-bottom: 20px; }
    input {
      width: 100%; padding: 10px; margin: 8px 0;
      border: 1px solid #90CAF9; border-radius: 6px;
    }
    button {
      width: 100%; padding: 10px; background: #1976D2;
      color: white; border: none; border-radius: 6px;
      cursor: pointer; transition: 0.3s;
    }
    button:hover { background: #0D47A1; }
    p { color: red; }
  </style>
</head>
<body>

<div class="login-box">
  <h2>Login Admin</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <?php
  if (isset($_POST['login'])) {
      $username = $_POST['username'];
      $password = md5($_POST['password']);
      $cek = $koneksi->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
      if ($cek->num_rows > 0) {
          $_SESSION['user'] = $username;
          echo "<script>alert('Login berhasil!');window.location='index.php';</script>";
      } else {
          echo "<p>Username atau password salah!</p>";
      }
  }
  ?>
</div>

</body>
</html>

