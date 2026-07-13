<?php
// This is a temporary file to debug session data
// MUST NOT remain in production
session_start();
echo "--- SESSION DATA ---<br>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

$conn = new mysqli("localhost", "root", "", "rental");
if (!$conn->connect_error) {
    echo "--- DATABASE ADMIN TABLE ---<br>";
    $res = $conn->query("SELECT * FROM admin");
    while($row = $res->fetch_assoc()) {
        echo "ID: " . $row['id_admin'] . " | Nama: [" . $row['nama'] . "] | Email: " . $row['email'] . "<br>";
    }
}
?>
