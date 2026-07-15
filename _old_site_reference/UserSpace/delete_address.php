<?php
session_start();
require_once('../connect_data.php'); // Inclure la connexion à la base de données

// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Vous devez être connecté pour supprimer une adresse.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupération et validation de l'ID de l'adresse
$address_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$address_id) {
    $_SESSION['error_message'] = "ID d'adresse invalide.";
    header("Location: address_book.php");
    exit();
}

try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        // Supprimer l'adresse
        $stmt = $db->prepare("DELETE FROM address_delivery_customers WHERE id = ? AND user_id = ?");
        $stmt->execute([$address_id, $user_id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success_message'] = "Adresse supprimée avec succès.";
        } else {
            $_SESSION['error_message'] = "Impossible de supprimer l'adresse.  Elle n'existe pas ou ne vous appartient pas.";
        }
    } else {
        $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Erreur lors de la suppression de l'adresse: " . $e->getMessage();
}

header("Location: adress_delivery.php"); // Redirection vers la page carnet d'adresses
exit();
?>