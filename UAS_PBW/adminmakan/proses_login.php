<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM admin 
    WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses Login</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
        }
        .box {
            background: white;
            width: 400px;
            margin: 150px auto;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .success {
            color: green;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            font-size: 18px;
            margin-bottom: 15px;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>

<div class="box">
<?php
if ($data) {
    $_SESSION['login'] = true;
    $_SESSION['admin'] = $data['username'];
    echo "<div class='success'>Login berhasil!</div>";
    echo "Selamat datang, <b>".$data['username']."</b>";
    echo "<br><a href='dashboard.php'>Masuk Dashboard</a>";
} else {
    echo "<div class='error'>Login gagal!</div>";
    echo "Username atau password salah";
    echo "<br><a href='dashboard.php'>Kembali ke Login</a>";
}
?>
</div>

</body>
</html>
