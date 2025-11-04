<?php
// kasir/cetak.php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) ) { header('Location: ../login.php'); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$penj = mysqli_fetch_assoc(mysqli_query($conn,"SELECT p.*, u.nama_lengkap as kasir, pel.nama as pelanggan FROM penjualan p LEFT JOIN users u ON p.id_user=u.id LEFT JOIN pelanggan pel ON p.id_pelanggan=pel.id WHERE p.id=$id"));
if (!$penj) { echo "Penjualan tidak ditemukan"; exit; }
$details = mysqli_query($conn,"SELECT d.*, pr.nama_produk FROM detail_penjualan d JOIN produk pr ON d.produk_id = pr.id WHERE d.penjualan_id=$id");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Struk #<?=$id?></title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <h2>Struk Penjualan</h2>
  <p>No: <?=$id?> | Tanggal: <?=$penj['tanggal']?></p>
  <p>Kasir: <?=htmlspecialchars($penj['kasir'])?> | Pelanggan: <?=htmlspecialchars($penj['pelanggan'] ?: 'Umum')?></p>

  <table>
    <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php while($d = mysqli_fetch_assoc($details)): ?>
      <tr>
        <td><?=htmlspecialchars($d['nama_produk'])?></td>
        <td><?=$d['jumlah']?></td>
        <td><?=number_format($d['subtotal'],2)?></td>
      </tr>
    <?php endwhile; ?>
    <tr><th colspan="2">Total</th><th><?=number_format($penj['total'],2)?></th></tr>
  </table>

  <p>-- Terima kasih --</p>
  <a href="index.php" class="btn">Kembali ke Kasir</a>
</div>
</body></html>
