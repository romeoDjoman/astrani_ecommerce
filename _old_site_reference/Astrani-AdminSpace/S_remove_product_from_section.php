<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$target_page = 'presentation_product.php';
$status_param_name = 'status_removeprod';
$redirect_status = 'error_unknown';
$redirect_message = '';

if (!$db_connection) { $_SESSION['error_message'] = "Erreur connexion BDD."; header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }

// Utiliser GET pour ce lien simple
if (isset($_GET['link_id'])) {
    $link_id = filter_input(INPUT_GET, 'link_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($link_id) {
        try {
            $sql = "DELETE FROM featured_section_products WHERE id = :link_id";
            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':link_id', $link_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    $redirect_status = 'success_removed';
                    $redirect_message = "Produit retiré de la section.";
                    // TODO: Optionnel: Réorganiser les sort_order pour la section affectée pour éviter les trous ? (plus complexe)
                } else {
                    $redirect_status = 'warning_not_found';
                    $redirect_message = "Lien produit non trouvé ou déjà retiré.";
                }
            } else {
                $redirect_status = 'error_sql_delete';
                $redirect_message = "Erreur SQL lors du retrait du produit.";
                error_log("S_remove_product: Erreur SQL DELETE Link ID {$link_id}: " . implode(":", $stmt->errorInfo()));
            }
        } catch (PDOException $e) {
            $redirect_status = 'error_pdo';
            $redirect_message = "Erreur BDD lors du retrait du produit.";
            error_log("S_remove_product: PDOException Link ID {$link_id}: " . $e->getMessage());
        }
    } else {
        $redirect_status = 'error_invalid_id';
        $redirect_message = "ID de lien invalide.";
    }
} else {
    $redirect_status = 'error_missing_id';
    $redirect_message = "ID de lien manquant.";
}

// Redirection
if (!empty($redirect_message)) {
    if (strpos($redirect_status, 'success') !== false) $_SESSION['success_message'] = $redirect_message;
    elseif (strpos($redirect_status, 'warning') !== false) $_SESSION['warning_message'] = $redirect_message;
    else $_SESSION['error_message'] = $redirect_message;
}
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>