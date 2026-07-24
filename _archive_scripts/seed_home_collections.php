<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';
$db = 'astranig_bd';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT id FROM articles LIMIT 5");
$ids = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $ids[] = $row['id'];
    }
}

$json_ids = json_encode($ids);
echo "Inserting IDs: $json_ids\n";

$desc = "Sélection de nos meilleurs articles.";
$stmt = $conn->prepare("INSERT INTO home_collection_settings (description, product_ids, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
$stmt->bind_param("ss", $desc, $json_ids);
if ($stmt->execute()) {
    echo "Inserted successfully.\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
