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

$sql = "SELECT id, title, teacher_id, status FROM assignments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Assignments found:\n";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Title: " . $row["title"] . " - Teacher ID: " . $row["teacher_id"] . " - Status: " . $row["status"] . "\n";
    }
} else {
    echo "0 assignments found\n";
}

$conn->close();
?>