<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$active_page = 'gestion_benefits';

// --- Récupération des données ---
$all_benefits = [];
$error_db = '';
if ($db_connection) {
    try {
        $stmt = $db_connection->query("SELECT id, icon_class, title, description, sort_order, is_active FROM benefits ORDER BY sort_order ASC");
        $all_benefits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { /* ... gestion erreur ... */ }
} else { /* ... gestion erreur connexion ... */ }

// --- Liste d'icônes Font Awesome (Exemple - Version 4 ou 5/6 Free) ---
// Complétez ou adaptez cette liste selon vos besoins et la version de FA utilisée
// Stocker la classe complète (ex: 'fas fa-truck' pour v5/6, 'fa-truck' pour v4)
$fa_icons = [
    // Transport & Livraison
    'fa-truck' => 'Camion (fa-truck)',
    'fa-shipping-fast' => 'Livraison Rapide (fa-shipping-fast)', // v5+
    'fa-dolly' => 'Chariot (fa-dolly)', // v5+
    'fa-plane' => 'Avion (fa-plane)',
    'fa-globe' => 'Globe (fa-globe)',
    'fa-dhl' => 'DHL (fa-dhl)', // Marque
    'fa-fedex' => 'FedEx (fa-fedex)', // Marque
    'fa-ups' => 'UPS (fa-ups)', // Marque
    // Paiement & Sécurité
    'fa-credit-card' => 'Carte Crédit (fa-credit-card)',
    'fa-cc-mastercard' => 'Mastercard (fa-cc-mastercard)', // Marque
    'fa-cc-visa' => 'Visa (fa-cc-visa)', // Marque
    'fa-cc-paypal' => 'Paypal (fa-cc-paypal)', // Marque
    'fa-lock' => 'Cadenas (fa-lock)',
    'fa-shield-alt' => 'Bouclier (fa-shield-alt)', // v5+
    // Support & Contact
    'fa-headset' => 'Casque Audio (fa-headset)', // v5+
    'fa-phone' => 'Téléphone (fa-phone)',
    'fa-envelope' => 'Enveloppe (fa-envelope)',
    'fa-comments' => 'Bulles Tchat (fa-comments)',
    // Divers E-commerce
    'fa-gift' => 'Cadeau (fa-gift)',
    'fa-tag' => 'Étiquette Prix (fa-tag)',
    'fa-tags' => 'Étiquettes Prix (fa-tags)',
    'fa-percent' => 'Pourcentage (fa-percent)',
    'fa-undo' => 'Retour (fa-undo)',
    'fa-check-circle' => 'Coche Cercle (fa-check-circle)',
    'fa-star' => 'Étoile (fa-star)',
    'fa-thumbs-up' => 'Pouce Haut (fa-thumbs-up)',
    'fa-info-circle' => 'Info Cercle (fa-info-circle)',
];
// Trier les icônes par nom pour le select
asort($fa_icons);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Atouts/Bénéfices</title>
    <!-- CSS (Similaire à gestion_banners.php) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" /> <!-- Assurez-vous que la version correspond aux icônes -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
    <style>
        /* Styles (similaires à gestion_banners) */
        .mb-3 { margin-bottom: 15px; } .mt-3 { margin-top: 15px; } .mr-2 { margin-right: 10px; }
        .action-buttons { margin-bottom: 20px; } .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; }
        .icon-preview { font-size: 1.5em; min-width: 30px; text-align: center; }
        .status-toggle-btn .fa-toggle-on { color: #5cb85c; } .status-toggle-btn .fa-toggle-off { color: #aaa; }
    </style>
</head>
<body>
    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-star"></i> Gestion des Atouts/Bénéfices</h3>
                        <ol class="breadcrumb">
                             <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                             <li><i class="fa fa-desktop"></i>Gestion Design</li>
                             <li class="active">Atouts/Bénéfices</li>
                        </ol>
                    </div>
                </div>

                <!-- Boutons Action -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#benefitModal" id="addBenefitBtn">
                            <i class="fa fa-plus"></i> Ajouter un Atout
                        </button>
                    </div>
                </div>

                <!-- Affichage Messages Session -->
                 <?php // --- Code PHP pour afficher les messages $_SESSION --- (Identique à gestion_banners)
                    $success_msg = ''; $error_msg = ''; $warning_msg = '';
                    if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); }
                    if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); }
                    if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); }
                    if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; ?>
                    <?php if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; ?>
                    <?php if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>
                 <?php // --- Fin Affichage Messages --- ?>


                <!-- Tableau des Atouts -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Liste des Atouts</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Icône</th>
                                                <th>Titre</th>
                                                <th>Description</th>
                                                <th>Ordre</th>
                                                <th>État</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php if (!empty($all_benefits)): ?>
                                                <?php foreach ($all_benefits as $benefit):
                                                    $is_active = (bool)$benefit['is_active'];
                                                ?>
                                                    <tr>
                                                        <td class="icon-preview"><i class="fa <?php echo htmlspecialchars($benefit['icon_class']); ?>"></i></td>
                                                        <td><?php echo htmlspecialchars($benefit['title']); ?></td>
                                                        <td><?php echo htmlspecialchars($benefit['description']); ?></td>
                                                        <td><?php echo $benefit['sort_order']; ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-default btn-xs status-toggle-btn"
                                                                    data-id="<?php echo $benefit['id']; ?>"
                                                                    data-current-status="<?php echo $benefit['is_active']; ?>"
                                                                    title="<?php echo $is_active ? 'Désactiver' : 'Activer'; ?>"
                                                                    data-toggle="tooltip">
                                                                <i class="fa <?php echo $is_active ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                                                            </button>
                                                        </td>
                                                        <td>
                                                             <button type="button" class="btn btn-primary btn-xs edit-benefit-btn"
                                                                    data-id="<?php echo $benefit['id']; ?>"
                                                                    data-title="<?php echo htmlspecialchars($benefit['title']); ?>"
                                                                    data-description="<?php echo htmlspecialchars($benefit['description']); ?>"
                                                                    data-icon="<?php echo htmlspecialchars($benefit['icon_class']); ?>"
                                                                    data-order="<?php echo $benefit['sort_order']; ?>"
                                                                    data-active="<?php echo $benefit['is_active']; ?>"
                                                                    title="Modifier" data-toggle="tooltip">
                                                                <i class="fa fa-pencil"></i>
                                                            </button>
                                                            <a class="btn btn-danger btn-xs" href="S_delete_benefit.php?id=<?php echo $benefit['id']; ?>"
                                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet atout ?');"
                                                               title="Supprimer" data-toggle="tooltip">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                 <?php endforeach; ?>
                                             <?php else: ?>
                                                 <tr><td colspan="6" class="text-center">Aucun atout configuré.</td></tr>
                                             <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </section> <!-- /.wrapper -->
        </section> <!-- /#main-content -->

        <!-- Modale Ajout/Modification Atout -->
        <div class="modal fade" id="benefitModal" tabindex="-1" role="dialog" aria-labelledby="benefitModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_save_benefit.php" method="post" id="benefitForm">
                        <div class="modal-header">
                             <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                             <h4 class="modal-title" id="benefitModalLabel">Ajouter un Atout</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="benefit_id" id="benefit_id" value="">

                            <div class="form-group">
                                <label for="benefit_icon">Icône *</label>
                                <select class="form-control" id="benefit_icon" name="icon_class" required>
                                    <option value="">-- Sélectionner une icône --</option>
                                    <?php foreach ($fa_icons as $class => $label): ?>
                                        <option value="<?php echo htmlspecialchars($class); ?>">
                                            <?php echo htmlspecialchars($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="help-block">Choisir une icône dans la liste (Font Awesome).</small>
                            </div>

                             <div class="form-group">
                                 <label for="benefit_title">Titre *</label>
                                 <input type="text" class="form-control" id="benefit_title" name="title" placeholder="Ex: Livraison" required>
                             </div>

                             <div class="form-group">
                                 <label for="benefit_description">Description</label>
                                 <textarea class="form-control" id="benefit_description" name="description" rows="2" placeholder="Ex: rapide et securisé"></textarea>
                             </div>

                             <div class="row">
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                         <label for="benefit_order">Ordre d'affichage</label>
                                         <input type="number" class="form-control" id="benefit_order" name="sort_order" value="0" min="0">
                                     </div>
                                 </div>
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                          <label for="benefit_active">État</label>
                                          <select name="is_active" id="benefit_active" class="form-control">
                                              <option value="1">Actif</option>
                                              <option value="0">Inactif</option>
                                          </select>
                                      </div>
                                 </div>
                             </div>
                              <small class="text-muted">* Champs obligatoires.</small>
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
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>
    <!-- Script personnalisé -->
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // --- Gestion Modale Atout ---
            function resetBenefitModal() {
                $('#benefitModalLabel').text('Ajouter un Atout');
                $('#benefitForm')[0].reset();
                $('#benefit_id').val('');
                 $('#benefit_icon').val(''); // Sélectionner l'option vide
                 $('#benefit_active').val('1');
                 $('#benefit_order').val('0');
            }

            $('#addBenefitBtn').on('click', resetBenefitModal);

            $('.edit-benefit-btn').on('click', function() {
                resetBenefitModal();
                $('#benefitModalLabel').text('Modifier l\'Atout');

                // Populate data
                $('#benefit_id').val($(this).data('id'));
                $('#benefit_title').val($(this).data('title'));
                $('#benefit_description').val($(this).data('description'));
                $('#benefit_icon').val($(this).data('icon')); // Sélectionne l'option correspondante
                $('#benefit_order').val($(this).data('order'));
                $('#benefit_active').val($(this).data('active'));

                $('#benefitModal').modal('show');
            });

            $('#benefitModal').on('hidden.bs.modal', resetBenefitModal);

            // --- Gestion Statut via AJAX ---
            $('.status-toggle-btn').on('click', function() {
                var $button = $(this); var benefitId = $button.data('id');
                var currentStatus = $button.data('current-status'); var newStatus = (currentStatus == 1 ? 0 : 1);
                $button.prop('disabled', true).find('i').removeClass('fa-toggle-on fa-toggle-off').addClass('fa-spinner fa-spin');

                $.ajax({
                    url: 'S_toggle_benefit_status.php', // ** CRÉER CE FICHIER **
                    type: 'POST', data: { id: benefitId, is_active: newStatus }, dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var $icon = $button.find('i');
                            if (newStatus == 1) { $icon.removeClass('fa-spinner fa-spin fa-toggle-off').addClass('fa-toggle-on'); $button.attr('title', 'Désactiver').tooltip('fixTitle');}
                            else { $icon.removeClass('fa-spinner fa-spin fa-toggle-on').addClass('fa-toggle-off'); $button.attr('title', 'Activer').tooltip('fixTitle');}
                            $button.data('current-status', newStatus);
                        } else { alert('Erreur: ' + (response.message || 'Impossible de changer le statut.')); $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus == 1 ? 'fa-toggle-on' : 'fa-toggle-off'); }
                    },
                    error: function() { alert('Erreur communication serveur.'); $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus == 1 ? 'fa-toggle-on' : 'fa-toggle-off'); },
                    complete: function() { $button.prop('disabled', false); }
                });
            });
        });
    </script>
</body>
</html>