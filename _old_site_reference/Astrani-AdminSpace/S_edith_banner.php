<?php
SESSION_START();
include('../connect_data.php');

if ( isset($_POST['titre']) AND isset($_POST['description']) AND isset($_FILES['produit']['tmp_name']) AND isset($_POST['lien']) ) {

   $titre=htmlspecialchars($_POST['titre']);
   $description=htmlspecialchars($_POST['description']);
   $lien=htmlspecialchars($_POST['lien']);

     if($_FILES['produit']['error']==0 ){   
                  if ($_FILES['produit']['size']<= 10000000){
                    $infosfichier1=pathinfo($_FILES['produit']['name']);
                    $extension_upload1=$infosfichier1['extension'];
                    $extensions_autorisees=array('jpg','jpeg','gif','png');
                      if(in_array($extension_upload1,$extensions_autorisees)){
                            $nouveau_nom = hash('sha256',(microtime().$_FILES['produit']['name'])).'.'.$extension_upload1;
                          move_uploaded_file($_FILES['produit']['tmp_name'],'img/slide/' .$nouveau_nom);
                          $chemin_acces_img_produit='img/slide/'.$nouveau_nom;

                            
                            $req = $bdd->prepare('UPDATE banner SET titre= :titre, description=:description, picture=:picture, lien=:lien ');
                            $req->execute(array(
                                  'titre' => $titre,
                                  'description' => $description,
                                  'picture' =>$chemin_acces_img_produit,
                                  'lien' =>$lien
                                     )); 

                            $reponse =  'BANNER AJOUTER AVEC SUCCESS';
                            header("location:gestion_slide.php?aff_reponse=".$reponse);

          }
          else{
            $reponse =  'CE FICHIER N\'EST PAS AUTORISE.';
          header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);
          }
      }
      else{
        $reponse =  'FICHIER TROP LOURD .';
      header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);
      }
  }
  else{
    $reponse =  'ERREUR DE CAHRGEMENT .';
  header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);  
  }
}
else{
  $reponse =  'VEUILLEZ REMPLIR TOUS LES CHAMPS DU FORMULAIRE.';
  header("location:gestion_slide.php?aff_reponse_fausse=".$reponse);
}



?>
