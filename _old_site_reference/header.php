
<?PHP 

// Récupérer l'ID utilisateur (s'il est connecté - adaptez le nom de la variable de session si besoin)
$current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

// Récupérer la connexion BDD ($pdo ou $bdd)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Appeler la fonction pour calculer/mettre à jour le compte
// Le résultat est aussi stocké dans $_SESSION['cart_item_count'] par la fonction
$cart_item_count = updateCartItemCountInSession($db_connection, $current_session_id, $current_user_id);

//Récuperation de fonts
if(!isset($_SESSION['logo']) OR empty($_SESSION['logo']) ){ 

    // logo
    $LogoQuery= $bdd->query('SELECT * FROM logo WHERE id="1" ');
    $ResLogoQuery = $LogoQuery->fetch();
    $_SESSION['logo']=$ResLogoQuery['picture'];
}

//Récuperation Infos Entreprise
if(!isset($_SESSION['ASTRANI-contact']) OR empty($_SESSION['ASTRANI-contact']) ){ 

    $ReferenceQuery= $bdd->query('SELECT * FROM reference WHERE id="1" ');
    $ResReferenceQuery = $ReferenceQuery->fetch();
    $_SESSION['ASTRANI-contact']=$ResReferenceQuery['contact'];
    $_SESSION['ASTRANI-email']=$ResReferenceQuery['email'];
    $_SESSION['ASTRANI-location']=$ResReferenceQuery['location'];
}

// Réseaux sociaux
$IconQuery=$bdd->query('SELECT * FROM rs ORDER BY ID DESC');

#Recuperation de text deroulant
$marquee=$bdd->query('SELECT * FROM marquee ORDER BY ID DESC LIMIT 0, 1 ');
$res_marquee = $marquee->fetch();

# Récupérer les devises actives pour le sélecteur
$available_currencies = [];
if (isset($db_connection) && $db_connection) {
    try {
        $sql_active_curr = "SELECT code, symbol FROM currencies WHERE is_active = 1 ORDER BY sort_order ASC";
        $stmt_active_curr = $db_connection->query($sql_active_curr);
        $available_currencies = $stmt_active_curr->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Header: Erreur récupération devises actives: " . $e->getMessage());
    }
}

// Déterminer la devise actuelle (depuis la session ou le cookie)
// Le code 'XOF' est utilisé si rien n'est défini
$current_currency_code = $_SESSION['currency_code'] ?? 'XOF'; // Par défaut XOF
$current_currency_symbol = $_SESSION['currency_symbol'] ?? 'FCFA'; // Symbole par défaut

