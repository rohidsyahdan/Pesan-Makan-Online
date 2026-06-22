<?php
session_start(); // Memulai session

// Menghapus semua data session
session_unset(); 
session_destroy(); // Menghancurkan session agar tidak bisa diakses lagi

// Mengarahkan user kembali ke halaman login
echo "<script>
        alert('Anda telah berhasil logout');
        window.location='../adminmakan/login.php'; 
      </script>";
exit;
?>