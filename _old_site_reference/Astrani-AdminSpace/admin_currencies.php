<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification Admin

// Configuration
$active_page = 'admin_currencies';
$target_page = 'admin_currencies.php';
$status_param_name = 'currency_status';

// Connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur BDD."); }

// Récupération des devises existantes
$currencies = [];
$error_db = '';
try {
    $sql = "SELECT * FROM currencies ORDER BY sort_order ASC, code ASC";
    $stmt = $db_connection->query($sql);
    $currencies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur récupération devises: " . $e->getMessage());
    $error_db = "Erreur lors du chargement des devises.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Devises</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <style>
        .action-buttons button, .action-buttons a { margin-right: 5px; margin-bottom: 5px;}
        .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; }
        .input-group .input-group-addon { min-width: 40px; text-align: center; }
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
                        <h3 class="page-header"><i class="fa fa-money"></i> Gestion des Devises</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Devises</li>
                        </ol>
                    </div>
                </div>

                 <!-- Messages Session -->
                <?php // ... Code PHP pour afficher les messages flash ... (comme dans les autres pages admin) ?>
                <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>


                <!-- Bouton Ajouter -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#currencyModal" id="addCurrencyBtn">
                            <i class="fa fa-plus"></i> Ajouter une Devise
                        </button>
                         <small class="text-muted pull-right">Taux de change basés sur 1 XOF.</small>
                    </div>
                </div>

                <!-- Tableau des Devises -->
                <div class="row">
                    <div class="col-lg-12">
                         <section class="panel">
                            <header class="panel-heading">Devises Actives et Inactives</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Code (ISO)</th>
                                                <th>Nom</th>
                                                <th>Symbole</th>
                                                <th>Taux (pour 1 XOF)</th>
                                                <th>Statut</th>
                                                <th>Devise Base</th>
                                                <th>Ordre</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($currencies)): ?>
                                                <?php foreach ($currencies as $currency): ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($currency['code']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($currency['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($currency['symbol']); ?></td>
                                                    <td><?php echo number_format($currency['exchange_rate'], 8, ',', ' '); // Afficher avec 8 décimales ?></td>
                                                    <td>
                                                        <span class="label <?php echo ($currency['is_active']) ? 'label-success' : 'label-default'; ?>">
                                                            <?php echo ($currency['is_active']) ? 'Active' : 'Inactive'; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                         <?php if ($currency['is_base_currency']): ?>
                                                             <span class="label label-info">Oui</span>
                                                         <?php endif; ?>
                                                    </td>
                                                    <td><?php echo $currency['sort_order']; ?></td>
                                                    <td class="action-buttons">
                                                        <button type="button" class="btn btn-primary btn-xs edit-currency-btn"
                                                                data-id="<?php echo $currency['id']; ?>"
                                                                data-code="<?php echo htmlspecialchars($currency['code']); ?>"
                                                                data-name="<?php echo htmlspecialchars($currency['name']); ?>"
                                                                data-symbol="<?php echo htmlspecialchars($currency['symbol']); ?>"
                                                                data-rate="<?php echo $currency['exchange_rate']; // Pas de formatage ici ?>"
                                                                data-active="<?php echo $currency['is_active']; ?>"
                                                                data-sort="<?php echo $currency['sort_order']; ?>"
                                                                data-is-base="<?php echo $currency['is_base_currency']; ?>"
                                                                data-toggle="modal" data-target="#currencyModal" title="Modifier">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                         <?php if (!$currency['is_base_currency']): // Ne pas autoriser suppression de la devise de base ?>
                                                            <a href="S_delete_currency.php?id=<?php echo $currency['id']; ?>"
                                                               class="btn btn-danger btn-xs"
                                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette devise ?');"
                                                               title="Supprimer">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                         <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="8" class="text-center">Aucune devise configurée.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                         </section>
                    </div>
                </div>

            </section>
        </section>

        <!-- Modale Ajouter/Modifier Devise -->
        <div class="modal fade" id="currencyModal" tabindex="-1" role="dialog" aria-labelledby="currencyModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_save_currency.php" method="post" id="currencyForm">
                        <div class="modal-header">
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                             <h4 class="modal-title" id="currencyModalLabel">Ajouter une Devise</h4>
                        </div>
                        <div class="modal-body">
                             <input type="hidden" name="currency_id" id="currency_id" value="">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="currency_code">Code ISO (3 lettres) *</label>
                                        <input type="text" class="form-control" id="currency_code" name="code" placeholder="Ex: EUR, USD" required maxlength="3" pattern="[A-Z]{3}">
                                        <small>Doit être en majuscules.</small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="currency_symbol">Symbole *</label>
                                        <input type="text" class="form-control" id="currency_symbol" name="symbol" placeholder="Ex: €, $, FCFA" required maxlength="5">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="currency_name">Nom Complet *</label>
                                <input type="text" class="form-control" id="currency_name" name="name" placeholder="Ex: Euro, Dollar Américain" required>
                            </div>
                            <div class="form-group">
                                <label for="currency_rate">Taux de Change (par rapport à 1 XOF) *</label>
                                <div class="input-group">
                                     <span class="input-group-addon">1 XOF =</span>
                                     <input type="number" step="0.00000001" min="0.00000001" class="form-control" id="currency_rate" name="exchange_rate" placeholder="Ex: 0.00152449 pour EUR" required>
                                     <span class="input-group-addon" id="rateDisplayCode">DEVISE</span>
                                </div>
                                <small>Entrez combien d'unités de cette devise vaut 1 XOF. Pour XOF, entrez 1.</small>
                            </div>
                             <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="currency_sort_order">Ordre d'Affichage</label>
                                        <input type="number" class="form-control" id="currency_sort_order" name="sort_order" value="0" min="0">
                                    </div>
                                </div>
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="currency_active">Actif sur le site</label>
                                        <select class="form-control" id="currency_active" name="is_active">
                                            <option value="1">Oui</option>
                                            <option value="0">Non</option>
                                        </select>
                                    </div>
                                 </div>
                             </div>
                             <!-- Champ Devise de Base (normalement non modifiable après création) -->
                             <div class="form-group" id="baseCurrencyInfo" style="display:none;">
                                 <p class="text-info"><i class="fa fa-info-circle"></i> Ceci est la devise de base (XOF) et son taux ne peut pas être modifié.</p>
                                 <input type="hidden" name="is_base_currency_hidden" id="is_base_currency_hidden" value="0">
                             </div>
                        </div>
                        <div class="modal-footer">
                             <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                             <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section> <!-- /#container -->

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script> <!-- Votre script JS admin global -->

    <script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        // Gestion Modale Devise
        function resetCurrencyModal() {
            $('#currencyModalLabel').text('Ajouter une Devise');
            $('#currencyForm')[0].reset();
            $('#currency_id').val('');
            $('#currency_code').prop('readonly', false); // Rendre éditable
            $('#currency_rate').prop('readonly', false);
            $('#baseCurrencyInfo').hide();
            $('#is_base_currency_hidden').val('0');
             $('#rateDisplayCode').text('DEVISE'); // Reset label taux
        }

        $('#addCurrencyBtn').on('click', resetCurrencyModal);

        $('.edit-currency-btn').on('click', function() {
            resetCurrencyModal();
            var $btn = $(this);
            $('#currencyModalLabel').text('Modifier la Devise');

            // Remplir les champs
            $('#currency_id').val($btn.data('id'));
            $('#currency_code').val($btn.data('code')).prop('readonly', true); // Code non modifiable
            $('#currency_name').val($btn.data('name'));
            $('#currency_symbol').val($btn.data('symbol'));
            $('#currency_rate').val($btn.data('rate'));
            $('#currency_active').val($btn.data('active'));
            $('#currency_sort_order').val($btn.data('sort'));
            $('#rateDisplayCode').text($btn.data('code')); // Afficher code à côté du taux

            // Gérer devise de base
            if ($btn.data('is-base') == 1) {
                 $('#currency_rate').prop('readonly', true); // Taux non modifiable pour base
                 $('#currency_active').val('1').prop('disabled', true); // Toujours actif
                 $('#baseCurrencyInfo').show();
                 $('#is_base_currency_hidden').val('1'); // Passer info au serveur si besoin
            } else {
                $('#currency_active').prop('disabled', false);
            }
        });

        // Mettre à jour le label du taux quand le code change (pour ajout)
        $('#currency_code').on('input', function() {
            var code = $(this).val().toUpperCase();
            $('#rateDisplayCode').text(code || 'DEVISE');
        });

         $('#currencyModal').on('hidden.bs.modal', resetCurrencyModal);

    });
    </script>

</body>
</html>