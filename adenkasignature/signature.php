<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Signature</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
</head>
<body>
  <style>
             body {
                  align-items: center;
                  background-color: #000;
                  display: flex;
                  justify-content: center;
                  height: 100vh;
                }

                .form {
                  background-color: #15172b;
                  border-radius: 20px;
                  box-sizing: border-box;
                  height: 230px;
                  padding: 20px;
                  width: 430px;
                }

                .submit {
                  background-color: #FFB266;
                  border-radius: 12px;
                  border: 0;
                  box-sizing: border-box;
                  color: #eee;
                  cursor: pointer;
                  font-size: 18px;
                  height: 50px;
                  margin-top: 38px;
                  outline: 0;
                  text-align: center;
                  width: 100%;
                }

                .submit:active {
                  background-color: #06b;
                }

                .retour {
                  background-color: #FF0000;
                  border-radius: 10px;
                  border: 0;
                  box-sizing: border-box;
                  color: #eee;
                  cursor: pointer;
                  font-size: 18px;
                  height: 40px;
                  margin: 10px;
                  outline: 0;
                  text-align: center;
                
                }

                .logout{
                  display:inline-block;
                  margin-top:130px;
                  color: #dc2f55;
                  text-decoration:none;

                }
                
                .logout:hover{
                  
                  color:rgb(182, 6, 44);
                  text-decoration: underline;

                }
                


  </style>

 
  <!-- Le reste du contenu -->
 
  <div class="form">

  <?php
              if(isset($_POST['nom'],$_POST['fonction'],$_POST['contact'],$_POST['tel'],$_POST['email'])){
                
                  $nom = $_POST['nom'];
                  $fonction = $_POST['fonction'];
                  $contact = $_POST['contact'];
                  $tel = $_POST['tel'];
                  $email = $_POST['email'];
                  $image = imagecreatefrompng('image.png');
                  $white = imagecolorallocate($image, 255, 255, 255);
                  $green = imagecolorallocate($image, 0, 102, 0);
                  $black = imagecolorallocate($image, 0, 0, 0);
                  $fonctionColor = imagecolorallocate($image, 255, 178, 102);
                  $fontSize = 17;  //  20; //250
                  $angleRotation = 0;
                //  $x1= 196;
                  $font = "HelveticaNeue.ttc";
                  $fontBold = "HelveticaNeueBold.otf";
                  $fontItalic = "HelveticaNeueItalic.ttf";
                  // Limite le nombre de caractères du nom
                   //17
                  if (strlen($nom) > 27) {
                    $nom = substr($nom, 0, 27) . '.';
                }

            
                // Function to calculate centered X position
                function getCenteredXPosition($fontSize, $angleRotation, $font, $text, $imageWidth) {
                    $textBox = imagettfbbox($fontSize, $angleRotation, $font, $text);
                    $textWidth = $textBox[2] - $textBox[0];
                    return ($imageWidth / 2) - ($textWidth / 2);
                }
                
                // Calcul la taille de l'image
                $imageWidth = imagesx($image);
               
                $x_nom = getCenteredXPosition(50, 0, $fontBold, $nom, $imageWidth);
                $x_email = getCenteredXPosition($fontSize, 0, $font, $email, $imageWidth);
                $x_contact = getCenteredXPosition($fontSize, 0, $font, $contact, $imageWidth);
                $x_tel = getCenteredXPosition($fontSize, 0, $font, $tel, $imageWidth);
                $x_phone = getCenteredXPosition($fontSize, 0, $font, $tel, $imageWidth);
                
                $fonctionText = $fonction;
                $x_fonction = getCenteredXPosition(25, 0, $fontItalic, $fonctionText, $imageWidth);
                
                // Calcul de la taille des boxes
                $textBox = imagettfbbox(25, 0, $font, $fonctionText);
                $textWidth = $textBox[2] - $textBox[0];
                $textHeight = $textBox[1] - $textBox[7];
                
                // Draw the text
                imagettftext($image, 50, $angleRotation, $x_nom, 170, $white, $fontBold, $nom);
                
                // Dessin des lignes
                $linePadding = 40; // Ajuste la longueur des lignes
                $lineY = 225 - ($textHeight / 4); // Ajuste la position verticale des lignes
                
                // Creatrion de ligne
                imageline($image, $x_fonction - $linePadding, $lineY, $x_fonction - 10, $lineY, $fonctionColor); // ligne droite
                imageline($image, $x_fonction + $textWidth + 10, $lineY, $x_fonction + $textWidth + $linePadding, $lineY, $fonctionColor); // ligne gauche
                
                // Draw the text  30
                imagettftext($image, 25, $angleRotation, $x_fonction+5, 225, $fonctionColor, $fontItalic, $fonctionText);
                imagettftext($image, $fontSize, $angleRotation, 190, 369, $white, $font, $email);
                imagettftext($image, $fontSize, $angleRotation, $x_contact + 10, 270, $white, $font, $contact);
                imagettftext($image, $fontSize, $angleRotation, $x_tel + 10, 300, $white, $font, $tel);
                 imagettftext($image, $fontSize, $angleRotation, $x_phone + 10, 330, $white, $font, '+225 27 20 33 90 90');
              
                 
                 //header('Content-type: image/png');
                // imagepng($image);
                  imagepng($image,"signature_adenka.png");
                  imagedestroy($image);
                  
              }
      ?>

      <a href='http://127.0.0.1/adenkasignature/signature_adenka.png' download="signature-<?=$nom?>"><button type="text" class="submit">Téléchargez votre signature</button></a>
      <a href='http://127.0.0.1/adenkasignature/index.php'> Retour </a>

</body>
</html> 
    
    
    
    
    