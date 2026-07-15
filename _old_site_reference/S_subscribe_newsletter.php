<?php
session_start();
header('Content-Type: application/json'); // Réponse en JSON pour AJAX

require_once('../connect_data.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && $db_connection) {

    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    // Récupérer et nettoyer les champs optionnels si présents
    $firstName = isset($_POST['first_name']) ? trim(filter_var($_POST['first_name'], FILTER_SANITIZE_SPECIAL_CHARS)) : null;
    $lastName = isset($_POST['last_name']) ? trim(filter_var($_POST['last_name'], FILTER_SANITIZE_SPECIAL_CHARS)) : null;
    $source = isset($_POST['source']) ? trim(filter_var($_POST['source'], FILTER_SANITIZE_SPECIAL_CHARS)) : 'website'; // source par défaut

    if ($email) {
        try {
            // 1. Vérifier si l'email existe déjà
            $stmt_check = $db_connection->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = :email LIMIT 1");
            $stmt_check->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt_check->execute();
            $existing = $stmt_check->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Email existe déjà
                if ($existing['is_active']) {
                    $response['success'] = false; // Ou true, selon comment on veut gérer
                    $response['message'] = 'Vous êtes déjà inscrit à notre newsletter.';
                } else {
                    // Email existe mais inactif -> Réactivation
                    $stmt_reactivate = $db_connection->prepare("UPDATE newsletter_subscribers SET is_active = 1, subscribed_at = NOW(), unsubscribed_at = NULL, first_name = :fname, last_name = :lname, source = :source WHERE id = :id");
                    $stmt_reactivate->bindParam(':fname', $firstName, PDO::PARAM_STR);
                    $stmt_reactivate->bindParam(':lname', $lastName, PDO::PARAM_STR);
                    $stmt_reactivate->bindParam(':source', $source, PDO::PARAM_STR);
                    $stmt_reactivate->bindParam(':id', $existing['id'], PDO::PARAM_INT);
                    if ($stmt_reactivate->execute()) {
                         $response['success'] = true;
                         $response['message'] = 'Bienvenue à nouveau ! Votre abonnement est réactivé.';
                    } else {
                         $response['message'] = 'Erreur lors de la réactivation de votre abonnement.';
                    }
                }
            } else {
                // 2. Nouvel email -> Insertion
                $sql = "INSERT INTO newsletter_subscribers (email, first_name, last_name, is_active, source, subscribed_at) VALUES (:email, :fname, :lname, 1, :source, NOW())";
                $stmt_insert = $db_connection->prepare($sql);
                $stmt_insert->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt_insert->bindParam(':fname', $firstName, PDO::PARAM_STR);
                $stmt_insert->bindParam(':lname', $lastName, PDO::PARAM_STR);
                $stmt_insert->bindParam(':source', $source, PDO::PARAM_STR);

                if ($stmt_insert->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Inscription réussie ! Bienvenue chez Astrani.';
                    // Optionnel : Envoyer un email de bienvenue ici
                } else {
                    $response['message'] = 'Erreur lors de l\'enregistrement de votre inscription.';
                    error_log("Erreur SQL INSERT Newsletter: " . implode(":", $stmt_insert->errorInfo()));
                }
            }

        } catch (PDOException $e) {
            $response['message'] = 'Erreur base de données.';
            error_log("Erreur PDO Newsletter Subscription: " . $e->getMessage());
        }
    } else {
        $response['message'] = 'Adresse e-mail invalide.';
    }
} elseif (!$db_connection) {
     $response['message'] = 'Erreur de connexion serveur.';
}
 else {
    $response['message'] = 'Requête invalide.';
}

echo json_encode($response);
exit;
?>