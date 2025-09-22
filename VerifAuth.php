<?php
include "Connecter.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['mail'];
    $password = $_POST['mdp'];

    // Use prepared statements to prevent SQL injection
    $stmt = $CON->prepare("SELECT * FROM client WHERE mail = ? AND mdp = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Login successful, redirect to reservation.php
        echo "<script>alert('Connexion réussie');</script>";
        header("Location: reservation.php");
        exit();
    } else {
        // Login failed, redirect to s'inscrire.php
        echo "<script>alert('Email ou Mot de passe incorrect.');</script>";
        header("Refresh: 2; URL=s'inscrire.php");
        exit();
    }

    $stmt->close();
}

$CON->close();
?>