<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT id_mobil FROM mobil WHERE status = "Tersedia" LIMIT 1');
if ($row = $res->fetch_assoc()) {
    echo $row['id_mobil'];
} else {
    echo "NO_CAR";
}
$conn->close();
?>
