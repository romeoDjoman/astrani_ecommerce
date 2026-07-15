<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

// Utiliser $pdo (recommandé) ou $bdd
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$active_page = 'gestion_paniers'; // Pour le menu actif

// --- Configuration ---
$items_per_page = 25; // Nombre de résumés de panier par page
$image_base_path = '../uploads/articles/'; // Chemin vers les images produit
$default_image_url = 'img/default-product.png'; // Image par défaut
$devise_symbole = 'XOF'; // Définir le symbole monétaire

// --- Récupération des Paramètres GET (Filtres & Tri) ---
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$sort_order = filter_input(INPUT_GET, 'sort', FILTER_SANITIZE_SPECIAL_CHARS, ['options' => ['default' => 'last_activity_desc']]);
$filter_active_since_str = filter_input(INPUT_GET, 'active_since', FILTER_SANITIZE_SPECIAL_CHARS);
$filter_active_since_date = null;
if ($filter_active_since_str && ($date_obj = DateTime::createFromFormat('Y-m-d', $filter_active_since_str))) {
     $filter_active_since_date = $date_obj->format('Y-m-d H:i:s');
}

// --- Récupération des Résumés de Panier ---
$carts_summary = [];
$total_carts = 0;
$total_pages = 1;
$error_db = '';

if ($db_connection) {
    // --- Construction Dynamique de la Requête ---
    $conditions = []; // Pour clauses WHERE/HAVING externes
    $params = [];     // Pour paramètres bindés

    // Filtre par date d'activité
    if ($filter_active_since_date) {
         $conditions[] = "cart_summary.last_activity >= :active_since";
         $params[':active_since'] = $filter_active_since_date;
    }

    $sql_where_external = '';
    if (!empty($conditions)) {
        $sql_where_external = " WHERE " . implode(" AND ", $conditions);
    }

    // Construction Clause ORDER BY
    $sql_order_by = " ORDER BY ";
    switch ($sort_order) {
        case 'last_activity_asc': $sql_order_by .= "cart_summary.last_activity ASC"; break;
        case 'items_asc': $sql_order_by .= "cart_summary.total_quantity ASC, cart_summary.last_activity DESC"; break;
        case 'items_desc': $sql_order_by .= "cart_summary.total_quantity DESC, cart_summary.last_activity DESC"; break;
        case 'value_asc': $sql_order_by .= "cart_summary.total_value ASC, cart_summary.last_activity DESC"; break;
        case 'value_desc': $sql_order_by .= "cart_summary.total_value DESC, cart_summary.last_activity DESC"; break;
        case 'last_activity_desc': default: $sql_order_by .= "cart_summary.last_activity DESC"; break;
    }

    try {
        // 1. Compter le nombre total de sessions uniques (filtrées)
        $sql_count_base = "
            SELECT COUNT(*)
            FROM (
                SELECT ci.session_id, MAX(ci.added_at) AS last_activity
                FROM cart_items ci
                WHERE ci.user_id IS NULL -- S'assurer qu'on ne compte que les invités
                GROUP BY ci.session_id
            ) AS cart_summary";
        $sql_count_sessions = $sql_count_base . $sql_where_external;
        $stmt_count = $db_connection->prepare($sql_count_sessions);
        $stmt_count->execute($params);
        $total_carts = $stmt_count->fetchColumn();
        $total_pages = $total_carts > 0 ? ceil($total_carts / $items_per_page) : 1;

        // Ajuster la page actuelle
        if ($current_page > $total_pages) $current_page = $total_pages;
        if ($current_page < 1) $current_page = 1;
        $offset = ($current_page - 1) * $items_per_page;

        // 2. Récupérer les résumés des paniers pour la page actuelle
        $sql_summary = "
            SELECT
                cart_summary.session_id,
                cart_summary.last_activity,
                cart_summary.distinct_items,
                cart_summary.total_quantity,
                cart_summary.total_value
            FROM (
                SELECT
                    ci.session_id,
                    MAX(ci.added_at) AS last_activity,
                    COUNT(DISTINCT ci.product_id) AS distinct_items,
                    SUM(ci.quantity) AS total_quantity,
                    SUM(ci.quantity * (CASE
                                           WHEN a.prix_solde IS NOT NULL AND a.prix_solde > 0 AND a.prix_solde < a.prix
                                           THEN a.prix_solde
                                           ELSE a.prix
                                       END)) AS total_value
                FROM cart_items ci
                JOIN articles a ON ci.product_id = a.id
                WHERE ci.user_id IS NULL -- Sélectionner uniquement les paniers invités
                GROUP BY ci.session_id
            ) AS cart_summary
            {$sql_where_external}
            {$sql_order_by}
            LIMIT :limit OFFSET :offset";

        $stmt_summary = $db_connection->prepare($sql_summary);
        // Binder les paramètres de filtre (s'il y en a)
        foreach ($params as $key => &$value) { // Passer par référence pour bindParam
             $stmt_summary->bindParam($key, $value); // Type détecté automatiquement par PDO::bindParam
        }
        unset($value); // Détruire la référence
        // Binder LIMIT et OFFSET
        $stmt_summary->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
        $stmt_summary->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt_summary->execute();
        $carts_summary = $stmt_summary->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Erreur SQL dans gestion_paniers.php: " . $e->getMessage());
        $error_db = "Erreur lors de la récupération des paniers.";
    }
} else {
    $error_db = "Erreur: Connexion à la base de données non disponible.";
}

