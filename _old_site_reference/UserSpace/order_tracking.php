<?php
session_start();
require_once('../connect_data.php');

// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        // Récupérer toutes les commandes de l'utilisateur, triées par date décroissante
        $stmt = $db->prepare("SELECT id, order_date, order_total, order_status FROM orders WHERE user_id = ? ORDER BY order_date DESC");
        $stmt->execute([$user_id]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        echo "Erreur de connexion à la base de données.";
        exit();
    }
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Commandes - Astrani</title>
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
    </style>
</head>
<body>

    <!-- Header Section Begin -->
    <?php INCLUDE('header_member.php'); ?>
    <!-- Header End -->

    <main role="main" class="col-md-8 ml-sm-auto col-lg-9 px-md-4" style="min-height: 500px;" >
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Suivi de Mes Commandes</h1>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-truck"></i> Toutes Mes Commandes</h2>
                    </div>
                    <div class="card-body">
                        <?php if (count($orders) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Numéro de Commande</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                                <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                                <td><?php echo htmlspecialchars($order['order_total']); ?> FCFA</td>
                                                <td>
                                                    <?php
                                                        $statusClass = '';
                                                        switch ($order['order_status']) {
                                                            case 'pending':
                                                                $statusClass = 'badge-pending';
                                                                break;
                                                            case 'processing':
                                                                $statusClass = 'badge-processing';
                                                                break;
                                                            case 'shipped':
                                                                $statusClass = 'badge-shipped';
                                                                break;
                                                            case 'delivered':
                                                                $statusClass = 'badge-delivered';
                                                                break;
                                                            case 'cancelled':
                                                                $statusClass = 'badge-cancelled';
                                                                break;
                                                            default:
                                                                $statusClass = 'badge-secondary';
                                                                break;
                                                        }
                                                    ?>
                                                    <span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($order['order_status']); ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="card-text">Vous n'avez pas encore passé de commande.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section Begin -->
    <?php INCLUDE('footer_member.php'); ?>
    <!-- Footer Section End -->

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>