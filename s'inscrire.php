<html> 
<head>
<title> Formulaire d'identification</title>
</head>

<body>
    <form action="lireclient.php" method="POST">
        <label> CIN: </label>
        <input type="text" name="CIN" id="CIN">
        <br>
        <label> Nom: </label>
        <input type="text" name="Nom" id="nom">
        <br>
        <label> Prenom: </label>
        <input type="text" name="Prenom" id="prenom">
        <br>
        <label> E-mail: </label>
        <input type="email" name="mail" id="mail">
        <br>
        <label> Mot de passe: </label>
        <input type="password" name="mdp" id="mdp">
        <br>
        <input type="submit" value="Envoyer">
        <input type="reset" value="Annuler">
    </form>
    <?php
include "connecter.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $CIN = $_POST['CIN'];
    $nom = $_POST['Nom'];
    $prenom = $_POST['Prenom'];
    $email = $_POST['mail'];
    $password = $_POST['mdp'];

    $sql = "INSERT INTO client (CIN, nom, prenom, mail, mdp) VALUES ('$CIN', '$nom', '$prenom', '$email', '$password')";
    if ($CON->query($sql) === TRUE) {
        echo "Nouvel enregistrement créé avec succès";
    } else {
        echo "Erreur : " . $sql . "<br>" . $CON->error;
    }
    $CON->close();
}
?>
</body>
</html>