<?php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') {
    header('Location: ../login.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Dashboard</title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>Admin Dashboard</h2>
    <div>
      <span class="small">Halo, <?=htmlspecialchars($_SESSION['user']['nama'])?></span>
      <a href="../logout.php" class="btn">Logout</a>
    </div>
  </div>
  <nav>
    <a href="produk.php">Kelola Produk</a>
    <a href="pelanggan.php">Kelola Pelanggan</a>
    <a href="../index.php">Ke Halaman Utama</a>
  </nav>

  <h3>Ringkasan</h3>
  <?php
  // ringkasan singkat: jumlah produk, pelanggan, penjualan hari ini
  $r1 = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM produk"))[0];
  $r2 = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM pelanggan"))[0];
  $r3 = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM penjualan WHERE DATE(tanggal)=CURDATE()"))[0];
  ?>
  <table>
    <tr><th>Jumlah Produk</th><th>Jumlah Pelanggan</th><th>Penjualan Hari Ini</th></tr>
    <tr><td><?=$r1?></td><td><?=$r2?></td><td><?=$r3?></td></tr>
  </table>

  <p class="footer">&copy; Aplikasi Kasir Sederhana</p>
</div>
</body></html>
