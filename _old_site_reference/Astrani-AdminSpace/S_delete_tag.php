<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

$target_page = 'admin_tags.php';
$status_param_name = 'tag_status';

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { /* ... gestion erreur db ... */ }

if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['id'])) { /* ... gestion erreur requête ... */ }

$tag_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if (!$tag_id || $tag_id <= 0) { /* ... gestion erreur ID invalide ... */ }

try {
    $sql = "DELETE FROM tracking_tags WHERE id = :id";
    $stmt = $db_connection->prepare($sql);
    $stmt->bindParam(':id', $tag_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            $_SESSION['success_message'] = "Tag supprimé avec succès.";
            $redirect_status = 'success_delete';
        } else {
            $_SESSION['warning_message'] = "Tag non trouvé ou déjà supprimé.";
            $redirect_status = 'warning_not_found';
        }
    } else { throw new PDOException("Erreur SQL suppression."); }

} catch (PDOException $e) {
    error_log("S_delete_tag: Erreur PDO ID {$tag_id}: " . $e->getMessage());
    $_SESSION['error_message'] = "Erreur lors de la suppression du tag.";
    $redirect_status = 'error_sql';
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>