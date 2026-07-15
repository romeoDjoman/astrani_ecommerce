<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if (!$db_connection) {
    echo json_encode(['success' => false, 'message' => "Erreur de connexion à la base de données."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && is_numeric($_POST['id']) && isset($_POST['etat'])) {
    $partenaireId = intval($_POST['id']);
    $newStatus = $_POST['etat'] === 'active' ? 'active' : 'neutre'; // Sécurisation

    try {
        $stmt = $db_connection->prepare("UPDATE partenaires SET etat = ? WHERE id = ?");
        $stmt->execute([$newStatus, $partenaireId]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        error_log("Erreur SQL dans S_toggle_partenaire_status.php: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => "Erreur lors de la mise à jour du statut."]);
    }
} else {
    echo json_encode(['success' => false, 'message' => "Requête invalide."]);
}
?>