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

?>
<!DOCTYPE html>
<html lang="fr">
<head>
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

        body {
            background: #fff;
        }
        .contact-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 2rem;
            margin-top: 3rem;
        }
        .contact-icon {
            font-size: 2rem;
            color: #e7ab3c;
            margin-right: 1rem;
        }
        .contact-title {
            font-weight: bold;
            font-size: 1.5rem;
            color: #222;
        }
        .contact-info {
            font-size: 1rem;
            color: #555;
        }
        .contact-form {
            margin-top: 2rem;
        }
        .btn-contact {
            background: #e7ab3c;
            color: #fff;
            border-radius: 25px;
            padding: 0.5rem 2rem;
            font-weight: bold;
        }
        .btn-contact:hover {
            background: #d19b2a;
            color: #fff;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-card text-center">
                    <div class="mb-4">
                        <h3 class="contact-title">Contactez-nous</h3>
                        <p class="contact-info">Nous sommes à votre écoute pour toute question ou demande d'information.</p>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-4 text-left">
                            <div><span class="contact-icon"><i class="fas fa-phone-alt"></i></span> <h6><strong>Téléphone :</strong></h6></div>
                            <div class="contact-info"><?php echo $_SESSION['ASTRANI-contact']; ?></div>
                        </div>
                        <div class="col-md-4 text-left">
                            <div><span class="contact-icon"><i class="fas fa-envelope"></i></span> <h6><strong>Email :</strong></h6></div>
                            <div class="contact-info"><?php echo $_SESSION['ASTRANI-email']; ?></div>
                        </div>
                        <div class="col-md-4 text-left">
                            <div><span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span> <h6><strong>Adresse :</strong></h6></div>
                            <div class="contact-info"><?php echo $_SESSION['ASTRANI-location']; ?></div>
                        </div>
                    </div>
                    <hr>
                    <form class="contact-form" method="post" action="S_contact_form.php">
                        <div class="form-row">
                            <div class="form-group col-md-6 py-2">
                                <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
                            </div>
                            <div class="form-group col-md-6 py-2">
                                <input type="email" name="email" class="form-control" placeholder="Votre email" required>
                            </div>
                        </div>
                        <div class="form-group py-2">
                            <input type="text" name="subject" class="form-control" placeholder="Sujet" required>
                        </div>
                        <div class="form-group py-2">
                            <textarea name="message" class="form-control" rows="5" placeholder="Votre message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-contact">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome & Bootstrap JS -->
    <script src="https://kit.fontawesome.com/7c2e4b8e7b.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>