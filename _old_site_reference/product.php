<?php
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

require_once('connect_data.php'); // Connexion BDD ($pdo ou $bdd)
require_once('function.php');   // Fonctions utiles (currency, etc.)

// --- Configuration ---
$is_page = 'product';
$image_base_path = 'Astrani-AdminSpace/img/articles/'; // !! ADAPTER SI BESOIN & SÉCURISER !!
$default_image = 'img/default-product-large.png'; // Image par défaut si aucune trouvée
$related_products_limit = 4; // Nombre d'articles similaires à afficher

// --- Validation de la Connexion BDD ---
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    // Afficher une erreur conviviale et arrêter proprement
    // Vous pourriez inclure un header/footer ici pour une page d'erreur complète
    die("Erreur: Impossible de se connecter à la base de données.");
}

// --- Récupération et Validation de l'ID Produit ---
$product_id = filter_input(INPUT_GET, 'product', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$product_id) {
    // Redirection ou affichage 404 si ID invalide ou manquant
    header("HTTP/1.0 404 Not Found");
    // Afficher une page 404 plus propre ici
    die("Produit non trouvé (ID invalide).");
    // Ou : header("Location: 404.php"); exit;
}

// --- Récupération des Données Produit et Images ---
$article = null;
$product_images = [];
$related_products = [];
$error_db = '';

