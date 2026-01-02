 <?php
require_once '../config/database.php';
verifierConnexion();

 
$query = "SELECT d.*, COUNT(a.id) as nombre_projets 
FROM developpeurs d 
LEFT JOIN affections a ON d.id = a.developpeur_id 
GROUP BY d.id 
ORDER BY d.nom";
$stmt = $conn->prepare($query);
$stmt->execute();
$developpeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Liste des Développeurs</title>
<style>
   body { font-family: Arial, sans-serif; padding: 20px; }
   .header { background: #28a745; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #f8f9fa; }
    .btn { padding: 8px 15px; text-decoration: none; border-radius: 3px; margin: 2px; display: inline-block; }
    .btn-view { background: #17a2b8; color: white; }
    .btn-edit { background: #ffc107; color: black; }
    .btn-delete { background: #dc3545; color: white; }
    .btn-add { background: #28a745; color: white; padding: 10px 20px; }
    .filters { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    input, select { padding: 8px; margin-right: 10px; }
    </style>
</head>
<body>
  <div class="header">
<h2>Liste des Développeurs</h2>
<a href="../index.php" style="color: white;"> Accueil</a> | 
<a href="ajout_developpeur.php" class="btn btn-add">Ajouter un Développeur</a>
</div>
<div class="filters">
<h3>Filtres de Recherche:</h3>
<form method="GET">
<input type="text" name="nom" placeholder="Nom du développeur">
<button type="submit">Rechercher</button>
</form>
</div>
    
<table>
  <tr>
  <th>ID</th>
 <th>Photo</th>
<th>Nom</th>
<th>Email</th>
<th>Spécialité</th>
<th>Projets</th>
<th>Actions</th>
</tr>
        
<?php foreach($developpeurs as $dev): ?>
 <tr>
 <td><?php echo $dev['id']; ?></td>
<td>
   <?php if($dev['image']): ?>
  <img src="<?php echo $dev['image']; ?>" width="50" height="50" style="border-radius: 50%;">
  <?php else: ?>
     <?php endif; ?>
</td>
  <td><?php echo htmlspecialchars($dev['nom']); ?></td>
    <td><?php echo htmlspecialchars($dev['email']); ?></td>
<td><?php echo htmlspecialchars($dev['specialite']); ?></td>
    <td><?php echo $dev['nombre_projets']; ?></td>
<td>
<a href="details_developpeur.php?id=<?php echo $dev['id']; ?>" class="btn btn-view">👁️ Détails</a>
 <a href="modifier_developpeur.php?id=<?php echo $dev['id']; ?>" class="btn btn-edit">✏️ Modifier</a>
 <a href="supprimer_developpeur.php?id=<?php echo $dev['id']; ?>" class="btn btn-delete" onclick="return confirm('Supprimer ce développeur?')">🗑️ Supprimer</a>
 </td>
</tr>
<?php endforeach; ?>
 </table>
</body>
</html>