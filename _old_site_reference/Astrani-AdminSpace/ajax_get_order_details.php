<?php
session_start();
header('Content-Type: text/html; charset=utf-8'); // Réponse HTML

require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification accès admin
require_once('../function.php'); // Pour formatPrice()

$response_html = '<p class="text-danger text-center">Erreur: Impossible de charger les détails.</p>'; // Message par défaut

// Vérifier l'ID de la commande
$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

// Vérifier connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if ($order_id && $db_connection) {
    try {
        // --- Récupérer les infos de la commande ---
        $sql_order = "SELECT * FROM orders WHERE id = :order_id";
        $stmt_order = $db_connection->prepare($sql_order);
        $stmt_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_order->execute();
        $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            // --- Récupérer les articles de la commande ---
            $sql_items = "SELECT
                            oi.quantity, oi.item_price, oi.item_size, oi.item_color,
                            a.nom AS product_name,
                            ap.filename AS image_filename
                        FROM order_items oi
                        JOIN articles a ON oi.product_id = a.id
                        LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
                        WHERE oi.order_id = :order_id";
            $stmt_items = $db_connection->prepare($sql_items);
            $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
            $stmt_items->execute();
            $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

            // --- Construire le HTML de la réponse ---
            $response_html = '<h4>Informations Client</h4>';
            // Décoder l'adresse JSON (si stockée ainsi)
            $addr = json_decode($order['shipping_address'], true);
            if ($addr) {
                 $response_html .= '<p>';
                 $response_html .= '<strong>Nom:</strong> ' . htmlspecialchars($addr['billing_prenom'] ?? $order['billing_prenom']) . ' ' . htmlspecialchars($addr['billing_name'] ?? $order['billing_name']) . '<br>'; // Utiliser les champs directs si json n'existe pas
                 $response_html .= '<strong>Email:</strong> ' . htmlspecialchars($addr['billing_email'] ?? $order['billing_email']) . '<br>';
                 $response_html .= '<strong>Téléphone:</strong> ' . htmlspecialchars($addr['billing_phone'] ?? $order['billing_phone']) . '<br>';
                 $response_html .= '<strong>Adresse:</strong><br>' . htmlspecialchars($addr['billing_adresse']) . '<br>';
                 $response_html .= htmlspecialchars($addr['billing_ville']) . ', ' . htmlspecialchars($addr['billing_pays']) . ' ' . htmlspecialchars($addr['billing_code'] ?? '');
                 $response_html .= '</p>';
            } else {
                 // Afficher depuis les colonnes directes si JSON échoue
                 $response_html .= '<p>';
                 $response_html .= '<strong>Nom:</strong> ' . htmlspecialchars($order['billing_prenom']) . ' ' . htmlspecialchars($order['billing_name']) . '<br>';
                 $response_html .= '<strong>Email:</strong> ' . htmlspecialchars($order['billing_email']) . '<br>';
                 $response_html .= '<strong>Téléphone:</strong> ' . htmlspecialchars($order['billing_phone']);
                  // Ajouter d'autres champs directs si nécessaire...
                  $response_html .= '</p><p><small>(Adresse détaillée non disponible au format JSON)</small></p>';
            }


            $response_html .= '<hr><h4>Articles Commandés</h4>';
            if (!empty($items)) {
                $response_html .= '<ul class="list-unstyled item-list">';
                foreach ($items as $item) {
                    $item_img_url = 'img/default-product.png'; // Image par défaut
                    if (!empty($item['image_filename'])) {
                        // Adapter le chemin si nécessaire pour correspondre à l'URL web
                        $potential_path = '../uploads/articles/' . $item['image_filename'];
                         // Pas de file_exists ici pour la performance, supposer que l'image existe
                         $item_img_url = htmlspecialchars($potential_path);
                    }
                    $response_html .= '<li>';
                    $response_html .= '<img src="' . $item_img_url . '" alt="' . htmlspecialchars($item['product_name']) . '">';
                    $response_html .= '<div class="item-details">';
                    $response_html .= '<strong>' . htmlspecialchars($item['product_name']) . '</strong><br>';
                    $response_html .= '<small>';
                    if ($item['item_size']) $response_html .= 'Taille: ' . htmlspecialchars($item['item_size']) . ' ';
                    if ($item['item_color']) $response_html .= 'Couleur: ' . htmlspecialchars($item['item_color']);
                    $response_html .= '</small><br>';
                    $response_html .= 'Qté: ' . $item['quantity'] . ' x ' . formatPrice($item['item_price'], 'XOF');
                    $response_html .= '</div>';
                    $response_html .= '<span class="item-price">' . formatPrice($item['quantity'] * $item['item_price'], 'XOF') . '</span>';
                    $response_html .= '</li>';
                }
                $response_html .= '</ul>';
            } else {
                $response_html .= '<p>Aucun article trouvé pour cette commande.</p>';
            }

            $response_html .= '<hr><h4>Totaux</h4>';
            $response_html .= '<ul class="list-unstyled cart-summary">'; // Utilisation style du checkout
            $response_html .= '<li>Sous-total <span>' . formatPrice($order['order_subtotal'], 'XOF') . '</span></li>';
            if ($order['order_discount'] > 0) {
                $response_html .= '<li class="text-success">Réduction (' . htmlspecialchars($order['promo_code'] ?? 'Promo') . ') <span>- ' . formatPrice($order['order_discount'], 'XOF') . '</span></li>';
            }
            $response_html .= '<li>Frais de livraison <span>' . formatPrice($order['shipping_cost'], 'XOF') . '</span></li>';
            $response_html .= '<li class="total">Total <strong><span>' . formatPrice($order['order_total'], 'XOF') . '</span></strong></li>';
            $response_html .= '</ul>';

            $response_html .= '<hr><h4>Autres Informations</h4>';
             $response_html .= '<p><strong>Méthode de Paiement:</strong> ' . htmlspecialchars(ucfirst($order['payment_method'])) . '</p>';
             $response_html .= '<p><strong>Statut:</strong> ' . htmlspecialchars(ucfirst(str_replace('_', ' ', $order['order_status']))) . '</p>';
              if (!empty($order['payment_details'])) {
                  $response_html .= '<p><strong>Détails Paiement:</strong> ' . htmlspecialchars($order['payment_details']) . '</p>';
              }


        } else {
            $response_html = '<p class="text-danger text-center">Commande non trouvée.</p>';
        }

    } catch (PDOException $e) {
        error_log("ajax_get_order_details: Erreur PDO: " . $e->getMessage());
        // Ne pas afficher l'erreur détaillée à l'utilisateur
        $response_html = '<p class="text-danger text-center">Erreur lors de la récupération des détails.</p>';
    }
}

echo $response_html; // Afficher le HTML généré
exit;

?>