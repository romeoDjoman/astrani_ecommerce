<?php
// Utilisez session_start() (pas SESSION_START())
session_start();

// Initialisation des messages (meilleure pratique)
$success_msg = '';
$error_msg = '';
$warning_msg = '';

// Affichage et suppression des messages flash (plus propre)
if (isset($_SESSION['success_message'])) {
    $success_msg = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_msg = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
if (isset($_SESSION['warning_message'])) {
    $warning_msg = $_SESSION['warning_message'];
    unset($_SESSION['warning_message']);
}

// --- Connexion BDD et Vérification d'accès ---
// Utilisez require_once pour les fichiers critiques
// Cela garantit qu'ils sont inclus une seule fois et arrête le script en cas d'erreur.
try {
    require_once('../connect_data.php'); // Connexion à la BDD
    require_once('S_include_acces.php'); // Vérification des droits d'accès (admin)
} catch (Exception $e) {
    // Gestion des erreurs d'inclusion
    error_log("Erreur d'inclusion d'un fichier requis : " . $e->getMessage());
    $error_msg = "Erreur critique : Impossible de charger les fichiers nécessaires.";
    //  En production, vous pourriez rediriger vers une page d'erreur ou afficher un message plus général
    //  exit; // Arrêter l'exécution du script si les fichiers essentiels manquent
}

// Variable pour la page active du menu (plus clair)
$active_page = 'ajouter_article_page'; //  Nom plus explicite

// --- Récupération des articles ---
$articles = []; // Toujours initialiser le tableau
$error_db = '';
$image_base_path = 'img/articles/';
$default_image_url = 'img/default-product.png';

try {
    // Vérifiez que $pdo ou $bdd est défini (approche plus robuste)
    $db_connection = $pdo ?? $bdd ?? null; // Utilisez l'opérateur ?? (null coalescing)
    //  pour une vérification concise

    if ($db_connection) {
        // Requête SQL avec LEFT JOIN et gestion des alias
        $sql = "SELECT
                    a.id,
                    a.nom,
                    a.marque,  -- Bien que supprimé de l'affichage, on le garde dans la requête au cas où
                    a.categorie_nom,
                    a.prix,
                    a.stock,
                    ap.filename AS image_filename
                FROM articles a
                LEFT JOIN articles_pictures ap ON a.id = ap.article_id AND ap.sort_order = 1 -- Jointure sur l'image principale
                ORDER BY a.date_ajout DESC"; // Tri par date d'ajout

        // Utilisez prepare/execute (plus sûr pour éviter les injections SQL)
        $stmt = $db_connection->prepare($sql);
        $stmt->execute();
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC); // Utilisez FETCH_ASSOC

    } else {
        $error_db = "Erreur : Impossible de se connecter à la base de données.";
    }
} catch (PDOException $e) { // Capturez les erreurs PDO spécifiques
    error_log("Erreur SQL lors de la récupération des articles: " . $e->getMessage());
    $error_db = "Erreur lors de la récupération des articles.";
    $articles = []; // Assurez-vous d'avoir un tableau vide en cas d'erreur
}

// --- Fonctions pour récupérer les données des selects (réutilisables) ---

/**
 * Récupère les options HTML pour le select des catégories.
 * @param PDO|null $db_connection Connexion à la base de données.
 * @return string Options HTML du select.
 */
function fetchCategoriesOptions(?PDO $db_connection): string
{
    $options_html = '<option value="">*Sélectionner une catégorie ou sous-catégorie</option>';
    if (!$db_connection) {
        return $options_html . '<option value="" disabled>Erreur de connexion</option>';
    }

    try {
        // Récupérer les catégories principales
        $stmt = $db_connection->prepare('SELECT categorie FROM categorie ORDER BY categorie ASC');
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($categories as $categorie) {
            $options_html .= '<option value="' . htmlspecialchars($categorie) . '">' . htmlspecialchars($categorie) . '</option>';

            // Récupérer les sous-catégories pour chaque catégorie
            $stmt_sous = $db_connection->prepare('SELECT sous_categorie FROM sous_categorie WHERE categorie_parente = :parent ORDER BY sous_categorie ASC');
            $stmt_sous->bindParam(':parent', $categorie, PDO::PARAM_STR);
            $stmt_sous->execute();
            $sous_categories = $stmt_sous->fetchAll(PDO::FETCH_COLUMN);

            foreach ($sous_categories as $sous_categorie) {
                // Ajoute un préfixe ou une indentation pour les sous-catégories
                $options_html .= '<option value="' . htmlspecialchars($sous_categorie) . '">&nbsp;&nbsp;↳ ' . htmlspecialchars($sous_categorie) . '</option>';
            }
        }
    } catch (PDOException $e) {
        error_log("Erreur SQL lors de la récupération des catégories: " . $e->getMessage());
        $options_html .= '<option value="" disabled>Erreur chargement catégories</option>';
    }

    return $options_html;
}

