<?php
session_start();
include "koneksi.php";

// Proses tambah menu
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $deskripsi = $_POST['deskripsi'];
  $harga = $_POST['harga'];

  $sql = "INSERT INTO menu (nama, deskripsi, harga) VALUES ('$nama','$deskripsi','$harga')";
  if (!mysqli_query($conn, $sql)) {
    die("Query gagal: " . mysqli_error($conn));
  }
  echo "<script>alert('Menu berhasil ditambahkan'); window.location='index.php';</script>";
}

// Proses hapus menu
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  if (!mysqli_query($conn, "DELETE FROM menu WHERE id=$id")) {
    die("Query gagal: " . mysqli_error($conn));
  }
  echo "<script>alert('Menu berhasil dihapus'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemesanan Makanan Online</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background-color: #fafafa; }
    header, footer { background-color: #ff7b00; color: white; text-align: center; padding: 15px; }
    nav a { color: white; text-decoration: none; margin: 0 10px; font-weight: bold; }
    main { display: flex; flex-wrap: wrap; margin: 20px; gap: 20px; }
    section { flex: 3; }
    article { background-color: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 15px; }
    aside { flex: 1; background-color: #fff3e0; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); height: fit-content; }
    footer p { margin: 0; }
    button { background-color: #ff7b00; border: none; color: white; padding: 10px; border-radius: 5px; cursor: pointer; }
    button:hover { background-color: #e86f00; }
    form input, form textarea, form select { width:100%; padding:8px; margin-bottom:10px; }
  </style>
</head>
<body>

  <header>
    <h1>🍔 Warung gnuraW</h1>
    <nav>
 <a href="#menu">Menu</a>
      <a href="#pesan">Pesan</a>
      <a href="#kontak">Kontak</a>
      <a href="kritik&saran">Kritik&Saran</a>
      <a href="logout.php" style="color:white;">Logout</a>
    </nav>
  </header>

  <main>
    <section id="menu">
      <h2>Daftar Menu</h2>

      <!-- Menu Lama -->
      <article>
        <h3>Nasi Goreng Spesial</h3>
        <img src="nasi goreng spesial.jpeg">
        <figcaption>Nasi Goreng Spesial</figcaption>
        <details><h4>Deskripsi</h4><ol>Nasi Goreng Dengan Ayam, Telur, dan Kerupuk Gurih.</ol></details>
        <p><strong>Harga: Rp 20.000</strong></p>
      </article>

      <article>
        <h3>Mie Ayam Bakso</h3>
        <img src="mie ayam bakso.jpeg">
        <figcaption>Mie Ayam Bakso</figcaption>
        <details><h4>Deskripsi</h4><ol>Mie Ayam Lembut Dengan Tambahan Bakso Sapi Pilihan</ol></details>
        <p><strong>Harga: Rp 18.000</strong></p>
</article>

      <article>
        <h3>Ayam Geprek Sambal Bawang</h3>
        <img src="ayam geprek sambal bawang.jpeg">
        <figcaption>Ayam Geprek Sambal Bawang</figcaption>
        <details><h4>Deskripsi</h4><ol>Ayam goreng renyah dengan sambal pedas menggugah selera.</ol></details>
        <p><strong>Harga: Rp 22.000</strong></p>
      </article>

      <!-- Menu Dinamis -->
      <?php
      $result = mysqli_query($conn, "SELECT * FROM menu");
      if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<article>
                  <h3>{$row['nama']}</h3>
                  <p>{$row['deskripsi']}</p>
<p><strong>Harga: Rp {$row['harga']}</strong></p>
                  <a href='index.php?hapus={$row['id']}' onclick=\"return confirm('Yakin hapus menu ini?')\" style='color:red;'>Hapus</a>
                </article>";
        }
      } else {
        echo "<p>Tidak ada menu tambahan.</p>";
      }
      ?>
    </section>

    <aside>
      <h3>Promo Hari Ini 🎉</h3>
      <ul>
        <li>Beli 2 gratis 1 Es Teh Manis</li>
        <li>Diskon 10% untuk pemesanan online</li>
      </ul>
      <p><em>Promo Berlaku Dimulai Dari Jam 23.59 Sampai 00.00 WIB.</em></p>
    </aside>
  </main>

  <section id="pesan" style="max-width: 400px; margin: 20px auto; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="text-align:center;">Formulir Pesanan</h2>
    <form>
      <label for="nama">Nama Pemesan:</label>
      <input type="text" id="nama" name="nama" required>

      <label for="menu">Pilih Menu:</label>
 <select id="menu" name="menu">
        <!-- Menu lama -->
        <option value="Nasi Goreng Spesial">Nasi Goreng Spesial</option>
        <option value="Mie Ayam Bakso">Mie Ayam Bakso</option>
        <option value="Ayam Geprek Sambal Bawang">Ayam Geprek Sambal Bawang</option>
        <!-- Menu baru dari database -->
        <?php
        $result = mysqli_query($conn, "SELECT * FROM menu");
        if ($result) {
          while ($row = mysqli_fetch_assoc($result)) {
            if ($row['nama'] !== "Nasi Goreng Spesial" && $row['nama'] !== "Mie Ayam Bakso" && $row['nama'] !== "Ayam Geprek Sambal Bawang") {
              echo "<option value='{$row['nama']}'>{$row['nama']}</option>";
            }
          }
        }
        ?>
      </select>

      <label for="jumlah">Jumlah:</label>
      <input type="number" id="jumlah" name="jumlah" min="1" max="10">

      <label for="catatan">Catatan tambahan:</label>
      <textarea id="catatan" name="catatan" rows="3"></textarea>

      <button type="submit">Pesan Sekarang</button>
    </form>
  </section>
<footer id="kontak">
    <p>📞 Hubungi kami: 0812-3456-7890 | 📧 warunglezzat@gmail.com</p>
    <p>&copy; 2025 Warung Online Lezat. Semua hak dilindungi.</p>
  </footer>

  <script>
    const form = document.querySelector("#pesan form");
    form.addEventListener("submit", function(e) {
      e.preventDefault();
      const nama = document.getElementById("nama").value;
      const menu = document.getElementById("menu").value;
      const jumlah = document.getElementById("jumlah").value;
