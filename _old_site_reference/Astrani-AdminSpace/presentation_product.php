<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$active_page = 'gestion_slide';

// --- Config ---
$banner_image_path_prefix = 'img/featured_banners/';
$article_image_path_prefix = 'admin/img/articles/';
$default_article_image = 'img/default-product.png';

// --- Récupération Données ---
$sections = [];
$all_products = []; // Pour le sélecteur
$error_db = '';

if ($db_connection) {
    try {
        // Récupérer les infos des sections
        $stmt_secs = $db_connection->query("SELECT * FROM featured_sections ORDER BY sort_order ASC");
        $sections_raw = $stmt_secs->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer TOUS les articles pour le sélecteur (optimisation: ne charger que id et nom)
        $stmt_all_prods = $db_connection->query("SELECT id, nom FROM articles ORDER BY nom ASC");
        $all_products = $stmt_all_prods->fetchAll(PDO::FETCH_ASSOC);

        // Préparer la requête pour les produits liés à une section
        $sql_linked_prods = "SELECT fsp.id as link_id, fsp.article_id, fsp.sort_order, a.nom as article_nom
                             FROM featured_section_products fsp
                             JOIN articles a ON fsp.article_id = a.id
                             WHERE fsp.section_id = :section_id
                             ORDER BY fsp.sort_order ASC";
        $stmt_linked_prods = $db_connection->prepare($sql_linked_prods);

        // Associer les produits liés à chaque section
        foreach ($sections_raw as $sec) {
            $section_id = $sec['id'];
            $stmt_linked_prods->bindParam(':section_id', $section_id, PDO::PARAM_INT);
            $stmt_linked_prods->execute();
            $sec['linked_products'] = $stmt_linked_prods->fetchAll(PDO::FETCH_ASSOC);
            $sections[] = $sec; // Ajouter la section avec ses produits liés
        }

    } catch (Exception $e) { $error_db = "Erreur BDD: " . $e->getMessage(); error_log($error_db); }
} else { $error_db = "Erreur connexion BDD."; }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion Sections Accueil</title>
    <!-- CSS (similaire à gestion_banners.php) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
     <!-- Select2 CSS (Optionnel, pour une meilleure sélection produit) -->
     <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> -->
     <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" /> -->
    <style>
        .mb-3 { margin-bottom: 15px; } .mt-3 { margin-top: 15px; }
        .img-preview-small { max-height: 40px; max-width: 80px; border: 1px solid #ddd; }
        .img-preview-modal { max-height: 150px; max-width: 100%; margin-top: 10px; display: none; border: 1px solid #ddd; }
        .linked-product-item { display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee; }
        .linked-product-item:last-child { border-bottom: none; }
         /* Style pour Select2 dans une modale */
         /* .select2-container--bootstrap .select2-dropdown { z-index: 1060 !important; } */
         /* .select2-container--bootstrap .select2-selection--multiple { min-height: 100px; } */
        form input[type=file] {
            display: block;
        }
    </style>
</head>
<body>
    <section id="container" class="">
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre -->
                <div class="row"><div class="col-lg-12"><h3 class="page-header"><i class="fa fa-th-large"></i> Gestion Sections Accueil</h3><ol class="breadcrumb"><li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li><li><i class="fa fa-desktop"></i>Gestion Design</li><li class="active">Sections Accueil</li></ol></div></div>

                <!-- Messages Session -->
                <?php // --- Affichage messages --- (code identique à gestion_banners.php) ---
                    $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); }
                    if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; ?> <?php if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; ?> <?php if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>
                <?php // --- Fin messages --- ?>

                <?php if (!empty($error_db)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($sections as $section): ?>
                            <div class="col-lg-6">
                                <section class="panel">
                                    <header class="panel-heading">
                                        Section: <?php echo htmlspecialchars($section['title']); ?> (<?php echo $section['is_active'] ? '<span class="text-success">Active</span>' : '<span class="text-muted">Inactive</span>'; ?>)
                                        <span class="pull-right">
                                             <button type="button" class="btn btn-primary btn-xs edit-section-btn" title="Modifier les détails de la section"
                                                     data-id="<?php echo $section['id']; ?>"
                                                     data-title="<?php echo htmlspecialchars($section['title']); ?>"
                                                     data-bannertitle="<?php echo htmlspecialchars($section['banner_title'] ?? ''); ?>"
                                                     data-bannerlink="<?php echo htmlspecialchars($section['banner_link_url']); ?>"
                                                     data-bannerimage="<?php echo $banner_image_path_prefix . htmlspecialchars($section['banner_image_filename']); ?>"
                                                     data-active="<?php echo $section['is_active']; ?>"
                                                     data-order="<?php echo $section['sort_order']; ?>"
                                                     data-toggle="modal" data-target="#sectionDetailsModal">
                                                 <i class="fa fa-pencil"></i> Détails
                                             </button>
                                        </span>
                                    </header>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Bannière Latérale:</strong><br>
                                                <img src="<?php echo $banner_image_path_prefix . htmlspecialchars($section['banner_image_filename']); ?>" class="img-responsive img-thumbnail mt-2" alt="Bannière">
                                                <small>Titre: <?php echo htmlspecialchars($section['banner_title'] ?? 'N/A'); ?></small><br>
                                                <small>Lien: <a href="<?php echo htmlspecialchars($section['banner_link_url']); ?>" target="_blank">Voir</a></small>
                                            </div>
                                            <div class="col-md-8">
                                                <strong>Produits Associés :</strong>
                                                <button type="button" class="btn btn-success btn-xs pull-right add-product-btn" title="Ajouter des produits"
                                                        data-section-id="<?php echo $section['id']; ?>"
                                                        data-section-title="<?php echo htmlspecialchars($section['title']); ?>"
                                                        data-toggle="modal" data-target="#addProductModal">
                                                    <i class="fa fa-plus"></i> Ajouter
                                                </button>
                                                <div id="linked-products-<?php echo $section['id']; ?>" class="mt-3" style="max-height: 200px; overflow-y: auto;">
                                                    <?php if (!empty($section['linked_products'])): ?>
                                                        <?php foreach($section['linked_products'] as $linked_prod): ?>
                                                            <div class="linked-product-item" data-link-id="<?php echo $linked_prod['link_id']; ?>">
                                                                <span><?php echo htmlspecialchars($linked_prod['article_nom']); ?> (ID: <?php echo $linked_prod['article_id']; ?>)</span>
                                                                <a href="S_remove_product_from_section.php?link_id=<?php echo $linked_prod['link_id']; ?>"
                                                                   class="btn btn-danger btn-xs remove-product-link"
                                                                   title="Retirer ce produit de la section"
                                                                   onclick="return confirm('Retirer ce produit de cette section ?');">
                                                                    <i class="fa fa-times"></i>
                                                                </a>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <p class="text-muted">Aucun produit associé.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section> <!-- /.wrapper -->
        </section> <!-- /#main-content -->

         <!-- Modale Editer Détails Section -->
        <div class="modal fade" id="sectionDetailsModal" tabindex="-1" role="dialog" aria-labelledby="sectionDetailsModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_save_featured_section.php" method="post" enctype="multipart/form-data" id="sectionDetailsForm">
                        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button><h4 class="modal-title" id="sectionDetailsModalLabel">Modifier Détails Section</h4></div>
                        <div class="modal-body">
                            <input type="hidden" name="section_id" id="edit_section_id">
                            <div class="form-group"><label for="edit_title">Titre de la Section *</label><input type="text" class="form-control" id="edit_title" name="title" required></div>
                            <div class="form-group"><label for="edit_banner_title">Titre SUR la Bannière Latérale</label><input type="text" class="form-control" id="edit_banner_title" name="banner_title"></div>
                            <div class="form-group"><label for="edit_banner_link">Lien URL Bannière Latérale *</label><input type="text" class="form-control" id="edit_banner_link" name="banner_link_url" required></div>
                            <div class="form-group">
                                <label for="edit_banner_image">Image Bannière Latérale</label>
                                <input type="file" class="form-control-file" id="edit_banner_image" name="banner_image" accept="image/*">
                                <small class="help-block">Laisser vide pour conserver l'image actuelle.</small>
                                <img src="#" alt="Aperçu" class="img-preview-modal" id="editImagePreviewModal" />
                            </div>
                            <div class="row">
                                <div class="col-sm-6"><div class="form-group"><label for="edit_sort_order">Ordre Affichage Section</label><input type="number" class="form-control" id="edit_sort_order" name="sort_order" value="0" min="0"></div></div>
                                <div class="col-sm-6"><div class="form-group"><label for="edit_is_active">État Section</label><select name="is_active" id="edit_is_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div></div>
                            </div>
                             <small class="text-muted">* Champs obligatoires.</small>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button><button type="submit" class="btn btn-primary">Enregistrer Détails</button></div>
                    </form>
                </div>
            </div>
        </div>

         <!-- Modale Ajouter Produit à Section -->
         <div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-labelledby="addProductModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="S_add_products_to_section.php" method="post" id="addProductForm">
                         <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button><h4 class="modal-title" id="addProductModalLabel">Ajouter Produit(s)</h4></div>
                         <div class="modal-body">
                              <input type="hidden" name="section_id" id="add_section_id">
                              <p>Ajouter à la section : <strong id="add_section_title_display"></strong></p>
                              <div class="form-group">
                                   <label for="product_ids">Sélectionner Produit(s) *</label>
                                   <select name="article_ids[]" id="product_ids" class="form-control" multiple required size="10" data-placeholder="Choisissez un ou plusieurs produits...">
                                        <?php foreach($all_products as $prod): ?>
                                            <option value="<?php echo $prod['id']; ?>"><?php echo htmlspecialchars($prod['nom']); ?> (ID: <?php echo $prod['id']; ?>)</option>
                                        <?php endforeach; ?>
                                   </select>
                                    <small class="help-block">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs produits.</small>
                              </div>
                              <small class="text-muted">* Champs obligatoires.</small>
                         </div>
                         <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button><button type="submit" class="btn btn-success">Ajouter Sélection</button></div>
                    </form>
                </div>
            </div>
         </div>

    </section> <!-- /#container -->

    <!-- JS -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <script src="js/scripts.js"></script>
     <!-- Select2 JS (Optionnel) -->
     <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();

             // Optionnel: Initialiser Select2 si vous l'utilisez
            // $('#product_ids').select2({ theme: "bootstrap", width: '100%', dropdownParent: $("#addProductModal") });


            // --- Modale Editer Détails Section ---
            function resetSectionDetailsModal() {
                 $('#sectionDetailsForm')[0].reset();
                 $('#edit_section_id').val('');
                 $('#editImagePreviewModal').hide().attr('src', '#');
            }
             $('.edit-section-btn').on('click', function() {
                resetSectionDetailsModal();
                $('#sectionDetailsModalLabel').text('Modifier Détails Section: ' + $(this).data('title'));
                $('#edit_section_id').val($(this).data('id'));
                $('#edit_title').val($(this).data('title'));
                $('#edit_banner_title').val($(this).data('bannertitle'));
                $('#edit_banner_link').val($(this).data('bannerlink'));
                $('#edit_sort_order').val($(this).data('order'));
                $('#edit_is_active').val($(this).data('active'));
                var currentImg = $(this).data('bannerimage');
                if (currentImg) $('#editImagePreviewModal').attr('src', currentImg).show();
            });
             $('#edit_banner_image').on('change', function(e) { /* ... preview logic ... */
                var preview = $('#editImagePreviewModal'); if (e.target.files && e.target.files[0]) { var reader = new FileReader(); reader.onload = function(ev) { preview.attr('src', ev.target.result).show(); }; reader.readAsDataURL(e.target.files[0]); } else { var originalImage = $('.edit-section-btn[data-id="'+$('#edit_section_id').val()+'"]').data('bannerimage'); if($('#edit_section_id').val() && originalImage){ preview.attr('src', originalImage).show(); } else { preview.hide().attr('src', '#'); } }
             });
             $('#sectionDetailsModal').on('hidden.bs.modal', resetSectionDetailsModal);


            // --- Modale Ajouter Produit ---
            function resetAddProductModal() {
                $('#addProductForm')[0].reset();
                $('#add_section_id').val('');
                $('#add_section_title_display').text('');
                 // Si Select2 utilisé: $('#product_ids').val(null).trigger('change');
            }
            $('.add-product-btn').on('click', function() {
                 resetAddProductModal();
                 var sectionId = $(this).data('section-id');
                 var sectionTitle = $(this).data('section-title');
                 $('#add_section_id').val(sectionId);
                 $('#add_section_title_display').text(sectionTitle);
                 // Optionnel: Décocher les produits déjà liés à CETTE section dans le selecteur
                 $('#product_ids option').prop('disabled', false); // Réactiver tout
                 $('#linked-products-' + sectionId + ' .linked-product-item').each(function() {
                      var linkedProdId = $(this).data('link-id').toString().split('-').pop(); // Extraire l'ID produit si nécessaire
                      // Adapter la logique si link_id n'est pas juste l'id produit
                      // Pour l'instant, on suppose qu'on peut extraire l'ID produit du nom ou d'un data attribute
                      // Exemple: on suppose que l'ID est dans le texte pour l'instant
                      var text = $(this).find('span').text();
                      var match = text.match(/\(ID: (\d+)\)/);
                      if (match && match[1]) {
                          $('#product_ids option[value="' + match[1] + '"]').prop('disabled', true);
                      }
                 });
                  // Si Select2: $('#product_ids').trigger('change');
            });
            $('#addProductModal').on('hidden.bs.modal', resetAddProductModal);

        });
    </script>

</body>
</html>