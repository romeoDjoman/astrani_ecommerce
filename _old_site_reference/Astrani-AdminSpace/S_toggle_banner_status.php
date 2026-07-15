<?php
session_start();
header('Content-Type: application/json'); // Important pour la réponse AJAX

require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['is_active'])) {
    $banner_id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $new_status = filter_var($_POST['is_active'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

    if ($banner_id && $new_status !== false && $db_connection) {
        try {
            $sql = "UPDATE home_banners SET is_active = :is_active WHERE id = :id";
            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':is_active', $new_status, PDO::PARAM_INT);
            $stmt->bindParam(':id', $banner_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                 if ($stmt->rowCount() > 0) {
                      $response['success'] = true;
                      $response['message'] = 'Statut mis à jour.';
                 } else {
                     // Soit l'ID n'existe pas, soit le statut était déjà celui demandé
                     $response['success'] = true; // Considérer comme succès si pas d'erreur SQL
                     $response['message'] = 'Aucun changement de statut nécessaire.';
                 }
            } else {
                $response['message'] = 'Erreur SQL lors de la mise à jour du statut.';
                error_log("S_toggle_banner_status: Erreur SQL UPDATE ID {$banner_id}: " . implode(":", $stmt->errorInfo()));
            }
        } catch (PDOException $e) {
            $response['message'] = 'Erreur BDD lors de la mise à jour du statut.';
            error_log("S_toggle_banner_status: PDOException ID {$banner_id}: " . $e->getMessage());
        }
    } elseif(!$db_connection) {
        $response['message'] = 'Erreur connexion BDD.';
    }
     else {
        $response['message'] = 'Données invalides reçues.';
    }
} else {
    $response['message'] = 'Requête invalide.';
}

echo json_encode($response);
exit;
?>