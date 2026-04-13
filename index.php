<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seminar & Workshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container mt-4">

<h2>Daftar Seminar & Workshop</h2>
<a href="tambah.php" class="btn btn-success mb-3">+ Tambah Event</a>

<table class="table table-bordered table-striped">
<tr>
    <th>No</th>
    <th>Judul</th>     
    <th>Kategori</th>     
    <th>Tanggal</th>     
    <th>Lokasi</th>     
    <th>Kuota</th>     
    <th>Aksi</th>    
</tr>

<?php
$no = 1;
$data = $conn->query("SELECT * FROM event");

while($row = $data->fetch_assoc()){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['kategori'] ?></td>
    <td><?= $row['tanggal'] ?></td>
    <td><?= $row['lokasi'] ?></td>
    <td><?= $row['kuota'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin mau hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>

<!-- farabi -->