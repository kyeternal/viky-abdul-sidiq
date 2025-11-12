<?php
include "koneksi.php";
?>

<h2>Cari Data Barang</h2>
<form method="get">
  <input type="text" name="cari" placeholder="Masukkan nama barang...">
  <input type="submit" value="Cari">
</form>
 

<?php
if (isset($_GET['cari'])) {
  $cari = $_GET['cari'];
  $query = "SELECT * FROM barang WHERE nama_brg LIKE '%$cari%'";
  $result = mysqli_query($conn, $query);

  echo "<h3>Hasil Pencarian: '$cari'</h3>";
  echo "<table border='1' cellpadding='8'>";
  echo "<tr><th>Kode</th><th>Nama</th><th>Harga</th></tr>";

  while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>{$row['kode_brg']}</td><td>{$row['nama_brg']}</td><td>{$row['harga_brg']}</td></tr>";
  }
  echo "</table>";
}
?>
