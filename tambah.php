<?php 
include 'koneksi.php'; 

if(isset($_POST['submit'])){
    // PERBAIKAN 2: tambah $ di depan _POST[tanggal]
    // PERBAIKAN 3: semua nama field huruf kecil konsisten
    $conn->query("INSERT INTO event (judul,kategori,tanggal,lokasi,kuota,deskripsi)
    VALUES ('$_POST[judul]','$_POST[kategori]','$_POST[tanggal]',
    '$_POST[lokasi]','$_POST[kuota]','$_POST[deskripsi]')");

    // PERBAIKAN 5: redirect ke index setelah berhasil
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h2>Tambah event</h2>

<form method="POST">
    judul: <input type="text" name="judul"><br>
    Kategori: 
    <select name="kategori">
        <option>Seminar</option>
        <option>Workshop</option>
    </select><br>
    Tanggal: <input type="date" name="tanggal"><br>
    <!-- PERBAIKAN 3: Lokasi → lokasi (huruf kecil) -->
    Lokasi: <input type="text" name="lokasi"><br>    
    <!-- PERBAIKAN 3: Kuota → kuota (huruf kecil) -->
    Kuota: <input type="number" name="kuota"><br>
    <!-- PERBAIKAN 4: tag penutup </textarea> -->
    Deskripsi: <textarea name="deskripsi"></textarea><br>

    <button type="submit" name="submit">Tambah</button>
</form>

</body>
</html>

