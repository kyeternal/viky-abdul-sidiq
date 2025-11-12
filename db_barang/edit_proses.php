<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$sql = "UPDATE barang SET nama_brg='$nama', harga_brg='$harga' WHERE kode_brg='$kode'";
if (mysqli_query($conn, $sql)) {
  echo "Data berhasil diupdate.<br>";
  echo "<a href='lihat_data.php'>Kembali ke Data Barang</a>";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
