<?php
require_once '../config/database.php';
verifierConnexion();
$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
 $nom = $_POST['nom'];
$description = $_POST['description'];
    
try {
  $query = "INSERT INTO technologies (nom, description) VALUES (?, ?)";
 $stmt = $conn->prepare($query);
 $stmt->execute([$nom, $description]);
        
 $message = "Technologie ajoutée avec succès!";
 } catch(PDOException $e) {
     $message = "Erreur: " . $e->getMessage();
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ajouter une Technologie</title>
</head>
<body>
 <h2>Ajouter une Nouvelle Technologie</h2>
 <a href="liste_technologies.php">← Retour à la liste</a>
    
 <?php if($message): ?>
 <p><?php echo $message; ?></p>
 <?php endif; ?>
    
 <form method="POST">
 <p>
<label>Nom de la Technologie:</label><br>
<input type="text" name="nom" required>
    </p>
        
<p>
   <label>Description:</label><br>
    <textarea name="description" rows="4" cols="50"></textarea>
   </p>
        
  <button type="submit">Ajouter Technologie</button>
    </form>
</body>
</html>