<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? "");
    $menu    = trim($_POST['menu'] ?? "");
    $jumlah  = (int)($_POST['jumlah'] ?? 0);
    $catatan = trim($_POST['catatan'] ?? "");

    if ($nama === "" || $menu === "" || $jumlah <= 0) {
        die("Data pesanan tidak valid.");
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO pesanan (nama_pemesan, menu, jumlah, catatan) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Query gagal (prepare): " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssis", $nama, $menu, $jumlah, $catatan);

    if (!mysqli_stmt_execute($stmt)) {
        die("Query gagal (execute): " . mysqli_error($conn));
    }

    mysqli_stmt_close($stmt);

    echo "<script>alert('Pesanan berhasil disimpan!'); window.location='index.php';</script>";
    exit;
} else {
    echo "Akses tidak valid.";
}
?>
