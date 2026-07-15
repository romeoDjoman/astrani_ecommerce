<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php'); // Connexion BDD
require_once('S_include_acces.php');   // Vérification Admin (à créer)

// --- Configuration ---
$active_page = 'gestion_promos';
$target_page = 'gestion_promos.php';
$status_param_name = 'promo_status';

// Vérifier la connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur: Connexion BDD impossible."); }

// --- Récupération des Codes Promo existants ---
$promo_codes = [];
$error_db = '';
try {
    $sql_promo = "SELECT id, code, description, type, value, min_cart_value, expiry_date, is_active
                    FROM promo_codes ORDER BY code ASC";
    $stmt_promo = $db_connection->query($sql_promo);
    $promo_codes = $stmt_promo->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur récupération codes promo: " . $e->getMessage());
    $error_db = "Erreur lors du chargement des codes promo.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Codes Promo</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">

    <style>
        .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; }
    </style>
</head>
<body>

    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre de la Page -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-tags"></i> Gestion des Codes Promo</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Codes Promo</li>
                        </ol>
                    </div>
                </div>

                <!-- Boutons d'Action -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#promoModal" id="addPromoBtn">
                            <i class="fa fa-plus"></i> Ajouter un Code Promo
                        </button>
                    </div>
                </div>

                <!-- Affichage des messages (Succès/Erreur/Warning) -->
                <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>

                <!-- Tableau des Codes Promo -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Liste des Codes Promo</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Code</th>
                                                <th>Description</th>
                                                <th>Type</th>
                                                <th>Valeur</th>
                                                <th>Min. Panier</th>
                                                <th>Expiration</th>
                                                <th>Actif</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($promo_codes)): ?>
                                                <?php foreach ($promo_codes as $promo):
                                                    $expiry_date_value = ($promo['expiry_date'] !== null) ? htmlspecialchars($promo['expiry_date']) : '';
                                                ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($promo['code']); ?></td>
                                                        <td><?php echo htmlspecialchars($promo['description'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($promo['type']); ?></td>
                                                        <td><?php echo htmlspecialchars($promo['value']); ?></td>
                                                        <td><?php echo htmlspecialchars($promo['min_cart_value'] ?? 'N/A'); ?></td>
                                                        <td><?php echo $expiry_date_value; ?></td>
                                                        <td>
                                                            <span class="label <?php echo ($promo['is_active']) ? 'label-success' : 'label-default'; ?>">
                                                                <?php echo ($promo['is_active']) ? 'Actif' : 'Inactif'; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-primary btn-xs edit-promo-btn"
                                                                        data-id="<?php echo $promo['id']; ?>"
                                                                        data-code="<?php echo htmlspecialchars($promo['code']); ?>"
                                                                        data-description="<?php echo htmlspecialchars($promo['description'] ?? ''); ?>"
                                                                        data-type="<?php echo htmlspecialchars($promo['type']); ?>"
                                                                        data-value="<?php echo htmlspecialchars($promo['value']); ?>"
                                                                        data-min-cart="<?php echo htmlspecialchars($promo['min_cart_value'] ?? ''); ?>"
                                                                        data-expiry="<?php echo $expiry_date_value; ?>"
                                                                        data-active="<?php echo $promo['is_active']; ?>"
                                                                        data-toggle="modal" data-target="#promoModal"
                                                                        title="Modifier" data-toggle="tooltip">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                                <a class="btn btn-danger btn-xs" href="S_delete_promo.php?id=<?php echo $promo['id']; ?>"
                                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce code promo ?');"
                                                                   data-toggle="tooltip" title="Supprimer">
                                                                    <i class="fa fa-trash-o"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">Aucun code promo trouvé.</td>
                                                </tr>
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

        <!-- Modal Ajouter/Modifier Code Promo -->
        <div class="modal fade" id="promoModal" tabindex="-1" role="dialog" aria-labelledby="promoModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="post" action="S_save_promo.php" id="promoForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="promoModalLabel">Ajouter un Code Promo</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="promo_id" id="promo_id" value="">
                            <div class="form-group">
                                <label for="promo_code">Code *</label>
                                <input type="text" class="form-control" id="promo_code" name="code" placeholder="Ex: SUMMER20" required>
                            </div>
                            <div class="form-group">
                                <label for="promo_description">Description</label>
                                <textarea class="form-control" id="promo_description" name="description" rows="3" placeholder="Description interne pour l'admin"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="promo_type">Type de réduction *</label>
                                <select class="form-control" id="promo_type" name="type" required>
                                    <option value="percentage">Pourcentage</option>
                                    <option value="fixed">Montant Fixe</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="promo_value">Valeur *</label>
                                <input type="number" step="0.01" min="0.01" class="form-control" id="promo_value" name="value" placeholder="Ex: 10 pour 10%, ou 25 pour 25 XOF" required>
                            </div>
                            <div class="form-group">
                                <label for="promo_min_cart">Montant Minimum Panier</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="promo_min_cart" name="min_cart_value" placeholder="Optionnel: ex: 50 pour minimum 50 XOF">
                            </div>
                            <div class="form-group">
                                <label for="promo_expiry">Date d'Expiration</label>
                                <input type="date" class="form-control" id="promo_expiry" name="expiry_date">
                            </div>
                            <div class="form-group">
                                <label for="promo_active">Actif</label>
                                <select class="form-control" id="promo_active" name="is_active">
                                    <option value="1">Oui</option>
                                    <option value="0">Non</option>
                                </select>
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

    </section>

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // Reset de la modale quand on l'ouvre (que ce soit pour ajout ou edit)
            $('#promoModal').on('show.bs.modal', function (event) {
              var button = $(event.relatedTarget); // Element qui a déclenché la modale
              var isEdit = button.hasClass('edit-promo-btn');
              var modal = $(this);

              modal.find('.modal-title').text(isEdit ? 'Modifier Code Promo' : 'Ajouter Code Promo');
              modal.find('form')[0].reset(); // Vider le formulaire
              modal.find('#promo_id').val(''); // Vider le champ caché

              // Si c'est une édition, pré-remplir les champs
              if (isEdit) {
                modal.find('#promo_id').val(button.data('id'));
                modal.find('#promo_code').val(button.data('code'));
                modal.find('#promo_description').val(button.data('description'));
                modal.find('#promo_type').val(button.data('type'));
                modal.find('#promo_value').val(button.data('value'));
                modal.find('#promo_min_cart').val(button.data('min-cart'));
                modal.find('#promo_expiry').val(button.data('expiry'));
                modal.find('#promo_active').val(button.data('active'));
              }
            })

             // Reset quand la modale est fermée (pour être sûr)
             .on('hidden.bs.modal', function () {
                $(this).find('form')[0].reset();
                $(this).find('#promo_id').val('');
            });
        });
    </script>

</body>
</html>