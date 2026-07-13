<?php
$conn = new mysqli('localhost', 'root', '', 'rental');

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Tambah kolom yang kurang di tabel pemesanan
$sql = "ALTER TABLE pemesanan 
        ADD COLUMN IF NOT EXISTS catatan TEXT AFTER status_pemesanan,
        ADD COLUMN IF NOT EXISTS lokasi_jemput VARCHAR(255) AFTER catatan,
        ADD COLUMN IF NOT EXISTS metode_bayar VARCHAR(50) AFTER lokasi_jemput";

if ($conn->query($sql)) {
    echo "Tabel pemesanan berhasil diperbarui!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
