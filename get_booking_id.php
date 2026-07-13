<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT id_pemesanan FROM pemesanan ORDER BY id_pemesanan DESC LIMIT 1');
if ($row = $res->fetch_assoc()) {
    echo $row['id_pemesanan'];
} else {
    echo "NO_BOOKING";
}
$conn->close();
?>
