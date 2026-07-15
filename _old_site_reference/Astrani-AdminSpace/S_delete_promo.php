<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php');
require_once('S_include_acces.php');   // IMPORTANT ! Protège la page

// Utiliser $pdo (ou $bdd)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Configuration
$target_page = 'promo.php';
$status_param_name = 'promo_status';
$redirect_status = 'error_unknown';
$redirect_message = '';

// 2. Vérifier la connexion BDD
if (!$db_connection) {
    error_log("S_delete_promo: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur serveur.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

// 3. Vérifier la méthode GET et l'ID du code promo
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $promo_id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!$promo_id) {
        $_SESSION['error_message'] = "ID de code promo invalide.";
        header("Location: {$target_page}?{$status_param_name}=error_invalid_id");
        exit;
    }

    try {
        // *** A. Récupérer l'élément AVANT de le supprimer (sécurité !) ***
        $sql_get = "SELECT code FROM promo_codes WHERE id = :id";
        $stmt_get = $db_connection->prepare($sql_get);
        $stmt_get->bindParam(':id', $promo_id, PDO::PARAM_INT);
        $stmt_get->execute();
        $promo_data = $stmt_get->fetch(PDO::FETCH_ASSOC);

        if (!$promo_data) {
            // Code promo non trouvé
            $_SESSION['error_message'] = "Code promo non trouvé.";
            header("Location: {$target_page}?{$status_param_name}=error_not_found");
            exit;
        }

        $promo_code = $promo_data['code']; // Récupérer le code pour le message

        // B. Suppression de l'élément
        $sql_delete = "DELETE FROM promo_codes WHERE id = :id";
        $stmt_delete = $db_connection->prepare($sql_delete);
        $stmt_delete->bindParam(':id', $promo_id, PDO::PARAM_INT);

        if ($stmt_delete->execute()) {
            if ($stmt_delete->rowCount() > 0) {
                $_SESSION['success_message'] = "Code promo '{$promo_code}' supprimé avec succès.";
                $redirect_status = 'success_delete'; // Pour débug
            } else {
                // Code promo non trouvé (encore, peu probable)
                $_SESSION['warning_message'] = "Code promo non trouvé ou déjà supprimé.";
                $redirect_status = 'warning_not_found';
            }
        } else {
            // Erreur SQL lors de la suppression
            $_SESSION['error_message'] = "Erreur lors de la suppression du code promo.";
            error_log("S_delete_promo: Erreur SQL DELETE ID {$promo_id}. Erreur: " . implode(":", $stmt_delete->errorInfo()));
            $redirect_status = 'error_sql';
        }

    } catch (PDOException $e) {
        // Gestion des exceptions PDO
        $_SESSION['error_message'] = "Une erreur technique est survenue lors de la suppression.";
        error_log("S_delete_promo: Exception PDO. ID: {$promo_id}. Erreur: " . $e->getMessage());
        $redirect_status = 'error_pdo';
    }

} else {
    // Requête invalide (méthode ou données manquantes)
    $_SESSION['error_message'] = "Requête invalide.";
    $redirect_status = 'error_invalid_request';
}

// 4. Redirection
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>