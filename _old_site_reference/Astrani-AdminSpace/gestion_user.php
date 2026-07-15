<?php 
SESSION_START();
include('../connect_data.php');
INCLUDE('S_include_acces.php');

$active_page='gestion_user';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="GeeksLabs">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Admin Space</title>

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
  <!-- =======================================================
    Theme Name: NiceAdmin
    Theme URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
    Author: BootstrapMade
    Author URL: https://bootstrapmade.com
  ======================================================= -->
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
            <h3 class="page-header"><i class="fa fa-laptop"></i>Gestion de l'utilisateur</h3>
            <ol class="breadcrumb">
              <li><i class="fa fa-home"></i><a href="index.html">Accueil</a></li>
              <li><i class="fa fa-laptop"></i>Gestion</li>
            </ol>
          </div>
        </div>
        <!-- Offre Reductionnel -->
        <div class="new-letter">
          <form method="post" action="S_edith_admin.php">
            <p>Modifier Acces</p>
             <?php
               $supp= $bdd->query('SELECT * FROM admin ');
               $supp_article = $supp->fetch();
              ?>
            <label style="display: block;">User 
              <input type="text" name="user" class="offre-number" value="<?php echo$supp_article['user']; ?>" required>
            </label>
            <label style="display: block;">Password 
              <input type="text" name="mdp" class="offre-somme" value="<?php echo$supp_article['mdp']; ?>" required>
            </label> 
            <input type="submit" value="Envoyer" class="letter-submit" />
          </form>
        </div>
      </section>
    </section>

        <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
      
        <!-- Offre Reductionnel -->
        <div class="new-letter">
            <a href="deconnection.php" style="margin-left: 10px; background-color: red; padding: 15px; border-radius: 3px; color: #fff;" > Déconnection</a>
        </div>
      </section>
    </section>

  <!-- SERVER BACK -->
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

</body>

</html>
