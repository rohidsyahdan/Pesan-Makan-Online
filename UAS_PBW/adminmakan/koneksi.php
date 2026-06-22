<?php
// Koneksi ke database db_warung
$conn = mysqli_connect("localhost", "root", "", "db_warung");

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>