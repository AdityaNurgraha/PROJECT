<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$role = $_SESSION['user']['role'];
if ($role === 'admin') header('Location: admin/dashboard.php');
else header('Location: kasir/index.php');
exit;
