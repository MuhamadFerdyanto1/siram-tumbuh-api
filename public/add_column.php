<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'siram_tumbuh');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE projects ADD COLUMN bukti_pembayaran VARCHAR(255) NULL AFTER is_archived";
if ($conn->query($sql) === TRUE) {
    echo "Column created successfully";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
