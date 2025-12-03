<?php
require 'config/koneksi.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(strlen($username)<3 || strlen($password)<3){
        $error = 'Username/password minimal 3 karakter';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users(username,password) VALUES(?,?)");
        $stmt->execute([$username,$hash]);
        header('Location: login.php?msg=registered');
        exit;
    }
}
?>