?>
<!-- Header Section Begin -->
<header class="header-section">
    <div class="header_button">
        <div class="row">
          <div class="col-lg-6">
            <ul class="header_button_left">
              <li>
                <form class="search-form" action="shop.php" method="GET">
                  <input type="text" name="search" placeholder="Rechercher..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                  <button type="submit"><i class="icon_search"></i></button>
                </form>
              </li>
              <style>
              .header_button_left{
                float: left !important;
              }
              .search-form {
                display: flex;
              }

              .search-form input[type="text"] {
                padding: 5px;
                border: 1px solid #ccc;
                border-radius: 4px 0 0 4px;
                flex-grow: 1;
              }

              .search-form button {
                background: #e7ab3c;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 0 4px 4px 0;
                cursor: pointer;
              }
              </style>
            </ul>
          </div>
          <div class="col-lg-6">
            <ul>
                <li>
                    <a href="my_favorites.php">
                        <i class="icon_heart_alt"></i>
                        <!-- Ajout de l'ID 'favorite-count-badge' -->
                        <span id="favorite-count-badge">
                            <?php
                                // Afficher le compte initial au chargement de la page
                                $initial_fav_count = 0;
                                $session_id = session_id();
                                if(isset($db_connection) && $db_connection) { // Vérifier si la connexion existe déjà
                                    try {
                                        $sql_init_count = "SELECT COUNT(*) FROM favorites WHERE session_id = :session_id";
                                        $stmt_init_count = $db_connection->prepare($sql_init_count);
                                        $stmt_init_count->bindParam(':session_id', $session_id, PDO::PARAM_STR);
                                        $stmt_init_count->execute();
                                        $initial_fav_count = (int)$stmt_init_count->fetchColumn();
                                    } catch (PDOException $e) {
                                        error_log("Erreur chargement compte initial favoris header: " . $e->getMessage());
                                    }
                                }
                                echo $initial_fav_count;
                            ?>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="shopping-cart.php">
                        <i class="icon_bag_alt"></i>
                        <span><?php echo $cart_item_count; ?></span>
                    </a>
                </li>
                <!-- Dans la partie header où vous voulez le bouton/lien -->
                <li class="select_deroulant">
                    <img border="0" style="cursor:pointer; cursor:hand;" width="19" align="absbottom" alt="Google-Translate " src="img/globe_3090396.png" height="19" />
                    <p>Langue</p>
                    <ul class="deroulant">
                    <li>
                        <?PHP INCLUDE('S_include_translate.php'); ?>
                    </li>
                    </ul>
                </li>
                <?php if (count($available_currencies) > 1): // Afficher seulement s'il y a plus d'une devise active ?>
                <li class="nav-item dropdown"> <!-- Utilisation dropdown Bootstrap -->
                    <a class="nav-link dropdown-toggle" href="#" id="currencyDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo htmlspecialchars($current_currency_code); ?> (<?php echo htmlspecialchars($current_currency_symbol); ?>)
                    </a>
                    <div class="dropdown-menu" aria-labelledby="currencyDropdown">
                        <?php foreach ($available_currencies as $currency): ?>
                            <?php if ($currency['code'] !== $current_currency_code): // Ne pas afficher la devise actuelle comme option ?>
                                <a class="dropdown-item" href="S_change_currency.php?code=<?php echo htmlspecialchars($currency['code']); ?>">
                                    <?php echo htmlspecialchars($currency['code']); ?> (<?php echo htmlspecialchars($currency['symbol']); ?>)
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </li>
                <?php endif; ?>
            </ul>
          </div>
        </div>
    </div>
    <div class="nav-item">
        <div class="container-fluid">
            <div class="row py-3"> 
                <div id="mobile-menu-wrap" class="col-4 d-block d-md-none"></div>
                <div class="col-4 col-lg-2">
                    <div class="inner-header"> 
                        <div class="logo">
                            <a href="./index.php" >
                                <img src="Astrani-AdminSpace/<?PHP echo$_SESSION['logo'] ?>" alt="Logo Astrani"  >
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 position-mobile">
                    <nav class="nav-menu mobile-menu">
                        <ul>
                            <li <?php if ($is_page == 'index') { echo 'class="active"'; } ?> ><a href="./index.php">Accueil</a></li>
                            <?php
                            try {
                                $categorie_stmt = $bdd->query('SELECT id, categorie FROM categorie ORDER BY id ASC'); // Récupérer l'ID
                                while ($res_categorie = $categorie_stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $cat_id = $res_categorie['id'];
                                    $res_categorie_clean_nom = str_replace('-', ' ', str_replace('all-', '', $res_categorie['categorie']));
                            ?>
                                    <li>
                                        <a href="shop.php?category=<?php echo htmlspecialchars($res_categorie['categorie']); ?>">
                                            <?php echo htmlspecialchars($res_categorie_clean_nom); ?>
                                        </a>

                                        <?php
                                        // --- Requête pour les sous-catégories ---
                                        $sql_sous_cat = "SELECT id, sous_categorie FROM sous_categorie WHERE categorie_parente = :parent_cat ORDER BY id DESC";
                                        $sous_categorie_stmt = $bdd->prepare($sql_sous_cat);
                                        $sous_categorie_stmt->bindParam(':parent_cat', $res_categorie['categorie'], PDO::PARAM_STR);
                                        $sous_categorie_stmt->execute();
                                        $sous_categories_results = $sous_categorie_stmt->fetchAll(PDO::FETCH_ASSOC);
                                        if (!empty($sous_categories_results)):
                                        ?>
                                            <ul class="dropdown">
                                                <?php
                                                foreach ($sous_categories_results as $res_sous_categorie):
                                                    // Nettoyage du nom sous-catégorie
                                                    $sc_clean_nom = str_replace('-', ' ', str_replace($res_categorie['categorie'], '', $res_sous_categorie['sous_categorie']));
                                                    $ss_cat_id = $res_sous_categorie['id'];

                                                    // --- Requête pour les sous-sous-catégories ---
                                                    $sql_ss_cat = "SELECT id, sous_sous_categorie FROM sous_sous_categorie WHERE sous_categorie_parente = :parent_ss_cat ORDER BY id DESC";
                                                    $ss_categorie_stmt = $bdd->prepare($sql_ss_cat);
                                                    $ss_categorie_stmt->bindParam(':parent_ss_cat', $res_sous_categorie['sous_categorie'], PDO::PARAM_STR);
                                                    $ss_categorie_stmt->execute();
                                                    $ss_categories_results = $ss_categorie_stmt->fetchAll(PDO::FETCH_ASSOC);
                                                ?>
                                                    <li>
                                                        <a href="shop.php?category=<?php echo htmlspecialchars($res_sous_categorie['sous_categorie']); ?>" class="link_title">
                                                            <?php echo htmlspecialchars($sc_clean_nom); ?>
                                                        </a>
                                                        <?php if (!empty($ss_categories_results)): // S'il y a des sous-sous-catégories ?>
                                                        <ul class="dropdown">
                                                            <?php
                                                            // Boucler sur les sous-sous-catégories
                                                            foreach ($ss_categories_results as $res_ss_categorie) {
                                                                $ssc_clean_nom = str_replace('-', ' ', str_replace($res_sous_categorie['sous_categorie'], '', $res_ss_categorie['sous_sous_categorie']));
                                                            ?>
                                                                <li>
                                                                    <a href="shop.php?category=<?php echo htmlspecialchars($res_ss_categorie['sous_sous_categorie']); ?>" class="ss_link">
                                                                        <?php echo htmlspecialchars($ssc_clean_nom); ?>
                                                                    </a>
                                                                </li>
                                                            <?php } // Fin foreach sous-sous-catégorie ?>
                                                        </ul>
                                                        <?php endif; // Fin if !empty($ss_categories_results) ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                            <?php
                                }
                                $categorie_stmt->closeCursor(); // Fermer le curseur
                            } catch (PDOException $e) {
                                echo '<li>Erreur de chargement du menu.</li>';
                                error_log("Erreur BDD dans header.php: " . $e->getMessage());
                            }
                            ?>
                            <li <?php if($is_page=='contact'){echo'class="active"';} ?> >
                                <a href="about.php"> La marque</a>
                            </li>
                            <li <?php if($is_page=='contact'){echo'class="active"';} ?> >
                                <a href="contact.php"> Contact</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-4 col-lg-2 parent-profile" >
                  <?PHP if(isset($_SESSION['user_id'])){ ?>
                    <!-- Start professional space drown-dop -->
                    <div class="profile-dropdown" style="
                    background-color: #f6f9fe;
                    border-radius: 30px;
                    border: solid;
                    " >
                        <div onclick="toggle()" class="profile-dropdown-btn">
                          <div class="profile-img">
                            <i class="fas fa-user"></i>
                          </div>
                
                          <span
                            ><?PHP echo$_SESSION['nom']; ?>
                            <i class="fa-solid fa-angle-down"></i>
                          </span>
                        </div>
                
                        <ul class="profile-dropdown-list">
                          <li class="profile-dropdown-list-item">
                            <a href="UserSpace/dashboard.php">
                            <i class="fas fa-chevron-right"></i>
                              Dashboard
                            </a>
                          </li>
                
                          <li class="profile-dropdown-list-item">
                            <a href="UserSpace/profile.php">
                            <i class="fas fa-chevron-right"></i>
                              profile
                            </a>
                          </li>
                
                          <li class="profile-dropdown-list-item">
                            <a href="order_tracking.php">
                            <i class="fas fa-chevron-right"></i>
                              Suivi des Commandes
                            </a>
                          </li>
                
                          <li class="profile-dropdown-list-item">
                            <a href="UserSpace/logout.php">
                            <i class="fas fa-chevron-right"></i>
                              Déconnexion
                            </a>
                          </li>
                        </ul>
                    </div>
                    <!-- End professional space profile drown-dop --> 
                  <?PHP } else{ ?>
                    <a class="nav-link black rounded-pill" href="login.php"
                     style="
                        background-color: #f1f1f1 !important;
                        padding: 5px 10px;
                        font-size: 12px;
                     "
                    >
                        Connexion
                        <i class="fas fa-user" style="color: black; font-weight: initial; margin-left: 5px;" ></i>
                    </a>
                  <?PHP } ?>
                </div>
            </div>
        </div>
    </div>
</header> 
<!-- Header End -->
 <script>
  let profileDropdownList = document.querySelector(".profile-dropdown-list");
  let btn = document.querySelector(".profile-dropdown-btn");

  let classList = profileDropdownList.classList;

  const toggle = () => classList.toggle("active");

  window.addEventListener("click", function (e) {
    if (!btn.contains(e.target)) classList.remove("active");
  });
</script>