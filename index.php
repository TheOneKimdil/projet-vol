<html> 
<head>
<title> Formulaire Login </title>
</head>

<body>
    
    <form action="VerifAuth.php" method="POST">
    <label> Login: </label>
    <input type="text" name="mail" id="mail" >
    <br>
    <label> M.d.p: </label>
    <input type="password" name="mdp" id="mdp" >
    <br>

    <input type="submit" value="Envoyer"  name="submit" >
    <input type="reset"  value=" Annler">
    <br>
    <a href="s'inscrire.php">Nouveau compte</a>
    </form>
    
<?php
include "connecter.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['mail'];
        $mdp = $_POST['mdp'];

        $sql = "select * from client WHERE mail = '$email' And mdp='$mdp' ";
        $result = $conn->query($sql);


        if ($result->num_rows > 0) {
            echo "<script>alert('connexion reussie')</script>";
            header("Location: reservation.php");
            exit();
        } 
        else{
            echo "<script>alert(' Email ou Mot de passe incorrect.');</script>";
        }
    
        }
        
    $CON->close();






    ?>

</body>
</html> 