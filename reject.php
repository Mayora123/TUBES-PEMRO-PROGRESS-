<?php
// admin/reject.php
session_start();
require '../config/koneksi.php';
if(!isset($_SESSION['admin'])) header('Location: ../login.php');

$id = isset($_GET['id'])?intval($_GET['id']):0;
if($id){
    $stmt = $pdo->prepare("UPDATE confessions SET status='rejected' WHERE id=?");
    $stmt->execute([$id]);
}
header('Location: dashboard.php?msg=rejected');
exit;
?>