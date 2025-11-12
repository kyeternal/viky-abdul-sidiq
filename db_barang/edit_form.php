<?php
include "koneksi.php";
$kode = $_GET['kode_brg'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE kode_brg='$kode'");
$row = mysqli_fetch_assoc($data);
?>
 

<h2>Edit Data Barang</h2>
<form action="edit_proses.php" method="post">
  <input type="hidden" name="kode_brg" value="<?= $row['kode_brg']; ?>">
  Nama Barang:<br>
  <input type="text" name="nama_brg" value="<?= $row['nama_brg']; ?>"><br><br>
  Harga Barang:<br>
  <input type="number" name="harga_brg" value="<?= $row['harga_brg']; ?>"><br><br>
  <input type="submit" value="Update">
</form>
