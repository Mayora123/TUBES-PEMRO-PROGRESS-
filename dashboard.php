<?php
// admin/dashboard.php
session_start();
require '../config/koneksi.php';
if(!isset($_SESSION['admin'])) header('Location: ../login.php');

$msg = isset($_GET['msg'])?$_GET['msg']:'';
$pending = $pdo->query("SELECT * FROM confessions WHERE status='pending' ORDER BY tanggal DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<main class="container">
  <h1>Admin Dashboard</h1>
  <p><a href="../logout.php" class="btn">Logout</a></p>
  <?php if($msg) echo '<p class="info">'.htmlspecialchars($msg).'</p>'; ?>
  <h2>Pending Confessions</h2>
  <?php if(count($pending)===0) echo '<p>Tidak ada pending.</p>'; ?>
  <table class="tbl">
    <tr><th>ID</th><th>Isi</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php foreach($pending as $p): ?>
    <tr>
      <td><?php echo $p['id']; ?></td>
      <td><?php echo nl2br(htmlspecialchars($p['isi'])); ?></td>
      <td><?php echo $p['tanggal']; ?></td>
      <td>
        <a class="btn" href="approve.php?id=<?php echo $p['id']; ?>">Approve</a>
        <a class="btn" href="reject.php?id=<?php echo $p['id']; ?>">Reject</a>
        <a class="btn" href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Hapus?');">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</main>
</body>
</html>
