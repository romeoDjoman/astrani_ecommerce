<?php
session_start();
require_once('connect_data.php'); // $pdo ou $bdd
require_once('function.php');   // Vos fonctions (currency, etc.)

// --- Configuration & Initialisation ---
$is_page = 'cart';
$image_base_path = 'Astrani-AdminSpace/img/articles/'; // !! ADAPTER & SÉCURISER !!
$default_image_url = 'img/default-product.png';
$devise_symbole = '€'; // À rendre dynamique si nécessaire

// Connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur: Connexion BDD impossible."); }

// Identifier le panier (Session)
$current_session_id = session_id();
// $current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null; // Décommentez si users

// --- Récupération des Items du Panier ---
$cart_items = [];
$cart_total_weight = 0.0;
$cart_subtotal_value = 0.0;
$delivery_options = [];
$error_db_cart = '';
$promo_code_applied = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null; // Gérer code promo via session
$discount_amount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0.0;

try {
    // 1. Récupérer les items du panier courant
    $sql_cart = "SELECT
                    ci.id AS cart_item_id, ci.quantity, ci.selected_size, ci.selected_color,
                    a.id AS product_id, a.nom AS product_name, a.prix AS product_price, a.prix_solde, a.poids,
                    ap.filename AS image_filename
                 FROM cart_items ci
                 JOIN articles a ON ci.product_id = a.id
                 LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
                 WHERE ci.session_id = :session_id AND ci.user_id IS NULL -- Adapter si users
                 ORDER BY ci.added_at DESC"; // Ou a.nom ASC

    $stmt_cart = $db_connection->prepare($sql_cart);
    $stmt_cart->bindParam(':session_id', $current_session_id, PDO::PARAM_STR);
    // $stmt_cart->bindParam(':user_id', $current_user_id, PDO::PARAM_INT); // Si users
    $stmt_cart->execute();
    $cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);

    // 2. Calculer le poids total et le sous-total
    foreach ($cart_items as $item) {
        $unit_price = ($item['prix_solde'] !== null && $item['prix_solde'] > 0 && $item['prix_solde'] < $item['product_price'])
                      ? $item['prix_solde']
                      : $item['product_price'];
        $cart_subtotal_value += $item['quantity'] * $unit_price;
        $cart_total_weight += $item['quantity'] * $item['poids'];
    }

    // 3. Récupérer les options de livraison possibles pour le poids total calculé
    if ($cart_total_weight > 0 || !empty($cart_items)) { // Vérifier si poids > 0 ou si panier non vide (pour frais fixes éventuels)
         $sql_delivery = "SELECT id, name, details, shipping_cost
                         FROM delivery_points
                         WHERE is_active = 1 AND :total_weight BETWEEN min_weight AND max_weight
                         ORDER BY sort_order ASC, shipping_cost ASC";
         $stmt_delivery = $db_connection->prepare($sql_delivery);
         $stmt_delivery->bindParam(':total_weight', $cart_total_weight, PDO::PARAM_STR); // PDO traite float comme str
         $stmt_delivery->execute();
         $delivery_options = $stmt_delivery->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    error_log("Erreur BDD page panier session {$current_session_id}: " . $e->getMessage());
    $error_db_cart = "Une erreur est survenue lors du chargement de votre panier.";
}

