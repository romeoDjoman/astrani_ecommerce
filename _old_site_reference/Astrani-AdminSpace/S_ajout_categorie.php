<?php
session_start();

// 1. Inclure les fichiers nécessaires
require_once('../connect_data.php'); // Définit $pdo ou $bdd
require_once('S_include_acces.php'); // Vérifie si l'admin est connecté

// Utiliser $pdo si disponible (recommandé), sinon $bdd
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Variables de redirection/message
// *** Adaptez $target_page à la page où se trouvent vos tables/modale catégorie ***
// Ex: gestion_articles.php, gestion_categories.php, etc.
$target_page = 'ajouter_article_page.php'; // !! IMPORTANT: Mettez le nom correct de votre page de gestion !!
$status_param_name = 'cat_add_status'; // Nom du paramètre GET
$redirect_status = 'error_unknown';
$redirect_message = '';

// 2. Vérifier la connexion BDD
if (!$db_connection) {
    error_log("S_ajout_categorie: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

// 3. Vérifier la méthode POST et les données requises
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titre'], $_POST['type'])) {

    // 4. Récupérer et Nettoyer les données
    // IMPORTANT: 'titre' ici est supposé contenir le nom/identifiant UNIQUE
    // que vous utilisez dans vos tables (ex: 'all-abaya', 'nom-sous-categorie', etc.)
    // Si vous voulez que l'utilisateur entre un nom "propre" et générer l'identifiant,
    // il faudra ajouter cette logique de transformation ici.
    $nouveau_nom_categorie = trim(filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS)); // Nettoyage simple
    $type_parent = trim($_POST['type']); // Le type déterminera la table et le parent

    // Validation simple
    if (empty($nouveau_nom_categorie)) {
        $errors[] = "Le nom de la nouvelle catégorie est requis.";
    }
    if (empty($type_parent)) {
        $errors[] = "La catégorie parente doit être sélectionnée.";
    }

    // Si pas d'erreurs de validation de base
    if (empty($errors)) {
        $target_table = '';
        $name_column = '';
        $parent_column = null; // Nom de la colonne parente (si applicable)
        $parent_name_value = null; // Valeur du nom du parent (si applicable)

        // 5. Déterminer la table cible et le parent basé sur 'type'
        if ($type_parent === 'root') {
            // Ajout d'une catégorie principale
            $target_table = 'categorie';
            $name_column = 'categorie';
            // Pas de colonne parente
        } elseif (strpos($type_parent, 'cat:') === 0) {
            // Ajout d'une sous-catégorie
            $target_table = 'sous_categorie';
            $name_column = 'sous_categorie';
            $parent_column = 'categorie_parente';
            $parent_name_value = substr($type_parent, 4); // Récupère le nom après 'cat:'
        } elseif (strpos($type_parent, 'scat:') === 0) {
            // Ajout d'une sous-sous-catégorie
            $target_table = 'sous_sous_categorie';
            $name_column = 'sous_sous_categorie';
            $parent_column = 'sous_categorie_parente';
            $parent_name_value = substr($type_parent, 5); // Récupère le nom après 'scat:'
        } else {
            // Type invalide
            $errors[] = "Type de catégorie parente invalide sélectionné.";
        }

        // Si le type était valide et qu'on a une table cible
        if (empty($errors) && !empty($target_table)) {
            try {
                // 6. Vérifier si le nom existe déjà dans la table cible (prévention doublon)
                $sql_check = "SELECT COUNT(*) FROM {$target_table} WHERE {$name_column} = :nom";
                if ($parent_column !== null) {
                    $sql_check .= " AND {$parent_column} = :parent"; // Ajouter condition pour le parent
                }
                $stmt_check = $db_connection->prepare($sql_check);
                $stmt_check->bindParam(':nom', $nouveau_nom_categorie, PDO::PARAM_STR);
                if ($parent_column !== null) {
                    $stmt_check->bindParam(':parent', $parent_name_value, PDO::PARAM_STR); // Lier le parent
                }
                $stmt_check->execute();

                if ($stmt_check->fetchColumn() > 0) {
                    $errors[] = "Une catégorie avec le nom/identifiant '{$nouveau_nom_categorie}' existe déjà pour cette catégorie parente.";
                } else {
                    // 7. Préparer et exécuter l'insertion
                    if ($parent_column !== null) {
                        // Insertion avec parent (sous-cat ou sous-sous-cat)
                        $sql_insert = "INSERT INTO {$target_table} ({$name_column}, {$parent_column}) VALUES (:nom, :parent)";
                        $stmt_insert = $db_connection->prepare($sql_insert);
                        $stmt_insert->bindParam(':nom', $nouveau_nom_categorie, PDO::PARAM_STR);
                        $stmt_insert->bindParam(':parent', $parent_name_value, PDO::PARAM_STR);
                    } else {
                        // Insertion sans parent (catégorie principale)
                        $sql_insert = "INSERT INTO {$target_table} ({$name_column}) VALUES (:nom)";
                        $stmt_insert = $db_connection->prepare($sql_insert);
                        $stmt_insert->bindParam(':nom', $nouveau_nom_categorie, PDO::PARAM_STR);
                    }

                    if ($stmt_insert->execute()) {
                        $redirect_status = 'success_add';
                        $redirect_message = "Catégorie '{$nouveau_nom_categorie}' ajoutée avec succès.";
                    } else {
                        $redirect_status = 'error_sql_insert';
                        $redirect_message = "Erreur lors de l'ajout de la catégorie à la base de données.";
                        error_log("S_ajout_categorie: Erreur SQL INSERT dans {$target_table}. Nom: {$nouveau_nom_categorie}. Erreur: " . implode(":", $stmt_insert->errorInfo()));
                    }
                } // Fin else (pas de doublon)

            } catch (PDOException $e) {
                 $redirect_status = 'error_pdo';
                 $redirect_message = "Une erreur technique de base de données est survenue.";
                 error_log("S_ajout_categorie: Exception PDO. Nom: {$nouveau_nom_categorie}. Erreur: " . $e->getMessage());
            }
        } // Fin if type valide

    } // Fin if empty(errors) initial

    // S'il y a eu des erreurs de validation ou de type
    if (!empty($errors)) {
        $redirect_status = 'error_validation';
        $redirect_message = "Erreur : <br>- " . implode("<br>- ", $errors);
    }

} else {
    // Méthode non POST ou données manquantes
    $redirect_status = 'error_invalid_request';
    $redirect_message = "Requête invalide ou données manquantes.";
}

// 8. Redirection finale
if (!empty($redirect_message)) {
     if (strpos($redirect_status, 'success') !== false) {
          $_SESSION['success_message'] = $redirect_message;
     } else {
         $_SESSION['error_message'] = $redirect_message; // Mettre warning si besoin
     }
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>