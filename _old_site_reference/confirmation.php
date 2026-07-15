<?php
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

# Importation des class
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

# Load Composer's autoloader
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/Exception.php';
require 'PHPMailer/SMTP.php';

require_once('connect_data.php');
require_once('function.php');

// --- Configuration ---
$is_page = 'confirmation';
$image_base_path = 'Astrani-AdminSpace/img/articles/';
$default_image_url = 'img/default-product.png';
$devise_symbole = '€';

// 1. Récupérer l'ID de la commande (depuis URL ou session)
$order_id = null;
if (isset($_GET['order_id']) && filter_var($_GET['order_id'], FILTER_VALIDATE_INT)) {
    $order_id = (int)$_GET['order_id'];
} elseif (isset($_SESSION['order_id'])) {
    $order_id = (int)$_SESSION['order_id'];
    // Optionnel : Vider la session une fois l'ID récupéré pour ne pas le réafficher
    // unset($_SESSION['order_id']);
}

// Vérifier la connexion à la base de données
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection || !$order_id) {
    // Rediriger si pas de BDD ou pas d'ID de commande valide
    header("Location: index.php");
    exit;
}

// 2. Récupération des détails de la commande
$order_details = [];
$order_items = [];
$error_db = '';

try {
    // Infos commande
    $sql_order = "SELECT * FROM orders WHERE id = :order_id";
    $stmt_order = $db_connection->prepare($sql_order);
    $stmt_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_order->execute();
    $order_details = $stmt_order->fetch(PDO::FETCH_ASSOC);

    if (!$order_details) {
        throw new Exception("Commande non trouvée.");
    }

    // Items commande
    $sql_items = "SELECT oi.*, a.nom as product_name, ap.filename as image_filename
                    FROM order_items oi
                    JOIN articles a ON oi.product_id = a.id
                    LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
                    WHERE oi.order_id = :order_id";
    $stmt_items = $db_connection->prepare($sql_items);
    $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_items->execute();
    $order_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("confirmation.php: Erreur PDO {$order_id}: " . $e->getMessage());
    $error_db = "Erreur lors de la récupération des détails.";
} catch (Exception $e) {
     error_log("confirmation.php: Erreur {$order_id}: " . $e->getMessage());
     $error_db = $e->getMessage(); // Afficher l'erreur (ex: "Commande non trouvée")
}


# Envoi de mail de confirmation
require_once('config_smtp.php'); // Charger la configuration SMTP

$mail = new PHPMailer(true);

