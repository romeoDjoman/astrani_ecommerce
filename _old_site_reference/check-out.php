<?php
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

// 1. Includes et Configuration
require_once('connect_data.php'); // Connexion BDD ($pdo ou $bdd)
require_once('function.php');       // Fonctions utiles

$success_msg = '';
$error_msg = '';
$warning_msg = '';

if (isset($_SESSION['success_message'])) {
    $success_msg = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Important: supprimer après lecture
}
if (isset($_SESSION['error_message'])) {
    $error_msg = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
 if (isset($_SESSION['warning_message'])) {
    $warning_msg = $_SESSION['warning_message'];
    unset($_SESSION['warning_message']);
}

// --- Configuration Globale ---
$is_page = 'checkout';
$image_base_path = 'Astrani-AdminSpace/img/articles/'; // ADAPTER !!
$default_image_url = 'img/default-product.png'; // ADAPTER !!

// Connexion BDD (vérification)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur: Impossible de se connecter à la base de données."); }

// --- Récupération des adresses de livraison ---
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    // Récupérer l'adresse de livraison de l'user
    $delivery_address = [];
    try {
        $stmt_get_address = $db_connection->prepare("SELECT address, city, country, phone FROM address_delivery_customers WHERE user_id = ? AND is_default = 1 LIMIT 1");
        $stmt_get_address->execute([$user_id]);
        $delivery_address = $stmt_get_address->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error_db_cart = "Erreur lors de la récupération de l'adresse de livraison: " . $e->getMessage();
    }
}

// --- Gestion du Panier ---
$cart_items = [];
$cart_subtotal_value = 0.0;
$cart_total_weight = 0.0;
$devise_symbole = '€'; // Rendre dynamique si multi-devise
$error_db_cart = '';
// 1. Avant le bindParam, assigner l'ID de session à une variable
$session_identifier = session_id();

// --- Vérification du shipping id ---
if (!isset($_SESSION['delivery_point_id']) AND !isset($_POST['delivery_point_id'])) {
    $_SESSION['errorMessage'] = 'PANIER VIDE.';
    header("location:shopping-cart.php");
    exit();
} elseif (isset($_POST['delivery_point_id'])) {
    # code...
    $_SESSION['delivery_point_id'] = htmlspecialchars($_POST['delivery_point_id']);
} 


try {
    // Récupérer les items du panier pour la session courante
    $sql_cart = "SELECT
                    ci.id AS cart_item_id, ci.quantity, ci.selected_size, ci.selected_color,
                    a.id AS product_id, a.nom AS product_name, a.prix AS product_price, a.prix_solde, a.poids,
                    ap.filename AS image_filename
                 FROM cart_items ci
                 JOIN articles a ON ci.product_id = a.id
                 LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
                 WHERE ci.session_id = :session_id
                 ORDER BY ci.added_at DESC";

    $stmt_cart = $db_connection->prepare($sql_cart);
    $stmt_cart->bindParam(':session_id', $session_identifier, PDO::PARAM_STR);
    $stmt_cart->execute();
    $cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);

    // Calculer poids et sous-total du panier
    foreach ($cart_items as $item) {
        $unit_price = ($item['prix_solde'] !== null && $item['prix_solde'] > 0) ? $item['prix_solde'] : $item['product_price'];
        $cart_subtotal_value += $item['quantity'] * $unit_price;
        $cart_total_weight += $item['quantity'] * $item['poids'];
    }

    $totalShipping = 0; // Initialiser à 0
    $sqlCheck = "SELECT id, name, shipping_cost FROM delivery_points
                        WHERE id = :delivery_id
                        AND is_active = 1
                        AND :total_weight BETWEEN min_weight AND max_weight"; // Vérifier si le poids est dans la plage

    $resultat = $db_connection->prepare($sqlCheck);
    $resultat->bindParam(':delivery_id', $_SESSION['delivery_point_id'], PDO::PARAM_INT);
    $resultat->bindParam(':total_weight', $cart_total_weight, PDO::PARAM_STR); // PDO traite float comme str
    $resultat->execute();
    $optionsInfos = $resultat->fetch(PDO::FETCH_ASSOC);

    if ($optionsInfos) {
        $totalShipping = (float)$optionsInfos['shipping_cost'];
    } else {
        // L'option sélectionnée n'est pas valide pour ce poids ou cet ID
        $errors[] = "L'option de livraison sélectionnée n'est pas valide pour le poids de votre panier ("
                    . number_format($cart_total_weight, 2, ',', ' ') . " kg). Veuillez retourner au panier et choisir une autre option.";
        // Optionnel : Retirer l'option invalide de la session si vous l'y aviez stockée
        // unset($_SESSION['delivery_point_id']);
    }

} catch (PDOException $e) {
    error_log("Erreur BDD page paiement panier session " . session_id() . ": " . $e->getMessage());
    $error_db_cart = "Erreur lors du chargement de votre panier.";
}

