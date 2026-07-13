<?php
$conn = new mysqli("localhost", "root", "", "rental");
if ($conn->connect_error) { die("Connection failed"); }

echo "--- CHECKING MISMATCHED STATUSES ---" . PHP_EOL;

$result = $conn->query("
    SELECT 
        p.id_pemesanan, 
        p.status_pemesanan, 
        pb.status as status_pembayaran 
    FROM pemesanan p
    LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
    WHERE (pb.status IN ('Dibatalkan', 'cancel', 'expire', 'Ditolak', 'Failed', 'deny') AND p.status_pemesanan = 'Pending')
       OR (pb.status IN ('Terverifikasi', 'Success', 'settlement', 'capture') AND p.status_pemesanan = 'Pending')
");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Order ID: #" . $row['id_pemesanan'] . " | Order Status: " . $row['status_pemesanan'] . " | Payment Status: " . $row['status_pembayaran'] . PHP_EOL;
    }
} else {
    echo "No mismatched statuses found in the query." . PHP_EOL;
}

// Check specific order 2
echo "--- ORDER 2 DETAILS ---" . PHP_EOL;
$res2 = $conn->query("SELECT status_pemesanan FROM pemesanan WHERE id_pemesanan = 2");
if ($row2 = $res2->fetch_assoc()) {
    echo "Order 2 Status: " . $row2['status_pemesanan'] . PHP_EOL;
}
$res2p = $conn->query("SELECT status FROM pembayaran WHERE id_pemesanan = 2");
if ($row2p = $res2p->fetch_assoc()) {
    echo "Order 2 Payment Status: " . $row2p['status'] . PHP_EOL;
}

$conn->close();
?>
