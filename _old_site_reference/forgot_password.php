<?php
$is_page = 'forgot_password'; // Pour identifier la page (si nécessaire)
SESSION_START();

// Récupérer l'ID de session
$current_session_id = session_id();

# INCLUDE FUNCTION
include('connect_data.php');
include('function.php');
require_once('config_smtp.php'); // Inclure la configuration SMTP
require_once('vendor/autoload.php'); // Inclure PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    if (empty($email)) {
        $message = "Veuillez saisir votre adresse email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Votre adresse email n'est pas valide.";
    } else {
        try {
            $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
            if ($db) {
                // Vérifier si l'email existe dans la base de données
                $stmt = $db->prepare("SELECT id, firstname FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    // Générer un token de réinitialisation de mot de passe
                    $token = bin2hex(random_bytes(32));

                    // Enregistrer le token dans la base de données
                    $stmt = $db->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?");
                    $stmt->execute([$token, $user['id']]);

                    // Envoyer un email à l'utilisateur avec le lien de réinitialisation
                    $resetLink = "reset_password.php?token=" . $token;
                    $subject = "Réinitialisation de votre mot de passe - Épicerie BROU";
                    
                    // Construire le corps de l'e-mail (HTML)
                    $body = '<!DOCTYPE html>
                    <html lang="fr">
                    <head>
                        <meta charset="UTF-8">
                        <title>Réinitialisation de votre mot de passe - Épicerie BROU</title>
                    </head>
                    <body style="font-family: Arial, sans-serif; font-size: 16px; line-height: 1.6; color: #222;">

                        <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4;">
                            <tr>
                                <td align="center">
                                    <table width="600" cellpadding="0" cellspacing="0" style="background-color: #fff; margin: 30px auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                                        <tr>
                                            <td align="center" style="padding: 20px; background-color: #28a745; color: white; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                                <h1 style="font-size: 24px; margin: 0;">Épicerie BROU</h1>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 30px;">
                                                <p>Bonjour ' . htmlspecialchars($user['firstname']) . ',</p>
                                                <p>Vous avez demandé à réinitialiser votre mot de passe pour Épicerie BROU.</p>
                                                <p>Veuillez cliquer sur le bouton ci-dessous pour réinitialiser votre mot de passe :</p>
                                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                    <tr>
                                                        <td align="center" style="padding-top: 20px;">
                                                            <a href="' . $resetLink . '" style="background-color: #28a745; color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">Réinitialiser mon mot de passe</a>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <p style="margin-top: 30px;">Ce lien est valable pendant 1 heure. Si vous n\'avez pas demandé cette réinitialisation, veuillez ignorer cet e-mail.</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 20px; text-align: center; background-color: #f4f4f4; color: #777; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
                                                <p>© ' . date("Y") . ' Épicerie BROU</p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                    </body>
                    </html>';

                    // Utiliser PHPMailer pour envoyer l'e-mail
                    $mail = new PHPMailer(true);

                    try {
                        //Server settings
                        $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
                        $mail->isSMTP();                                            //Send using SMTP
                        $mail->Host       = SMTP_HOST;                     //Set the SMTP server to send through
                        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                        $mail->Username   = SMTP_USERNAME;                     //SMTP username
                        $mail->Password   = SMTP_PASSWORD;                               //SMTP password
                        $mail->SMTPSecure = SMTP_ENCRYPTION;            //Enable implicit TLS encryption
                        $mail->Port       = SMTP_PORT;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                        //Recipients
                        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
                        $mail->addAddress($email, $user['firstname']);     //Add a recipient
                        $mail->addReplyTo(SMTP_REPLYTO_EMAIL, SMTP_REPLYTO_NAME);

                        //Content
                        $mail->isHTML(true);                                  //Set email format to HTML
                        $mail->Subject = $subject;
                        $mail->Body    = $body;
                        $mail->AltBody = strip_tags($body);

                        $mail->send();
                        $message = "Un email de réinitialisation de mot de passe vous a été envoyé. Veuillez suivre les instructions.";

                    } catch (Exception $e) {
                        $message = "Erreur lors de l'envoi de l'email (PHPMailer): " . $mail->ErrorInfo;
                    }

                } else {
                    $message = "Aucun compte n'est associé à cette adresse email.";
                }
            } else {
                $message = "Erreur de connexion à la base de données.";
            }
        } catch (PDOException $e) {
            $message = "Erreur: " . $e->getMessage();
        }
    }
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
    
    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); ?>
    <!-- Votre contenu body commence ici -->

    <!-- Header Section Begin -->
    <?php INCLUDE('header.php'); ?>
    <!-- Header End -->

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h2 class="card-title text-center"><i class="fas fa-key"></i> Mot de passe oublié ?</h2>
                        <p class="text-muted text-center">Entrez votre adresse email pour réinitialiser votre mot de passe.</p>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error_message'])): ?>
                            <div class="alert alert-danger">
                                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Votre adresse email" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Réinitialiser le mot de passe <i class="fas fa-sync"></i></button>
                            <p class="text-center mt-3">
                                Vous vous souvenez de votre mot de passe ? <a href="login.php">Connectez-vous <i class="fas fa-sign-in-alt"></i></a>
                            </p>
                        </form>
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

        <!-- Votre contenu footer -->
    <?php inject_tracking_tags('body_end', $bdd); ?>

</body>
</html>