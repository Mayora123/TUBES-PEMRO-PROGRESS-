<?php
// confess.php - form to submit anonymous confession
require 'config/koneksi.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $isi = trim($_POST['isi']);
    if(strlen($isi) < 5){
        $error = "Isi confess minimal 5 karakter.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO confessions(isi) VALUES(?)");
        $stmt->execute([$isi]);
        header("Location: index.php?msg=terkirim");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Kirim Confess</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<main class="container">
  <h1>Kirim Confess</h1>
  <?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post" onsubmit="return validateConfessForm();">
    <label>Isi Confess</label><br>
    <textarea id="isi" name="isi" rows="6" cols="60"><?php echo isset($_POST['isi'])?htmlspecialchars($_POST['isi']):''; ?></textarea><br>
    <button type="submit" class="btn">Kirim</button>
  </form>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
