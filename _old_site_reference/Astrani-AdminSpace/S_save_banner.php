<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration (Similaire à S_ajout_slide) ---
$upload_directory = 'img/banners/'; // **Adaptez ce chemin**
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_file_size = 20 * 1024 * 1024; // 20 MB
$compression_quality = 85;
$max_image_width = 1000; // Largeur max pour ces bannières plus petites
// --- Fin Configuration ---

$target_page = 'gestion_banners.php';
$status_param_name = 'status';
$redirect_status = 'error_unknown';
$redirect_message = '';
$new_uploaded_filename = null;
$old_filename_to_delete = null;

if (!$db_connection) { /* ... gestion erreur db ... */ header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }
if (!is_dir($upload_directory)) { if (!mkdir($upload_directory, 0775, true)) { /* ... gestion erreur dir ... */ header("Location: {$target_page}?{$status_param_name}=error_upload_dir"); exit; } }
if (!is_writable($upload_directory)) { /* ... gestion erreur perms ... */ header("Location: {$target_page}?{$status_param_name}=error_upload_perms"); exit; }
if (file_exists(__DIR__ . '/../vendor/autoload.php')) { require_once __DIR__ . '/../vendor/autoload.php'; } else { /* ... gestion erreur lib ... */ header("Location: {$target_page}?{$status_param_name}=error_lib_missing"); exit; }
use Intervention\Image\ImageManagerStatic as Image;
Image::configure(array('driver' => 'gd'));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $banner_id  = filter_input(INPUT_POST, 'banner_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $title      = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
    $link_url   = trim(filter_input(INPUT_POST, 'link_url', FILTER_SANITIZE_URL)); // Sanitize URL
    $sort_order = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT);
    $is_active  = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]); // 0 or 1

    $errors = [];
    if (empty($title)) $errors[] = "Le titre est requis.";
    if (empty($link_url) || !filter_var($link_url, FILTER_VALIDATE_URL)) {
         // Allow relative paths like shop.php?cat=...
         if (!preg_match('/^([a-zA-Z0-9_\-\.\/]+\.php|[a-zA-Z0-9_\-\.\/]+)(\?.*)?$/', $link_url) && !filter_var($link_url, FILTER_VALIDATE_URL) ) {
              $errors[] = "Le lien URL est invalide.";
         }
    }
    if ($sort_order === false || $sort_order < 0) $sort_order = 0; // Default à 0 si invalide
    if ($is_active === false) $is_active = 1; // Default à actif si invalide

    // --- Traitement Upload Image ---
    $new_image_uploaded = false;
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        // ... (Même logique de validation, move, compression que dans S_ajout_slide) ...
        // ... Si succès : $new_uploaded_filename = $unique_name; $new_image_uploaded = true; ...
        // ... Si erreur : ajouter à $errors[] ...

        $image_file = $_FILES['banner_image']; $tmp_name = $image_file['tmp_name']; $original_name = basename($image_file['name']);
        $filesize = $image_file['size']; $file_extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) { $errors[] = "Image '{$original_name}': Extension non autorisée."; }
        if ($filesize > $max_file_size) { $errors[] = "Image '{$original_name}': Taille trop grande."; }
        $finfo = new finfo(FILEINFO_MIME_TYPE); $mime_type = $finfo->file($tmp_name);
        if (!in_array($mime_type, $allowed_mime_types)) { $errors[] = "Image '{$original_name}': Type invalide."; }

        if (empty($errors)){ // Only proceed if file validation passed
            $unique_name = uniqid('banner_', true) . '.' . $file_extension; $destination_path = $upload_directory . $unique_name;
            if (move_uploaded_file($tmp_name, $destination_path)) {
                try {
                    $img = Image::make($destination_path);
                    if ($img->width() > $max_image_width) { $img->resize($max_image_width, null, function ($c) { $c->aspectRatio(); $c->upsize(); }); }
                    $img->save($destination_path, $compression_quality);
                    $new_uploaded_filename = $unique_name; $new_image_uploaded = true;
                } catch (Exception $e) {
                    error_log("S_save_banner: Erreur Intervention Image: " . $e->getMessage()); $errors[] = "Erreur traitement image '{$original_name}'."; if(file_exists($destination_path)) unlink($destination_path);
                }
            } else { $errors[] = "Erreur serveur upload '{$original_name}'."; }
        }
    } elseif (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] != UPLOAD_ERR_NO_FILE) {
        $errors[] = "Erreur upload image. Code: {$_FILES['banner_image']['error']}";
    }

    // Image requise seulement pour AJOUT
    if (!$banner_id && !$new_image_uploaded) {
        $errors[] = "Une image est requise pour ajouter une nouvelle bannière.";
    }

    // --- Execution BDD ---
    if (empty($errors)) {
        try {
            if ($banner_id) { // UPDATE
                $status_param_name = 'update_status';
                if ($new_image_uploaded) { // Get old filename if replacing image
                    $stmt_old = $db_connection->prepare("SELECT image_filename FROM home_banners WHERE id = :id"); $stmt_old->bindParam(':id', $banner_id, PDO::PARAM_INT); $stmt_old->execute(); $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);
                    if ($old_data) $old_filename_to_delete = $old_data['image_filename'];
                }
                $sql = "UPDATE home_banners SET title = :title, link_url = :link_url, sort_order = :sort_order, is_active = :is_active";
                $params = [ ':title' => $title, ':link_url' => $link_url, ':sort_order' => $sort_order, ':is_active' => $is_active, ':id' => $banner_id ];
                if ($new_image_uploaded) { $sql .= ", image_filename = :image_filename"; $params[':image_filename'] = $new_uploaded_filename; }
                $sql .= " WHERE id = :id";
                $stmt = $db_connection->prepare($sql);
                if ($stmt->execute($params)) {
                    if ($stmt->rowCount() > 0 || $new_image_uploaded) {
                        $redirect_status = 'success_update'; $redirect_message = "Bannière '{$title}' mise à jour.";
                        if ($old_filename_to_delete && file_exists($upload_directory . $old_filename_to_delete)) unlink($upload_directory . $old_filename_to_delete);
                    } else { $redirect_status = 'warning_no_change'; $redirect_message = "Aucune modification pour '{$title}'."; if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename);}
                } else { $redirect_status = 'error_sql_update'; $redirect_message = "Erreur màj SQL."; if ($new_image_uploaded && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename);}
            } else { // INSERT
                $status_param_name = 'add_status';
                $sql = "INSERT INTO home_banners (title, image_filename, link_url, sort_order, is_active) VALUES (:title, :image_filename, :link_url, :sort_order, :is_active)";
                $params = [ ':title' => $title, ':image_filename' => $new_uploaded_filename, ':link_url' => $link_url, ':sort_order' => $sort_order, ':is_active' => $is_active ];
                $stmt = $db_connection->prepare($sql);
                if ($stmt->execute($params)) { $redirect_status = 'success_add'; $redirect_message = "Bannière '{$title}' ajoutée."; }
                else { $redirect_status = 'error_sql_insert'; $redirect_message = "Erreur ajout SQL."; if (file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }
            }
        } catch (PDOException $e) { $redirect_status = 'error_pdo'; $redirect_message = "Erreur BDD."; error_log("S_save_banner: " . $e->getMessage()); if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }
    } else { $redirect_status = 'error_validation'; $redirect_message = "Erreurs: <br>- " . implode("<br>- ", $errors); if ($new_uploaded_filename && file_exists($upload_directory . $new_uploaded_filename)) unlink($upload_directory . $new_uploaded_filename); }
} else { $redirect_status = 'error_method'; $redirect_message = "Requête invalide."; }

// Redirection
if (!empty($redirect_message)) { /* ... set session message based on status ... */
     if (strpos($redirect_status, 'success') !== false) $_SESSION['success_message'] = $redirect_message;
     elseif (strpos($redirect_status, 'warning') !== false) $_SESSION['warning_message'] = $redirect_message;
     else $_SESSION['error_message'] = $redirect_message;
}
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>