<?php
include 'config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }
$id = intval($_GET['id']);
$res = $conn->query("SELECT file_path FROM songs WHERE id=$id");
if ($res->num_rows) {
    $row = $res->fetch_assoc();
    $fp = $row['file_path'];
    if (file_exists($fp)) @unlink($fp);
}
$conn->query("DELETE FROM songs WHERE id=$id");
header('Location: admin_dashboard.php'); exit;
