<?php 
$is_page='index';
SESSION_START();

// Récupérer l'ID de session
$current_session_id = session_id();

# INCLUDE FUNCTION
include('connect_data.php');
include('function.php');

# Récuperation de police
if(!isset($_SESSION['police']) OR empty($_SESSION['police']) ){ 

  $PoliceData = $bdd->query('SELECT * FROM fonts WHERE id=1 ');
  $ResPoliceData = $PoliceData->fetch();
  $_SESSION['police']=$ResPoliceData['font'];

  // Description
  $MetaDescription= $bdd->query('SELECT * FROM description WHERE id="1" ');
  $ResMetaDescription = $MetaDescription->fetch();
  $_SESSION['title'] = $ResMetaDescription['title'];
  $_SESSION['keywords'] = $ResMetaDescription['keyword'];
  $_SESSION['description'] = $ResMetaDescription['description'];  
}

// Assurez-vous que la connexion $bdd ou $pdo est déjà établie via ../connect_data.php
$active_banners = [];
$db_conn_banner = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null); // Utiliser la connexion existante

if ($db_conn_banner) {
    try {
        // Récupérer uniquement les bannières actives, triées par ordre
        $stmt = $db_conn_banner->query("SELECT title, image_filename, link_url FROM home_banners WHERE is_active = 1 ORDER BY sort_order ASC");
        $active_banners = $stmt->fetchAll(PDO::FETCH_ASSOC); // Récupérer tous les résultats
    } catch (PDOException $e) {
        error_log("Erreur BDD récupération bannières: " . $e->getMessage());
        // Gérer l'erreur (ne rien afficher ou afficher un message par défaut)
    }
}

## BANNIERE APRES BANNER ACCUEIL
// Calcul dynamique de la classe de colonne Bootstrap
$banner_count = count($active_banners);
$col_class_num = 12; // Par défaut, prend toute la largeur si 0 ou 1 bannière
if ($banner_count > 1) {
    // Calcule la taille pour que ça tienne sur une ligne (max 12 colonnes / nb bannières)
    // Ex: 2 bannières -> col-lg-6, 3 -> col-lg-4, 4 -> col-lg-3, 5 -> col-lg-2 (arrondi inf), 6 -> col-lg-2
    $col_class_num = floor(12 / $banner_count);
    // Assurer une taille minimale (ex: col-lg-1), bien que peu probable avec < 12 bannières
    $col_class_num = max(1, $col_class_num);
    // Cas particulier : 5 bannières (12/5 = 2.4 -> 2), 7 bannières (12/7 = 1.7 -> 1) etc.
} elseif ($banner_count === 1) {
     $col_class_num = 12; // Une seule bannière prend toute la largeur
}

## PRESENTATION PRODUCT
$db_conn_featured = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// --- Configuration (Adaptez) ---
$article_image_path_prefix = 'Astrani-AdminSpace/img/articles/'; // Chemin images articles
$banner_image_path_prefix = 'Astrani-AdminSpace/img/featured_banners/'; // Chemin images bannières latérales
$default_product_image = 'Astrani-AdminSpace/img/default-product.png';
$default_banner_image = 'Astrani-AdminSpace/img/default-banner-large.png';

// Récupérer l'ID utilisateur (Adaptez)
$identifiant = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

// Fonctions externes (Assurez-vous qu'elles sont définies)
// --- Fin Configuration ---

$featured_sections_data = [];
$error_db_featured = '';

