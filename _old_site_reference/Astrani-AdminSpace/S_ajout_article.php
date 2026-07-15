<?php
session_start();

// 1. Includes et Vérification d'accès (IDENTIQUE)
require_once('../connect_data.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration (IDENTIQUE) ---
$upload_directory = 'img/articles/';
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_file_size = 30 * 1024 * 1024; // 20 MB
$compression_quality = 75;
$max_image_width = 1920;
// --- Fin Configuration ---

// Initialisation (IDENTIQUE)
$target_page = 'ajouter_article_page.php';
$status_param_name = 'status';
$redirect_status = 'error_unknown';
$redirect_message = '';

// Vérifications BDD et Dossier (IDENTIQUE)
if (!$db_connection) { /* ... gestion erreur ... */ header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }
if (!is_dir($upload_directory)) { if (!mkdir($upload_directory, 0775, true)) { /* ... gestion erreur ... */ header("Location: {$target_page}?{$status_param_name}=error_upload_dir"); exit; } }
if (!is_writable($upload_directory)) { /* ... gestion erreur ... */ header("Location: {$target_page}?{$status_param_name}=error_upload_perms"); exit; }

// Autoloader Composer et Intervention Image (IDENTIQUE)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) { require_once __DIR__ . '/../vendor/autoload.php'; } else { /* ... gestion erreur ... */ header("Location: {$target_page}?{$status_param_name}=error_lib_missing"); exit; }
use Intervention\Image\ImageManagerStatic as Image;
Image::configure(array('driver' => 'gd'));

// 2. Vérifier la méthode de requête (IDENTIQUE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Récupérer et Valider les données POST (IDENTIQUE, sauf marque)
    $article_id   = filter_input(INPUT_POST, 'article_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $nom          = trim(filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_SPECIAL_CHARS));
    $description  = trim($_POST['description'] ?? '');
    $prix         = filter_input(INPUT_POST, 'prix', FILTER_VALIDATE_FLOAT);
    $solde        = filter_input(INPUT_POST, 'solde', FILTER_VALIDATE_FLOAT);
    $quantite     = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT);
    $poids        = filter_input(INPUT_POST, 'poids', FILTER_VALIDATE_FLOAT);
    $categorie    = trim(filter_input(INPUT_POST, 'categorie', FILTER_SANITIZE_SPECIAL_CHARS));
    $tailles      = trim(filter_input(INPUT_POST, 'tailles', FILTER_SANITIZE_SPECIAL_CHARS));
    $couleurs     = trim(filter_input(INPUT_POST, 'couleurs', FILTER_SANITIZE_SPECIAL_CHARS));
    $marque_article = 'Bourgeoisie'; // Marque fixe
    $prix_solde_db = ($solde === false || $solde <= 0) ? null : $solde;

    // Validation des champs (modifie cette ligne)
    $errors = [];
    if (empty($nom)) $errors[] = "Le nom de l'article est requis.";
    if ($prix === false || $prix < 0) $errors[] = "Le prix est invalide.";
    if ($quantite !== null && $quantite !== false && $quantite < 0) $errors[] = "La quantité ne peut pas être négative.";
    // Retire ou commente la ligne qui oblige la quantité à être renseignée
    // if ($quantite === false || $quantite < 0) $errors[] = "La quantité est invalide.";
    // ... autres validations ...
    if ($prix_solde_db !== null && $prix_solde_db >= $prix) $errors[] = "Le prix soldé doit être inférieur au prix normal.";


    // 4. Traitement des Images Uploadées (QUASIMENT IDENTIQUE)
    // Le but est juste de récupérer la liste des noms de fichiers uploadés avec succès
    $uploaded_image_names = []; // Tableau pour stocker les noms uniques des fichiers valides
    $has_upload_errors = false; // Flag pour erreurs durant l'upload/traitement

    if (isset($_FILES['produit']) && is_array($_FILES['produit']['name'])) {
        $file_count = count($_FILES['produit']['name']);
        for ($i = 0; $i < $file_count; $i++) {
            if (isset($_FILES['produit']['error'][$i]) && $_FILES['produit']['error'][$i] === UPLOAD_ERR_OK) {
                 $tmp_name = $_FILES['produit']['tmp_name'][$i];
                 $original_name = basename($_FILES['produit']['name'][$i]);
                 $filesize = $_FILES['produit']['size'][$i];
                 $file_extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

                // Validations (extension, taille, mime)
                if (!in_array($file_extension, $allowed_extensions)) { /* ... error ... */ $has_upload_errors = true; continue; }
                if ($filesize > $max_file_size) { /* ... error ... */ $has_upload_errors = true; continue; }
                 $finfo = new finfo(FILEINFO_MIME_TYPE); $mime_type = $finfo->file($tmp_name);
                 if (!in_array($mime_type, $allowed_mime_types)) { /* ... error ... */ $has_upload_errors = true; continue; }

                // Générer nom unique et chemin
                $unique_name = uniqid('bourgeoisie_', true) . '.' . $file_extension;
                $destination_path = $upload_directory . $unique_name;

                // Déplacer et traiter/compresser
                if (move_uploaded_file($tmp_name, $destination_path)) {
                    try {
                        $img = Image::make($destination_path);
                        if ($img->width() > $max_image_width) { $img->resize($max_image_width, null, function ($c) { $c->aspectRatio(); $c->upsize(); }); }
                        $img->save($destination_path, $compression_quality);
                        // Ajouter le nom du fichier réussi au tableau
                        $uploaded_image_names[] = $unique_name;
                    } catch (Exception $e) {
                        error_log("S_ajout_article: Erreur Intervention Image pour {$original_name}: " . $e->getMessage());
                        $errors[] = "Erreur de traitement pour l'image '{$original_name}'."; $has_upload_errors = true;
                        if(file_exists($destination_path)) { unlink($destination_path); } continue;
                    }
                } else { /* ... erreur move_uploaded_file ... */ $has_upload_errors = true; continue; }

            } elseif (isset($_FILES['produit']['error'][$i]) && $_FILES['produit']['error'][$i] != UPLOAD_ERR_NO_FILE) {
                 /* ... Gérer autres erreurs upload ... */ $has_upload_errors = true;
            }
        } // fin boucle for

        // Vérif finale: au moins une image requise pour un *nouvel* article
        if (empty($uploaded_image_names) && !$article_id) {
            $errors[] = "Au moins une image valide est requise pour ajouter un article.";
        }

    } elseif (!$article_id) { // Si pas de $_FILES et nouvel article
         $errors[] = "Aucune image sélectionnée. Au moins une est requise.";
    }


    // 5. Exécution si pas d'erreurs majeures
    if (empty($errors)) {

        $current_article_id = $article_id; // Utiliser une variable locale

        // Utilisation de transactions pour assurer la cohérence (recommandé)
        $db_connection->beginTransaction();

        try {
            // --- A. INSERT ou UPDATE dans la table 'articles' ---
            if ($current_article_id) {
                // == UPDATE ==
                $status_param_name = 'update_status';
                $sql_article = "UPDATE articles SET
                                nom = :nom, marque = :marque, description = :description, prix = :prix,
                                prix_solde = :prix_solde, stock = :stock, poids = :poids, categorie_nom = :categorie_nom,
                                tailles = :tailles, couleurs = :couleurs
                                WHERE id = :id";
                $params_article = [
                    ':nom' => $nom, ':marque' => $marque_article, ':description' => $description, ':prix' => $prix,
                    ':prix_solde' => $prix_solde_db, ':stock' => ($quantite === null || $quantite === false || $quantite === '') ? null : $quantite, ':poids' => $poids,
                    ':categorie_nom' => $categorie, ':tailles' => $tailles ?: null, ':couleurs' => $couleurs ?: null,
                    ':id' => $current_article_id
                ];
                $stmt_article = $db_connection->prepare($sql_article);
                $stmt_article->execute($params_article);
                $article_saved = ($stmt_article->rowCount() > 0); // Vérifie si quelque chose a changé

            } else {
                // == INSERT ==
                $status_param_name = 'add_status';
                $sql_article = "INSERT INTO articles
                               (nom, marque, description, prix, prix_solde, stock, poids, categorie_nom, tailles, couleurs, date_ajout)
                               VALUES
                               (:nom, :marque, :description, :prix, :prix_solde, :stock, :poids, :categorie_nom, :tailles, :couleurs, NOW())";
                 $params_article = [
                    ':nom' => $nom, ':marque' => $marque_article, ':description' => $description, ':prix' => $prix,
                    ':prix_solde' => $prix_solde_db, ':stock' => ($quantite === null || $quantite === false || $quantite === '') ? null : $quantite, ':poids' => $poids,
                    ':categorie_nom' => $categorie, ':tailles' => $tailles ?: null, ':couleurs' => $couleurs ?: null
                 ];
                $stmt_article = $db_connection->prepare($sql_article);
                $stmt_article->execute($params_article);
                $article_saved = true; // On suppose succès si pas d'exception
                // Récupérer l'ID du nouvel article inséré
                $current_article_id = $db_connection->lastInsertId();
            }

            // --- B. Gérer les images dans 'articles_pictures' ---
            $images_saved_successfully = true; // Flag pour le succès de l'enregistrement des images

            // Gérer les images seulement si l'article a été sauvegardé et si de nouvelles images ont été uploadées
            if ($current_article_id && !empty($uploaded_image_names)) {

                // 1. (Pour UPDATE) Supprimer les anciennes images associées à cet article
                if ($article_id) { // Seulement si c'était un update
                    // Il serait préférable de récupérer les anciens noms de fichiers ici pour les supprimer du serveur plus tard
                    $stmt_delete_pics = $db_connection->prepare("DELETE FROM articles_pictures WHERE article_id = :article_id");
                    $stmt_delete_pics->bindParam(':article_id', $current_article_id, PDO::PARAM_INT);
                    $stmt_delete_pics->execute();
                    // TODO: Ajouter la logique de suppression des fichiers physiques du serveur correspondants aux enregistrements supprimés
                }

                // 2. Préparer l'insertion des nouvelles images
                $sql_insert_pic = "INSERT INTO articles_pictures (article_id, filename, sort_order) VALUES (:article_id, :filename, :sort_order)";
                $stmt_insert_pic = $db_connection->prepare($sql_insert_pic);
                $stmt_insert_pic->bindParam(':article_id', $current_article_id, PDO::PARAM_INT);
                $stmt_insert_pic->bindParam(':filename', $filename_to_insert, PDO::PARAM_STR);
                $stmt_insert_pic->bindParam(':sort_order', $sort_order_counter, PDO::PARAM_INT);

                // 3. Insérer chaque nouvelle image avec son ordre
                $sort_order_counter = 1;
                foreach ($uploaded_image_names as $filename_to_insert) {
                    if (!$stmt_insert_pic->execute()) {
                        // Si l'insertion d'une image échoue
                        $images_saved_successfully = false;
                        error_log("S_ajout_article: Erreur SQL INSERT Picture pour article ID {$current_article_id}, Fichier: {$filename_to_insert}. Erreur: " . implode(":", $stmt_insert_pic->errorInfo()));
                        break; // Arrêter la boucle si une insertion échoue
                    }
                    $sort_order_counter++;
                }
            } // Fin gestion images

            // --- C. Finaliser la Transaction ---
            if ($images_saved_successfully) {
                $db_connection->commit(); // Tout s'est bien passé, valider les changements
                if ($article_id) { // Si UPDATE
                     if ($article_saved || !empty($uploaded_image_names)) { // Si article modifié OU nouvelles images
                        $redirect_status = 'success_update';
                        $redirect_message = "Article '{$nom}' mis à jour avec succès.";
                     } else {
                         $redirect_status = 'warning_no_change';
                         $redirect_message = "Aucune modification détectée pour l'article '{$nom}'.";
                     }
                } else { // Si INSERT
                    $redirect_status = 'success_add';
                    $redirect_message = "Article '{$nom}' ajouté avec succès.";
                }
            } else {
                 // L'insertion des images a échoué
                 $db_connection->rollBack(); // Annuler la sauvegarde de l'article
                 $redirect_status = 'error_sql_pictures';
                 $redirect_message = "Erreur lors de la sauvegarde des informations des images. L'article n'a pas été sauvegardé.";
                 // Tenter de supprimer les fichiers physiques uploadés
                 foreach ($uploaded_image_names as $img_to_delete) {
                     if(file_exists($upload_directory . $img_to_delete)) { unlink($upload_directory . $img_to_delete); }
                 }
            }

        } catch (PDOException $e) {
            // Erreur lors de la sauvegarde de l'article ou des images
            $db_connection->rollBack(); // Annuler tous les changements de cette transaction
            $redirect_status = 'error_pdo';
            $redirect_message = "Une erreur technique de base de données est survenue lors de la sauvegarde.".$e;
            error_log("S_ajout_article: Exception PDO. Erreur: " . $e->getMessage());
            // Tenter de supprimer les fichiers physiques uploadés
            foreach ($uploaded_image_names as $img_to_delete) {
                if(file_exists($upload_directory . $img_to_delete)) { unlink($upload_directory . $img_to_delete); }
            }
        }

    } else {
        // Erreurs de validation initiales
        $redirect_status = 'error_validation';
        $redirect_message = "Erreur de validation : <br>- " . implode("<br>- ", $errors);
         // Supprimer les fichiers potentiellement uploadés si la validation échoue APRES l'upload
          foreach ($uploaded_image_names as $img_to_delete) {
              if(file_exists($upload_directory . $img_to_delete)) { unlink($upload_directory . $img_to_delete); }
          }
    }

} else { /* ... erreur méthode non POST ... */ }

// 6. Redirection finale (IDENTIQUE)
if (!empty($redirect_message)) {
     if (strpos($redirect_status, 'success') !== false) { $_SESSION['success_message'] = $redirect_message; }
     elseif (strpos($redirect_status, 'warning') !== false) { $_SESSION['warning_message'] = $redirect_message; }
     else { $_SESSION['error_message'] = $redirect_message; }
}
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>