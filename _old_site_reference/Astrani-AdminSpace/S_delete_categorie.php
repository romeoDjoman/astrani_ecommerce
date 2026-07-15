<?php
session_start();

// 1. Inclure les fichiers nécessaires
require_once('../connect_data.php'); // Assurez-vous que ce fichier définit $bdd ou $bdd
require_once('S_include_acces.php'); // Vérifie si l'admin est connecté (essentiel !)

// Utiliser $bdd si disponible, sinon $bdd (adaptez selon votre fichier connect_data.php)
$db_connection = isset($bdd) ? $bdd : (isset($bdd) ? $bdd : null);

// Variable pour le message de redirection
$redirect_status = 'error_unknown'; 
$redirect_message = ''; // Message spécifique pour certaines erreurs
$target_page = 'ajouter_article_page.php'; // Page vers laquelle rediriger (adaptez si besoin)

// 2. Vérifier la connexion BDD
if (!$db_connection) {
    // Log l'erreur pour l'admin
    error_log("S_delete_categorie: Erreur de connexion BDD.");
    // Message pour l'utilisateur via redirection
    $_SESSION['error_message'] = "Erreur de connexion à la base de données."; // Utiliser la session pour passer le message
    header("Location: {$target_page}?delete_status=error_db_connection");
    exit;
}

