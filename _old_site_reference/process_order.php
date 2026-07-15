<?php
session_start();

# 1. Includes et Configuration
require_once('connect_data.php'); // Connexion BDD ($pdo ou $bdd)
require_once('function.php');       // Fonctions utiles (currency, etc.)
// require_once('PHPMailer/PHPMailerAutoload.php');  // A décommenter si vous utilisez PHPMailer

# Website Name et Devise
$website_name = 'Astrani Groupe'; // Nom de votre site

// Configuration
$target_page_success = 'confirmation.php'; // Page de confirmation après la commande
$target_page_error = 'check-out.php'; // Page de retour en cas d'erreur
$status_param_name = 'order_status';
$base_href_path = 'http://group-astrani.com/'; // URL de base de votre site (pour les liens dans les emails)
$admin_email = 'contact@group-astrani.com'; // Adresse email de l'administrateur

// --- Identifiants PayPal (REMPLIR AVEC VOS VALEURS SANDBOX/PRODUCTION) ---
// $paypalClientId = 'VOTRE_CLIENT_ID_PAYPAL';
// $paypalClientSecret = 'VOTRE_CLIENT_SECRET_PAYPAL';
// $paypalBaseUrl = 'https://api-m.sandbox.paypal.com'; // Ou https://api-m.paypal.com

// --- Identifiants CinetPay (REMPLIR AVEC VOS VALEURS) ---
$cinetpayApiKey = '1860862136876a7de5144f3.23223845';
$cinetpaySiteId = '105902091';
$cinetpaySecretKey = '715994622663f0f00deaed9.24718576'; // (Si vous utilisez HMAC)
$cinetpayNotifyUrl = $base_href_path . 'cinetpay_notify.php'; // URL pour la notification CinetPay
$cinetpayReturnUrl = $target_page_success;                 // URL de retour après CinetPay
$cinetpayPlatform = 'PRODUCTION'; // Ou 'PRODUCTION' selon votre environnement
 
// --- Identifiants Stripe (REMPLIR AVEC VOS VALEURS SANDBOX/PRODUCTION) ---
$stripeSecretKey = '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'; // Clé secrète (pour le serveur)
$stripePublishableKey = 'pk_live_51NHUUYBIhM9o55wCtUMPdVanSBlSwpLvw8XDeABqPFjSwD0k7DweDys5nixaLQIdco9AcVe20WE3G9RwPRumEwSc008VEOtAju'; // Clé publique (pour le client/JS)

// Vérification de la connexion à la base de données
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    error_log("process_order: Erreur de connexion à la BDD.");
    $_SESSION['error_message'] = "Une erreur technique est survenue. Veuillez réessayer plus tard.";
    header("Location: {$target_page_error}?{$status_param_name}=error_db");
    exit;
}

# 2. Vérification de la méthode de requête (doit être POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Méthode de requête non autorisée.";
    header("Location: {$target_page_error}?{$status_param_name}=error_method");
    exit;
}

# 3. Récupération et Validation des Données du Formulaire
$errors = [];

