<?php
// --- session_start() (convention) ---
session_start();

// --- Connexion BDD et Vérification d'accès ---
require_once('../connect_data.php'); // Contient $pdo ou $bdd
require_once('S_include_acces.php'); // Vérifie si l'admin est connecté

// Choisir la connexion à utiliser (adaptez selon votre fichier connect_data.php)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Variable pour activer le lien du menu courant
$active_page = 'gestion_partenaires';

// --- Récupération des données ---
$partenaires = [];
$error_db = '';

if ($db_connection) {
    try {
        // Récupérer les partenaires existants
        $stmt_partenaires = $db_connection->query('SELECT id, nom, logo, lien, etat FROM partenaires ORDER BY id DESC');
        $partenaires = $stmt_partenaires->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        error_log("Erreur SQL dans gestion_partenaires.php: " . $e->getMessage());
        $error_db = "Erreur lors de la récupération des données.";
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
    <meta name="author" content="Votre Nom ou Votre Organisation">
    <link rel="shortcut icon" href="img/favicon.png">

    <title>Admin - Gestion des Partenaires</title>

    <!-- Liens CSS (Bootstrap 3 & NiceAdmin) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">

    <!-- Styles spécifiques -->
    <style>
        .mb-3 { margin-bottom: 15px; }
        .mt-3 { margin-top: 15px; }
        .mr-2 { margin-right: 10px; }
        .action-buttons { margin-bottom: 20px; }
        .table > thead > tr > th,
        .table > tbody > tr > td { vertical-align: middle; }
        .img-preview-small { max-height: 60px; max-width: 100px; border: 1px solid #ddd; }
        .img-preview-modal { max-height: 100px; max-width: 100%; margin-top: 10px; display: none; border: 1px solid #ddd; padding: 2px; }
        .status-toggle-btn .fa-toggle-on { color: #5cb85c; } /* Vert pour actif */
        .status-toggle-btn .fa-toggle-off { color: #aaa; } /* Gris pour inactif */
        form input[type=file]{ display: block; }
    </style>
</head>

<body>
    <section id="container" class="">
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-handshake-o"></i> Gestion des Partenaires</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li><i class="fa fa-desktop"></i> Gestion Design</li>
                            <li class="active">Gestion des Partenaires</li>
                        </ol>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="gestion_slide.php">Caroussel Banner</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_banners.php">Banners Home</a></li>
                            <li><i class="fa fa-home"></i><a href="presentation_product.php">Presentation product</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_benefits.php">Gestions Bénéfits</a></li>
                             <li><i class="fa fa-home"></i><a href="gestion_partenaires.php">Gestions Partenaires</a></li>
                        </ol>
                    </div>
                </div>

                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#partenaireModal" id="addPartenaireBtn">
                            <i class="fa fa-plus"></i> Ajouter un Partenaire
                        </button>
                    </div>
                </div>

                <?php if (!empty($error_db)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                <?php endif; ?>

                <?php
                // Affichage des messages de session (Flash Messages)
                $success_msg = '';
                $error_msg = '';
                $warning_msg = '';

                if (isset($_SESSION['success_message'])) {
                    $success_msg = $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                }
                if (isset($_SESSION['error_message'])) {
                    $error_msg = $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
                }
                if (isset($_SESSION['warning_message'])) {
                    $warning_msg = $_SESSION['warning_message'];
                    unset($_SESSION['warning_message']);
                }

                if (!empty($success_msg)): ?>
                    <div class="alert alert-success alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($warning_msg)): ?>
                    <div class="alert alert-warning alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <?php echo $warning_msg; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">
                                Liste des Partenaires
                            </header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-advance table-hover">
                                        <thead>
                                            <tr>
                                                <th><i class="fa fa-image"></i> Logo</th>
                                                <th><i class="fa fa-building"></i> Nom</th>
                                                <th><i class="fa fa-link"></i> Lien</th>
                                                <th><i class="fa fa-check-circle"></i> État</th>
                                                <th><i class="fa fa-cogs"></i> Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($partenaires)): ?>
                                                <?php foreach ($partenaires as $partenaire):
                                                    $logo_path = 'img/partenaires/' . htmlspecialchars($partenaire['logo'] ?? 'default.png'); // Chemin image
                                                    $logo_url = file_exists($logo_path) ? $logo_path : 'img/default-placeholder.png'; // Image par défaut
                                                    $is_active = ($partenaire['etat'] === 'active');
                                                ?>
                                                    <tr>
                                                        <td><img src="<?php echo $logo_url; ?>" alt="Logo Partenaire" class="img-preview-small"></td>
                                                        <td><?php echo htmlspecialchars($partenaire['nom']); ?></td>
                                                        <td><a href="<?php echo htmlspecialchars($partenaire['lien']); ?>" target="_blank"><?php echo htmlspecialchars($partenaire['lien']); ?></a></td>
                                                        <td>
                                                            <button type="button"
                                                                    class="btn btn-default btn-xs status-toggle-btn"
                                                                    data-id="<?php echo $partenaire['id']; ?>"
                                                                    data-current-status="<?php echo $partenaire['etat']; ?>"
                                                                    title="<?php echo $is_active ? 'Désactiver' : 'Activer'; ?>"
                                                                    data-toggle="tooltip" data-placement="top">
                                                                <i class="fa <?php echo $is_active ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                                                                <span class="status-text"><?php echo $is_active ? 'Actif' : 'Inactif'; ?></span>
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button"
                                                                        class="btn btn-primary btn-xs edit-partenaire-btn"
                                                                        data-id="<?php echo $partenaire['id']; ?>"
                                                                        data-nom="<?php echo htmlspecialchars($partenaire['nom']); ?>"
                                                                        data-lien="<?php echo htmlspecialchars($partenaire['lien']); ?>"
                                                                        data-logo="<?php echo $logo_url; ?>"
                                                                        title="Modifier" data-toggle="tooltip">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                                <a class="btn btn-danger btn-xs"
                                                                   href="S_delete_partenaire.php?delete=<?php echo $partenaire['id']; ?>"
                                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce partenaire ?');"
                                                                   title="Supprimer" data-toggle="tooltip">
                                                                    <i class="fa fa-trash-o"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">Aucun partenaire trouvé.</td>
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

        <!-- Modale Ajout/Modification Partenaire -->
        <div class="modal fade" id="partenaireModal" tabindex="-1" role="dialog" aria-labelledby="partenaireModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_ajout_partenaire.php" method="post" enctype="multipart/form-data" id="partenaireForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="partenaireModalLabel">Ajouter un Partenaire</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="partenaire_id" id="partenaire_id" value="">

                            <div class="form-group">
                                <label for="partenaire_nom">Nom du Partenaire *</label>
                                <input type="text" class="form-control" id="partenaire_nom" name="nom" placeholder="Nom du partenaire" required>
                            </div>

                            <div class="form-group">
                                <label for="partenaire_lien">Lien du Site Web *</label>
                                <input type="url" class="form-control" id="partenaire_lien" name="lien" placeholder="https://www.exemple.com" required>
                            </div>

                            <div class="form-group">
                                <label for="partenaire_logo">Logo *</label>
                                <input type="file" class="form-control-file" id="partenaire_logo" name="logo" accept="image/jpeg, image/png, image/gif, image/webp" required>
                                <small class="help-block">Sélectionnez le logo du partenaire.</small>
                                <img src="#" alt="Aperçu Logo" class="img-preview-modal" id="imagePreviewModal" />
                            </div>
                            <small class="text-muted">* Champs obligatoires.</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer le Partenaire</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

            // --- Gestion Modale Partenaire (Ajout/Modification) ---

            $('#addPartenaireBtn').on('click', function() {
                $('#partenaireModalLabel').text('Ajouter un Partenaire');
                $('#partenaireForm')[0].reset();
                $('#partenaire_id').val('');
                $('#imagePreviewModal').hide().attr('src', '#');
                $('#partenaire_logo').prop('required', true);
            });

            $('.edit-partenaire-btn').on('click', function() {
                var partenaireId = $(this).data('id');
                var nom = $(this).data('nom');
                var lien = $(this).data('lien');
                var logoUrl = $(this).data('logo');

                $('#partenaireModalLabel').text('Modifier le Partenaire');
                $('#partenaireForm')[0].reset();

                $('#partenaire_id').val(partenaireId);
                $('#partenaire_nom').val(nom);
                $('#partenaire_lien').val(lien);

                if (logoUrl && logoUrl !== '#') {
                    $('#imagePreviewModal').attr('src', logoUrl).show();
                } else {
                    $('#imagePreviewModal').hide().attr('src', '#');
                }
                $('#partenaire_logo').prop('required', false);

                $('#partenaireModal').modal('show');
            });

            $('#partenaire_logo').on('change', function(event) {
                var preview = $('#imagePreviewModal');
                if (event.target.files && event.target.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        preview.attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(event.target.files[0]);
                } else {
                    var originalImage = $('.edit-partenaire-btn[data-id="'+$('#partenaire_id').val()+'"]').data('logo');
                     if($('#partenaire_id').val() && originalImage && originalImage !== '#'){
                         preview.attr('src', originalImage).show();
                     } else {
                        preview.hide().attr('src', '#');
                     }
                }
            });

            $('#partenaireModal').on('hidden.bs.modal', function () {
                $('#partenaireForm')[0].reset();
                $('#partenaire_id').val('');
                $('#imagePreviewModal').hide().attr('src', '#');
                $('#partenaire_logo').prop('required', true);
            });

            // --- Gestion du Statut (Actif/Inactif) ---
            $('.status-toggle-btn').on('click', function() {
                var $button = $(this);
                var partenaireId = $button.data('id');
                var currentStatus = $button.data('current-status');
                var newStatus = (currentStatus === 'active' ? 'neutre' : 'active');

                if (!confirm('Voulez-vous vraiment changer le statut de ce partenaire ?')) {
                    return;
                }

                $button.prop('disabled', true).find('i').removeClass('fa-toggle-on fa-toggle-off').addClass('fa-spinner fa-spin');

                $.ajax({
                    url: 'S_toggle_partenaire_status.php', // ** CRÉER CE FICHIER PHP **
                    type: 'POST',
                    data: {
                        id: partenaireId,
                        etat: newStatus
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            var $icon = $button.find('i');
                            var $text = $button.find('.status-text');
                            if (newStatus === 'active') {
                                $icon.removeClass('fa-spinner fa-spin fa-toggle-off').addClass('fa-toggle-on');
                                $text.text('Actif');
                                $button.attr('title', 'Désactiver').tooltip('fixTitle').tooltip('show');
                            } else {
                                $icon.removeClass('fa-spinner fa-spin fa-toggle-on').addClass('fa-toggle-off');
                                $text.text('Inactif');
                                $button.attr('title', 'Activer').tooltip('fixTitle').tooltip('show');
                            }
                            $button.data('current-status', newStatus);
                        } else {
                            alert('Erreur : ' + response.message);
                             $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus === 'active' ? 'fa-toggle-on' : 'fa-toggle-off');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Erreur de communication avec le serveur : ' + textStatus);
                         $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus === 'active' ? 'fa-toggle-on' : 'fa-toggle-off');
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                    }
                });
            });
        });
    </script>
</body>
</html>