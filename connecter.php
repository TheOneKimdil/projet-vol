<html> 
<head>
<title> Formulaire d'identification</title>
</head>

<?php
$SER="localhost";
$USER="root";
$PWD="";
$BD="reservation-vol";
$CON=new mysqli($SER,$USER,$PWD,$BD);
if($CON->connect_error){
  die("echec de la connection");
}
echo"connexion etablie";

?>

</html>