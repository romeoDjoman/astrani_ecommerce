<?php
session_start();
require_once('../connect_data.php'); // Inclure la connexion à la base de données

// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$errors = [];
$addresses = []; // Tableau pour stocker les adresses
$address = [ // Initialiser le tableau d'adresse pour le formulaire de modification
        'address' => '',
        'city' => '',
        'country' => '',
        'phone' => ''
];

// --- Récupérer les adresses de livraison de l'utilisateur ---
try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        $stmt_get_addresses = $db->prepare("SELECT id, address, city, country, phone, is_default FROM address_delivery_customers WHERE user_id = ?");
        $stmt_get_addresses->execute([$user_id]);
        $addresses = $stmt_get_addresses->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $message = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération des informations: " . $e->getMessage();
}

// --- Traitement du formulaire (si soumis) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $address_id = isset($_POST['address_id']) ? intval($_POST['address_id']) : 0; // ID de l'adresse à modifier
    $address_new = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
    $city = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '';
    $country = isset($_POST['country']) ? htmlspecialchars($_POST['country']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';

    // Validation des champs (ajouter plus de validations)
    if (empty($address_new)) {
        $errors[] = "L'adresse est obligatoire.";
    }
    if (empty($city)) {
        $errors[] = "La ville est obligatoire.";
    }
    if (empty($country)) {
        $errors[] = "Le pays est obligatoire.";
    }

    if (empty($errors)) {
        try {
            $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
            if ($db) {
                if ($address_id > 0) {
                  // Modification d'une adresse existante
                   $stmt = $db->prepare("UPDATE address_delivery_customers SET address = ?, city = ?, country = ?, phone = ? WHERE id = ? AND user_id = ?");
                   $stmt->execute([$address_new, $city, $country, $phone, $address_id, $user_id]);
                   if ($stmt->rowCount() > 0) {
                    $message = "Adresse mise à jour avec succès.";
                   } else {
                       $message = "Aucune modification effectuée.";
                   }
                }else {
                    // Insertion d'une nouvelle adresse
                    $stmt = $db->prepare("INSERT INTO address_delivery_customers (user_id, address, city, country, phone, is_default) VALUES (?, ?, ?, ?, ?, 1)");
                    $stmt->execute([$user_id, $address_new, $city, $country, $phone]);
                    $message = "Adresse ajoutée avec succès.";

                }

                // après insertion ou modification, on recharge la liste des adresses
                $stmt_get_addresses = $db->prepare("SELECT id, address, city, country, phone, is_default FROM address_delivery_customers WHERE user_id = ?");
                $stmt_get_addresses->execute([$user_id]);
                $addresses = $stmt_get_addresses->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $errors[] = "Erreur de connexion à la base de données.";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la mise à jour de l'adresse: " . $e->getMessage();
        }
    }
    if (!empty($errors)) {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// --- Définir l'adresse par défaut (si le paramètre 'default' est présent) ---
if (isset($_GET['set_default']) && is_numeric($_GET['set_default'])) {
    $new_default_id = intval($_GET['set_default']);
    try {
        $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
        if ($db) {
            // D'abord, désactiver l'adresse par défaut actuelle
            $stmt_reset_default = $db->prepare("UPDATE address_delivery_customers SET is_default = 0 WHERE user_id = ?");
            $stmt_reset_default->execute([$user_id]);

            // Ensuite, définir la nouvelle adresse comme par défaut
            $stmt_set_default = $db->prepare("UPDATE address_delivery_customers SET is_default = 1 WHERE id = ? AND user_id = ?");
            $stmt_set_default->execute([$new_default_id, $user_id]);

            $_SESSION['success_message'] = "L'adresse par défaut a été modifiée.";
        } else {
            $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Erreur lors de la définition de l'adresse par défaut: " . $e->getMessage();
    }
    header("Location: adress_delivery.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnet d'Adresses - Astrani</title>
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        @font-face {
            font-family: 'TAN Mon Chéri';
            src: url("../fonts/DFVN_TAN_MON_CHERI.otf");
            src: url("../fonts/DFVN_TAN_MON_CHERI.otf") format("opentype"),
                url("../fonts/DFVN_TAN_MON_CHERI.ttf") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        <?PHP  if ($_SESSION['police']=="Tan Mon Chéri") { ?>
            h1, h2, h3, h4, h5, h6 {
                font-family: 'TAN Mon Chéri', sans-serif !important;
            }

            p, li, span, ol, td{
                font-family: 'oswald', sans-serif !important;
            }
        <?PHP } ?>

        <?PHP  if ($_SESSION['police']!="Tan Mon Chéri") { ?>
            h1, h2, h3, h4, h5, h6, a {
                font-family: <?PHP echo$_SESSION['police']; ?> !important;
            }

            p, li, span, ol, td{
                font-family: 'Times New Roman', sans-serif !important;
            }
        <?PHP } ?>
        body {
            background-color: #f8f9fa;
        }
        /* Styles pour la barre latérale */
        #sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100; /* Assurez-vous qu'elle est au-dessus des autres éléments */
            padding: 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
             width: 280px; /* Ajustez selon vos besoins */
              background-color: #192948; /* Bleu foncé */
            color: #FFC107; /* Or */
        }

        #sidebar .sidebar-sticky {
            position: -webkit-sticky;
            position: sticky;
            height: calc(100vh - 48px);
            padding-top: .5rem;
        }

        #sidebar .nav-link {
            font-weight: 500;
            color: #333;
        }

        #sidebar .nav-link.active {
            color: #007bff;
        }

        #sidebar .nav-link:hover {
            color: #007bff;
        }
        main {
            padding-top: 20px; /* Ajustez selon la hauteur de votre en-tête */
            padding-bottom: 20px;
        }
        .ml-auto {
            margin-left: auto !important;
        }
          /* Ajustement pour le contenu principal */
        main {
            margin-left: 280px; /* Égal à la largeur de la barre latérale */
            padding-right: 20px; /* Ajustez selon vos besoins */
        }

        /* Style pour l'icone back*/
        #sidebar .nav-item:first-child .nav-link {
            padding-top: 1.25rem; /* Ajoute de l'espacement au premier élément */
        }

        #sidebar .nav-item:last-child .nav-link {
            padding-bottom: 1.25rem; /* Ajoute de l'espacement au dernier élément */
        }
        .container {
            margin-top: 2rem;
        }
        .card {
            border: none;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }
        .card-header {
            background-color: #fff;
            border-bottom: none;
            padding: 1.5rem;
        }
        .card-title {
            font-size: 1rem;
            color: #28a745; /* Green Épicerie BROU */
        }
        .table thead th {
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody td {
            border-top: none;
        }
        footer {
            text-align: center;
            padding: 2rem;
            color: #777;
        }
        .badge-pending {
            background-color: #ffc107; /* Jaune */
            color: #000;
        }
        .badge-processing {
            background-color: #17a2b8; /* Cyan */
            color: #fff;
        }
        .badge-shipped {
            background-color: #007bff; /* Bleu */
            color: #fff;
        }
        .badge-delivered {
            background-color: #28a745; /* Vert */
            color: #fff;
        }
        .badge-cancelled {
            background-color: #dc3545; /* Rouge */
            color: #fff;
        }
        .address-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative; /* Pour le bouton par défaut */
        }

         .btn-circle {
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 0; /* Important pour éviter un padding par défaut */
        }

        .btn-circle i {
            margin: 0; /* Supprime la marge des icônes */
        }
          .default-address-indicator {
              position: absolute;
              top: 5px;
              right: 5px;
              font-size: 0.8rem;
              color: #28a745;
          }
    </style>
