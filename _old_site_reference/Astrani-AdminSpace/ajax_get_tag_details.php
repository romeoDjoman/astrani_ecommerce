<?php
session_start();
header('Content-Type: application/json'); // Réponse JSON

require_once('../connect_data.php');
require_once('S_include_acces.php');

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

$tag_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if ($tag_id && $tag_id > 0 && $db_connection) {
    try {
        $sql = "SELECT name, code_snippet, placement, description, sort_order, is_active FROM tracking_tags WHERE id = :id";
        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':id', $tag_id, PDO::PARAM_INT);
        $stmt->execute();
        $tag_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($tag_data) {
            $response = array_merge($response, $tag_data); // Ajouter les données du tag à la réponse
            $response['success'] = true;
            $response['message'] = 'Détails récupérés.';
        } else {
             $response['message'] = 'Tag non trouvé.';
        }
    } catch (PDOException $e) {
        error_log("ajax_get_tag_details: Erreur PDO ID {$tag_id}: " . $e->getMessage());
        $response['message'] = 'Erreur BDD.';
    }
} else {
    $response['message'] = 'ID invalide ou erreur connexion BDD.';
}

echo json_encode($response);
exit;
?>