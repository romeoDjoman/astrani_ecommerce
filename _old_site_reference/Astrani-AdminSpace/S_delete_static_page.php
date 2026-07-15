<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification Admin

// Récupération et validation de l'ID de la page
$page_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$page_id) {
    $_SESSION['error_message'] = "ID de page invalide.";
    header("Location: gestion_pages_statiques.php");
    exit();
}

try {
    $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db_connection) {
        // Supprimer la page
        $sql = "DELETE FROM static_pages WHERE id = :page_id";
        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':page_id', $page_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['success_message'] = "Page supprimée avec succès.";
        } else {
            $_SESSION['warning_message'] = "La page n'a pas été trouvée ou n'a pas pu être supprimée.";
        }
    } else {
        $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    error_log("Erreur BDD S_delete_static_page: " . $e->getMessage());
    $_SESSION['error_message'] = "Erreur lors de la suppression de la page: " . $e->getMessage();
}

header("Location: gestion_pages_statiques.php");
exit();
?>