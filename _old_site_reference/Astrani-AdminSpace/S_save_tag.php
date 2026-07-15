<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

// Configuration
$target_page = 'admin_tags.php';
$status_param_name = 'tag_status';

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { /* ... gestion erreur db ... */ }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { /* ... gestion erreur méthode ... */ }

// Récupération & Validation Données
$tag_id = filter_input(INPUT_POST, 'tag_id', FILTER_VALIDATE_INT);
$name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
$code_snippet = trim($_POST['code_snippet']); // Pas de filtre HTML ici, on stocke brut !
$placement = filter_input(INPUT_POST, 'placement', FILTER_SANITIZE_SPECIAL_CHARS);
$description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));
$sort_order = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT);
$is_active = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

$errors = [];
if (empty($name)) $errors[] = "Le nom est requis.";
if (empty($code_snippet)) $errors[] = "Le code snippet est requis.";
if (empty($placement) || !in_array($placement, ['head', 'body_start', 'body_end'])) $errors[] = "L'emplacement est invalide.";
if ($sort_order === false || $sort_order < 0) $sort_order = 0;
if ($is_active === false) $is_active = 0;

// Exécution BDD si pas d'erreurs
if (empty($errors)) {
    try {
        if ($tag_id) { // UPDATE
            $sql = "UPDATE tracking_tags SET name = :name, code_snippet = :code_snippet, placement = :placement, description = :description, sort_order = :sort_order, is_active = :is_active WHERE id = :id";
            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':id', $tag_id, PDO::PARAM_INT);
        } else { // INSERT
            $sql = "INSERT INTO tracking_tags (name, code_snippet, placement, description, sort_order, is_active) VALUES (:name, :code_snippet, :placement, :description, :sort_order, :is_active)";
            $stmt = $db_connection->prepare($sql);
        }

        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':code_snippet', $code_snippet, PDO::PARAM_STR); // Stocker brut
        $stmt->bindParam(':placement', $placement, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);
        $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Tag " . ($tag_id ? 'mis à jour' : 'ajouté') . " avec succès.";
            $redirect_status = $tag_id ? 'success_update' : 'success_add';
        } else { throw new PDOException("Erreur SQL lors de l'enregistrement."); }

    } catch (PDOException $e) {
         error_log("S_save_tag: Erreur PDO: " . $e->getMessage());
         $_SESSION['error_message'] = "Erreur lors de l'enregistrement du tag.";
         $redirect_status = 'error_sql';
    }
} else {
     $_SESSION['error_message'] = "Erreurs de validation:<br>" . implode("<br>", $errors);
     $redirect_status = 'error_validation';
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>