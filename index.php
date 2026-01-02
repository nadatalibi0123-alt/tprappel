 <?php
require_once 'config/database.php';
verifierConnexion();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des Projets</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f0f0f0; }
   .header { background: #007bff; color: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
   .menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
   .card { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
   .card h3 { margin-top: 0; color: #007bff; }
   .card ul { padding-left: 20px; }
    .card a { color: #333; text-decoration: none; display: block; padding: 5px 0; }
    .card a:hover { color: #007bff; }
    .footer { margin-top: 30px; text-align: center; color: #666; }
    .logout { float: right; color: white; text-decoration: none; }
   </style>
</head>
<body>
<div class="header">
    <h1>Système de Gestion des Projets</h1>
    <p>Bienvenue <?php echo $_SESSION['user_name']; ?> | <a href="logout.php" class="logout">Déconnexion</a></p>
    </div>

    <div class="menu">
    <div class="card">
    <h3> Développeurs</h3>
<ul>
    <li><a href="developpeurs/liste_developpeurs.php">Liste des développeurs</a></li>
    <li><a href="developpeurs/ajout_developpeur.php">Ajouter un développeur</a></li>
</ul>
</div>
        
       <div class="card">
  <h3>Projets</h3>
<ul>
 <li><a href="projets/liste_projets.php">Liste des projets</a></li>
   <li><a href="projets/ajout_projet.php">Ajouter un projet</a></li>
</ul>
     </div>
        
<div class="card">
<h3> Technologies</h3>
<ul>
    <li><a href="technologies/liste_technologies.php">Liste des technologies</a></li>
 <li><a href="technologies/ajout_technologie.php">Ajouter une technologie</a></li>
 </ul>
</div>
        
      <div class="card">
        <h3> Affectations</h3>
        <ul>
<li><a href="affectations/liste_affectations.php">Liste des affectations</a></li>
<li><a href="affectations/ajout_affectation.php">Nouvelle affectation</a></li>
  </ul>
   </div>
    </div>
  
   
</body>
</html>