try {
    // 1. Récupérer les détails de l'article principal
    $sql_article = "SELECT * FROM articles WHERE id = :product_id"; // Sélectionner toutes les colonnes nécessaires
    $stmt_article = $db_connection->prepare($sql_article);
    $stmt_article->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt_article->execute();
    $article = $stmt_article->fetch(PDO::FETCH_ASSOC);

    // Vérifier si l'article existe
    if (!$article) {
        header("HTTP/1.0 404 Not Found");
        die("Produit non trouvé.");
        // Ou : header("Location: 404.php"); exit;
    }

    // 2. Récupérer les images associées à cet article, triées par ordre
    $sql_images = "SELECT filename FROM articles_pictures WHERE article_id = :product_id ORDER BY sort_order ASC";
    $stmt_images = $db_connection->prepare($sql_images);
    $stmt_images->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt_images->execute();
    $product_images = $stmt_images->fetchAll(PDO::FETCH_COLUMN); // Récupère juste les noms de fichiers

    // 3. Récupérer les articles similaires (même catégorie, excluant l'actuel)
    if (!empty($article['categorie_nom'])) {
        $sql_related = "SELECT
                            a.id, a.nom, a.prix, a.prix_solde,
                            ap.filename as image_filename
                        FROM articles a
                        LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1
                        WHERE a.categorie_nom = :categorie_nom AND a.id != :current_product_id
                        -- AND a.is_active = 1 -- Ajouter si vous avez un statut actif
                        GROUP BY a.id -- Nécessaire à cause du JOIN si plusieurs images existent
                        ORDER BY RAND() -- Ou a.date_ajout DESC, etc.
                        LIMIT :limit";
        $stmt_related = $db_connection->prepare($sql_related);
        $stmt_related->bindParam(':categorie_nom', $article['categorie_nom'], PDO::PARAM_STR);
        $stmt_related->bindParam(':current_product_id', $product_id, PDO::PARAM_INT);
        $stmt_related->bindParam(':limit', $related_products_limit, PDO::PARAM_INT);
        $stmt_related->execute();
        $related_products = $stmt_related->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    error_log("Erreur BDD page produit ID {$product_id}: " . $e->getMessage());
    $error_db = "Une erreur technique est survenue lors du chargement des informations produit.";
    // Ne pas afficher l'erreur SQL détaillée à l'utilisateur final
    // Vous pourriez choisir d'afficher une page d'erreur ici aussi
}

// --- Préparation des données pour l'affichage ---
$product_title = $article ? htmlspecialchars($article['nom']) : 'Produit';
$product_description = $article ? nl2br(htmlspecialchars($article['description'])) : ''; // nl2br pour les sauts de ligne

// Traitement Tailles et Couleurs (si elles existent et ne sont pas vides)
$available_sizes = (!empty($article['tailles'])) ? array_map('trim', explode(',', $article['tailles'])) : [];
$available_colors = (!empty($article['couleurs'])) ? array_map('trim', explode(',', $article['couleurs'])) : [];

// Traitement Prix
$display_price = $article['prix'];
$original_price = null;
if ($article['prix_solde'] !== null && $article['prix_solde'] > 0 && $article['prix_solde'] < $article['prix']) {
    $display_price = $article['prix_solde'];
    $original_price = $article['prix'];
}
// Utiliser votre fonction currency si elle existe et est adaptée

// Déterminer l'image principale et les miniatures
$main_image_url = $default_image;
$thumbnail_urls = [];
if (!empty($product_images)) {
    $main_image_url = $image_base_path . htmlspecialchars($product_images[0]); // La première est principale
    // Vérifier existence fichier (optionnel)
     if (!file_exists(__DIR__ . '/' . $image_base_path . $product_images[0])) { // Adapter chemin si besoin
          $main_image_url = $default_image;
     }
    // Créer les URLs pour les miniatures
    foreach ($product_images as $img_file) {
        $thumb_path = $image_base_path . htmlspecialchars($img_file);
         if (file_exists(__DIR__ . '/' . $image_base_path . $img_file)) { // Adapter chemin si besoin
             $thumbnail_urls[] = $thumb_path;
         }
    }
}
// Si aucune image BDD mais $main_image_url est toujours le défaut, s'assurer qu'il existe
 if ($main_image_url === $default_image && !file_exists(__DIR__ . '/' . $default_image)){
     $main_image_url = ''; // Mettre vide si même l'image par défaut n'existe pas
 }

#Gestion des message d'erreurs et succes
$success_msg = '';
$error_msg = '';
$warning_msg = '';

if (isset($_SESSION['success_message'])) {
    $success_msg = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Important: supprimer après lecture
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
    <meta name="description" content="Astrani - <?php echo $product_title; ?> - Vente de vêtements et accessoires de la marque."> <!-- Description Dynamique -->
    <meta name="keywords" content="Astrani, <?php echo $product_title; ?>, vêtements, mode, abaya, hijab, accessoires"> <!-- Mots-clés Dynamiques -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $product_title; ?> - Astrani</title> <!-- Titre Dynamique -->
    <link rel="icon" href="img/favicon.ico" type="image/png">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >
    <!-- Exemple pour Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">
    <!-- Css Styles (Garder ceux nécessaires) -->
    <!-- <link rel="stylesheet" href="css/bootstrap.min.css?vers=1.4" type="text/css"> -->
    <!-- <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css"> -->
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css"> <!-- Gardé pour le slider des miniatures -->
    <link rel="stylesheet" href="css/slicknav.min.css?vers=1.4" type="text/css">
    <link rel="stylesheet" href="css/style.css?vers=1.4" type="text/css">

    <!-- Styles spécifiques à la page produit -->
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
        .VIpgJd-ZVi9od-ORHb-OEVmcd{
            visibility: hidden !important;
        }
        a{
            color: #D4AF37 !important;
            text-decoration: none !important;
            background-color: transparent !important;
        } 

        .btn-primary {
            color: #000 !important;
            background-color: #D4AF37 !important;
            border-color: #D4AF37 !important;
        } 
        .product-details .pd-title h3 { margin-bottom: 15px; }
        .product-details .pd-desc h4 { font-size: 24px; color: #BF9264; font-weight: 700; margin-bottom: 15px; }
        .product-details .pd-desc h4 span { text-decoration: line-through; color: #b2b2b2; font-size: 18px; margin-left: 10px; font-weight: 400; }
        .product-details .pd-desc p { margin-bottom: 20px; }
        .product-details .pd-options { margin-bottom: 25px; } /* Renommé depuis pd-color/pd-size-choose */
        .product-details .pd-options h6 { color: #252525; font-weight: 700; margin-bottom: 10px; }
        .product-details .pd-options .option-items label { /* Style pour les boutons Taille/Couleur */
            display: inline-block;
            font-size: 14px;
            padding: 5px 15px;
            border: 1px solid #ebebeb;
            margin-right: 5px;
            margin-bottom: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .product-details .pd-options .option-items input[type="radio"] { 
            /* display: none;  */
            font-size: 1px;
            width: 1px;
        } /* Cacher les vrais radios */
        .product-details .pd-options .option-items input[type="radio"]:checked + label {
            background-color: #252525; /* Couleur de fond quand sélectionné */
            color: #ffffff;
            border-color: #252525;
        }
        .product-details .pd-options .option-items label:hover { border-color: #aaa; }
        .product-details .quantity .pro-qty { width: 120px; /* Ajuster largeur */ }
        .product-details .pd-cart { margin-top: 20px; width: 100%; }
        .product-pic-zoom img { width: 100%; cursor: pointer; } /* Image principale cliquable pour zoom? */
        .product-thumbs { margin-top: 20px; }
        .product-thumbs .pt { /* Style miniature */
             height: 100px; /* Hauteur fixe */
             border: 2px solid transparent;
             margin-right: 10px;
             cursor: pointer;
             transition: border-color 0.3s;
             overflow: hidden; /* Cache ce qui dépasse */
        }
        .product-thumbs .pt img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Recadre l'image */
        }
        .product-thumbs .pt.active, .product-thumbs .pt:hover { border-color: #BF9264; }
        .related-products .product-item .pi-pic img { height: 250px; } /* Taille image produits similaires */
         .breadcrumb-text a:hover { color: #BF9264; }
         .input-group-btn {
            background-color: whitesmoke;
         }
    </style>

    <!-- Ajouts de tags -->
    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); // Passer l'objet connexion ?>

    <!-- Header Section Begin -->
    <?php require_once('header.php'); ?>
    <!-- Header End -->

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="./index.php"><i class="fa fa-home"></i> Accueil</a>
                        <a href="./shop.php">Boutique</a>
                        <?php if($article && !empty($article['categorie_nom'])): ?>
                             <a href="./shop.php?category=<?php echo urlencode($article['categorie_nom']); ?>">
                                <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $article['categorie_nom']))); ?>
                            </a>
                        <?php endif; ?>
                        <span><?php echo $product_title; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Product Details Section Begin -->
    <section class="product-shop spad page-details">
        <div class="container">
            <!-- Affichage Erreur BDD -->
             <?php if (!empty($error_db)): ?>
                <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error_db); ?></div>
             <?php endif; ?>

            <?php if ($article): // Afficher seulement si l'article a été trouvé ?>
            <div class="row">
                <!-- Sidebar (Optionnelle, enlevée ici pour focus produit, peut être remise) -->
                <!-- <div class="col-lg-3"> ... catégories ... </div> -->

                <!-- Contenu Principal (Prend toute la largeur si pas de sidebar) -->
                <div class="col-lg-12">
                    <div class="row">
                        <!-- Colonne Images -->
                        <div class="col-lg-6 col-md-6">
                             <!-- Image Principale -->
                            <div class="product-pic-zoom">
                                <img class="product-big-img" id="mainProductImage" src="<?php echo $main_image_url; ?>" alt="<?php echo $product_title; ?>">
                                <!-- Icone Zoom (si implémenté avec une librairie JS type Lightbox) -->
                                <!-- <div class="zoom-icon"><i class="fa fa-search-plus"></i></div> -->
                            </div>
                             <!-- Miniatures -->
                             <?php if (count($thumbnail_urls) > 1): // Afficher seulement si plus d'une image ?>
                                <div class="product-thumbs">
                                    <div class="product-thumbs-track ps-slider owl-carousel">
                                        <?php foreach ($thumbnail_urls as $index => $thumb_url): ?>
                                            <div class="pt <?php echo ($index === 0) ? 'active' : ''; ?>" data-imgbigurl="<?php echo $thumb_url; ?>">
                                                <img src="<?php echo $thumb_url; ?>" alt="Miniature <?php echo $index + 1; ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Colonne Détails & Achat -->
                        <div class="col-lg-6 col-md-6">
                            <!-- Utiliser un formulaire qui englobe toutes les options et le bouton -->
                            <form method="post" action="add_to_cart.php" id="addToCartForm">
                                <input type="hidden" value="<?php echo $article['id']; ?>" name="product_id">

                                <?php 
                                // AFFICHAGE HTML des messages (doit être dans le corps de la page)
                                if (!empty($success_msg)): ?>
                                    <div class="alert alert-success alert-dismissible in" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <?php echo $success_msg; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($error_msg)): ?>
                                    <div class="alert alert-danger alert-dismissible in" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <?php echo $error_msg; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($warning_msg)): ?>
                                    <div class="alert alert-warning alert-dismissible in" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                        <?php echo $warning_msg; ?>
                                    </div>
                                <?php endif; ?>
                                <?php // --- Fin Affichage des messages --- ?>

                                <div class="product-details">
                                    <div class="pd-title">
                                        <span><?php echo htmlspecialchars($article['marque']); // Marque fixe ?></span>
                                        <h3><?php echo $product_title; ?></h3>
                                        <!-- TODO: Ajouter lien Favoris ici si nécessaire -->
                                        <!-- <a href="#" class="heart-icon"><i class="icon_heart_alt"></i></a> -->
                                    </div>
                                    <!-- TODO: Ajouter évaluation (étoiles) si système existant -->
                                    <!-- <div class="pd-rating"> ... étoiles ... <span>(5 Reviews)</span></div> -->
                                    <div class="pd-desc">
                                        <!-- Affichage du prix -->
                                        <h4>
                                            <?php echo convertAndFormatPrice($display_price); ?>
                                            <?php if ($original_price): ?>
                                                <span><?php echo convertAndFormatPrice($original_price); ?></span>
                                            <?php endif; ?>
                                        </h4>
                                        <p><?php echo $product_description; ?></p>
                                    </div>

                                    <!-- Options Couleur -->
                                    <?php if (!empty($available_colors)): ?>
                                        <div class="pd-options">
                                            <h6>Couleur</h6>
                                            <div class="option-items" id="colorOptions">
                                                <?php foreach ($available_colors as $index => $color):
                                                    $color_safe = htmlspecialchars($color);
                                                ?>
                                                    <!-- ** IMPORTANT: Le nom est 'selected_color' ** -->
                                                    <input type="radio" name="selected_color" value="<?php echo $color_safe; ?>" id="color-<?php echo $index; ?>" <?php echo (count($available_colors) == 1) ? 'checked' : ''; ?> required>
                                                    <label for="color-<?php echo $index; ?>" style="background-color: <?php echo $color_safe; ?>; border-color:<?php echo $color_safe; ?>;" title="<?php echo $color_safe; ?>"> </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Options Taille -->
                                    <?php if (!empty($available_sizes)): ?>
                                    <div class="pd-options">
                                        <h6>Taille</h6>
                                        <div class="option-items" id="sizeOptions">
                                            <?php foreach ($available_sizes as $index => $size):
                                                $size_safe = htmlspecialchars($size);
                                            ?>
                                                <!-- ** IMPORTANT: Le nom est 'selected_size' ** -->
                                                <input type="radio" name="selected_size" value="<?php echo $size_safe; ?>" id="size-<?php echo $index; ?>" <?php echo (count($available_sizes) == 1) ? 'checked' : ''; ?> required>
                                                <label for="size-<?php echo $index; ?>"><?php echo $size_safe; ?></label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <!-- Quantité & Bouton Ajouter -->
                                    <div class="quantity">
                                        <div class="input-group" style="width: 130px;">
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-default btn-number" data-type="minus" data-field="quantity"><span class="fa fa-minus"></span></button>
                                            </span>
                                            <!-- ** IMPORTANT: Le nom est 'quantity' ** -->
                                            <input type="text" name="quantity" class="form-control input-number text-center" value="1" min="1" max="<?php echo max(1, $article['stock'] ?? 1); ?>">
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-default btn-number" data-type="plus" data-field="quantity"><span class="fa fa-plus"></span></button>
                                            </span>
                                        </div>

                                        <!-- Labels (Épuisé, Réduction) -->
                                        <?php 
                                        // Récupérer la bannière de l'article
                                        $stmt_banner = $bdd->prepare("SELECT banner_text, banner_type FROM article_banners WHERE article_id = ?");
                                        $stmt_banner->execute([$article['id']]);
                                        $product_art['banner'] = $stmt_banner->fetch(PDO::FETCH_ASSOC);

                                        if (!empty($product_art['banner'])): ?>
                                            <small class="text-success"><?php echo htmlspecialchars($product_art['banner']['banner_text']); ?></small>
                                        <?php endif; ?>

                                         <?php if (isset($article['stock']) && $article['stock'] > 0 && $article['stock'] <= 5): ?>
                                             <small class="text-danger">Plus que <?php echo $article['stock']; ?> en stock !</small>
                                         <?php elseif (isset($article['stock']) && $article['stock'] > 5): ?>
                                              <small class="text-success">En stock</small>
                                         <?php endif; ?>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg pd-cart">
                                        <i class="fa fa-shopping-cart"></i> Ajouter au Panier
                                    </button>

                                    <!-- Informations Supplémentaires (SKU, Catégories, Tags) -->
                                    <ul class="pd-tags">
                                        <li><span>CATEGORIE:</span> <?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $article['categorie_nom']))); ?></li>
                                        <!-- Ajouter d'autres tags si pertinent -->
                                        <!-- <li><span>TAGS:</span> Mode, Tendance, Coton</li> -->
                                    </ul>

                                    <!-- Liens Partage Réseaux Sociaux (Optionnel) -->
                                    <!-- <div class="pd-share"> ... liens ... </div> -->
                                </div>
                            </form>
                        </div>
                    </div> <!-- /.row (images + details) -->

                    <!-- Section Description Détaillée / Onglets -->
                     <div class="product-tab">
                         <ul class="nav nav-tabs" role="tablist">
                             <li role="presentation" class="active"><a href="#description" aria-controls="description" role="tab" data-toggle="tab">Description</a></li>
                             <li role="presentation"><a href="#specs" aria-controls="specs" role="tab" data-toggle="tab">Informations</a></li>
                             <!-- <li role="presentation"><a href="#reviews" aria-controls="reviews" role="tab" data-toggle="tab">Avis (0)</a></li> -->
                         </ul>

                         <div class="tab-content">
                             <div role="tabpanel" class="tab-pane active" id="description">
                                 <div class="pd-content">
                                     <?php echo $product_description; // Déjà traité avec nl2br et htmlspecialchars ?>
                                      <!-- Ajouter plus de détails ici si nécessaire -->
                                 </div>
                             </div>
                             <div role="tabpanel" class="tab-pane" id="specs">
                                <div class="pd-content">
                                    <!-- Exemple d'informations supplémentaires -->
                                    <h4>Détails Additionnels</h4>
                                    <p>Complétez avec des informations sur la matière, l'entretien, l'origine, etc.</p>
                                    <ul>
                                        <li>Poids: <?php echo htmlspecialchars($article['poids']); ?> kg</li>
                                        <li>Couleurs disponibles: <?php echo empty($available_colors) ? 'N/A' : htmlspecialchars(implode(', ', $available_colors)); ?></li>
                                        <li>Tailles disponibles: <?php echo empty($available_sizes) ? 'N/A' : htmlspecialchars(implode(', ', $available_sizes)); ?></li>
                                        <!-- Autres spécifications -->
                                    </ul>
                                </div>
                             </div>
                             <!-- <div role="tabpanel" class="tab-pane" id="reviews"> ... Section Avis ... </div> -->
                         </div>
                     </div> <!-- /.product-tab -->

                </div><!-- /.col-lg-12 ou col-lg-9 -->
            </div><!-- /.row -->
            <?php else: ?>
                 <!-- Afficher un message si $article est null après la tentative de fetch -->
                 <div class="col-lg-12">
                     <div class="alert alert-danger text-center">
                         Le produit demandé n'a pas pu être chargé ou n'existe pas.
                         <a href="shop.php" class="alert-link">Retour à la boutique</a>.
                     </div>
                 </div>
            <?php endif; // Fin if ($article) ?>
        </div><!-- /.container -->
    </section>
    <!-- Product Details Section End -->

    <!-- Related Products Section Begin -->
    <?php if (!empty($related_products)): ?>
    <div class="related-products spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Articles Similaires</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php foreach ($related_products as $related_article):
                        $related_img_url = $image_base_path . ($related_article['image_filename'] ? htmlspecialchars($related_article['image_filename']) : 'default-product.png');
                        // if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($related_img_url, '/'))) { $related_img_url = $image_base_path . 'default-product.png'; }

                        $related_display_price = $related_article['prix'];
                        $related_original_price = null;
                        if ($related_article['prix_solde'] !== null && $related_article['prix_solde'] > 0 && $related_article['prix_solde'] < $related_article['prix']) {
                            $related_display_price = $related_article['prix_solde'];
                            $related_original_price = $related_article['prix'];
                        }
                ?>
                <div class="col-lg-3 col-sm-6"> <!-- Utiliser col-lg-3 pour 4 articles -->
                    <div class="product-item">
                        <div class="pi-pic">
                            <a href="product.php?product=<?php echo $related_article['id']; ?>">
                                <img src="<?php echo $related_img_url; ?>" alt="<?php echo htmlspecialchars($related_article['nom']); ?>">
                            </a>
                            <!-- Labels (Épuisé, Réduction) -->
                            <?php 
                            // Récupérer la bannière de l'article
                            $stmt_banner = $bdd->prepare("SELECT banner_text, banner_type FROM article_banners WHERE article_id = ?");
                            $stmt_banner->execute([$related_article['id']]);
                            $product_art['banner'] = $stmt_banner->fetch(PDO::FETCH_ASSOC);

                            if (!empty($product_art['banner'])): ?>
                                <div class="sale sale_label sale_<?php echo htmlspecialchars($product_art['banner']['banner_type']); ?>">
                                    <?php echo htmlspecialchars($product_art['banner']['banner_text']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="icon"><i class="fa fa-heart-o"></i></div> <!-- Placeholder favoris -->
                            <ul>
                                <li class="quick-view"><a href="product.php?product=<?php echo $related_article['id']; ?>">+ Voir</a></li>
                            </ul>
                        </div>
                        <div class="pi-text">
                            <!-- <div class="catagory-name">Catégorie ici</div> -->
                            <a href="product.php?product=<?php echo $related_article['id']; ?>">
                                <h5><?php echo htmlspecialchars($related_article['nom']); ?></h5>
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
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- Related Products Section End -->

    <!-- Footer Section Begin -->
    <?php require_once('footer.php'); ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.slicknav.js"></script> <!-- Si menu mobile l'utilise -->
    <script src="js/owl.carousel.min.js"></script> <!-- Pour le slider des miniatures -->
    <script src="js/main.js"></script> <!-- Votre script principal -->

    <!-- Script spécifique à la page produit -->
    <script>
        $(document).ready(function() {

            // Initialisation du carousel pour les miniatures (si OwlCarousel est chargé)
            if ($.fn.owlCarousel) {
                $(".product-thumbs-track").owlCarousel({
                    loop: false, // Pas de boucle si peu d'images
                    margin: 10,
                    nav: true, // Afficher flèches nav
                    dots: false, // Cacher les points
                    navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
                    responsive:{
                        0:{ items: 3 },
                        600:{ items: 4 },
                        1000:{ items: 5 }
                    }
                });
            }

            // Clic sur une miniature pour changer l'image principale
            $('.product-thumbs .pt').on('click', function() {
                // Enlever classe active des autres
                $('.product-thumbs .pt').removeClass('active');
                // Ajouter classe active à celle cliquée
                $(this).addClass('active');
                // Récupérer l'URL de la grande image depuis data-attribute
                var bigImageUrl = $(this).data('imgbigurl');
                // Changer l'attribut src de l'image principale
                $('#mainProductImage').attr('src', bigImageUrl);
            });

            // Gestion boutons +/- Quantité (classique Bootstrap)
            $('.btn-number').click(function(e){
                e.preventDefault();
                var fieldName = $(this).attr('data-field');
                var type      = $(this).attr('data-type');
                var input = $("input[name='"+fieldName+"']");
                var currentVal = parseInt(input.val());
                var maxVal = parseInt(input.attr('max'));

                if (!isNaN(currentVal)) {
                    if(type == 'minus') {
                        if(currentVal > input.attr('min')) {
                            input.val(currentVal - 1).change();
                        }
                        // Optionnel: désactiver si min atteint
                        if(parseInt(input.val()) == input.attr('min')) {
                            $(this).prop('disabled', true);
                        }
                        // Réactiver l'autre bouton
                        $('.btn-number[data-type="plus"][data-field="'+fieldName+'"]').prop('disabled', false);

                    } else if(type == 'plus') {
                        if(currentVal < maxVal) {
                            input.val(currentVal + 1).change();
                        }
                        // Optionnel: désactiver si max atteint
                        if(parseInt(input.val()) == maxVal) {
                            $(this).prop('disabled', true);
                        }
                        // Réactiver l'autre bouton
                        $('.btn-number[data-type="minus"][data-field="'+fieldName+'"]').prop('disabled', false);
                    }
                } else {
                    input.val(input.attr('min')); // Remettre à 1 si invalide
                }
            });
            // Empêcher saisie manuelle invalide et gérer limites
            $('.input-number').focusin(function(){ $(this).data('oldValue', $(this).val()); });
            $('.input-number').change(function() {
                var minValue =  parseInt($(this).attr('min'));
                var maxValue =  parseInt($(this).attr('max'));
                var valueCurrent = parseInt($(this).val());
                var name = $(this).attr('name');

                if(isNaN(valueCurrent) || valueCurrent < minValue) {
                    //alert('La quantité minimale est ' + minValue);
                    $(this).val($(this).data('oldValue') || minValue);
                    $('.btn-number[data-type="minus"][data-field="'+name+'"]').prop('disabled', true);
                } else {
                    $('.btn-number[data-type="minus"][data-field="'+name+'"]').prop('disabled', false);
                }

                if(valueCurrent > maxValue) {
                    //alert('Désolé, la quantité maximale disponible est ' + maxValue);
                    $(this).val(maxValue);
                    $('.btn-number[data-type="plus"][data-field="'+name+'"]').prop('disabled', true);
                } else {
                    $('.btn-number[data-type="plus"][data-field="'+name+'"]').prop('disabled', false);
                }
            });
            $(".input-number").keydown(function (e) { // Empêcher touches non numériques sauf backspace/del/flèches/etc.
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 || (e.keyCode == 65 && e.ctrlKey === true) || (e.keyCode >= 35 && e.keyCode <= 39)) { return; }
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) { e.preventDefault(); }
            });

            // Validation avant ajout au panier (exemple simple)
            $('#addToCartForm').on('submit', function(e) {
                var hasSizes = $('#sizeOptions input[type="radio"]').length > 0;
                var hasColors = $('#colorOptions input[type="radio"]').length > 0;
                var sizeSelected = $('#sizeOptions input[type="radio"]:checked').length > 0;
                var colorSelected = $('#colorOptions input[type="radio"]:checked').length > 0;
                var errorMsg = '';

                if (hasSizes && !sizeSelected) {
                    errorMsg += 'Veuillez sélectionner une taille.\n';
                }
                if (hasColors && !colorSelected) {
                    errorMsg += 'Veuillez sélectionner une couleur.\n';
                }

                if (errorMsg) {
                    alert(errorMsg);
                    e.preventDefault(); // Empêche l'envoi du formulaire
                }
                // Si tout est OK, le formulaire s'enverra normalement
            });

        });
    </script>

    <!-- Ajouts de tags -->
    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
</body>
</html>