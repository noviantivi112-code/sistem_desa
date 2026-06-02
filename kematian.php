<?php
include 'koneksi.php';
?>

<h1>DATA KEMATIAN</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Tanggal Meninggal</th>
    <th>Penyebab</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM kematian");

while($row=mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tanggal_meninggal']; ?></td>
    <td><?= $row['penyebab']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php">Kembali</a>