// a. Informations de livraison
$billing_name = trim(filter_input(INPUT_POST, 'billing_name', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_prenom = trim(filter_input(INPUT_POST, 'billing_prenom', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_age = trim(filter_input(INPUT_POST, 'billing_age', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_genre = trim(filter_input(INPUT_POST, 'billing_genre', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_email = trim(filter_input(INPUT_POST, 'billing_email', FILTER_VALIDATE_EMAIL)); // Vérification email
$billing_phone = trim(filter_input(INPUT_POST, 'billing_phone', FILTER_SANITIZE_NUMBER_INT));
$billing_pays = trim(filter_input(INPUT_POST, 'billing_pays', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_ville = trim(filter_input(INPUT_POST, 'billing_ville', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_adresse = trim(filter_input(INPUT_POST, 'billing_adresse', FILTER_SANITIZE_SPECIAL_CHARS));
$billing_code = trim(filter_input(INPUT_POST, 'billing_code', FILTER_SANITIZE_SPECIAL_CHARS));
$terms_agree = filter_input(INPUT_POST, 'terms_agree', FILTER_VALIDATE_BOOLEAN); // Checkbox - Pas utilisé ici
$delivery_point_id = filter_input(INPUT_POST, 'adress_delivery_infos', FILTER_VALIDATE_INT);
$payment_method = trim(filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_SPECIAL_CHARS));
// ... (Valider les données du formulaire) ...
if (empty($delivery_point_id) || $delivery_point_id <= 0) {
    $errors[] = "Veuillez sélectionner une option de livraison valide.";
}

//Validation des champs (similaire check-out.php)
if (empty($billing_name)) { $errors[] = "Le nom est obligatoire."; }
if (empty($billing_prenom)) { $errors[] = "Le prénom est obligatoire."; }
if (empty($billing_email) || $billing_email === false) { $errors[] = "L'adresse email est invalide."; }
if (empty($billing_phone)) { $errors[] = "Le numéro de téléphone est obligatoire."; }
if (empty($billing_pays)) { $errors[] = "Le pays est obligatoire."; }
if (empty($billing_ville)) { $errors[] = "La ville est obligatoire."; }
if (empty($billing_adresse)) { $errors[] = "L'adresse est obligatoire."; }
if (empty($delivery_point_id) &&  !in_array($payment_method, ['livraison', 'mobile', 'paypal', 'cb'])) {
     $errors[] = "Moyen de livraison requise";
 }
if (empty($payment_method) || !in_array($payment_method, ['livraison', 'mobile', 'paypal', 'cb', 'stripe'])) {
    $errors[] = "La méthode de paiement est invalide.";
}
if (empty($terms_agree)) {
    $errors[] = "Veuillez accepter les conditions d'utilisation";
}
// Créer un tableau à partir des informations
$shipping_address = [
    'billing_name' => $billing_name,
    'billing_prenom' => $billing_prenom,
    'billing_age' => $billing_age,
    'billing_genre' => $billing_genre,
    'billing_email' => $billing_email,
    'billing_phone' => $billing_phone,
    'billing_pays' => $billing_pays,
    'billing_ville' => $billing_ville,
    'billing_adresse' => $billing_adresse,
    'billing_code' => $billing_code
];
//Encodage pour stockage BDD
$shipping_address_string = json_encode($shipping_address);

# 4. Vérification du Panier (on refait TOUT côté serveur pour la sécurité !)
$cart_items = [];
$cart_subtotal = 0.0;
$cart_total_weight = 0.0; // !! Important d'initialiser le poids !!
$session_id = session_id();

try {
    //A. Charger les informations du panier
    $sql_cart = "SELECT
                    ci.id AS cart_item_id, ci.quantity, ci.selected_size, ci.selected_color,
                    a.id AS product_id, a.nom AS product_name, a.prix, a.prix_solde, a.stock, a.poids -- Récupérer le poids de chaque article
                 FROM cart_items ci
                 JOIN articles a ON ci.product_id = a.id
                 WHERE ci.session_id = :session_id";
    $stmt_cart = $db_connection->prepare($sql_cart);
    $stmt_cart->bindParam(':session_id', $session_id, PDO::PARAM_STR);
    $stmt_cart->execute();
    $cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cart_items)) {
        $errors[] = "Votre panier est vide.";
    } else {
        foreach ($cart_items as $item) {
            $unit_price = ($item['prix_solde'] !== null && $item['prix_solde'] > 0) ? $item['prix_solde'] : $item['prix'];
            $cart_subtotal += $item['quantity'] * $unit_price;
             // Ajouter le poids total pour cet article
            $cart_total_weight += $item['quantity'] * $item['poids'];

            // Vérification du stock (comme avant)
            // if ($item['quantity'] > $item['stock']) {
            //     $errors[] = "Stock insuffisant pour l'article '{$item['product_name']}'.";
            // }
        }
    }

} catch (PDOException $e) {
    // Erreur PDO
    $redirect_status = 'error_query';
    throw new Exception("Error " .  $e -> getMessage());
}

// Récupérer et Valider l'Option de Livraison Sélectionnée
$shipping_cost_selected = 0; // Initialiser
$selected_delivery_option_details = null; // Pour stocker les détails si besoin

if (empty($errors) && $delivery_point_id) { // Continuer seulement si pas d'erreur et ID livraison fourni
    try {
        $sql_delivery = "SELECT id, name, shipping_cost FROM delivery_points
                         WHERE id = :delivery_id
                           AND is_active = 1
                           AND :total_weight BETWEEN min_weight AND max_weight"; // Vérifier si le poids est dans la plage

        $stmt_delivery = $db_connection->prepare($sql_delivery);
        $stmt_delivery->bindParam(':delivery_id', $delivery_point_id, PDO::PARAM_INT);
        $stmt_delivery->bindParam(':total_weight', $cart_total_weight, PDO::PARAM_STR); // PDO traite float comme str
        $stmt_delivery->execute();
        $selected_delivery_option_details = $stmt_delivery->fetch(PDO::FETCH_ASSOC);

        if ($selected_delivery_option_details) {
            $shipping_cost_selected = (float)$selected_delivery_option_details['shipping_cost'];
        } else {
            // L'option sélectionnée n'est pas valide pour ce poids ou cet ID
            $errors[] = "L'option de livraison sélectionnée n'est pas valide pour le poids de votre panier ("
                      . number_format($cart_total_weight, 2, ',', ' ') . " kg). Veuillez retourner au panier et choisir une autre option.";
            // Optionnel : Retirer l'option invalide de la session si vous l'y aviez stockée
            // unset($_SESSION['delivery_point_id']);
        }
    } catch (PDOException $e) {
        error_log("process_order: Erreur récupération frais livraison: " . $e->getMessage());
        $errors[] = "Erreur lors de la vérification des frais de livraison.";
    }
} elseif (empty($errors)) {
     $errors[] = "Option de livraison non sélectionnée ou invalide."; // Si $delivery_point_id était vide
}

# 5. Validation du code promo et application de la réduction
//Initialisation
$discount_amount = 0.0;
$promo_code = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null; // Code promo (depuis session)

//Si pas vide code promo et qu'il y a un code dans la super global session
if (empty($errors) && !empty($promo_code)) {
    try {
            // Refaire la validation du code promo
            $sql_promo = "SELECT * FROM promo_codes WHERE code = :code AND is_active = 1 AND (expiry_date IS NULL OR expiry_date >= CURDATE()) AND (min_cart_value IS NULL OR min_cart_value <= :cart_subtotal)";
            $stmt_promo = $db_connection->prepare($sql_promo);
            $stmt_promo->bindParam(':code', $promo_code, PDO::PARAM_STR);
            $stmt_promo->bindParam(':cart_subtotal', $cart_subtotal, PDO::PARAM_STR); // Utiliser le sous-total recalculé
            $stmt_promo->execute();
           $code_data = $stmt_promo->fetch(PDO::FETCH_ASSOC);

           if ($code_data) {
               if ($code_data['type'] === 'percentage') { $discount_amount = $cart_subtotal * ($code_data['value'] / 100.0); }
               elseif ($code_data['type'] === 'fixed') { $discount_amount = min((float)$code_data['value'], $cart_subtotal); }
           } else {
                // Le code en session n'est plus valide
                 $_SESSION['warning_message'] = "Le code promo précédemment appliqué ('" . htmlspecialchars($promo_code) . "') n'est plus valide.";
                 unset($_SESSION['promo_code']); unset($_SESSION['discount_amount']); $promo_code = null;
           }
    } catch (PDOException $e) {
        echo "Code non valide";
    }
}


// Calcul final SEULEMENT si pas d'erreurs
$order_total = 0;
if (empty($errors)) {
    $order_total = $cart_subtotal - $discount_amount + $shipping_cost_selected;
    // S'assurer que le total n'est pas négatif
    $order_total = max(0, $order_total);
}

# 7. Insertion des données dans les tables "orders" et "order_items"
// Exécuter dans la transaction
// --- Initialiser les variables pour la BDD et la redirection ---
$order_id = null;
$payment_status = 'pending'; // Statut par défaut
$payment_details_for_db = null; // Détails spécifiques au paiement pour la BDD
$redirect_url = null; // URL de redirection si paiement externe
$final_success_message = "Votre commande a été enregistrée et est en cours de traitement."; // Message par défaut

try {

    // *** Début de la TRANSACTION BDD (très important) ***
    $db_connection->beginTransaction();

    // A. Créer un enregistrement dans la table "orders"
    $sql_insert_order = "INSERT INTO orders (session_id, billing_name, billing_prenom, billing_email, billing_phone, shipping_address, delivery_point_id, payment_method, order_subtotal, order_discount, shipping_cost, order_total, promo_code)
                        VALUES (:session_id, :billing_name, :billing_prenom, :billing_email, :billing_phone, :shipping_address, :delivery_point_id, :payment_method, :order_subtotal, :order_discount, :shipping_cost, :order_total, :promo_code)";
    $stmt_insert_order = $db_connection->prepare($sql_insert_order);

    //Définir la valeur  '' dans le cas contraire, la session ne fonctionne pas correctement.
    // if (isset($_SESSION['id'])){ 
    //     $stmt_insert_order->bindValue(':user_id', $_SESSION['id'], PDO::PARAM_INT);
    // } else{
    //     $stmt_insert_order->bindValue(':user_id', null, PDO::PARAM_STR);
    // }
    $stmt_insert_order->bindParam(':session_id', $session_id, PDO::PARAM_STR);

    // On récupere aussi la totalité des infos liées à une adresses
    $stmt_insert_order->bindParam(':billing_name', $billing_name, PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':billing_prenom', $billing_prenom, PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':billing_email', $billing_email, PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':billing_phone', $billing_phone, PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':shipping_address', $shipping_address_string, PDO::PARAM_STR);
    // On utilise le code postale
    $stmt_insert_order->bindParam(':delivery_point_id', $delivery_point_id, PDO::PARAM_INT);
    //Ici on affiche et on sécurise que l'une des choix de paiment est séléctionée. Si aucune n'est séléctionée il y aura un message d'erreur en js
    $stmt_insert_order->bindParam(':payment_method', $_POST["payment_method"], PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':order_subtotal', $cart_subtotal, PDO::PARAM_STR); // Le montant du coup
    $stmt_insert_order->bindParam(':order_discount', $discount_amount, PDO::PARAM_STR);
    $stmt_insert_order->bindParam(':shipping_cost', $shipping_cost_selected, PDO::PARAM_STR); // Le frais de port
    $stmt_insert_order->bindParam(':order_total', $order_total, PDO::PARAM_STR); //Montant total de la commande

    //Gestion du code
    if (isset($_SESSION['promo_code'])){
        $stmt_insert_order->bindParam(':promo_code', $promo_code, PDO::PARAM_STR);
    }else{
        $stmt_insert_order->bindValue(':promo_code', null, PDO::PARAM_STR);
    }

    // Exécuter la requête
    if ($stmt_insert_order ->execute()) {
        //Si la requête passe alors on envoie dans la table session la commandeID
        $order_id = $db_connection->lastInsertId(); // Stocker order_id dans la session
        $redirect_status = 'success';
        $redirect_message = "Votre commande a été enregistrée avec succès !";
    } else { 
        error_log("process_order: insert new order en BDD failed ");
        throw new PDOException("Le fichier n'a pas été crée !");
        //Si le test est concluant, on balance un message de réussite.
    }

    // *** DÉBUT : LOGIQUE SPÉCIFIQUE AU PAIEMENT ***
    if ($payment_method === 'livraison') {
        // Paiement à la livraison : Commande est considérée comme "confirmée" mais "non payée"
        $payment_status = 'pending_cod'; // Statut spécifique pour COD
        $payment_details_for_db = 'Paiement à la livraison sélectionné.';
        $final_success_message = "Votre commande (N°{$order_id}) a été enregistrée. Vous paierez à la livraison.";

    } elseif ($payment_method === 'paypal') {
        // ** INTÉGRATION PAYPAL (SIMPLIFIÉE - REQUIERT ADAPTATION RÉELLE) **
        $payment_status = 'pending_paypal'; // En attente de retour PayPal
        $payment_details_for_db = 'Redirection vers PayPal initiée.';

        // 1. Créer une commande PayPal via l'API
        // Nécessite une librairie comme `paypal/rest-api-sdk-php` ou des appels cURL
        // Exemple très simplifié (à adapter avec la vraie API)
        // Build the URL to redirect the customer to on PayPal
        $createOrderUrl = "https://api-m.sandbox.paypal.com/v2/checkout/orders";
        //Il faut utiliser le Client Id comme username, et le Client Secret comme password. pour l'autorisation
        $clientId = $paypalClientId; // Use your actual credentials
        $clientSecret = $paypalClientSecret;
        $ch = curl_init();

            //On setup les options pour l'API
            $postData = array(
                'intent' => 'CAPTURE', // Directement capturer le paiement
                'purchase_units' => array(
                        0 => array(
                            'amount' => array(
                                'currency_code' => $paypalCurrency, // Ex: 'EUR'
                                'value' => number_format($order_total, 2, '.', ''), // Format attendu par PayPal
                            ),
                            'description' => 'Commande #' . $order_id . ' sur ' . $website_name,
                            'custom_id' => $order_id // IMPORTANT: Lier à votre ID de commande
                        )
                ),
                'application_context' => array(
                    'brand_name' => $website_name,
                    'cancel_url' => $base_href_path . 'confirmation.php?order_id=' . $order_id, // Url d'erreur
                    'return_url' => $base_href_path . 'cancel.php?order_id=' . $order_id, // Url de succes
                    'user_action' => 'PAY_NOW' // Bouton sur la page PayPal
                )
            );
        //Ajout des en-têtes
        curl_setopt($ch, CURLOPT_URL, $createOrderUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($postData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Basic " . base64_encode($clientId . ":" . $clientSecret)
        ));
        $response_paypal = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code >= 200 && $http_code < 300) {
            $paypal_order_data = json_decode($response_paypal, true);
            if (isset($paypal_order_data['id']) && isset($paypal_order_data['links'])) {
                // Trouver le lien d'approbation
                $approval_link = null;
                foreach ($paypal_order_data['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        $approval_link = $link['href'];
                        break;
                    }
                }

                if ($approval_link) {
                    // Stocker l'ID de commande PayPal pour vérification future
                    $sql_update_paypal = "UPDATE orders SET payment_details = :paypal_order_id WHERE id = :order_id";
                    $stmt_update_paypal = $db_connection->prepare($sql_update_paypal);
                    $stmt_update_paypal->bindParam(':paypal_order_id', $paypal_order_data['id'], PDO::PARAM_STR);
                    $stmt_update_paypal->bindParam(':order_id', $order_id, PDO::PARAM_INT);
                    $stmt_update_paypal->execute();

                    // Définir l'URL de redirection vers PayPal
                    $redirect_url = $approval_link;
                } else { throw new Exception("Impossible de trouver le lien d'approbation PayPal."); }
            } else { throw new Exception("Réponse invalide de l'API PayPal (création commande)."); }
        } else {
            error_log("Erreur API PayPal (création commande): " . $response_paypal);
            throw new Exception("Erreur lors de la communication avec PayPal.");
        }
    } elseif ($payment_method === 'mobile') {
        // 1. Préparer les données pour CinetPay
        $payment_status = 'pending_cinetpay'; // Statut initial
        $payment_details_for_db = 'Redirection vers CinetPay initiée.';

        $transaction_id = "ASTRANI_" . $order_id . "_" . time(); // ID de transaction unique (IMPORTANT)
        $cinetpay_amount = round($order_total); // Montant (vérifiez si CinetPay attend des entiers ou des décimaux)
        $cinetpay_currency = 'EUR'; // ou la devise de votre site.

        $_SESSION['cinetpay_data'] = [
            'order_id' => $order_id,
            'order_total' => $order_total,
            'cinetpayCurrency' => $cinetpay_currency,
            'customer_name' => $billing_name,
            'customer_surname' => $billing_prenom,
            'customer_email' => $billing_email,
            'customer_phone_number' => $billing_phone,
            'customer_address' => $billing_adresse,
            'customer_city' => $billing_ville,
            'customer_country' => $billing_pays,
            'cinetpayApiKey' => $cinetpayApiKey,
            'cinetpaySiteId' => $cinetpaySiteId, 
            'cinetpayNotifyUrl' => $cinetpayNotifyUrl,
            'cinetpayPlatform' => $cinetpayPlatform,
            'website_name' => $website_name,
        ];

        // Redirection vers la page intermédiaire
        header("Location: cinetpay_redirect.php");
        exit;
    } elseif ($payment_method === 'stripe') {
        // ** INTÉGRATION STRIPE **
        $payment_status = 'pending_stripe';
        $payment_details_for_db = 'Paiement Stripe en attente.';

        require_once 'vendor/autoload.php';
        \Stripe\Stripe::setApiKey($stripeSecretKey);

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'XOF', // Devise à utiliser
                    'product_data' => [
                        'name' => 'Chez Astrani - Commande #' . $order_id,
                    ],
                    'unit_amount' => intval($order_total * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'http://localhost/AstraniVente/confirmation.php?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost/AstraniVente/cancel.php',
        ]);
        $session_id = $session->id;
        $stripe_public_key = $stripePublishableKey;

        // Mettre à jour la commande avec l'ID PaymentIntent
        $sql_update_stripe = "UPDATE orders SET payment_details = :payment_details WHERE id = :order_id";
        $stmt_update_stripe = $db_connection->prepare($sql_update_stripe);
        $stmt_update_stripe->bindParam(':payment_details', $payment_details_for_db, PDO::PARAM_STR);
        $stmt_update_stripe->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt_update_stripe->execute();

        // Affichage direct du JS de redirection (aucun <body> requis)
        echo '<script src="https://js.stripe.com/v3/"></script>';
        echo '<script>
            var stripe = Stripe("' . $stripe_public_key . '");
            stripe.redirectToCheckout({ sessionId: "' . $session_id . '" });
        </script>';
        exit;
    }

    // *** FIN : LOGIQUE SPÉCIFIQUE AU PAIEMENT ***

    // B. Mettre à jour le statut final de la commande et les détails du paiement
    $sql_update_final = "UPDATE orders SET order_status = :status, payment_details = :details WHERE id = :order_id";
    $stmt_update_final = $db_connection->prepare($sql_update_final);
    $stmt_update_final->bindParam(':status', $payment_status, PDO::PARAM_STR);
    $stmt_update_final->bindParam(':details', $payment_details_for_db, PDO::PARAM_STR);
    $stmt_update_final->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_update_final->execute();
    
    // Si PAS de redirection externe (paiement à la livraison ou mobile simple)
    if ($redirect_url === null) {

        // C. Enregistrer chaque article dans "order_items" (comme avant)
         $sql_insert_item = "INSERT INTO order_items (order_id, product_id, quantity, item_price, item_size, item_color) VALUES (:order_id, :product_id, :quantity, :item_price, :item_size, :item_color)";
         $stmt_insert_item = $db_connection->prepare($sql_insert_item);

           foreach ($cart_items as $item) {
            $price_command_moment = ($item['prix_solde'] !== null && $item['prix_solde'] > 0) ? $item['prix_solde'] : $item['prix'];
             $stmt_insert_item->bindParam(':order_id', $order_id, PDO::PARAM_INT);
             $stmt_insert_item->bindParam(':product_id', $item['product_id'], PDO::PARAM_INT);
             $stmt_insert_item->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
             $stmt_insert_item->bindParam(':item_price', $price_command_moment, PDO::PARAM_STR); // Prix au moment de la commande
             $stmt_insert_item->bindParam(':item_size', $item['selected_size'], PDO::PARAM_STR);
             $stmt_insert_item->bindParam(':item_color', $item['selected_color'], PDO::PARAM_STR);
              if (!$stmt_insert_item->execute()) throw new PDOException("Erreur enregistrement article commande.");
          }

        // D. Décrémenter le stock (comme avant)
        // $sql_update_stock = "UPDATE articles SET stock = stock - :quantity WHERE id = :product_id";
        // $stmt_update_stock = $db_connection->prepare($sql_update_stock);
        // foreach ($cart_items as $item) {
        //     $stmt_update_stock->bindParam(':product_id', $item['product_id'], PDO::PARAM_INT);
        //     $stmt_update_stock->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
        //     if (!$stmt_update_stock->execute() || $stmt_update_stock->rowCount() == 0) {
        //         // Si rowCount = 0, soit l'ID n'existe pas, soit le stock était déjà insuffisant (double sécurité)
        //         throw new PDOException("Erreur mise à jour stock pour article ID {$item['product_id']}.");
        //     }
        // }

        // E. Vider le panier (comme avant)
        $sql_delete_cart = "DELETE FROM cart_items WHERE session_id = :session_id";
        $stmt_delete_cart = $db_connection->prepare($sql_delete_cart);
        $stmt_delete_cart->bindParam(':session_id', $session_id, PDO::PARAM_STR);
        $stmt_delete_cart->execute();

        // Validation finale de la transaction (pour livraison ou mobile simple)
        $db_connection->commit();
        $_SESSION['order_id'] = $order_id; // Passer l'ID à la page de confirmation
        $_SESSION['success_message'] = $final_success_message;
        header("Location: {$target_page_success}?order_id={$order_id}");
        exit;

    } else {
         // Si $redirect_url est défini (PayPal ou CinetPay)
         // La transaction est commitée pour l'instant (la commande est créée en attente)
         // Le statut sera mis à jour par la page de retour (paypal_success.php) ou le webhook (CinetPay)
        $db_connection->commit();
        $_SESSION['order_id'] = $order_id; // Garder l'ID pour la page de retour
        header("Location: " . $redirect_url); // Rediriger vers la passerelle de paiement
        exit;
    }

# 9 - Fermeture de la transaction.  Dans le cas présent nous utiliserons un catch. Dans le script si tout va bien nous allons utiliser un commit
// Gestion des erreurs avec message de redirection.
} catch (Exception $e) {
    //Si le try ne fonctionne pas, renvoie un message d'erreur et on redirige avec les infos utiles
    $redirect_status = 'error_generic';
    $redirect_message = "Une erreur est survenue lors du traitement de votre commande. Veuillez réessayer.";
    $_SESSION['error_message'] = $redirect_message . " (Erreur technique: " . $e->getMessage() . ")";  //Plus de detail. A enlever en PROD!
    error_log("process_order.php: Exception: " . $e->getMessage()); //Log de l'erreur! 
    header("Location: check-out.php?order_status=error_generic"); // Redirection vers la page avec l'erreur
    exit;
}

?>