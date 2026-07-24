<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';
$db = 'astranig_bd';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Convert existing non-JSON titles and descriptions to JSON
$result = $conn->query("SELECT id, title, description FROM promotions");
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $title = $row['title'];
    $desc = $row['description'];
    
    // Check if it's already JSON
    if (!json_decode($title)) {
        $newTitle = json_encode(['fr' => $title], JSON_UNESCAPED_UNICODE);
        $newDesc = json_encode(['fr' => $desc], JSON_UNESCAPED_UNICODE);
        
        $stmt = $conn->prepare("UPDATE promotions SET title = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $newTitle, $newDesc, $id);
        $stmt->execute();
    }
}

echo "Promotions fixed successfully.\n";
$conn->close();
?>