// --- Code Promo (Simulation) ---
$promo_code_applied = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null;
$discount_amount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0.0;

// --- Calcul du Total Final ---
$grand_total = $cart_subtotal_value - $discount_amount + $totalShipping; //On peut mettre ici le code du code Promo en même temps car le code est très similaire

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Astrani</title>
    <!-- <link href="css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- <link href="css/font-awesome.min.css" rel="stylesheet"> -->
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >
    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="icon" href="img/favicon.ico" type="image/png">

    <style> 
        @font-face {
            font-family: 'TAN Mon Chéri';
            src: url("fonts/DFVN_TAN_MON_CHERI.otf");
            src: url("fonts/DFVN_TAN_MON_CHERI.otf") format("opentype"),
                url("fonts/DFVN_TAN_MON_CHERI.ttf") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        <?PHP  if ($_SESSION['police']=="Tan Mon Chéri") { ?>
            h1, h2, h3, h4, h5, h6 {
                font-family: 'TAN Mon Chéri', sans-serif !important;
            }

            p, li, span, ol, td{
                font-family: 'Times New Roman', sans-serif !important;
            }
        <?PHP } ?>

        <?PHP  if ($_SESSION['police']!="Tan Mon Chéri") { ?>
            h1, h2, h3, h4, h5, h6, a {
                font-family: <?PHP echo$_SESSION['police']; ?> !important;
            }

            p, li, span, ol, td{
                font-family: 'Times New Roman', sans-serif !important;
            }
        <?PHP } ?>
        a{
            color: #D4AF37 !important;
            text-decoration: none !important;
            background-color: transparent !important;
        } 

        .btn-primary {
            color: #000 !important;
            background-color: #D4AF37 !important;
            border-color: #D4AF37 !important;
            border-radius: 0 !important;
        } 
        .checkout-form label { font-weight: 600; }
        .shipping-methods label { margin-left: 5px; } /* Espacement label radio */
        .cart-summary ul { list-style: none; padding: 0; }
        .cart-summary li { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .cart-summary li strong { color: #333; } /* Emphasis total */
        .cart-summary li.total { font-size: 1.2em; font-weight: bold; }
        .cart-summary .promo-code-form { margin-top: 20px; }
        .cart-summary .promo-code-form .form-control { display: inline-block; width: auto; } /* Formulaire inline */
    </style>

    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); // Passer l'objet connexion ?>

    <!-- Header -->
    <?php require_once('header.php'); ?>

    <!-- Breadcrumb -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="./index.php"><i class="fa fa-home"></i> Accueil</a>
                        <span>Paiement</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Section -->
    <section class="checkout-section spad">
        <div class="container">
            <!-- Message d'erreur BDD -->
            <?php if ($error_db_cart): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error_db_cart); ?></div>
            <?php endif; ?>

            <!-- Section pour la suppression des catégories (gardée de l'original, pourrait être dans la modale catégorie) -->
            <?php 
            // AFFICHAGE HTML des messages (doit être dans le corps de la page)
            if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($warning_msg)): ?>
                <div class="alert alert-warning alert-dismissible in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo $warning_msg; ?>
                </div>
            <?php endif; ?>
            <?php // --- Fin Affichage des messages --- ?>

            <form method="post" action="process_order.php" class="checkout-form" id="checkoutForm">
                <div class="row">
                    <!-- Détails de la Commande -->
                    <div class="col-lg-7">
                        <h4>Détails de la Commande</h4>
                        <p>Veuillez renseigner vos informations de livraison</p>
                        <?php if (isset($user_id) && !empty($delivery_address)): ?>
                            <div class="alert alert-info">
                                <p>Utiliser l'adresse de livraison enregistrée :</p>
                                <p><?php echo htmlspecialchars($delivery_address['address']); ?>, <?php echo htmlspecialchars($delivery_address['city']); ?>, <?php echo htmlspecialchars($delivery_address['country']); ?> (<?php echo htmlspecialchars($delivery_address['phone'] ?? 'N/A'); ?>)</p>
                                <button type="button" class="btn btn-primary" id="useExistingAddressBtn">Utiliser cette adresse</button>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <!-- Coordonnées (Pré-remplir si connecté) -->
                            <div class="col-md-6 mb-3">
                                <label for="billing_name">Nom *</label>
                                <input type="text" class="form-control" id="billing_name" name="billing_name" required value="<?php echo htmlspecialchars($delivery_address['lastname'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_prenom">Prénom *</label>
                                <input type="text" class="form-control" id="billing_prenom" name="billing_prenom" required value="<?php echo htmlspecialchars($delivery_address['firstname'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_age">Date de naissance </label>
                                <input type="date" class="form-control" id="billing_age" name="billing_age" value="Néan" >
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_genre">Genre </label>
                                <select class="form-control" id="billing_genre" name="billing_genre">
                                    <option value="Néan">Sélectionnez</option>
                                    <option value="homme">Homme</option>
                                    <option value="femme">Femme</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_email">Adresse Email *</label>
                                <input type="email" class="form-control" id="billing_email" name="billing_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_phone">Téléphone *</label>
                                <input type="tel" class="form-control" id="billing_phone" name="billing_phone" required value="<?php echo htmlspecialchars($delivery_address['phone'] ?? ''); ?>">
                            </div>
                            <!-- Adresse -->
                            <div class="col-md-12 mb-3">
                                <label for="billing_pays">Pays *</label>
                                <input type="text" class="form-control" id="billing_pays" name="billing_pays" required value="<?php echo htmlspecialchars($delivery_address['country'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="billing_ville">Ville *</label>
                                <input type="text" class="form-control" id="billing_ville" name="billing_ville" required value="<?php echo htmlspecialchars($delivery_address['city'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="billing_adresse">Adresse *</label>
                                <input type="text" class="form-control" id="billing_adresse" name="billing_adresse" placeholder="Ex: Abidjan, Cocody Angré..." required value="<?php echo htmlspecialchars($delivery_address['address'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="billing_code">Code Postal</label>
                                <input type="text" class="form-control" id="billing_code" name="billing_code" placeholder="Optionnel">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="terms_agree" name="terms_agree" required>
                                    <label class="form-check-label" for="terms_agree">J'accepte les conditions générales d'utilisations ( <a href="static_page.php?page=cgu">CGU</a> ) *</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="alert alert-info mt-3" style="padding: 15px">
                                    <i class="fa fa-lock mr-2"></i> Vos informations sont sécurisées.
                                </div>
                            </div>
                            <!-- Valeur masquer for shipping -->
                            <input type="hidden" name="adress_delivery_infos" value="<?PHP echo$_SESSION['delivery_point_id']; ?>" >
                        </div>
                    </div>

                    <!-- Récapitulatif Commande et Paiement -->
                    <div class="col-lg-5">
                        <div class="card cart-summary">
                            <div class="card-body">
                                <h4 class="card-title">Récapitulatif de la Commande</h4>
                                <ul class="list-unstyled" id="cartSummaryList">
                                    <?php foreach ($cart_items as $item):
                                        $item_img_url = $default_image_url;
                                        if (!empty($item['image_filename'])) {
                                            $item_img_url = $image_base_path . htmlspecialchars($item['image_filename']);
                                        }
                                        $unit_price = ($item['prix_solde'] !== null && $item['prix_solde'] > 0) ? $item['prix_solde'] : $item['product_price'];
                                        $item_total = $item['quantity'] * $unit_price;
                                    ?>
                                        <li>
                                            <img src="<?php echo $item_img_url; ?>" alt="Image" style="max-width: 60px; margin-right: 10px;">
                                            <?php echo htmlspecialchars($item['product_name']); ?> x <?php echo $item['quantity']; ?>
                                            <span><?php echo convertAndFormatPrice($item_total); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                    <li class="subtotal">Sous-total <span id="subtotalDisplay"><?php echo convertAndFormatPrice($cart_subtotal_value); ?></span></li>
                                    <li class="discount text-success">Réduction (<?php echo htmlspecialchars($promo_code_applied ?? ''); ?>) <span id="discountDisplay">- <?php echo convertAndFormatPrice($discount_amount); ?></span></li>
                                    <li class="shipping">Frais de livraison <span id="shippingCostDisplay"><?php echo convertAndFormatPrice($totalShipping); ?></span></li>
                                    <li class="total">Total <strong><span id="grandTotalDisplay"><?php echo convertAndFormatPrice($grand_total); ?></span></strong></li>
                                </ul>

                                <!-- Code Promo -->
                                <div class="promo-code-form">
                                    <label for="promo_code">Code Promo:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="promo_code" name="promo_code" placeholder="Entrez votre code" value="<?php echo htmlspecialchars($promo_code_applied ?? ''); ?>">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button" id="applyPromoBtn" style="height: 40px">Appliquer</button>
                                        </span>
                                    </div>
                                    <div id="promoFeedback" class="mt-2 small text-danger" style="display:none;"></div>
                                </div>

                                <!-- Options de Paiement (Exemples simplifiés) -->
                                <h4 class="mt-4">Paiement</h4>
                                <div class="payment-methods">
                                    <!-- <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="payment_method" value="livraison" required> Paiement à la livraison (Abidjan uniquement)
                                        </label>
                                    </div> -->
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="payment_method" value="mobile" required> Paiement par carte et mobile </label>
                                    </div>
                                    <!--<div class="form-check">-->
                                    <!--    <label class="form-check-label">-->
                                    <!--        <input type="radio" class="form-check-input" name="payment_method" value="stripe" required> Paiement par carte-->
                                    <!--    </label>-->
                                    <!--</div>-->

                                    <!--  <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="payment_method" value="paypal" required> PayPal <img src="img/paypal.png" alt="Paypal" style="height: 20px; vertical-align: middle;">
                                        </label>
                                    </div> -->
                                    <!-- Ajout possible d'autres options de paiement -->
                                </div>

                                <!-- Bouton Final -->
                                <button type="submit" class="btn btn-success btn-block proceed-btn mt-4">
                                    <i class="fa fa-check-circle"></i> Passer la Commande
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- Checkout Section End -->

     <!-- WhatSapp button -->
    <a href="https://wa.me/<?PHP echo$WhatsappNumber = getFirstNumberAndRemovePlus($_SESSION['ASTRANI-contact']); ?>" class="whatsapp_link"><i class="fab fa-whatsapp" style="color: #fff; font-weight: bold;" ></i></a>

     <!-- SERVER BACK -->
    <?php // INCLUDE('S_server_back.php'); // Pas utile ici a priori ?>

    <!-- Footer -->
    <?php require_once('footer.php'); ?>

    <!-- JS Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <?php 
        // Valeur num
        $csv_converter_numeric = getNumericValueFromFormattedPrice($cart_subtotal_value); // Fonction à créer pour convertir le prix formaté en valeur numérique
        $da_converter_numeric = getNumericValueFromFormattedPrice($discount_amount);
        $ts_converter_numeric = getNumericValueFromFormattedPrice($totalShipping);

        // Devis Recuperation
        $devise_symbole_and_price = convertAndFormatPrice($cart_subtotal_value);
        $devise_symbole = getCurrencySymbolFromFormattedPrice($devise_symbole_and_price); // S'assurer que le symbole est sécurisé pour JS
    ?>;

    <script>
        $(document).ready(function() {

            // Gestion de l'affichage du champ "Numéro de téléphone" pour le paiement mobile
            //$('input[name="payment_method"]').on('change', function() {
            //    if ($(this).val() === 'mobile') {
            //        $('#mobile_number').show().prop('required', true);
            //    } else {
            //        $('#mobile_number').hide().prop('required', false);
            //    }
            //});

            // Validation des champs du formulaire avant la soumission (exemple simple)
            $('#checkoutForm').on('submit', function(e) {
                if (!this.checkValidity()) { // Utiliser la validation native HTML5
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires.');
                    // Optionnel: afficher les champs invalides
                    $(this).addClass('was-validated'); // Pour l'affichage des feedback d'erreur Bootstrap
                } else {
                    // Ajoutez ici d'autres vérifications Javascript si nécessaire
                    // Exemple: check validité CB si vous proposez paiement CB direct

                    // Rediriger vers Paypal (ou autre service de paiement) si sélectionné
                    if ($('input[name="payment_method"]:checked').val() === 'paypal') {
                        // Redirection vers Paypal avec les paramètres appropriés
                        // window.location.href = "lien_vers_paypal.php?total=....&...";
                        alert("Redirection vers PayPal (non implémenté ici)"); // Placeholder pour démo
                        e.preventDefault(); // Annuler l'envoi du formulaire classique
                    }
                    // Sinon laisser le formulaire s'envoyer vers process_order.php
                }
            });

            // --- Gestion Code Promo via AJAX ---
            $('#applyPromoBtn').on('click', function(e) {
                e.preventDefault(); // Empêcher le formulaire de s'envoyer normalement
                var promoCode = $('#promo_code').val().trim().toUpperCase(); // Récupérer et normaliser

                if (!promoCode) {
                    $('#promoFeedback').text('Veuillez saisir un code promo.').show().removeClass('text-success').addClass('text-danger');
                    return;
                }

                $.ajax({
                    url: 'apply_promo_ajax.php', // ** CRÉER CE SCRIPT **
                    type: 'POST',
                    data: { code: promoCode },
                    dataType: 'json', // Attendre une réponse JSON
                    success: function(response) {
                        if (response.success) {
                            // Mettre à jour l'affichage
                            $('#subtotalDisplay').text(response.subtotal);
                            $('#discountDisplay').text('- ' + response.discount);
                            $('#grandTotalDisplay').text(response.grand_total);

                            // Afficher le message de succès
                            $('#promoFeedback').text(response.message).show().removeClass('text-danger').addClass('text-success');

                            // Mettre à jour le code promo affiché (s'il a été changé)
                            $('#promo_code').val(promoCode); // Ou response.code si PHP renvoie le code appliqué
                        } else {
                            // Afficher le message d'erreur
                            $('#promoFeedback').text(response.message).show().removeClass('text-success').addClass('text-danger');
                            // Vider l'affichage de la réduction si le code n'est pas valide
                            $('#discountDisplay').text('- '+formatCurrency(0)); // Remettre à 0
                            $('#grandTotalDisplay').text(formatCurrency(subtotalValue)); // Remettre le sous total
                        }
                    },
                    error: function() {
                        $('#promoFeedback').text('Erreur de communication avec le serveur.').show().removeClass('text-success').addClass('text-danger');
                    },
                    complete: function() {
                        // Vider le champ code promo
                        // $('#promo_code').val('');
                    }
                });
            });

            // Fonction de formatage de devise (en supposant qu'elle n'est pas dans function.php)
            function formatCurrency(value) {
                // Fonction simple, à remplacer par votre fonction `currency()` si possible en JS
                return value.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' }).replace('€', '<?php echo $devise_symbole; ?>');
                // Ou version simple: return value.toFixed(2).replace('.', ',') + ' ' + devise;
            }

            /* Function de gestion pour l'affichage des totaux.
            Nous pouvons faire appel a l'initialisation, le formatage et la gestion de devise au début du chargement
            */
            function  updateAfficheCart (){
                var devise = '<?php echo $devise_symbole; ?>';
                var subtotalValue = <?php echo $csv_converter_numeric; ?>; // Récupérer la valeur PHP de $cart_subtotal_value

                $('#subtotalDisplay').text(formatCurrency(subtotalValue));
                $('#shippingCostDisplay').text(formatCurrency(<?php echo $ts_converter_numeric; ?>));

                var discountAmount=<?php echo $discount_amount; ?>;
                $('#discountDisplay').text(formatCurrency(discountAmount));

                var grandTotal = subtotalValue-discountAmount +<?php echo $ts_converter_numeric; ?>

                $('#grandTotalDisplay').text(formatCurrency(grandTotal));
            }
        });
    </script>
    <!-- Checkout Section End -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Pré-remplir le formulaire avec l'adresse par défaut
            $('#useExistingAddressBtn').click(function() {
                // Copier les valeurs
                $('#billing_name').val("<?php echo htmlspecialchars($delivery_address['lastname'] ?? ''); ?>");
                $('#billing_prenom').val("<?php echo htmlspecialchars($user['firstname'] ?? ''); ?>");
                $('#billing_pays').val("<?php echo htmlspecialchars($delivery_address['country'] ?? ''); ?>");
                $('#billing_ville').val("<?php echo htmlspecialchars($delivery_address['city'] ?? ''); ?>");
                $('#billing_adresse').val("<?php echo htmlspecialchars($delivery_address['address'] ?? ''); ?>");
                $('#billing_phone').val("<?php echo htmlspecialchars($delivery_address['phone'] ?? ''); ?>");

                // Cacher l'alerte
                $(this).closest('.alert').hide(); // Cache l'élément parent .alert
            });
        });
    </script>

    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
</body>
</html>