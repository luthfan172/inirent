<?php
$conn = new mysqli("localhost", "root", "", "rental");
if ($conn->connect_error) { die("Connection failed"); }

echo "--- ALL PEMESANAN ---" . PHP_EOL;
$res1 = $conn->query("SELECT id_pemesanan, status_pemesanan FROM pemesanan");
while($row = $res1->fetch_assoc()) {
    echo "ID: " . $row['id_pemesanan'] . " | Status: " . $row['status_pemesanan'] . PHP_EOL;
}

echo "--- ALL PEMBAYARAN ---" . PHP_EOL;
$res2 = $conn->query("SELECT id_pemesanan, status FROM pembayaran");
while($row = $res2->fetch_assoc()) {
    echo "Order ID: " . $row['id_pemesanan'] . " | Status: " . $row['status'] . PHP_EOL;
}
$conn->close();
?>
