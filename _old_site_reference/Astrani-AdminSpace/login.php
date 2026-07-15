<?php
session_start(); // INDISPENSABLE : Démarrer la session au tout début du script

// --- Vérification si l'utilisateur est déjà connecté ---
// Si oui, on le redirige vers le tableau de bord
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php"); // Redirection vers la page protégée
    exit; // Arrêter l'exécution du script ici
}

$error_message = ''; // Variable pour stocker les messages d'erreur

// --- Traitement du formulaire de connexion ---
// Vérifie si le formulaire a été soumis (méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Inclure le fichier de connexion à la BDD
    // Assurez-vous que le chemin est correct
    require_once '../connect_data.php';

    // Vérifier si les champs existent et si la connexion BDD ($bdd) est établie
    if (isset($_POST['user'], $_POST['mdp']) && isset($bdd)) {
        $username = trim($_POST['user']); // trim() enlève les espaces avant/après
        $password = $_POST['mdp'];

        // Vérification simple si les champs sont vides
        if (empty($username) || empty($password)) {
            $error_message = "Le nom d'utilisateur et le mot de passe sont requis.";
        } else {
            // Utilisation des requêtes préparées pour la sécurité (contre injection SQL)
            try {
                $sql = "SELECT id, username, password_hash, nom_complet FROM admin WHERE username = :username LIMIT 1";
                $stmt = $bdd->prepare($sql);

                // Lier le paramètre :username à la variable $username
                $stmt->bindParam(':username', $username, PDO::PARAM_STR);

                // Exécuter la requête
                $stmt->execute();

                // Récupérer l'utilisateur (ou false si non trouvé)
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                // Vérifier si un admin a été trouvé ET si le mot de passe correspond
                if ($admin && password_verify($password, $admin['password_hash'])) {
                    // Mot de passe correct ! Connexion réussie.

                    // Régénérer l'ID de session (sécurité contre fixation de session)
                    session_regenerate_id(true);

                    // Enregistrer les informations de l'admin dans la SESSION
                    $_SESSION['admin_logged_in'] = true; // Marqueur de connexion
                    $_SESSION['admin_id'] = $admin['id']; // ID de l'admin
                    $_SESSION['admin_username'] = $admin['username']; // Nom d'utilisateur
                    $_SESSION['admin_nom_complet'] = $admin['nom_complet']; // Nom complet (si utilisé)

                    // Rediriger vers le tableau de bord
                    header("Location: index.php");
                    exit; // Arrêter le script après la redirection

                } else {
                    // Identifiants invalides (utilisateur non trouvé ou mot de passe incorrect)
                    $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
                }

            } catch (PDOException $e) {
                // Gérer les erreurs de base de données
                error_log("Erreur de Connexion (Login): " . $e->getMessage()); // Log pour l'admin système
                $error_message = "Une erreur technique est survenue. Veuillez réessayer plus tard.";
            }
        }
    } elseif (!isset($bdd)) {
        // Ce cas se produit si db_connect.php échoue silencieusement (ne devrait pas avec le die())
         $error_message = "Erreur critique : Connexion à la base de données impossible.";
    } else {
        // Normalement, les attributs 'required' du HTML empêchent ça, mais double sécurité
        $error_message = "Veuillez fournir un nom d'utilisateur et un mot de passe.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="GeeksLabs">

  <title>Espace Admin - Connexion</title> 

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="css/elegant-icons-style.css" rel="stylesheet" />
  <link href="css/font-awesome.css" rel="stylesheet" />
  <!-- Custom styles -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/style-responsive.css" rel="stylesheet" />

</head>

<body class="login-img3-body">

  <div class="container">

    <!-- Le formulaire pointe vers lui-même (sécurité) -->
    <form class="login-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
      <div class="login-wrap">
        <p class="login-img"><i class="icon_lock_alt"></i></p>
        <?php
        // Affichage du message d'erreur s'il y en a un
        if (!empty($error_message)) {
            // Utilisation d'une alerte Bootstrap pour afficher l'erreur
            echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <div class="input-group">
          <span class="input-group-addon"><i class="icon_profile"></i></span>
          <!-- Ajout de 'value' pour pré-remplir le nom d'utilisateur en cas d'erreur -->
          <input type="text" name="user" class="form-control" placeholder="Nom d'utilisateur" value="<?php echo isset($_POST['user']) ? htmlspecialchars($_POST['user']) : ''; ?>" autofocus required>
        </div>
        <div class="input-group">
          <span class="input-group-addon"><i class="icon_key_alt"></i></span>
          <input type="password" name="mdp" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit">Connexion</button>
      </div>
    </form>
  </div>

</body>
</html>
