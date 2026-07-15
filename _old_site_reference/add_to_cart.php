<?php
session_start();
include('function.php');

// 1. Includes et Connexion BDD
require_once('connect_data.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$target_page = 'product.php';
$status_param_name = 'cart_status';
$redirect_status = 'error_unknown';
$redirect_message = 'Une erreur inconnue est survenue.';
$product_id_for_redirect = null;

if (!$db_connection) {
    error_log("add_to_cart: Erreur connexion BDD.");
    $_SESSION['error_message'] = "Erreur serveur: Impossible de traiter votre demande.";
    header("Location: index.php?{$status_param_name}=error_db");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {

    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $selected_size = isset($_POST['selected_size']) ? trim(filter_input(INPUT_POST, 'selected_size', FILTER_SANITIZE_SPECIAL_CHARS)) : null;
    $selected_color = isset($_POST['selected_color']) ? trim(filter_input(INPUT_POST, 'selected_color', FILTER_SANITIZE_SPECIAL_CHARS)) : null;

    if (empty($selected_size)) $selected_size = null;
    if (empty($selected_color)) $selected_color = null;

    $product_id_for_redirect = $product_id;

    if (!$product_id) {
        $redirect_status = 'error_invalid_product';
        $redirect_message = "L'identifiant du produit est invalide.";
    } elseif (!$quantity) {
        $redirect_status = 'error_invalid_quantity';
        $redirect_message = "La quantité doit être d'au moins 1.";
    } else {
        $session_id = session_id();
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

        $db_connection->beginTransaction();

        try {
            // Vérifier l'existence du produit (mais plus le stock)
            $sql_check_product = "SELECT nom FROM articles WHERE id = :product_id";
            $stmt_check_product = $db_connection->prepare($sql_check_product);
            $stmt_check_product->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_check_product->execute();
            $product_data = $stmt_check_product->fetch(PDO::FETCH_ASSOC);

            if (!$product_data) {
                throw new Exception("Produit non trouvé dans la base de données.", 404);
            }

            $product_name = $product_data['nom'];

            // Vérifier si l'article (avec les mêmes options) est déjà dans le panier
            $sql_check_cart = "SELECT id, quantity FROM cart_items
                               WHERE session_id = :session_id
                                 AND product_id = :product_id
                                 AND (selected_size = :size OR (selected_size IS NULL AND :size IS NULL))
                                 AND (selected_color = :color OR (selected_color IS NULL AND :color IS NULL))";
            if ($user_id) {
                $sql_check_cart .= " AND user_id = :user_id";
            } else {
                $sql_check_cart .= " AND user_id IS NULL";
            }
            $sql_check_cart .= " LIMIT 1";

            $stmt_check_cart = $db_connection->prepare($sql_check_cart);
            $stmt_check_cart->bindParam(':session_id', $session_id, PDO::PARAM_STR);
            $stmt_check_cart->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $stmt_check_cart->bindParam(':size', $selected_size, PDO::PARAM_STR);
            $stmt_check_cart->bindParam(':color', $selected_color, PDO::PARAM_STR);
            if ($user_id) {
                $stmt_check_cart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            }
            $stmt_check_cart->execute();
            $existing_cart_item = $stmt_check_cart->fetch(PDO::FETCH_ASSOC);

            if ($existing_cart_item) {
                // --- UPDATE Quantity (ajoute la quantité demandée à l'existante) ---
                $new_quantity = $existing_cart_item['quantity'] + $quantity;
                $sql_update = "UPDATE cart_items SET quantity = :new_quantity WHERE id = :cart_item_id";
                $stmt_update = $db_connection->prepare($sql_update);
                $stmt_update->bindParam(':new_quantity', $new_quantity, PDO::PARAM_INT);
                $stmt_update->bindParam(':cart_item_id', $existing_cart_item['id'], PDO::PARAM_INT);
                $stmt_update->execute();
            } else {
                // --- INSERT New Item ---
                $sql_insert = "INSERT INTO cart_items
                               (session_id, user_id, product_id, selected_size, selected_color, quantity, added_at)
                               VALUES
                               (:session_id, :user_id, :product_id, :size, :color, :quantity, NOW())";
                $stmt_insert = $db_connection->prepare($sql_insert);
                $stmt_insert->bindParam(':session_id', $session_id, PDO::PARAM_STR);
                $stmt_insert->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                $stmt_insert->bindParam(':product_id', $product_id, PDO::PARAM_INT);
                $stmt_insert->bindParam(':size', $selected_size, PDO::PARAM_STR);
                $stmt_insert->bindParam(':color', $selected_color, PDO::PARAM_STR);
                $stmt_insert->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $stmt_insert->execute();
            }

            $db_connection->commit();
            $redirect_status = 'success_added';
            $redirect_message = "{$quantity} x '{$product_name}' ajouté(s) au panier !";
            $_SESSION['success_message'] = $redirect_message;
            updateCartItemCountInSession($db_connection, $session_id, $user_id);

        } catch (PDOException $e) {
            if ($db_connection->inTransaction()) {
                $db_connection->rollBack();
            }
            $redirect_status = 'error_pdo';
            $redirect_message = "Une erreur technique est survenue lors de l'ajout au panier.";
            error_log("add_to_cart: PDOException pour produit ID {$product_id}. Erreur: " . $e->getMessage());
            $_SESSION['error_message'] = $redirect_message;

        } catch (Exception $e) {
            if ($db_connection->inTransaction()) {
                $db_connection->rollBack();
            }
            $redirect_status = 'error_generic';
            $redirect_message = $e->getMessage();
            http_response_code($e->getCode() == 404 ? 404 : 500);
            $_SESSION['error_message'] = $redirect_message;
        }
    }

} else {
    $redirect_status = 'error_invalid_request';
    $redirect_message = "Requête invalide ou données manquantes.";
}

if (!empty($redirect_message)) {
    if (isset($_SESSION['success_message'])) { unset($_SESSION['error_message']); unset($_SESSION['warning_message']); }
    elseif (isset($_SESSION['warning_message'])) { unset($_SESSION['success_message']); unset($_SESSION['error_message']); }
    elseif (isset($_SESSION['error_message'])) { unset($_SESSION['success_message']); unset($_SESSION['warning_message']); }
    else {
        $_SESSION['error_message'] = $redirect_message;
    }
}

$redirect_url = $target_page;
if ($product_id_for_redirect) {
    $redirect_url .= "?product=" . $product_id_for_redirect;
    $redirect_url .= "&" . $status_param_name . "=" . urlencode($redirect_status);
} else {
    $redirect_url .= "?" . $status_param_name . "=" . urlencode($redirect_status);
}

header("Location: " . $redirect_url);
exit;

?>