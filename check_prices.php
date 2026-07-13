<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT * FROM pemesanan ORDER BY id_pemesanan DESC LIMIT 5');
while($row = $res->fetch_assoc()){
    print_r($row);
}
$conn->close();
?>
