<?php
// admin/produk.php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { header('Location: ../login.php'); exit; }

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// tambah produk
if ($action == 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    mysqli_query($conn, "INSERT INTO produk (nama_produk,harga,stok) VALUES ('$nama',$harga,$stok)");
    header('Location: produk.php'); exit;
}

// edit produk
if ($action == 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    mysqli_query($conn, "UPDATE produk SET nama_produk='$nama', harga=$harga, stok=$stok WHERE id=$id");
    header('Location: produk.php'); exit;
}

// delete produk
if ($action == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header('Location: produk.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Kelola Produk</title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>Kelola Produk</h2>
    <div><a href="dashboard.php" class="btn">Kembali</a> <a href="../logout.php" class="btn">Logout</a></div>
  </div>

<?php if ($action == 'list'): ?>
  <a href="produk.php?action=add" class="btn btn-primary">Tambah Produk</a>
  <table>
    <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php $res = mysqli_query($conn,"SELECT * FROM produk ORDER BY id DESC");
      while($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?=$row['id']?></td>
        <td><?=htmlspecialchars($row['nama_produk'])?></td>
        <td><?=number_format($row['harga'],2)?></td>
        <td><?=$row['stok']?></td>
        <td>
          <a class="btn" href="produk.php?action=edit&id=<?=$row['id']?>">Edit</a>
          <a class="btn" href="produk.php?action=delete&id=<?=$row['id']?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php elseif ($action == 'add'): ?>
  <h3>Tambah Produk</h3>
  <form method="post" action="produk.php?action=add">
    <div class="form-row"><label>Nama Produk</label><input type="text" name="nama_produk" required></div>
    <div class="form-row"><label>Harga</label><input type="number" step="0.01" name="harga" required></div>
    <div class="form-row"><label>Stok</label><input type="number" name="stok" required></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="produk.php" class="btn">Batal</a>
  </form>
<?php elseif ($action == 'edit'): 
  $id = intval($_GET['id']);
  $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=$id"));
?>
  <h3>Edit Produk</h3>
  <form method="post" action="produk.php?action=edit">
    <input type="hidden" name="id" value="<?=$r['id']?>">
    <div class="form-row"><label>Nama Produk</label><input type="text" name="nama_produk" value="<?=htmlspecialchars($r['nama_produk'])?>" required></div>
    <div class="form-row"><label>Harga</label><input type="number" step="0.01" name="harga" value="<?=$r['harga']?>" required></div>
    <div class="form-row"><label>Stok</label><input type="number" name="stok" value="<?=$r['stok']?>" required></div>
    <button class="btn btn-primary" type="submit">Update</button>
    <a href="produk.php" class="btn">Batal</a>
  </form>
<?php endif; ?>

</div></body></html>
