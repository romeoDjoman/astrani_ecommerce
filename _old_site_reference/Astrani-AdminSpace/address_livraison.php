<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
$active_page = 'gestion_livraison';

// --- Récupération des points existants ---
$delivery_points = []; $error_db = '';
if ($db_connection) {
    try {
        $stmt = $db_connection->query("SELECT * FROM delivery_points ORDER BY sort_order ASC, name ASC");
        $delivery_points = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { /* ... gestion erreur ... */ }
} else { /* ... gestion erreur connexion ... */ }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion Points de Livraison</title>
    <!-- CSS Includes -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet">
    <style> .action-buttons { margin-bottom: 20px; } </style>
</head>
<body>
<section id="container" class="">
    <?php require_once('S_include_header_admin.php'); ?>
    <?php require_once('menu.php'); ?>

    <section id="main-content">
        <section class="wrapper">
            <!-- Titre -->
            <div class="row"><div class="col-lg-12"><h3 class="page-header"><i class="fa fa-truck"></i> Gestion Points/Zones de Livraison</h3><!-- Breadcrumb --></div></div>
            <!-- Boutons Action -->
            <div class="row action-buttons"><div class="col-lg-12"><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#deliveryPointModal" id="addDeliveryPointBtn"><i class="fa fa-plus"></i> Ajouter un Point/Zone</button></div></div>
            <!-- Messages Session -->
            <?php /* ... Code PHP/HTML pour afficher les messages $_SESSION ... */ ?>
             <?php $success_msg = ''; $error_msg = ''; $warning_msg = ''; if (isset($_SESSION['success_message'])) { $success_msg = $_SESSION['success_message']; unset($_SESSION['success_message']); } if (isset($_SESSION['error_message'])) { $error_msg = $_SESSION['error_message']; unset($_SESSION['error_message']); } if (isset($_SESSION['warning_message'])) { $warning_msg = $_SESSION['warning_message']; unset($_SESSION['warning_message']); } if (!empty($success_msg)): ?> <div class="alert alert-success alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $success_msg; ?></div> <?php endif; if (!empty($error_msg)): ?> <div class="alert alert-danger alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $error_msg; ?></div> <?php endif; if (!empty($warning_msg)): ?> <div class="alert alert-warning alert-dismissible fade in" role="alert"><button type="button" class="close" data-dismiss="alert">×</button><?php echo $warning_msg; ?></div> <?php endif; ?>

            <!-- Tableau -->
            <div class="row"><div class="col-lg-12"><section class="panel"><header class="panel-heading">Points et Zones de Livraison</header><div class="panel-body"><div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead><tr><th>Nom</th><th>Adresse/Ville</th><th>Détails</th><th>Poids (Min-Max) kg</th><th class="text-right">Coût</th><th>État</th><th>Ordre</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php if (!empty($delivery_points)): foreach ($delivery_points as $dp): $is_active = (bool)$dp['is_active']; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dp['name']); ?></td>
                            <td><?php echo htmlspecialchars($dp['address'] ?? ''); ?><br><small><?php echo htmlspecialchars($dp['city'] ?? ''); ?></small></td>
                            <td><small><?php echo nl2br(htmlspecialchars($dp['details'] ?? '')); ?></small></td>
                            <td><?php echo number_format($dp['min_weight'], 3, ',', ' '); ?> - <?php echo number_format($dp['max_weight'], 3, ',', ' '); ?></td>
                            <td class="text-right"><?php echo number_format($dp['shipping_cost'], 2, ',', ' '); ?> XOF</td>
                            <td><span class="label <?php echo $is_active ? 'label-success' : 'label-default'; ?>"><?php echo $is_active ? 'Actif' : 'Inactif'; ?></span></td>
                            <td><?php echo $dp['sort_order']; ?></td>
                            <td>
                                <button type="button" class="btn btn-primary btn-xs edit-dp-btn" data-id="<?php echo $dp['id']; ?>" data-record='<?php echo json_encode($dp, JSON_HEX_APOS | JSON_HEX_QUOT); ?>' title="Modifier"><i class="fa fa-pencil"></i></button>
                                <a href="S_delete_delivery_point.php?id=<?php echo $dp['id']; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Supprimer ce point/tarif ?');" title="Supprimer"><i class="fa fa-trash-o"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?><tr><td colspan="8" class="text-center">Aucun point/zone de livraison défini.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div></div></section></div></div>
        </section>
    </section>

     <!-- Modale Ajout/Modif Point Livraison -->
    <div class="modal fade" id="deliveryPointModal" tabindex="-1" role="dialog"> <div class="modal-dialog modal-lg"> <div class="modal-content">
        <form action="S_save_delivery_point.php" method="post" id="dpForm">
            <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button><h4 class="modal-title" id="dpModalLabel">Ajouter Point/Zone</h4></div>
            <div class="modal-body">
                <input type="hidden" name="dp_id" id="dp_id">
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="dp_name">Nom *</label><input type="text" class="form-control" id="dp_name" name="name" required></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="dp_city">Ville</label><input type="text" class="form-control" id="dp_city" name="city"></div></div>
                </div>
                <div class="form-group"><label for="dp_address">Adresse (si point relais)</label><input type="text" class="form-control" id="dp_address" name="address"></div>
                <div class="form-group"><label for="dp_details">Détails (horaires, etc.)</label><textarea class="form-control" id="dp_details" name="details" rows="2"></textarea></div>
                <hr><h4>Tarification par Poids</h4>
                <div class="row">
                    <div class="col-md-4"><div class="form-group"><label for="dp_min_weight">Poids Min (kg) *</label><input type="number" step="0.001" min="0" class="form-control" id="dp_min_weight" name="min_weight" value="0.000" required></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="dp_max_weight">Poids Max (kg) *</label><input type="number" step="0.001" min="0" class="form-control" id="dp_max_weight" name="max_weight" value="999.999" required></div></div>
                    <div class="col-md-4"><div class="form-group"><label for="dp_shipping_cost">Coût Livraison (XOF) *</label><input type="number" step="0.01" min="0" class="form-control" id="dp_shipping_cost" name="shipping_cost" required></div></div>
                </div>
                 <hr>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label for="dp_sort_order">Ordre d'affichage</label><input type="number" min="0" class="form-control" id="dp_sort_order" name="sort_order" value="0"></div></div>
                    <div class="col-md-6"><div class="form-group"><label for="dp_active">État</label><select name="is_active" id="dp_active" class="form-control"><option value="1">Actif</option><option value="0">Inactif</option></select></div></div>
                </div>
                 <small class="text-muted">* Champs obligatoires.</small>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button><button type="submit" class="btn btn-primary">Enregistrer</button></div>
        </form>
    </div></div></div>

