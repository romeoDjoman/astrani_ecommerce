<?php
// /apply_promo.php (même dossier que shopping-cart.php)
session_start();
require_once('connect_data.php');
require_once('function.php'); // Pas nécessaire

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$target_page = 'shopping-cart.php';
$status_param_name = 'promo_status';

if (!$db_connection) { /* ... gestion erreur db ... */ $_SESSION['error_message'] = "Erreur serveur."; header("Location: {$target_page}?{$status_param_name}=error_db"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $promo_code = trim(strtoupper($_POST['code'])); // Mettre en majuscule pour comparaison insensible à la casse si besoin

    if (empty($promo_code)) {
        $_SESSION['error_message'] = "Veuillez saisir un code promo.";
        header("Location: {$target_page}?{$status_param_name}=error_empty");
        exit;
    }

    try {
        // --- Logique de Vérification du Code Promo ---
        // Hypothèse: Vous avez une table 'promo_codes' avec colonnes:
        // id, code (UNIQUE, VARCHAR), type ('percentage' ou 'fixed'), value (DECIMAL),
        // min_cart_value (DECIMAL, NULL), expiry_date (DATE, NULL), is_active (TINYINT)

        $sql = "SELECT * FROM promo_codes
                WHERE code = :code
                  AND is_active = 1
                  AND (expiry_date IS NULL OR expiry_date >= CURDATE())";
        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':code', $promo_code, PDO::PARAM_STR);
        $stmt->execute();
        $code_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($code_data) {
            // Code trouvé et actif ! Maintenant, vérifier les conditions (ex: montant min)

            // Recalculer le sous-total actuel du panier (nécessaire pour vérifier min_cart_value)
             $current_session_id = session_id();
             $sql_subtotal = "SELECT SUM(ci.quantity * (CASE WHEN a.prix_solde IS NOT NULL AND a.prix_solde > 0 AND a.prix_solde < a.prix THEN a.prix_solde ELSE a.prix END)) as subtotal
                              FROM cart_items ci JOIN articles a ON ci.product_id = a.id
                              WHERE ci.session_id = :session_id AND ci.user_id IS NULL"; // Adapter si users
             $stmt_subtotal = $db_connection->prepare($sql_subtotal);
             $stmt_subtotal->bindParam(':session_id', $current_session_id, PDO::PARAM_STR);
             $stmt_subtotal->execute();
             $current_subtotal = $stmt_subtotal->fetchColumn();
             $current_subtotal = $current_subtotal ? (float)$current_subtotal : 0.0;


            // Vérifier montant minimum panier
            if ($code_data['min_cart_value'] !== null && $current_subtotal < $code_data['min_cart_value']) {
                 $_SESSION['error_message'] = "Le code promo '{$promo_code}' nécessite un montant minimum de panier de " . formatPrice($code_data['min_cart_value']) . ". Votre sous-total est de " . formatPrice($current_subtotal) . ".";
                 header("Location: {$target_page}?{$status_param_name}=error_min_value");
                 exit;
            }

            // Calculer le montant de la réduction
            $discount = 0.0;
            if ($code_data['type'] === 'percentage') {
                $discount = $current_subtotal * ($code_data['value'] / 100.0);
            } elseif ($code_data['type'] === 'fixed') {
                $discount = (float)$code_data['value'];
                // S'assurer que la réduction fixe ne dépasse pas le sous-total
                $discount = min($discount, $current_subtotal);
            }

            // Stocker en session
            $_SESSION['promo_code'] = $promo_code;
            $_SESSION['discount_amount'] = $discount;
            $_SESSION['success_message'] = "Code promo '{$promo_code}' appliqué avec succès ! Réduction de " . formatPrice($discount) . ".";
            header("Location: {$target_page}?{$status_param_name}=success");
            exit;

        } else {
            // Code invalide ou expiré
            $_SESSION['error_message'] = "Le code promo '{$promo_code}' est invalide ou a expiré.";
            unset($_SESSION['promo_code']); // Retirer ancien code si présent
            unset($_SESSION['discount_amount']);
            header("Location: {$target_page}?{$status_param_name}=error_invalid");
            exit;
        }

    } catch (PDOException $e) {
        error_log("apply_promo: PDOException. Code: {$promo_code}. Erreur: " . $e->getMessage());
        $_SESSION['error_message'] = "Erreur technique lors de la vérification du code promo.";
        header("Location: {$target_page}?{$status_param_name}=error_pdo");
        exit;
    }

} else {
    $_SESSION['error_message'] = "Requête invalide.";
    header("Location: {$target_page}?{$status_param_name}=error_request");
    exit;
}

// Fonction de formatage (copiée de la page panier pour autonomie)
if (!function_exists('formatPrice')) {
    function formatPrice($price, $currencySymbol = '€') {
        return number_format($price ?? 0, 2, ',', ' ') . ' ' . $currencySymbol;
    }
}

?>