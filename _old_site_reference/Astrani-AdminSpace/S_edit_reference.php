<?php
SESSION_START();
include('../connect_data.php');

if ( isset($_POST['contact']) || isset($_POST['email']) || isset($_POST['location']) ) {

  $contact=htmlspecialchars($_POST['contact']);
  $email=htmlspecialchars($_POST['email']);
  $location=htmlspecialchars($_POST['location']);

   $reponse= $bdd->prepare('UPDATE reference SET contact=:contact, email=:email, location= :location WHERE id=1 ');
   $reponse->execute(array(
      'contact'=>$contact,
      'email'=>$email,
      'location'=>$location
  ));

  $reponse =  'Données mise à jour avec succès.';
  header("location:fonts.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'Veuillez remplir tous les champs du formulaire.';
  header("location:fonts.php?aff_reponse_fausse=".$reponse);
}


?>