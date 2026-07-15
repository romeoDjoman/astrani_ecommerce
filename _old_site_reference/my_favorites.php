<?php
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

// 1. Inclusions et Configuration
require_once('connect_data.php'); //  Votre fichier de connexion
require_once('function.php');   //Vos fonctions (formatPrice, etc.)

// --- Configuration ---
$is_page = 'my_favorites';
$image_base_path = 'Astrani-AdminSpace/img/articles/'; //  Adaptez le chemin !
$default_image_url = 'img/default-product.png';

// --- Récupération de l'ID de session ---
$session_id = session_id();

// 2. Vérification de la connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    die("Erreur: Impossible de se connecter à la base de données."); // Afficher un message si la connexion échoue
}

// --- Gestion des messages flash ---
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

// --- Traitement des Filtres (Catégorie) ---
$category_filter = trim(filter_input(INPUT_GET, 'category', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

// --- Récupération des Catégories pour le Filtre (Réutilisation) ---
$categories_for_filter = [];
try {
    $stmt_cats = $bdd->query("SELECT DISTINCT categorie_nom FROM articles"); // Adapter si vous avez une colonne nom et une colonne 'slug' ou 'key'
    $categories_for_filter = $stmt_cats->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    error_log("Erreur récupération catégories filtre: " . $e->getMessage());
    //  $error_db = "Erreur lors du chargement des catégories.";
}

// --- Construction de la Requête SQL (avec JOIN) ---
$sql_base = "SELECT
                a.id, a.nom, a.marque, a.prix, a.prix_solde, a.categorie_nom,
                ap.filename AS image_filename  -- Image principale
            FROM favorites f
            JOIN articles a ON f.article_id = a.id
            LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
            WHERE f.session_id = :session_id";

$conditions = [];
$params = [':session_id' => $session_id];

// 1. Filtre par Catégorie (Identique shop.php)
if (!empty($category_filter) && $category_filter !== 'all') {
    $conditions[] = "a.categorie_nom = :category";
    $params[':category'] = $category_filter;
}

// Construction de la clause WHERE
$sql_where = '';
if (!empty($conditions)) {
    $sql_where = " AND " . implode(" AND ", $conditions);
}
$sql_data = $sql_base . $sql_where . " ORDER BY f.added_at DESC";

// 3. Requête avec pagination (non présente dans cet exemple, mais à ajouter si beaucoup de favoris)
// On va récupérer tous les éléments.  S'il sont trop alors vous mettez en place la pagination.

$stmt = $bdd->prepare($sql_data);
$stmt->execute($params);
$articles_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris - Astrani</title>
    <link rel="icon" href="img/favicon.ico" type="image/png">
    <!-- CSS - Inclure les fichiers CSS que vous utilisez  -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'TAN Mon Chéri';
            src: url("fonts/DFVN_TAN_MON_CHERI.otf");
            src: url("fonts/DFVN_TAN_MON_CHERI.otf") format("opentype"),
                url("fonts/DFVN_TAN_MON_CHERI.ttf") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        <?PHP  if ($_SESSION['police']=="Tan Mon Chéri") { ?>
            h1, h2, h3, h4, h5, h6 {
                font-family: 'TAN Mon Chéri', sans-serif !important;
            }

            p, li, span, ol, td{
                font-family: 'Times New Roman', sans-serif !important;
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
        .filter-widget .list-group-item { padding: 8px 15px; border-radius: 0; border: none; background-color: transparent; }
        .filter-widget .list-group-item.active,
        .filter-widget .list-group-item.active:focus,
        .filter-widget .list-group-item.active:hover { background-color: #e7ab3c; border-color: #e7ab3c; color: #fff; }
        .filter-widget .list-group-item a { color: inherit; text-decoration: none; display: block; }
        .filter-widget .list-group-item a:hover { color: #e7ab3c; }
        .pagination>li>a, .pagination>li>span { color: #e7ab3c; }
        .pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover { background-color: #e7ab3c; border-color: #e7ab3c; }
        .product-item .pi-pic img { /* Style de l'image */
             width: 100%;
             height: 300px; /* Ajuster selon besoin */
             object-fit: cover;
        }

        /*Pour les icônes coeur*/
          .toggle-favorite i {
           font-size: 20px;
           color: #ccc; /* Couleur de base */
           transition: color 0.2s ease;
           margin-top: 5px;
          }

          .toggle-favorite i.fa-heart {
             color: red; /* Couleur si favori */
           }

          .toggle-favorite i:hover {
              color: #e74c3c; /* Rouge plus foncé au survol */
          }
    </style>

    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); // Passer l'objet connexion ?>

    <!-- Header -->
    <?php require_once('header.php'); ?>

    <!-- Breadcrumb (Similaire shop.php) -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="index.php"><i class="fa fa-home"></i> Accueil</a>
                        <span>Mes Favoris</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal -->
    <section class="product-shop spad">
        <div class="container">
            <!-- Affichage des messages de succès/erreur (comme sur shop.php) -->
            <?php
            if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($success_msg); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($error_msg); ?>
                </div>
            <?php endif; ?>
             <?php if (!empty($warning_msg)): ?>
                 <div class="alert alert-warning alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($warning_msg); ?>
                 </div>
             <?php endif; ?>

            <!-- Formulaire de Filtre (Catégorie) -->
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-5">
                    <div class="filter-widget">
                        <h4 class="fw-title">Filtres</h4>
                        <form method="GET" action="my_favorites.php" id="filterForm">
                            <div class="filter-catagories filter-widget">
                                <h4 class="fw-title">Catégories</h4>
                                <div class="list-group">
                                    <a href="my_favorites.php?category=all" class="list-group-item <?php echo (empty($category_filter) || $category_filter == 'all') ? 'active' : ''; ?>">Toutes les catégories</a>
                                    <?php foreach ($categories_for_filter as $cat): ?>
                                        <a href="my_favorites.php?category=<?php echo htmlspecialchars($cat); ?>" class="list-group-item <?php echo ($category_filter == $cat) ? 'active' : ''; ?>">
                                            <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $cat))); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <!-- Hidden inputs pour conserver les autres filtres (NON REQUIS ICI) -->
                            <input type="hidden" name="search" value="">
                            <button type="submit" class="btn btn-warning btn-block mt-4">Appliquer Filtres</button>
                        </form>
                    </div>
                </div>
                <!-- Grille Produits (Les résultats du panier) -->
                <div class="col-lg-9 col-md-8 col-sm-7">
                    <div class="product-show-option">
                        <div class="row">
                            <div class="col-lg-7 col-md-7">
                                <!-- Pas de tri sur les favoris pour l'instant -->
                            </div>
                            <div class="col-lg-5 col-md-5 text-right">
                                <p>Affichage de <?php echo count($articles_results); ?> articles</p>
                            </div>
                        </div>
                    </div>
                     <div class="product-list">
                         <div class="row">
                             <?php if (!empty($articles_results)): ?>
                                 <?php foreach ($articles_results as $article):
                                      // Construire l'URL de l'image (comme dans shop.php)
                                    $image_url = $image_base_path . ($article['image_filename'] ? htmlspecialchars($article['image_filename']) : 'default-product.png');

                                     // Calculer le prix (comme dans shop.php)
                                    $display_price = $article['prix'];
                                    $original_price = null;
                                    if ($article['prix_solde'] !== null && $article['prix_solde'] > 0) {
                                        $display_price = $article['prix_solde'];
                                        $original_price = $article['prix'];
                                    }
                                ?>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="product-item">
                                        <div class="pi-pic">
                                            <a href="product.php?product=<?php echo $article['id']; ?>">
                                                <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($article['nom']); ?>">
                                            </a>

                                            <?php if ($original_price !== null): ?>
                                                <div class="sale pp-sale">Solde</div>
                                            <?php endif; ?>

                                            <div class="icon">
                                                 <!-- Bouton Supprimer (AJAX) - Identique à ce que nous avons fait dans shop.php  -->
                                                 <a href="#" 
                                                 class="toggle-favorite"
                                                     data-article-id="<?php echo htmlspecialchars($article['id']); ?>"
                                                     data-session-id="<?php echo htmlspecialchars(session_id()); ?>"
                                                     title="Retirer des favoris">
                                                     <i class="fa fa-heart" title="Retirer des favoris" ></i>
                                                 </a>
                                            </div>
                                            <ul>
                                                <li class="quick-view"><a href="product.php?product=<?php echo $article['id']; ?>">+ Voir Détails</a></li>
                                            </ul>
                                        </div>
                                        <div class="pi-text">
                                            <div class="catagory-name"><?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $article['categorie_nom']))); ?></div>
                                            <a href="product.php?product=<?php echo $article['id']; ?>">
                                                <h5><?php echo htmlspecialchars($article['nom']); ?></h5>
                                            </a>
                                            <div class="product-price">
                                                <?php
                                                    // Prix de base (supposons qu'il est toujours en XOF)
                                                    $base_price_xof = $article['prix'];
                                                    $base_sale_price_xof = $article['prix_solde'];

                                                    // Déterminer le prix unitaire à afficher (en XOF)
                                                    $unit_price_xof = $base_price_xof;
                                                    $original_price_xof = null;
                                                    if ($base_sale_price_xof !== null && $base_sale_price_xof > 0 && $base_sale_price_xof < $base_price_xof) {
                                                        $unit_price_xof = $base_sale_price_xof;
                                                        $original_price_xof = $base_price_xof;
                                                    }

                                                    // Convertir et formater le prix affiché
                                                    echo convertAndFormatPrice($unit_price_xof);

                                                    // Si prix original (barré), convertir et formater aussi
                                                    if ($original_price_xof !== null) {
                                                        echo '<span>' . convertAndFormatPrice($original_price_xof) . '</span>';
                                                    }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-lg-12">
                                    <div class="alert alert-info text-center">Vous n'avez pas d'articles favoris pour le moment.</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
     <!-- WhatSapp button -->
    <a href="https://wa.me/<?PHP echo$WhatsappNumber = getFirstNumberAndRemovePlus($_SESSION['ASTRANI-contact']); ?>" class="whatsapp_link"><i class="fab fa-whatsapp" style="color: #fff; font-weight: bold;" ></i></a>

    <!-- Footer -->
    <?php require_once('footer.php'); ?>

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- <script src="js/jquery-ui.min.js"></script> -->
    <!-- <script src="js/jquery.countdown.min.js"></script> -->
    <!-- <script src="js/jquery.nice-select.min.js"></script> -->
    <!-- <script src="js/jquery.zoom.min.js"></script> -->
    <!-- <script src="js/jquery.dd.min.js"></script> -->
    <script src="js/jquery.slicknav.js"></script> <!-- Si menu mobile l'utilise -->
    <script src="js/owl.carousel.min.js"></script> <!-- Si utilisé -->
    <script src="js/main.js"></script>

    <script> 
    $(document).ready(function() {

        // Gestion des cliques sur le bouton favoris
        $('.toggle-favorite').click(function(e) {
            e.preventDefault();  // Empêcher le lien de suivre son href

            var heart = $(this); //L'icon
            var test = heart.children()[0]
            const iconeClass = heart.children()[0];
                var articleId = heart.data('article-id'); //Récupération de la value
            $.ajax({
                    url: 'add_remove_favorite.php', //Le lien
                    method: 'POST',
                    data: {
                        article_id: articleId
                    },
                    dataType: 'json',
                    success: function(response) {
                    //Si ça fonctionne, alors on effectue la logique
                        if (response.success) {
                            //Changement de classe.
                            console.log(iconeClass)
                            test.className = (response.action === 'added') ? "fas fa-heart color" : "fa fa-heart-o";
                            afficherLogSession (   response.action=="added"  ? "Ajouter a votre coeur" : "Retirer de votre Coeur" , false);

                            // *** NOUVELLE PARTIE : Mettre à jour le compteur dans le header ***
                            if (typeof response.new_favorite_count !== 'undefined') {
                                $('#favorite-count-badge').text(response.new_favorite_count); // Met à jour le texte du span
                            }

                        } else {
                            //Si la réponse est négative
                            alert(response.message);  //Afficher un message d'alerte
                            //console.error("Erreur AJAX: ", response); // Pour débug
                            afficherLogSession (  ! empty ( $response["message"] )  ?   response["message"] :   " Erreur lors de l'affectation à la session " ,false);
                            console.info (" Une alerte est en cours ");
                        }
                    },
                    error: function(xhr, status, error) {
                    //  console.error("Erreur AJAX:", status, error);
                        alert("Erreur lors de la modification des favoris (erreur réseau).");
                    }
                });
        });
        // Fonction pour afficher les messages de session.
        function afficherLogSession (text ,  error){
            $("#idAlertMessage").html((error) ? "<h1  style='color:#D70040;' >"+text+"</h1>" :  "<h1 style='color:green;' >"+text+"</h1>");
        }
    });
    </script>
    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
    
</body>
</html>