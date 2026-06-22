<?php
include 'koneksi.php';

// Validasi dan sanitasi ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Hapus data berdasarkan kolom id
    $delete = mysqli_query($conn, "DELETE FROM menu WHERE id='$id'");

    if (!$delete) {
        die("Delete error: " . mysqli_error($conn));
    }

    // Redirect ke dashboard setelah berhasil
    header("Location: dashboard.php");
    exit;
} else {
    die("ID tidak valid.");
}
?>