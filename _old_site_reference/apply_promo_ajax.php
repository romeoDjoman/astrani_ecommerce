<?php
session_start();
header('Content-Type: application/json'); // Important : Indique que la réponse est en JSON

require_once('connect_data.php');
// require_once('S_include_acces.php'); // Pas nécessaire pour appliquer code promo

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$response = ['success' => false, 'message' => 'Erreur inconnue.']; // Structure de base

if (!$db_connection) {
    $response['message'] = "Erreur serveur : Impossible de se connecter à la base de données.";
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $promo_code = trim(strtoupper($_POST['code']));

    if (empty($promo_code)) {
        $response['message'] = "Veuillez saisir un code promo.";
        echo json_encode($response);
        exit;
    }

    try {
        // Vérifier le code promo (similaire à apply_promo.php)
        $sql = "SELECT * FROM promo_codes
                WHERE code = :code
                  AND is_active = 1
                  AND (expiry_date IS NULL OR expiry_date >= CURDATE())";
        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':code', $promo_code, PDO::PARAM_STR);
        $stmt->execute();
        $code_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($code_data) {
            // Code trouvé et actif ! Recalculer le sous-total du panier
            $session_id = session_id();
            $sql_subtotal = "SELECT SUM(ci.quantity * (CASE WHEN a.prix_solde IS NOT NULL AND a.prix_solde > 0 THEN a.prix_solde ELSE a.prix END)) as subtotal
                             FROM cart_items ci JOIN articles a ON ci.product_id = a.id
                             WHERE ci.session_id = :session_id AND ci.user_id IS NULL";
            $stmt_subtotal = $db_connection->prepare($sql_subtotal);
            $stmt_subtotal->bindParam(':session_id', $session_id, PDO::PARAM_STR);
            $stmt_subtotal->execute();
            $current_subtotal = $stmt_subtotal->fetchColumn();
            $current_subtotal = $current_subtotal ? (float)$current_subtotal : 0.0;

            // Vérifier le montant minimum du panier
            if ($code_data['min_cart_value'] !== null && $current_subtotal < $code_data['min_cart_value']) {
                 $response['message'] = "Le code promo nécessite un montant minimum de panier de " . formatPrice($code_data['min_cart_value']) . ". Votre sous-total est de " . formatPrice($current_subtotal) . ".";
                 echo json_encode($response);
                 exit;
            }

            // Calculer la réduction
            $discount = 0.0;
            if ($code_data['type'] === 'percentage') {
                $discount = $current_subtotal * ($code_data['value'] / 100.0);
            } elseif ($code_data['type'] === 'fixed') {
                $discount = min((float)$code_data['value'], $current_subtotal); // Max = subtotal
            }

            // Stocker en session
            $_SESSION['promo_code'] = $promo_code;
            $_SESSION['discount_amount'] = $discount;

            // Préparer la réponse JSON
            $response['success'] = true;
            $response['message'] = "Code promo appliqué !";
            $response['subtotal'] = formatPrice($current_subtotal);
            $response['discount'] = formatPrice($discount);
            $grand_total = $current_subtotal - $discount;
            $response['grand_total'] = formatPrice($grand_total);
            echo json_encode($response);
            exit;

        } else {
            $response['message'] = "Code promo invalide ou expiré.";
            unset($_SESSION['promo_code']);
            unset($_SESSION['discount_amount']);
            echo json_encode($response);
            exit;
        }

    } catch (PDOException $e) {
        error_log("apply_promo_ajax: PDOException. Code: {$promo_code}. Erreur: " . $e->getMessage());
        $response['message'] = "Erreur technique lors de la vérification du code promo.";
        echo json_encode($response);
        exit;
    }

} else {
    $response['message'] = "Requête invalide.";
    echo json_encode($response);
    exit;
}

// Fonction de formatage (copiée de la page panier pour autonomie)
if (!function_exists('formatPrice')) {
    function formatPrice($price, $currencySymbol = '€') {
        return number_format($price ?? 0, 2, ',', ' ') . ' ' . $currencySymbol;
    }
}
?>