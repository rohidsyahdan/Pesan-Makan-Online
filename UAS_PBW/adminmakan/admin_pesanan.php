<?php
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Pesanan - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background:#fafafa; margin:20px; }
    table { border-collapse: collapse; width: 100%; background:white; }
    th, td { border:1px solid #ccc; padding:8px; text-align:left; }
    th { background:#ff7b00; color:white; }
  </style>
</head>
<body>
  <h2>📋 Daftar Pesanan Masuk</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nama Pemesan</th>
      <th>Menu</th>
      <th>Jumlah</th>
      <th>Catatan</th>
      <th>Waktu</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
    if ($result) {
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama_pemesan']}</td>
                <td>{$row['menu']}</td>
                <td>{$row['jumlah']}</td>
                <td>{$row['catatan']}</td>
                <td>{$row['waktu']}</td>
              </tr>";
      }
    }
    ?>
  </table>
</body>
</html>
