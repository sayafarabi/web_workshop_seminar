<?php
include 'koneksi.php';

$id = $GET['id'];
$data = $conn->query("SELECT * FROM event WHERE id=$id")->fetch_assoc();
?>

<h2>Edit Event</h2>

<form method="POST">
    Judul: <input type="text" name="judul" value="<?= $data['judul'] ?>"><br>
    Kategori:
    <select name="kategori">
        <option <?= $data['kategori']=="Seminar"?"selected":""?>>Seminar</option>
        <option <?= $data['kategori']=="Workshop"?"selected":""?>>Workshop</option>
</selected><br>
Tanggal: <input type="date" name="tanggal" value="<? $data['tanggal'] ?>"><br>
Lokasi: <input type="text" name="lokasi" value="<? $data['lokasi'] ?>"><br>
Kuota: <input type="number" name="kuota" value="<? $data['kuota'] ?>"><br>
Deskripsi: <textarea type="deskripsi"><?= $data['deskripsi'] ?></textarea>><br>

<button type="submit" name="update">Update</button>
</from>

<?php
if(isset($_POST['update'])){
    $conn->query("UPDATE event SET
    judul='$_POST[judul]',
    kategori='$_POST[kategori]',
    tanggal='$_POST[tanggal]',
    lokasi='$_POST[lokasi]',
    kuota='$_POST[kuota]',
    deskripsi='$_POST[deskripsi]',
    WHERE id=$id");

   echo "Eevent berhasil diipdate!";
}
?>

<!-- adi -->