</section>
<!-- JS -->
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.scrollTo.min.js"></script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
    function resetDpModal(){ $('#dpModalLabel').text('Ajouter Point/Zone'); $('#dpForm')[0].reset(); $('#dp_id').val(''); $('#dp_active').val('1'); $('#dp_min_weight').val('0.000'); $('#dp_max_weight').val('999.999'); $('#dp_sort_order').val('0'); }
    $('#addDeliveryPointBtn').on('click', resetDpModal);
    $('.edit-dp-btn').on('click', function(){
        resetDpModal(); $('#dpModalLabel').text('Modifier Point/Zone');
        var data = $(this).data('record'); // Récupérer l'objet JSON
        if(typeof data === 'string') data = JSON.parse(data); // Parser si c'est une chaîne
        $('#dp_id').val(data.id); $('#dp_name').val(data.name); $('#dp_city').val(data.city);
        $('#dp_address').val(data.address); $('#dp_details').val(data.details);
        $('#dp_min_weight').val(data.min_weight); $('#dp_max_weight').val(data.max_weight);
        $('#dp_shipping_cost').val(data.shipping_cost); $('#dp_sort_order').val(data.sort_order);
        $('#dp_active').val(data.is_active);
        $('#deliveryPointModal').modal('show');
    });
    $('#deliveryPointModal').on('hidden.bs.modal', resetDpModal);
});
</script>
</body>
</html>