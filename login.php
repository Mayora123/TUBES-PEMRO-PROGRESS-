<?php
// TAMPILKAN ERROR (WAJIB)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'config/koneksi.php';

if (isset($_SESSION['admin'])) {
    header('Location: admin/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['admin'] = $u['id'];

        if (!empty($_POST['remember'])) {
            setcookie('remember_admin', $username, time() + 86400 * 7);
        }

        header('Location: admin/dashboard.php');
        exit;
    } else {
        $error = 'Login gagal.';
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">
    <h2 style="font-weight:600;">Login Admin</h2>

    <?php if (!empty($error)) : ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Username</label><br>
        <input type="text" name="username"><br><br>

        <label>Password</label><br>
        <input type="password" name="password"><br><br>

        <label><input type="checkbox" name="remember"> Remember me</label><br><br>

        <button class="btn" type="submit">Login</button>
    </form>
</main>

</body>
</html>
