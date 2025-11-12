<!DOCTYPE html>
<html>
<head>
  <title>Form Input Data Barang</title>
 

</head>
<body>
  <h2>Form Input Data Barang</h2>
  <form action="input_proses.php" method="post">
    <label>Kode Barang:</label><br>
    <input type="text" name="kode_brg" required><br><br>

    <label>Nama Barang:</label><br>
    <input type="text" name="nama_brg" required><br><br>

    <label>Harga Barang:</label><br>
    <input type="number" name="harga_brg" required><br><br>

    <input type="submit" value="Simpan">
  </form>
  <br>
  <a href="lihat_data.php">Lihat Data Barang</a>
</body>
</html>
