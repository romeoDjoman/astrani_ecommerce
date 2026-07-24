<?php
$host = '127.0.0.1';
$user = 'astranig_dev';
$pass = '-HX05EE1IYBGSLWm';
$db = 'astranig_bd';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if there are any promotions
$result = $conn->query("SELECT COUNT(*) as count FROM promotions");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // Insert dummy promotions
    $promotions = [
        [
            'title' => 'Soldes d\'Été - Jusqu\'à 50% de réduction',
            'slug' => 'soldes-ete-2026',
            'image_url' => null,
            'description' => 'Profitez de nos offres exceptionnelles sur une large sélection de nos modèles emblématiques. L\'élégance n\'a jamais été aussi accessible.',
            'start_date' => date('Y-m-d H:i:s', strtotime('-5 days')),
            'end_date' => date('Y-m-d H:i:s', strtotime('+15 days')),
            'is_active' => 1
        ],
        [
            'title' => 'Offre Spéciale : La Gracieuse',
            'slug' => 'offre-speciale-gracieuse',
            'image_url' => null,
            'description' => 'Achetez le modèle "La Gracieuse" et recevez un accessoire exclusif en cadeau. Une offre limitée pour sublimer votre allure.',
            'start_date' => date('Y-m-d H:i:s', strtotime('-2 days')),
            'end_date' => date('Y-m-d H:i:s', strtotime('+5 days')),
            'is_active' => 1
        ],
        [
            'title' => 'Nouvelle Collection Automne : -15% en précommande',
            'slug' => 'precommande-automne-2026',
            'image_url' => null,
            'description' => 'Soyez les premiers à découvrir notre nouvelle collection Automne 2026. Bénéficiez de 15% de remise en précommandant dès aujourd\'hui.',
            'start_date' => date('Y-m-d H:i:s'),
            'end_date' => date('Y-m-d H:i:s', strtotime('+30 days')),
            'is_active' => 1
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO promotions (title, slug, image_url, description, start_date, end_date, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");

    foreach ($promotions as $promo) {
        $stmt->bind_param("ssssssi", $promo['title'], $promo['slug'], $promo['image_url'], $promo['description'], $promo['start_date'], $promo['end_date'], $promo['is_active']);
        $stmt->execute();
    }
    
    echo "Promotions inserted successfully.\n";
    $stmt->close();
} else {
    echo "Promotions already exist.\n";
}

$conn->close();
?>
