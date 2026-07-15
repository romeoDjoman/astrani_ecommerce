<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Assure que seul un admin connecté peut exécuter

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$target_page = 'ajouter_article_page.php'; // Page de retour
$redirect_status = 'error_unknown_update';
$redirect_message = 'Une erreur inconnue est survenue lors de la mise à jour.';

// 2. Vérification connexion BDD
if (!$db_connection) {
    error_log("S_update_categorie: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    header("Location: {$target_page}?update_status=error_db_connection");
    exit;
}

// 3. Vérifier si les données POST existent
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['categorie_id'], $_POST['categorie_type'], $_POST['nouveau_nom'])) {

    $categorie_id = filter_var($_POST['categorie_id'], FILTER_VALIDATE_INT);
    $categorie_type = trim($_POST['categorie_type']);
    $nouveau_nom = trim($_POST['nouveau_nom']);
    // $nouveau_parent = isset($_POST['nouveau_parent']) ? trim($_POST['nouveau_parent']) : null; // Si vous gérez le parent

    // 4. Validation des données
    if ($categorie_id > 0 && in_array($categorie_type, ['c', 'sc', 'ssc']) && !empty($nouveau_nom)) {

        $table_name = '';
        $column_name = ''; // Colonne à mettre à jour (nom)
        // $parent_column = null; // Colonne parent à mettre à jour (si applicable)

         // Déterminer la table et colonne cible
        switch ($categorie_type) {
            case 'c':
                $table_name = 'categorie';
                $column_name = 'categorie';
                break;
            case 'sc':
                $table_name = 'sous_categorie';
                $column_name = 'sous_categorie';
                // $parent_column = 'categorie_parente'; // Adaptez si vous gérez le parent
                break;
            case 'ssc':
                $table_name = 'sous_sous_categorie';
                $column_name = 'sous_sous_categorie';
                 // $parent_column = 'sous_categorie_parente'; // Adaptez si vous gérez le parent
                break;
        }

        try {
             // --- Vérification de doublon (IMPORTANT) ---
             // Vérifier si le nouveau nom existe déjà pour une *autre* catégorie du même type (et même parent si applicable)
            $sql_check_duplicate = "SELECT id FROM {$table_name} WHERE {$column_name} = :nom AND id != :id";
            // Ajouter la condition du parent si vous le gérez :
            // if ($parent_column && $nouveau_parent !== null) {
            //    $sql_check_duplicate .= " AND {$parent_column} = :parent";
            // } elseif ($parent_column && $nouveau_parent === null) {
            //    // Gérer le cas où on veut définir un parent à NULL (si la colonne l'autorise)
            //    $sql_check_duplicate .= " AND {$parent_column} IS NULL";
            // }

            $stmt_check = $db_connection->prepare($sql_check_duplicate);
            $stmt_check->bindParam(':nom', $nouveau_nom, PDO::PARAM_STR);
            $stmt_check->bindParam(':id', $categorie_id, PDO::PARAM_INT);
            // if ($parent_column && $nouveau_parent !== null) {
            //    $stmt_check->bindParam(':parent', $nouveau_parent, PDO::PARAM_STR); // Ou INT si ID parent
            // }
            $stmt_check->execute();

            if ($stmt_check->fetch()) {
                // Doublon trouvé !
                $redirect_status = 'error_duplicate';
                $redirect_message = "Le nom '{$nouveau_nom}' existe déjà pour une autre catégorie de ce type.";
            } else {
                // Pas de doublon, on peut mettre à jour
                $sql_update = "UPDATE {$table_name} SET {$column_name} = :nouveau_nom WHERE id = :id";
                // Ajouter la mise à jour du parent si géré
                // if ($parent_column && $nouveau_parent !== null) {
                //    $sql_update = "UPDATE {$table_name} SET {$column_name} = :nouveau_nom, {$parent_column} = :parent WHERE id = :id";
                // } elseif ($parent_column && $nouveau_parent === null) {
                //      $sql_update = "UPDATE {$table_name} SET {$column_name} = :nouveau_nom, {$parent_column} = NULL WHERE id = :id";
                // }

                $stmt_update = $db_connection->prepare($sql_update);
                $stmt_update->bindParam(':nouveau_nom', $nouveau_nom, PDO::PARAM_STR);
                $stmt_update->bindParam(':id', $categorie_id, PDO::PARAM_INT);
                 // if ($parent_column && $nouveau_parent !== null) {
                 //    $stmt_update->bindParam(':parent', $nouveau_parent, PDO::PARAM_STR); // Ou INT
                 // }

                if ($stmt_update->execute()) {
                     // Vérifier si la mise à jour a réellement affecté une ligne
                     if ($stmt_update->rowCount() > 0) {
                         $redirect_status = 'success_update';
                         $redirect_message = "Catégorie mise à jour avec succès.";

                         // IMPORTANT : Si le nom de la catégorie est utilisé comme référence
                         // dans d'autres tables (ex: articles.categorie_nom, sous_categorie.categorie_parente),
                         // vous DEVEZ aussi mettre à jour ces références ici !
                         // C'est pourquoi utiliser des IDs (categorie_id) est souvent préférable.
                         // Exemple (SI vous stockez le nom et non l'ID comme référence) :
                         // if($categorie_type == 'c') {
                         //    // Mettre à jour les sous-catégories qui référencent l'ancien nom
                         //    $ancien_nom = $_POST['original_nom']; // Vous auriez besoin de passer l'ancien nom aussi
                         //    $stmt_update_ref_sc = $db_connection->prepare("UPDATE sous_categorie SET categorie_parente = :nouveau WHERE categorie_parente = :ancien");
                         //    $stmt_update_ref_sc->execute([':nouveau' => $nouveau_nom, ':ancien' => $ancien_nom]);
                         //    // Faire de même pour les articles, etc.
                         // }
                         // // ... Logique similaire pour sc et ssc si leur nom est utilisé comme référence

                     } else {
                         $redirect_status = 'warning_no_change';
                         $redirect_message = "Aucune modification détectée pour la catégorie.";
                     }
                } else {
                    $redirect_status = 'error_sql_update';
                    $redirect_message = "Erreur lors de la mise à jour de la catégorie.";
                    error_log("S_update_categorie: Erreur SQL UPDATE. ID: {$categorie_id}, Type: {$categorie_type}, Erreur: " . implode(":", $stmt_update->errorInfo()));
                }
            } // Fin else (pas de doublon)

        } catch (PDOException $e) {
             $redirect_status = 'error_pdo_update';
             $redirect_message = "Une erreur technique est survenue lors de la mise à jour.";
             error_log("S_update_categorie: Exception PDO. ID: {$categorie_id}, Type: {$categorie_type}, Erreur: " . $e->getMessage());
        }

    } else {
        // Données invalides
        $redirect_status = 'error_invalid_data';
        $redirect_message = "Données de mise à jour invalides ou manquantes.";
        if (empty($nouveau_nom)) $redirect_message .= " Le nouveau nom ne peut pas être vide.";
    }

} else {
     // Méthode non POST ou données manquantes
     $redirect_status = 'error_invalid_request';
     $redirect_message = "Requête invalide pour la mise à jour.";
}


// 5. Redirection avec message
if (!empty($redirect_message)) {
     if (strpos($redirect_status, 'success') !== false) {
          $_SESSION['success_message'] = $redirect_message;
     } elseif (strpos($redirect_status, 'warning') !== false) {
         $_SESSION['warning_message'] = $redirect_message;
     } else {
         $_SESSION['error_message'] = $redirect_message;
     }
}

header("Location: {$target_page}?update_last_status=" . urlencode($redirect_status));
exit;
?>