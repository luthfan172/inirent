<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query("DESC pemesanan");
while($row = $res->fetch_assoc()) {
    if($row['Field'] == 'status_pemesanan') {
        print_r($row);
    }
}
$conn->close();
?>
