<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification Admin

// Configuration
$active_page = 'admin_static_pages'; // Pour le menu actif
$target_page = 'gestion_pages_statiques.php';
$status_param_name = 'page_status';
$image_base_path = 'img/static_pages/'; // Chemin des images si vous en avez
// Initialiser les messages
$success_msg = '';
$error_msg = '';
$warning_msg = '';

// Récupération des données
$pages = [];
$error_db = '';

try {
    $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db_connection) {
        $sql = "SELECT id, page_key, title, content, is_active, sort_order FROM static_pages ORDER BY sort_order ASC, title ASC";
        $stmt = $db_connection->query($sql);
        $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $error_db = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    $error_db = "Erreur lors de la récupération des pages: " . $e->getMessage();
}

// Affichage des messages de session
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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Pages Statiques</title>
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <style>
        /* Styles spécifiques à la page d'admin */
        .action-buttons button, .action-buttons a {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .table>thead>tr>th, .table>tbody>tr>td {
            vertical-align: middle;
        }
         /* Styles pour Select2 */
         .select2-container {
             width: 100% !important; /* Important pour forcer la largeur */
         }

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
                        <h3 class="page-header"><i class="fa fa-file-text"></i> Gestion des Pages Statiques</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Pages Statiques</li>
                        </ol>
                    </div>
                </div>

                <!-- Messages Session -->
                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($warning_msg)): ?>
                    <div class="alert alert-warning alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <?php echo $warning_msg; ?>
                    </div>
                <?php endif; ?>

                <!-- Bouton Ajouter -->
                <div class="row action-buttons">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#pageModal" id="addPageBtn">
                            <i class="fa fa-plus"></i> Ajouter une Page
                        </button>
                    </div>
                </div>

                <!-- Tableau des Pages Statiques -->
                <div class="row">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Pages Actives et Inactives</header>
                            <div class="panel-body">
                                <?php if (!empty($error_db)): ?>
                                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Clé (URL)</th>
                                                    <th>Titre</th>
                                                    <th>Statut</th>
                                                    <th>Ordre</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($pages)): ?>
                                                    <?php foreach ($pages as $page): ?>
                                                        <tr>
                                                            <td><strong><?php echo htmlspecialchars($page['page_key']); ?></strong></td>
                                                            <td><?php echo htmlspecialchars($page['title']); ?></td>
                                                            <td>
                                                                <span class="label <?php echo ($page['is_active']) ? 'label-success' : 'label-default'; ?>">
                                                                    <?php echo ($page['is_active']) ? 'Active' : 'Inactive'; ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo $page['sort_order']; ?></td>
                                                            <td class="action-buttons">
                                                                <button type="button" class="btn btn-primary btn-xs edit-page-btn"
                                                                        data-id="<?php echo $page['id']; ?>"
                                                                        data-page-key="<?php echo htmlspecialchars($page['page_key']); ?>"
                                                                        data-title="<?php echo htmlspecialchars($page['title']); ?>"
                                                                        data-content="<?php echo htmlspecialchars(str_replace(array("\r\n", "\r"), '\n', $page['content'])); ?>"
                                                                        data-active="<?php echo $page['is_active']; ?>"
                                                                        data-sort="<?php echo $page['sort_order']; ?>"
                                                                        data-toggle="modal" data-target="#pageModal" title="Modifier">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                                <!-- TODO : Ajouter la confirmation avant de supprimer la page -->
                                                                <a href="S_delete_static_page.php?id=<?php echo $page['id']; ?>"
                                                                   class="btn btn-danger btn-xs"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette page ?');"
                                                                   title="Supprimer">
                                                                    <i class="fa fa-trash-o"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr><td colspan="5" class="text-center">Aucune page statique configurée.</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    </div>
                </div>

            </section>
        </section>

    </section>
    <!-- Main content end -->

    <!-- Modale Ajouter/Modifier Page -->
    <div class="modal fade" id="pageModal" tabindex="-1" role="dialog" aria-labelledby="pageModalLabel">
        <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg pour une modale plus large -->
            <div class="modal-content">
                <form action="S_save_static_page.php" method="post" id="pageForm">
                    <div class="modal-header">
                         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                         <h4 class="modal-title" id="pageModalLabel">Ajouter une Page Statique</h4>
                    </div>
                    <div class="modal-body">
                         <input type="hidden" name="page_id" id="page_id" value="">
                        <div class="form-group">
                            <label for="page_key">Clé de la page (URL) *</label>
                            <input type="text" class="form-control" id="page_key" name="page_key" placeholder="Ex: cgu, cgv, politique-cookies" required pattern="^[a-z0-9-]+$" title="Seulement des lettres minuscules, des chiffres et des tirets">
                             <small class="form-text text-muted">Doit être en minuscules et sans espaces. Utiliser des tirets pour séparer les mots.</small>
                        </div>
                        <div class="form-group">
                            <label for="page_title">Titre de la page *</label>
                            <input type="text" class="form-control" id="page_title" name="title" placeholder="Titre de la page" required>
                        </div>
                         <div class="form-group">
                             <label for="page_content">Contenu *</label>
                             <textarea class="form-control" id="page_content" name="content" rows="10" placeholder="Contenu de la page (HTML)" required></textarea>
                         </div>
                        <div class="row">
                             <div class="col-sm-6">
                                 <div class="form-group">
                                     <label for="page_sort_order">Ordre d'Affichage</label>
                                     <input type="number" class="form-control" id="page_sort_order" name="sort_order" value="0" min="0">
                                 </div>
                             </div>
                             <div class="col-sm-6">
                                 <div class="form-group">
                                     <label for="page_active">Actif</label>
                                     <select class="form-control" id="page_active" name="is_active">
                                         <option value="1">Oui</option>
                                         <option value="0">Non</option>
                                     </select>
                                 </div>
                             </div>
                         </div>
                         <small class="text-muted">* Champs obligatoires</small>
                    </div>
                    <div class="modal-footer">
                         <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                         <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script>
    <!-- TinyMCE (si vous souhaitez un éditeur WYSIWYG) -->
    <script src="https://cdn.tiny.cloud/1/YOUR_API_KEY/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        $(document).ready(function() {
            // Gestion Modale Page Statique
            function resetPageModal() {
                $('#pageModalLabel').text('Ajouter une Page Statique');
                $('#pageForm')[0].reset();
                $('#page_id').val('');
                // Vider l'éditeur TinyMCE
                if (typeof tinymce !== 'undefined') {
                    tinymce.activeEditor.setContent('');
                }

            }
            $('#addPageBtn').on('click', resetPageModal);

            $('.edit-page-btn').on('click', function() {
                resetPageModal();
                var $btn = $(this);
                $('#pageModalLabel').text('Modifier la Page Statique');

                // Remplir les champs
                $('#page_id').val($btn.data('id'));
                $('#page_key').val($btn.data('page-key')).prop('readonly', true); // Clé non modifiable
                $('#page_title').val($btn.data('title'));
                 // Pré-remplir l'éditeur TinyMCE
                if (typeof tinymce !== 'undefined') {
                     tinymce.activeEditor.setContent($btn.data('content'));
                } else {
                   $('#page_content').val($btn.data('content')); // Si pas d'éditeur
                }
                $('#page_sort_order').val($btn.data('sort'));
                $('#page_active').val($btn.data('active'));
            });

            $('#pageModal').on('hidden.bs.modal', resetPageModal);


            // Initialiser l'éditeur TinyMCE (si vous l'utilisez)
            tinymce.init({
                selector: '#page_content', // Remplacez avec l'ID de votre textarea
                plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
                toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | link image',
                // Autres options de configuration
                height: 300,
                menubar: false,
                // images_upload_url: 'upload_image.php',  // Pour l'upload d'images
                // images_upload_handler: function (blobInfo, success, failure) { ... }
            });

        });
    </script>
</body>
</html>