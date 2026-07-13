<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query('SELECT * FROM customer LIMIT 1');
if ($row = $res->fetch_assoc()) {
    print_r($row);
} else {
    echo "NO_CUSTOMER";
}
$conn->close();
?>
