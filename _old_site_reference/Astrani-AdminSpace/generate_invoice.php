<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
require_once('../function.php'); // Pour formatPrice() et autres
$devise_symbole = "EURO";

// Vérifier connexion BDD et ID commande
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);

if (!$db_connection || !$order_id) {
    die("Accès invalide ou erreur BDD.");
}

try {
    // --- Récupérer les données de la commande et des articles ---
    $sql_order = "SELECT * FROM orders WHERE id = :order_id";
    $stmt_order = $db_connection->prepare($sql_order);
    $stmt_order->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_order->execute();
    $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

    if (!$order) die("Commande non trouvée.");

    $sql_items = "SELECT oi.*, a.nom as product_name
                  FROM order_items oi JOIN articles a ON oi.product_id = a.id
                  WHERE oi.order_id = :order_id";
    $stmt_items = $db_connection->prepare($sql_items);
    $stmt_items->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt_items->execute();
    $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

    // --- Décodage de l'adresse de livraison JSON ---
    $shipping_addr = json_decode($order['shipping_address'], true);
    // Mettre des valeurs par défaut si le décodage échoue ou si les clés n'existent pas
    $shipping_name = htmlspecialchars(($shipping_addr['billing_prenom'] ?? $order['billing_prenom']) . ' ' . ($shipping_addr['billing_name'] ?? $order['billing_name']));
    $shipping_address_line1 = htmlspecialchars($shipping_addr['billing_adresse'] ?? '');
    $shipping_city_postal = htmlspecialchars(($shipping_addr['billing_ville'] ?? '') . ' ' . ($shipping_addr['billing_code'] ?? ''));
    $shipping_country = htmlspecialchars($shipping_addr['billing_pays'] ?? '');
    $shipping_phone = htmlspecialchars($shipping_addr['billing_phone'] ?? $order['billing_phone']);
    $shipping_email = htmlspecialchars($shipping_addr['billing_email'] ?? $order['billing_email']);


} catch (PDOException $e) {
    error_log("generate_invoice: Erreur PDO: " . $e->getMessage());
    die("Erreur lors de la récupération des données de la facture.");
}

