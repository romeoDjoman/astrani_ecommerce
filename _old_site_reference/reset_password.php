<?php
$is_page = 'reset_password'; // Pour identifier la page (si nécessaire)
SESSION_START();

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

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['token'])) {
    $token = $_GET['token'];

    try {
        $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
        if ($db) {
            // Vérifier si le token est valide et non expiré
            $stmt = $db->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // L'utilisateur est valide, afficher le formulaire de réinitialisation du mot de passe
            } else {
                $message = "Ce lien de réinitialisation de mot de passe n'est pas valide ou a expiré.";
            }
        } else {
            $message = "Erreur de connexion à la base de données.";
        }
    } catch (PDOException $e) {
        $message = "Erreur: " . $e->getMessage();
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['token'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];

    if (empty($password)) {
        $message = "Veuillez saisir votre nouveau mot de passe.";
    } elseif (strlen($password) < 6) {
        $message = "Votre mot de passe doit contenir au moins 6 caractères.";
    } else {
        try {
            $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
            if ($db) {
                // Vérifier si le token est valide et non expiré
                $stmt = $db->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    // Hacher le nouveau mot de passe
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Mettre à jour le mot de passe et supprimer le token
                    $stmt = $db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
                    $stmt->execute([$hashed_password, $user['id']]);

                    $_SESSION['success_message'] = "Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.";
                    header("Location: login.php");
                    exit();
                } else {
                    $message = "Ce lien de réinitialisation de mot de passe n'est pas valide ou a expiré.";
                }
            } else {
                $message = "Erreur de connexion à la base de données.";
            }
        } catch (PDOException $e) {
            $message = "Erreur: " . $e->getMessage();
        }
    }
} else {
    $message = "Accès invalide à cette page.";
}

// Définir les messages flash
if ($message) {
    $_SESSION['error_message'] = $message;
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

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css?vers=1.2" type="text/css">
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

    <!-- Ajouts de tags -->
    <?php INCLUDE('S_include_tags.php'); ?>

    <!-- SUPPRIMER GOOGLE TRANSLATE BANNER -->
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
        .icon-circle-bg.bg-primary i { color: white; }
        .icon-circle-bg.bg-light i { color: #333; }
    </style>
    
</head>
<body>

    <!-- Header Section Begin -->
    <?php INCLUDE('header.php'); ?>
    <!-- Header End -->

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h2 class="card-title text-center"><i class="fas fa-sync"></i> Réinitialiser votre mot de passe</h2>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error_message'])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($user)): ?>
                            <form method="post">
                                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                                <div class="form-group">
                                    <label for="password"><i class="fas fa-lock"></i> Nouveau mot de passe:</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Votre nouveau mot de passe" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Réinitialiser le mot de passe <i class="fas fa-key"></i></button>
                            </form>
                        <?php else: ?>
                            <p class="text-center">Ce lien de réinitialisation de mot de passe n'est pas valide ou a expiré.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section Begin -->
    <?php INCLUDE('footer.php'); ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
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
</body>
</html>