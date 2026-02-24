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

$sql = "DESCRIBE assignment_questions";
$result = $conn->query($sql);

if ($result) {
    echo "Columns in 'assignment_questions':\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing table: " . $conn->error;
}

$conn->close();
?>