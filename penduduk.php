<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penduduk</title>
</head>
<body>

<h1>DATA PENDUDUK</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>NIK</th>
        <th>Nama</th>
        <th>JK</th>
        <th>Tempat Lahir</th>
    </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM penduduk");

while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['nik']; ?></td>
    <td><?php echo $row['nama']; ?></td>
    <td><?php echo $row['jk']; ?></td>
    <td><?php echo $row['tempat_lahir']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Kembali ke Menu</a>

</body>
</html>