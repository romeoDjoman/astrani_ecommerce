<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$target_page = 'gestion_banners.php';
$upload_directory = 'img/banners/'; // **Adaptez ce chemin**

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $banner_id = $_GET['id'];

    if ($db_connection) {
        try {
            // Récupérer le nom du fichier AVANT de supprimer la ligne
            $stmt_get = $db_connection->prepare("SELECT image_filename FROM home_banners WHERE id = :id");
            $stmt_get->bindParam(':id', $banner_id, PDO::PARAM_INT);
            $stmt_get->execute();
            $banner_data = $stmt_get->fetch(PDO::FETCH_ASSOC);
            $filename_to_delete = ($banner_data) ? $banner_data['image_filename'] : null;

            // Supprimer la ligne de la BDD
            $stmt_del = $db_connection->prepare("DELETE FROM home_banners WHERE id = :id");
            $stmt_del->bindParam(':id', $banner_id, PDO::PARAM_INT);

            if ($stmt_del->execute()) {
                if ($stmt_del->rowCount() > 0) {
                    $_SESSION['success_message'] = "Bannière supprimée avec succès.";
                    // Supprimer le fichier image si son nom a été trouvé
                    if ($filename_to_delete && file_exists($upload_directory . $filename_to_delete)) {
                        unlink($upload_directory . $filename_to_delete);
                    }
                } else {
                    $_SESSION['warning_message'] = "Bannière non trouvée ou déjà supprimée.";
                }
            } else {
                $_SESSION['error_message'] = "Erreur SQL lors de la suppression.";
                 error_log("S_delete_banner: Erreur SQL DELETE ID {$banner_id}: " . implode(":", $stmt_del->errorInfo()));
            }
        } catch (PDOException $e) {
             $_SESSION['error_message'] = "Erreur BDD lors de la suppression.";
             error_log("S_delete_banner: PDOException ID {$banner_id}: " . $e->getMessage());
        }
    } else { $_SESSION['error_message'] = "Erreur connexion BDD."; }
} else { $_SESSION['error_message'] = "ID de bannière invalide ou manquant."; }

header("Location: {$target_page}");
exit;
?>