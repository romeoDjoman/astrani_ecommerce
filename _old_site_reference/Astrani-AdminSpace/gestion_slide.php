<?php
// Utiliser session_start() (convention)
session_start();

// --- Connexion BDD et Vérification d'accès ---
require_once('../connect_data.php'); // Contient $pdo ou $bdd
require_once('S_include_acces.php'); // Vérifie si l'admin est connecté

// Utiliser $pdo si disponible, sinon $bdd (adaptez selon votre fichier connect_data.php)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Variable pour activer le lien du menu courant
$active_page = 'gestion_slide';

// --- Récupération des données ---
$slides = [];
$marquee_text = '';
$error_db = ''; 

if ($db_connection) {
    try {
        // Récupérer les slides existants
        $stmt_slides = $db_connection->query('SELECT id, titre, description, picture, etat FROM slider ORDER BY id DESC');
        $slides = $stmt_slides->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer le texte défilant (adaptez le nom de la table et de la colonne)
        $stmt_marquee = $db_connection->query('SELECT infos FROM marquee WHERE id = 1 LIMIT 1'); // Supposant une table 'settings'
        $marquee_data = $stmt_marquee->fetch(PDO::FETCH_ASSOC);
        $marquee_text = $marquee_data ? $marquee_data['infos'] : '';

    } catch (Exception $e) {
        error_log("Erreur SQL dans gestion_slide.php: " . $e->getMessage());
        $error_db = "Erreur lors de la récupération des données.";
    }
} else {
    $error_db = "Erreur: Connexion à la base de données non disponible.";
}

