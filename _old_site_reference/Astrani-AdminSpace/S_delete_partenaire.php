<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if (!$db_connection) {
    $_SESSION['error_message'] = "Erreur: Connexion à la base de données non disponible.";
    header("Location: gestion_partenaires.php");
    exit();
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $partenaireId = intval($_GET['delete']);

    try {
        // Récupérer le nom du fichier logo avant la suppression
        $stmt_select_logo = $db_connection->prepare("SELECT logo FROM partenaires WHERE id = ?");
        $stmt_select_logo->execute([$partenaireId]);
        $result = $stmt_select_logo->fetch(PDO::FETCH_ASSOC);
        $logo_filename = $result['logo'] ?? '';

        // Supprimer le partenaire de la base de données
        $stmt = $db_connection->prepare("DELETE FROM partenaires WHERE id = ?");
        $stmt->execute([$partenaireId]);

        // Supprimer le fichier logo du serveur
        if ($logo_filename) {
            $uploadDir = '../img/partenaires/';
            $logo_path = $uploadDir . $logo_filename;
            if (file_exists($logo_path)) {
                unlink($logo_path);
            }
        }

        $_SESSION['success_message'] = "Le partenaire a été supprimé avec succès.";

    } catch (PDOException $e) {
        error_log("Erreur SQL dans S_delete_partenaire.php: " . $e->getMessage());
        $_SESSION['error_message'] = "Erreur lors de la suppression du partenaire.";
    }
    header("Location: gestion_partenaires.php");
    exit();
} else {
    header("Location: gestion_partenaires.php");
    exit();
}
?>