<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Surat</title>
</head>
<body>

<h1>DATA SURAT</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nomor Surat</th>
    <th>Nama Pemohon</th>
    <th>Jenis Surat</th>
    <th>Tanggal</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM surat");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nomor_surat']; ?></td>
    <td><?= $row['nama_pemohon']; ?></td>
    <td><?= $row['jenis_surat']; ?></td>
    <td><?= $row['tanggal']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali ke Menu</a>

</body>
</html>