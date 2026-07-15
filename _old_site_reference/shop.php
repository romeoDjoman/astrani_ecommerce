<?php
// Utiliser session_start() au début et require_once pour les includes critiques
session_start();

// Récupérer l'ID de session
$current_session_id = session_id();

require_once('connect_data.php');
require_once('function.php'); // Si nécessaire

// --- Configuration ---
$is_page = 'shop'; // Pour le menu actif
$items_per_page = 12; // Nombre d'articles par page (ajustable)
$image_base_path = 'Astrani-AdminSpace/img/articles/'; // Chemin d'accès aux images (À REVOIR - Sécurité)

// Vérifier la connexion BDD (en supposant l'objet PDO $bdd)
if (!isset($bdd)) {
    // Gérer l'erreur de connexion (afficher un message, logger, etc.)
    die("Erreur de connexion à la base de données.");
}

// --- Gestion des Paramètres GET (Filtres, Recherche, Page) ---
// Utiliser filter_input pour récupérer et valider les paramètres GET
$current_page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$search_term = trim(filter_input(INPUT_GET, 'search', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$category_filter = trim(filter_input(INPUT_GET, 'category', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
$sort_order = filter_input(INPUT_GET, 'sort', FILTER_SANITIZE_SPECIAL_CHARS, ['options' => ['default' => 'newest']]); // default: newest, price_asc, price_desc
$min_price = filter_input(INPUT_GET, 'min_price', FILTER_VALIDATE_FLOAT);
$max_price = filter_input(INPUT_GET, 'max_price', FILTER_VALIDATE_FLOAT);
$on_sale_filter = filter_input(INPUT_GET, 'on_sale', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]); // 1 = seulement en solde

// --- Construction Dynamique et Sécurisée de la Requête SQL ---
$sql_base = "SELECT
                a.id, a.nom, a.prix, a.prix_solde, a.categorie_nom,
                ap.filename as image_filename -- Récupérer le nom de fichier de l'image principale
            FROM articles a
            LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1"; // Jointure pour l'image principale

$conditions = []; // Tableau pour stocker les conditions WHERE
$params = [];     // Tableau pour stocker les paramètres à binder

// Ajouter la condition WHERE de base (article actif, stock > 0 si nécessaire, etc. - Non implémenté ici)
// $conditions[] = "a.is_visible = 1";

// 1. Filtre par Catégorie
if (!empty($category_filter) && $category_filter !== 'all') {
    // Récupérer les sous-catégories de la catégorie sélectionnée
    $subcategory_names = [];
    $sql_subcats = "SELECT sous_categorie FROM sous_categorie WHERE categorie_parente = :category"; // Adapter le nom de la colonne parent
    $stmt_subcats = $bdd->prepare($sql_subcats);
    $stmt_subcats->execute([':category' => $category_filter]);
    $subcategories = $stmt_subcats->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($subcategories)) {
        // Si des sous-catégories existent, utiliser IN
        $subcategory_names = array_merge([$category_filter], $subcategories);
        // Créer des marqueurs de paramètres nommés pour IN (un peu plus complexe, mais fonctionne)
        $placeholders = implode(',', array_map(function($index) { return ':category_' . $index; }, array_keys($subcategory_names)));
        $conditions[] = "a.categorie_nom IN (" . $placeholders . ")";

        // Créer un nouveau tableau de paramètres pour les sous-catégories
        $params_in = [];
        foreach ($subcategory_names as $index => $value) {
            $params_in[":category_" . $index] = $value; // Utiliser des noms de paramètres uniques
        }
        $params = array_merge($params, $params_in);

    } else {
        // Si pas de sous-catégories, afficher uniquement les articles de la catégorie sélectionnée
        $conditions[] = "a.categorie_nom = :category";
        $params[':category'] = $category_filter;
    }
}

// 2. Filtre par Recherche textuelle
if (!empty($search_term)) {
    // Recherche simple dans le nom et la description
    $conditions[] = "(a.nom LIKE :search_term OR a.description LIKE :search_term)";
    $params[':search_term'] = '%' . $search_term . '%';
}

// 3. Filtre par Prix
if ($min_price !== null && $min_price !== false) {
    $conditions[] = "a.prix >= :min_price";
    $params[':min_price'] = $min_price;
}
if ($max_price !== null && $max_price !== false && $max_price > 0) { // Ignorer max_price si 0 ou invalide
    $conditions[] = "a.prix <= :max_price";
    $params[':max_price'] = $max_price;
}
// Valider que min <= max si les deux sont définis
if (($min_price !== null && $min_price !== false) && ($max_price !== null && $max_price !== false && $max_price > 0) && $min_price > $max_price) {
     // Inverser ou ignorer ou afficher une erreur
     // Simple : ignorer le filtre prix dans ce cas ou juste max
     // unset($params[':min_price'], $params[':max_price']);
     // unset($conditions[array_search("a.prix >= :min_price", $conditions)]);
     // unset($conditions[array_search("a.prix <= :max_price", $conditions)]);
     // Optionnel : Mettre un message d'erreur
     // $_SESSION['error_message'] = "La fourchette de prix est invalide.";
}


# 4. Filtre "En Solde"
if ($on_sale_filter === 1) {
    $conditions[] = "a.prix_solde IS NOT NULL AND a.prix_solde > 0";
    // Optionnel : vérifier aussi que prix_solde < prix
    // $conditions[] = "(a.prix_solde IS NOT NULL AND a.prix_solde > 0 AND a.prix_solde < a.prix)";
}

// Construction de la clause WHERE
$sql_where = '';
if (!empty($conditions)) {
    $sql_where = " WHERE " . implode(" AND ", $conditions);
}

// --- Comptage Total pour Pagination ---
$sql_count = "SELECT COUNT(DISTINCT a.id) FROM articles a" . $sql_where;
$stmt_count = $bdd->prepare($sql_count);
$stmt_count->execute($params); // Utiliser les mêmes paramètres que pour la recherche
$total_items = $stmt_count->fetchColumn();
$total_pages = ceil($total_items / $items_per_page);

// Ajuster la page actuelle si elle dépasse le nombre total de pages
if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
} elseif ($current_page < 1) {
    $current_page = 1;
}

// Calcul de l'offset pour la requête principale
$offset = ($current_page - 1) * $items_per_page;

// --- Construction de la Clause ORDER BY ---
$sql_order_by = " ORDER BY ";
switch ($sort_order) {
    case 'price_asc':
        // Prendre en compte le prix soldé s'il existe
        $sql_order_by .= "CASE WHEN a.prix_solde IS NOT NULL AND a.prix_solde > 0 THEN a.prix_solde ELSE a.prix END ASC, a.id DESC";
        break;
    case 'price_desc':
        $sql_order_by .= "CASE WHEN a.prix_solde IS NOT NULL AND a.prix_solde > 0 THEN a.prix_solde ELSE a.prix END DESC, a.id DESC";
        break;
    case 'name_asc':
        $sql_order_by .= "a.nom ASC, a.id DESC";
        break;
    case 'name_desc':
        $sql_order_by .= "a.nom DESC, a.id DESC";
        break;
    case 'newest':
    default:
        $sql_order_by .= "a.date_ajout DESC, a.id DESC"; // Ordre par défaut
        break;
}

// --- Requête Principale pour récupérer les articles de la page ---
$sql_data = $sql_base . $sql_where . " GROUP BY a.id" . $sql_order_by . " LIMIT :limit OFFSET :offset"; // Ajout GROUP BY a.id à cause du JOIN
$stmt_data = $bdd->prepare($sql_data);

// Binder les paramètres (y compris LIMIT et OFFSET)
// Fusionner les paramètres de condition avec ceux de pagination
$params_data = array_merge($params, [
    ':limit' => $items_per_page,
    ':offset' => $offset
]);

// Spécifier le type pour LIMIT et OFFSET (important pour certains SGBD/drivers)
$stmt_data->bindValue(':limit', $params_data[':limit'], PDO::PARAM_INT);
$stmt_data->bindValue(':offset', $params_data[':offset'], PDO::PARAM_INT);

// Binding des paramètres (utilisation correcte)

foreach ($params as $key => $value) {
    $stmt_data->bindValue($key, $value);
}


$stmt_data->execute();
$articles_results = $stmt_data->fetchAll(PDO::FETCH_ASSOC);


// --- Récupérer les catégories pour le filtre ---
$categories_for_filter = [];
try {
    $stmt_cats = $bdd->query("SELECT categorie FROM categorie ORDER BY categorie ASC"); // Adapter si vous avez une colonne nom et une colonne 'slug' ou 'key'
    $categories_for_filter = $stmt_cats->fetchAll(PDO::FETCH_COLUMN); // Récupère seulement la première colonne
} catch (PDOException $e) {
    error_log("Erreur récupération catégories filtre: " . $e->getMessage());
}

// --- Fonction pour générer les liens de pagination Bootstrap ---
function generatePaginationLinks($currentPage, $totalPages, $baseUrl, $queryParams) {
    if ($totalPages <= 1) {
        return ''; // Pas de pagination si 1 page ou moins
    }

    $html = '<ul class="pagination">';
    $window = 2; // Nombre de liens à afficher autour de la page actuelle

    // Bouton Précédent
    if ($currentPage > 1) {
        $queryParams['page'] = $currentPage - 1;
        $html .= '<li><a href="' . $baseUrl . '?' . http_build_query($queryParams) . '" aria-label="Précédent"><span aria-hidden="true">«</span></a></li>';
    } else {
        $html .= '<li class="disabled"><span aria-label="Précédent"><span aria-hidden="true">«</span></span></li>';
    }

    // Liens numériques
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == 1 || $i == $totalPages || ($i >= $currentPage - $window && $i <= $currentPage + $window)) {
            // Afficher le lien
            $queryParams['page'] = $i;
             if ($i == $currentPage) {
                  $html .= '<li class="active"><span>' . $i . '</span></li>';
             } else {
                  $html .= '<li><a href="' . $baseUrl . '?' . http_build_query($queryParams) . '">' . $i . '</a></li>';
             }
        } elseif (($i == $currentPage - $window - 1) || ($i == $currentPage + $window + 1)) {
            // Afficher les "..."
             $html .= '<li class="disabled"><span>...</span></li>';
        }
    }


    // Bouton Suivant
    if ($currentPage < $totalPages) {
        $queryParams['page'] = $currentPage + 1;
        $html .= '<li><a href="' . $baseUrl . '?' . http_build_query($queryParams) . '" aria-label="Suivant"><span aria-hidden="true">»</span></a></li>';
    } else {
        $html .= '<li class="disabled"><span aria-label="Suivant"><span aria-hidden="true">»</span></span></li>';
    }

    $html .= '</ul>';
    return $html;
}

