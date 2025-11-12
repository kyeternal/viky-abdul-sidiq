 
<?php
include "koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM barang");
?>

<h2>Data Barang</h2>
<a href="form_input.php">Tambah Barang</a>


 
<tr>
  <th>Kode Barang</th>
  <th>Nama Barang</th>
  <th>Harga</th>
  <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['kode_brg']; ?></td>
  <td><?= $row['nama_brg']; ?></td>
  <td><?= $row['harga_brg']; ?></td>
  <td>
    <a href="edit_form.php?kode_brg=<?= $row['kode_brg']; ?>">Edit</a> |
    <a href="delete_proses.php?kode_brg=<?= $row['kode_brg']; ?>" onclick="return confirm('Yakin hapus data ini?');">Delete</a>
  </td>
</tr>
<?php } ?>
</table>
