<?php
SESSION_START();
INCLUDE('../connect_data.php');


if (isset($_POST['id']) AND isset($_POST['titre']) AND isset($_POST['description']) ) {

   $id=htmlspecialchars($_POST['id']);
   $titre=htmlspecialchars($_POST['titre']);
   $description=htmlspecialchars($_POST['description']);

   $req = $bdd->prepare('UPDATE slider SET titre= :titre, description=:description WHERE id=:id ');
   $req->execute(array(
      'titre' =>$titre,
      'description' =>$description,
      'id' =>$id
  ));

   $reponse =  'MODIFICATION REUSSIT.';
  header("location:gestion_slide.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'VEUILLEZ REMPLIR TOUS LES CHAMPS DU FORMULAIRE.';
  header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);
}


?>
