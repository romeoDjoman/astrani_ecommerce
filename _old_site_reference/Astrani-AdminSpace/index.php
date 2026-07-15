<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

// Configuration
$active_page = 'index';
$items_per_page_admin = 20; // Orders per page

// Vérification BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur BDD."); }

// --- Récupération des Filtres GET ---
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$status_filter = trim(filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$date_start_filter = trim(filter_input(INPUT_GET, 'date_start', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$date_end_filter = trim(filter_input(INPUT_GET, 'date_end', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$customer_filter = trim(filter_input(INPUT_GET, 'customer', FILTER_SANITIZE_SPECIAL_CHARS) ?? ''); // Search by email or name

// --- Construction Requête SQL ---
$sql_base = "SELECT * FROM orders"; // Select all columns for details view
$conditions = [];
$params = [];

// Filtre par Statut
if (!empty($status_filter) && $status_filter !== 'all') {
    $conditions[] = "order_status = :status";
    $params[':status'] = $status_filter;
}
// Filtre par Date
if (!empty($date_start_filter)) {
    $conditions[] = "DATE(order_date) >= :date_start";
    $params[':date_start'] = $date_start_filter;
}
if (!empty($date_end_filter)) {
    $conditions[] = "DATE(order_date) <= :date_end";
    $params[':date_end'] = $date_end_filter;
}
// Filtre par Client (simple recherche sur nom/email)
if (!empty($customer_filter)) {
    $conditions[] = "(billing_name LIKE :customer OR billing_prenom LIKE :customer OR billing_email LIKE :customer)";
    $params[':customer'] = '%' . $customer_filter . '%';
}

// Clause WHERE
$sql_where = '';
if (!empty($conditions)) {
    $sql_where = " WHERE " . implode(" AND ", $conditions);
}

// --- Comptage pour Pagination ---
$sql_count = "SELECT COUNT(*) FROM orders" . $sql_where;
$stmt_count = $db_connection->prepare($sql_count);
$stmt_count->execute($params);
$total_items = $stmt_count->fetchColumn();
$total_pages = ceil($total_items / $items_per_page_admin);

// Ajuster page actuelle
if ($current_page > $total_pages && $total_pages > 0) $current_page = $total_pages;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $items_per_page_admin;

// --- Requête Principale ---
$sql_orders = $sql_base . $sql_where . " ORDER BY order_date DESC LIMIT :limit OFFSET :offset";
$stmt_orders = $db_connection->prepare($sql_orders);
$stmt_orders->bindValue(':limit', $items_per_page_admin, PDO::PARAM_INT);
$stmt_orders->bindValue(':offset', $offset, PDO::PARAM_INT);
foreach ($params as $key => $value) {
    $stmt_orders->bindValue($key, $value, PDO::PARAM_STR); // Bind filter params
}
$stmt_orders->execute();
$orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

// --- Statuts possibles pour les filtres/dropdowns ---
$possible_statuses = ['pending', 'pending_cod', 'pending_mobile', 'pending_paypal', 'processing', 'shipped', 'completed', 'cancelled', 'refunded']; // A adapter

// --- Fonction de Pagination (reuse from shop.php or define here) ---
// require_once('pagination_function.php'); // Ou coller la fonction ici
if (!function_exists('generatePaginationLinks')) {
    // Coller la fonction generatePaginationLinks ici (celle de shop.php)
    function generatePaginationLinks($currentPage, $totalPages, $baseUrl, $queryParams) { /* ... */ }
}
$current_query_params = $_GET; // Copier tous les params GET actuels
unset($current_query_params['page']); // Retirer le param 'page'

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Commandes</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />

    <style>
        .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; font-size: 0.9em; }
        .action-buttons button, .action-buttons a { margin-right: 5px; }
        .modal-body .item-list img { max-width: 50px; margin-right: 10px;}
        .modal-body .item-list li { display: flex; align-items: center; margin-bottom: 10px; }
        .label { padding: 0.3em 0.6em; font-size: 75%; } /* Ajustement taille label BS3 */
        .badge-status { /* Custom badges pour les statuts */
            padding: 5px 10px;
            border-radius: 10px;
            color: #fff;
            font-size: 0.8em;
            text-transform: capitalize;
        }
        .badge-pending { background-color: #ffc107; color: #333; } /* Jaune */
        .badge-processing { background-color: #17a2b8; } /* Cyan */
        .badge-shipped { background-color: #007bff; } /* Bleu */
        .badge-completed { background-color: #28a745; } /* Vert */
        .badge-cancelled { background-color: #6c757d; } /* Gris */
        .badge-refunded { background-color: #dc3545; } /* Rouge */
    </style>
</head>
<body>
    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre & Breadcrumb -->
                 <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-shopping-cart"></i> Gestion des Commandes</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Commandes</li>
                        </ol>
                    </div>
                </div>

                <!-- Messages Session -->
                <?php // Affichage des messages flash... (copiez/collez le code de shop.php) ?>

                <!-- Filtres -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                             <header class="panel-heading">Filtrer les Commandes</header>
                            <div class="panel-body">
                                <form method="GET" action="index.php" class="form-inline">
                                    <div class="form-group mb-2 mr-sm-2">
                                        <label for="status" class="sr-only">Statut</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="all">Tous les statuts</option>
                                            <?php foreach ($possible_statuses as $status): ?>
                                                <option value="<?php echo $status; ?>" <?php echo ($status_filter === $status) ? 'selected' : ''; ?>>
                                                    <?php echo ucfirst($status); // Affichage propre ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group mb-2 mr-sm-2">
                                        <label for="date_start" class="sr-only">Date début</label>
                                        <input type="date" class="form-control" name="date_start" id="date_start" value="<?php echo htmlspecialchars($date_start_filter ?? ''); ?>">
                                    </div>
                                     <div class="form-group mb-2 mr-sm-2">
                                        <label for="date_end" class="sr-only">Date fin</label>
                                        <input type="date" class="form-control" name="date_end" id="date_end" value="<?php echo htmlspecialchars($date_end_filter ?? ''); ?>">
                                    </div>
                                     <div class="form-group mb-2 mr-sm-2">
                                        <label for="customer" class="sr-only">Client</label>
                                        <input type="text" class="form-control" name="customer" id="customer" placeholder="Nom ou Email client..." value="<?php echo htmlspecialchars($customer_filter ?? ''); ?>">
                                    </div>
                                    <button type="submit" class="btn btn-primary mb-2">Filtrer</button>
                                    <a href="index.php" class="btn btn-secondary mb-2 ml-2">Réinitialiser</a>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- Tableau des Commandes -->
                <div class="row mt-4">
                    <div class="col-lg-12">
                         <section class="panel">
                             <header class="panel-heading">Liste des Commandes (<?php echo $total_items; ?>)</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID Cmd</th>
                                                <th>Date</th>
                                                <th>Client</th>
                                                <th>Email</th>
                                                <th>Total</th>
                                                <th>Paiement</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($orders)): ?>
                                                <?php foreach ($orders as $order):
                                                    // Définir une classe pour le badge de statut
                                                    $status_class = 'badge-default'; // Gris par défaut
                                                    if (str_contains($order['order_status'], 'pending')) $status_class = 'badge-pending';
                                                    elseif ($order['order_status'] === 'processing') $status_class = 'badge-processing';
                                                    elseif ($order['order_status'] === 'shipped') $status_class = 'badge-shipped';
                                                    elseif ($order['order_status'] === 'completed') $status_class = 'badge-completed';
                                                    elseif ($order['order_status'] === 'cancelled') $status_class = 'badge-cancelled';
                                                    elseif ($order['order_status'] === 'refunded') $status_class = 'badge-refunded';
                                                ?>
                                                <tr>
                                                    <td><?php echo $order['id']; ?></td>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($order['billing_prenom'] . ' ' . $order['billing_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($order['billing_email']); ?></td>
                                                    <td><?php echo number_format($order['order_total'], 2, ',', ' '); ?> XOF</td>
                                                    <td><?php echo htmlspecialchars(ucfirst($order['payment_method'])); ?></td>
                                                    <td>
                                                        <span class="badge-status <?php echo $status_class; ?>">
                                                            <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['order_status']))); ?>
                                                        </span>
                                                        <!-- Optionnel: Select pour changer statut rapidement -->
                                                         <select class="change-status-select" data-order-id="<?php echo $order['id']; ?>" style="margin-left: 5px; padding: 2px; font-size: 0.8em;">
                                                             <option value="">Changer...</option>
                                                             <?php foreach ($possible_statuses as $stat): ?>
                                                                 <option value="<?php echo $stat; ?>"><?php echo ucfirst($stat); ?></option>
                                                             <?php endforeach; ?>
                                                         </select>
                                                         <span id="status-feedback-<?php echo $order['id']; ?>" class="small text-success" style="display:none;"></span>
                                                    </td>
                                                    <td class="action-buttons">
                                                        <button type="button" class="btn btn-info btn-xs view-details-btn"
                                                                data-order-id="<?php echo $order['id']; ?>"
                                                                data-toggle="modal" data-target="#orderDetailsModal" title="Voir Détails">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                         <button type="button" class="btn btn-warning btn-xs edit-order-btn"
                                                                data-order-id="<?php echo $order['id']; ?>"
                                                                 title="Modifier Commande"> <!-- TODO: Link vers page modif -->
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                         <a href="generate_invoice.php?order_id=<?php echo $order['id']; ?>"
                                                            class="btn btn-success btn-xs" target="_blank" title="Générer Facture PDF">
                                                            <i class="fa fa-file-pdf-o"></i>
                                                        </a>
                                                         <button type="button" class="btn btn-danger btn-xs cancel-order-btn"
                                                                data-order-id="<?php echo $order['id']; ?>"
                                                                 title="Annuler Commande">
                                                            <i class="fa fa-times-circle"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="8" class="text-center">Aucune commande trouvée pour ces filtres.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Pagination -->
                                <div class="text-center">
                                    <?php echo generatePaginationLinks($current_page, $total_pages, 'index.php', $_GET); ?>
                                </div>
                            </div>
                         </section>
                    </div>
                </div>

            </section>
        </section>

        <!-- Modale Détails de la Commande -->
        <div class="modal fade" id="orderDetailsModal" tabindex="-1" role="dialog" aria-labelledby="orderDetailsModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="orderDetailsModalLabel">Détails de la Commande N° <span id="modalOrderId"></span></h4>
                    </div>
                    <div class="modal-body">
                        <div id="modalOrderContent">
                            <p class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Chargement...</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

    </section> <!-- /#container -->

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>

    <script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        // --- Chargement des détails de la commande dans la modale via AJAX ---
        $('.view-details-btn').on('click', function() {
            var orderId = $(this).data('order-id');
            var $modalContent = $('#modalOrderContent');
            var $modalOrderId = $('#modalOrderId');

            // Afficher le spinner et vider le contenu précédent
            $modalOrderId.text(orderId);
            $modalContent.html('<p class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Chargement...</p>');

            $.ajax({
                url: 'ajax_get_order_details.php', // ** CRÉER CE SCRIPT PHP **
                type: 'GET',
                data: { order_id: orderId },
                dataType: 'html', // Attendre une réponse HTML pour l'injecter
                success: function(responseHtml) {
                    $modalContent.html(responseHtml); // Injecter le HTML reçu
                },
                error: function() {
                     $modalContent.html('<p class="text-danger text-center">Erreur lors du chargement des détails.</p>');
                }
            });
        });

         // --- Changement de statut via AJAX ---
         $('.change-status-select').on('change', function() {
             var $select = $(this);
             var orderId = $select.data('order-id');
             var newStatus = $select.val();
             var $feedbackSpan = $('#status-feedback-' + orderId);

             if (!newStatus) return; // Ne rien faire si l'option vide est sélectionnée

             if (!confirm("Confirmer le changement de statut pour la commande #" + orderId + " à '" + newStatus + "' ?")) {
                  $select.val(""); // Remettre à vide si annulé
                  return;
              }

              $feedbackSpan.hide();
             $select.prop('disabled', true); // Désactiver pendant l'appel

             $.ajax({
                  url: 'ajax_update_order_status.php', // ** CRÉER CE SCRIPT PHP **
                  type: 'POST',
                  data: { order_id: orderId, new_status: newStatus },
                  dataType: 'json',
                  success: function(response) {
                      if (response.success) {
                         // Optionnel: Mettre à jour le badge visuellement sans recharger
                         // trouver le badge correspondant et changer sa classe/texte
                          var $badge = $select.closest('td').find('.badge-status');
                          $badge.text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                          $badge.removeClass (function (index, className) {
                              return (className.match (/(^|\s)badge-\S+/g) || []).join(' ');
                          }).addClass('badge-' + newStatus.replace('_', '-')); // Adapter les classes CSS

                          $feedbackSpan.text('Statut mis à jour!').removeClass('text-danger').addClass('text-success').fadeIn().delay(2000).fadeOut();
                          $select.val(""); // Remettre à vide après succès
                      } else {
                          alert("Erreur: " + (response.message || "Impossible de mettre à jour le statut."));
                         $feedbackSpan.text('Erreur!').removeClass('text-success').addClass('text-danger').fadeIn().delay(2000).fadeOut();
                          $select.val(""); // Remettre à vide
                      }
                  },
                  error: function() {
                       alert("Erreur de communication serveur.");
                       $feedbackSpan.text('Erreur!').removeClass('text-success').addClass('text-danger').fadeIn().delay(2000).fadeOut();
                       $select.val(""); // Remettre à vide
                  },
                  complete: function() {
                      $select.prop('disabled', false); // Réactiver
                  }
             });
         });

         // --- Annulation de commande via AJAX ---
         $('.cancel-order-btn').on('click', function() {
              var orderId = $(this).data('order-id');
              if (confirm("Êtes-vous sûr de vouloir ANNULER la commande #" + orderId + "?\nCette action est généralement irréversible.")) {
                 // Faire un appel AJAX similaire à celui du changement de statut vers un script S_cancel_order.php
                 // qui mettra le statut à 'cancelled' et potentiellement remettra le stock.
                   $.ajax({
                       url: 'ajax_update_order_status.php', // Utiliser le même script ou un dédié
                       type: 'POST',
                       data: { order_id: orderId, new_status: 'cancelled' }, // Envoyer statut 'cancelled'
                       dataType: 'json',
                       success: function(response) {
                           if (response.success) {
                                location.reload(); // Recharger la page pour voir le changement
                           } else {
                                alert("Erreur lors de l'annulation: " + (response.message || "Erreur inconnue."));
                           }
                       },
                       error: function() { alert("Erreur serveur."); }
                   });
               }
         });

    });
    </script>

</body>
</html>