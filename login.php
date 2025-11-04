<?php
session_start();
require 'db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = md5(trim($_POST['password'])); // sesuai preferensi MD5
    $sql = "SELECT * FROM users WHERE username='".mysqli_real_escape_string($conn,$user)."' AND pass='".mysqli_real_escape_string($conn,$pass)."' LIMIT 1";
    $res = mysqli_query($conn,$sql);
    if ($res && mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);
        // simpan ke session (sesuaikan: simpan id & role)
        $_SESSION['user'] = ['id'=>$row['id'], 'username'=>$row['username'], 'role'=>$row['role'], 'nama'=>$row['nama_lengkap']];
        header('Location: index.php');
        exit;
    } else {
        $msg = 'Login gagal. Periksa username/password.';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login - Kasir</title>
<link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
  <div class="header"><h2>Login Aplikasi Kasir</h2></div>
  <?php if($msg): ?><div class="notice"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <form method="post" action="">
    <div class="form-row"><label>Username</label><input type="text" name="username" required></div>
    <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn btn-primary" type="submit">Login</button>
  </form>
</div>
</body></html>
