<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérifie l'accès admin

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration ---
$upload_directory = 'img/featured_banners/'; // **Adaptez ce chemin (relatif à CE script)**
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_file_size = 20 * 1024 * 1024; // 5 MB
$compression_quality = 85;
$max_image_width = 1000;
// --- Fin Configuration ---

$target_page = 'presentation_product.php';
$status_param_name = 'status_section';
$redirect_status = 'error_unknown';
$redirect_message = '';
$new_uploaded_filename = null;
$old_filename_to_delete = null;

// Vérifications initiales (BDD, Dossier, Lib)
if (!$db_connection) { $_SESSION['error_message'] = "Erreur connexion BDD."; header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }
if (!is_dir($upload_directory)) { if (!mkdir($upload_directory, 0775, true)) { $_SESSION['error_message'] = "Erreur création dossier upload."; header("Location: {$target_page}?{$status_param_name}=error_upload_dir"); exit; } }
if (!is_writable($upload_directory)) { $_SESSION['error_message'] = "Erreur permissions dossier upload."; header("Location: {$target_page}?{$status_param_name}=error_upload_perms"); exit; }
if (file_exists(__DIR__ . '/../vendor/autoload.php')) { require_once __DIR__ . '/../vendor/autoload.php'; } else { $_SESSION['error_message'] = "Erreur librairie image."; header("Location: {$target_page}?{$status_param_name}=error_lib_missing"); exit; }
use Intervention\Image\ImageManagerStatic as Image;
Image::configure(array('driver' => 'gd'));


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération & Validation Données POST
    $section_id     = filter_input(INPUT_POST, 'section_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $title          = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
    $banner_title   = trim(filter_input(INPUT_POST, 'banner_title', FILTER_SANITIZE_SPECIAL_CHARS));
    $banner_link_url= trim(filter_input(INPUT_POST, 'banner_link_url', FILTER_SANITIZE_URL));
    $sort_order     = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT);
    $is_active      = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

    $errors = [];
    if (empty($title)) $errors[] = "Le titre de la section est requis.";
    if (empty($banner_link_url)) $errors[] = "Le lien URL de la bannière est requis.";
    // Validation URL plus flexible (accepte relatif ou absolu)
    elseif (!preg_match('/^([a-zA-Z0-9_\-\.\/]+\.php|[a-zA-Z0-9_\-\.\/]+)(\?.*)?$/', $banner_link_url) && !filter_var($banner_link_url, FILTER_VALIDATE_URL)) {
        $errors[] = "Le lien URL de la bannière est invalide.";
    }
    if ($sort_order === false || $sort_order < 0) $sort_order = 0;
    if ($is_active === false) $is_active = 1;

    // Traitement Upload Image (si présente)
    $new_image_uploaded = false;
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        // ... (Logique de validation/move/compression identique à S_save_banner.php) ...
        $image_file = $_FILES['banner_image']; $tmp_name = $image_file['tmp_name']; $original_name = basename($image_file['name']);
        $filesize = $image_file['size']; $file_extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) { $errors[] = "Image: Extension non autorisée."; }
        if ($filesize > $max_file_size) { $errors[] = "Image: Taille trop grande."; }
        $finfo = new finfo(FILEINFO_MIME_TYPE); $mime_type = $finfo->file($tmp_name);
        if (!in_array($mime_type, $allowed_mime_types)) { $errors[] = "Image: Type invalide."; }

        if (empty($errors)){
            $unique_name = uniqid('fsection_banner_', true) . '.' . $file_extension; $destination_path = $upload_directory . $unique_name;
            if (move_uploaded_file($tmp_name, $destination_path)) {
                try {
                    $img = Image::make($destination_path);
                    if ($img->width() > $max_image_width) { $img->resize($max_image_width, null, function ($c) { $c->aspectRatio(); $c->upsize(); }); }
                    $img->save($destination_path, $compression_quality);
                    $new_uploaded_filename = $unique_name; $new_image_uploaded = true;
                } catch (Exception $e) { $errors[] = "Erreur traitement image."; error_log("S_save_featured_section: ".$e->getMessage()); if(file_exists($destination_path)) unlink($destination_path); }
            } else { $errors[] = "Erreur serveur upload image."; }
        }
    } elseif (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] != UPLOAD_ERR_NO_FILE) {
        $errors[] = "Erreur upload image. Code: {$_FILES['banner_image']['error']}";
    }

    // Image requise uniquement si c'est un INSERT (pas d'ID fourni)
    if (!$section_id && !$new_image_uploaded) {
        $errors[] = "Une image de bannière est requise pour ajouter une nouvelle section.";
    }


    // --- Execution BDD si pas d'erreurs ---
    if (empty($errors)) {
        try {
            if ($section_id) { // UPDATE
                $status_param_name = 'update_status';
                if ($new_image_uploaded) { // Récupérer ancien nom pour suppression
                    $stmt_old = $db_connection->prepare("SELECT banner_image_filename FROM featured_sections WHERE id = :id"); $stmt_old->execute([':id' => $section_id]); $old = $stmt_old->fetch();
                    if ($old) $old_filename_to_delete = $old['banner_image_filename'];
                }
                $sql = "UPDATE featured_sections SET title = :title, banner_title = :banner_title, banner_link_url = :banner_link_url, sort_order = :sort_order, is_active = :is_active";
                $params = [ ':title' => $title, ':banner_title' => $banner_title ?: null, ':banner_link_url' => $banner_link_url, ':sort_order' => $sort_order, ':is_active' => $is_active, ':id' => $section_id ];
                if ($new_image_uploaded) { $sql .= ", banner_image_filename = :banner_image"; $params[':banner_image'] = $new_uploaded_filename; }
                $sql .= " WHERE id = :id";
                $stmt = $db_connection->prepare($sql);

                if ($stmt->execute($params)) {
                    if ($stmt->rowCount() > 0 || $new_image_uploaded) {
                        $redirect_status = 'success_update'; $redirect_message = "Section '{$title}' mise à jour.";
                        if ($old_filename_to_delete && file_exists($upload_directory . $old_filename_to_delete)) unlink($upload_directory . $old_filename_to_delete);
                    } else { $redirect_status = 'warning_no_change'; $redirect_message = "Aucune modification pour '{$title}'."; if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }
                } else { $redirect_status = 'error_sql_update'; $redirect_message = "Erreur màj SQL."; error_log("S_save_featured_section UPDATE: ".implode(':', $stmt->errorInfo())); if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }

            } else { // INSERT
                $status_param_name = 'add_status';
                 // Vérifier si une section avec ce titre existe déjà? (Optionnel)

                // Section Key (générée ou fixe - ici on suppose fixe pour 2 sections ou ajout manuel)
                // Pour plus de flexibilité, on pourrait l'ajouter au formulaire ou le générer
                 $section_key = 'featured_' . time(); // Exemple de clé générée (pas idéal si on veut des clés fixes comme featured_1, featured_2)
                 // Si vous voulez des clés fixes, il faut les gérer différemment (pas d'ajout ici ou formulaire spécifique)

                 // En supposant un ajout manuel via ce formulaire (il faut aussi ajouter section_key au form)
                 // $section_key = trim(filter_input(INPUT_POST, 'section_key', FILTER_SANITIZE_STRING));
                 // if (empty($section_key)) $errors[] = "La clé de section est requise.";
                 // else { // vérifier unicité } ...

                 // Simplification : on ne gère pas la section_key via ce formulaire pour l'instant
                 // On assume que les sections 'featured_1', 'featured_2' existent et sont modifiées via UPDATE

                 // --- Adaptation: Ce script ne fera QUE L'UPDATE ---
                 // S'il n'y a pas d'ID, c'est une erreur pour ce script adapté
                 if (!$section_id) {
                     $redirect_status = 'error_no_id';
                     $redirect_message = "Modification impossible: ID de section manquant.";
                 } else {
                     // Le code UPDATE est déjà dans le bloc if($section_id) ci-dessus.
                     // On pourrait retirer ce bloc ELSE ou ajouter une logique INSERT si nécessaire.
                      $errors[] = "Logique INSERT non implémentée dans ce script simplifié."; // Pour debug
                 }
                  if (!empty($errors)) { // Vérifier à nouveau si des erreurs spécifiques à l'INSERT ont été ajoutées
                      $redirect_status = 'error_logic';
                      if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename);
                  }

                  // --- Code INSERT original (si on veut permettre l'ajout via ce form) ---
                  /*
                    $sql = "INSERT INTO featured_sections (section_key, title, banner_image_filename, banner_title, banner_link_url, sort_order, is_active)
                            VALUES (:key, :title, :image, :btitle, :blink, :sorder, :active)";
                     $params = [ ':key'=>$section_key, ':title'=>$title, ':image'=>$new_uploaded_filename, ':btitle'=>$banner_title ?: null, ':blink'=>$banner_link_url, ':sorder'=>$sort_order, ':active'=>$is_active ];
                     $stmt = $db_connection->prepare($sql);
                     if ($stmt->execute($params)) { $redirect_status = 'success_add'; $redirect_message = "Section '{$title}' ajoutée."; }
                     else { $redirect_status = 'error_sql_insert'; $redirect_message = "Erreur ajout SQL."; error_log("S_save_featured_section INSERT: ".implode(':',$stmt->errorInfo())); if (file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }
                   */


            } // Fin INSERT/UPDATE

        } catch (PDOException $e) { $redirect_status = 'error_pdo'; $redirect_message = "Erreur BDD."; error_log("S_save_featured_section: " . $e->getMessage()); if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }

    } else { // Erreurs de validation
        $redirect_status = 'error_validation'; $redirect_message = "Erreurs: <br>- " . implode("<br>- ", $errors); if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename);
    }

} else { $redirect_status = 'error_method'; $redirect_message = "Requête invalide."; }

// Redirection
if (!empty($redirect_message)) {
    if (strpos($redirect_status, 'success') !== false) $_SESSION['success_message'] = $redirect_message;
    elseif (strpos($redirect_status, 'warning') !== false) $_SESSION['warning_message'] = $redirect_message;
    else $_SESSION['error_message'] = $redirect_message;
}
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>