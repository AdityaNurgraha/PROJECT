<?php
// admin/pelanggan.php
session_start();
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') { header('Location: ../login.php'); exit; }

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'add' && $_SERVER['REQUEST_METHOD']==='POST') {
    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $tel = mysqli_real_escape_string($conn,$_POST['telepon']);
    mysqli_query($conn,"INSERT INTO pelanggan (nama,alamat,telepon) VALUES ('$nama','$alamat','$tel')");
    header('Location: pelanggan.php'); exit;
}
if ($action == 'edit' && $_SERVER['REQUEST_METHOD']==='POST') {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $tel = mysqli_real_escape_string($conn,$_POST['telepon']);
    mysqli_query($conn,"UPDATE pelanggan SET nama='$nama', alamat='$alamat', telepon='$tel' WHERE id=$id");
    header('Location: pelanggan.php'); exit;
}
if ($action == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn,"DELETE FROM pelanggan WHERE id=$id");
    header('Location: pelanggan.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Kelola Pelanggan</title>
<link rel="stylesheet" href="../styles.css"></head>
<body>
<div class="container">
  <div class="header">
    <h2>Kelola Pelanggan</h2>
    <div><a href="dashboard.php" class="btn">Kembali</a></div>
  </div>

<?php if ($action == 'list'): ?>
  <a href="pelanggan.php?action=add" class="btn btn-primary">Tambah Pelanggan</a>
  <table><tr><th>ID</th><th>Nama</th><th>Telepon</th><th>Aksi</th></tr>
    <?php $res = mysqli_query($conn,"SELECT * FROM pelanggan ORDER BY id DESC");
    while($r=mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?=$r['id']?></td>
        <td><?=htmlspecialchars($r['nama'])?></td>
        <td><?=htmlspecialchars($r['telepon'])?></td>
        <td>
          <a class="btn" href="pelanggan.php?action=edit&id=<?=$r['id']?>">Edit</a>
          <a class="btn" href="pelanggan.php?action=delete&id=<?=$r['id']?>" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php elseif ($action == 'add'): ?>
  <h3>Tambah Pelanggan</h3>
  <form method="post" action="pelanggan.php?action=add">
    <div class="form-row"><label>Nama</label><input type="text" name="nama" required></div>
    <div class="form-row"><label>Alamat</label><textarea name="alamat"></textarea></div>
    <div class="form-row"><label>Telepon</label><input type="text" name="telepon"></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="pelanggan.php" class="btn">Batal</a>
  </form>
<?php elseif ($action == 'edit'):
  $id = intval($_GET['id']);
  $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pelanggan WHERE id=$id"));
?>
  <h3>Edit Pelanggan</h3>
  <form method="post" action="pelanggan.php?action=edit">
    <input type="hidden" name="id" value="<?=$r['id']?>">
    <div class="form-row"><label>Nama</label><input type="text" name="nama" value="<?=htmlspecialchars($r['nama'])?>" required></div>
    <div class="form-row"><label>Alamat</label><textarea name="alamat"><?=htmlspecialchars($r['alamat'])?></textarea></div>
    <div class="form-row"><label>Telepon</label><input type="text" name="telepon" value="<?=htmlspecialchars($r['telepon'])?>"></div>
    <button class="btn btn-primary" type="submit">Update</button>
    <a href="pelanggan.php" class="btn">Batal</a>
  </form>
<?php endif; ?>

</div></body></html>
