<?php
SESSION_START();
include('../connect_data.php');

if (isset($_POST['infos']) ) {

   $infos=htmlspecialchars($_POST['infos']);

        $req = $bdd->prepare('UPDATE marquee SET infos= :infos ');
        $req->execute(array( 'infos' => $infos )); 
        $reponse =  'SUCCESSFUL ADD';
        header("location:gestion_slide.php?aff_reponse=".$reponse);
        
}
else{
  $reponse =  'SVP REMPLISSEZ TOUS LES CHAMPS DU FORMULAIRE.';
  header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);
}



?>
