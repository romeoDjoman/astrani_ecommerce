<?php
//Connection a la base de donnée
INCLUDE('../connect_data.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer la police sélectionnée depuis le formulaire
    $fonts = htmlspecialchars($_POST['font_family']);

    // Vous pouvez stocker cette police dans une base de données ou un fichier de configuration
    $reponse= $bdd->prepare('UPDATE fonts SET font= :font WHERE id=1 ');
    $reponse->execute(array(
        'font'=>$fonts
    ));

    // Rediriger l'administrateur vers la page d'accueil ou une autre page de gestion
    $reponse =  'Votre police à bien été rajouter';
    header("location:fonts.php?aff_reponse=".$reponse);
    exit;

} else {
    // Rediriger l'utilisateur vers la page d'administration si le formulaire n'est pas soumis correctement
    $reponse =  'Choisissez une police svp';
    header("location:fonts.php?aff_reponse_fausse=".$reponse);
    exit;
}

?>