// Calcul du total final (avec réduction et potentiels frais de port - ajoutés en JS)
$grand_total = $cart_subtotal_value - $discount_amount;


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Bourgeoisie - Votre panier d'achats.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Panier - Bourgeoisie</title>
    <link rel="icon" href="img/favicon.ico" type="image/png">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- CSS Includes -->
    <!-- <link rel="stylesheet" href="css/bootstrap.min.css?vers=1.5" type="text/css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style.css?vers=1.5" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">
    <!-- Styles spécifiques -->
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
        .shopping-cart .cart-table table img { max-height: 80px; border: 1px solid #ebebeb; }
        .shopping-cart .cart-table table .p-name { text-align: left; }
        .shopping-cart .cart-table table .pro-qty { width: 100px; margin: auto; } /* Centrer la quantité */
        .shopping-cart .cart-total span { font-weight: normal; } /* Rendre le prix normal */
        .cart-total strong { color: #e7ab3c; }
        .coupon-form button { height: 46px; /* Aligner hauteur avec input */ }
        /* Style pour feedback quantité */
        .qty-feedback { font-size: 0.9em; color: red; display: none; margin-top: 5px; }
        /* Style pour le select de livraison */
        #delivery_option { display: block; width: 100%; height: 34px; padding: 6px 12px; font-size: 14px; line-height: 1.42857143; color: #555; background-color: #fff; background-image: none; border: 1px solid #ccc; border-radius: 4px; box-shadow: inset 0 1px 1px rgba(0,0,0,.075); transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s; }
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
                    <div class="breadcrumb-text product-more">
                        <a href="./index.php"><i class="fa fa-home"></i> Accueil</a>
                        <span>Panier d'Achat</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shopping Cart Section -->
    <section class="shopping-cart spad">
        <div class="container">

            <?php if (!empty($error_db_cart)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error_db_cart); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success_msg); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Affichage Erreur BDD -->
             <?php if (!empty($error_db_cart)): ?>
                <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error_db_cart); ?></div>
             <?php endif; ?>
             <!-- Affichage Messages Session (Promo, etc.) -->
            <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>


            <?php if (!empty($cart_items)): ?>
            <div class="row">
                <div class="col-lg-12"> 
                    <form id="cartUpdateForm" action="update_cart.php" method="post"> <!-- Formulaire pour mise à jour quantités -->
                        <div class="cart-table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th class="p-name">Produit</th>
                                        <th>Prix Unitaire</th>
                                        <th class="text-center">Quantité</th>
                                        <th class="text-right">Total</th>
                                        <th> </th> <!-- Pour bouton supprimer -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item):
                                        $item_img_url = $default_image_url;
                                        if (!empty($item['image_filename'])) {
                                             $potential_path = $image_base_path . $item['image_filename'];
                                             $server_path_to_check = __DIR__ . '/' . $image_base_path . $item['image_filename'];
                                             if (file_exists($server_path_to_check)) $item_img_url = htmlspecialchars($potential_path);
                                        }
                                        $unit_price = ($item['prix_solde'] !== null && $item['prix_solde'] > 0 && $item['prix_solde'] < $item['product_price']) ? $item['prix_solde'] : $item['product_price'];
                                        $sub_total = $item['quantity'] * $unit_price;
                                    ?>
                                    <tr id="cart-item-<?php echo $item['cart_item_id']; ?>">
                                        <td class="cart-pic">
                                            <a href="product.php?product=<?php echo $item['product_id']; ?>">
                                                <img src="<?php echo $item_img_url; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                            </a>
                                        </td>
                                        <td class="cart-title p-name">
                                            <a href="product.php?product=<?php echo $item['product_id']; ?>">
                                                <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                            </a>
                                            <small>
                                                <?php if (!empty($item['selected_size'])) echo 'Taille: ' . htmlspecialchars($item['selected_size']) . '<br>'; ?>
                                                <?php if (!empty($item['selected_color'])) echo 'Couleur: ' . htmlspecialchars($item['selected_color']); ?>
                                            </small>
                                        </td>
                                        <td class="p-price"><?php echo convertAndFormatPrice($unit_price); ?></td>
                                        <td class="qua-col text-center">
                                            <div class="quantity">
                                                <div class="pro-qty">
                                                     <!-- Input caché pour ID item, Input pour la quantité -->
                                                    <input type="hidden" name="items[<?php echo $item['cart_item_id']; ?>][id]" value="<?php echo $item['cart_item_id']; ?>">
                                                    <input type="number" name="items[<?php echo $item['cart_item_id']; ?>][qty]" value="<?php echo $item['quantity']; ?>" min="1" class="cart-qty-input" data-item-id="<?php echo $item['cart_item_id']; ?>" style="width: 60px; text-align: center;">
                                                </div>
                                                <div class="qty-feedback" id="qty-feedback-<?php echo $item['cart_item_id']; ?>"></div>
                                            </div>
                                        </td>
                                        <td class="total-price text-right" id="subtotal-<?php echo $item['cart_item_id']; ?>">
                                            <?php echo convertAndFormatPrice($sub_total); ?>
                                        </td>
                                        <td class="close-td">
                                            <button type="button" class="btn btn-danger btn-xs remove-item-btn" data-item-id="<?php echo $item['cart_item_id']; ?>" title="Supprimer cet article">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form> <!-- Fin formulaire mise à jour panier -->
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6 col-sm-12">
                    <div class="cart-buttons">
                        <a href="shop.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Continuer les achats</a>
                        <button type="submit" name="update_cart" class="btn btn-info"><i class="fa fa-refresh"></i> Mettre à jour le panier</button>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <!-- Code Promo -->
                    <div class="discount-coupon pull-right">
                        <h6>Code Promo</h6>
                        <form method="post" action="apply_promo.php" class="coupon-form form-inline">
                            <div class="form-group">
                                <input type="text" name="code" class="form-control" placeholder="Saisissez votre code" value="<?php echo htmlspecialchars($promo_code_applied ?? ''); ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Appliquer</button>
                            <?php if ($promo_code_applied): ?>
                                    <a href="remove_promo.php" class="btn btn-link text-danger" title="Retirer le code promo"><i class="fa fa-times"></i></a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                 <!-- Options de Livraison (si nécessaire à ce stade) -->
                <div class="col-lg-6">
                     <div class="shipping-checkout">
                        <h4>Options de Livraison</h4>
                         <form method="post" action="check-out.php" id="checkoutForm"> 
                            <!-- Formulaire final -->
                            <div class="form-group">
                                <label for="delivery_option">Choisissez une option de livraison :</label>
                                <?php if (!empty($delivery_options)): ?>
                                    <select name="delivery_point_id" id="delivery_option" class="form-control" required>
                                        <option value="">-- Sélectionner --</option>
                                        <?php foreach($delivery_options as $option): ?>
                                            <option value="<?php echo $option['id']; ?>" data-cost="<?php echo convertAndFormatPrice($option['shipping_cost']); ?>">
                                                <?php echo htmlspecialchars($option['name']); ?>
                                                <?php if(!empty($option['details'])) echo ' (' . htmlspecialchars(substr($option['details'], 0, 50)) . '...)'; ?>
                                                - <?php echo convertAndFormatPrice($option['shipping_cost']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small>Basé sur un poids total estimé de <?php echo number_format($cart_total_weight, 3, ',', ' '); ?> kg.</small>
                                <?php else: ?>
                                     <p class="text-warning">Aucune option de livraison disponible pour le poids de votre panier (<?php echo number_format($cart_total_weight, 3, ',', ' '); ?> kg) ou votre zone. Veuillez nous contacter.</p>
                                     <!-- Vous pourriez désactiver le bouton checkout ici -->
                                <?php endif; ?>
                            </div>
                             <!-- Champ caché pour stocker les frais de port sélectionnés (mis à jour par JS) -->
                            <input type="hidden" name="shipping_cost_selected" id="shipping_cost_selected" value="0">

                            <div class="mt-4">
                                <a href="shop.php" class="btn btn-link">← Retour Boutique</a>
                            </div>
                         </div>
                </div>

                <!-- Résumé Commande -->
                <div class="col-lg-6">
                    <div class="proceed-checkout">
                        <h4>Résumé du Panier</h4>
                        <ul>
                            <li class="subtotal">Sous-total <span><?php echo convertAndFormatPrice($cart_subtotal_value); ?></span></li>
                            <?php if ($discount_amount > 0): ?>
                                <li class="discount text-success">Réduction (<?php echo htmlspecialchars($promo_code_applied ?? ''); ?>)
                                    <span>- <?php echo convertAndFormatPrice($discount_amount); ?></span>
                                </li>
                            <?php endif; ?>
                            <li class="shipping">Frais de livraison <span id="shippingCostDisplay"><?php echo convertAndFormatPrice(0); // Sera mis à jour par JS ?></span></li>
                            <li class="cart-total">Total <strong id="grandTotalDisplay"><?php echo convertAndFormatPrice($grand_total); // Sera mis à jour par JS ?></strong></li>
                        </ul>
                        <button type="submit" class="btn btn-success btn-lg btn-block proceed-btn" <?php echo empty($delivery_options) ? 'disabled' : ''; ?>>
                           <i class="fa fa-credit-card"></i> Passer à la Caisse
                        </button>
                        </form> <!-- Fin formulaire final -->
                    </div>
                </div>
            </div>

            <?php else: // Si panier vide ?>
            <div class="row">
                <div class="col-lg-12 text-center">
                     <div class="alert alert-info" style="padding: 50px; font-size: 1.2em;">
                         <i class="fa fa-shopping-cart fa-3x" style="margin-bottom: 15px;"></i><br>
                         Votre panier est actuellement vide.
                     </div>
                     <p><a href="shop.php" class="btn btn-primary">Commencer vos achats</a></p>
                </div>
            </div>
            <?php endif; // Fin if (!empty($cart_items)) ?>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

    <!-- Footer -->
    <?php require_once('footer.php'); ?>

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <?php     
    $csv_converter = convertAndFormatPrice($cart_subtotal_value);
    $csv_converter_numeric = getNumericValueFromFormattedPrice($csv_converter);
    $da_converter = convertAndFormatPrice($discount_amount);
    $da_converter_numeric = getNumericValueFromFormattedPrice($da_converter);
    $devise_symbole_and_price = convertAndFormatPrice($cart_subtotal_value);
    $devise_symbole = getCurrencySymbolFromFormattedPrice($devise_symbole_and_price); // S'assurer que le symbole est sécurisé pour JS

    ?>;
    <script>
        $(document).ready(function() {
            // --- Mise à jour dynamique des totaux basée sur la quantité et la livraison ---
            var subtotalValue = <?php echo $csv_converter_numeric; ?>;
            var discountAmount = <?php echo $da_converter_numeric; ?>;
            var devise = '<?php echo $devise_symbole; ?>';

            function formatCurrency(value) {
                // Fonction simple, à remplacer par votre fonction `currency()` si possible en JS
                return value.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' }).replace('€', devise); // Adapter devise EUR
                // Ou version simple: return value.toFixed(2).replace('.', ',') + ' ' + devise;
            }

            function updateTotals() {
                var shippingCost = parseFloat($('#shipping_cost_selected').val()) || 0;
                var grandTotal = subtotalValue - discountAmount + shippingCost;

                $('#shippingCostDisplay').text(formatCurrency(shippingCost));
                $('#grandTotalDisplay').text(formatCurrency(grandTotal));
            }

            // Mise à jour quand l'option de livraison change
            $('#delivery_option').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var cost = parseFloat(selectedOption.data('cost')) || 0;
                $('#shipping_cost_selected').val(cost); // Met à jour l'input caché
                updateTotals(); // Recalcule les totaux affichés
            });

            // Initialiser les totaux au chargement (si une option est pré-sélectionnée ou pour le total initial)
            updateTotals();


            // --- Mise à jour Quantité via Boutons +/- (identique à product.php) ---
            $('.btn-number').click(function(e){
                e.preventDefault();
                var fieldName = $(this).attr('data-field'); // Devrait être 'quantity' implicitement ici
                var type      = $(this).attr('data-type');
                // Cibler l'input associé à CE bouton
                var input = $(this).closest('.pro-qty').find('.cart-qty-input');
                var currentVal = parseInt(input.val());
                // Note: Le max n'est pas directement sur l'input ici, il faudrait le récupérer via AJAX ou data-attr si nécessaire pour vérif stock dynamique

                if (!isNaN(currentVal)) {
                    if(type == 'minus') { if(currentVal > 1) input.val(currentVal - 1); } // Min 1
                    else if(type == 'plus') { input.val(currentVal + 1); }
                } else { input.val(1); }
            });

            // --- Suppression d'un article via AJAX ---
            $('.remove-item-btn').on('click', function() {
                var $button = $(this);
                var itemId = $button.data('item-id');
                var $row = $('#cart-item-' + itemId);

                if (confirm("Êtes-vous sûr de vouloir retirer cet article du panier ?")) {
                    $button.prop('disabled', true).find('i').removeClass('fa-times').addClass('fa-spinner fa-spin');

                    $.ajax({
                        url: 'remove_from_cart.php', // ** CRÉER CE SCRIPT **
                        type: 'POST',
                        data: { cart_item_id: itemId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                // Supprimer la ligne du tableau
                                $row.fadeOut(300, function() { $(this).remove(); });
                                // IMPORTANT: Recalculer les totaux et les options de livraison car le poids a changé !
                                // Le plus simple est de recharger la page après suppression
                                location.reload();
                                // Alternative (plus complexe): mettre à jour subtotal, poids, options livraison, etc. via JS
                            } else {
                                alert("Erreur : " + (response.message || "Impossible de supprimer l'article."));
                                $button.prop('disabled', false).find('i').removeClass('fa-spinner fa-spin').addClass('fa-times');
                            }
                        },
                        error: function() {
                            alert("Erreur de communication serveur.");
                            $button.prop('disabled', false).find('i').removeClass('fa-spinner fa-spin').addClass('fa-times');
                        }
                    });
                }
            });

        });
    </script>

    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
</body>
</html>