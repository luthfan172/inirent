<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT id_mobil, nama_mobil, harga_sewa FROM mobil');
while($row = $res->fetch_assoc()){
    print_r($row);
}
$conn->close();
?>
