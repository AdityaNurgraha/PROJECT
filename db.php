<?php
// db.php
$DB_HOST = 'localhost';
$DB_NAME = 'kasir_app';
$DB_USER = 'root';
$DB_PASS = ''; // sesuaikan

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Koneksi DB gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
?>
