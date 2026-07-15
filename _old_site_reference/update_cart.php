<?php
// /update_cart.php (même dossier que shopping-cart.php)
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

require_once('connect_data.php'); // Connexion BDD
// require_once('S_include_acces.php'); // Pas nécessaire si non-admin

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$target_page = 'shopping-cart.php'; // Page de retour
$status_param_name = 'update_status';
$redirect_status = 'error_unknown';
$redirect_message = '';
$error_details = []; // Pour stocker les erreurs spécifiques par item

if (!$db_connection) {
    error_log("update_cart: Erreur connexion BDD.");
    $_SESSION['error_message'] = "Erreur serveur.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['items']) && is_array($_POST['items'])) {

    $session_id = session_id();
    // $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null; // Si gestion users

    $db_connection->beginTransaction();
    $update_successful = true; // Flag global

    try {
        // Préparer les requêtes une seule fois
        $sql_get_stock = "SELECT a.stock, a.nom FROM articles a JOIN cart_items ci ON a.id = ci.product_id WHERE ci.id = :cart_item_id";
        $stmt_get_stock = $db_connection->prepare($sql_get_stock);

        $sql_update_qty = "UPDATE cart_items SET quantity = :new_quantity WHERE id = :cart_item_id AND session_id = :session_id";
        // Ajouter condition user_id si nécessaire
        // if ($user_id) $sql_update_qty .= " AND user_id = :user_id"; else $sql_update_qty .= " AND user_id IS NULL";
        $stmt_update_qty = $db_connection->prepare($sql_update_qty);
        $stmt_update_qty->bindParam(':session_id', $session_id, PDO::PARAM_STR);
        // if ($user_id) $stmt_update_qty->bindParam(':user_id', $user_id, PDO::PARAM_INT);

        foreach ($_POST['items'] as $item_id => $item_data) {
            $cart_item_id = filter_var($item_id, FILTER_VALIDATE_INT);
            $new_quantity = filter_var($item_data['qty'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]); // Quantité minimum 1

            if (!$cart_item_id || !$new_quantity) {
                $error_details[$item_id] = "Données invalides pour cet article.";
                $update_successful = false;
                continue; // Passer à l'item suivant
            }

            // Vérifier le stock disponible pour cet item spécifique
            $stmt_get_stock->bindParam(':cart_item_id', $cart_item_id, PDO::PARAM_INT);
            $stmt_get_stock->execute();
            $product_info = $stmt_get_stock->fetch(PDO::FETCH_ASSOC);

            if (!$product_info) {
                $error_details[$item_id] = "Article non trouvé.";
                $update_successful = false;
                continue;
            }

            $available_stock = (int)$product_info['stock'];
            $product_name = $product_info['nom'];

            if ($new_quantity > $available_stock) {
                // Stock insuffisant
                $error_details[$item_id] = "Stock insuffisant pour '{$product_name}' (demandé: {$new_quantity}, dispo: {$available_stock}). Quantité non mise à jour.";
                $update_successful = false; // Marquer comme erreur partielle
                // On ne met PAS à jour la quantité pour cet item
            } else {
                // Stock OK, mettre à jour la quantité
                $stmt_update_qty->bindParam(':new_quantity', $new_quantity, PDO::PARAM_INT);
                $stmt_update_qty->bindParam(':cart_item_id', $cart_item_id, PDO::PARAM_INT);
                if (!$stmt_update_qty->execute()) {
                     // Erreur SQL lors de la mise à jour de cet item
                     error_log("update_cart: Erreur SQL UPDATE pour cart_item_id {$cart_item_id}. Erreur: " . implode(":", $stmt_update_qty->errorInfo()));
                     $error_details[$item_id] = "Erreur serveur lors de la mise à jour de '{$product_name}'.";
                     $update_successful = false;
                     // On pourrait choisir d'arrêter ici avec un rollback, ou continuer les autres items
                     // break; // Arrêter la boucle si une MàJ échoue
                }
            }
        } // Fin foreach

        // Finaliser la transaction
        if ($update_successful && empty($error_details)) {
            $db_connection->commit();
            $redirect_status = 'success_update';
            $redirect_message = "Panier mis à jour avec succès.";
            $_SESSION['success_message'] = $redirect_message;
        } else {
             // S'il y a eu des erreurs partielles (stock), on commit quand même les MàJ réussies
             // mais on affiche un message d'avertissement avec les détails.
             $db_connection->commit(); // Commit les changements valides
             $redirect_status = 'warning_partial_update';
             $redirect_message = "Panier partiellement mis à jour. Erreurs rencontrées :<br>- " . implode("<br>- ", $error_details);
             $_SESSION['warning_message'] = $redirect_message;
        }

    } catch (PDOException $e) {
        if ($db_connection->inTransaction()) { $db_connection->rollBack(); }
        error_log("update_cart: PDOException. Erreur: " . $e->getMessage());
        $redirect_status = 'error_pdo';
        $redirect_message = "Erreur technique lors de la mise à jour du panier.";
        $_SESSION['error_message'] = $redirect_message;
    }

} else {
    $redirect_status = 'error_invalid_request';
    $redirect_message = "Requête invalide ou données manquantes.";
    $_SESSION['error_message'] = $redirect_message;
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>