?>
<!DOCTYPE html>
<html lang="fr"> <!-- Langue française -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="GeeksLabs">
    <link rel="shortcut icon" href="img/favicon.png">

    <title>Admin - Gestion des Slides</title> <!-- Titre plus descriptif -->

    <!-- Liens CSS (Bootstrap 3 & NiceAdmin) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" /> <!-- Font Awesome 4 -->
    <!-- Retiré CSS non essentiels pour cette page -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet"> <!-- Vos styles admin perso -->

    <!-- Style additionnel -->
    <style>
        .mb-3 { margin-bottom: 15px; }
        .mt-3 { margin-top: 15px; }
        .mr-2 { margin-right: 10px; }
        .action-buttons { margin-bottom: 20px; }
        .table > thead > tr > th,
        .table > tbody > tr > td { vertical-align: middle; }
        .img-preview-small { max-height: 60px; max-width: 100px; border: 1px solid #ddd; }
        .img-preview-modal { max-height: 150px; max-width: 100%; margin-top: 10px; display: none; border: 1px solid #ddd; padding: 2px; }
        /* Style pour le bouton de statut */
        .status-toggle-btn .fa-toggle-on { color: #5cb85c; } /* Vert pour actif */
        .status-toggle-btn .fa-toggle-off { color: #aaa; } /* Gris pour inactif */
        form input[type=file]{
          display: block;
        }
    </style>
</head>

<body>
    <!-- container section start -->
    <section id="container" class="">

        <!-- Header -->
        <?php require_once('S_include_header_admin.php'); ?>
        <!--header end-->

        <!--sidebar start-->
        <?php require_once('menu.php'); ?>
        <!--sidebar end-->

        <!--main content start-->
        <section id="main-content">
            <section class="wrapper">
                <!-- Titre de la page -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-image"></i> Gestion des Slides</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li><i class="fa fa-desktop"></i>Gestion Design</li>
                            <li class="active">Gestion des Slides</li>
                        </ol>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="gestion_slide.php">Caroussel Banner</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_banners.php">Banners Home</a></li>
                            <li><i class="fa fa-home"></i><a href="presentation_product.php">Presentation product</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_benefits.php">Gestions Bénéfits</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_partenaires.php">Gestions Partners</a></li>
                        </ol>
                    </div>
                </div>

                <!-- Boutons d'action en haut -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#slideModal" id="addSlideBtn">
                            <i class="fa fa-plus"></i> Ajouter un Slide
                        </button>
                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#marqueeModal">
                            <i class="fa fa-text-width"></i> Gérer Texte Déroulant
                        </button>
                    </div>
                </div>

                <!-- Affichage des erreurs BDD ou messages de session -->
                <?php if (!empty($error_db)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                <?php endif; ?>

                <?php
                  // --- Affichage des messages de session (Flash Messages) ---
                  $success_msg = '';
                  $error_msg = '';
                  $warning_msg = '';

                  // Vérifier et récupérer le message de succès
                  if (isset($_SESSION['success_message'])) {
                      $success_msg = $_SESSION['success_message'];
                      unset($_SESSION['success_message']); // Supprimer pour qu'il n'apparaisse qu'une fois
                  }

                  // Vérifier et récupérer le message d'erreur
                  if (isset($_SESSION['error_message'])) {
                      $error_msg = $_SESSION['error_message'];
                      unset($_SESSION['error_message']); // Supprimer pour qu'il n'apparaisse qu'une fois
                  }

                  // Vérifier et récupérer le message d'avertissement
                  if (isset($_SESSION['warning_message'])) {
                      $warning_msg = $_SESSION['warning_message'];
                      unset($_SESSION['warning_message']); // Supprimer pour qu'il n'apparaisse qu'une fois
                  }

                  // Afficher les messages s'ils existent en utilisant les alertes Bootstrap
                  if (!empty($success_msg)): ?>
                      <div class="alert alert-success alert-dismissible fade in" role="alert">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                          <?php echo $success_msg; // Pas besoin de htmlspecialchars si vous contrôlez le contenu, sinon ajoutez-le ?>
                      </div>
                  <?php endif; ?>

                  <?php if (!empty($error_msg)): ?>
                      <div class="alert alert-danger alert-dismissible fade in" role="alert">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                          <?php echo $error_msg; // Utiliser htmlspecialchars si le message peut contenir du HTML ou des données utilisateur ?>
                      </div>
                  <?php endif; ?>

                  <?php if (!empty($warning_msg)): ?>
                      <div class="alert alert-warning alert-dismissible fade in" role="alert">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                          <?php echo $warning_msg; // Utiliser htmlspecialchars si le message peut contenir du HTML ou des données utilisateur ?>
                      </div>
                  <?php endif; ?>
                <?php // --- Fin Affichage des messages --- ?>


                <!-- Tableau des Slides -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">
                                Liste des Slides
                            </header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-advance table-hover">
                                        <thead>
                                            <tr>
                                                <th><i class="fa fa-image"></i> Image</th>
                                                <th><i class="fa fa-tag"></i> Titre</th>
                                                <th><i class="fa fa-align-left"></i> Description</th>
                                                <th><i class="fa fa-check-circle"></i> État</th>
                                                <th><i class="fa fa-cogs"></i> Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($slides)): ?>
                                                <?php foreach ($slides as $slide):
                                                    $image_path = 'img/slide/' . htmlspecialchars($slide['picture'] ?? 'default.png'); // Adaptez le chemin
                                                    $image_url = file_exists($image_path) ? $image_path : 'img/default-placeholder.png'; // Image par défaut
                                                    $is_active = ($slide['etat'] === 'active');
                                                ?>
                                                    <tr>
                                                        <td><img src="<?php echo $image_url; ?>" alt="Slide image" class="img-preview-small"></td>
                                                        <td><?php echo htmlspecialchars($slide['titre']); ?></td>
                                                        <td><?php echo nl2br(htmlspecialchars(substr($slide['description'], 0, 100))) . (strlen($slide['description']) > 100 ? '...' : ''); ?></td>
                                                        <td>
                                                           <button type="button"
                                                                    class="btn btn-default btn-xs status-toggle-btn"
                                                                    data-id="<?php echo $slide['id']; ?>"
                                                                    data-current-status="<?php echo $slide['etat']; ?>"
                                                                    title="<?php echo $is_active ? 'Désactiver' : 'Activer'; ?>"
                                                                    data-toggle="tooltip" data-placement="top">
                                                                <i class="fa <?php echo $is_active ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                                                                <span class="status-text"><?php echo $is_active ? 'Actif' : 'Inactif'; ?></span>
                                                           </button>
                                                            <!-- Alternative simple avec badge :
                                                            <span class="label <?php //echo $is_active ? 'label-success' : 'label-default'; ?>">
                                                                <?php //echo $is_active ? 'Actif' : 'Inactif'; ?>
                                                            </span>
                                                            -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <button type="button"
                                                                        class="btn btn-primary btn-xs edit-slide-btn"
                                                                        data-id="<?php echo $slide['id']; ?>"
                                                                        data-titre="<?php echo htmlspecialchars($slide['titre']); ?>"
                                                                        data-description="<?php echo htmlspecialchars($slide['description']); ?>"
                                                                        data-image="<?php echo $image_url; ?>"
                                                                        title="Modifier" data-toggle="tooltip">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                                <a class="btn btn-danger btn-xs"
                                                                   href="S_delete_slide.php?delete=<?php echo $slide['id']; ?>"
                                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce slide ?');"
                                                                   title="Supprimer" data-toggle="tooltip">
                                                                    <i class="fa fa-trash-o"></i> <!-- Icone fa-trash-o pour BS3 -->
                                                                </a>
                                                                <!-- Le bouton pour activer/désactiver est dans la colonne État -->
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">Aucun slide trouvé.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div><!-- /.table-responsive -->
                            </div><!-- /.panel-body -->
                        </section><!-- /.panel -->
                    </div><!-- /.col-lg-12 -->
                </div><!-- /.row -->

            </section><!-- /.wrapper -->
        </section><!-- /#main-content -->

        <!-- Modale Ajout/Modification Slide -->
        <div class="modal fade" id="slideModal" tabindex="-1" role="dialog" aria-labelledby="slideModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <!-- Le formulaire pointe vers S_ajout_slide.php qui gérera INSERT/UPDATE -->
                    <form action="S_ajout_slide.php" method="post" enctype="multipart/form-data" id="slideForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="slideModalLabel">Ajouter un Slide</h4>
                        </div>
                        <div class="modal-body">
                            <!-- Champ caché pour l'ID en cas de modification -->
                            <input type="hidden" name="slide_id" id="slide_id" value="">

                            <div class="form-group">
                                <label for="slide_titre">Titre *</label>
                                <input type="text" class="form-control" id="slide_titre" name="titre" placeholder="Titre accrocheur pour le slide" required>
                            </div>

                            <div class="form-group">
                                <label for="slide_description">Description *</label>
                                <textarea class="form-control" id="slide_description" name="description" rows="4" placeholder="Courte description apparaissant sur le slide" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="slide_image">Image *</label>
                                <input type="file" class="form-control-file" id="slide_image" name="slide_picture" accept="image/jpeg, image/png, image/gif, image/webp" required>
                                <small class="help-block">Sélectionnez l'image de fond pour le slide.</small>
                                <!-- Aperçu de l'image actuelle (pour modification) et nouvelle image -->
                                <img src="#" alt="Aperçu Image" class="img-preview-modal" id="imagePreviewModal" />
                            </div>
                             <small class="text-muted">* Champs obligatoires.</small>

                        </div><!-- /.modal-body -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer le Slide</button>
                        </div>
                    </form>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Modale Gestion Texte Déroulant -->
        <div class="modal fade" id="marqueeModal" tabindex="-1" role="dialog" aria-labelledby="marqueeModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_edith_marquee.php" method="post" id="marqueeForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="marqueeModalLabel">Modifier le Texte Déroulant</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="marquee_text">Texte Affiché</label>
                                <textarea class="form-control" id="marquee_text" name="infos" rows="3" placeholder="Saisissez l'information qui défilera en haut du site" required><?php echo htmlspecialchars($marquee_text); ?></textarea>
                                <small class="help-block">Ce texte apparaîtra généralement dans un bandeau défilant sur le site public.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-info">Enregistrer le Texte</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section> <!-- /#container -->

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script> <!-- Assurez-vous que c'est une version compatible BS3 (ex: 1.12.x ou < 3.0) -->
    <script src="js/bootstrap.min.js"></script>
    <!-- nice scroll -->
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <!-- Scripts spécifiques NiceAdmin -->
    <script src="js/scripts.js"></script>

    <!-- Script personnalisé pour la page -->
    <script>
        $(document).ready(function() {

            // Activer les tooltips Bootstrap
            $('[data-toggle="tooltip"]').tooltip();

            // --- Gestion Modale Slide (Ajout/Modification) ---

            // Bouton Ajouter
            $('#addSlideBtn').on('click', function() {
                $('#slideModalLabel').text('Ajouter un Slide'); // Titre
                $('#slideForm')[0].reset();                   // Vider formulaire
                $('#slide_id').val('');                       // Vider ID caché
                $('#imagePreviewModal').hide().attr('src', '#'); // Cacher preview
                 $('#slide_image').prop('required', true);      // Rendre l'image requise pour l'ajout
            });

            // Bouton Modifier
            $('.edit-slide-btn').on('click', function() {
                var slideId = $(this).data('id');
                var titre = $(this).data('titre');
                var description = $(this).data('description');
                var imageUrl = $(this).data('image');

                $('#slideModalLabel').text('Modifier le Slide'); // Titre
                $('#slideForm')[0].reset();                   // Vider d'abord

                // Pré-remplir les champs
                $('#slide_id').val(slideId);
                $('#slide_titre').val(titre);
                $('#slide_description').val(description);

                // Afficher l'image actuelle et rendre l'input fichier non requis pour la modif
                if (imageUrl && imageUrl !== '#') {
                     $('#imagePreviewModal').attr('src', imageUrl).show();
                } else {
                     $('#imagePreviewModal').hide().attr('src', '#');
                }
                 $('#slide_image').prop('required', false); // Image non requise pour la modif (on garde l'ancienne si pas changée)


                $('#slideModal').modal('show'); // Ouvrir la modale
            });

             // Aperçu nouvelle image dans la modale
            $('#slide_image').on('change', function(event) {
                var preview = $('#imagePreviewModal');
                if (event.target.files && event.target.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        preview.attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(event.target.files[0]);
                } else {
                    // Si l'utilisateur annule la sélection, réafficher l'image originale si on est en mode édition
                    var originalImage = $('.edit-slide-btn[data-id="'+$('#slide_id').val()+'"]').data('image');
                     if($('#slide_id').val() && originalImage && originalImage !== '#'){
                         preview.attr('src', originalImage).show();
                     } else {
                        preview.hide().attr('src', '#');
                     }
                }
            });

            // Reset quand la modale est fermée
            $('#slideModal').on('hidden.bs.modal', function () {
                 $('#slideForm')[0].reset();
                 $('#slide_id').val('');
                 $('#imagePreviewModal').hide().attr('src', '#');
                  $('#slide_image').prop('required', true); // Remettre requis par défaut
            });


            // --- Gestion du Statut (Actif/Inactif) ---
            $('.status-toggle-btn').on('click', function() {
                var $button = $(this);
                var slideId = $button.data('id');
                var currentStatus = $button.data('current-status');
                var newStatus = (currentStatus === 'active' ? 'neutre' : 'active');

                // Confirmation (optionnelle mais recommandée)
                if (!confirm('Voulez-vous vraiment changer le statut de ce slide ?')) {
                    return;
                }

                // Afficher un indicateur de chargement (optionnel)
                $button.prop('disabled', true).find('i').removeClass('fa-toggle-on fa-toggle-off').addClass('fa-spinner fa-spin');

                // Appel AJAX vers un script PHP qui change le statut
                $.ajax({
                    url: 'S_toggle_slide_status.php', // ** CRÉER CE FICHIER PHP **
                    type: 'POST', // Ou GET, mais POST est souvent préféré pour les actions
                    data: {
                        id: slideId,
                        etat: newStatus
                    },
                    dataType: 'json', // Attendre une réponse JSON du serveur
                    success: function(response) {
                        if (response.success) {
                            // Mettre à jour l'interface SANS recharger la page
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
                            $button.data('current-status', newStatus); // Mettre à jour l'état stocké
                        } else {
                            // Afficher l'erreur retournée par le serveur
                            alert('Erreur : ' + response.message);
                             // Remettre l'icone originale si erreur
                             $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus === 'active' ? 'fa-toggle-on' : 'fa-toggle-off');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // Gérer les erreurs de communication AJAX
                        alert('Erreur de communication avec le serveur : ' + textStatus);
                         // Remettre l'icone originale si erreur
                         $button.find('i').removeClass('fa-spinner fa-spin').addClass(currentStatus === 'active' ? 'fa-toggle-on' : 'fa-toggle-off');
                    },
                    complete: function() {
                        // Réactiver le bouton dans tous les cas
                        $button.prop('disabled', false);
                    }
                });
            });

        });
    </script>

</body>
</html>