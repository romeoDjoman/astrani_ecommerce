<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification Admin

// Configuration
$active_page = 'admin_tags';
$target_page = 'admin_tags.php';
$status_param_name = 'tag_status';

// Connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) { die("Erreur BDD."); }

// Récupération des tags existants
$tags = [];
$error_db = '';
try {
    $sql = "SELECT id, name, placement, is_active, sort_order FROM tracking_tags ORDER BY placement ASC, sort_order ASC, name ASC";
    $stmt = $db_connection->query($sql);
    $tags = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur récupération tags: " . $e->getMessage());
    $error_db = "Erreur lors du chargement des tags.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Tags de Suivi</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <style>
        .table>thead>tr>th, .table>tbody>tr>td { vertical-align: middle; }
        .action-buttons button, .action-buttons a { margin-right: 5px; margin-bottom: 5px;}
        #tag_code_snippet { font-family: monospace; min-height: 150px; } /* Style pour le textarea du code */
         .placement-label { font-weight: bold; }
         .placement-head { color: #007bff; } /* Bleu */
         .placement-body_start { color: #17a2b8; } /* Cyan */
         .placement-body_end { color: #6f42c1; } /* Violet */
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
                        <h3 class="page-header"><i class="fa fa-code"></i> Gestion des Tags de Suivi</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Tags de Suivi</li>
                        </ol>
                    </div>
                </div>

                <!-- Messages Session -->
                <?php // ... Code PHP pour afficher les messages flash ... ?>
                 <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>


                <!-- Bouton Ajouter -->
                 <div class="row action-buttons" style="margin-bottom: 20px;">
                    <div class="col-lg-12">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tagModal" id="addTagBtn">
                            <i class="fa fa-plus"></i> Ajouter un Tag
                        </button>
                    </div>
                </div>

                <!-- Tableau des Tags -->
                <div class="row">
                    <div class="col-lg-12">
                         <section class="panel">
                            <header class="panel-heading">Tags Enregistrés</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nom</th>
                                                <th>Emplacement</th>
                                                <th>Ordre</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($tags)): ?>
                                                <?php foreach ($tags as $tag): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($tag['name']); ?></td>
                                                    <td>
                                                        <span class="placement-label placement-<?php echo $tag['placement']; ?>">
                                                        <?php
                                                            switch($tag['placement']) {
                                                                case 'head': echo '<head>'; break;
                                                                case 'body_start': echo 'Début <body>'; break;
                                                                case 'body_end': echo 'Fin <body>'; break;
                                                                default: echo htmlspecialchars($tag['placement']);
                                                            }
                                                        ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo $tag['sort_order']; ?></td>
                                                    <td>
                                                        <span class="label <?php echo ($tag['is_active']) ? 'label-success' : 'label-default'; ?>">
                                                            <?php echo ($tag['is_active']) ? 'Actif' : 'Inactif'; ?>
                                                        </span>
                                                        <!-- Optionnel: Bouton AJAX pour activer/désactiver -->
                                                    </td>
                                                    <td class="action-buttons">
                                                        <button type="button" class="btn btn-primary btn-xs edit-tag-btn"
                                                                data-id="<?php echo $tag['id']; ?>"
                                                                data-toggle="modal" data-target="#tagModal" title="Modifier">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                         <a href="S_delete_tag.php?id=<?php echo $tag['id']; ?>"
                                                            class="btn btn-danger btn-xs"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tag ?');"
                                                            title="Supprimer">
                                                            <i class="fa fa-trash-o"></i>
                                                         </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="5" class="text-center">Aucun tag configuré.</td></tr>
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

        <!-- Modale Ajouter/Modifier Tag -->
        <div class="modal fade" id="tagModal" tabindex="-1" role="dialog" aria-labelledby="tagModalLabel">
            <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg pour plus d'espace -->
                <div class="modal-content">
                    <form action="S_save_tag.php" method="post" id="tagForm">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="tagModalLabel">Ajouter un Tag</h4>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="tag_id" id="tag_id" value="">

                            <div class="form-group">
                                <label for="tag_name">Nom du Tag *</label>
                                <input type="text" class="form-control" id="tag_name" name="name" placeholder="Ex: Pixel Facebook - Base" required>
                            </div>

                            <div class="form-group">
                                <label for="tag_code_snippet">Code Snippet *</label>
                                <textarea class="form-control" id="tag_code_snippet" name="code_snippet" rows="8" placeholder="Collez ici le code <script>...</script> ou autre fourni par la plateforme." required></textarea>
                                <small class="text-warning">Attention : L'injection de code peut affecter la performance ou la sécurité de votre site. N'ajoutez que du code provenant de sources fiables.</small>
                            </div>

                             <div class="form-group">
                                <label for="tag_placement">Emplacement d'Injection *</label>
                                <select class="form-control" id="tag_placement" name="placement" required>
                                    <option value="head">Dans la balise <head></option>
                                    <option value="body_start">Au début de la balise <body></option>
                                    <option value="body_end">Juste avant la fermeture de </body></option>
                                </select>
                            </div>

                             <div class="form-group">
                                <label for="tag_description">Description (Optionnel)</label>
                                <textarea class="form-control" id="tag_description" name="description" rows="2" placeholder="Note interne pour vous rappeler l'utilité de ce tag"></textarea>
                            </div>

                             <div class="row">
                                <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="tag_sort_order">Ordre d'injection</label>
                                        <input type="number" class="form-control" id="tag_sort_order" name="sort_order" value="0" min="0">
                                        <small>Si plusieurs tags au même endroit, le plus petit nombre est injecté avant.</small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="tag_active">Actif</label>
                                        <select class="form-control" id="tag_active" name="is_active">
                                            <option value="1">Oui (Injecté sur le site)</option>
                                            <option value="0">Non (Désactivé)</option>
                                        </select>
                                    </div>
                                </div>
                             </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer le Tag</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section> <!-- /#container -->

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script> <!-- Votre JS admin global -->

    <script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        // Gestion Modale Tag (Similaire aux codes promo)
        function resetTagModal() {
            $('#tagModalLabel').text('Ajouter un Tag');
            $('#tagForm')[0].reset();
            $('#tag_id').val('');
            $('#tag_active').val('1'); // Actif par défaut
            $('#tag_sort_order').val('0');
        }

        $('#addTagBtn').on('click', resetTagModal);

        // Pré-remplissage pour l'édition (Nécessite un appel AJAX pour récupérer code_snippet et description)
        $('.edit-tag-btn').on('click', function() {
            resetTagModal();
            var $btn = $(this);
            var tagId = $btn.data('id');
            $('#tagModalLabel').text('Modifier le Tag');
            $('#tag_id').val(tagId);

            // *** Faire un appel AJAX pour récupérer les détails (surtout code_snippet et description) ***
            $.ajax({
                url: 'ajax_get_tag_details.php', // ** CRÉER CE SCRIPT PHP **
                type: 'GET',
                data: { id: tagId },
                dataType: 'json',
                success: function(tagData) {
                    if(tagData && tagData.success) {
                        $('#tag_name').val(tagData.name);
                        $('#tag_code_snippet').val(tagData.code_snippet); // ATTENTION: Sécurité XSS si interprété
                        $('#tag_placement').val(tagData.placement);
                        $('#tag_description').val(tagData.description);
                        $('#tag_sort_order').val(tagData.sort_order);
                        $('#tag_active').val(tagData.is_active);
                    } else {
                         alert("Erreur: Impossible de charger les détails du tag.");
                         $('#tagModal').modal('hide'); // Fermer la modale si erreur
                    }
                },
                error: function() {
                     alert("Erreur serveur lors du chargement des détails.");
                     $('#tagModal').modal('hide');
                }
            });
             // Ne pas ouvrir la modale tout de suite, attendre la réponse AJAX
             // $('#tagModal').modal('show'); // Déplacé dans le success de l'AJAX implicitement via le data-toggle/target du bouton
        });

         $('#tagModal').on('hidden.bs.modal', resetTagModal);
    });
    </script>

</body>
</html>