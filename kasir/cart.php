<?php
// kasir/cart.php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='kasir') { header('Location: ../login.php'); exit; }

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$msg = '';

// update qty atau hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach($_POST['qty'] as $pid => $q) {
            $pid = intval($pid); $q = max(0,intval($q));
            if ($q == 0) unset($_SESSION['cart'][$pid]);
            else $_SESSION['cart'][$pid] = $q;
        }
        $msg = 'Keranjang diperbarui';
    }
    if (isset($_POST['checkout'])) {
        // proses checkout: butuh pelanggan pilihan (boleh null)
        $id_pelanggan = empty($_POST['pelanggan']) ? 'NULL' : intval($_POST['pelanggan']);
        // hitung total, cek stok sekali lagi
        $total = 0; $items = [];
        foreach($_SESSION['cart'] as $pid=>$q) {
            $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=$pid"));
            if (!$p) { $msg = 'Produk tidak ditemukan: '.$pid; break; }
            if ($q > $p['stok']) { $msg = 'Stok kurang untuk produk '.$p['nama_produk']; break; }
            $subtotal = $p['harga'] * $q;
            $total += $subtotal;
            $items[] = ['produk' => $p, 'qty'=>$q, 'subtotal'=>$subtotal];
        }
        if (!$msg) {
            // insert penjualan
            $user_id = intval($_SESSION['user']['id']);
            $sql = "INSERT INTO penjualan (total, id_pelanggan, id_user) VALUES ($total, $id_pelanggan, $user_id)";
            mysqli_query($conn, $sql);
            $penjualan_id = mysqli_insert_id($conn);
            // insert detail, update stok
            foreach($items as $it) {
                $p = $it['produk'];
                $q = $it['qty'];
                $sub = $it['subtotal'];
                mysqli_query($conn, "INSERT INTO detail_penjualan (penjualan_id, produk_id, jumlah, subtotal) VALUES ($penjualan_id, {$p['id']}, $q, $sub)");
                // kurangi stok
                mysqli_query($conn, "UPDATE produk SET stok = stok - $q WHERE id = {$p['id']}");
            }
            // kosongkan cart, redirect ke cetak
            $_SESSION['last_penjualan_id'] = $penjualan_id;
            $_SESSION['cart'] = [];
            header('Location: cetak.php?id='.$penjualan_id);
            exit;
        }
    }
}

// ambil daftar pelanggan untuk select
$pelanggan_res = mysqli_query($conn,"SELECT * FROM pelanggan ORDER BY nama ASC");
$pelanggan_list = [];
while($r=mysqli_fetch_assoc($pelanggan_res)) $pelanggan_list[] = $r;
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Keranjang</title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>Keranjang Belanja</h2>
    <div><a href="index.php" class="btn">Kembali</a></div>
  </div>

  <?php if($msg): ?><div class="notice"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <form method="post" action="">
    <table>
      <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
      <?php
      $total = 0;
      if (count($_SESSION['cart'])==0): ?>
        <tr><td colspan="4">Keranjang kosong</td></tr>
      <?php else:
        foreach($_SESSION['cart'] as $pid=>$q):
          $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=".intval($pid)));
          $sub = $p['harga'] * $q; $total += $sub;
      ?>
        <tr>
          <td><?=htmlspecialchars($p['nama_produk'])?></td>
          <td><?=number_format($p['harga'],2)?></td>
          <td><input type="number" name="qty[<?=$p['id']?>]" value="<?=$q?>" min="0" style="width:80px"></td>
          <td><?=number_format($sub,2)?></td>
        </tr>
      <?php endforeach; endif; ?>
      <tr><th colspan="3">Total</th><th><?=number_format($total,2)?></th></tr>
    </table>

    <div class="form-row">
      <label>Pilih Pelanggan (opsional)</label>
      <select name="pelanggan">
        <option value="">-- Umum / Tunai --</option>
        <?php foreach($pelanggan_list as $pl): ?>
          <option value="<?=$pl['id']?>"><?=htmlspecialchars($pl['nama'])?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" name="update" class="btn">Update Keranjang</button>
    <button type="submit" name="checkout" class="btn btn-primary">Bayar Sekarang</button>
  </form>

</div></body></html>
