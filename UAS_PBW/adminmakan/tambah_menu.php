<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
  $nama = $_POST['nama_menu'];
  $harga = $_POST['harga'];

  mysqli_query($conn, "INSERT INTO menu VALUES(NULL,'$nama','$harga')");
  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Menu</title>
<style>
body{font-family:Arial;background:#f4f6f9}
.form-box{width:400px;margin:100px auto;background:#fff;padding:20px;border-radius:8px}
input,button{width:100%;padding:10px;margin:8px 0}
button{background:#28a745;color:white;border:none}
a{text-decoration:none}
</style>
</head>
<body>

<div class="form-box">
<h2>Tambah Menu</h2>
<form method="post">
  <input type="text" name="nama_menu" placeholder="Nama Menu" required>
  <input type="number" name="harga" placeholder="Harga" required>
  <button name="simpan">Simpan</button>
</form>
<a href="dashboard.php">← Kembali</a>
</div>

</body>
</html>