if ($db_conn_featured) {
    try {
        // 1. Récupérer les sections actives
        $stmt_sections = $db_conn_featured->query("SELECT id, title, banner_image_filename, banner_title, banner_link_url
                                                   FROM featured_sections
                                                   WHERE is_active = 1
                                                   ORDER BY sort_order ASC");
        $active_sections = $stmt_sections->fetchAll(PDO::FETCH_ASSOC);

        if ($active_sections) {
            // Préparer les requêtes pour produits, images, etc. UNE fois
            $sql_products = "SELECT a.id, a.nom, a.stock, a.categorie_nom, a.prix, a.prix_solde
                             FROM featured_section_products fsp
                             JOIN articles a ON fsp.article_id = a.id
                             WHERE fsp.section_id = :section_id
                             ORDER BY fsp.sort_order ASC";
            $stmt_products = $db_conn_featured->prepare($sql_products);

            $sql_picture = "SELECT filename FROM articles_pictures WHERE article_id = :article_id ORDER BY sort_order ASC LIMIT 1";
            $stmt_picture = $db_conn_featured->prepare($sql_picture);

            // Préparer réduction et wishlist si utilisées
             $stmt_reduction = isset($stmt_reduction) ? $stmt_reduction : $db_conn_featured->prepare("SELECT id, nombre_article FROM reduction WHERE article = :article_id LIMIT 1");
             $stmt_heart = isset($stmt_heart) ? $stmt_heart : $db_conn_featured->prepare("SELECT id FROM favorites WHERE article_id = :article_id AND session_id = :session_id LIMIT 1");

            // 2. Pour chaque section active, récupérer ses produits
            foreach ($active_sections as $section) {
                $section_id = $section['id'];
                $section_data = $section; // Copier les données de la section

                // Récupérer les produits de cette section
                $stmt_products->bindParam(':section_id', $section_id, PDO::PARAM_INT);
                $stmt_products->execute();
                $products_in_section = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

                $section_data['products'] = []; // Initialiser le tableau de produits pour cette section

                // Pour chaque produit, récupérer image, réduction, wishlist
                foreach ($products_in_section as $product) {
                    $product_id = $product['id'];
                    $product_data = $product; // Copier données produit

                    // Image
                    $image_url = $default_product_image;
                    $stmt_picture->bindParam(':article_id', $product_id, PDO::PARAM_INT);
                    $stmt_picture->execute();
                    $img_data = $stmt_picture->fetch(PDO::FETCH_ASSOC);
                    if ($img_data) $image_url = $article_image_path_prefix . $img_data['filename'];
                    $product_data['image_url'] = $image_url;

                    // Réduction
                    $reduction_info = null;
                     if (isset($stmt_reduction)) {
                        $stmt_reduction->bindParam(':article_id', $product_id, PDO::PARAM_INT); $stmt_reduction->execute(); $reduction_info = $stmt_reduction->fetch(PDO::FETCH_ASSOC);
                    }
                    $product_data['reduction_info'] = $reduction_info;

                    // Wishlist
                    $is_in_wishlist = false;
                    if (isset($stmt_heart) && $identifiant > 0) {
                        $stmt_heart->bindParam(':article_id', $product_id, PDO::PARAM_INT); 
                        $stmt_heart->bindParam(':session_id', $current_session_id, PDO::PARAM_INT); 
                        $stmt_heart->execute(); if($stmt_heart->fetch()) $is_in_wishlist = true;
                    }
                    $product_data['is_in_wishlist'] = $is_in_wishlist;

                    // Ajouter le produit traité au tableau de la section
                    $section_data['products'][] = $product_data;
                } // Fin boucle produits

                // Ajouter la section traitée (avec ses produits) au tableau final
                $featured_sections_data[] = $section_data;

            } // Fin boucle sections
        } // Fin if active_sections

    } catch (PDOException $e) {
        echo$e;
        $error_db_featured = "Erreur lors de la récupération des sections produits.";
        error_log("Homepage Featured Error: " . $e->getMessage());
    }
} else { $error_db_featured = "Erreur de connexion BDD."; }
   
## Benefits Assurez-vous que la connexion $bdd ou $pdo est établie
$active_benefits = [];
$db_conn_benefit = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if ($db_conn_benefit) {
    try {
        // Récupérer les bénéfices actifs, triés par ordre
        $stmt = $db_conn_benefit->query("SELECT icon_class, title, description FROM benefits WHERE is_active = 1 ORDER BY sort_order ASC");
        $active_benefits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur BDD récupération benefits: " . $e->getMessage());
    }
}

// Calcul dynamique de la classe de colonne Bootstrap
$benefit_count = count($active_benefits);
$benefit_col_class_num = 12; // Défaut
if ($benefit_count > 1) {
    $benefit_col_class_num = floor(12 / $benefit_count);
    $benefit_col_class_num = max(2, $benefit_col_class_num); // Minimum col-lg-2 pour lisibilité
} elseif ($benefit_count === 1) {
     $benefit_col_class_num = 12;
}

// Pour MD et SM, on peut forcer un peu moins de colonnes pour éviter que ce soit trop petit
$benefit_md_cols = max(4, $benefit_col_class_num * 2); // Ex: lg-3 -> md-6, lg-2 -> md-4
$benefit_sm_cols = 6; // Souvent 2 par ligne sur petit écran

// Gérer le consentement aux cookies (comme avant)
$cookies_accepted = isset($_COOKIE['cookies_accepted']) && $_COOKIE['cookies_accepted'] == 'true';
$show_cookie_popup = !$cookies_accepted && (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest');

// Tentative de connexion automatique (si le cookie "remember_me" existe)
if (!$cookies_accepted && isset($_COOKIE['remember_me']) && !empty($_COOKIE['remember_me'])) {
    $remember_token = $_COOKIE['remember_me'];

    try {
        $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
        if ($db) {
            $stmt = $db->prepare("SELECT id, firstname, email FROM users WHERE remember_token = ?");
            $stmt->execute([$remember_token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Connexion automatique réussie

                // Définir les informations de session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['firstname'];

                $_SESSION['success_message'] = "Reconnexion automatique réussie ! Bienvenue chez Astrani.";
                header("Location: UserSpace/dashboard.php");
                exit();
            }
        }
    } catch (PDOException $e) {
        // Gérer l'erreur de base de données (par exemple, déconnexion de l'utilisateur)
        // Peut-être définir un message d'erreur.
    }
}

?>
<!DOCTYPE html>
<html lang="zxx" xmlns="https://www.w3.org/1999/xhtml">

<head >
    <meta charset="UTF-8">
    <title><?PHP echo$_SESSION['title']; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords" content="<?PHP echo$_SESSION['keywords']; ?>">
    <meta name="description" content="<?PHP echo$_SESSION['description']; ?>">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <!-- <link rel="stylesheet" href="css/bootstrap.min.css?vers=1.2" type="text/css"> -->
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <!-- Exemple pour Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- OU Exemple pour Font Awesome 5 (Free) -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" /> -->
    <!-- OU Exemple pour Font Awesome 4 -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-..." crossorigin="anonymous" /> -->
    <link rel="stylesheet" href="css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.theme.default.css" type="text/css">
    <link rel="stylesheet" href="css/style.css?v=voile" type="text/css">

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

        .icon-circle-bg {
            width: 60px;          /* Taille fixe pour le cercle */
            height: 60px;
            line-height: 60px;    /* Centrer l'icône verticalement (approx) */
            text-align: center;
            border-radius: 50%;   /* Rend le fond circulaire */
            display: inline-flex; /* Pour utiliser align/justify */
            align-items: center;
            justify-content: center;
            margin-right: 15px;   /* Espace à droite */
        }
        /* Optionnel: Styles différents pour différents contextes */
        .icon-circle-bg.bg-primary i { color: black; }
        .icon-circle-bg.bg-light i { color: #333; }

        .sale_info { background: #17a2b8; color: #fff; }
        .sale_solde { background: #d70040; color: #fff; }
        .sale_rupture { background: #333; color: #fff; }
        .sale_autre { background: #6c757d; color: #fff; }
         /* Cookie Popup Styles */
        #cookie-popup {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: #ebebeb;
            color: white;
            text-align: center;
            padding: 20px;
            z-index: 1000;
            display: none; /* Initialement caché */
            transition: bottom 0.3s ease-in-out;
            border-top: 2px solid #D4AF37;
        }

        #cookie-popup.show {
            display: block;
            bottom: 0;
        }

        #cookie-popup p {
            margin-bottom: 15px;
        }

        #cookie-popup button {
            background-color: #D4AF37;
            color: black;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>

    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>

</head>
<body>

    <?php inject_tracking_tags('body_start', $bdd); ?>
    <!-- Votre contenu body commence ici -->

    <!-- Header Section Begin -->
    <?php INCLUDE('header.php'); ?>
    <!-- Header End -->

    <!-- Hero Section Begin -->
    <section class="hero-section">
      <div class="hero-items owl-carousel">
      <?php 
        $slider=$bdd->query('SELECT * FROM slider WHERE etat=\'active\' ORDER BY classement ASC');
        while($product_art=$slider->fetch()){
          ?>
          <div class="single-hero-items set-bg" data-setbg="Astrani-AdminSpace/img/slide/<?php echo$product_art['picture']; ?>" >
              <div class="container">
                <?php if ($product_art['titre']!='promotion') { ?>
                <div class="row">
                    <div class="col-lg-5">
                        <h1><?php echo$product_art['titre']; ?></h1>
                        <p><?php echo nl2br($product_art['description']) ?></p>
                        <a href="shop.php" class="btn btn-primary" >ACCEDEZ A LA BOUTIQUE</a>
                    </div>
                </div>
                <?php } ?>
              </div>
          </div>
          <?php } ?>
      </div>
    </section>
    <!-- Hero Section End -->

    <!-- Latest Product Section Begin -->
    <?php if (!empty($featured_sections_data)): ?>
        <?php foreach ($featured_sections_data as $section): ?>
            <!-- Section Produits en Vedette (ex: Nouveautés) -->
            <section class="latest-product-section spad">
                <div class="container">
                    <div class="row">
                        <!-- Colonne pour le carrousel de produits -->
                        <div class="col-lg-9">
                            <div class="section-title">
                                <h2><img src="img/favicon.ico" alt="<?php echo htmlspecialchars($section['title']); ?>" style="width: 30px; height: 30px; vertical-align: middle; margin-right: 5px;"> <?php echo htmlspecialchars($section['title']); ?></h2>
                            </div>
                            <?php if (!empty($section['products'])): ?>
                                <div class="product-slider owl-carousel">
                                    <?php foreach ($section['products'] as $product_art):
                                        $product_link = "product.php?product=" . $product_art['id'];
                                    ?>
                                        <div class="product-item">
                                            <div class="pi-pic">
                                                <a href="<?php echo htmlspecialchars($product_link); ?>">
                                                    <img src="<?php echo htmlspecialchars($product_art['image_url']); ?>" alt="<?php echo htmlspecialchars($product_art['nom']); ?>">
                                                </a>
                                                <!-- Labels (Épuisé, Réduction) -->
                                                <?php 
                                                // Récupérer la bannière de l'article
                                                $stmt_banner = $bdd->prepare("SELECT banner_text, banner_type FROM article_banners WHERE article_id = ?");
                                                $stmt_banner->execute([$product_id]);
                                                $product_art['banner'] = $stmt_banner->fetch(PDO::FETCH_ASSOC);

                                                if (!empty($product_art['banner'])): ?>
                                                    <div class="sale sale_label sale_<?php echo htmlspecialchars($product_art['banner']['banner_type']); ?>">
                                                        <?php echo htmlspecialchars($product_art['banner']['banner_text']); ?>
                                                    </div>
                                                <?php elseif ($product_art['reduction_info'] && !empty($product_art['reduction_info']['nombre_article'])): ?>
                                                    <div class="sale sale_label">Réduction dès <?php echo htmlspecialchars($product_art['reduction_info']['nombre_article']); ?> articles</div>
                                                <?php endif; ?>
                                                <!-- Icône Wishlist -->
                                                <?php
                                                    // Récupérer les infos nécessaires
                                                    $article_id_fav = $product_art['id']; // Utiliser une variable différente pour clarté
                                                    $session_id_fav = session_id();

                                                    // Vérifier si l'article est déjà en favori pour cette session
                                                    $is_favorite = false; // Initialiser
                                                    try {
                                                        $sql_check_fav = "SELECT 1 FROM favorites WHERE article_id = :article_id AND session_id = :session_id";
                                                        $stmt_check_fav = $bdd->prepare($sql_check_fav); // Utiliser $bdd (votre connexion)
                                                        $stmt_check_fav->bindParam(':article_id', $article_id_fav, PDO::PARAM_INT);
                                                        $stmt_check_fav->bindParam(':session_id', $session_id_fav, PDO::PARAM_STR);
                                                        $stmt_check_fav->execute();
                                                        $is_favorite = (bool)$stmt_check_fav->fetchColumn(); // true si favori, false sinon
                                                    } catch (PDOException $e) {
                                                        error_log("Erreur check favori pour article {$article_id_fav} / session {$session_id_fav}: " . $e->getMessage());
                                                        // Ne pas bloquer la page, on affichera juste le coeur vide par défaut
                                                    }
                                                ?>
                                                <div class="icon">
                                                    <!-- Le lien qui déclenche l'AJAX -->
                                                    <a href="#" 
                                                        class="toggle-favorite"
                                                        data-article-id="<?php echo htmlspecialchars($product_art['id']); ?>"
                                                        data-session-id="<?php echo htmlspecialchars(session_id()); ?>"
                                                        title="Retirer des favoris">
                                                     <i class="fa fa-heart" title="Retirer des favoris" ></i>
                                                 </a>
                                                </div>
                                            </div>
                                            <div class="pi-text">
                                                <div class="catagory-name">
                                                    <?php echo htmlspecialchars(Radival_delete($product_art['categorie_nom'])); ?>
                                                </div>
                                                <a href="<?php echo htmlspecialchars($product_link); ?>">
                                                    <h5>« <?php echo htmlspecialchars($product_art['nom']); ?> »</h5>
                                                </a>
                                                <!-- Exemple dans shop.php -->
                                                <div class="product-price">
                                                    <?php
                                                        // Prix de base (supposons qu'il est toujours en XOF)
                                                        $base_price_xof = $product_art['prix'];
                                                        $base_sale_price_xof = $product_art['prix_solde'];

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
                                        </div><!-- /.product-item -->
                                    <?php endforeach; // Fin boucle produits ?>
                                </div><!-- /.product-slider -->
                            <?php else: ?>
                                <p>Aucun produit sélectionné pour cette section pour le moment.</p>
                            <?php endif; // Fin if produits non vides ?>
                        </div><!-- /.col-lg-9 -->

                        <!-- Colonne pour la bannière latérale dynamique -->
                        <div class="col-lg-3">
                            <?php
                                $banner_img_url = $default_banner_image;
                                if (!empty($section['banner_image_filename'])) {
                                    $banner_img_url = $banner_image_path_prefix . htmlspecialchars($section['banner_image_filename']);
                                    // if (!file_exists($banner_img_url)) $banner_img_url = $default_banner_image; // Vérif existence optionnelle
                                } 
                            ?>
                            <!-- L'attribut data-setbg est géré par le JS de votre thème, on utilise src pour être sûr -->
                            <div class="product-large set-bg" data-setbg="<?php echo $banner_img_url; ?>" >
                            <?php if (!empty($section['banner_title'])): ?>
                                    <h2><?php echo htmlspecialchars($section['banner_title']); ?></h2>
                            <?php endif; ?>
                                <a href="<?php echo htmlspecialchars($section['banner_link_url']); ?>">Visiter</a>
                            </div>
                        </div><!-- /.col-lg-3 -->
                    </div><!-- /.row -->
                </div><!-- /.container -->
            </section>
            <!-- Section End -->
        <?php endforeach; // Fin boucle sections ?>
    <?php elseif (!empty($error_db_featured)): ?>
        <div class="container"><p class="text-danger">Erreur: Impossible de charger les sections produits.</p></div>
    <?php endif; // Fin if featured_sections_data non vide ?>
    <!-- Latest Product Section End -->

    <!-- Banner Section Begin -->
    <div class="banner-section spad">
        <div class="container-fluid">
            <div class="row">
                <?php if (!empty($active_banners)): ?>
                    <?php foreach ($active_banners as $banner):
                        // Construire le chemin complet de l'image
                        $image_url = 'Astrani-AdminSpace/img/banners/' . htmlspecialchars($banner['image_filename']);
                        // Vérifier si le fichier existe (optionnel, pour afficher une image par défaut)
                        // if (!file_exists($image_url)) { $image_url = 'img/default_banner.jpg'; }
                    ?>
                        <!-- La classe col-lg-* est maintenant dynamique -->
                        <div class="col-lg-<?php echo $col_class_num; ?> col-md-<?php echo $col_class_num > 3 ? 6 : $col_class_num * 2 ; ?> col-sm-6 mb-3"> <!-- Ajout de classes pour responsive et marge -->
                            <a href="<?php echo htmlspecialchars($banner['link_url']); ?>">
                                <div class="single-banner">
                                    <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($banner['title']); ?>">
                                    <div class="inner-text">
                                        <h4><?php echo htmlspecialchars($banner['title']); ?></h4>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Optionnel: Afficher un message si aucune bannière n'est active -->
                    <!-- <div class="col-lg-12"><p class="text-center">Nos catégories bientôt disponibles.</p></div> -->
                <?php endif; ?>
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </div>
    <!-- Banner Section End -->

    <!-- Benefit Section Begin - Style 3: Icône avec Fond Coloré -->
    <div class="benefit-items-alt3 spad">
        <div class="container">
            <div class="row">
                <?php if (!empty($active_benefits)): ?>
                    <?php foreach ($active_benefits as $benefit): ?>
                        <div class="col-lg-<?php echo $benefit_col_class_num; ?> col-md-<?php echo $benefit_md_cols; ?> col-sm-<?php echo $benefit_sm_cols; ?> mb-4">
                            <!-- Utilisation de Flex pour aligner verticalement le cercle et le texte -->
                            <div class="single-benefit-alt3 d-flex align-items-center">
                                <!-- Wrapper pour l'icône avec fond -->
                                <div class="icon-circle-bg bg-primary"> <!-- bg-primary est une classe Bootstrap, ou utilisez votre propre classe -->
                                    <i class="fa <?php echo htmlspecialchars($benefit['icon_class']); ?> fa-lg"></i> <!-- fa-lg ou fa-xl pour taille dans cercle -->
                                </div>
                                <div class="sb-text">
                                    <h6><?php echo htmlspecialchars($benefit['title']); ?></h6>
                                    <?php if (!empty($benefit['description'])): ?>
                                        <p class="small"><?php echo htmlspecialchars($benefit['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </div>
    <!-- Benefit Section End --> 

    <!-- Section Nos Partenaires -->
    <section id="nos-partenaires" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Nos Partenaires</h2>
            <div class="row">
                <?php
                // Connexion à la base de données (assurez-vous que ce code est bien initialisé)
                require_once('connect_data.php');
                $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

                if ($db_connection) {
                    try {
                        // Récupérer les partenaires actifs
                        $stmt_partenaires = $db_connection->query("SELECT nom, logo, lien FROM partenaires WHERE etat = 'active' ORDER BY id");
                        $partenaires = $stmt_partenaires->fetchAll(PDO::FETCH_ASSOC);
                    } catch (Exception $e) {
                        error_log("Erreur SQL: " . $e->getMessage());
                        echo "<div class='alert alert-danger'>Erreur lors de la récupération des partenaires.</div>";
                        $partenaires = []; // Éviter les erreurs si la requête échoue
                    }
                } else {
                    echo "<div class='alert alert-danger'>Erreur de connexion à la base de données.</div>";
                    $partenaires = [];
                }

                if (!empty($partenaires)):
                    foreach ($partenaires as $partenaire):
                        $logo_path = 'Astrani-AdminSpace/img/partenaires/' . htmlspecialchars($partenaire['logo'] ?? 'default.png');
                        $logo_url = file_exists($logo_path) ? $logo_path : 'img/default-placeholder.png';
                ?>
                    <div class="col-md-4 col-sm-6 mb-4 text-center">
                        <a href="<?php echo htmlspecialchars($partenaire['lien']); ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo $logo_url; ?>" alt="<?php echo htmlspecialchars($partenaire['nom']); ?>" class="img-fluid" style="max-width: 200px; max-height: 100px;">
                        </a>
                    </div>
                <?php
                    endforeach;
                else:
                ?>
                    <div class="col-12 text-center">
                        <p>Aucun partenaire pour le moment.</p>
                    </div>
                <?php
                endif;
                ?>
            </div>
        </div>
    </section>

    <!--  Optionnel: CSS pour améliorer le style -->
    <style>
        #nos-partenaires .img-fluid {
            filter: grayscale(100%); /*  Style de base : logos en noir et blanc */
            transition: filter 0.3s ease; /* Effet de transition au survol */
        }
        #nos-partenaires .img-fluid:hover {
            filter: grayscale(0%); /*  Retour à la couleur au survol */
        }
    </style>

    <!-- WhatSapp button -->
    <a href="https://wa.me/<?PHP echo$WhatsappNumber = getFirstNumberAndRemovePlus($_SESSION['ASTRANI-contact']); ?>" class="whatsapp_link"><i class="fab fa-whatsapp" style="color: #fff; font-weight: bold;" ></i></a>

    <!-- ## SERVER BACK -->
    <?PHP INCLUDE('S_server_back.php'); ?> 

    <!-- Footer Section Begin -->
    <?php INCLUDE('footer.php'); ?>

    <!-- Footer Section Begin -->
    <?php INCLUDE('S_include_seach.php'); ?>

    <!-- Cookie Popup -->
    <div id="cookie-popup">
        <p>Ce site utilise des cookies pour vous offrir la meilleure expérience possible. En continuant à naviguer, vous acceptez l'utilisation de cookies.</p>
        <button id="cookie-accept">Accepter</button>
    </div>

    <!-- Newsletter Popup Modal -->
    <div class="modal fade" id="newsletterPopupModal" tabindex="-1" role="dialog" aria-labelledby="newsletterPopupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document"> <!-- modal-dialog-centered pour centrer verticalement -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newsletterPopupModalLabel">Rejoignez notre Cercle Exclusif</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="newsletterPopupCloseBtn">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="newsletterPopupContent">
                        <p>Soyez parmi les premiers informés de nos nouveautés, collections privées et offres exclusives Astrani.</p>
                        <form id="newsletterPopupForm">
                            <div class="form-group">
                                <label for="popup_newsletter_email" class="sr-only">Adresse e-mail</label> <!-- sr-only pour accessibilité -->
                                <input type="email" class="form-control" id="popup_newsletter_email" name="email" placeholder="Votre adresse e-mail" required>
                            </div>
                            <!-- Optionnel: Ajouter prénom/nom si désiré -->
                            <!-- <div class="form-group">
                                <input type="text" class="form-control" name="first_name" placeholder="Votre prénom (optionnel)">
                            </div> -->
                            <button type="submit" class="btn mt-3 btn-primary btn-block">S'inscrire</button>
                        </form>
                        <div id="newsletterPopupFeedback" class="mt-3" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <!-- 2. Popper.js SECOND (Required by Bootstrap dropdowns/tooltips/popovers) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.zoom.min.js"></script>
    <script src="js/jquery.dd.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/carousel.js"></script>
    
    <script>
        $(document).ready(function() {
            // --- Newsletter Popup Logic ---
            const popupCookieName = 'astrani_newsletter_popup_seen';
            const showPopupAfter = 5000; // Délai en ms avant d'afficher (5 secondes)
            const cookieExpiryDays = 30; // Ne remontrer qu'après 30 jours

            // Fonction pour définir le cookie
            function setPopupCookie() {
                var expiryDate = new Date();
                expiryDate.setDate(expiryDate.getDate() + cookieExpiryDays);
                document.cookie = popupCookieName + "=true; expires=" + expiryDate.toUTCString() + "; path=/";
            }

            // Fonction pour vérifier le cookie
            function checkPopupCookie() {
                return document.cookie.split(';').some((item) => item.trim().startsWith(popupCookieName + '='));
            }

            // Afficher le popup si le cookie n'existe pas
            if (!checkPopupCookie()) {
                setTimeout(function() {
                    $('#newsletterPopupModal').modal('show');
                }, showPopupAfter);
            }

            // Définir le cookie quand le popup est fermé (même sans soumission)
            $('#newsletterPopupModal').on('hidden.bs.modal', function (e) {
                setPopupCookie();
            });
            // Alternative: Définir le cookie seulement à la fermeture manuelle
            // $('#newsletterPopupCloseBtn').on('click', setPopupCookie);

            // Soumission du formulaire du popup via AJAX
            $('#newsletterPopupForm').on('submit', function(e) {
                e.preventDefault(); // Empêcher la soumission standard
                var $form = $(this);
                var $feedbackDiv = $('#newsletterPopupFeedback');
                var $submitButton = $form.find('button[type="submit"]');

                $feedbackDiv.hide().removeClass('alert alert-success alert-danger');
                $submitButton.prop('disabled', true).text('Envoi...'); // Désactiver bouton

                $.ajax({
                    url: 'S_subscribe_newsletter.php', // ** CRÉER CE SCRIPT PHP **
                    type: 'POST',
                    data: $form.serialize(), // Envoyer les données du formulaire
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $feedbackDiv.text(response.message || 'Merci pour votre inscription !').addClass('alert alert-success').show();
                            $form.hide(); // Cacher le formulaire après succès
                            setPopupCookie(); // Définir le cookie après inscription réussie
                            // Fermer la modale après un délai
                            // setTimeout(function() { $('#newsletterPopupModal').modal('hide'); }, 3000);
                        } else {
                            $feedbackDiv.text(response.message || 'Une erreur s\'est produite.').addClass('alert alert-danger').show();
                            $submitButton.prop('disabled', false).text('S\'inscrire');
                        }
                    },
                    error: function() {
                        $feedbackDiv.text('Erreur de communication avec le serveur.').addClass('alert alert-danger').show();
                        $submitButton.prop('disabled', false).text('S\'inscrire');
                    }
                });
            }); 
            // --- Fin Newsletter Popup Logic ---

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

            // Fonction pour afficher les messages (vous pouvez l'adapter ou la supprimer si non utilisée)
            // Fonction pour afficher les messages de session.
            function afficherLogSession (text ,  error){
                $("#idAlertMessage").html((error) ? "<h1  style='color:#D70040;' >"+text+"</h1>" :  "<h1 style='color:green;' >"+text+"</h1>");
            }
        });
    </script> 
    <!-- Cookie Consent Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cookiePopup = document.getElementById('cookie-popup');
            const acceptButton = document.getElementById('cookie-accept');

            // Fonction pour afficher le popup
            function showCookiePopup() {
                cookiePopup.classList.add('show');
            }

            // Fonction pour masquer le popup
            function hideCookiePopup() {
                cookiePopup.classList.remove('show');
            }

            // Vérifier si les cookies sont déjà acceptés (au chargement de la page)
            if (!document.cookie.includes('cookies_accepted=true')) {
                showCookiePopup();
            }

            acceptButton.addEventListener('click', function() {
                // Définir le cookie
                document.cookie = "cookies_accepted=true; path=/; max-age=2592000"; // 30 jours (2592000 secondes)
                hideCookiePopup();
            });
        });
    </script>
    <!-- Afficher le popup si nécessaire -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cookiePopup = document.getElementById('cookie-popup');
            if (<?php echo $show_cookie_popup ? 'true' : 'false'; ?>) {
                cookiePopup.classList.add('show');
            }
        });
    </script>

    <!-- Votre contenu footer -->
    <?php inject_tracking_tags('body_end', $bdd); ?>

</body>

</html>