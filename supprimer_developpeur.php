<?php
session_start();
include 'config/session.php';
include 'config/database.php';

$id = $_GET['id'];

if(isset($_POST['confirmer'])) {
    $sql = "DELETE FROM developpeurs WHERE id = $id";
    if($conn->exec($sql)) {
        header("Location: liste_developpeurs.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Supprimer Développeur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Supprimer le Développeur</h1>
    
    <p>Êtes-vous sûr de vouloir supprimer ce développeur?</p>
    
    <form method="POST">
        <button type="submit" name="confirmer">Oui, supprimer</button>
        <a href="liste_developpeurs.php">Non, annuler</a>
    </form>
</body>
</html>