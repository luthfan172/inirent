<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT p.*, m.nama_mobil FROM pemesanan p LEFT JOIN mobil m ON p.id_mobil = m.id_mobil');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
