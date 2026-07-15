<?php
$is_page = 'about';
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

# INCLUDE FUNCTION
include('connect_data.php');
include('function.php');

# Récuperation de police (à adapter si nécessaire)
if(!isset($_SESSION['police']) OR empty($_SESSION['police']) ){

    $PoliceData = $bdd->query('SELECT * FROM fonts WHERE id=1 ');
    $ResPoliceData = $PoliceData->fetch();
    $_SESSION['police']=$ResPoliceData['font'];

    // Description (à adapter si nécessaire)
    $MetaDescription= $bdd->query('SELECT * FROM description WHERE id="1" ');
    $ResMetaDescription = $MetaDescription->fetch();
    $_SESSION['title'] = $ResMetaDescription['title'];
    $_SESSION['keywords'] = $ResMetaDescription['keyword'];
    $_SESSION['description'] = $ResMetaDescription['description'];
}

// --- Récupération des données de la page "À Propos" ---
$a_propos_data = [];
try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        $stmt = $db->query("SELECT * FROM a_propos LIMIT 1");
        $a_propos_data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Récupérer les valeurs existantes (tags)
        if (!empty($a_propos_data)) {
            $valeurs_stmt = $db->prepare("SELECT valeur FROM about_valeurs WHERE a_propos_id = ?");
            $valeurs_stmt->execute([$a_propos_data['id']]);
            $a_propos_data['valeurs'] = $valeurs_stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        }
    }
} catch (PDOException $e) {
    error_log("Erreur lors de la récupération des données de la page À Propos: " . $e->getMessage());
    // Gérer l'erreur
}
?>
<!DOCTYPE html>
<html lang="fr" xmlns="https://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <title><?PHP echo $_SESSION['title']; ?> - A propos de Astrani</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords" content="<?PHP echo $_SESSION['keywords']; ?>">
    <meta name="description" content="<?PHP echo $_SESSION['description']; ?>">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts (Conservez ceux-ci ou adaptez-les) -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS (Assurez-vous d'avoir la bonne version) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Autres CSS de votre projet (styles, etc.) -->
    <link rel="stylesheet" href="css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">  <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.theme.default.css" type="text/css">
    <link rel="stylesheet" href="css/style.css?v=voile" type="text/css">

    <!-- Suppression du Google Translate Banner -->
    <script type="text/javascript">
      window.location.href="http://javascript:void(0)"
    </script>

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
        /* Couleurs clés (Personnalisez-les !) */
        :root {
            --primary-color: #007bff; /* Bleu principal */
            --secondary-color: #28a745; /* Vert secondaire */
            --accent-color: #ffc107;   /* Jaune d'accentuation */
            --text-color: #333;
            --light-bg-color: #f8f9fa;  /* Gris clair pour les fonds */
            --border-color: #ddd;       /* Couleur de bordure */
            --about-bg-color: #f0f8ff; /* Bleu clair pour la section "À propos" */
        }

        h1, h2, h3, h4, h5, h6 {
            color: initial !important;
        }

        /* Styles génériques (à adapter) */
        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: <?PHP echo $_SESSION['police']; ?> !important;
            font-weight: 600;
            color: var(--primary-color);  /* Utilisez la couleur principale pour les titres */
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .section-title p {
            font-size: 1.1rem;
            color: #666;
        }

        .about-section {
            padding: 4rem 0;
        }

        /* Supprimer le box-shadow sur les sections */
        .about-section .card {
            border: 1px solid var(--border-color);
            box-shadow: none; /* Supprimer l'ombre */
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }

        .about-section .card:hover {
            transform: translateY(-5px);
        }

        .about-section .card-body {
            padding: 2rem;
        }

        .about-section img {
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); /* Ajouter une ombre aux images */
        }

        /* Icônes */
        .icon-circle-bg {
            width: 60px;
            height: 60px;
            line-height: 60px;
            text-align: center;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1.5rem;
        }

        .icon-circle-bg.bg-primary { background-color: var(--primary-color); }
        .icon-circle-bg.bg-success { background-color: var(--secondary-color); }
        .icon-circle-bg.bg-warning { background-color: var(--accent-color); }
        .icon-circle-bg.bg-info { background-color: #17a2b8; } /*Cyan */

        /* Boutons */
        .btn-custom {
            padding: 15px 30px;
            font-size: 1.2rem;
            border-radius: 5px;
            margin-bottom: 15px;
            background-color: var(--primary-color);
            border: none;
            color: white;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #0056b3;
        }

        /* Sections spécifiques */

        .about-section.values {
            /* Vous pouvez mettre des couleurs différentes ici */
        }

        /* Disposition image à droite / texte à gauche, et inversement */
        .image-right {
            flex-direction: row;  /* Par défaut, image à droite */
        }

        .image-left {
            flex-direction: row-reverse; /* Inverser l'ordre : image à gauche */
        }

        .image-right .img-container,
        .image-left .img-container {
            width: 40%;  /* Ajustez selon vos besoins */
        }

        .image-right .text-container,
        .image-left .text-container {
            width: 60%;   /* Ajustez selon vos besoins */
            padding-left: 2rem; /* Espace entre le texte et l'image */
            padding-right: 2rem; /* Espace entre le texte et l'image */
        }

        .image-right .text-container,
        .image-left .text-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .img-container{
            display:flex;
            justify-content: center;
            align-items: center;
        }
        .img-container img {
            max-width: 100%;  /* Image responsive */
            height: auto;
        }
       /* Styles pour les tags */
    .tags-carousel {
        /* Pour gérer le carrousel, vous pouvez ajouter des styles spécifiques ici.
        Par exemple, si vous utilisez Owl Carousel, vous pourriez définir la largeur, etc. */
    }

    .tag-item {
        /*  Style pour chaque élément du carrousel. */
        display: flex;
        align-items: center;  /* Centrer verticalement */
        justify-content: center;
        min-height: 3rem; /* Hauteur minimale */
        text-align: center; /* Centre le texte horizontalement */
    }

    .owl-carousel .owl-item {
        box-shadow: initial !important; 
    }

    .tag {
        background-color: #e6f7ff; /* Bleu ciel clair */
        color: #0056b3;
        border-radius: 25px;
        font-size: 1rem;
        border: 1px solid #b3d9ff; /* Bordure discrète */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Ombre portée */
        white-space: normal; /* Autorise le passage à la ligne */
        display: inline-block;  /* Important pour le comportement en ligne et la gestion de la largeur */
        word-wrap: break-word;  /* Permet de couper les mots longs */
        padding: 0.5rem; /* Espace intérieur */
    }
    .tag:hover{
       background-color: #ccebff; /* Changer la couleur au survol */
       color: #004080; /* Changer la couleur du texte au survol */
    }
    .footer-widget h5 {
        color: #D4AF37 !important; /* Couleur des titres dans le footer */
    }
    .footer-newsletter h5 {
        color: #D4AF37 !important; /* Couleur des titres dans le footer */
    }


    /*  Responsive (Si besoin) */
    @media (max-width: 768px) {
        .tag-item {
            min-height: 4rem;
        }
        .tag {
            font-size: 0.9rem;
            padding: 0.5rem 0.8rem;
            max-width: 100%; /* Prend toute la largeur disponible sur mobile */
        }
    }

        /* Responsive (Mobile) */
        @media (max-width: 768px) {
            .section-title {
                margin-bottom: 2rem;
            }
            .about-section {
                padding: 2rem 0;
            }
             .image-right, .image-left {
                flex-direction: column; /* Empiler sur les petits écrans */
            }
            .image-right .img-container,
            .image-left .img-container,
            .image-right .text-container,
            .image-left .text-container {
                width: 100%; /* Prendre toute la largeur */
                padding: 0;   /* Supprimer le padding */
                text-align: center;  /* Centrer le texte sur mobile */
            }
            .image-right .text-container,
            .image-left .text-container {
                margin-bottom: 1rem;  /* Espace entre le texte et l'image sur mobile */
            }
        }
    </style>

    <?php inject_tracking_tags('head', $bdd); ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); ?>

    <!-- Header Section Begin -->
    <?php INCLUDE('header.php'); ?>
    <!-- Header End -->

    <main class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <!-- Section Intro (Optionnel) -->
                <?php
                // Récupérer les infos de la table page_settings pour la page "about"
                $page_settings = [];
                try {
                    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
                    if ($db) {
                        $stmt = $db->query("SELECT * FROM page_settings WHERE id = 1");
                        $page_settings = $stmt->fetch(PDO::FETCH_ASSOC);
                    }
                } catch (PDOException $e) {
                    error_log("Erreur lors de la récupération des settings de la page About: " . $e->getMessage());
                }
                ?>
                <section class="about-section" style="background-color: #f1f1f1;">
                    <div class="section-title">
                        <h2>
                            <?php if (!empty($page_settings['icon'])): ?>
                                <i class="<?php echo htmlspecialchars($page_settings['icon']); ?>"></i>
                            <?php endif; ?>
                            <?php echo !empty($page_settings['page_title']) ? htmlspecialchars($page_settings['page_title']) : 'Bienvenue à ASTRANI'; ?>
                        </h2>
                        <p>
                            <?php echo !empty($page_settings['page_subtitle']) ? htmlspecialchars($page_settings['page_subtitle']) : "Le meilleurs choix pour le black excellence, avec nous c'est pas qu'un mot mais tout un écosystème"; ?>
                        </p>
                    </div>
                </section>

                <!-- Section À Propos -->
                <?php if (!empty($a_propos_data)): ?>
                    <section class="about-section about-us image-right mb-1 pb-1">  <!-- Ajout de classes -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-1 pb-1">
                                    <div class="card-body d-flex flex-column flex-md-row">
                                        <div class="img-container">
                                            <?php if (!empty($a_propos_data['section_image_about'])): ?>
                                                <img src="Astrani-AdminSpace/img/a_propos/<?php echo htmlspecialchars($a_propos_data['section_image_about']); ?>" alt="Image de la section About" class="img-fluid rounded">
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-container">
                                            <h3 class="section-title"><?php echo htmlspecialchars($a_propos_data['section_about_titre']); ?></h3>
                                            <p><?php echo nl2br (htmlspecialchars($a_propos_data['section_about_contenu'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </section>

                    <!-- Section Valeurs (Tags) avec Carrousel -->
                    <?php if (!empty($a_propos_data['valeurs'])): ?>
                        <section class="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="tags-carousel owl-carousel owl-theme">  <!-- Conteneur du carrousel -->
                                                <?php foreach ($a_propos_data['valeurs'] as $valeur): ?>
                                                    <div class="tag-item">  <!-- Chaque tag est un item du carrousel -->
                                                        <span class="tag"><?php echo nl2br(htmlspecialchars($valeur)); ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- Section Histoire (Optionnel) -->
                    <?php if (!empty($a_propos_data['section_histoire_titre']) || !empty($a_propos_data['section_histoire_contenu']) || !empty($a_propos_data['section_histoire_image'])): ?>
                        <section class="about-section history image-left">  <!-- Ajout de classes -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body d-flex flex-column flex-md-row ">
                                          <div class="img-container">
                                            <?php if (!empty($a_propos_data['section_image_histoire'])): ?>
                                                <img src="Astrani-AdminSpace/img/a_propos/<?php echo htmlspecialchars($a_propos_data['section_image_histoire']); ?>" alt="Image de notre histoire" class="img-fluid rounded">
                                            <?php endif; ?>
                                          </div>
                                            <div class="text-container">
                                                <h3 class="section-title"><?php echo htmlspecialchars($a_propos_data['section_histoire_titre']); ?></h3>
                                                <p><?php echo nl2br(htmlspecialchars($a_propos_data['section_histoire_contenu'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- Section Valeurs (Optionnel) -->
                    <?php if (!empty($a_propos_data['section_valeurs_titre']) || !empty($a_propos_data['section_valeurs_contenu']) || !empty($a_propos_data['section_valeurs_image'])): ?>
                    <section class="about-section values image-right">  <!-- Ajout de classes -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body d-flex flex-column flex-md-row">
                                        <div class="img-container">
                                            <?php if (!empty($a_propos_data['section_valeurs_image'])): ?>
                                                <img src="Astrani-AdminSpace/img/a_propos/<?php echo htmlspecialchars($a_propos_data['section_valeurs_image']); ?>" alt="Image de nos valeurs" class="img-fluid rounded">
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-container">
                                            <h3 class="section-title"><?php echo htmlspecialchars($a_propos_data['section_valeurs_titre']); ?></h3>
                                            <p><?php echo nl2br(htmlspecialchars($a_propos_data['section_valeurs_contenu'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <?php endif; ?>

                    <!-- Section Story (Optionnel) -->
                    <?php if (!empty($a_propos_data['section_story_titre']) || !empty($a_propos_data['section_story_contenu']) || !empty($a_propos_data['section_image_story'])): ?>
                        <section class="about-section story image-right">  <!-- Ajout de classes -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body d-flex flex-column flex-md-row">
                                            <div class="img-container">
                                                <?php if (!empty($a_propos_data['section_image_story'])): ?>
                                                    <img src="Astrani-AdminSpace/img/a_propos/<?php echo htmlspecialchars($a_propos_data['section_image_story']); ?>" alt="Image de notre story" class="img-fluid rounded">
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-container">
                                                <h3 class="section-title"><?php echo htmlspecialchars($a_propos_data['section_story_titre']); ?></h3>
                                                <p><?php echo nl2br(htmlspecialchars($a_propos_data['section_story_contenu'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-center">Aucune information à propos disponible pour le moment.</p>
                <?php endif; ?>

                 <!-- Section Appel à l'action (Optionnel) -->
                 <section class="about-section">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h2 class="section-title"><i class="fas fa-handshake"></i> Contactez-nous</h2>
                            <p>Besoin d'en savoir plus ? Contactez notre équipe !</p>
                            <a href="contact.php" class="btn btn-primary btn-custom"><i class="fas fa-envelope"></i> Nous Contacter</a>
                        </div>
                    </div>
                 </section>
                 
            </div>
        </div>
    </main>

    <!-- Footer Section Begin -->
    <?php INCLUDE('footer.php'); ?>
    <!-- Footer Section End -->

    <!-- Js Plugins (Conservez les vôtres) -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.zoom.min.js"></script>
    <script src="js/jquery.dd.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>  <!-- Owl Carousel JS -->
    <script src="js/main.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/carousel.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClQYc+JtJ4oPqY0H9S9r85hVd152k1a5qC3Z/wHn5Jg0H/Ff3L4p5y5v5w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS31k2K0U153eJk+Q8s39P3/P6Q42kC+2W7uR9I2B6F/O/G/1w6jI5/e3wG+M/Ww==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        $(document).ready(function(){
            $('.tags-carousel').owlCarousel({
                loop:true,
                margin:10,
                nav:false,
                dots: false,
                responsive:{
                    0:{
                        items:2,
                        margin: 5,
                    },
                    600:{
                        items:3,
                        margin: 10,
                    },
                    1000:{
                        items:5,
                        margin: 10
                    }
                }
            })
        });
    </script>

    <!-- Votre contenu footer -->
    <?php inject_tracking_tags('body_end', $bdd); ?>
</body>
</html>