// Préparer les query params actuels pour les liens de pagination/filtre (sans 'page')
$current_query_params = $_GET; // Copier tous les params GET actuels
unset($current_query_params['page']); // Retirer le param 'page'

?>
<!DOCTYPE html>
<html lang="fr"> <!-- Utiliser 'fr' -->

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Astrani - Vente de vêtements et accessoires de la marque."> <!-- Adapter -->
    <meta name="keywords" content="Astrani, vêtements, mode, abaya, hijab, accessoires"> <!-- Adapter -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Boutique - Astrani</title> <!-- Adapter -->
    <link rel="icon" href="img/favicon.ico" type="image/png">
    <link rel="apple-touch-icon" href="img/favicon.ico" type="image/png"> <!-- Si besoin -->

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">

    <!-- Css Styles (Garder ceux nécessaires) -->
    <!-- <link rel="stylesheet" href="css/bootstrap.min.css?vers=1.3" type="text/css"> -->
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" >

    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">

    <!-- <link rel="stylesheet" href="css/themify-icons.css" type="text/css"> -->
    <!-- <link rel="stylesheet" href="css/elegant-icons.css" type="text/css"> -->
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css"> <!-- Si utilisé ailleurs -->
    <!-- <link rel="stylesheet" href="css/nice-select.css" type="text/css"> --> <!-- Remplacé par select Bootstrap -->
    <!-- <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css"> --> <!-- Slider prix remplacé -->
    <link rel="stylesheet" href="css/slicknav.min.css?vers=1.3" type="text/css"> <!-- Si utilisé pour menu mobile -->
    <link rel="stylesheet" href="css/style.css?vers=1.3" type="text/css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>  <!--  OU une autre version de jQuery -->
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">

    <!-- Styles additionnels -->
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
        .filter-widget .list-group-item { padding: 8px 15px; border-radius: 0; border: none; background-color: transparent; color: #6c757d !important; }
        .filter-widget .list-group-item.active,
        .filter-widget .list-group-item.active:focus,
        .filter-widget .list-group-item.active:hover { background-color: #D4AF37 !important; border-color: #D4AF37 !important; color: #fff !important; }
        .filter-widget .list-group-item a { color: inherit; text-decoration: none; display: block; }
        .filter-widget .list-group-item a:hover { color: #D4AF37; }
        .pagination>li>a, .pagination>li>span { color: #D4AF37; }
        .pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover { background-color: #D4AF37; border-color: #D4AF37; }
        .product-item .pi-pic img { /* Assurer taille image cohérente */
             width: 100%;
             height: 300px; /* Ajuster selon besoin */
             object-fit: cover; /* Recadre l'image sans la déformer */
        }
        .bg-black {
            background-color: #000; /* Assurer que le fond est noir */
        }
        .bg-green {
            background-color: #28a745 !important; /* Couleur verte pour les boutons */
        }

        /* Styles pour les accordéons de filtre */
        .filter-widget h4[data-toggle="collapse"] {
            cursor: pointer;
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            margin-bottom: 0;
        }

        .filter-widget .collapse {
            padding: 10px 15px;
        }
    </style>

    <!-- Ajouts de tags -->
    <?php inject_tracking_tags('head', $bdd); // Passer l'objet connexion ?>
</head>
<body>
    <?php inject_tracking_tags('body_start', $bdd); // Passer l'objet connexion ?>

    <!-- Header Section Begin -->
    <?php require_once('header.php'); ?>
    <!-- Header End -->


    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more"> <!-- Classe product-more pour style si nécessaire -->
                        <a href="index.php"><i class="fa fa-home"></i> Accueil</a>
                        <span>Boutique<?php echo (!empty($category_filter) && $category_filter !== 'all') ? ' - ' . htmlspecialchars(ucfirst(str_replace('-', ' ', $category_filter))) : ''; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Product Shop Section Begin -->
    <section class="product-shop spad">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filtres -->
                <div class="col-lg-3 col-md-4 col-sm-5">
                    <div class="filter-widget">
                        <h4 class="fw-title">Filtres</h4>

                        <form method="GET" action="shop.php" id="filterForm">
                            <!-- Filtre Recherche (peut être dans le header aussi) -->
                            <div class="fw-search mb-3">
                                <label for="searchInput" class="sr-only">Rechercher</label>
                                <input type="search" class="form-control" name="search" id="searchInput" placeholder="Rechercher des articles..." value="<?php echo htmlspecialchars($search_term); ?>">
                            </div>

                            <!-- Filtre Catégories (Accordéon) -->
                            <div class="filter-widget mt-4">
                                <h4 class="fw-title" data-toggle="collapse" data-target="#categoriesCollapse" aria-expanded="<?php echo (empty($category_filter) || $category_filter === 'all') ? 'true' : 'false'; ?>" aria-controls="categoriesCollapse" style="cursor: pointer;">
                                    Catégories
                                    <i class="fa fa-chevron-down float-right"></i>
                                </h4>
                                <div class="collapse <?php echo (empty($category_filter) || $category_filter === 'all') ? 'show' : ''; ?>" id="categoriesCollapse">
                                    <div class="list-group">
                                        <a href="shop.php?<?php echo http_build_query(array_merge($current_query_params, ['category' => 'all'])); ?>" class="list-group-item <?php echo (empty($category_filter) || $category_filter === 'all') ? 'active' : ''; ?>">» Toutes les catégories</a>
                                        <?php foreach ($categories_for_filter as $cat):
                                            // Nettoyage nom pour affichage (adapter si besoin)
                                            $cat_display = ucfirst(str_replace('-', ' ', str_replace('all-', '', $cat)));
                                            // Construire l'URL pour ce lien de catégorie
                                            $cat_link_params = array_merge($current_query_params, ['category' => $cat]);
                                            unset($cat_link_params['page']); // Revenir à la page 1 si on change de catégorie
                                        ?>
                                            <a href="shop.php?<?php echo http_build_query($cat_link_params); ?>"
                                               class="list-group-item <?php echo ($category_filter === $cat) ? 'active' : ''; ?>">
                                               » <?php echo htmlspecialchars($cat_display); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Filtre Prix (Accordéon) -->
                            <div class="filter-widget mt-4">
                                <h4 class="fw-title" data-toggle="collapse" data-target="#priceCollapse" aria-expanded="false" aria-controls="priceCollapse" style="cursor: pointer;">
                                    Prix (Currency)
                                    <i class="fa fa-chevron-down float-right"></i>
                                </h4>
                                <div class="collapse" id="priceCollapse">
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <label for="min_price" class="sr-only">Min</label>
                                            <input type="number" class="form-control" name="min_price" id="min_price" placeholder="Min" step="0.01" min="0" value="<?php echo htmlspecialchars($min_price ?? ''); ?>">
                                        </div>
                                        <div class="col-xs-6">
                                            <label for="max_price" class="sr-only">Max</label>
                                            <input type="number" class="form-control" name="max_price" id="max_price" placeholder="Max" step="0.01" min="0" value="<?php echo htmlspecialchars($max_price ?? ''); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Filtre En Solde (Accordéon) -->
                            <div class="filter-widget mt-4">
                                <h4 class="fw-title" data-toggle="collapse" data-target="#onSaleCollapse" aria-expanded="false" aria-controls="onSaleCollapse" style="cursor: pointer;">
                                    Promotions
                                    <i class="fa fa-chevron-down float-right"></i>
                                </h4>
                                <div class="collapse" id="onSaleCollapse">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="on_sale" value="1" id="onSaleCheckbox" <?php echo ($on_sale_filter === 1) ? 'checked' : ''; ?>> Afficher uniquement les articles en solde
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden inputs pour garder les autres filtres -->
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                            <?php if (!empty($category_filter)): ?> <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>"> <?php endif; ?>
                            <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort_order); ?>">
                            <input type="hidden" name="min_price" value="<?php echo htmlspecialchars($min_price ?? ''); ?>">
                            <input type="hidden" name="max_price" value="<?php echo htmlspecialchars($max_price ?? ''); ?>">

                            <button type="submit" class="btn btn-primary btn-block mt-4">Appliquer Filtres</button>
                            <!-- Lien pour réinitialiser -->
                            <a href="shop.php" class="btn btn-default btn-block mt-2">Réinitialiser Tout</a>
                        </form>
                    </div>
                </div>

                <!-- Grille Produits -->
                <div class="col-lg-9 col-md-8 col-sm-7">
                    <div class="product-show-option">
                        <div class="row">
                            <div class="col-lg-7 col-md-7">
                                <!-- Sélecteur de Tri -->
                                <form method="GET" action="shop.php" id="sortForm" class="form-inline">
                                    <div class="form-group select-option">
                                        <label for="sortOptions">Trier par :</label>
                                        <select class="form-control" id="sortOptions" name="sort" onchange="document.getElementById('sortForm').submit();">
                                            <option value="newest" <?php echo ($sort_order === 'newest') ? 'selected' : ''; ?>>Nouveautés</option>
                                            <option value="price_asc" <?php echo ($sort_order === 'price_asc') ? 'selected' : ''; ?>>Prix Croissant</option>
                                            <option value="price_desc" <?php echo ($sort_order === 'price_desc') ? 'selected' : ''; ?>>Prix Décroissant</option>
                                             <option value="name_asc" <?php echo ($sort_order === 'name_asc') ? 'selected' : ''; ?>>Nom A-Z</option>
                                             <option value="name_desc" <?php echo ($sort_order === 'name_desc') ? 'selected' : ''; ?>>Nom Z-A</option>
                                        </select>
                                        <!-- Hidden inputs pour conserver les filtres courants lors du tri -->
                                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                        <?php if (!empty($category_filter)): ?> <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>"> <?php endif; ?>
                                        <input type="hidden" name="min_price" value="<?php echo htmlspecialchars($min_price ?? ''); ?>">
                                        <input type="hidden" name="max_price" value="<?php echo htmlspecialchars($max_price ?? ''); ?>">
                                        <?php if ($on_sale_filter === 1): ?> <input type="hidden" name="on_sale" value="1"> <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                            <div class="col-lg-5 col-md-5 text-right">
                                <p>Affichage de <?php echo count($articles_results); ?> sur <?php echo $total_items; ?> résultats</p>
                            </div>
                        </div>
                    </div>
                    <div class="product-list">
                        <div class="row">
                            <?php if (!empty($articles_results)): ?>
                                <?php foreach ($articles_results as $article):
                                    // Construire URL image principale
                                    $image_url = $image_base_path . ($article['image_filename'] ? htmlspecialchars($article['image_filename']) : 'default-product.png'); // Image par défaut si pas d'image jointe
                                    // Vérifier existence fichier (optionnel)
                                    // if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($image_url, '/'))) { $image_url = $image_base_path . 'default-product.png'; }

                                    // Logique Prix (prendre solde si disponible)
                                    $display_price = $article['prix'];
                                    $original_price = null;
                                    if ($article['prix_solde'] !== null && $article['prix_solde'] > 0 && $article['prix_solde'] < $article['prix']) {
                                        $display_price = $article['prix_solde'];
                                        $original_price = $article['prix'];
                                    }
                                    // TODO: Appliquer la fonction currency si elle existe

                                    // Récupérer les infos nécessaires
                                    $article_id = $article['id']; // Sécuriser l'ID article
                                    $session_id = session_id();
                                    $pseudo = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : session_id(); //Utiliser l'identifiant connecter ou la session des users

                                    // Vérifier si l'article est déjà en favori (optimisé avec un fetchColumn)
                                    $is_favorite = false;
                                    $sql_check_fav = "SELECT 1 FROM favorites WHERE article_id = :article_id AND session_id = :session_id";
                                    $stmt_check_fav = $bdd->prepare($sql_check_fav);
                                    $stmt_check_fav->bindParam(':article_id', $article_id, PDO::PARAM_INT);
                                    $stmt_check_fav->bindParam(':session_id', $session_id, PDO::PARAM_STR);
                                    $stmt_check_fav->execute();
                                    $is_favorite = (bool)$stmt_check_fav->fetchColumn(); // true si favori, false sinon

                                    
                                ?>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="product-item">
                                        <div class="pi-pic">
                                            <a href="product.php?product=<?php echo $article['id']; ?>">
                                                <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($article['nom']); ?>">
                                            </a>
                                            <?php 
                                            // Récupérer la bannière de l'article
                                            $stmt_banner = $bdd->prepare("SELECT banner_text, banner_type FROM article_banners WHERE article_id = ?");
                                            $stmt_banner->execute([$article_id]);
                                            $product_art['banner'] = $stmt_banner->fetch(PDO::FETCH_ASSOC);

                                            if (!empty($product_art['banner'])): ?>
                                                <div class="sale sale_label sale_<?php echo htmlspecialchars($product_art['banner']['banner_type']); ?>">
                                                    <?php echo htmlspecialchars($product_art['banner']['banner_text']); ?>
                                                </div>
                                            <?php elseif ($original_price !== null): ?>
                                                <div class="sale pp-sale">Solde</div>
                                            <?php endif; ?>
                                            <div class="icon">
                                                <a href=""
                                                class="toggle-favorite"
                                                data-article-id="<?php echo htmlspecialchars($article['id']); ?>"  
                                                data-session_id= "<?php echo htmlspecialchars(session_id()); ?>" > <!-- <-- ID de la session  -->
                                                    <!-- Classe et titre changent selon si favori ou non -->
                                                    <i class="fa <?php echo $is_favorite ? 'fa-heart' : 'fa-heart-o'; ?>" title="<?php echo $is_favorite ? 'Retirer des favoris' : 'Ajouter aux favoris'; ?>"></i>
                                                </a>
                                            </div>
                                            <ul>
                                                <!-- <li class="w-icon active"><a href="#"><i class="icon_bag_alt"></i></a></li> -->
                                                <li class="quick-view"><a href="product.php?product=<?php echo $article['id']; ?>">+ Voir Détails</a></li>
                                                <!-- <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li> -->
                                            </ul>
                                        </div>
                                        <div class="pi-text">
                                            <div class="catagory-name"><?php echo htmlspecialchars(ucfirst(str_replace('-', ' ', $article['categorie_nom']))); ?></div>
                                            <a href="product.php?product=<?php echo $article['id']; ?>">
                                                <h5>« <?php echo htmlspecialchars($article['nom']); ?> »</h5>
                                            </a>
                                            <div class="product-price">
                                                <?php
                                                    // Prix de base (supposons qu'il est toujours en XOF)
                                                    $base_price_xof = $article['prix'];
                                                    $base_sale_price_xof = $article['prix_solde'];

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
                                            <div>
                                                <a href="product.php?product=<?php echo $article['id']; ?>" class="btn bg-black text-white rounded-0 border border-white m-2" > Ajouter Au Panier</a>
                                                <a 
                                                    href="https://wa.me/<?PHP 
                                                    echo$WhatsappNumber = getFirstNumberAndRemovePlus($_SESSION['ASTRANI-contact']); ?>?text=<?php echo urlencode('Bonjour, je souhaite personnaliser l\'article : ' . $article['nom']); ?>" 
                                                    target="_blank"
                                                    class="btn bg-green text-white rounded-0 border border-white m-2"
                                                > 
                                                    Personnaliser Whatsapp
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-lg-12">
                                    <div class="alert alert-warning text-center">
                                        Aucun article ne correspond à vos critères de recherche.
                                        <a href="shop.php" class="alert-link">Réinitialiser les filtres</a>.
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div><!-- /.row (product list) -->
                    </div><!-- /.product-list -->

                    <!-- Pagination -->
                    <div class="loading-more">
                       <?php echo generatePaginationLinks($current_page, $total_pages, 'shop.php', $current_query_params); ?>
                    </div>

                </div> <!-- /.col-lg-9 -->
            </div> <!-- /.row (main content) -->
        </div> <!-- /.container -->
    </section>
    <!-- Product Shop Section End -->

    <!-- WhatsApp Button -->
    <a href="https://wa.me/<?PHP echo$WhatsappNumber = getFirstNumberAndRemovePlus($_SESSION['ASTRANI-contact']); ?>" class="whatsapp_link"><i class="fab fa-whatsapp" style="color: #fff; font-weight: bold;" ></i></a>

    <!-- SERVER BACK -->
    <?php // INCLUDE('S_server_back.php'); // S'assurer que c'est nécessaire ?>

    <!-- Footer Section Begin -->
    <?php require_once('footer.php'); ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
     <!-- 2. Popper.js SECOND (Required by Bootstrap dropdowns/tooltips/popovers) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery-ui.min.js"></script> <!-- Plus nécessaire pour le slider prix -->
    <!-- <script src="js/jquery.countdown.min.js"></script> -->
    <!-- <script src="js/jquery.nice-select.min.js"></script> --> <!-- Remplacé par select Bootstrap -->
    <!-- <script src="js/jquery.zoom.min.js"></script> -->
    <!-- <script src="js/jquery.dd.min.js"></script> -->
    <script src="js/jquery.slicknav.js"></script> <!-- Si utilisé -->
    <script src="js/owl.carousel.min.js"></script> <!-- Si utilisé -->
    <script src="js/main.js"></script> <!-- Votre script principal -->

    <script>
        // Optionnel: soumettre le formulaire de filtre si la checkbox "en solde" change
        $(document).ready(function() {
            $('#onSaleCheckbox').on('change', function() {
                $('#filterForm').submit();
            });

            // Animation de la flèche dans les accordéons
            $('.filter-widget h4[data-toggle="collapse"]').on('click', function() {
                $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Gestion des cliques sur le bouton favoris
            $('.toggle-favorite').click(function(e) {
            e.preventDefault();  // Prevent link from following its href

            var heart = $(this); //L'icon
            var test = heart.children()[0]
                const iconeClass = heart.children()[0];
                const articleId = heart.data('article-id'); //Récupération de la value
                const sessionId = heart.data('session-id');

                $.ajax({
                    url: 'add_remove_favorite.php', //Le lien
                    method: 'POST',
                    data: {
                        article_id: articleId,
                    },
                    dataType: 'json',
                    success: function(response) {
                    console.log("Réponse AJAX :", response); // Débogage

                    if (response.success) {
                        // Action réussie: on met à jour l'icône
                        var $icon = heart.find('i');
                        if (response.action === 'added') {
                            // L'article a été ajouté : on change l'icône en cœur plein
                            $icon.removeClass('fa-heart-o').addClass('fa-heart'); // Changer pour coeur plein
                            heart.attr('title', "Retirer des favoris"); // Changer l'attribut title
                        } else {
                            // L'article a été retiré : on change l'icône en coeur vide
                            $icon.removeClass('fa-heart').addClass('fa-heart-o'); // Changer pour coeur vide
                            heart.attr('title', "Ajouter aux favoris"); // Changer l'attribut title
                        }
                        // *** NOUVELLE PARTIE : Mettre à jour le compteur dans le header ***
                        if (typeof response.new_favorite_count !== 'undefined') {
                            $('#favorite-count-badge').text(response.new_favorite_count); // Met à jour le texte du span
                        }

                    } else {
                        // En cas d'erreur, afficher un message d'erreur
                        alert("Erreur: " + (response.message || "Impossible de modifier les favoris."));
                        console.error("Erreur AJAX: ", response); // Log pour le débogage
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Erreur AJAX: ", status, error);
                    alert("Erreur de communication avec le serveur. Veuillez réessayer.");
                    // console.error(xhr.responseText); // Afficher le texte de la réponse en cas d'erreur
                }
            });
            });
        });
    </script>

    <?php inject_tracking_tags('body_end', $bdd); // Passer l'objet connexion ?>
</body>
</html>