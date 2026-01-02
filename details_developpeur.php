 <?php
require_once '../config/database.php';
verifierConnexion();

$id = $_GET['id'];


$query = "SELECT * FROM developpeurs WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$id]);
$developpeur = $stmt->fetch(PDO::FETCH_ASSOC);


$query2 = "SELECT p.titre, p.statut, a.role, a.date_affectation 
    FROM affections a 
    JOIN projets p ON a.projet_id = p.id 
    WHERE a.developpeur_id = ?";
$stmt2 = $conn->prepare($query2);
$stmt2->execute([$id]);
$projets = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Détails du Développeur</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .info-developpeur { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
    .liste-projets { background: white; padding: 20px; border-radius: 5px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
 <h2> Détails du Développeur</h2>
<a href="liste_developpeurs.php">← Retour à la liste</a>
<div class="info-developpeur">
    <h3>Informations Personnelles</h3>
    <p><strong>Nom:</strong> <?php echo htmlspecialchars($developpeur['nom']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($developpeur['email']); ?></p>
    <p><strong>Spécialité:</strong> <?php echo htmlspecialchars($developpeur['specialite']); ?></p>
    <p><strong>Date d'inscription:</strong> <?php echo $developpeur['date_creation']; ?></p>
    </div>

<div class="liste-projets">
    <h3>Projets Assignés</h3>
    <?php if(count($projets) > 0): ?>
    <table>
    <tr>
    <th>Titre du Projet</th>
        <th>Statut</th>
        <th>Rôle</th>
        <th>Date d'Affectation</th>
    </tr>
    <?php foreach($projets as $projet): ?>
      <tr>
    <td><?php echo htmlspecialchars($projet['titre']); ?></td>
    <td><?php echo $projet['statut']; ?></td>
    <td><?php echo $projet['role']; ?></td>
    <td><?php echo $projet['date_affectation']; ?></td>
    </tr>
<?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Aucun projet assigné.</p>
<?php endif; ?>
 </div>
</body>
</html>