<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully\n";

$result = $conn->query("SHOW DATABASES");
if ($result) {
    echo "Databases:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Database'] . "\n";
    }
} else {
    echo "Error showing databases: " . $conn->error . "\n";
}
$conn->close();
?>
