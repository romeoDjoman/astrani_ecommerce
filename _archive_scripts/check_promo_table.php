<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';
$db = 'astranig_bd';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW TABLES LIKE 'promo_codes'");
if ($result->num_rows > 0) {
    echo "TABLE_EXISTS\n";
} else {
    echo "TABLE_MISSING\n";
}
$conn->close();
?>
