<?php
include 'koneksi.php';

$id = $GET['id'];
$conn->query("DELETE FROM event WHERE id=$id");

header('Location : index.php');
?>

<!-- Fahrizal -->