<?php
$is_page = 'static_page'; // Pour identifier la page (si nécessaire)
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

require_once('connect_data.php'); // Inclure la connexion à la base de données
require_once('function.php');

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
// --- Configuration ---
// --- Récupération et Validation de la clé de la page ---
$page_key = isset($_GET['page']) ? trim(htmlspecialchars($_GET['page'])) : '';

if (empty($page_key)) {
    // Redirection ou affichage d'une page d'erreur si la clé est manquante
    header("HTTP/1.0 404 Not Found");
    die("Page non trouvée (clé manquante).");
}

// --- Récupération du contenu de la page ---
$page_data = null;
$error_db = '';

try {
    $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db_connection) {
        $sql = "SELECT title, content FROM static_pages WHERE page_key = :page_key AND is_active = 1 LIMIT 1";
        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':page_key', $page_key, PDO::PARAM_STR);
        $stmt->execute();
        $page_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error_db = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    error_log("Erreur BDD page statique: " . $e->getMessage());
    $error_db = "Une erreur est survenue lors du chargement de la page.";
}
// --- Préparation des données pour l'affichage ---
$page_title = $page_data ? htmlspecialchars($page_data['title']) : "Page non trouvée";
$page_content = $page_data ? $page_data['content'] : "<p>La page demandée n'existe pas ou n'est pas active.</p>";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Astrani</title>
    <meta content="<?PHP echo$_SESSION['description']; ?>" name="description">
    <meta name="keywords" content="<?PHP echo$_SESSION['keywords']; ?>">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="icon" href="img/favicon.ico" type="image/png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom Styles -->
    <style>
        @font-face {
            font-family: 'TAN Mon Chéri';
            src: url("../fonts/DFVN_TAN_MON_CHERI.otf");
            src: url("../fonts/DFVN_TAN_MON_CHERI.otf") format("opentype"),
                url("../fonts/DFVN_TAN_MON_CHERI.ttf") format("truetype");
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
        /* General Styles */
        .page-title {
            font-size: 2rem;
            color: #28a745; /* Green Épicerie BROU */
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .page-content {
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .page-content p {
            margin-bottom: 1rem;
        }
        /* Container  */
        .container {
            max-width: 960px; /* Largeur maximale */
        }
    </style>
</head>
<body>

    <!-- Header Section Begin -->
    <?php require_once('header.php'); ?>
    <!-- Header End -->

    <main class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title"><?php echo $page_title; ?></h1>
                <div class="page-content">
                    <?php echo nl2br($page_content); ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section Begin -->
    <?php require_once('footer.php'); ?>
    <!-- Footer Section End -->

    <!-- JavaScript (Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>