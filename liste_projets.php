<?php
require_once '../config/database.php';
verifierConnexion();

$query = "SELECT p.*, COUNT(a.id) as nombre_developpeurs 
 FROM projets p 
  LEFT JOIN affections a ON p.id = a.projet_id 
   GROUP BY p.id 
   ORDER BY p.date_creation DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Liste des Projets</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
   table { width: 100%; border-collapse: collapse; background: white; }
   th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    .statut-en-cours { background: #fff3cd; padding: 5px 10px; border-radius: 3px; }
    .statut-termine { background: #d4edda; padding: 5px 10px; border-radius: 3px; }
    .statut-en-attente { background: #f8d7da; padding: 5px 10px; border-radius: 3px; }
    </style>
</head>
<body>
<h2>Liste des Projets</h2>
<a href="../index.php">Accueil</a> | 
<a href="ajout_projet.php"> Ajouter un Projet</a>
    
<table>
<tr>
  <th>Titre</th>
<th>Type</th>
<th>Statut</th>
<th>Date de Fin</th>
<th>Développeurs</th>
<th>Actions</th>
</tr>
        
  <?php foreach($projets as $projet): ?>
<tr>
<td><?php echo htmlspecialchars($projet['titre']); ?></td>
  <td><?php echo htmlspecialchars($projet['type_projet']); ?></td>
 <td>
   <?php 
     $classe_statut = '';
    if($projet['statut'] == 'en cours') $classe_statut = 'statut-en-cours';
    if($projet['statut'] == 'termine') $classe_statut = 'statut-termine';
     if($projet['statut'] == 'en attente') $classe_statut = 'statut-en-attente';
    ?>
 <span class="<?php echo $classe_statut; ?>"><?php echo $projet['statut']; ?></span>
    </td>
    <td><?php echo $projet['date_fin']; ?></td>
    <td><?php echo $projet['nombre_developpeurs']; ?></td>
    <td>
<a href="details_projet.php?id=<?php echo $projet['id']; ?>">Détails</a>
<a href="modifier_projet.php?id=<?php echo $projet['id']; ?>">Modifier</a>
<a href="supprimer_projet.php?id=<?php echo $projet['id']; ?>" onclick="return confirm('Supprimer ce projet?')">Supprimer</a>
    </td>
</tr>
    <?php endforeach; ?>
    </table>
</body>
</html>