<?php
include "koneksi.php";
$kode = $_GET['kode_brg'];

$sql = "DELETE FROM barang WHERE kode_brg='$kode'";
if (mysqli_query($conn, $sql)) {
  echo "Data berhasil dihapus.<br>";
  echo "<a href='lihat_data.php'>Kembali ke Data Barang</a>";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
