<?php
// index.php - public view of approved confessions
session_start();
require 'config/koneksi.php';
$stmt = $pdo->query("SELECT * FROM confessions WHERE status='approved' ORDER BY tanggal DESC");
$confessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Confess - Publik</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="container">
  <h1>Confessions</h1>
  <p><a href="confess.php" class="btn">Kirim Confess</a></p>
  <div class="list">
  <?php foreach($confessions as $c): ?>
    <div class="card">
      <p class="isi"><?php echo nl2br(htmlspecialchars($c['isi'])); ?></p>
      <small><?php echo $c['tanggal']; ?></small>
    </div>
  <?php endforeach; ?>
  <?php if(count($confessions)===0) echo '<p>Tidak ada confess.</p>'; ?>
  </div>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
