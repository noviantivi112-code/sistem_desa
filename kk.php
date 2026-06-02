<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kartu Keluarga</title>
</head>
<body>

<h1>DATA KARTU KELUARGA</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>No KK</th>
        <th>Kepala Keluarga</th>
        <th>Alamat</th>
        <th>Jumlah Anggota</th>
    </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM kartu_keluarga");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['no_kk']; ?></td>
    <td><?php echo $row['kepala_keluarga']; ?></td>
    <td><?php echo $row['alamat']; ?></td>
    <td><?php echo $row['jumlah_anggota']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali ke Menu</a>

</body>
</html>