/**
 * Récupère les options HTML pour le select des catégories parentes.
 * @param PDO|null $db_connection Connexion à la base de données.
 * @return string Options HTML du select.
 */
function fetchParentCategoriesOptions(?PDO $db_connection): string
{
    $options_html = '<option value="">*Sélectionner l\'élément parent*</option>';
    $options_html .= '<option value="root">-- Aucune (Nouvelle Catégorie Principale) --</option>';

    if (!$db_connection) {
        return $options_html . '<option value="" disabled>Erreur de connexion</option>';
    }

    try {
        // Récupérer les catégories principales
        $stmt_categories = $db_connection->prepare('SELECT categorie FROM categorie ORDER BY categorie ASC');
        $stmt_categories->execute();
        $categories = $stmt_categories->fetchAll(PDO::FETCH_COLUMN); //  FETCH_COLUMN

        foreach ($categories as $categorie) {
            $options_html .= '<option value="cat:' . htmlspecialchars($categorie) . '">Catégorie: ' . htmlspecialchars($categorie) . '</option>';
        }

        // Récupérer les sous-catégories
        $stmt_sous_categories = $db_connection->prepare('SELECT sous_categorie FROM sous_categorie ORDER BY sous_categorie ASC');
        $stmt_sous_categories->execute();
        $sous_categories = $stmt_sous_categories->fetchAll(PDO::FETCH_COLUMN); // FETCH_COLUMN

        foreach ($sous_categories as $sous_categorie) {
            $options_html .= '<option value="scat:' . htmlspecialchars($sous_categorie) . '">Sous-Catégorie: ' . htmlspecialchars($sous_categorie) . '</option>';
        }

    } catch (PDOException $e) {
        error_log("Erreur SQL lors de la récupération des catégories parentes: " . $e->getMessage());
        $options_html .= '<option value="" disabled>Erreur chargement parents</option>'; // Afficher un message d'erreur
    }

    return $options_html;
}


// Récupérer les options pour les selects (à utiliser dans le HTML)
$category_options_for_article = fetchCategoriesOptions($db_connection);
$parent_category_options = fetchParentCategoriesOptions($db_connection);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="GeeksLabs">
    <link rel="shortcut icon" href="img/favicon.png">

    <title>Admin - Gestion des Articles</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-theme.css" rel="stylesheet">
    <link href="css/elegant-icons-style.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet"/>
    <link href="css/admin.css" rel="stylesheet">

    <style>
        .mb-3 {
            margin-bottom: 15px;
        }

        .mr-2 {
            margin-right: 10px;
        }

        .action-buttons {
            margin-bottom: 20px;
        }

        .img-preview {
            max-height: 100px;
            max-width: 100px;
            margin-top: 10px;
            display: none;
            border: 1px solid #ddd;
            padding: 2px;
        }

        .img-preview-container label {
            margin-bottom: 5px;
            display: block;
        }

        .custom-file-label::after {
            content: "Parcourir";
        }

        .table > tbody > tr > td {
            vertical-align: middle;
        }

        #imagePreviewContainer {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .preview-item {
            border: 1px solid #ddd;
            padding: 5px;
            background-color: #f9f9f9;
            text-align: center;
            max-width: 120px;
            position: relative;
        }

        .preview-item img {
            max-width: 100px;
            max-height: 100px;
            display: block;
            margin-bottom: 5px;
            object-fit: cover;
        }

        .preview-item .filename {
            font-size: 0.8em;
            color: #555;
            word-wrap: break-word;
            display: block;
        }

        form input[type=file] {
            display: block;
        }
    </style>
