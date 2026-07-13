<?php
$conn = new mysqli('localhost', 'root', '', 'rental');

$sql = "SELECT id_pemesanan, status_pemesanan, tanggal_mulai, tanggal_selesai FROM pemesanan";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo 'ID: ' . $row['id_pemesanan'] . ', Status: ' . $row['status_pemesanan'] . ', Mulai: ' . $row['tanggal_mulai'] . ', Selesai: ' . $row['tanggal_selesai'] . PHP_EOL;
}

$conn->close();
?>