<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "eduvn_ai";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully.\n";

$sql = "ALTER TABLE assignments ADD COLUMN admin_feedback TEXT DEFAULT NULL AFTER status";

if ($conn->query($sql) === TRUE) {
    echo "Column admin_feedback added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}

$conn->close();
?>