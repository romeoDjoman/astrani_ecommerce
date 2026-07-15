<?php
session_start();
header('Content-Type: application/json'); // Réponse JSON

require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification accès admin
require_once('../function.php');

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

// Vérifier connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    $response['message'] = "Erreur connexion BDD.";
    echo json_encode($response);
    exit;
}

// Vérifier méthode et données POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['new_status'])) {

    $order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $new_status = trim(filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_SPECIAL_CHARS));

    // Statuts possibles (pour validation) - à synchroniser avec votre page admin
    $possible_statuses = ['pending', 'pending_cod', 'pending_mobile', 'pending_paypal', 'processing', 'shipped', 'completed', 'cancelled', 'refunded'];

    if ($order_id && $order_id > 0 && !empty($new_status) && in_array($new_status, $possible_statuses)) {
        try {
            $db_connection->beginTransaction();

            // 1. Récupérer le statut actuel et les infos (optionnel mais utile pour la logique)
            $stmt_get = $db_connection->prepare("SELECT order_status, order_total FROM orders WHERE id = :order_id");
            $stmt_get->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_get->execute();
            $current_order = $stmt_get->fetch(PDO::FETCH_ASSOC);

            if (!$current_order) {
                 throw new Exception("Commande non trouvée.");
            }

            $current_status = $current_order['order_status'];

            // 2. Mettre à jour le statut
            $sql_update = "UPDATE orders SET order_status = :new_status, updated_at = NOW() WHERE id = :order_id";
            $stmt_update = $db_connection->prepare($sql_update);
            $stmt_update->bindParam(':new_status', $new_status, PDO::PARAM_STR);
            $stmt_update->bindParam(':order_id', $order_id, PDO::PARAM_INT);

            if ($stmt_update->execute()) {
                // 3. Logique additionnelle (optionnel)
                if ($new_status === 'cancelled' && $current_status !== 'cancelled') {
                    // --- Remettre le stock ---
                    // Récupérer les items de la commande annulée
                    $sql_items = "SELECT product_id, quantity FROM order_items WHERE order_id = :order_id";
                    $stmt_items = $db_connection->prepare($sql_items);
                    $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
                    $stmt_items->execute();
                    $items_to_restock = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

                    // Préparer la requête de mise à jour du stock
                    $sql_restock = "UPDATE articles SET stock = stock + :quantity WHERE id = :product_id";
                    $stmt_restock = $db_connection->prepare($sql_restock);

                    foreach ($items_to_restock as $item) {
                         $stmt_restock->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
                         $stmt_restock->bindParam(':product_id', $item['product_id'], PDO::PARAM_INT);
                         if (!$stmt_restock->execute()) {
                              // Gérer l'erreur de remise en stock (log, mais ne pas annuler le changement de statut forcément)
                              error_log("ajax_update_order_status: Erreur remise en stock pour article {$item['product_id']}, commande {$order_id}.");
                         }
                    }
                    $response['message'] = "Commande annulée et stock remis.";
                } elseif ($new_status === 'shipped') {
                     // Envoyer un email de notification d'expédition ?
                     // sendShippingNotificationEmail($order_id, ...);
                     $response['message'] = "Commande marquée comme expédiée.";
                } else {
                    $response['message'] = "Statut mis à jour.";
                }

                $db_connection->commit(); // Valider les changements
                $response['success'] = true;

            } else {
                throw new PDOException("Erreur SQL lors de la mise à jour du statut.");
            }

        } catch (PDOException $e) {
            if ($db_connection->inTransaction()) $db_connection->rollBack();
            error_log("ajax_update_order_status: Erreur PDO: " . $e->getMessage());
            $response['message'] = "Erreur BDD lors de la mise à jour.";
        } catch (Exception $e) {
             if ($db_connection->inTransaction()) $db_connection->rollBack();
             error_log("ajax_update_order_status: Erreur: " . $e->getMessage());
             $response['message'] = $e->getMessage();
        }

    } else {
        $response['message'] = "Données invalides reçues (ID commande ou statut).";
    }
} else {
    $response['message'] = "Requête invalide.";
}

echo json_encode($response);
exit;
?>