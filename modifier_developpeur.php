<?php
session_start();
include 'config/session.php';
include 'config/database.php';

$id = $_GET['id'];
$sql = "SELECT * FROM developpeurs WHERE id = $id";
$result = $conn->query($sql);
$dev = $result->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
 $nom = $_POST['nom'];
  $email = $_POST['email'];
  $specialite = $_POST['specialite'];
    
 $sql = "UPDATE developpeurs SET 
    nom = '$nom', 
     email = '$email', 
    specialite = '$specialite' 
      WHERE id = $id";
    
if($conn->exec($sql)) {
   header("Location: details_developpeur.php?id=$id");
}
}
?>
<!DOCTYPE html>
<html> 
<head>
 <title>Modifier Développeur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <h1>Modifier le Développeur</h1>
    
 <form method="POST">
    <p>Nom: <input type="text" name="nom" value="<?php echo $dev['nom']; ?>" required></p>
     <p>Email: <input type="email" name="email" value="<?php echo $dev['email']; ?>" required></p>
     <p>Spécialité: <input type="text" name="specialite" value="<?php echo $dev['specialite']; ?>"></p>
        
    <button type="submit">Modifier</button>
</form>
    
 <p><a href="details_developpeur.php?id=<?php echo $id; ?>">Retour aux details</a></p>
</body>
</html>