// 3. Vérifier les paramètres GET
if (isset($_GET['type']) && isset($_GET['delete'])) {
    $type = trim($_GET['type']);
    $id_to_delete = filter_var(trim($_GET['delete']), FILTER_VALIDATE_INT); // Valider que l'ID est un entier

    // Vérifier que le type est valide et que l'ID est un entier positif
    if (in_array($type, ['c', 'sc', 'ssc']) && $id_to_delete !== false && $id_to_delete > 0) {

        $table_name = '';
        $column_name = ''; // Colonne contenant le nom à récupérer pour vérif dépendances
        $id_column = 'id'; // Nom standard de la colonne ID

        // 4. Déterminer la table cible
        switch ($type) {
            case 'c':
                $table_name = 'categorie';
                $column_name = 'categorie'; // Nom de la colonne contenant le nom de la catégorie principale
                break;
            case 'sc':
                $table_name = 'sous_categorie';
                $column_name = 'sous_categorie'; // Nom de la colonne contenant le nom de la sous-catégorie
                break;
            case 'ssc':
                $table_name = 'sous_sous_categorie';
                 $column_name = 'sous_sous_categorie'; // Nom de la colonne contenant le nom de la sous-sous-catégorie
                break;
            // Pas besoin de default ici, car in_array a déjà validé le type
        }

        try {
            // --- A. Récupérer le nom de la catégorie/sous-catégorie avant de vérifier les dépendances ---
            $stmt_get_name = $db_connection->prepare("SELECT {$column_name} FROM {$table_name} WHERE {$id_column} = :id");
            $stmt_get_name->bindParam(':id', $id_to_delete, PDO::PARAM_INT);
            $stmt_get_name->execute();
            $category_details = $stmt_get_name->fetch(PDO::FETCH_ASSOC);

            if (!$category_details) {
                 $redirect_status = 'error_not_found';
                 $redirect_message = "L'élément à supprimer n'a pas été trouvé.";
            } else {
                $category_name = $category_details[$column_name]; // Nom à utiliser pour vérifier dépendances
                $can_delete = true; // Flag pour autoriser la suppression

                // --- B. Vérifier les dépendances ---

                // Si on supprime une catégorie principale ('c')
                if ($type === 'c') {
                    // Vérifier les sous-catégories dépendantes (Adaptez 'categorie_parente' au nom de votre colonne)
                    $stmt_check_sc = $db_connection->prepare("SELECT COUNT(*) as count FROM sous_categorie WHERE categorie_parente = :nom_categorie");
                    $stmt_check_sc->bindParam(':nom_categorie', $category_name, PDO::PARAM_STR);
                    $stmt_check_sc->execute();
                    if ($stmt_check_sc->fetchColumn() > 0) {
                        $can_delete = false;
                        $redirect_message = "Impossible de supprimer : Des sous-catégories dépendent de '{$category_name}'.";
                    }

                    // Vérifier les articles dépendants (Adaptez 'categorie_nom' ou 'categorie_id' au nom de votre colonne dans la table 'articles')
                    // Cette vérification est plus complexe si vous stockez seulement la sous-sous-catégorie dans l'article.
                    // Ici, on suppose une colonne qui contient le nom de la catégorie parente OU une jointure serait nécessaire.
                    // Simplification : on vérifie si le nom exact est utilisé quelque part.
                    if ($can_delete) { // Inutile de vérifier si déjà bloqué
                         // Adaptez la colonne : `categorie_nom`, `categorie_principale_nom`, etc.
                         $stmt_check_art = $db_connection->prepare("SELECT COUNT(*) as count FROM articles WHERE categorie_nom = :nom_categorie"); // Adapter 'categorie_nom'
                         $stmt_check_art->bindParam(':nom_categorie', $category_name, PDO::PARAM_STR);
                         $stmt_check_art->execute();
                         if ($stmt_check_art->fetchColumn() > 0) {
                             $can_delete = false;
                             $redirect_message = "Impossible de supprimer : Des articles sont associés à la catégorie '{$category_name}'.";
                         }
                    }
                }

                // Si on supprime une sous-catégorie ('sc')
                elseif ($type === 'sc') {
                    // Vérifier les sous-sous-catégories dépendantes (Adaptez 'sous_categorie_parente')
                    $stmt_check_ssc = $db_connection->prepare("SELECT COUNT(*) as count FROM sous_sous_categorie WHERE sous_categorie_parente = :nom_sous_categorie");
                    $stmt_check_ssc->bindParam(':nom_sous_categorie', $category_name, PDO::PARAM_STR);
                    $stmt_check_ssc->execute();
                    if ($stmt_check_ssc->fetchColumn() > 0) {
                        $can_delete = false;
                        $redirect_message = "Impossible de supprimer : Des sous-sous-catégories dépendent de '{$category_name}'.";
                    }

                     // Vérifier les articles (Adapter 'categorie_nom' ou la colonne pertinente)
                     if ($can_delete) {
                         $stmt_check_art = $db_connection->prepare("SELECT COUNT(*) as count FROM articles WHERE categorie_nom = :nom_categorie"); // Adapter 'categorie_nom'
                         $stmt_check_art->bindParam(':nom_categorie', $category_name, PDO::PARAM_STR);
                         $stmt_check_art->execute();
                         if ($stmt_check_art->fetchColumn() > 0) {
                             $can_delete = false;
                             $redirect_message = "Impossible de supprimer : Des articles sont associés à la sous-catégorie '{$category_name}'.";
                         }
                     }
                }

                 // Si on supprime une sous-sous-catégorie ('ssc')
                 elseif ($type === 'ssc') {
                     // Vérifier les articles (Adapter 'categorie_nom')
                     $stmt_check_art = $db_connection->prepare("SELECT COUNT(*) as count FROM articles WHERE categorie_nom = :nom_categorie"); // Adapter 'categorie_nom'
                     $stmt_check_art->bindParam(':nom_categorie', $category_name, PDO::PARAM_STR);
                     $stmt_check_art->execute();
                     if ($stmt_check_art->fetchColumn() > 0) {
                         $can_delete = false;
                         $redirect_message = "Impossible de supprimer : Des articles sont associés à la sous-sous-catégorie '{$category_name}'.";
                     }
                 }


                // --- C. Exécuter la suppression si possible ---
                if ($can_delete) {
                    $sql_delete = "DELETE FROM {$table_name} WHERE {$id_column} = :id";
                    $stmt_delete = $db_connection->prepare($sql_delete);
                    $stmt_delete->bindParam(':id', $id_to_delete, PDO::PARAM_INT);

                    if ($stmt_delete->execute()) {
                        // Vérifier si une ligne a bien été supprimée
                        if ($stmt_delete->rowCount() > 0) {
                            $redirect_status = 'success';
                            $redirect_message = "L'élément a été supprimé avec succès.";
                        } else {
                            // Possible si l'ID existait juste avant mais a été supprimé entre temps (rare)
                            $redirect_status = 'error_not_deleted';
                             $redirect_message = "L'élément n'a pas pu être supprimé (peut-être déjà effacé).";
                        }
                    } else {
                        $redirect_status = 'error_sql';
                        $redirect_message = "Erreur lors de l'exécution de la suppression.";
                        // Log de l'erreur SQL détaillée pour l'admin
                        error_log("S_delete_categorie: Erreur SQL lors de la suppression. ID: {$id_to_delete}, Type: {$type}, Erreur: " . implode(":", $stmt_delete->errorInfo()));
                    }
                } else {
                    // Dépendance trouvée
                    $redirect_status = 'error_dependency';
                    // $redirect_message a déjà été défini lors de la vérification des dépendances
                }
            } // Fin if (!$category_details)

        } catch (PDOException $e) {
            $redirect_status = 'error_pdo';
            $redirect_message = "Une erreur technique est survenue lors de la suppression.";
            // Log de l'erreur PDO détaillée pour l'admin
            error_log("S_delete_categorie: Exception PDO. ID: {$id_to_delete}, Type: {$type}, Erreur: " . $e->getMessage());
        }

    } else {
        // Paramètres invalides (type ou ID)
        $redirect_status = 'error_invalid_params';
        $redirect_message = "Paramètres de suppression invalides.";
    }
} else {
    // Paramètres GET manquants
    $redirect_status = 'error_missing_params';
    $redirect_message = "Paramètres de suppression manquants.";
}

// 5. Redirection avec message de statut
// Stocker le message dans la session pour l'afficher sur la page cible
if (!empty($redirect_message)) {
     // Choisir le type de message (success, error, warning) basé sur le statut
     if ($redirect_status === 'success') {
          $_SESSION['success_message'] = $redirect_message;
     } elseif (strpos($redirect_status, 'error_dependency') !== false) {
         $_SESSION['warning_message'] = $redirect_message; // Afficher comme avertissement
     }
      else {
         $_SESSION['error_message'] = $redirect_message;
     }
}

header("Location: {$target_page}?delete_status=" . urlencode($redirect_status));
exit;

?>