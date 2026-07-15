<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$target_page = 'presentation_product.php';
$status_param_name = 'status_addprod';
$redirect_status = 'error_unknown';
$redirect_message = '';

if (!$db_connection) { $_SESSION['error_message'] = "Erreur connexion BDD."; header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['section_id'], $_POST['article_ids'])) {

    $section_id = filter_input(INPUT_POST, 'section_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    // Récupérer les IDs articles. filter_var_array peut être utilisé pour valider chaque élément.
    $article_ids_raw = $_POST['article_ids'];
    $article_ids = [];
    if (is_array($article_ids_raw)) {
        foreach ($article_ids_raw as $a_id) {
            $validated_id = filter_var($a_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($validated_id) {
                $article_ids[] = $validated_id; // Ajouter seulement les IDs valides
            }
        }
    }

    if ($section_id && !empty($article_ids)) {

        // Commencer une transaction
        $db_connection->beginTransaction();
        try {
            // 1. Trouver le prochain sort_order pour cette section
            $stmt_max = $db_connection->prepare("SELECT MAX(sort_order) as max_order FROM featured_section_products WHERE section_id = :section_id");
            $stmt_max->bindParam(':section_id', $section_id, PDO::PARAM_INT);
            $stmt_max->execute();
            $result_max = $stmt_max->fetch(PDO::FETCH_ASSOC);
            $next_sort_order = ($result_max && $result_max['max_order'] !== null) ? (int)$result_max['max_order'] + 1 : 1;

            // 2. Préparer l'insertion (Utiliser INSERT IGNORE pour éviter les erreurs de doublons si la contrainte UNIQUE existe)
            $sql_insert = "INSERT IGNORE INTO featured_section_products (section_id, article_id, sort_order) VALUES (:section_id, :article_id, :sort_order)";
            $stmt_insert = $db_connection->prepare($sql_insert);
            $stmt_insert->bindParam(':section_id', $section_id, PDO::PARAM_INT);
            $stmt_insert->bindParam(':article_id', $current_article_id, PDO::PARAM_INT);
            $stmt_insert->bindParam(':sort_order', $current_sort_order, PDO::PARAM_INT);

            // 3. Boucler et insérer
            $inserted_count = 0;
            $current_sort_order = $next_sort_order;
            foreach ($article_ids as $current_article_id) {
                if ($stmt_insert->execute()) {
                    // rowCount() > 0 signifie qu'une nouvelle ligne a été ajoutée (pas ignorée)
                    if ($stmt_insert->rowCount() > 0) {
                        $inserted_count++;
                        $current_sort_order++; // Incrémenter l'ordre seulement si inséré
                    }
                } else {
                    // Gérer l'échec d'une insertion (ne devrait pas arriver avec IGNORE, sauf autre erreur SQL)
                     error_log("S_add_products: Erreur SQL INSERT IGNORE pour article ID {$current_article_id} dans section {$section_id}: " . implode(":", $stmt_insert->errorInfo()));
                     // Optionnel: Décider si on annule tout (rollback) ou si on continue
                     // Pour l'instant, on continue mais on ne comptera pas cet ajout
                }
            }

            // 4. Valider la transaction
            $db_connection->commit();

            if ($inserted_count > 0) {
                $redirect_status = 'success_added';
                $redirect_message = "{$inserted_count} produit(s) ajouté(s) à la section.";
            } else {
                $redirect_status = 'warning_no_new_added';
                $redirect_message = "Aucun nouveau produit ajouté (peut-être déjà présents).";
            }

        } catch (PDOException $e) {
            $db_connection->rollBack(); // Annuler en cas d'erreur
            $redirect_status = 'error_pdo';
            $redirect_message = "Erreur BDD lors de l'ajout des produits.";
            error_log("S_add_products: PDOException Section ID {$section_id}: " . $e->getMessage());
        }

    } else {
        $redirect_status = 'error_validation';
        $redirect_message = "ID de section ou IDs d'articles invalides ou manquants.";
    }

} else {
    $redirect_status = 'error_method';
    $redirect_message = "Requête invalide.";
}

// Redirection
if (!empty($redirect_message)) {
    if (strpos($redirect_status, 'success') !== false) $_SESSION['success_message'] = $redirect_message;
    elseif (strpos($redirect_status, 'warning') !== false) $_SESSION['warning_message'] = $redirect_message;
    else $_SESSION['error_message'] = $redirect_message;
}
header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>