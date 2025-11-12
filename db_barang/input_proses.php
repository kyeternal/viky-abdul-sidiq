<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$sql = "INSERT INTO barang (kode_brg, nama_brg, harga_brg) VALUES ('$kode', '$nama', '$harga')";
if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan.<br>";
    echo "<a href='form_input.php'>Kembali</a> | <a href='lihat_data.php'>Lihat Data</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
