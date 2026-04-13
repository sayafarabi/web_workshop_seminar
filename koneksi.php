<?php
$conn = new mysqli("localhost","root","","event_db");

if ($conn->connect_error){
    die("koneksi gagal:". $conn->connect_error);
}
?>

<!-- aidil -->