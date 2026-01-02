<?php
require_once '../config/database.php';
verifierConnexion();

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
 $titre = $_POST['titre'];
 $description = $_POST['description'];
 $type_projet = $_POST['type_projet'];
 $date_debut = $_POST['date_debut'];
 $date_fin = $_POST['date_fin'];
 $statut = $_POST['statut'];
    
 try {
    $query = "INSERT INTO projets (titre, description, type_projet, date_debut, date_fin, statut) 
     VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute([$titre, $description, $type_projet, $date_debut, $date_fin, $statut]);
        
    $message = " Projet ajouté avec succès!";
} catch(PDOException $e) {
     $message = "Erreur: " . $e->getMessage();
}
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Projet</title>
</head>
<body>
 <h2>Ajouter un Nouveau Projet</h2>
 <a href="liste_projets.php">← Retour à la liste</a>
    
 <?php if($message): ?>
 <p><?php echo $message; ?></p>
 <?php endif; ?>
    
<form method="POST">
   <p>
   <label>Titre du Projet:</label><br>
    <input type="text" name="titre" required>
    </p>
 <p>
    <label>Description:</label><br>
      <textarea name="description" rows="4" cols="50"></textarea>
  </p>
        
  <p>
    <label>Type de Projet:</label><br>
     <input type="text" name="type_projet" required>
     </p>
        
<p>
    <label>Date de Début:</label><br>
     <input type="date" name="date_debut">
    </p>
        
    <p>
  <label>Date de Fin:</label><br>
  <input type="date" name="date_fin">
</p>
        
 <p>
    <label>Statut:</label><br>
<select name="statut">
    <option value="en attente">En attente</option>
   <option value="en cours">En cours</option>
    <option value="termine">Terminé</option>
</select>
</p>
        
<button type="submit">Ajouter Projet</button>
</form>
</body>
</html>