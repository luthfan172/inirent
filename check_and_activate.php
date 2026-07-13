<?php
$conn = new mysqli('localhost', 'root', '', 'rental');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$now = date('Y-m-d H:i:s');
echo "Current time: $now\n";

$sql = "SELECT id_pemesanan, status_pemesanan, tanggal_mulai, tanggal_selesai FROM pemesanan WHERE status_pemesanan = 'Lunas' AND tanggal_mulai <= '$now'";
$result = $conn->query($sql);

$should_activate = [];
while ($row = $result->fetch_assoc()) {
    $should_activate[] = $row;
    echo 'Should activate - ID: ' . $row['id_pemesanan'] . ', Mulai: ' . $row['tanggal_mulai'] . PHP_EOL;
}

if (empty($should_activate)) {
    echo "No orders to activate.\n";
} else {
    foreach ($should_activate as $order) {
        $conn->query("UPDATE pemesanan SET status_pemesanan = 'Aktif' WHERE id_pemesanan = " . $order['id_pemesanan']);
        echo "Activated order ID: " . $order['id_pemesanan'] . PHP_EOL;
    }
}

$conn->close();
?>