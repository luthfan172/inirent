<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('DESCRIBE pembayaran');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Tabel pembayaran tidak ada!";
}
$conn->close();
?>
