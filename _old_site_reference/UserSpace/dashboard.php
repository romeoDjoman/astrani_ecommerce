<?php
session_start();
require_once('../connect_data.php');


// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Astrani</title>
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Style Css -->
    <link rel="stylesheet" href="css/style.css">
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
        .navbar {
            background-color: #28a745; /* Green Épicerie BROU */
        }
        .navbar-brand, .nav-link {
            color: #495057 !important;
        }
        .navbar-brand:hover, .nav-link:hover {
            color: #ddd !important;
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
            font-weight: bold;
            color: #28a745;
        }
        .list-group-item {
            border: none;
            border-bottom: 1px solid #f0f0f0;
        }
        .list-group-item:last-child {
            border-bottom: none;
        }
        footer {
            text-align: center;
            padding: 2rem;
            color: #777;
        }
        /* Styles pour la barre latérale */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100; /* Assurez-vous qu'elle est au-dessus des autres éléments */
            padding: 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }

        .sidebar-sticky {
            position: -webkit-sticky;
            position: sticky;
            height: calc(100vh - 48px);
            padding-top: .5rem;
        }

        .sidebar .nav-link {
            font-weight: 500;
            color: #333;
        }

        .sidebar .nav-link .fas {
            margin-right: 4px;
            color: #777;
        }

        .sidebar .nav-link.active {
            color: #007bff;
        }

        .sidebar .nav-link:hover {
            color: #007bff;
        }
        main {
            padding-top: 20px; /* Ajustez selon la hauteur de votre en-tête */
            padding-bottom: 20px;
        }
        .ml-auto {
            margin-left: auto !important;
        }
    </style>
</head>
<body>

    <!-- Header Section Begin -->
    <?php INCLUDE('header_member.php'); ?>
    <!-- Header End -->

    <main role="main" class="col-md-8 ml-sm-auto col-lg-9 px-md-4" style="min-height: 500px;" >
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tableau de Bord</h1>
      </div>

        <div class="row">
            <div class="col-md-4 p-2">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-user"></i> Votre Profil</h2>
                    </div>
                    <div class="card-body" id="user-profile">
                        <!-- Les informations de l'utilisateur seront chargées ici via JavaScript -->
                    </div>
                </div>
            </div>

            <div class="col-md-8 p-2">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-shopping-basket"></i> Vos 5 Dernières Commandes</h2>
                    </div>
                    <div class="card-body" id="recent-orders">
                        <!-- La liste des commandes sera chargée ici via JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </main>
    

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Charger les informations de l'utilisateur
            $.ajax({
                url: 'api/get_user_data.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        $('#user-profile').html('<div class="alert alert-danger">' + data.error + '</div>');
                    } else {
                        var profileHTML = `
                            <img src="${data.profile_picture || 'images/default_profile.png'}" alt="Photo de Profil" class="img-fluid rounded-circle mb-3" style="max-width: 150px;">
                            <h5 class="card-title">${data.firstname} ${data.lastname}</h5>
                            <p class="card-text">Email: ${data.email}</p>
                            <a href="profile.php" class="btn btn-primary btn-sm">Modifier votre profil <i class="fas fa-edit"></i></a>
                        `;
                        $('#user-profile').html(profileHTML);
                    }
                },
                error: function() {
                    $('#user-profile').html('<div class="alert alert-danger">Erreur de chargement des informations.</div>');
                }
            });

            // Charger les dernières commandes
            $.ajax({
                url: 'api/get_orders.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        $('#recent-orders').html('<div class="alert alert-danger">' + data.error + '</div>');
                    } else {
                        var ordersHTML = '';
                        if (data.length > 0) {
                            ordersHTML = '<ul class="list-group list-group-flush">';
                            $.each(data, function(index, order) {
                                var statusClass = '';
                                switch (order.order_status) {
                                    case 'pending':
                                        statusClass = 'badge-pending';
                                        break;
                                    case 'processing':
                                        statusClass = 'badge-processing';
                                        break;
                                    case 'shipped':
                                        statusClass = 'badge-shipped';
                                        break;
                                    case 'delivered':
                                        statusClass = 'badge-delivered';
                                        break;
                                    case 'cancelled':
                                        statusClass = 'badge-cancelled';
                                        break;
                                    default:
                                        statusClass = 'badge-secondary';
                                        break;
                                }
                                ordersHTML += `
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            Commande #${order.id}<br>
                                            <small class="text-muted">${order.order_date}</small>
                                        </div>
                                        <span>${order.order_total} FCFA</span>
                                        <span class="badge ${statusClass}">${order.order_status}</span>
                                    </li>
                                `;
                            });
                            ordersHTML += '</ul>';
                        } else {
                            ordersHTML = '<p class="card-text">Vous n\'avez pas encore passé de commande.</p>';
                        }
                        ordersHTML += '<a href="order_tracking.php" class="btn btn-link">Voir toutes vos commandes <i class="fas fa-arrow-right"></i></a>';
                        $('#recent-orders').html(ordersHTML);
                    }
                },
                error: function() {
                    $('#recent-orders').html('<div class="alert alert-danger">Erreur de chargement des commandes.</div>');
                }
            });
        });
    </script>
    <!-- Footer Section Begin -->
    <?php INCLUDE('footer_member.php'); ?>
    <!-- Footer Section End -->
</body>
</html>