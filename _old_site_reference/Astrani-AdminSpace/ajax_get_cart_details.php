<?php
session_start(); // Peut être utile si vous avez besoin de vérifier l'accès admin ici aussi

// 1. Includes et Connexion BDD
require_once('../connect_data.php'); // Définit $pdo ou $bdd

// 2. Sécurité : Vérifier si l'utilisateur admin est connecté
// Décommentez et assurez-vous que S_include_acces.php fonctionne
require_once('S_include_acces.php');
// 3. Utiliser la connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration Images ---
// !! IMPORTANT: Doit correspondre exactement à celui utilisé dans admin_carts.php !!
$image_base_path = 'img/articles/';
$default_image_url = 'img/default-product.png'; // Chemin relatif depuis la racine du site ou admin
$devise_symbole = 'FCFA'; // Symbole monétaire
// --- Fin Configuration ---


// 4. Définir le type de contenu retourné (HTML)
header('Content-Type: text/html; charset=utf-8');

// 5. Récupérer et Valider le session_id
$session_id = filter_input(INPUT_GET, 'session_id', FILTER_SANITIZE_SPECIAL_CHARS); // Ou INPUT_POST si utilisé

if (!$db_connection) {
    http_response_code(500); // Erreur serveur
    echo '<div class="alert alert-danger">Erreur de connexion à la base de données.</div>';
    exit;
}
if (empty($session_id)) {
     http_response_code(400); // Mauvaise requête
     echo '<div class="alert alert-warning">ID de session manquant ou invalide.</div>';
     exit;
}

// 6. Récupération des Items du Panier
$cart_items = [];
$error_msg = '';
$total_cart_value = 0; // Calculer la valeur totale pour affichage

try {
    // Jointure pour obtenir les détails de l'article et l'image principale
    $sql = "SELECT
                ci.id AS cart_item_id, ci.quantity, ci.selected_size, ci.selected_color,
                a.id AS product_id, a.nom AS product_name, a.prix AS product_price, a.prix_solde,
                ap.filename AS image_filename
            FROM cart_items ci
            JOIN articles a ON ci.product_id = a.id
            LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
            WHERE ci.session_id = :session_id
              AND ci.user_id IS NULL -- S'assurer qu'on ne prend que les paniers invités
            ORDER BY ci.added_at ASC"; // Ou par nom de produit: a.nom ASC

    $stmt = $db_connection->prepare($sql);
    $stmt->bindParam(':session_id', $session_id, PDO::PARAM_STR);
    $stmt->execute();
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Erreur AJAX get cart details pour session {$session_id}: " . $e->getMessage());
    $error_msg = "Erreur lors de la récupération des détails du panier.";
}

// --- 7. Génération du HTML pour la Modale ---
if (!empty($error_msg)) {
    http_response_code(500); // Erreur serveur
    echo '<div class="alert alert-danger">' . htmlspecialchars($error_msg) . '</div>';
} elseif (empty($cart_items)) {
    echo '<p class="text-center text-muted">Ce panier est vide.</p>';
} else {
    // Construire une table HTML
    echo '<table class="table table-condensed table-striped">'; // table-condensed pour moins d'espace
    echo '<thead><tr><th></th><th>Produit</th><th>Options</th><th class="text-center">Qté</th><th class="text-right">Prix Unitaire</th><th class="text-right">Sous-Total</th></tr></thead>';
    echo '<tbody>';

    foreach ($cart_items as $item) {
        // Déterminer l'image
        $item_img_url = $default_image_url;
        if (!empty($item['image_filename'])) {
            $potential_path = $image_base_path . $item['image_filename'];
             $server_path_to_check = __DIR__ . '/' . $image_base_path . $item['image_filename']; // Ajuster si nécessaire
             if (file_exists($server_path_to_check)) {
                $item_img_url = htmlspecialchars($potential_path);
             }
        }

        // Déterminer le prix unitaire et calculer sous-total
        $unit_price = $item['product_price'];
        if ($item['prix_solde'] !== null && $item['prix_solde'] > 0 && $item['prix_solde'] < $item['product_price']) {
            $unit_price = $item['prix_solde'];
        }
        $sub_total = $item['quantity'] * $unit_price;
        $total_cart_value += $sub_total; // Ajouter au total général

        $unit_price_formatted = number_format($unit_price, 2, ',', ' ') . ' ' . $devise_symbole;
        $sub_total_formatted = number_format($sub_total, 2, ',', ' ') . ' ' . $devise_symbole;

        // Construire la chaîne d'options
        $options_str = '';
        if (!empty($item['selected_size'])) $options_str .= 'Taille: ' . htmlspecialchars($item['selected_size']);
        if (!empty($item['selected_color'])) $options_str .= (!empty($options_str) ? '<br>' : '') . 'Couleur: ' . htmlspecialchars($item['selected_color']);
        if (empty($options_str)) $options_str = '-';

        echo '<tr>';
        echo '<td><img src="' . $item_img_url . '" alt="" class="img-responsive" style="max-height: 40px; max-width: 40px;"></td>'; // Utiliser classe img-responsive
        echo '<td>' . htmlspecialchars($item['product_name']) . '</td>';
        echo '<td><small>' . $options_str . '</small></td>';
        echo '<td class="text-center">' . $item['quantity'] . '</td>';
        echo '<td class="text-right">' . $unit_price_formatted . '</td>';
        echo '<td class="text-right"><strong>' . $sub_total_formatted . '</strong></td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '<tfoot>';
    echo '<tr>';
    echo '<td colspan="5" class="text-right"><strong>Total Estimé :</strong></td>';
    echo '<td class="text-right"><strong>' . number_format($total_cart_value, 2, ',', ' ') . ' ' . $devise_symbole . '</strong></td>';
    echo '</tr>';
    echo '</tfoot>';
    echo '</table>';

}

exit; // Terminer le script
?>