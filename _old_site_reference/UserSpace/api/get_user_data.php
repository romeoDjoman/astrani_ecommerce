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
        // Récupérer les informations de l'utilisateur
        $stmt = $db->prepare("SELECT id, firstname, lastname, email, profile_picture FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode($user); // Envoyer les données de l'utilisateur en JSON
        } else {
            echo json_encode(['error' => 'Utilisateur non trouvé.']);
        }
    } else {
        echo json_encode(['error' => 'Erreur de connexion à la base de données.']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
}
?>