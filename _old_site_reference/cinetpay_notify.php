<?php
// cinetpay_notify.php
require_once('connect_data.php'); // Assurez-vous que ce fichier est correct
// --- Identifiants CinetPay ---
$cinetpayApiKey = 'VOTRE_APIKEY_CINETPAY';
$cinetpaySiteId = 'VOTRE_SITEID_CINETPAY';
$cinetpaySecretKey = 'VOTRE_SECRET_KEY_CINETPAY'; // SI HMAC est utilisé

// 1. Vérification de la requête (Méthode POST et présence des paramètres clés)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cpm_trans_id'], $_POST['cpm_site_id'], $_POST['cpm_code'])) {
    // 2. Récupération des données POST
    $transaction_id = $_POST['cpm_trans_id'];
    $site_id = $_POST['cpm_site_id'];
    $cpm_code = $_POST['cpm_code'];
    // (Récupérez les autres données nécessaires ici, par exemple le montant, si vous souhaitez effectuer une double vérification)
     // 3. Sécurité : Vérification HMAC (Si vous utilisez HMAC)
    $data_post = implode('', $_POST);
    $generated_token = hash_hmac('SHA256', $data_post, $cinetpaySecretKey);
    if (isset($_SERVER["HTTP_X_TOKEN"])) {
        $xtoken = $_SERVER["HTTP_X_TOKEN"];
    } else {
        $xtoken = "indisponible";
    }
    // 3. Sécurité : Vérification HMAC (Si vous utilisez HMAC)
    if (hash_equals($xtoken, $generated_token)) {
        //  HMAC valide - OK
    } else {
        error_log("CinetPay notify: HMAC invalide pour transaction_id: " . $transaction_id);
        http_response_code(400); // Bad Request
        echo "HMAC Invalide"; // Réponse obligatoire pour CinetPay
        exit; // Arrêtez l'exécution si HMAC est invalide.
    }

    // 4. Récupération de l'order_id (à partir de transaction_id)
    $sql_get_order = "SELECT id, order_status, payment_details FROM orders WHERE JSON_CONTAINS(payment_details, :transaction_id, '$.transaction_id')";
    $stmt_get_order = $db_connection->prepare($sql_get_order);
    $stmt_get_order->bindValue(':transaction_id', '"' . $transaction_id . '"', PDO::PARAM_STR); // IMPORTANT : ajouter des guillemets
    $stmt_get_order->execute();
    $order_data = $stmt_get_order->fetch(PDO::FETCH_ASSOC);

    if ($order_data) {
        $order_id = $order_data['id'];
        $current_order_status = $order_data['order_status'];
        // 5. Traitement du statut et mise à jour de la commande
        if ($cpm_code == '00') {
            // Paiement réussi
            $new_status = 'paid';
            $payment_details = 'Paiement CinetPay réussi (ID: ' . $transaction_id . ')';
            // 6. (Optionnel) Mettre à jour le stock.  ***SOYEZ EXTRÊMEMENT PRUDENT ICI !***
            // Vous *devez* avoir une logique de vérification de stock, même ici (par exemple, revérifier le stock).

            //On recupere le contenu du panier
            $sql_get_cart = "SELECT product_id, quantity FROM order_items WHERE order_id = :order_id";
            $stmt_get_cart = $db_connection->prepare($sql_get_cart);
            $stmt_get_cart->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_get_cart->execute();
            $cart_items_stock = $stmt_get_cart->fetchAll(PDO::FETCH_ASSOC);
            // D. Décrémenter le stock (comme avant)
            $sql_update_stock = "UPDATE articles SET stock = stock - :quantity WHERE id = :product_id";
            $stmt_update_stock = $db_connection->prepare($sql_update_stock);
            foreach ($cart_items_stock as $item) {
                $stmt_update_stock->bindParam(':product_id', $item['product_id'], PDO::PARAM_INT);
                $stmt_update_stock->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
                if (!$stmt_update_stock->execute() || $stmt_update_stock->rowCount() == 0) {
                    // Si rowCount = 0, soit l'ID n'existe pas, soit le stock était déjà insuffisant (double sécurité)
                    error_log("Erreur mise à jour stock pour article ID {$item['product_id']}.");
                    // Ne pas terminer l'exécution ici, continuez à mettre à jour les autres articles si possible
                }
            }
        } else {
            // Paiement échoué
            $new_status = 'payment_failed';
            $payment_details = 'Paiement CinetPay échoué (Code: ' . $cpm_code . ', Message: ' . $_POST['cpm_message'] . ')';
        }
        // 7. Mettre à jour le statut de la commande
        $sql_update_order = "UPDATE orders SET order_status = :new_status, payment_details = :payment_details WHERE id = :order_id";
        $stmt_update_order = $db_connection->prepare($sql_update_order);
        $stmt_update_order->bindParam(':new_status', $new_status, PDO::PARAM_STR);
        $stmt_update_order->bindParam(':payment_details', $payment_details, PDO::PARAM_STR);
        $stmt_update_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        if (!$stmt_update_order->execute()) {
            error_log("cinetpay_notify.php: Erreur lors de la mise à jour du statut de la commande.");
        }
    } else {
        // Commande non trouvée - Erreur critique !
        error_log("CinetPay notify: Commande non trouvée pour transaction_id: " . $transaction_id);
        http_response_code(400); // Bad Request
        echo "Commande non trouvée";
        exit;
    }
    // 8. Réponse à CinetPay (Toujours renvoyer 200 OK)
    http_response_code(200); // OK
    echo "OK"; // C'est le minimum requis.  Vous pouvez ajouter d'autres informations si nécessaire.
} else {
    // Requête invalide (mauvaise méthode, données manquantes, etc.)
    error_log("CinetPay notify: Requête invalide.");
    http_response_code(400); // Bad Request
    echo "Requête invalide";
}
?>