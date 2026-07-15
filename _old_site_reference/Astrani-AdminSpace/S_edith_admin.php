<?php
SESSION_START();
include('../connect_data.php');

if (isset($_POST['user']) AND isset($_POST['mdp']) ) {

   $user=htmlspecialchars($_POST['user']);
   $mdp=htmlspecialchars($_POST['mdp']);

   $reponse= $bdd->prepare('UPDATE admin SET user= :user, mdp=:mdp WHERE id=1 ');
   $reponse->execute(array(
        'user'=>$user,
        'mdp'=>$mdp
        ));
   
   unset($_SESSION['user']);
   unset($_SESSION['mdp']);

   $_SESSION['user']==$user;
   $_SESSION['mdp']==$mdp;

  $reponse =  'Acces mise a jour avec succes.';
  header("location:gestion_user.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'VEUILLEZ REMPLIR TOUS LES CHAMPS.';
  header("location:gestion_user.php?aff_reponse_fausse=".$reponse);
}


?>
