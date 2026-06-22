<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data lama
$data = mysqli_query($conn, "SELECT * FROM menu WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

// PROSES UPDATE
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // Jika ganti gambar
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "uploads/".$gambar);

        // Hapus gambar lama
        if ($row['gambar'] != "" && file_exists("uploads/".$row['gambar'])) {
            unlink("uploads/".$row['gambar']);
        }

        mysqli_query($conn, "UPDATE menu SET 
            nama='$nama',
            deskripsi='$deskripsi',
            harga='$harga',
            gambar='$gambar'
            WHERE id='$id'");
    } else {
        // Jika tidak ganti gambar
        mysqli_query($conn, "UPDATE menu SET 
            nama='$nama',
            deskripsi='$deskripsi',
            harga='$harga'
            WHERE id='$id'");
    }

    echo "<script>alert('Menu berhasil diupdate');window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Menu</title>

<style>
body{
  font-family:Arial;
  background:#f2f2f2;
}
.container{
  width:50%;
  margin:40px auto;
  background:#fff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input, textarea{
  width:100%;
  padding:10px;
  margin-bottom:10px;
  border-radius:5px;
  border:1px solid #ccc;
}
textarea{height:80px}
button{
  padding:10px 15px;
  background:#007bff;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
button:hover{background:#0056b3}
img{
  width:120px;
  margin-bottom:10px;
  border-radius:5px;
  border:1px solid #ccc;
}
a{
  display:inline-block;
  margin-top:10px;
  text-decoration:none;
  color:red;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Menu</h2>

<form method="post" enctype="multipart/form-data">
  <input type="text" name="nama" value="<?= $row['nama']; ?>" required>
  <textarea name="deskripsi"><?= $row['deskripsi']; ?></textarea>
  <input type="number" name="harga" value="<?= $row['harga']; ?>" required>

  <p>Gambar Saat Ini:</p>
  <img src="uploads/<?= $row['gambar']; ?>">

  <input type="file" name="gambar">
  <small>Kosongkan jika tidak ingin mengganti gambar</small><br><br>

  <button type="submit" name="update">Update</button>
</form>

<a href="dashboard.php">← Kembali ke Dashboard</a>

</div>

</body>
</html>
