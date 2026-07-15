<?php
SESSION_START();
include('../connect_data.php');
INCLUDE('S_include_acces.php');

// Page
$active_page='fonts';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="GeeksLabs">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Gestion de stock</title>

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="css/elegant-icons-style.css" rel="stylesheet" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <!-- full calendar css-->
  <link href="assets/fullcalendar/fullcalendar/bootstrap-fullcalendar.css" rel="stylesheet" />
  <link href="assets/fullcalendar/fullcalendar/fullcalendar.css" rel="stylesheet" />
  <!-- easy pie chart-->
  <link href="assets/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />
  <!-- owl carousel -->
  <link rel="stylesheet" href="css/owl.carousel.css" type="text/css">
  <link href="css/jquery-jvectormap-1.2.2.css" rel="stylesheet">
  <!-- Custom styles -->
  <link rel="stylesheet" href="css/fullcalendar.css">
  <link href="css/widgets.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/style-responsive.css" rel="stylesheet" />
  <link href="css/xcharts.min.css" rel=" stylesheet">
  <link href="css/jquery-ui-1.10.4.min.css" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">

  <!-- Fonts Google -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&family=Noto+Serif+Display:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <style>
    /* Styles CSS pour la mise en page (à compléter) */
    .form-group { margin-bottom: 15px; }
    label { font-weight: bold; }
    .img-div { display: flex; }
    .wrap-custom-file { position: relative; overflow: hidden; display: inline-block; }
    .wrap-custom-file input[type=file] { position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .wrap-custom-file label { background-color: #eee; border: 1px solid #ccc; color: #333; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
    .ajouter { background-color: #007bff; color: #fff; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; }
    .ajouter:hover { background-color: #0056b3; }
    .desc { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
  </style>
</head>

<body>
  <!-- container section start -->
  <section id="container" class="">

    <!-- Header section -->
     <?PHP INCLUDE('S_include_header_admin.php') ?>
    <!--header end-->

    <!--sidebar start-->
   <?php INCLUDE('menu.php'); ?>
    <!--sidebar end-->

    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        
      <!--overview start-->
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header"><i class="fa fa-laptop"></i>Gestion du Design</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Accueil</a></li>
              <li><i class="fa fa-laptop"></i>Gestion Design</li>
            </ol>
          </div>
        </div>

     
        <!-- Changer de fonts --> 
        <div class="col-lg-9 col-md-12">
          <!-- Ajout categorie -->
          <div class="panel panel-default">
            <div class="panel-body" id="banner_cat" >
              <h4><i class="fa fa-font"></i> Choix de la Police</h4>
              <form action="S_edit_fonts.php" method="post" >
                  <div class="form-group">
                      <label for="font_family">Choisissez une police d'écriture :</label>
                      <select name="font_family" id="font_family" class="form-control" required>
                          <option value>*Sélectionnez une police</option> 
                          <option value="Tan Mon Chéri" >Tan Mon Chéri</option>
                          <option value="Open Sans, sans-serif" style="font-family: 'Open Sans', sans-serif;">Open Sans</option>
                          <option value="ADLaM Display, cursive" style="font-family: 'ADLaM Display', cursive;">ADLaM Display</option>
                          <option value="Arimo, sans-serif" style="font-family: 'Arimo', sans-serif;">Arimo</option>
                          <option value="Cinzel, serif" style="font-family: 'Cinzel', serif;">Cinzel</option>
                          <option value="DM Serif Display, serif" style="font-family: 'DM Serif Display', serif;">DM Serif Display</option>
                          <option value="Fontdiner Swanky, cursive" style="font-family: 'Fontdiner Swanky', cursive;">Fontdiner Swanky</option>
                          <option value="Libre Baskerville, serif" style="font-family: 'Libre Baskerville', serif;">Libre Baskerville</option>
                          <option value="Lobster, cursive" style="font-family: 'Lobster', cursive;">Lobster</option>
                          <option value="Manrope, sans-serif" style="font-family: 'Manrope', sans-serif;">Manrope</option>
                          <option value="Medula One, cursive" style="font-family: 'Medula One', cursive;">Medula One</option>
                          <option value="Megrim, cursive" style="font-family: 'Megrim', cursive;">Megrim</option>
                          <option value="Oleo Script Swash Caps, cursive" style="font-family: 'Oleo Script Swash Caps', cursive;">Oleo Script Swash Caps</option>
                          <option value="Oswald, sans-serif" style="font-family: 'Oswald', sans-serif;">Oswald</option>
                          <option value="Roboto, sans-serif" style="font-family: 'Roboto', sans-serif;">Roboto</option>
                          <option value="Spicy Rice, cursive" style="font-family: 'Spicy Rice', cursive;">Spicy Rice</option>
                          <option value="Titillium Web, sans-serif" style="font-family: 'Titillium Web', sans-serif;">Titillium Web</option>
                          <option value="Noto Serif Display, serif" style="font-family: 'Noto Serif Display', serif">Noto Serif Display</option>
                      </select>
                  </div>
                  <button type="submit" class="btn btn-primary"><i class="fa fa-edit"></i> Modifier</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Changer de logo -->
        <div class="col-lg-9 col-md-12">
          <div class="panel panel-default">
            <div class="panel-body">
              <h4><i class="fa fa-picture-o"></i> Changer de logo</h4>
              <form method="post" action="S_edit_logo.php" class="slider-form" enctype="multipart/form-data">
                <?PHP 
                $LogoQuery= $bdd->query('SELECT * FROM logo WHERE id="1" ');
                $ResLogoQuery = $LogoQuery->fetch();
                ?> 
                <div class="img-div" style="display: flex" >
                  <div class="wrap-custom-file" id="file-gestion">
                  <input type="file" name="nouvelle_image" id="image1" accept="image/*" />
                  <label  for="image1">
                    <span>Picture</span>
                    <i class="fa fa-plus-circle"></i>
                  </label>
                </div>
                <img src="<?PHP echo$ResLogoQuery['picture']; ?>" alt="" style="max-height: 80px; margin-top: 20px" >
              </div>
              <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Modifier</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Changer de logo -->
        <div class="col-lg-9 col-md-12">
          <div class="panel panel-default"> 
            <div class="panel-body">
              <h4><i class="fa fa-file-text-o"></i> Meta données du site</h4>
              <form method="post" action="S_edit_description.php" class="slider-form" enctype="multipart/form-data">
                <?PHP 
                $MetaDescription= $bdd->query('SELECT * FROM description WHERE id="1" ');
                $ResMetaDescription = $MetaDescription->fetch();
                ?>
                <div class="form-group">
                  <label class="label-for-fonts" for="title">* Enter website title optimise for seo</label>
                  <input type="text" id="title" name="title"  value="<?PHP echo$ResMetaDescription['title']; ?>" class="form-control" >
                </div>

                <div class="form-group">
                  <label class="label-for-fonts" for="keyword">* Enter website keyword optimise for seo</label>
                  <input type="text" id="keyword" name="keyword" value="<?PHP echo$ResMetaDescription['keyword']; ?>" class="form-control" >
                </div>
              
                <div class="form-group">
                  <label for="description">Description:</label>
                  <textarea name="description" id="description" cols="30" rows="5" class="form-control" ><?PHP echo$ResMetaDescription['description']; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Enregistrer</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Contact -->
        <div class="col-lg-9 col-md-12">
          <div class="panel panel-default">
            <div class="panel-body">
              <h1>Réference</h1>
              <form method="post" action="S_edit_reference.php" class="slider-form" enctype="multipart/form-data">
                <?PHP 
                  $WebsiteReference= $bdd->query('SELECT * FROM reference WHERE id="1" ');
                  $ResWebsiteReference = $WebsiteReference->fetch();
                ?>
                <div class="form-group">
                  <label class="label-for-fonts" for="title">* Contact - séparé les contacts par des virgule(,) et pas d'espace entre les chiffres (le premier est whatsapp)</label>
                  <input type="text" id="title" name="contact" value="<?PHP echo $ResWebsiteReference['contact']; ?>" class="form-control">
                </div>

                <div class="form-group">
                  <label class="label-for-fonts" for="keyword">* Email (visible sur le site)</label>
                  <input type="text" id="keyword" name="email" value="<?PHP echo $ResWebsiteReference['email']; ?>" class="form-control">
                </div>

                <div class="form-group">
                  <label class="label-for-fonts" for="description">* Adresse (visible sur le site)</label>
                  <input type="text" id="description" name="location" value="<?PHP echo $ResWebsiteReference['location']; ?>" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> AJOUTER</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Changer de fonts --> 
        <div class="col-lg-9 col-md-12">
          <!-- Ajout categorie -->
          <div class="panel panel-default">
            <div class="panel-body" id="banner_cat" >
              <h4><i class="fa fa-share-alt"></i> Choix des réseaux sociaux</h4>
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addSocialModal">
                <i class="fa fa-plus"></i> Ajouter un réseau social
              </button>

              <!-- Modal d'ajout de réseau social -->
              <div class="modal fade" id="addSocialModal" tabindex="-1" role="dialog" aria-labelledby="addSocialModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="addSocialModalLabel">Ajouter un réseau social</h4>
                    </div>
                    <div class="modal-body">
                      <form action="S_ajout_rs.php" method="post" >
                          <div class="form-group">
                              <label for="link">Lien:</label>
                              <input type="text" name="link" class="form-control" required>
                          </div>
                          <div class="form-group">
                              <label for="icon_rs">Choisissez une icône :</label>
                              <select name="icon_rs" id="icon_rs" class="form-control" required>
                                  <option value>*Sélectionnez un réseau social</option>
                                  <option value="tiktok"> <i class="bx bxl-tiktok"></i> Tiktok</option>
                                  <option value="facebook"> <i class="bx bxl-facebook"></i> Facebook</option>
                                  <option value="instagram"> <i class="bx bxl-instagram"></i> Instagram</option>
                                  <option value="twitter"> <i class="bx bxl-twitter"></i> Twitter</option>
                                  <option value="youtube"> <i class="bx bxl-youtube"></i> Youtube</option>
                                  <option value="musical-notes-outline"> <i class="bx bxl-music"></i> Apple music</option>
                                  <option value="stripe"> <i class="bx bxl-stripe"></i> Stripe</option>
                                  <option value="mail-outline"> <i class="bx bxl-stripe"></i> Mail</option>
                                  <option value="squarespace"> <i class="bx bxl-squarespace"></i> Squarespace</option>
                                  <option value="shopify"> <i class="bx bxl-shopify"></i> Shopify</option>
                                  <option value="snapchat"> <i class="bx bxl-snapchat"></i> Snapchat</option>
                                  <option value="linkedin"> <i class="bx bxl-linkedin"></i> LinkedIn</option>
                                  <option value="google-plus"> <i class="bx bxl-google-plus"></i> Google Plus</option>
                                  <option value="telegram"> <i class="bx bxl-telegram"></i> Telegram</option>
                                  <option value="whatsapp"> <i class="bx bxl-whatsapp"></i> WhatsApp</option>
                              </select>
                          </div>
                          <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Ajouter</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      
      </section>
    </section>

  <!-- SERVER RETOUR -->
  <?PHP INCLUDE('../S_server_back.php'); ?>


  <!-- javascripts -->
  <script src="js/jquery.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <!-- nice scroll -->
  <script src="js/jquery.scrollTo.min.js"></script>
  <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
  <!-- jquery knob -->
  <script src="assets/jquery-knob/js/jquery.knob.js"></script>
  <!--custome script for all page-->
  <script src="js/scripts.js"></script>

  <script>
    //knob
    $(".knob").knob();
  </script>

    <!-- Picture preview -->
    <script>
        const imagePreview = document.getElementById("image-preview");
        const fileInput = document.querySelector('input[name="nouvelle_image"]');

        fileInput.addEventListener("change", function () {
            imagePreview.innerHTML = ""; // Effacer les prévisualisations existantes

            for (const file of fileInput.files) {
                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.style.maxWidth = "80px";
                img.style.maxHeight = "80px";
                img.style.margin = "10px";
                imagePreview.appendChild(img);
            }
        });
    </script>

</body>

</html>