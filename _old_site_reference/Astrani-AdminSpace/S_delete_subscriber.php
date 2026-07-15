<?php
session_start();
header('Content-Type: application/json');

require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if (!$db_connection) { $response['message'] = 'Erreur connexion BDD.'; echo json_encode($response); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $response['message'] = 'Méthode non autorisée.'; echo json_encode($response); exit; }

$subscriber_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$subscriber_id) {
    $response['message'] = 'ID abonné invalide.';
    echo json_encode($response); exit;
}

try {
    $sql = "UPDATE newsletter_subscribers SET is_active = 0, unsubscribed_at = NOW() WHERE id = :id";
    $stmt = $db_connection->prepare($sql);
    $stmt->bindParam(':id', $subscriber_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            $response['success'] = true;
            $response['message'] = 'Abonné désactivé.';
        } else {
            // ID non trouvé ou déjà inactif
            $response['success'] = true; // Considérer comme succès car l'état final est OK
            $response['message'] = 'Abonné non trouvé ou déjà inactif.';
        }
    } else {
        $response['message'] = 'Erreur SQL lors de la désactivation.';
        error_log("S_delete_subscriber Error: " . implode(":", $stmt->errorInfo()));
    }

} catch (PDOException $e) {
    $response['message'] = 'Erreur base de données.';
    error_log("S_delete_subscriber PDO Error: " . $e->getMessage());
}

echo json_encode($response);
exit;
?>