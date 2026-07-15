<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

// Utiliser la connexion existante
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$active_page = 'gestion_banners'; // Pour le menu actif

// --- Récupération des données ---
$all_banners = [];
$error_db = '';
$banner_image_path_prefix = 'img/banners/'; // Même préfixe que sur la homepage

if ($db_connection) {
    try {
        // Récupérer TOUTES les bannières pour la gestion
        $stmt = $db_connection->query("SELECT id, title, image_filename, link_url, sort_order, is_active FROM home_banners ORDER BY sort_order ASC");
        $all_banners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Erreur SQL dans gestion_banners.php: " . $e->getMessage());
        $error_db = "Erreur lors de la récupération des bannières.";
    }
} else {
    $error_db = "Erreur: Connexion à la base de données non disponible.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Bannières Accueil</title>

    <!-- Liens CSS (Bootstrap 3 & NiceAdmin - Similaire à gestion_slide) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">

    <!-- Style additionnel -->
    <style>
        .mb-3 { margin-bottom: 15px; }
        .mt-3 { margin-top: 15px; }
        .mr-2 { margin-right: 10px; }
        .action-buttons { margin-bottom: 20px; }
        .table > thead > tr > th,
        .table > tbody > tr > td { vertical-align: middle; }
        .img-preview-small { max-height: 50px; max-width: 100px; border: 1px solid #ddd; }
        .img-preview-modal { max-height: 150px; max-width: 100%; margin-top: 10px; display: none; border: 1px solid #ddd; padding: 2px; }
        .status-toggle-btn .fa-toggle-on { color: #5cb85c; }
        .status-toggle-btn .fa-toggle-off { color: #aaa; }
        .sort-handle { cursor: move; color: #ccc; margin-right: 5px; display:none; /* TODO: Implement drag-drop sorting */ }
        form input[type=file]{
            display: block;
        }
    </style>
</head>
<body>
    <section id="container" class="">
        <!-- Header -->
        <?php require_once('S_include_header_admin.php'); ?>
        <!-- Sidebar -->
        <?php require_once('menu.php'); // Assurez-vous que $active_page est utilisé ici ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-columns"></i> Gestion des Bannières d'Accueil</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li><i class="fa fa-desktop"></i>Gestion Design</li>
                            <li class="active">Bannières Accueil</li>
                        </ol>
                    </div>
                </div>

                <!-- Boutons d'Action -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#bannerModal" id="addBannerBtn">
                            <i class="fa fa-plus"></i> Ajouter une Bannière
                        </button>
                        <!-- TODO: Bouton pour sauvegarder l'ordre si drag-drop est implémenté -->
                    </div>
                </div>

                <!-- Affichage Erreurs/Messages Session -->
                <?php if (!empty($error_db)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                <?php endif; ?>
                <?php // --- Affichage des messages de session ---
                    $success_msg = ''; $error_msg = ''; $warning_msg = '';
                    if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); }
                    if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); }
                    if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); }
                    if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; ?>
                    <?php if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; ?>
                    <?php if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>
                <?php // --- Fin Affichage des messages --- ?>

                <!-- Tableau des Bannières -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Liste des Bannières</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <!-- <th><i class="fa fa-arrows-v"></i></th> TODO: Drag Handle -->
                                                <th>Image</th>
                                                <th>Titre</th>
                                                <th>Lien URL</th>
                                                <th>Ordre</th>
                                                <th>État</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="bannerTableBody"> <!-- TODO: Add ID for potential drag-drop -->
                                            <?php if (!empty($all_banners)): ?>
                                                <?php foreach ($all_banners as $banner):
                                                    $img_url = $banner_image_path_prefix . htmlspecialchars($banner['image_filename']);
                                                    $is_active = (bool)$banner['is_active'];
                                                ?>
                                                    <tr data-banner-id="<?php echo $banner['id']; ?>">
                                                        <!-- <td><i class="fa fa-arrows-v sort-handle"></i></td> -->
                                                        <td><img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($banner['title']); ?>" class="img-preview-small"></td>
                                                        <td><?php echo htmlspecialchars($banner['title']); ?></td>
                                                        <td><a href="<?php echo htmlspecialchars($banner['link_url']); ?>" target="_blank" title="<?php echo htmlspecialchars($banner['link_url']); ?>"><?php echo htmlspecialchars(substr($banner['link_url'], 0, 40)) . (strlen($banner['link_url']) > 40 ? '...' : ''); ?></a></td>
                                                        <td><?php echo $banner['sort_order']; ?></td>
                                                        <td>
                                                            <button type="button"
                                                                    class="btn btn-default btn-xs status-toggle-btn"
                                                                    data-id="<?php echo $banner['id']; ?>"
                                                                    data-current-status="<?php echo $banner['is_active']; ?>"
                                                                    title="<?php echo $is_active ? 'Désactiver' : 'Activer'; ?>"
                                                                    data-toggle="tooltip" data-placement="top">
                                                                <i class="fa <?php echo $is_active ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-primary btn-xs edit-banner-btn"
                                                                    data-id="<?php echo $banner['id']; ?>"
                                                                    data-title="<?php echo htmlspecialchars($banner['title']); ?>"
                                                                    data-link="<?php echo htmlspecialchars($banner['link_url']); ?>"
                                                                    data-order="<?php echo $banner['sort_order']; ?>"
                                                                    data-active="<?php echo $banner['is_active']; ?>"
                                                                    data-image="<?php echo $img_url; ?>"
                                                                    title="Modifier" data-toggle="tooltip">
                                                                <i class="fa fa-pencil"></i>
                                                            </button>
                                                            <a class="btn btn-danger btn-xs" href="S_delete_banner.php?id=<?php echo $banner['id']; ?>"
                                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette bannière ?');"
                                                               title="Supprimer" data-toggle="tooltip">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="6" class="text-center">Aucune bannière configurée.</td></tr>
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

        <!-- Modale Ajout/Modification Bannière -->
        <div class="modal fade" id="bannerModal" tabindex="-1" role="dialog" aria-labelledby="bannerModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_save_banner.php" method="post" enctype="multipart/form-data" id="bannerForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="bannerModalLabel">Ajouter une Bannière</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="banner_id" id="banner_id" value="">

                            <div class="form-group">
                                <label for="banner_title">Titre *</label>
                                <input type="text" class="form-control" id="banner_title" name="title" placeholder="Texte affiché sur la bannière" required>
                            </div>

                            <div class="form-group">
                                <label for="banner_link">Lien URL *</label>
                                <input type="url" class="form-control" id="banner_link" name="link_url" placeholder="Ex: shop.php?categorie=all-abaya ou https://..." required>
                            </div>

                            <div class="form-group">
                                <label for="banner_image">Image *</label>
                                <input type="file" class="form-control-file" id="banner_image" name="banner_image" accept="image/*">
                                <small class="help-block" id="imageHelpBlock">Nouvelle image (requis pour ajout).</small>
                                <img src="#" alt="Aperçu" class="img-preview-modal" id="imagePreviewModal" />
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="banner_order">Ordre d'affichage</label>
                                        <input type="number" class="form-control" id="banner_order" name="sort_order" value="0" min="0">
                                        <small class="help-block">Plus petit = affiché en premier.</small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                         <label for="banner_active">État</label>
                                         <select name="is_active" id="banner_active" class="form-control">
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
     <!-- TODO: Ajouter jQuery UI si implémentation drag-drop pour sort order -->
     <!-- <script src="js/jquery-ui-1.10.4.min.js"></script> -->

    <!-- Script personnalisé -->
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // --- Gestion Modale Bannière ---
            function resetBannerModal() {
                $('#bannerModalLabel').text('Ajouter une Bannière');
                $('#bannerForm')[0].reset();
                $('#banner_id').val('');
                $('#imagePreviewModal').hide().attr('src', '#');
                $('#banner_image').prop('required', true); // Requis pour ajout
                $('#imageHelpBlock').text('Nouvelle image (requis pour ajout).');
                 $('#banner_active').val('1'); // Remettre Actif par défaut
                 $('#banner_order').val('0'); // Remettre ordre 0 par défaut
            }

            $('#addBannerBtn').on('click', resetBannerModal);

            $('.edit-banner-btn').on('click', function() {
                resetBannerModal(); // Start fresh
                $('#bannerModalLabel').text('Modifier la Bannière');

                // Populate data
                $('#banner_id').val($(this).data('id'));
                $('#banner_title').val($(this).data('title'));
                $('#banner_link').val($(this).data('link'));
                $('#banner_order').val($(this).data('order'));
                $('#banner_active').val($(this).data('active')); // Définit l'option du select

                // Image preview and requirement
                var currentImageUrl = $(this).data('image');
                if (currentImageUrl && currentImageUrl !== '#') {
                    $('#imagePreviewModal').attr('src', currentImageUrl).show();
                }
                $('#banner_image').prop('required', false); // Non requis pour modif
                $('#imageHelpBlock').text('Laisser vide pour conserver l\'image actuelle.');

                $('#bannerModal').modal('show');
            });

            // Image preview in modal
            $('#banner_image').on('change', function(event) {
                var preview = $('#imagePreviewModal');
                if (event.target.files && event.target.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) { preview.attr('src', e.target.result).show(); }
                    reader.readAsDataURL(event.target.files[0]);
                } else {
                    // Revert to original if editing and file selection cancelled
                    var originalImage = $('.edit-banner-btn[data-id="'+$('#banner_id').val()+'"]').data('image');
                    if($('#banner_id').val() && originalImage && originalImage !== '#'){
                         preview.attr('src', originalImage).show();
                    } else { preview.hide().attr('src', '#'); }
                }
            });

            $('#bannerModal').on('hidden.bs.modal', resetBannerModal);


            // --- Gestion Statut via AJAX ---
             $('.status-toggle-btn').on('click', function() {
                var $button = $(this);
                var bannerId = $button.data('id');
                var currentStatus = $button.data('current-status');
                var newStatus = (currentStatus == 1 ? 0 : 1); // Toggle 0 and 1

                $button.prop('disabled', true).find('i').removeClass('fa-toggle-on fa-toggle-off').addClass('fa-spinner fa-spin');

                $.ajax({
                    url: 'S_toggle_banner_status.php', // ** CRÉER CE FICHIER **
                    type: 'POST',
                    data: { id: bannerId, is_active: newStatus },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var $icon = $button.find('i');
                             if (newStatus == 1) {
                                $icon.removeClass('fa-spinner fa-spin fa-toggle-off').addClass('fa-toggle-on');
                                $button.attr('title', 'Désactiver').tooltip('fixTitle'); //.tooltip('show');
                             } else {
                                $icon.removeClass('fa-spinner fa-spin fa-toggle-on').addClass('fa-toggle-off');
                                $button.attr('title', 'Activer').tooltip('fixTitle'); //.tooltip('show');
                             }
                            $button.data('current-status', newStatus);
                        } else {
                            alert('Erreur : ' + (response.message || 'Impossible de changer le statut.'));
                            $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus == 1 ? 'fa-toggle-on' : 'fa-toggle-off');
                        }
                    },
                    error: function() {
                        alert('Erreur de communication serveur.');
                        $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus == 1 ? 'fa-toggle-on' : 'fa-toggle-off');
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                        // Trigger tooltip update manually if needed after dynamic title change
                        // $button.tooltip('hide').tooltip('fixTitle').tooltip('show');
                    }
                });
            });

             // --- TODO: Drag and Drop Sort Order ---
             // Requires jQuery UI Sortable
             // $('#bannerTableBody').sortable({
             //    handle: '.sort-handle', // Element to initiate drag
             //    placeholder: 'sort-placeholder', // CSS class for placeholder
             //    update: function(event, ui) {
             //        var sortedIds = $(this).sortable('toArray', { attribute: 'data-banner-id' });
             //        // Now send 'sortedIds' array via AJAX to a new script (e.g., S_update_banner_order.php)
             //        // to update the 'sort_order' column in the database.
             //        console.log(sortedIds); // For testing
             //         // $.post('S_update_banner_order.php', { order: sortedIds });
             //    }
             // });

        });
    </script>

</body>
</html>