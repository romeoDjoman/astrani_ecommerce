<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

// --- Configuration ---
$active_page = 'admin_favorites_stats';
$image_base_path = 'img/articles/';
$default_image_url = 'img/default-product.png';

// Vérification de la connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
    header("Location: index.php");
    exit;
}

// --- Récupération des Paramètres de Filtre (et Validation) ---
$start_date = filter_input(INPUT_GET, 'start_date', FILTER_SANITIZE_SPECIAL_CHARS);
$end_date = filter_input(INPUT_GET, 'end_date', FILTER_SANITIZE_SPECIAL_CHARS);
$article_id_filter = filter_input(INPUT_GET, 'article_id', FILTER_VALIDATE_INT);

// --- Construction de la Requête SQL (Dynamique) ---
$sql_base = "SELECT
                f.article_id,
                a.nom AS article_name,
                a.categorie_nom,
                COUNT(f.id) AS favorite_count,
                ap.filename AS image_filename
            FROM favorites f
            JOIN articles a ON f.article_id = a.id
            LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1";
$conditions = [];
$params = [];

// 1. Filtre par Date
if (!empty($start_date) && !empty($end_date)) {
    $conditions[] = "DATE(f.added_at) BETWEEN :start_date AND :end_date";
    $params[':start_date'] = $start_date;
    $params[':end_date'] = $end_date;
} elseif (!empty($start_date)) {
    $conditions[] = "DATE(f.added_at) >= :start_date";
    $params[':start_date'] = $start_date;
} elseif (!empty($end_date)) {
   $conditions[] = "DATE(f.added_at) <= :end_date";
    $params[':end_date'] = $end_date;
}

// 2. Filtre par Article
if ($article_id_filter !== false && $article_id_filter > 0) {
    $conditions[] = "f.article_id = :article_id";
    $params[':article_id'] = $article_id_filter;
}

// 3. Combiner les conditions
$sql_where = '';
if (!empty($conditions)) {
    $sql_where = " WHERE " . implode(" AND ", $conditions);
}

// 4. Ajout du GROUP BY et ORDER BY
$sql_group_order = " GROUP BY f.article_id ORDER BY favorite_count DESC";

$sql_favorites = $sql_base . $sql_where . $sql_group_order;
$stmt_favorites = $db_connection->prepare($sql_favorites);

// Bind params
foreach ($params as $key => $value) {
    $stmt_favorites->bindParam($key, $value, PDO::PARAM_STR);
}

$stmt_favorites->execute();
$favorite_stats = $stmt_favorites->fetchAll(PDO::FETCH_ASSOC);

// --- Calcul des Statistiques Générales ---
$total_favorites = 0;
$distinct_articles = 0;

try {
    $sql_total_favorites = "SELECT COUNT(*) FROM favorites " . $sql_where;
    $stmt_total_favorites = $db_connection->prepare($sql_total_favorites);
    foreach ($params as $key => $value) {
        $stmt_total_favorites->bindParam($key, $value, PDO::PARAM_STR);
    }
    $stmt_total_favorites->execute();
    $total_favorites = (int)$stmt_total_favorites->fetchColumn();

    $sql_distinct_articles = "SELECT COUNT(DISTINCT article_id) FROM favorites" . $sql_where;
    $stmt_distinct_articles = $db_connection->prepare($sql_distinct_articles);
    foreach ($params as $key => $value) {
        $stmt_distinct_articles->bindParam($key, $value, PDO::PARAM_STR);
    }
    $stmt_distinct_articles->execute();
    $distinct_articles = (int)$stmt_distinct_articles->fetchColumn();
} catch (PDOException $e) {
   error_log("Erreur SQL calcul stats gén: " . $e->getMessage());
    // Ne rien faire, on garde les valeurs à 0
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Statistiques des Favoris</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <!-- Liens CSS (ceux de NiceAdmin/Bootstrap 3) -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />

    <!-- Retiré CSS non essentiels pour cette page -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet"> <!-- Vos styles admin perso -->

    <style>
        .form-group { margin-bottom: 15px; }
         .card-body { border-bottom: 1px solid rgba(0, 0, 0, 0.125); }
        .alert a { color: white; text-decoration: underline; }
    </style>
</head>
<body>

    <section id="container" class="">
        <!-- Header & Sidebar -->
        <?php require_once('S_include_header_admin.php'); ?>
        <?php require_once('menu.php'); ?>

        <section id="main-content">
            <section class="wrapper">
                <!-- Titre de la Page -->
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="page-header"><i class="fa fa-heart text-danger"></i> Statistiques des Favoris</h3>
                        <ol class="breadcrumb">
                            <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                            <li class="active">Statistiques Favoris</li>
                        </ol>
                    </div>
                </div>

                <!-- Affichage des Messages de Session -->
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?></div>
                <?php endif; ?>

                <!-- Statistiques Générales -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-white bg-danger mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Nombre Total de Favoris</h5>
                                <p class="card-text"><?php echo number_format($total_favorites); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Nombre d'Articles Différents Favorisés</h5>
                                <p class="card-text"><?php echo number_format($distinct_articles); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                       <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Top 5 des Articles les Plus Favorisés</h5>
                                 <!-- <p class="card-text"><?php // echo number_format($total_distinct); ?></p> -->
                                  <ul>
                                       <li>Bientôt</li>
                                  </ul>
                                      </div>
                         </div>
                    </div>
                  </div>

                <!-- Formulaire de Filtre (Bootstrap) -->
                <div class="row mt-4">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Filtres</h5>
                                <form method="GET" action="admin_favorites_stats.php">
                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <label for="start_date">Date de début :</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date ?? ''); ?>">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="end_date">Date de fin :</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date ?? ''); ?>">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="article_id">Article (ID) :</label>
                                            <input type="number" class="form-control" id="article_id" name="article_id" value="<?php echo htmlspecialchars($article_id_filter ?? ''); ?>" min="1">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Appliquer les Filtres</button>
                                    <a href="admin_favorites_stats.php" class="btn btn-secondary ml-2">Réinitialiser</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau des Résultats Filtrés -->
                <div class="row mt-4">
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading">Résultats</header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Article</th>
                                                <th>Nombre de Favoris</th>
                                                <th>Catégorie</th>
                                                <th>Nom de l'image (Si existante)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($favorite_stats)): ?>
                                                <?php foreach ($favorite_stats as $stat): $image_url = $default_image_url;
                                                    if ($stat['image_filename']) {
                                                        $image_url = $image_base_path . htmlspecialchars($stat['image_filename']);
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($stat['article_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($stat['favorite_count']); ?></td>
                                                        <td><?php echo htmlspecialchars($stat['categorie_nom']); ?></td>
                                                        <td>  <?php if(!empty($stat['image_filename'])){echo "<img  class =\" img-fluid\" src='{$image_url}' height='100' >";}else{ echo "Aucune Image.";} ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">Aucun résultat trouvé.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </section>
        </section>
    </section>

    <!-- JavaScripts -->
    <script src="js/jquery.js"></script> <!-- Assurez-vous que c'est une version compatible BS3 (ex: 1.12.x ou < 3.0) -->
    <script src="js/bootstrap.min.js"></script>
    <!-- nice scroll -->
    <script src="js/jquery.scrollTo.min.js"></script>
    <script src="js/jquery.nicescroll.js" type="text/javascript"></script>
    <!-- Scripts spécifiques NiceAdmin -->
    <script src="js/scripts.js"></script>


</body>
</html>