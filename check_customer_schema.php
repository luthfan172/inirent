<?php
$conn = new mysqli('localhost', 'root', '', 'rental');
$res = $conn->query("DESC customer");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
?>
