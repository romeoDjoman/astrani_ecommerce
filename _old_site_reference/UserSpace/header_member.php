<?php

try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        // Récupérer les informations de l'utilisateur
        $stmt = $db->prepare("SELECT firstname, lastname, profile_picture FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Erreur de connexion à la base de données.";
        exit();
    }
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage();
    exit();
}

// Image de profil par défaut (en ligne)
$defaultProfileImage = "img/profil.png"; // Remplacez par une image appropriée
?>
<div class="container-fluid">
    <div class="row">
        <!-- Barre latérale (gauche) -->
        <nav id="sidebar" class="p-2 col-md-4 col-lg-3 d-md-block sidebar" style="background-color: #f6f9fe; border-right: 1px solid #solid #ffc107;">
            <div class="sidebar-sticky">

                <!-- Bouton de retour à l'accueil (haut à droite) -->
                <div style="margin: 10px 5px 30px;">
                    <a href="../index.php" style="
                    color: #000;
                    border: solid 1px #ccc;
                    border-radius: 50%;
                    font-size: 12px;
                    display: block;
                    height: 30px !important;
                    width: 30px !important;
                    line-height: 30px !important;
                    text-align: center;
                    ">
                        <i class="fas fa-arrow-left" style="font-size: 1.2em;"></i>
                    </a>
                </div>

                <!-- Informations du profil -->
                <div class="text-center" style="border-bottom: 1px solid #495057; padding: 15px; margin-bottom: 20px;">
                    <img src="<?php echo htmlspecialchars($user['profile_picture'] ?: $defaultProfileImage); ?>" alt="Photo de Profil" class="img-fluid rounded-circle" style="max-width: 50px;">
                    <h6 class="mt-2" style="color: #495057;"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></h6>
                    <!-- Ajouter d'autres infos ici (nombre de commandes, etc.) -->
                </div>

                <!-- Navigation centrée verticalement -->
                <ul class="nav flex-column" style="display: flex; flex-direction: column; justify-content: center; height: 250px;">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php" style="color: #495057;">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php" style="color: #495057;">
                            <i class="fas fa-user"></i> Mon Profil
                        </a>
                    </li>
                    <li class="nav-item"> 
                        <a class="nav-link" href="order_tracking.php" style="color: #495057;">
                            <i class="fas fa-truck"></i> Suivi des Commandes
                        </a>
                    </li>
                    <li class="nav-item"> 
                        <a class="nav-link" href="adress_delivery.php" style="color: #495057;">
                            <i class="fas fa-truck"></i> Adresse de Livraison
                        </a>
                    </li>
                </ul>

                <!-- Bouton de déconnexion (en bas) -->
                <div style="text-align: center; margin-top: auto; padding-bottom: 20px;">
                    <a class="nav-link p-1 py-2 gb-black rounded" href="logout.php" style="color: #000 !important; border: solid 1px #000; border-radius: 30px !important; font-weight: bold; font-family: 'oswald', sans serif ;">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
        </nav>
    </div>
</div>