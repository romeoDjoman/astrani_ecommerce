<?php
SESSION_START();
include('../connect_data.php');
  
        // Traitement de la nouvelle image
        if (!empty($_FILES["nouvelle_image"]["name"])) {
            $uploadDir = "img/logo/";
            $imageName = $_FILES["nouvelle_image"]["name"];
            $imageExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $allowedExtensions = array("jpg", "jpeg", "png", "gif");
            $maxFileSize = 15 * 1024 * 1024; // 15 Mo

            if (in_array(strtolower($imageExtension), $allowedExtensions) && $_FILES["nouvelle_image"]["size"] <= $maxFileSize) {
                $hash = md5($imageName . microtime()); // Créez un hachage unique basé sur le nom de fichier d'origine et microtime
                $uniqueFileName = $hash . '.' . $imageExtension;
                $imagePath = $uploadDir . $uniqueFileName;

                move_uploaded_file($_FILES["nouvelle_image"]["tmp_name"], $imagePath);

                require '../vendor/autoload.php';
                $manager = new \Intervention\Image\ImageManager(array('driver' => 'gd'));
                $image = $manager->make($imagePath);
                $image->resize(200, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $image->save($imagePath, 70);

                // Insérez le chemin de l'image dans la base de données
                $insertImageQuery = "UPDATE logo SET picture= :picture WHERE id ='1' ";
                $stmt = $bdd->prepare($insertImageQuery);
                $stmt->execute(array(
                  ':picture' =>  $imagePath
                ));
            }

            $reponse =  'Modifier réussir';
            header("location:fonts.php?aff_reponse=".$reponse);
        }
        else{
            $reponse =  'Remplissez tous les champs du formulaire svp.';
            header("location:fonts.php?aff_reponse_fausse=".$reponse);
        }

?>