// --- Génération du HTML pour la Facture avec Bootstrap ---
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Commande N° <?php echo $order_id; ?> - Bourgeoisie</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <style>
        body { background-color: #fff; /* Fond blanc pour l'impression */ }
        .invoice-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }
        .invoice-header { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee;}
        .invoice-header img { max-height: 80px; margin-bottom: 15px;}
        .invoice-details { margin-bottom: 30px; }
        .invoice-items table thead { background-color: #f8f9fa; } /* Fond léger pour l'en-tête du tableau */
        .invoice-totals { margin-top: 30px; }
        .invoice-totals table { width: 50%; float: right; } /* Aligner les totaux à droite */
        .invoice-totals th { text-align: right; width: 60%;}
        .invoice-totals td { text-align: right; }
        .print-button-container { text-align: center; margin-top: 30px; margin-bottom: 30px; }

        /* Styles pour l'impression */
        @media print {
            body { -webkit-print-color-adjust: exact; /* Forcer couleurs de fond sur Chrome */ print-color-adjust: exact; }
            .print-button-container, .breadcrumb-section, footer /* Masquer éléments non nécessaires */ { display: none !important; }
            .invoice-container { border: none; box-shadow: none; margin: 0; max-width: 100%; padding: 0;}
            a[href]:after { content: none !important; } /* Ne pas afficher les URLs des liens */
        }
    </style>
</head>
<body>

    <div class="invoice-container">
        <!-- En-tête de la Facture --> 
        <div class="invoice-header row">
            <div class="col-xs-6">
                <!-- Ajouter votre logo ici -->
                 <img src="<?PHP echo$_SESSION['logo']; ?>" alt="Logo Bourgeoisie">
                <h4>Bourgeoisie</h4>
                <address>
                    Votre Adresse<br>
                    Ville, Code Postal<br>
                    Pays<br>
                    Téléphone: Votre numéro<br>
                    Email: contact@bourgeoisie.com
                </address>
            </div>
            <div class="col-xs-6 text-right">
                <h2>FACTURE</h2>
                <p>
                    <strong>Commande N° :</strong> <?php echo $order_id; ?><br>
                    <strong>Date Commande :</strong> <?php echo date('d/m/Y', strtotime($order['order_date'])); ?><br>
                    <strong>Date Facture :</strong> <?php echo date('d/m/Y'); ?><br>
                    <!-- Ajouter un numéro de facture unique si vous en avez un -->
                    <!-- <strong>Facture N° :</strong> F-<?php // echo date('Ymd') . '-' . $order_id; ?> -->
                </p>
            </div>
        </div>

        <!-- Informations Client -->
        <div class="invoice-details row">
             <div class="col-xs-6">
                <h4>Facturé à :</h4>
                <address>
                    <strong><?php echo $shipping_name; ?></strong><br>
                    <?php echo $shipping_address_line1; ?><br>
                    <?php echo $shipping_city_postal; ?><br>
                    <?php echo $shipping_country; ?><br>
                    Tel: <?php echo $shipping_phone; ?><br>
                    Email: <?php echo $shipping_email; ?>
                </address>
            </div>
             <div class="col-xs-6 text-right">
                 <h4>Expédié à :</h4>
                 <address>
                     <strong><?php echo $shipping_name; ?></strong><br>
                     <?php echo $shipping_address_line1; ?><br>
                     <?php echo $shipping_city_postal; ?><br>
                     <?php echo $shipping_country; ?>
                 </address>
                 <p><strong>Méthode Paiement :</strong> <?php echo htmlspecialchars(ucfirst($order['payment_method'])); ?></p>
                 <?php if ($order['payment_method'] == 'mobile'): ?>
                      <p><strong>Numéro Mobile :</strong> <?php echo htmlspecialchars($order['mobile_number'] ?? 'Non fourni'); ?></p>
                 <?php endif; ?>
             </div>
        </div>

        <!-- Tableau des Articles Commandés -->
        <div class="invoice-items row">
            <div class="col-xs-12 table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-right">Prix Unitaire</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item):
                            $item_total = $item['quantity'] * $item['item_price'];
                        ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($item['product_name']); ?>
                                <?php if ($item['item_size'] || $item['item_color']): ?>
                                    <br><small>(<?php echo htmlspecialchars($item['item_size'] ?? ''); ?> <?php echo htmlspecialchars($item['item_color'] ?? ''); ?>)</small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-right"><?php echo formatPrice($item['item_price'], $devise_symbole); ?></td>
                            <td class="text-right"><?php echo formatPrice($item_total, $devise_symbole); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Totaux -->
        <div class="invoice-totals row">
            <div class="col-xs-12 col-xs-offset-12"> <!-- Offset pour pousser vers la droite -->
                <table class="table">
                     <tbody>
                        <tr>
                            <th>Sous-Total :</th>
                            <td><?php echo formatPrice($order['order_subtotal'], $devise_symbole); ?></td>
                        </tr>
                        <?php if ($order['order_discount'] > 0): ?>
                        <tr>
                            <th>Réduction (<?php echo htmlspecialchars($order['promo_code'] ?? 'Promo'); ?>) :</th>
                            <td>- <?php echo formatPrice($order['order_discount'], $devise_symbole); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th>Frais de Livraison :</th>
                            <td><?php echo formatPrice($order['shipping_cost'], $devise_symbole); ?></td>
                        </tr>
                        <!-- Ajouter ligne TVA si nécessaire -->
                        <!-- <tr><th>TVA (20%) :</th><td>...</td></tr> -->
                        <tr class="h4"> <!-- Mettre en évidence le total -->
                            <th>TOTAL :</th>
                            <td><strong><?php echo formatPrice($order['order_total'], $devise_symbole); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notes / Pied de page -->
        <div class="row" style="margin-top: 40px;">
             <div class="col-xs-12">
                <p>Merci de votre confiance.</p>
                <!-- Ajouter conditions ou informations légales si besoin -->
            </div>
        </div>

    </div> <!-- /.invoice-container -->

     <!-- Bouton Imprimer (masqué à l'impression) -->
     <div class="print-button-container">
         <button class="btn btn-primary" onclick="window.print();">
             <i class="fa fa-print"></i> Imprimer la Facture
         </button>
          <a href="admin_orders.php" class="btn btn-default">Retour aux Commandes</a>
     </div>

    <!-- Scripts JS (jQuery et Bootstrap sont requis pour le bouton Fermer des messages) -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>

</body>
</html>