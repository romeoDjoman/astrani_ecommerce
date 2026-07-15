<?php
$is_page = 'login';
SESSION_START();

include('connect_data.php');
include('function.php');

// Récupérer l'ID de session
$current_session_id = session_id();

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

// Gérer le consentement aux cookies (comme avant, mais légèrement modifié)
$cookies_accepted = isset($_COOKIE['cookies_accepted']) && $_COOKIE['cookies_accepted'] == 'true';
$show_cookie_popup = !$cookies_accepted && (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest');

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']) ? true : false; // Vérifier si la case "Se souvenir de moi" est cochée

    if (empty($email) || empty($password)) {
        $message = "Veuillez saisir votre email et votre mot de passe.";
    } else {
        try {
            $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
            if ($db) {
                // Récupérer l'utilisateur par email
                $stmt = $db->prepare("SELECT id, password, firstname, email FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['password'])) {
                    // Connexion réussie

                    // 1. Définir les informations de session (comme avant)
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nom'] = $user['firstname'];

                    // 2. Gérer le cookie "Souvenir de moi" (si la case est cochée)
                    if ($remember_me) {
                        // Créer un jeton unique (pour plus de sécurité)
                        $token = bin2hex(random_bytes(32)); // 32 octets = 64 caractères hexadécimaux

                        // Enregistrer le jeton dans la base de données (associé à l'utilisateur)
                        $stmt = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                        $stmt->execute([$token, $user['id']]);

                        // Définir le cookie "remember_me"
                        setcookie('remember_me', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 jours
                    }

                    $_SESSION['success_message'] = "Connexion réussie ! Bienvenue chez Astrani.";
                    header("Location: UserSpace/dashboard.php");
                    exit();
                } else {
                    $message = "Adresse email ou mot de passe incorrect.";
                }
            } else {
                $message = "Erreur de connexion à la base de données.";
            }
        } catch (PDOException $e) {
            $message = "Erreur: " . $e->getMessage();
        }
    }
}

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

// Définir les messages flash
if ($message) {
    $_SESSION['error_message'] = $message;
}
?>
<!DOCTYPE html>
<html lang="zxx" xmlns="https://www.w3.org/1999/xhtml">
<head>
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
    <!-- Exemple pour Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >
    <!-- Google Web Fonts -->   
    <link rel="stylesheet" href="css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.theme.default.css" type="text/css">
    <link rel="stylesheet" href="css/style.css?v=voile" type="text/css">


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

        a{
            color: #D4AF37 !important;
            text-decoration: none !important;
            background-color: transparent !important;
        } 

        .btn-primary {
            color: #000 !important;
            background-color: #D4AF37 !important;
            border-color: #D4AF37 !important;
            border-radius: 0 !important;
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
        .icon-circle-bg.bg-primary i { color: white; }
        .icon-circle-bg.bg-light i { color: #333; }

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
            bottom: 0; /* Faire apparaître le popup du bas */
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
    <?php inject_tracking_tags('head', $bdd); ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); ?>

    <!-- Header -->
    <?php include('header.php'); ?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h2 class="card-title text-center"><i class="fas fa-carrot"></i> Connectez-vous à Astrani Group</h2>
                        <p class="text-muted text-center">Retrouvez vos produits préférés en quelques clics !</p>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error_message'])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION['error_message'];
                                unset($_SESSION['error_message']); ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Votre adresse email" required>
                            </div>
                            <div class="form-group">
                                <label for="password"><i class="fas fa-lock"></i> Mot de passe:</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Votre mot de passe" required>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="true" id="remember_me" name="remember_me">
                                <label class="form-check-label" for="remember_me">
                                    Se souvenir de moi
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Se connecter <i class="fas fa-sign-in-alt"></i></button>
                            <p class="text-center mt-3">
                                Pas encore de compte ? <a href="register.php">Inscrivez-vous <i class="fas fa-user-plus"></i></a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <!-- Cookie Popup -->
    <div id="cookie-popup">
        <p>Ce site utilise des cookies pour vous offrir la meilleure expérience possible. En continuant à naviguer, vous acceptez l'utilisation de cookies.</p>
        <button id="cookie-accept">Accepter</button>
    </div>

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
    <?php inject_tracking_tags('body_end', $bdd); ?>
</body>
</html>