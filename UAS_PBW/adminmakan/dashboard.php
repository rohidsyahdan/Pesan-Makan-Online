<?php
session_start();
include 'koneksi.php';

// PROSES TAMBAH MENU
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // PROSES GAMBAR
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$gambar);

    mysqli_query($conn, "INSERT INTO menu 
        VALUES (NULL,'$nama','$deskripsi','$harga','$gambar')");

    echo "<script>alert('Produk berhasil ditambahkan');window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<style>
body{
  font-family:Arial;
  background:#f2f2f2;
}
.container{
  width:90%;
  margin:30px auto;
  background:#fff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
}
h2,h3{margin-bottom:15px}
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
  background:#28a745;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
button:hover{background:#218838}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
}
th, td{
  border:1px solid #ddd;
  padding:10px;
  text-align:center;
}
th{
  background:#007bff;
  color:white;
}
img{
  width:80px;
  border-radius:5px;
  border:1px solid #ccc;
}
.edit{
  color:green;
  font-weight:bold;
}
.hapus{
  color:red;
  font-weight:bold;
}
.logout{
  display:inline-block;
  margin-top:15px;
  color:red;
  text-decoration:none;
}
</style>

</head>
<body>

<div class="container">

<h2>Dashboard Admin</h2>

<!-- FORM TAMBAH PRODUK -->
<h3>Tambah Produk</h3>
<form method="post" enctype="multipart/form-data">
  <input type="text" name="nama" placeholder="Nama Produk" required>
  <textarea name="deskripsi" placeholder="Deskripsi Produk"></textarea>
  <input type="number" name="harga" placeholder="Harga" required>
  <input type="file" name="gambar" required>
  <button type="submit" name="tambah">Simpan</button>
</form>

<!-- DAFTAR PRODUK -->
<h3>Daftar Produk</h3>
<table>
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Gambar</th>
  <th>Deskripsi</th>
  <th>Harga</th>
  <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM menu");
while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
  <td><?= $row['id']; ?></td>
  <td><?= $row['nama']; ?></td>
  <td>
    <img src="uploads/<?= $row['gambar']; ?>">
  </td>
  <td><?= $row['deskripsi']; ?></td>
  <td><?= $row['harga']; ?></td>
  <td>
    <a class="edit" href="edit_menu.php?id=<?= $row['id']; ?>">Edit</a> /
    <a class="hapus" href="hapus_menu.php?id=<?= $row['id']; ?>" 
       onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
  </td>
</tr>
<?php } ?>

</table>

<a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
