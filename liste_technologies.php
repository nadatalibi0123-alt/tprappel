<?php
require_once '../config/database.php';
verifierConnexion();
$query = "SELECT t.*, COUNT(pt.projet_id) as nombre_projets 
   FROM technologies t 
    LEFT JOIN projet_technologie pt ON t.id = pt.technologie_id 
     GROUP BY t.id 
     ORDER BY t.nom";
$stmt = $conn->prepare($query);
$stmt->execute();
$technologies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des Technologies</title>
</head>
<body>
<h2> Liste des Technologies</h2>
<a href="../index.php">Accueil</a> | 
<a href="ajout_technologie.php"> Ajouter une Technologie</a>
<table border="1" style="width: 100%; border-collapse: collapse;">
 <tr>
<th>Nom</th>
<th>Projets</th>
<th>Actions</th>
</tr>
   <?php foreach($technologies as $tech): ?>
  <tr>
   <td><?php echo htmlspecialchars($tech['nom']); ?></td>
  <td><?php echo $tech['nombre_projets']; ?></td>
   <td>
    <a href="supprimer_technologie.php?id=<?php echo $tech['id']; ?>" onclick="return confirm('Supprimer cette technologie?')">Supprimer</a>
    </td>
</tr>
    <?php endforeach; ?>
</table>
</body>
</html>