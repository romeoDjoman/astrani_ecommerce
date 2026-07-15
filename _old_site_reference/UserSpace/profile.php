<?php
session_start();
require_once('../connect_data.php');

// Vérification de la session utilisateur
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

try {
    $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db) {
        // Traitement de la modification du profil
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $firstname = htmlspecialchars($_POST['firstname']);
            $lastname = htmlspecialchars($_POST['lastname']);
            $email = htmlspecialchars($_POST['email']);
            $phone = htmlspecialchars($_POST['phone']);
            $address = htmlspecialchars($_POST['address']);
            $city = htmlspecialchars($_POST['city']);
            $country = htmlspecialchars($_POST['country']);

            // Valider les champs (ajouter des validations plus robustes)

            // Mettre à jour les informations de l'utilisateur
            $stmt = $db->prepare("UPDATE users SET firstname = ?, lastname = ?, email = ?, phone = ?, address = ?, city = ?, country = ? WHERE id = ?");
            $stmt->execute([$firstname, $lastname, $email, $phone, $address, $city, $country, $user_id]);

            $message = "Votre profil a été mis à jour avec succès.";
        }

        // Récupérer les informations de l'utilisateur (pour affichage initial)
        $stmt = $db->prepare("SELECT firstname, lastname, email, phone, address, city, country, profile_picture FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

    } else {
        $message = "Erreur de connexion à la base de données.";
    }
} catch (PDOException $e) {
    $message = "Erreur: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Astrani</title>
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=ADLaM+Display&family=Arimo&family=Open+Sans&family=Cinzel:wght@900&family=DM+Serif+Display:ital@1&family=Fontdiner+Swanky&family=Libre+Baskerville:ital@1&family=Lobster&family=Manrope:wght@500&family=Medula+One&family=Megrim&family=Oleo+Script+Swash+Caps:wght@700&family=Oswald:wght@300;500&family=Roboto:ital@1&family=Spicy+Rice&family=Titillium+Web:ital@1&display=swap" rel="stylesheet">
    <!-- Css Style  -->
    <link rel="stylesheet" href="css/style.css">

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

            p, li, span, ol, td, label{
                font-family: 'oswald', sans-serif !important;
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
        body {
            background-color: #f8f9fa;
        }
          /* Styles pour la barre latérale */
        #sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100; /* Assurez-vous qu'elle est au-dessus des autres éléments */
            padding: 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
             width: 280px; /* Ajustez selon vos besoins */
              background-color: #192948; /* Bleu foncé */
            color: #FFC107; /* Or */
        }

        #sidebar .sidebar-sticky {
            position: -webkit-sticky;
            position: sticky;
            height: calc(100vh - 48px);
            padding-top: .5rem;
        }

        #sidebar .nav-link {
            font-weight: 500;
            color: #333;
        }

        #sidebar .nav-link.active {
            color: #007bff;
        }

        #sidebar .nav-link:hover {
            color: #007bff;
        }
        main {
            padding-top: 20px; /* Ajustez selon la hauteur de votre en-tête */
            padding-bottom: 20px;
        }
        .ml-auto {
            margin-left: auto !important;
        }
          /* Ajustement pour le contenu principal */
        main {
            margin-left: 280px; /* Égal à la largeur de la barre latérale */
            padding-right: 20px; /* Ajustez selon vos besoins */
        }

        /* Style pour l'icone back*/
        #sidebar .nav-item:first-child .nav-link {
            padding-top: 1.25rem; /* Ajoute de l'espacement au premier élément */
        }

        #sidebar .nav-item:last-child .nav-link {
            padding-bottom: 1.25rem; /* Ajoute de l'espacement au dernier élément */
        }
        .container {
            margin-top: 2rem;
        }
        .card {
            border: none;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }
        .card-header {
            background-color: #fff;
            border-bottom: none;
            padding: 1.5rem;
        }
        .card-title {
            font-size: 1rem;
            color: #28a745; /* Green Épicerie BROU */
        }
        .form-group label {
            font-weight: 500;
            color: #555;
        }
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.75rem;
        }
        .btn-primary {
            background-color: #28a745; /* Green Épicerie BROU */
            border-color: #28a745;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
        }
        .btn-primary:hover {
            background-color: #218838;
            border-color: #218838;
        }
        footer {
            text-align: center;
            padding: 2rem;
            color: #777;
        }
    </style>
</head>
<body>

    <!-- Header Section Begin -->
    <?php INCLUDE('header_member.php'); ?>
    <!-- Header End -->

    <main role="main" class="col-md-8 ml-sm-auto col-lg-9 px-md-4" style="min-height: 500px;" >
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Mon Profil</h1>
        </div>

        <div class="row">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-user-cog"></i> Modifier Mon Profil</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-success">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                        <form method="post" onsubmit="return validateForm()">
                            <div class="form-group">
                                <label for="firstname"><i class="fas fa-user"></i> Prénom:</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo isset($user['firstname']) ? htmlspecialchars($user['firstname']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="lastname"><i class="fas fa-user"></i> Nom:</label>
                                <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo isset($user['lastname']) ? htmlspecialchars($user['lastname']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($user['email']) ? htmlspecialchars($user['email']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone"><i class="fas fa-phone"></i> Téléphone:</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="address"><i class="fas fa-map-marker-alt"></i> Adresse:</label>
                                <input type="text" class="form-control" id="address" name="address" value="<?php echo isset($user['address']) ? htmlspecialchars($user['address']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="city"><i class="fas fa-city"></i> Ville:</label>
                                <input type="text" class="form-control" id="city" name="city" value="<?php echo isset($user['city']) ? htmlspecialchars($user['city']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="country"><i class="fas fa-flag"></i> Pays:</label>
                                <input type="text" class="form-control" id="country" name="country" value="<?php echo isset($user['country']) ? htmlspecialchars($user['country']) : ''; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Enregistrer les modifications <i class="fas fa-save"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Ajout du script de validation -->
    <script>
        // Fonction de validation du formulaire
        function validateForm() {
            var firstname = document.getElementById("firstname").value;
            var lastname = document.getElementById("lastname").value;
            var email = document.getElementById("email").value;
            var errors = [];

            if (firstname == "") {
                errors.push("Votre prénom est requis.");
            }
            if (lastname == "") {
                errors.push("Votre nom est requis.");
            }
            if (email == "") {
                errors.push("Votre adresse email est requise.");
            } else if (!validateEmail(email)) {
                errors.push("Votre adresse email n'est pas valide.");
            }

            if (errors.length > 0) {
                // Afficher les erreurs
                var errorDiv = document.createElement("div");
                errorDiv.className = "alert alert-danger";
                errorDiv.innerHTML = errors.join("<br>");

                // Insérer les erreurs avant le formulaire
                var form = document.querySelector("form");
                form.parentNode.insertBefore(errorDiv, form);

                // Empêcher la soumission du formulaire
                return false;
            }

            return true; // Autoriser la soumission du formulaire
        }

        // Fonction de validation de l'email
        function validateEmail(email) {
            var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Ajouter un gestionnaire d'événement pour la soumission du formulaire
        var form = document.querySelector("form");
        form.addEventListener("submit", function(event) {
            if (!validateForm()) {
                event.preventDefault(); // Empêcher la soumission du formulaire si la validation échoue
            }
        });
    </script>
     <!-- Footer Section Begin -->
    <?php INCLUDE('footer_member.php'); ?>
    <!-- Footer Section End -->
</body>
</html>