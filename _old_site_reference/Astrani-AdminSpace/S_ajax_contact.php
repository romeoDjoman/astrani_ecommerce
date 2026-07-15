<?php
SESSION_START();
include('../connect_data.php'); // Connexion à la base de données
header('Content-Type: application/json'); // Indiquer que la réponse est en JSON

// --- Vérification de l'action demandée ---
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
         ?: filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// --- Gestion des erreurs ---
function sendError(string $message, int $code = 400) {
    http_response_code($code); // Optionnel: Définir le code de statut HTTP
    echo json_encode(['success' => false, 'error' => $message]);
    exit; // Important de terminer l'exécution
}

// --- Récupérer les détails d'un message ---
if ($action === 'getMessageDetails') {
    $messageId = filter_input(INPUT_GET, 'messageId', FILTER_VALIDATE_INT);
    if (!$messageId) { sendError("ID de message invalide."); }

    try {
        $sql = "SELECT id, name, email, subject, message, created_at
                FROM contact
                WHERE id = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$messageId]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$message) { sendError("Message non trouvé."); }

        // Formatter la date
        $date = new DateTime($message['created_at']);
        $message['created_at_formatted'] = $date->format('d/m/Y H:i:s');

        // Envoyer la réponse JSON
        echo json_encode(['success' => true, 'data' => $message]);

    } catch (PDOException $e) {
        error_log("Erreur SQL (getMessageDetails): " . $e->getMessage());
        sendError("Erreur lors de la récupération du message.");
    }
    exit;
}

// --- Marquer comme lu / Rejeter ---
if (in_array($action, ['markAsRead', 'markAsRejected'])) {
    $messageId = filter_input(INPUT_POST, 'messageId', FILTER_VALIDATE_INT);
    if (!$messageId) { sendError("ID de message invalide."); }

    // Définir le nouvel état
    $newStatus = ($action === 'markAsRead') ? 'lu' : 'rejeter';

    try {
        $sql = "UPDATE contact SET etat = ? WHERE id = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$newStatus, $messageId]);

        // Vérifier si la mise à jour a réussi
        if ($stmt->rowCount() === 0) {
            sendError("Message non trouvé ou état déjà à '$newStatus'.");
        }

        // Préparer le message de succès pour le toast
        $message = ($action === 'markAsRead') ? "Message marqué comme lu." : "Message rejeté.";
        echo json_encode(['success' => true, 'message' => $message]);

    } catch (PDOException $e) {
        error_log("Erreur SQL (markAsRead/Rejected): " . $e->getMessage());
        sendError("Erreur lors de la mise à jour du message.");
    }
    exit;
}

// --- Si aucune action n'est reconnue ---
sendError("Action non reconnue.", 400);
?>