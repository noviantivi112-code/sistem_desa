<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kelahiran</title>
</head>
<body>

<h1>DATA KELAHIRAN</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama Bayi</th>
    <th>Tanggal Lahir</th>
    <th>Jenis Kelamin</th>
    <th>Nama Ayah</th>
    <th>Nama Ibu</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM kelahiran");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nama_bayi']; ?></td>
    <td><?= $row['tanggal_lahir']; ?></td>
    <td><?= $row['jk']; ?></td>
    <td><?= $row['nama_ayah']; ?></td>
    <td><?= $row['nama_ibu']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>