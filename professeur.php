<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomform = $_POST['nom'];
    $prenomform = $_POST['prenom'];
    $adresseform = $_POST['adresse'];
    $telephoneform = $_POST['telephone'];
    $niveau = $_POST['niveau'];

    echo "Nom: $no mform, Prénom: $prenomform, Adresse: $adresseform, Téléphone: $telephoneform, Niveau: $niveau";

    $insert = "INSERT INTO proffesseur1 (nom, prenom, adresse, telephone, niveau) 
               VALUES ('$nomform','$prenomform','$adresseform','$telephoneform','$niveau')";

    if ($conn->exec($insert)) {
        echo "<script>alert('Enregistrement réussi')</script>";
    } else {
        echo "<script>alert('Échec de l’enregistrement')</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Professeur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="professeur.php" method="POST">
        <h1>Enregistrer les professeurs</h1>
        <div class="column">Nom <input type="text" name="nom" required></div>
        <div class="column">Prénom <input type="text" name="prenom" required></div>
        <div class="column">Adresse <input type="text" name="adresse" required></div>
        <div class="column">Téléphone <input type="number" name="telephone" required></div>
        <div class="column">Niveau <input type="text" name="niveau" required></div>
        <button type="submit" name="save">Save</button>
    </form>
</body>
</html>
