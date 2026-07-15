<?php
session_start();
header('Content-Type: application/json'); // Définir le type de contenu comme JSON

require_once('../connect_data.php'); // Informations de connexion à la base de données

// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Utilisateur non connecté.']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        // Récupérer les commandes de l'utilisateur
        $stmt = $db->prepare("SELECT id, order_date, order_total, order_status FROM orders WHERE user_id = ? ORDER BY order_date DESC");
        $stmt->execute([$user_id]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($orders); // Envoyer les commandes au format JSON
    } else {
        echo json_encode(['error' => 'Erreur de connexion à la base de données.']);
    }
} catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
}

?>