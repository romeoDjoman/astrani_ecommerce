<?php
// /remove_from_cart.php (même dossier que shopping-cart.php)
session_start();
header('Content-Type: application/json'); // Réponse AJAX JSON

require_once('connect_data.php');
// require_once('S_include_acces.php'); // Sécurité ? Peut-être pas nécessaire ici

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if (!$db_connection) {
    $response['message'] = 'Erreur connexion BDD.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_item_id'])) {
    $cart_item_id = filter_input(INPUT_POST, 'cart_item_id', FILTER_VALIDATE_INT);
    $session_id = session_id();
    // $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    if ($cart_item_id) {
        try {
            $sql = "DELETE FROM cart_items WHERE id = :item_id AND session_id = :session_id";
             // Ajouter user_id si nécessaire
             // if ($user_id) $sql .= " AND user_id = :user_id"; else $sql .= " AND user_id IS NULL";

            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':item_id', $cart_item_id, PDO::PARAM_INT);
            $stmt->bindParam(':session_id', $session_id, PDO::PARAM_STR);
             // if ($user_id) $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                if ($stmt->rowCount() > 0) {
                    $response['success'] = true;
                    $response['message'] = 'Article retiré du panier.';
                    // Optionnel: Recalculer et mettre à jour le compte en session
                    // updateCartItemCountInSession($db_connection, $session_id, $user_id);
                    // $response['new_count'] = $_SESSION['cart_item_count'];
                } else {
                    $response['message'] = 'Article non trouvé dans votre panier ou déjà supprimé.';
                }
            } else {
                 $response['message'] = 'Erreur SQL lors de la suppression.';
                 error_log("remove_from_cart: Erreur SQL DELETE ID {$cart_item_id}: " . implode(":", $stmt->errorInfo()));
            }
        } catch (PDOException $e) {
            $response['message'] = 'Erreur BDD lors de la suppression.';
            error_log("remove_from_cart: PDOException ID {$cart_item_id}: " . $e->getMessage());
        }
    } else {
        $response['message'] = 'ID article invalide.';
    }
} else {
     $response['message'] = 'Requête invalide.';
}

echo json_encode($response);
exit;
?>