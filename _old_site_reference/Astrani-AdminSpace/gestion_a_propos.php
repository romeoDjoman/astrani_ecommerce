<?php
session_start();
// --- Connexion BDD et Vérification d'accès ---
require_once('../connect_data.php'); // Contient $pdo ou $bdd
require_once('S_include_acces.php'); // Vérifie si l'admin est connecté

// Choisir la connexion à utiliser (adaptez selon votre fichier connect_data.php)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Variable pour activer le lien du menu courant
$active_page = 'gestion_a_propos';

// --- Récupération des données ---
$a_propos_data = [];
$error_db = '';

if ($db_connection) {
    try {
        // Récupérer les données existantes (on suppose qu'il n'y a qu'une seule entrée, ou on adapte pour gérer plusieurs sections)
        $stmt = $db_connection->query("SELECT * FROM a_propos LIMIT 1"); // LIMIT 1 pour simplifier
        $a_propos_data = $stmt->fetch(PDO::FETCH_ASSOC); // On récupère une seule ligne

        // Si aucune donnée n'est trouvée, initialisez $a_propos_data avec des valeurs par défaut
        if (empty($a_propos_data)) {
            $a_propos_data = [
                'id' => null, // On peut laisser id à null pour l'ajout initial
                'section_about_titre' => '',
                'section_about_contenu' => '',
                'section_histoire_titre' => '',
                'section_histoire_contenu' => '',
                'section_image_about' => '',
                'section_image_histoire' => '',
                'section_image_valeurs' => '',
                'valeurs' => [] // Tableau pour les valeurs (tags)
            ];
        } else {
            // Récupérer les valeurs existantes (tags)
            $valeurs_stmt = $db_connection->prepare("SELECT valeur FROM about_valeurs WHERE a_propos_id = ?");
            $valeurs_stmt->execute([$a_propos_data['id']]);
            $a_propos_data['valeurs'] = $valeurs_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        }
    } catch (Exception $e) {
        error_log("Erreur SQL dans gestion_a_propos.php: " . $e->getMessage());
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
    <title>Admin - Gestion de la Page À Propos</title>
    <!-- Liens CSS (Bootstrap 3 & NiceAdmin) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
    <style>
        .mb-3 { margin-bottom: 15px; }
        .mt-3 { margin-top: 15px; }
        .mr-2 { margin-right: 10px; }
        .action-buttons { margin-bottom: 20px; }
        .table > thead > tr > th,
        .table > tbody > tr > td { vertical-align: middle; }
        .img-preview-small { max-height: 60px; max-width: 100px; border: 1px solid #ddd; }
        .img-preview-modal { max-height: 150px; max-width: 100%; margin-top: 10px; display: none; border: 1px solid #ddd; padding: 2px; }
        form input[type=file]{ display: block; }
        /* Styles pour les icônes (si vous utilisez Font Awesome) */
        .section-icon {
            margin-right: 10px;
        }
        .modal-body img {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }
        /* Styles pour les tags (valeurs) */
        .tag {
            display: inline-block;
            background-color: #f0f0f0;
            border-radius: 15px;
            padding: 5px 10px;
            margin: 0 5px 5px 0;
            font-size: 0.9rem;
            color: #333;
            border: 1px solid #ccc;
        }
        .tags-container {
            display: flex;
            flex-wrap: wrap; /* Pour que les tags aillent à la ligne si nécessaire */
        }
        .tag-input-group {
            display: flex;
            margin-bottom: 10px;
        }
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
                        <h3 class="page-header"><i class="fa fa-info-circle"></i> Gestion de la Page À Propos</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li><i class="fa fa-desktop"></i> Gestion Contenu</li>
                            <li class="active">Page À Propos</li>
                        </ol>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="gestion_slide.php">Caroussel Banner</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_banners.php">Banners Home</a></li>
                            <li><i class="fa fa-home"></i><a href="presentation_product.php">Presentation product</a></li>
                            <li><i class="fa fa-home"></i><a href="gestion_benefits.php">Gestions Bénéfits</a></li>
                             <li><i class="fa fa-home"></i><a href="gestion_partenaires.php">Gestions Partenaires</a></li>
                              <li><i class="fa fa-home"></i><a href="gestion_a_propos.php">Gestions A propos</a></li>
                        </ol>
                    </div>
                </div>
                <?php if (!empty($error_db)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                <?php endif; ?>
                <?php
                $success_msg = '';
                $error_msg = '';
                if (isset($_SESSION['success_message'])) {
                    $success_msg = $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                }
                if (isset($_SESSION['error_message'])) {
                    $error_msg = $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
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
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">
                                Modifier la Page À Propos
                            </header>
                            <div class="panel-body">
                                <form action="S_a_propos.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="a_propos_id" value="<?php echo htmlspecialchars($a_propos_data['id'] ?? ''); ?>">
                                    <!-- Section About -->
                                    <div class="form-group">
                                        <label for="section_about_titre"><i class="fa fa-info-circle section-icon"></i>Titre Section About *</label>
                                        <input type="text" class="form-control" id="section_about_titre" name="section_about_titre" value="<?php echo htmlspecialchars($a_propos_data['section_about_titre'] ?? ''); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_about_contenu"><i class="fa fa-file-text-o section-icon"></i>Contenu Section About *</label>
                                        <textarea class="form-control" id="section_about_contenu" name="section_about_contenu" rows="5" required><?php echo htmlspecialchars($a_propos_data['section_about_contenu'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_image_about"><i class="fa fa-picture-o section-icon"></i>Image Section About</label>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#imageAboutModal">
                                            <i class="fa fa-image"></i> Gérer l'Image
                                        </button>
                                        <input type="file" name="section_image_about" id="section_image_about" >
                                        <small class="help-block">Sélectionnez une image pour la section About.</small>
                                    </div>

                                    <!-- Section Story Telling -->
                                    <div class="form-group">
                                        <label for="section_about_titre"><i class="fa fa-info-circle section-icon"></i>Titre Section Story *</label>
                                        <input type="text" class="form-control" id="section_about_titre" name="section_story_titre" value="<?php echo htmlspecialchars($a_propos_data['section_story_titre'] ?? ''); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_about_contenu"><i class="fa fa-file-text-o section-icon"></i>Contenu Section Story *</label>
                                        <textarea class="form-control" id="section_about_contenu" name="section_story_contenu" rows="5" required><?php echo htmlspecialchars($a_propos_data['section_story_contenu'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_image_story"><i class="fa fa-picture-o section-icon"></i>Image Section Story</label>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#imageAboutModal">
                                            <i class="fa fa-image"></i> Gérer l'Image
                                        </button>
                                        <input type="file" name="section_image_story" id="section_image_about" >
                                        <small class="help-block">Sélectionnez une image pour la section Story.</small>
                                    </div>

                                    <!-- Section Histoire -->
                                    <div class="form-group">
                                        <label for="section_histoire_titre"><i class="fa fa-book section-icon"></i>Titre Section Histoire *</label>
                                        <input type="text" class="form-control" id="section_histoire_titre" name="section_histoire_titre" value="<?php echo htmlspecialchars($a_propos_data['section_histoire_titre'] ?? ''); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_histoire_contenu"><i class="fa fa-file-text-o section-icon"></i>Contenu Section Histoire *</label>
                                        <textarea class="form-control" id="section_histoire_contenu" name="section_histoire_contenu" rows="5" required><?php echo htmlspecialchars($a_propos_data['section_histoire_contenu'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="section_image_histoire"><i class="fa fa-picture-o section-icon"></i>Image Section Histoire</label>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#imageHistoireModal">
                                            <i class="fa fa-image"></i> Gérer l'Image
                                        </button>
                                        <input type="file" name="section_image_histoire" id="section_image_histoire" >
                                        <small class="help-block">Sélectionnez une image pour la section Histoire.</small>
                                    </div>
                                    <!-- Section Valeurs (Tags) -->
                                    <div class="form-group">
                                        <label><i class="fa fa-tags section-icon"></i> Valeurs (Tags) *</label>
                                        <div class="tags-container">
                                            <?php if (!empty($a_propos_data['valeurs'])): ?>
                                                <?php foreach ($a_propos_data['valeurs'] as $valeur): ?>
                                                    <span class="tag"><?php echo htmlspecialchars($valeur); ?></span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="tag-input-group">
                                            <input type="text" name="valeurs" class="form-control tag-input" placeholder="Ajouter une valeur">
                                            <button type="button" class="btn btn-secondary add-tag-btn"><i class="fa fa-plus"></i> Ajouter</button>
                                        </div>
                                        <small class="help-block">Entrez les valeurs (mots-clés) séparées par des virgules, ou ajoutez-les une par une.</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                                    <small class="text-muted">* Champs obligatoires.</small>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">
                                Modifier le Titre et le Sous-titre de la Page
                            </header>
                            <div class="panel-body">
                                <form action="S_a_propos.php" method="post">
                                    <input type="hidden" name="action" value="update_page_title">
                                    <div class="form-group">
                                        <label for="page_title"><i class="fa fa-header section-icon"></i>Titre de la Page *</label>
                                        <input type="text" class="form-control" id="page_title" name="page_title" value="<?php echo htmlspecialchars($page_data['page_title'] ?? ''); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="page_subtitle"><i class="fa fa-file-text-o section-icon"></i>Sous-titre de la Page *</label>
                                        <textarea class="form-control" id="page_subtitle" name="page_subtitle" rows="3" required><?php echo htmlspecialchars($page_data['page_subtitle'] ?? ''); ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                                    <small class="text-muted">* Champs obligatoires.</small>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>
            </section>
        </section>
    </section>
    <!-- Modales pour la gestion des images -->

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>
    <script>
       $(document).ready(function() {
    // --- Gestion des Modales d'Images ---
    // Fonction pour gérer l'aperçu des images dans les modales et les sauver
    function setupImageModal(modalId, imageInputId, previewId) {
        // Aperçu de l'image sélectionnée DANS LA MODALE
        $('#' + imageInputId + '_modal').on('change', function(event) {
            var preview = $('#' + previewId);
            if (event.target.files && event.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.attr('src', e.target.result);
                }
                reader.readAsDataURL(event.target.files[0]);
            } else {
                // Si l'utilisateur annule la sélection, on garde l'image actuelle (ou on affiche l'image par défaut)
                preview.attr('src', 'img/a_propos/' + $('#' + imageInputId).val() || 'img/default.png');
            }
        });

        // **AJOUT : Gérer le transfert du nom de l'image sélectionnée et la mise à jour de l'aperçu dans le formulaire principal**
        $('#saveImage' + modalId.replace('image', '').replace('Modal', '')).on('click', function() {
            // Récupérer le nom du fichier (à partir de l'input file - pas de split)
            let fileName = $('#' + imageInputId + '_modal').val(); // Obtient le chemin complet

            // Mettre à jour le champ caché AVEC LE NOM DU FICHIER (sans le chemin)
            if(fileName){
               let fileNameOnly = fileName.split('\\').pop();
               $('#' + imageInputId).val(fileNameOnly); // MAJ du champ caché

                // Mettre à jour l'aperçu de l'image dans le formulaire principal
                let previewInForm = $('[name="' + imageInputId + '_hidden"]').closest('.form-group').find('img');
                if (previewInForm.length > 0) {
                    previewInForm.attr('src', 'img/a_propos/' + fileNameOnly); // MAJ l'aperçu principal
                }
            } else {
              $('#' + imageInputId).val('');
              let previewInForm = $('[name="' + imageInputId + '_hidden"]').closest('.form-group').find('img');
              if (previewInForm.length > 0) {
                 previewInForm.attr('src', 'img/default.png'); // Réinitialiser l'aperçu
              }
            }
            // Fermer la modale
            $('#' + modalId).modal('hide');
        });
    }
    // Initialisation des modales pour chaque section
    setupImageModal('imageAboutModal', 'section_image_about', 'previewImageAbout');
    setupImageModal('imageHistoireModal', 'section_image_histoire', 'previewImageHistoire');
    setupImageModal('imageStoryModal', 'section_image_story', 'previewImageStory');

    // Gestion des Tags (Valeurs)
    $('.add-tag-btn').click(function() {
        let input = $(this).closest('.tag-input-group').find('.tag-input');
        let tagText = input.val().trim();
        if (tagText !== "") {
            addTag(tagText);
            input.val(''); // Clear l'input après l'ajout
        }
    });
    // Fonction pour ajouter un tag
    function addTag(tagText) {
        let tag = `<span class="tag">${tagText}</span>`;
        $('.tags-container').append(tag);
    }
});
    </script>
</body>
</html>