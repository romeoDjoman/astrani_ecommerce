<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$target_page = 'gestion_benefits.php';
$status_param_name = 'status';
$redirect_status = 'error_unknown';
$redirect_message = '';

if (!$db_connection) { /* ... gestion erreur db ... */ header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et valider les données
    $benefit_id  = filter_input(INPUT_POST, 'benefit_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $icon_class  = trim(filter_input(INPUT_POST, 'icon_class', FILTER_SANITIZE_SPECIAL_CHARS)); // Nettoyer la classe CSS
    $title       = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
    $description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));
    $sort_order  = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT);
    $is_active   = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

    $errors = [];
    if (empty($icon_class)) $errors[] = "L'icône est requise.";
    // Ajouter une validation pour s'assurer que la classe est plausible (commence par 'fa-', etc.)
    // if (!preg_match('/^fa[bslr]?( fa-[a-z0-9\-]+)+$/i', $icon_class)) { $errors[] = "Format de classe d'icône invalide."; }
    if (empty($title)) $errors[] = "Le titre est requis.";
    if ($sort_order === false || $sort_order < 0) $sort_order = 0;
    if ($is_active === false) $is_active = 1;

    if (empty($errors)) {
        try {
            if ($benefit_id) { // UPDATE
                $status_param_name = 'update_status';
                $sql = "UPDATE benefits SET icon_class = :icon, title = :title, description = :desc, sort_order = :order, is_active = :active WHERE id = :id";
                $params = [':icon' => $icon_class, ':title' => $title, ':desc' => $description ?: null, ':order' => $sort_order, ':active' => $is_active, ':id' => $benefit_id];
                $stmt = $db_connection->prepare($sql);
                if ($stmt->execute($params)) {
                     if ($stmt->rowCount() > 0) { $redirect_status = 'success_update'; $redirect_message = "Atout '{$title}' mis à jour."; }
                     else { $redirect_status = 'warning_no_change'; $redirect_message = "Aucune modification pour '{$title}'."; }
                } else { $redirect_status = 'error_sql_update'; $redirect_message = "Erreur màj SQL."; }

            } else { // INSERT
                 $status_param_name = 'add_status';
                 $sql = "INSERT INTO benefits (icon_class, title, description, sort_order, is_active) VALUES (:icon, :title, :desc, :order, :active)";
                 $params = [':icon' => $icon_class, ':title' => $title, ':desc' => $description ?: null, ':order' => $sort_order, ':active' => $is_active];
                 $stmt = $db_connection->prepare($sql);
                 if ($stmt->execute($params)) { $redirect_status = 'success_add'; $redirect_message = "Atout '{$title}' ajouté."; }
                 else { $redirect_status = 'error_sql_insert'; $redirect_message = "Erreur ajout SQL."; }
            }
        } catch (PDOException $e) { $redirect_status = 'error_pdo'; $redirect_message = "Erreur BDD."; error_log("S_save_benefit: " . $e->getMessage()); }
    } else { $redirect_status = 'error_validation'; $redirect_message = "Erreurs: <br>- " . implode("<br>- ", $errors); }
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