<?php
$conn = new mysqli("127.0.0.1", "root", "razaki170309", "skyticket", 3307);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>