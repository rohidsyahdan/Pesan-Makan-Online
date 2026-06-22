<?php
session_start();

// Contoh data login (bisa diganti dengan database)
$valid_username = "admin";
$valid_password = "12345";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: index.php"); // redirect ke halaman dashboard
    exit;
} else {
    echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
}
?>
