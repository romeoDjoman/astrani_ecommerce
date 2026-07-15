<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php'); // Contient $pdo ou $bdd
require_once('S_include_acces.php');   // Vérifie si l'admin est connecté

// Utiliser $pdo si disponible, sinon $bdd (Adaptez !)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration ---
// Adaptez ce chemin si nécessaire. Il doit être relatif à CE script PHP.
// Si S_ajout_slide.php est dans /admin/ et les images dans /admin/img/slides/
$upload_directory = 'img/slide/'; // Doit finir par un slash /
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_file_size = 20 * 1024 * 1024; // 8 MB
$compression_quality = 80; // Qualité JPEG/WEBP (0-100)
$max_image_width = 2000;    // Largeur maximale souhaitée pour les slides (pixels)
// --- Fin Configuration ---

// Initialisation des variables
$target_page = 'gestion_slide.php'; // Page de retour
$status_param_name = 'status';
$redirect_status = 'error_unknown';
$redirect_message = '';
$new_uploaded_filename = null; // Stockera le nom du fichier NOUVELLEMENT uploadé
$old_filename_to_delete = null; // Stockera le nom de l'ANCIEN fichier à supprimer (en cas d'update)

// Vérifier la connexion BDD
if (!$db_connection) {
    error_log("S_ajout_slide: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

// Vérifier/Créer le dossier d'upload
if (!is_dir($upload_directory)) {
    if (!mkdir($upload_directory, 0775, true)) {
         error_log("S_ajout_slide: Impossible de créer le dossier d'upload: " . $upload_directory);
         $_SESSION['error_message'] = "Erreur serveur : Impossible de créer le dossier de destination des images.";
         header("Location: {$target_page}?{$status_param_name}=error_upload_dir");
         exit;
    }
}
if (!is_writable($upload_directory)) {
     error_log("S_ajout_slide: Le dossier d'upload n'est pas accessible en écriture: " . $upload_directory);
     $_SESSION['error_message'] = "Erreur serveur : Le dossier de destination des images n'est pas accessible en écriture.";
     header("Location: {$target_page}?{$status_param_name}=error_upload_perms");
     exit;
}

// Inclure l'autoloader et configurer Intervention Image
if (file_exists(__DIR__ . '/../vendor/autoload.php')) { require_once __DIR__ . '/../vendor/autoload.php'; }
else { /* ... gestion erreur lib manquante ... */ header("Location: {$target_page}?{$status_param_name}=error_lib_missing"); exit; }
use Intervention\Image\ImageManagerStatic as Image;
Image::configure(array('driver' => 'gd'));


// 2. Vérifier la méthode de requête
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Récupérer et Valider les données POST
    $slide_id   = filter_input(INPUT_POST, 'slide_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $titre        = trim(filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS));
    $description  = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));

    $errors = [];
    if (empty($titre)) $errors[] = "Le titre est requis.";
    if (empty($description)) $errors[] = "La description est requise.";

    // 4. Traitement de l'Image Uploadée (si présente)
    $new_image_uploaded = false; // Flag pour savoir si une nouvelle image a été traitée

    if (isset($_FILES['slide_picture']) && $_FILES['slide_picture']['error'] === UPLOAD_ERR_OK) {
        $image_file = $_FILES['slide_picture'];
        $tmp_name = $image_file['tmp_name'];
        $original_name = basename($image_file['name']);
        $filesize = $image_file['size'];
        $file_extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        // Validations (extension, taille, mime)
        if (!in_array($file_extension, $allowed_extensions)) { $errors[] = "Fichier '{$original_name}': Extension non autorisée."; }
        if ($filesize > $max_file_size) { $errors[] = "Fichier '{$original_name}': Taille dépasse la limite (" . ($max_file_size / 1024 / 1024) . " Mo)."; }
         $finfo = new finfo(FILEINFO_MIME_TYPE); $mime_type = $finfo->file($tmp_name);
         if (!in_array($mime_type, $allowed_mime_types)) { $errors[] = "Fichier '{$original_name}': Type de fichier invalide."; }

        // Si pas d'erreur de validation sur le fichier lui-même
        if (empty($errors)) {
            // Générer nom unique
            $unique_name = uniqid('slide_', true) . '.' . $file_extension;
            $destination_path = $upload_directory . $unique_name;

            // Déplacer et traiter/compresser
            if (move_uploaded_file($tmp_name, $destination_path)) {
                try {
                    $img = Image::make($destination_path);
                    if ($img->width() > $max_image_width) { $img->resize($max_image_width, null, function ($c) { $c->aspectRatio(); $c->upsize(); }); }
                    $img->save($destination_path, $compression_quality);

                    // Succès : stocker le nom du nouveau fichier et mettre le flag à jour
                    $new_uploaded_filename = $unique_name;
                    $new_image_uploaded = true;

                } catch (Exception $e) {
                    error_log("S_ajout_slide: Erreur Intervention Image pour {$original_name}: " . $e->getMessage());
                    $errors[] = "Erreur de traitement pour l'image '{$original_name}'.";
                    if(file_exists($destination_path)) { unlink($destination_path); } // Nettoyer
                }
            } else {
                error_log("S_ajout_slide: Erreur move_uploaded_file pour {$original_name}.");
                $errors[] = "Erreur serveur lors du déplacement de l'image '{$original_name}'.";
            }
        }
    } elseif (isset($_FILES['slide_picture']) && $_FILES['slide_picture']['error'] != UPLOAD_ERR_NO_FILE) {
        // Gérer les autres erreurs d'upload PHP
        error_log("S_ajout_slide: Erreur upload PHP. Code: {$_FILES['slide_picture']['error']}");
        $errors[] = "Erreur lors du téléversement du fichier image.";
    }

    // Validation finale : Image obligatoire pour un NOUVEAU slide
    if (!$slide_id && !$new_image_uploaded) {
        $errors[] = "Une image est requise pour ajouter un nouveau slide.";
    }


    // 5. Exécution si pas d'erreurs
    if (empty($errors)) {
        try {
            // --- UPDATE ---
            if ($slide_id) {
                $status_param_name = 'update_status';

                // Si une nouvelle image a été uploadée, récupérer l'ancien nom pour suppression
                if ($new_image_uploaded) {
                    $stmt_old = $db_connection->prepare("SELECT picture FROM slider WHERE id = :id");
                    $stmt_old->bindParam(':id', $slide_id, PDO::PARAM_INT);
                    $stmt_old->execute();
                    $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);
                    if ($old_data && !empty($old_data['picture'])) {
                        $old_filename_to_delete = $old_data['picture'];
                    }
                }

                // Construire la requête UPDATE
                $sql = "UPDATE slider SET titre = :titre, description = :description";
                $params = [
                    ':titre' => $titre,
                    ':description' => $description,
                    ':id' => $slide_id
                ];

                // Ajouter la mise à jour de l'image seulement si une nouvelle a été uploadée
                if ($new_image_uploaded) {
                    $sql .= ", picture = :picture";
                    $params[':picture'] = $new_uploaded_filename;
                }
                $sql .= " WHERE id = :id";

                $stmt = $db_connection->prepare($sql);
                if ($stmt->execute($params)) {
                    if ($stmt->rowCount() > 0 || $new_image_uploaded) { // Changement si lignes affectées OU nouvelle image
                        $redirect_status = 'success_update';
                        $redirect_message = "Slide '{$titre}' mis à jour avec succès.";
                        // Supprimer l'ancien fichier image si une nouvelle a été uploadée
                        if ($old_filename_to_delete && file_exists($upload_directory . $old_filename_to_delete)) {
                            unlink($upload_directory . $old_filename_to_delete);
                        }
                    } else {
                        $redirect_status = 'warning_no_change';
                        $redirect_message = "Aucune modification détectée pour le slide '{$titre}'.";
                         // Si aucune modif BDD et qu'on avait uploadé une image, il faut la supprimer
                         if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) {
                             unlink($upload_directory . $new_uploaded_filename);
                         }
                    }
                } else {
                    $redirect_status = 'error_sql_update';
                    $redirect_message = "Erreur lors de la mise à jour du slide.";
                    error_log("S_ajout_slide: Erreur SQL UPDATE. ID: {$slide_id}, Erreur: " . implode(":", $stmt->errorInfo()));
                     // Supprimer la nouvelle image si l'update échoue
                     if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) {
                         unlink($upload_directory . $new_uploaded_filename);
                     }
                }

            }
            // --- INSERT ---
            else {
                $status_param_name = 'add_status';

                // L'image est forcément nouvelle et validée ici ($new_uploaded_filename est défini)
                $sql = "INSERT INTO slider (titre, description, picture, etat) VALUES (:titre, :description, :picture, :etat)";
                $stmt = $db_connection->prepare($sql);
                $params = [
                    ':titre' => $titre,
                    ':description' => $description,
                    ':picture' => $new_uploaded_filename,
                    ':etat' => 'neutre' // Etat par défaut lors de l'ajout
                ];

                if ($stmt->execute($params)) {
                    $redirect_status = 'success_add';
                    $redirect_message = "Slide '{$titre}' ajouté avec succès.";
                } else {
                    $redirect_status = 'error_sql_insert';
                    $redirect_message = "Erreur lors de l'ajout du slide.";
                    error_log("S_ajout_slide: Erreur SQL INSERT. Erreur: " . implode(":", $stmt->errorInfo()));
                    // Supprimer l'image uploadée si l'insert échoue
                    if (file_exists($upload_directory . $new_uploaded_filename)) {
                        unlink($upload_directory . $new_uploaded_filename);
                    }
                }
            }

        } catch (PDOException $e) {
             // Erreur PDO générique
             $redirect_status = 'error_pdo';
             $redirect_message = "Une erreur technique de base de données est survenue.";
             error_log("S_ajout_slide: Exception PDO. Erreur: " . $e->getMessage());
              // Supprimer l'image uploadée en cas d'erreur BDD
              if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) {
                  unlink($upload_directory . $new_uploaded_filename);
              }
        }

    } else {
        // Erreurs de validation
        $redirect_status = 'error_validation';
        $redirect_message = "Erreur de validation : <br>- " . implode("<br>- ", $errors);
        // Supprimer l'image potentiellement uploadée si la validation a échoué APRES son upload
        if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) {
            unlink($upload_directory . $new_uploaded_filename);
        }
    }

} else {
    // Méthode non POST
    $redirect_status = 'error_method';
    $redirect_message = "Requête invalide.";
}


// 6. Redirection finale
if (!empty($redirect_message)) {
     if (strpos($redirect_status, 'success') !== false) { $_SESSION['success_message'] = $redirect_message; }
     elseif (strpos($redirect_status, 'warning') !== false) { $_SESSION['warning_message'] = $redirect_message; }
     else { $_SESSION['error_message'] = $redirect_message; }
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;

?>