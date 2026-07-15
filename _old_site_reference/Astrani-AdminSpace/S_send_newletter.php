<?php

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP ;

INCLUDE('../connect_data.php');

if (isset($_POST['letter'])) {
	
	$letter=htmlspecialchars($_POST['letter']);
	$objet=htmlspecialchars($_POST['objet']);
	$ekou=$bdd->query('SELECT * FROM newletter ORDER BY ID DESC ');
	while ($andre=$ekou->fetch()) {
	    
//script d'envoye de l'email....................................................................

//Load Composer's autoloader
require './PHPMailer/PHPMailer.php';
require './PHPMailer/Exception.php';
require './PHPMailer/SMTP.php';

//Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
     //Server settings
    $mail->SMTPDebug = 'SMTP::DEBUG_SERVER';                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.covartabj.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'services@covartabj.com';                     //SMTP username
    $mail->Password   = 'CovArt02:55';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

     //Recipients
    $mail->setFrom('services@covartabj.com', 'No-Reply');
    $mail->addAddress($andre['mail'], '');     //Add a recipient
    $mail->addReplyTo('Ibrahimwaizani20@gmail.com', 'Covart Abidjan');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/img/logo.png', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $objet;
    $mail->Body    = '<p style="font-family: sans-serif;"> <b style="color:blue;">Covart Abidjan</b> <br></p>';
    $mail->Body    .= '<p style="font-family: sans-serif;"> '.nl2br($letter).' <br></p>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

   $mail->send();

} catch (Exception $e) {
    $reponse =  'ERREUR SERVER MAIL.';
    header("location:index.php?aff_reponse_fausse=".$reponse);
}
//script d'envoye de l'email....................................................................
  
	
	$reponse =  'MESSAGE ENVOYE .';
    header("location:index.php?aff_reponse=".$reponse);
}
else{

  $reponse =  'REMPLISSER LE FORMULAIRE  .';
  header("location:index.php?aff_reponse_fausse=".$reponse);
}
?>