</head>
<body>
<section id="container" class="">
    <?php require_once('S_include_header_admin.php'); ?>
    <?php require_once('menu.php'); ?>

    <section id="main-content">
        <section class="wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header"><i class="fa fa-shopping-bag"></i> Gestion des Articles</h3>
                    <ol class="breadcrumb">
                        <li><i class="fa fa-home"></i><a href="index.php">Accueil</a></li>
                        <li><i class="fa fa-shopping-bag"></i>Gestion des Articles</li>
                    </ol>
                </div>
            </div>

            <div class="row action-buttons">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#articleModal">
                        <i class="fa fa-plus"></i> Ajouter un Article
                    </button>
                    <button type="button" class="btn btn-info mr-2" data-toggle="modal" data-target="#categorieModal">
                        <i class="fa fa-tags"></i> Ajouter/Gérer Catégorie
                    </button>
                </div>
            </div>

            <?php if (!empty($error_db)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_db); ?></div>
            <?php endif; ?>

            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($success_msg); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($error_msg); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($warning_msg)): ?>
                <div class="alert alert-warning alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                    <?php echo htmlspecialchars($warning_msg); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Liste des Articles Bourgeoisie
                        </header>
                        <div class="panel-body">
                            <form id="deleteArticlesForm" action="S_delete_articles.php" method="post"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer les articles sélectionnés ?');">
                                <button type="submit" id="deleteSelectedBtn" class="btn btn-danger mb-3" disabled>
                                    <i class="fa fa-trash"></i> Supprimer la sélection
                                </button>
                                <div class="table-responsive">
                                    <table class="table table-striped table-advance table-hover">
                                        <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAllChk"
                                                       title="Tout sélectionner/désélectionner">
                                            </th>
                                            <th><i class="icon_image"></i> Image</th>
                                            <th><i class="icon_tag_alt"></i> Nom de l'article</th>
                                            <th><i class="icon_folder-alt"></i> Catégorie</th>
                                            <th><i class="icon_currency"></i> Prix</th>
                                            <th><i class="icon_datareport"></i> Stock</th>
                                            <th><i class="icon_cogs"></i> Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php if (!empty($articles)): ?>
                                            <?php foreach ($articles as $article):
                                                // Récupérer les valeurs de manière plus sûre (éviter les erreurs "undefined index")
                                                $image_filename = $article['image_filename'] ?? null;
                                                $image_url = $default_image_url;

                                                if ($image_filename) {
                                                    // Construire le chemin complet (plus sûr)
                                                    $server_path = __DIR__ . '/' . $image_base_path . $image_filename;

                                                    if (file_exists($server_path)) { // Utiliser le chemin complet pour file_exists
                                                        $image_url = htmlspecialchars($image_base_path . $image_filename);
                                                    } else {
                                                        error_log("Image file not found for article ID {$article['id']}: " . $server_path);
                                                    }
                                                }
                                                ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="article_ids[]"
                                                               value="<?php echo htmlspecialchars($article['id']); ?>"
                                                               class="article-chk">
                                                    </td>
                                                    <td>
                                                        <img src="<?php echo $image_url; ?>"
                                                             alt="Image <?php echo htmlspecialchars($article['nom']); ?>"
                                                             height="50" width="50" style="object-fit: cover;">
                                                    </td>
                                                    <td><?php echo htmlspecialchars($article['nom']); ?></td>
                                                    <td><?php echo htmlspecialchars($article['categorie_nom'] ?? 'N/A'); ?></td>
                                                    <td><?php echo number_format($article['prix'], 2, ',', ' '); ?> XOF</td>
                                                    <td><?php echo htmlspecialchars($article['stock'] ?? '0'); ?></td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <button type="button"
                                                                    class="btn btn-success btn-sm edit-article-btn"
                                                                    data-id="<?php echo $article['id']; ?>"
                                                                    data-toggle="tooltip" title="Modifier">
                                                                <i class="icon_pencil-edit"></i>
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-warning btn-sm banner-article-btn"
                                                                    data-id="<?php echo $article['id']; ?>"
                                                                    data-toggle="tooltip" title="Bannière">
                                                                <i class="fa fa-bullhorn"></i>
                                                            </button>
                                                            <a class="btn btn-danger btn-sm"
                                                               href="S_delete_articles.php?id=<?php echo $article['id']; ?>"
                                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');"
                                                               data-toggle="tooltip" title="Supprimer">
                                                                <i class="icon_trash_alt"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Aucun article trouvé.</td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" id="deleteSelectedBtnBottom" class="btn btn-danger mt-3"
                                        disabled>
                                    <i class="fa fa-trash"></i> Supprimer la sélection
                                </button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <hr>
                    <h4>Gestion des Catégories Existantes</h4>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h2><i class="fa fa-tags red"></i> Catégories Principales</h2>
                        </div>
                        <div class="panel-body">
                            <table class="table table-condensed">
                                <thead>
                                <!-- En-têtes de tableau -->
                                </thead>
                                <tbody>
                                <?php
                                if (isset($db_connection)) {
                                    try {
                                        // Préparer et exécuter la requête (sécurité)
                                        $stmt_categories = $db_connection->prepare('SELECT * FROM categorie ORDER BY categorie ASC');
                                        $stmt_categories->execute();
                                        $categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);

                                        foreach ($categories as $res_categorie) {
                                            $cat_id = $res_categorie['id'];
                                            $cat_nom = htmlspecialchars($res_categorie['categorie']);
                                            $cat_type = 'c';

                                            //  Sous-catégories (Requêtes préparées pour la sécurité et l'efficacité)
                                            $stmt_sous = $db_connection->prepare("SELECT * FROM sous_categorie WHERE categorie_parente = :parent_cat ORDER BY id DESC");
                                            $stmt_sous->bindValue(':parent_cat', $cat_nom, PDO::PARAM_STR); // Utiliser bindValue
                                            $stmt_sous->execute();
                                            $sous_categories = $stmt_sous->fetchAll(PDO::FETCH_ASSOC);
                                            ?>

                                            <tr id="cat-row-<?php echo $cat_type . '-' . $cat_id; ?>">
                                                <td><?php echo $cat_nom; ?></td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-primary btn-xs edit-category-btn"
                                                            data-id="<?php echo $cat_id; ?>"
                                                            data-nom="<?php echo $cat_nom; ?>"
                                                            data-type="<?php echo $cat_type; ?>"
                                                            title="Modifier '<?php echo $cat_nom; ?>'">
                                                        <i class="icon_pencil-edit"></i>
                                                    </button>
                                                    <a href="S_delete_categorie.php?type=<?php echo $cat_type; ?>&delete=<?php echo $cat_id; ?>"
                                                       onclick="return confirm('Supprimer cette catégorie ?\nAttention aux dépendances (sous-catégories, articles) !');"
                                                       class="btn btn-danger btn-xs"
                                                       title="Supprimer '<?php echo $cat_nom; ?>'">
                                                        <i class="icon_trash_alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php if (!empty($sous_categories)): ?>
                                                <?php foreach ($sous_categories as $sous_categorie): ?>
                                                    <?php $scat_nom = htmlspecialchars($sous_categorie['sous_categorie']); ?>
                                                    <tr id="cat-row-s<?php echo $cat_type . '-' . $cat_id; ?>">
                                                        <td style="padding-left: 20px;"><?php echo $scat_nom; ?></td>
                                                        <td class="text-right">
                                                            <button type="button" class="btn btn-primary btn-xs edit-category-btn"
                                                                    data-id="<?php echo $sous_categorie['id']; ?>"
                                                                    data-nom="<?php echo $scat_nom; ?>"
                                                                    data-type="s"
                                                                    title="Modifier '<?php echo $scat_nom; ?>'">
                                                                <i class="icon_pencil-edit"></i>
                                                            </button>
                                                            <a href="S_delete_categorie.php?type=s&delete=<?php echo $sous_categorie['id']; ?>"
                                                               onclick="return confirm('Supprimer cette sous-catégorie ?\nAttention aux dépendances (articles) !');"
                                                               class="btn btn-danger btn-xs"
                                                               title="Supprimer '<?php echo $scat_nom; ?>'">
                                                                <i class="icon_trash_alt"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <?php
                                        } // Fin de la boucle des catégories
                                    } catch (PDOException $e) {
                                        echo '<tr><td colspan="2">Erreur de chargement des catégories principales: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="2">Erreur: Connexion BDD non disponible pour charger les catégories.</td></tr>';
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <div class="modal fade" id="articleModal" tabindex="-1" role="dialog" aria-labelledby="articleModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="S_ajout_article.php" method="post" enctype="multipart/form-data" id="articleForm">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="articleModalLabel">Ajouter / Modifier un Article Bourgeoisie</h4>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="article_id" id="article_id" value="">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nom_article">Nom de l'article *</label>
                                    <input type="text" class="form-control" id="nom_article" name="nom"
                                           placeholder="Ex: T-Shirt Logo Coton Classique" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description_article">Description *</label>
                            <textarea class="form-control" id="description_article" name="description" rows="4"
                                      placeholder="Détails sur le produit, matière, coupe, collection..." required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="prix_article">Prix (XOF) *</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="prix_article"
                                           name="prix" placeholder="Ex: 99.90" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="prix_solde_article">Prix Soldé (XOF)</label>
                                    <input type="number" step="0.01" min="0" class="form-control"
                                           id="prix_solde_article" name="solde" placeholder="Optionnel">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stock_article">Quantité en Stock </label>
                                    <input type="number" min="0" class="form-control" id="stock_article"
                                           name="quantite" placeholder="Ex: 50">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="categorie_article">Catégorie *</label>
                                    <select class="form-control" id="categorie_article" name="categorie" required>
                                        <?php echo $category_options_for_article; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="poids_article">Poids (kg) *</label>
                                    <input type="number" step="0.01" min="0" class="form-control"
                                           id="poids_article" name="poids" placeholder="Pour l'expédition, Ex: 0.3"
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="taille_article">Tailles disponibles</label>
                                    <input type="text" class="form-control" id="taille_article" name="tailles"
                                           placeholder="Ex: S, M, L, XL ou 38, 40, 42">
                                    <small class="form-text text-muted">Séparées par des virgules si plusieurs.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="couleur_article">Couleurs disponibles</label>
                                    <input type="text" class="form-control" id="couleur_article" name="couleurs"
                                           placeholder="Ex: Noir, Blanc, Rouge">
                                    <small class="form-text text-muted">Séparées par des virgules si plusieurs.</small>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <p><strong>Images du produit *</strong> (La première image sélectionnée sera l'image principale)</p>
                        <div class="form-group">
                            <label for="images_article">Sélectionner les images</label>
                            <input type="file" class="form-control-file" id="images_article" name="produit[]"
                                   accept="image/jpeg, image/png, image/gif" multiple required>
                            <small class="form-text text-muted">Vous pouvez sélectionner plusieurs images (Ctrl+Clic ou
                                Shift+Clic).</small>
                        </div>
                        <div id="imagePreviewContainer" class="row" style="margin-top: 15px;"></div>
                        <small class="form-text text-muted">* Champs obligatoires.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer l'Article</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="categorieModal" tabindex="-1" role="dialog" aria-labelledby="categorieModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="S_ajout_categorie.php" method="post" id="categoryForm">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="categorieModalLabel">Ajouter une Nouvelle Catégorie</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nom_categorie">Nom de la nouvelle catégorie *</label>
                            <input type="text" class="form-control" id="nom_categorie" name="titre"
                                   placeholder="Ex: Chaussures Homme, Robes de Soirée" required>
                        </div>
                        <div class="form-group">
                            <label for="parent_categorie">Catégorie Parente *</label>
                            <select class="form-control" id="parent_categorie" name="type" required>
                                <?php echo $parent_category_options; ?>
                            </select>
                            <small class="form-text text-muted">Choisir "-- Aucune --" pour une catégorie principale.</small>
                        </div>
                        <small class="form-text text-muted">* Champs obligatoires.</small>
                        <hr>
                        <p>La suppression des catégories existantes se fait via les tableaux en bas de la page
                            principale.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-info">Ajouter la Catégorie</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="bannerModal" tabindex="-1" role="dialog" aria-labelledby="bannerModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="bannerForm">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="bannerModalLabel">Ajouter/Modifier une Bannière</h4>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="article_id" id="banner_article_id" value="">
                        <div class="form-group">
                            <label for="banner_text">Texte de la bannière</label>
                            <input type="text" class="form-control" id="banner_text" name="banner_text"
                                   maxlength="255" required>
                        </div>
                        <div class="form-group">
                            <label for="banner_type">Type</label>
                            <select class="form-control" id="banner_type" name="banner_type">
                                <option value="info">Info</option>
                                <option value="solde">Solde</option>
                                <option value="rupture">Rupture</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <span id="bannerFormMsg" class="pull-left text-success"></span>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('../S_server_back.php'); ?>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.scrollTo.min.js"></script>
<script src="js/jquery.nicescroll.js" type="text/javascript"></script>
<script src="js/scripts.js"></script>

<script>
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();

        // --- Gestion des Checkboxes pour suppression groupée ---
        const selectAllChk = $('#selectAllChk');
        const articleChk = $('.article-chk');
        const deleteSelectedBtn = $('#deleteSelectedBtn, #deleteSelectedBtnBottom');

        function toggleDeleteButton() {
            deleteSelectedBtn.prop('disabled', articleChk.filter(':checked').length === 0);
        }

        selectAllChk.on('click', function () {
            articleChk.prop('checked', $(this).prop('checked'));
            toggleDeleteButton();
        });

        articleChk.on('click', function () {
            if (!$(this).prop('checked')) {
                selectAllChk.prop('checked', false);
            } else {
                if (articleChk.filter(':checked').length === articleChk.length) {
                    selectAllChk.prop('checked', true);
                }
            }
            toggleDeleteButton();
        });

        toggleDeleteButton();

        // --- Prévisualisation des images ---
        $('#images_article').on('change', function (event) {
            var previewContainer = $('#imagePreviewContainer');
            previewContainer.empty();
            var files = event.target.files;

            if (files && files.length > 0) {
                for (var i = 0; i < files.length; i++) {
                    var file = files[i];

                    if (!file.type.match(/^image\/(jpeg|jpg|png|gif)$/)) {
                        console.warn("Le fichier '" + file.name + "' n'est pas une image valide.");
                        continue;
                    }

                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var previewItem = $('<div class="preview-item"></div>');
                        var img = $('<img>').attr('src', e.target.result).attr('alt', 'Aperçu');
                        var filenameSpan = $('<span class="filename"></span>').text(this.filename);
                        previewItem.append(img).append(filenameSpan);
                        previewContainer.append(previewItem);
                    }

                    reader.filename = file.name;
                    reader.readAsDataURL(file);
                    reader.onerror = function (e) {
                        console.error("Erreur de lecture du fichier: ", this.filename, e);
                        previewContainer.append('<div class="preview-item error">Erreur lecture: ' + this.filename + '</div>');
                    };
                }
            }
        });

        $('#articleModal').on('hidden.bs.modal', function () {
            $('#imagePreviewContainer').empty();
            $('#images_article').val('');
        });

        $('#articleForm').on('reset', function () {
            setTimeout(function () {
                $('#imagePreviewContainer').empty();
            }, 0);
        });

        // --- Logique pour le bouton "Modifier" (Exemple - Requiert AJAX) ---
        $('.edit-article-btn').on('click', function () {
            var articleId = $(this).data('id');
            $('#articleModalLabel').text('Modifier l\'Article');
            $('#article_id').val(articleId);

            // --- Appel AJAX (IMPORTANT : Implémentez cette partie) ---
            $.ajax({
                url: 'S_get_article_details.php',
                type: 'GET',
                data: {id: articleId},
                dataType: 'json',
                success: function (data) {
                    if (data && data.success) {
                        // Pré-remplir les champs du formulaire
                        $('#nom_article').val(data.data.nom); // Accès à data.data.nom
                        $('#description_article').val(data.data.description); // Accès à data.data.description
                        $('#prix_article').val(data.data.prix); // Accès à data.data.prix
                        $('#prix_solde_article').val(data.data.solde); // Accès à data.data.solde
                        $('#stock_article').val(data.data.stock); // Accès à data.data.stock

                        // Pré-sélectionner la catégorie dans le select
                        $('#categorie_article').val(data.data.categorie); // Accès à data.data.categorie

                        $('#poids_article').val(data.data.poids); // Accès à data.data.poids
                        $('#taille_article').val(data.data.tailles); // Accès à data.data.tailles
                        $('#couleur_article').val(data.data.couleurs); // Accès à data.data.couleurs

                        // Gérer les images (plus complexe, nécessite une logique séparée)
                        var imagePreviewContainer = $('#imagePreviewContainer');
                        imagePreviewContainer.empty(); // Effacer les images précédentes

                        if (data.data.images && data.data.images.length > 0) {
                            data.data.images.forEach(function(image) {
                                var imageUrl = 'img/articles/' + image.filename; // Chemin de l'image
                                var imageElement = $('<img src="' + imageUrl + '" alt="Image de l\'article" style="max-width: 100px; max-height: 100px; margin-right: 10px;">');
                                imagePreviewContainer.append(imageElement);
                            });
                        }

                        $('#articleModal').modal('show');
                    } else {
                        alert('Erreur lors de la récupération des détails de l\'article: ' + (data.message || 'Erreur inconnue'));
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Erreur AJAX: ' + textStatus + ', ' + errorThrown);
                }
            });
        });


        $('#articleModal').on('hidden.bs.modal', function () {
            $('#articleModalLabel').text('Ajouter un Article');
            $('#articleForm')[0].reset();
            $('#article_id').val('');
            $('.img-preview').hide().attr('src', '#');
        });

        $('#categorieModal').on('hidden.bs.modal', function () {
            $('#categoryForm')[0].reset();
        });

        // Edition de catégorie (Amélioré avec affichage/masquage)
        var currentlyOpenEditRow = null;

        $('.panel-body').on('click', '.edit-category-btn', function () {
            var $button = $(this);
            var catId = $button.data('id');
            var catType = $button.data('type');
            var catNom = $button.data('nom');

            // Construire l'ID de la ligne de formulaire correspondante
            var targetFormRowId = '#edit-form-' + catType + '-' + catId;
            var $targetFormRow = $(targetFormRowId);

            // --- Gestion de l'ouverture/fermeture ---
            // 1. Si une autre ligne est déjà ouverte, la fermer
            if (currentlyOpenEditRow && currentlyOpenEditRow.attr('id') !== $targetFormRow.attr('id')) {
                currentlyOpenEditRow.hide();
                // Réinitialiser le champ nom de l'ancien formulaire ouvert (optionnel mais propre)
                var oldNomInput = currentlyOpenEditRow.find('input[name="nouveau_nom"]');
                if (oldNomInput.length > 0) {
                    oldNomInput.val(oldNomInput.attr('value')); // Remet la valeur initiale
                }
            }

            // 2. Afficher ou masquer la ligne cliquée
            if ($targetFormRow.is(':visible')) {
                $targetFormRow.hide();
                currentlyOpenEditRow = null;
            } else {
                $targetFormRow.show();
                $targetFormRow.find('input[name="nouveau_nom"]').focus();
                currentlyOpenEditRow = $targetFormRow;
            }
        });

        // Au clic sur un bouton "Annuler" dans un formulaire d'édition
        $('.panel-body').on('click', '.cancel-edit-btn', function () {
            var $formRow = $(this).closest('.edit-form-row');
            // Réinitialiser le champ nom à sa valeur originale avant de cacher
            var nomInput = $formRow.find('input[name="nouveau_nom"]');
            if (nomInput.length > 0) {
                nomInput.val(nomInput.attr('value')); // Remet la valeur stockée dans l'attribut value initial
            }
            $formRow.hide();

            // Si cette ligne était celle mémorisée comme ouverte, réinitialiser la référence
            if (currentlyOpenEditRow && currentlyOpenEditRow.attr('id') === $formRow.attr('id')) {
                currentlyOpenEditRow = null;
            }
        });

        // Optionnel : Fermer le formulaire si on clique en dehors (plus complexe)
        $(document).on('click', function (event) {
            if (currentlyOpenEditRow && !$(event.target).closest('.edit-form-row, .edit-category-btn').length) {
                currentlyOpenEditRow.hide();
                currentlyOpenEditRow = null;
            }
        });


        // Ouvrir la modale bannière
        $('.banner-article-btn').on('click', function () {
            var articleId = $(this).data('id');
            $('#banner_article_id').val(articleId);
            $('#banner_text').val('');
            $('#banner_type').val('info');
            $('#bannerFormMsg').text('');
            $.get('S_get_article_banner.php', {article_id: articleId}, function (data) {
                if (data && data.banner_text) {
                    $('#banner_text').val(data.banner_text);
                    $('#banner_type').val(data.banner_type);
                }
            }, 'json');
            $('#bannerModal').modal('show');
        });

        // Soumission AJAX du formulaire bannière
        $('#bannerForm').on('submit', function (e) {
            e.preventDefault();
            $.post('S_article_banner.php', $(this).serialize(), function (data) {
                if (data.success) {
                    $('#bannerFormMsg').text('Bannière enregistrée !');
                    setTimeout(function () {
                        $('#bannerModal').modal('hide');
                    }, 1000);
                } else {
                    $('#bannerFormMsg').text(data.message || 'Erreur.');
                }
            }, 'json');
        });

    });
</script>
</body>
</html>