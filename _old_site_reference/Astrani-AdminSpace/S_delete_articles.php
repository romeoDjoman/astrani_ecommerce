<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php'); // Définit $pdo ou $bdd
require_once('S_include_acces.php');   // Vérifie si l'admin est connecté

// Utiliser $pdo (recommandé) ou $bdd
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration ---
$target_page = 'ajouter_article_page.php'; // Page de retour
// ** IMPORTANT: Chemin vers le dossier où les images des articles sont stockées **
// Doit être relatif à ce script PHP ou absolu. Assurez-vous qu'il se termine par un /
$upload_directory = 'img/articles/';
// --- Fin Configuration ---

// Initialisation des variables
$status_param_name = 'delete_status';
$redirect_status = 'error_unknown';
$redirect_message = '';
$ids_to_delete = []; // Tableau pour stocker les IDs des articles à supprimer
$filenames_to_delete_from_server = []; // Tableau pour stocker les noms de fichiers à supprimer du disque

// Vérifier la connexion BDD
if (!$db_connection) {
    error_log("S_delete_articles: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

// Vérifier si le dossier d'upload existe et est accessible en écriture (pour unlink)
if (!is_dir($upload_directory) || !is_writable($upload_directory)) {
     error_log("S_delete_articles: Le dossier d'upload '{$upload_directory}' n'existe pas ou n'est pas accessible en écriture.");
     $_SESSION['error_message'] = "Erreur serveur : Le dossier des images n'est pas accessible pour la suppression.";
     // On continue quand même pour essayer de supprimer de la BDD, mais on log l'erreur.
     // Si la suppression des fichiers est critique, décommentez les lignes suivantes :
     // header("Location: {$target_page}?{$status_param_name}=error_upload_perms");
     // exit;
}


// 2. Déterminer les IDs à supprimer (GET pour unique, POST pour multiple)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    // Suppression unique via lien GET
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($id && $id > 0) {
        $ids_to_delete[] = $id;
    } else {
        $redirect_status = 'error_invalid_id';
        $redirect_message = "ID d'article invalide fourni pour la suppression.";
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['article_ids'])) {
    // Suppression multiple via formulaire POST
    if (is_array($_POST['article_ids'])) {
        foreach ($_POST['article_ids'] as $id_str) {
            $id = filter_var($id_str, FILTER_VALIDATE_INT);
            if ($id && $id > 0) {
                $ids_to_delete[] = $id;
            }
        }
        // S'assurer qu'on a au moins un ID valide après filtrage
        if (empty($ids_to_delete)) {
             $redirect_status = 'error_no_selection';
             $redirect_message = "Aucun article valide n'a été sélectionné pour la suppression.";
        }
    } else {
        // article_ids n'est pas un tableau
        $redirect_status = 'error_invalid_post_data';
        $redirect_message = "Données invalides reçues pour la suppression groupée.";
    }
} else {
    // Ni GET valide, ni POST valide
    $redirect_status = 'error_no_action';
    $redirect_message = "Aucune action de suppression valide spécifiée.";
}


// 3. Procéder à la suppression si des IDs valides ont été trouvés et pas d'erreur préalable
if (!empty($ids_to_delete) && empty($redirect_message)) {

    // Démarrer une transaction pour la cohérence
    $db_connection->beginTransaction();

    try {
        // --- A. Récupérer les noms des fichiers images associés AVANT de supprimer l'article ---
        // Ceci est crucial pour pouvoir supprimer les fichiers physiques ensuite.
        // On utilise IN() pour récupérer tous les fichiers des articles à supprimer en une seule requête.
        // Créer les placeholders pour la clause IN (?, ?, ?)
        $placeholders = implode(',', array_fill(0, count($ids_to_delete), '?'));
        $sql_get_images = "SELECT filename FROM articles_pictures WHERE article_id IN ({$placeholders})";
        $stmt_get_images = $db_connection->prepare($sql_get_images);
        // Exécuter en passant le tableau d'IDs
        if ($stmt_get_images->execute($ids_to_delete)) {
            $filenames_to_delete_from_server = $stmt_get_images->fetchAll(PDO::FETCH_COLUMN); // Récupère seulement les noms de fichiers
        } else {
            // Si la récupération échoue, on ne continue pas la suppression
            throw new PDOException("Impossible de récupérer les noms de fichiers images avant suppression. Erreur: " . implode(':', $stmt_get_images->errorInfo()));
        }

        // --- B. Supprimer les articles de la table 'articles' ---
        // La suppression en cascade (ON DELETE CASCADE) sur la clé étrangère dans
        // 'articles_pictures' devrait automatiquement supprimer les lignes associées.
        $sql_delete_articles = "DELETE FROM articles WHERE id IN ({$placeholders})";
        $stmt_delete_articles = $db_connection->prepare($sql_delete_articles);

        if ($stmt_delete_articles->execute($ids_to_delete)) {
            $deleted_count = $stmt_delete_articles->rowCount();

            if ($deleted_count > 0) {
                // --- C. Supprimer les fichiers physiques du serveur ---
                $file_delete_errors = false;
                foreach ($filenames_to_delete_from_server as $filename) {
                    if (!empty($filename)) { // S'assurer que le nom n'est pas vide
                        $file_path = $upload_directory . $filename;
                        if (file_exists($file_path)) {
                            if (!unlink($file_path)) {
                                // Erreur lors de la suppression du fichier
                                error_log("S_delete_articles: Impossible de supprimer le fichier '{$file_path}'. Vérifiez les permissions.");
                                $file_delete_errors = true; // Marquer qu'il y a eu une erreur
                            }
                        } else {
                             // Fichier non trouvé, logguer si nécessaire mais pas bloquant
                             error_log("S_delete_articles: Fichier à supprimer non trouvé sur le serveur: '{$file_path}'.");
                        }
                    }
                }

                // Valider la transaction
                $db_connection->commit();

                // Définir le message final
                $redirect_status = 'success_delete';
                $redirect_message = $deleted_count . " article(s) supprimé(s) avec succès.";
                if ($file_delete_errors) {
                    $redirect_status = 'warning_delete_files'; // Statut différent si erreur fichier
                    $redirect_message .= " Attention : certaines images associées n'ont pas pu être supprimées du serveur.";
                     $_SESSION['warning_message'] = $redirect_message; // Utiliser warning
                     unset($_SESSION['success_message']); // Assurer qu'il n'y a pas de msg succès
                } else {
                    $_SESSION['success_message'] = $redirect_message;
                }


            } else {
                // Aucune ligne supprimée (IDs invalides ou déjà supprimés)
                $db_connection->rollBack(); // Annuler (même si rien n'a été fait)
                $redirect_status = 'warning_not_found';
                $redirect_message = "Aucun article correspondant aux IDs fournis n'a été trouvé pour la suppression.";
                 $_SESSION['warning_message'] = $redirect_message;
            }
        } else {
            // Erreur SQL lors de la suppression des articles
             $db_connection->rollBack(); // Annuler la transaction
             throw new PDOException("Erreur SQL lors de la suppression des articles. Erreur: " . implode(':', $stmt_delete_articles->errorInfo()));
        }

    } catch (PDOException $e) {
        // Erreur PDO pendant la transaction
        if ($db_connection->inTransaction()) {
            $db_connection->rollBack();
        }
        $redirect_status = 'error_pdo';
        $redirect_message = "Une erreur technique est survenue, l'article peut-être déjà dans une commande clients alors supprimé de ce côté avant de continuer.";
        error_log("S_delete_articles: Exception PDO. Erreur: " . $e->getMessage());
        $_SESSION['error_message'] = $redirect_message;
    }

} // Fin if (!empty($ids_to_delete) && empty($redirect_message))


// 4. Redirection finale
// Si un message a été défini plus tôt (ex: ID invalide), on l'utilise
if (!empty($redirect_message)) {
     // Assurer qu'un seul type de message est défini
     if (isset($_SESSION['success_message'])) { unset($_SESSION['error_message']); unset($_SESSION['warning_message']); }
     elseif (isset($_SESSION['warning_message'])) { unset($_SESSION['success_message']); unset($_SESSION['error_message']); }
     elseif (isset($_SESSION['error_message'])) { unset($_SESSION['success_message']); unset($_SESSION['warning_message']); }
     else { // Si le message vient d'une erreur avant la BDD, on le met en erreur par défaut
         $_SESSION['error_message'] = $redirect_message;
     }
} elseif (empty($_SESSION['success_message']) && empty($_SESSION['warning_message']) && empty($_SESSION['error_message'])) {
    // Cas où rien n'a été fait mais aucun message défini (ne devrait pas arriver mais sécurité)
    $_SESSION['warning_message'] = "Aucune action de suppression effectuée.";
    $redirect_status = 'warning_no_action';
}


header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;

?>