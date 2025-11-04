<?php
// kasir/index.php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='kasir') { header('Location: ../login.php'); exit; }

// inisialisasi keranjang session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // array of [produk_id => jumlah]

$message = '';
// aksi tambah ke cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produk_id'])) {
    $pid = intval($_POST['produk_id']);
    $qty = max(1,intval($_POST['qty']));
    // ambil data produk
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=$pid LIMIT 1"));
    if (!$p) { $message = 'Produk tidak ditemukan'; }
    else {
        // cek stok
        if ($qty > $p['stok']) $message = 'Stok tidak cukup';
        else {
            if (isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] += $qty;
            else $_SESSION['cart'][$pid] = $qty;
            $message = 'Produk ditambahkan ke keranjang';
        }
    }
    header('Location: index.php'); exit;
}

// pencarian produk (server-side)
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$produk_list = [];
if ($search !== '') {
    $q = mysqli_real_escape_string($conn, $search);
    $res = mysqli_query($conn, "SELECT * FROM produk WHERE nama_produk LIKE '%$q%' LIMIT 50");
    while($r = mysqli_fetch_assoc($res)) $produk_list[] = $r;
} else {
    $res = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 30");
    while($r = mysqli_fetch_assoc($res)) $produk_list[] = $r;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Kasir - Penjualan</title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <div class="header"><h2>Kasir - Transaksi</h2>
    <div>
      <span class="small">Halo, <?=htmlspecialchars($_SESSION['user']['nama'])?></span>
      <a href="../logout.php" class="btn">Logout</a>
    </div>
  </div>

  <nav>
    <a href="../index.php" class="btn">Dashboard</a>
    <a href="cart.php" class="btn">Lihat Keranjang (<?=count($_SESSION['cart'])?>)</a>
  </nav>

  <form method="get" action="">
    <div class="form-row"><label>Cari Produk (ketik nama)</label>
      <input type="text" name="q" value="<?=htmlspecialchars($search)?>">
      <button class="btn" type="submit">Cari</button>
    </div>
  </form>

  <?php if ($message): ?><div class="notice"><?=htmlspecialchars($message)?></div><?php endif; ?>

  <h3>Daftar Produk</h3>
  <table>
    <tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach($produk_list as $p): ?>
      <tr>
        <td><?=htmlspecialchars($p['nama_produk'])?></td>
        <td><?=number_format($p['harga'],2)?></td>
        <td><?=$p['stok']?></td>
        <td>
          <form method="post" style="display:inline-block">
            <input type="hidden" name="produk_id" value="<?=$p['id']?>">
            <input type="number" name="qty" value="1" min="1" style="width:60px">
            <button class="btn" type="submit">Tambah</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p class="footer">Prosedural, server-side form submit.</p>
</div>
</body></html>
