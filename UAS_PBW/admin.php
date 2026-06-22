<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// Proses tambah menu
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $sql = "INSERT INTO menu (nama, deskripsi, harga) VALUES ('$nama','$deskripsi','$harga')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Menu berhasil ditambahkan');</script>";
}

// Proses hapus menu
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM menu WHERE id=$id";
    mysqli_query($conn, $sql);
    echo "<script>alert('Menu berhasil dihapus'); window.location='admin.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
</head>
<body>
  <h1>Panel Admin - Tambah & Hapus Menu</h1>

  <!-- Form tambah menu -->
  <form method="post">
    <label>Nama Menu:</label><br>
    <input type="text" name="nama" required><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi"></textarea><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" required><br><br>

    <button type="submit" name="tambah">Tambah Menu</button>
  </form>

  <hr>
<!-- Daftar menu -->
  <h2>Daftar Menu</h2>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Deskripsi</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM menu");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['deskripsi']}</td>
                <td>Rp {$row['harga']}</td>
                <td><a href='admin.php?hapus={$row['id']}' onclick=\"return confirm('Yakin hapus?')\">Hapus</a></td>
              </tr>";
    }
    ?>
  </table>
<br>
  <a href="logout.php">Logout</a>
</body>
</html>
