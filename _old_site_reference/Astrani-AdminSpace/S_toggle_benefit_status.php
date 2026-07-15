<?php
session_start();
header('Content-Type: application/json');
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['is_active'])) {
    $benefit_id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $new_status = filter_var($_POST['is_active'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

    if ($benefit_id && $new_status !== false && $db_connection) {
        try {
            $sql = "UPDATE benefits SET is_active = :is_active WHERE id = :id";
            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':is_active', $new_status, PDO::PARAM_INT);
            $stmt->bindParam(':id', $benefit_id, PDO::PARAM_INT);
            if ($stmt->execute()) {
                 if ($stmt->rowCount() > 0) { $response['success'] = true; $response['message'] = 'Statut mis à jour.'; }
                 else { $response['success'] = true; $response['message'] = 'Aucun changement nécessaire.';} // OK si déjà le bon statut
            } else { $response['message'] = 'Erreur SQL màj statut.'; }
        } catch (PDOException $e) { $response['message'] = 'Erreur BDD màj statut.'; error_log("S_toggle_benefit_status: " . $e->getMessage()); }
    } elseif(!$db_connection) { $response['message'] = 'Erreur connexion BDD.'; }
     else { $response['message'] = 'Données invalides.'; }
} else { $response['message'] = 'Requête invalide.'; }

echo json_encode($response);
exit;
?>