// Fonction de pagination (inchangée)
function generateSimplePagination($currentPage, $totalPages, $baseUrl, $queryParams = []) {
    if ($totalPages <= 1) return '';
    $html = '<ul class="pagination">';
    $linkParams = $queryParams; // Copier les paramètres existants
    // Précédent
    if ($currentPage > 1) {
        $linkParams['page'] = $currentPage - 1;
        $html .= '<li><a href="' . $baseUrl . '?' . http_build_query($linkParams) . '" aria-label="Précédent">«</a></li>';
    } else { $html .= '<li class="disabled"><span aria-label="Précédent">«</span></li>'; }
    // Page actuelle (simple)
    $html .= '<li class="active"><span>Page ' . $currentPage . ' sur ' . $totalPages . '</span></li>';
    // Suivant
    if ($currentPage < $totalPages) {
        $linkParams['page'] = $currentPage + 1;
        $html .= '<li><a href="' . $baseUrl . '?' . http_build_query($linkParams) . '" aria-label="Suivant">»</a></li>';
    } else { $html .= '<li class="disabled"><span aria-label="Suivant">»</span></li>'; }
    $html .= '</ul>';
    return $html;
}

// Préparer les query params actuels pour les liens (sans 'page')
$current_query_params = $_GET;
unset($current_query_params['page']);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Paniers Clients</title>
    <!-- CSS Includes -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
    <style>
        .table > thead > tr > th, .table > tbody > tr > td { vertical-align: middle; }
        .modal-body .table img { max-height: 40px; max-width: 40px; border: 1px solid #ddd;}
        #loadingSpinner { display: none; }
        .filter-form .form-group { margin-right: 15px; }
        .filter-form label { margin-right: 5px; }
    </style>
</head>
<body>
    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre et Breadcrumb -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-shopping-cart"></i> Paniers Clients Actifs</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Paniers Clients</li>
                        </ol>
                    </div>
                </div>

                <!-- Formulaire Filtres & Tri -->
                 <div class="row">
                     <div class="col-lg-12">
                         <section class="panel">
                             <header class="panel-heading">Filtres et Tri</header>
                             <div class="panel-body">
                                 <form method="GET" action="gestion_paniers.php" class="form-inline filter-form">
                                     <div class="form-group">
                                         <label for="sort">Trier par:</label>
                                         <select name="sort" id="sort" class="form-control input-sm" onchange="this.form.submit()">
                                             <option value="last_activity_desc" <?php echo ($sort_order === 'last_activity_desc') ? 'selected' : ''; ?>>Plus Récents</option>
                                             <option value="last_activity_asc" <?php echo ($sort_order === 'last_activity_asc') ? 'selected' : ''; ?>>Plus Anciens</option>
                                             <option value="items_desc" <?php echo ($sort_order === 'items_desc') ? 'selected' : ''; ?>>Qté Articles (Décroissant)</option>
                                             <option value="items_asc" <?php echo ($sort_order === 'items_asc') ? 'selected' : ''; ?>>Qté Articles (Croissant)</option>
                                             <option value="value_desc" <?php echo ($sort_order === 'value_desc') ? 'selected' : ''; ?>>Valeur Panier (Décroissant)</option>
                                             <option value="value_asc" <?php echo ($sort_order === 'value_asc') ? 'selected' : ''; ?>>Valeur Panier (Croissant)</option>
                                         </select>
                                     </div>
                                     <div class="form-group">
                                          <label for="active_since">Actif depuis:</label>
                                          <input type="date" name="active_since" id="active_since" class="form-control input-sm" value="<?php echo htmlspecialchars($filter_active_since_str ?? ''); ?>">
                                     </div>
                                     <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
                                     <a href="gestion_paniers.php" class="btn btn-default btn-sm">Réinitialiser</a>
                                      <!-- Hidden input pour conserver le tri si on filtre par date -->
                                     <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort_order); ?>">
                                 </form>
                             </div>
                         </section>
                     </div>
                 </div>


                 <!-- Affichage Erreurs/Messages Session -->
                <?php if (!empty($error_db)): ?> <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div> <?php endif; ?>
                <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>


                 <!-- Tableau Résumé des Paniers -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">
                                Paniers trouvés (<?php echo $total_carts; ?>) - Page <?php echo $current_page; ?>/<?php echo $total_pages; ?>
                            </header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Session ID</th>
                                                <th>Client</th>
                                                <th>Nb Articles Uniques</th>
                                                <th>Qté Totale</th>
                                                <th class="text-right">Valeur Estimée</th>
                                                <th>Dernière Activité</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($carts_summary)): ?>
                                                <?php foreach ($carts_summary as $cart): ?>
                                                    <tr>
                                                        <td><small><?php echo htmlspecialchars(substr($cart['session_id'], 0, 16)); ?>...</small></td>
                                                        <td>
                                                            <i class="fa fa-user-secret text-muted" title="Invité"></i> Invité
                                                        </td>
                                                        <td class="text-center"><?php echo $cart['distinct_items']; ?></td>
                                                        <td class="text-center"><?php echo $cart['total_quantity']; ?></td>
                                                        <td class="text-right">
                                                            <?php echo number_format($cart['total_value'] ?? 0, 2, ',', ' '); ?> <?php echo $devise_symbole; ?>
                                                        </td>
                                                        <td><?php echo date('d/m/Y H:i', strtotime($cart['last_activity'])); ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-info btn-xs view-cart-details-btn"
                                                                    data-session-id="<?php echo htmlspecialchars($cart['session_id']); ?>"
                                                                    data-toggle="tooltip" title="Voir le détail du panier">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                            <!-- Optionnel: Bouton Supprimer -->
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="7" class="text-center">Aucun panier correspondant aux filtres.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Affichage Pagination -->
                                <div class="text-center">
                                     <?php echo generateSimplePagination($current_page, $total_pages, 'gestion_paniers.php', $current_query_params); ?>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

            </section> <!-- /.wrapper -->
        </section> <!-- /#main-content -->

         <!-- Modale Détails Panier (INCHANGÉE) -->
        <div class="modal fade" id="cartDetailsModal" tabindex="-1" role="dialog" aria-labelledby="cartDetailsModalLabel">
            <!-- ... (Contenu de la modale reste identique) ... -->
             <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="cartDetailsModalLabel">Détails du Panier</h4>
                    </div>
                    <div class="modal-body">
                        <div id="loadingSpinner" class="text-center" style="display: none;">
                            <i class="fa fa-spinner fa-spin fa-3x text-muted"></i><p>Chargement...</p>
                        </div>
                        <div id="cartDetailsContent"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

    </section> <!-- /#container -->

    <!-- JavaScripts (INCHANGÉS) -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>
    <!-- Script AJAX pour détails modale (INCHANGÉ) -->
    <script>
     $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        // Clic sur le bouton "Voir Détails" (identique)
        $('.view-cart-details-btn').on('click', function() {
            var sessionId = $(this).data('session-id');
            var $modal = $('#cartDetailsModal');
            var $content = $('#cartDetailsContent');
            var $loading = $('#loadingSpinner');
            var $modalTitle = $('#cartDetailsModalLabel');

            $modalTitle.text('Détails du Panier (Session: ' + sessionId.substring(0, 8) + '...)');
            $content.html(''); $loading.show(); $modal.modal('show');

            $.ajax({
                url: 'ajax_get_cart_details.php', type: 'GET', data: { session_id: sessionId }, dataType: 'html',
                success: function(responseHtml) { $content.html(responseHtml); },
                error: function() { $content.html('<div class="alert alert-danger">Erreur chargement détails.</div>'); },
                complete: function() { $loading.hide(); }
            });
        });
         $('#cartDetailsModal').on('hidden.bs.modal', function () { $('#cartDetailsContent').html(''); });
     });
    </script>
</body>
</html>