</head>
<body>

    <!-- Header Section Begin -->
    <?php INCLUDE('header_member.php'); ?>
    <!-- Header End -->

    <main role="main" class="col-md-8 ml-sm-auto col-lg-9 px-md-4" style="min-height: 500px;" >
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Carnet d'Adresses</h1>
        </div>
        <!-- Affichage des messages de succès et d'erreur -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php echo implode("<br>", $errors); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($message)): ?>
            <div class="alert alert-info">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <!-- Bouton pour ouvrir la modale d'ajout d'adresse -->
                <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#addAddressModal">
                    <i class="fas fa-plus"></i> Ajouter une adresse
                </button>

                <?php if (count($addresses) > 0): ?>
                    <?php foreach ($addresses as $addr): ?>
                        <div class="address-card">
                            <?php if ($addr['is_default']): ?>
                                <span class="default-address-indicator"><i class="fas fa-check-circle"></i> Par défaut</span>
                            <?php endif; ?>
                            <p><strong>Adresse:</strong> <?php echo htmlspecialchars($addr['address']); ?></p>
                            <p><strong>Ville:</strong> <?php echo htmlspecialchars($addr['city']); ?></p>
                            <p><strong>Pays:</strong> <?php echo htmlspecialchars($addr['country']); ?></p>
                            <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($addr['phone'] ?? 'N/A'); ?></p>

                            <!-- Boutons Modifier et Supprimer (à implémenter) -->
                            <button type="button" class="btn btn-sm btn-primary mr-2" data-toggle="modal" data-target="#editAddressModal"
                                    data-id="<?php echo $addr['id']; ?>"
                                    data-address="<?php echo htmlspecialchars($addr['address']); ?>"
                                    data-city="<?php echo htmlspecialchars($addr['city']); ?>"
                                    data-country="<?php echo htmlspecialchars($addr['country']); ?>"
                                    data-phone="<?php echo htmlspecialchars($addr['phone'] ?? ''); ?>">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $addr['id']; ?>)">
                                     <i class="fas fa-trash"></i> Supprimer
                                 </button>

                            <?php if (!$addr['is_default']): ?>
                                <a href="adress_delivery.php?set_default=<?php echo $addr['id']; ?>" class="btn btn-sm btn-outline-secondary">Définir par défaut</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Vous n'avez aucune adresse de livraison enregistrée.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modale Ajouter Adresse -->
    <div class="modal fade" id="addAddressModal" tabindex="-1" role="dialog" aria-labelledby="addAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAddressModalLabel">Ajouter une adresse</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form method="post">
                            <div class="form-group">
                                <label for="address"><i class="fas fa-map-marker-alt"></i> Adresse :</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="Adresse" value="" required>
                            </div>
                            <div class="form-group">
                                <label for="city"><i class="fas fa-city"></i> Ville :</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="Ville" value="" required>
                            </div>
                             <div class="form-group">
                                <label for="country"><i class="fas fa-flag"></i> Pays :</label>
                                <input type="text" class="form-control" id="country" name="country" placeholder="Pays" value="" required>
                            </div>
                            <div class="form-group">
                                <label for="phone"><i class="fas fa-phone"></i> Téléphone :</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Téléphone" value="" >
                            </div>
                            <button type="submit" class="btn btn-primary">Enregistrer l'adresse</button>
                        </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale Modifier Adresse -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">Modifier l'adresse</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" name="address_id" id="edit_address_id" value="">
                        <div class="form-group">
                            <label for="edit_address"><i class="fas fa-map-marker-alt"></i> Adresse :</label>
                            <input type="text" class="form-control" id="edit_address" name="address" placeholder="Adresse" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_city"><i class="fas fa-city"></i> Ville :</label>
                            <input type="text" class="form-control" id="edit_city" name="city" placeholder="Ville" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_country"><i class="fas fa-flag"></i> Pays :</label>
                            <input type="text" class="form-control" id="edit_country" name="country" placeholder="Pays" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_phone"><i class="fas fa-phone"></i> Téléphone :</label>
                            <input type="tel" class="form-control" id="edit_phone" name="phone" placeholder="Téléphone">
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section Begin -->
    <?php INCLUDE('footer_member.php'); ?>
    <!-- Footer Section End -->
     <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
      // Fonction pour pré-remplir la modale de modification
        $('#editAddressModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Bouton qui a déclenché la modale
            var addressId = button.data('id');
            var address = button.data('address');
            var city = button.data('city');
            var country = button.data('country');
            var phone = button.data('phone');

            var modal = $(this);
            modal.find('#edit_address_id').val(addressId);
            modal.find('#edit_address').val(address);
            modal.find('#edit_city').val(city);
            modal.find('#edit_country').val(country);
            modal.find('#edit_phone').val(phone);
        });

        function confirmDelete(addressId) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cette adresse ?")) {
                window.location.href = 'delete_address.php?id=' + addressId; //  Créez ce script
            }
        }
    </script>
</body>
</html>