try {
    // Récupération des détails des produits de la commande
    $details_produits = "<table style='background-color: #f5f5f5; width: 100%; border-collapse: collapse;'><tr style='background: #dadce0; height: 30px;'><th>Produit</th><th>Quantité</th><th>Prix unitaire</th></tr>";
    foreach ($order_items as $item) {
        $details_produits .= "<tr><td>" . htmlspecialchars($item['product_name']) . "</td><td>" . htmlspecialchars($item['quantity']) . "</td><td>" . convertAndFormatPrice($item['item_price']) . "</td></tr>";
    }
    $details_produits .= "</table>";

    // Configuration du serveur SMTP
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_ENCRYPTION;
    $mail->Port = SMTP_PORT;

    // Envoi du mail au client
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress($order_details['billing_email']);
    $mail->isHTML(true);
    $mail->Subject = 'Confirmation de votre commande - Astrani';

    $Message_client = "
    <html>
    <body>
        <h1 style='color: #333;'>Astrani</h1>
        <p>Bonjour " . htmlspecialchars($order_details['billing_prenom']) . " " . htmlspecialchars($order_details['billing_name']) . ",</p>
        <p>Nous vous remercions pour votre commande sur notre boutique en ligne. Voici un récapitulatif de votre commande :</p>
        <h3>Détails de la commande :</h3>
        $details_produits
        <p><strong>Total :</strong> " . convertAndFormatPrice($order_details['order_total']) . "</p>
        <p><strong>Mode de paiement :</strong> " . htmlspecialchars(ucfirst($order_details['payment_method'])) . "</p>
        <p>Votre commande est en cours de traitement. Vous recevrez une notification dès qu'elle sera expédiée.</p>
        <p>Merci de votre confiance et à très bientôt sur <a href='https://Astrani.com'>Astrani</a>.</p>
    </body>
    </html>";
    $mail->Body = $Message_client;
    $mail->send();

    // Envoi du mail à l'administrateur
    $mail->clearAddresses();
    $mail->addAddress(SMTP_ADMIN_EMAIL);
    $mail->Subject = 'Nouvelle commande reçue - Astrani';
    $Message_admin = "
    <html>
    <body>
        <h1 style='color: #333;'>Nouvelle Commande</h1>
        <p>Une nouvelle commande a été passée sur la boutique :</p>
        <h3>Détails de la commande :</h3>
        $details_produits
        <p><strong>Total :</strong> " . convertAndFormatPrice($order_details['order_total']) . "</p>
        <p>Veuillez consulter le tableau de bord pour plus de détails.</p>
    </body>
    </html>";
    $mail->Body = $Message_admin;
    $mail->send();

} catch (Exception $e) {
    error_log("Erreur lors de l'envoi du mail : {$mail->ErrorInfo}");
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Commande - Astrani</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" href="img/favicon.ico" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">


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
        .order-summary-box { border: 1px solid #eee; padding: 20px; margin-bottom: 20px; }
        .order-summary-box h4 { margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;}
        .order-items img { max-width: 60px; margin-right: 15px; }
        .order-items li { list-style: none; padding: 10px 0; border-bottom: 1px dashed #eee; display: flex; align-items: center;}
        .order-items li:last-child { border-bottom: none; }
        .order-items .item-details { flex-grow: 1; }
        .order-items .item-price { font-weight: bold; }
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
                        <span>Confirmation de Commande</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Section -->
    <section class="checkout-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <?php if (isset($_SESSION['success_message'])): ?>
                         <div class="alert alert-success">
                             <i class="fa fa-check-circle fa-3x" style="margin-bottom: 15px;"></i><br>
                             <?php echo htmlspecialchars($_SESSION['success_message']); ?>
                         </div>
                         <?php unset($_SESSION['success_message']); ?>
                    <?php elseif (isset($_SESSION['warning_message'])): ?>
                         <div class="alert alert-warning">
                              <i class="fa fa-exclamation-triangle fa-3x" style="margin-bottom: 15px;"></i><br>
                             <?php echo htmlspecialchars($_SESSION['warning_message']); ?>
                         </div>
                         <?php unset($_SESSION['warning_message']); ?>
                    <?php elseif (isset($_SESSION['error_message'])): ?>
                         <div class="alert alert-danger">
                              <i class="fa fa-times-circle fa-3x" style="margin-bottom: 15px;"></i><br>
                             <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                         </div>
                         <?php unset($_SESSION['error_message']); ?>
                    <?php endif; ?>

                    <?php if (!empty($error_db)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                    <?php elseif ($order_details && $order_items): ?>
                        <h2>Commande N° <?php echo htmlspecialchars($order_id); ?></h2>
                        <p>Merci pour votre confiance ! Voici le récapitulatif de votre commande :</p>
                    <?php else: ?>
                         <div class="alert alert-danger">Impossible de charger les détails de la commande.</div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($order_details && $order_items): ?>
            <div class="row mt-4">
                <!-- Détails Commande -->
                <div class="col-lg-7">
                    <div class="order-summary-box">
                        <h4>Articles Commandés</h4>
                        <ul class="order-items">
                             <?php foreach ($order_items as $item):
                                  $item_img_url = $default_image_url;
                                   if (!empty($item['image_filename'])) {
                                      $item_img_url = $image_base_path . htmlspecialchars($item['image_filename']);
                                      // if (!file_exists($item_img_url)) $item_img_url = $default_image_url; // Vérif optionnelle
                                   }
                             ?>
                                <li>
                                    <img src="<?php echo $item_img_url; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                    <div class="item-details">
                                        <strong><?php echo htmlspecialchars($item['product_name']); ?></strong><br>
                                        <small>
                                            <?php if ($item['item_size']) echo 'Taille: ' . htmlspecialchars($item['item_size']) . ' '; ?>
                                            <?php if ($item['item_color']) echo 'Couleur: ' . htmlspecialchars($item['item_color']); ?>
                                        </small>
                                    </div>
                                    <span><?php echo $item['quantity']; ?> x <?php echo convertAndFormatPrice($item['item_price']); ?></span>
                                </li>
                             <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <!-- Récapitulatif Prix & Infos Livraison -->
                <div class="col-lg-5">
                    <div class="order-summary-box">
                         <h4>Récapitulatif</h4>
                         <ul class="list-unstyled">
                             <li>Sous-total <span><?php echo convertAndFormatPrice($order_details['order_subtotal']); ?></span></li>
                             <?php if ($order_details['order_discount'] > 0): ?>
                                <li class="text-success">Réduction (<?php echo htmlspecialchars($order_details['promo_code'] ?? 'Promo'); ?>) <span>- <?php echo convertAndFormatPrice($order_details['order_discount'], $devise_symbole); ?></span></li>
                             <?php endif; ?>
                             <li>Frais de livraison <span><?php echo convertAndFormatPrice($order_details['shipping_cost']); ?></span></li>
                             <li class="total">Total <strong><span><?php echo convertAndFormatPrice($order_details['order_total']); ?></span></strong></li>
                         </ul>
                         <hr>
                         <h4>Informations de Livraison</h4>
                         <p>
                            <strong><?php echo htmlspecialchars($order_details['billing_prenom']) . ' ' . htmlspecialchars($order_details['billing_name']); ?></strong><br>
                             <?php
                                 // Décoder l'adresse JSON
                                 $addr = json_decode($order_details['shipping_address'], true);
                                if ($addr) {
                                      echo htmlspecialchars($addr['billing_adresse']) . '<br>';
                                      echo htmlspecialchars($addr['billing_ville']) . ', ' . htmlspecialchars($addr['billing_pays']) . ' ' . htmlspecialchars($addr['billing_code'] ?? '') . '<br>';
                                      echo 'Tel: ' . htmlspecialchars($addr['billing_phone']) . '<br>';
                                      echo 'Email: ' . htmlspecialchars($addr['billing_email']);
                                } else {
                                       echo "Adresse non disponible.";
                                   }
                             ?>
                         </p>
                         <p><strong>Méthode de Paiement :</strong> <?php echo htmlspecialchars(ucfirst($order_details['payment_method'])); ?></p>
                          <?php if ($order_details['payment_method'] == 'mobile'): ?>
                             <div class="alert alert-info">Veuillez effectuer le paiement sur le numéro [+225 05 44 44 79 79] en utilisant la référence <?php echo $order_id; ?>.</div>
                          <?php elseif ($order_details['payment_method'] == 'livraison'): ?>
                               <div class="alert alert-info">Vous paierez votre commande au livreur.</div>
                           <?php elseif ($order_details['payment_method'] == 'paypal' && $order_details['order_status'] == 'pending_paypal'): ?>
                                <div class="alert alert-warning">Votre paiement PayPal est en attente de confirmation.</div>
                           <?php endif; ?>
                    </div>
                    <div class="text-center mt-4">
                        <a href="shop.php" class="btn btn-primary">Continuer mes achats</a>
                         <!-- Lien vers suivi de commande (si existant) -->
                         <!-- <a href="order_tracking.php?order_id=<?php // echo $order_id; ?>" class="btn btn-secondary ml-2">Suivre ma commande</a> -->
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- Footer -->
    <?php require_once('footer.php'); ?>

    <!-- JS -->
    <script src="js/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>

    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
</body>
</html>