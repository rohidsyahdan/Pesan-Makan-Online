<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
</head>
<body>
  <h1>Selamat datang, <?php echo $_SESSION['username']; ?>!</h1>
  <p>Anda berhasil login ke sistem pemesanan makanan.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
