<?php
 //affichage des message des script php les:reponse
if (isset($_GET['aff_reponse']) OR isset($_GET['aff_reponse_fausse'])) {
    if (isset($_GET['aff_reponse'])) {
  // On affiche le message
echo'<p id="reponse" class="text_admin_succes">'.$_GET['aff_reponse'].
// On l'efface 5 secondes plus tard    
     '<script type="text/javascript">
setTimeout( function(){
    var oMsg = document.getElementById(\'reponse\');
    oMsg.style.display = \'none\';
  }, 16000);
</script> 

 </p>';
}
else{
  // On affiche le message
echo'<p id="reponse_fausse" class="text_admin_echec">'.$_GET['aff_reponse_fausse'].
// On l'efface 5 secondes plus tard    
     '<script type="text/javascript">
setTimeout( function(){
    var oMsg = document.getElementById(\'reponse_fausse\');
    oMsg.style.display = \'none\';
  }, 16000);
</script> 

 </p>';
   }

 }
?>