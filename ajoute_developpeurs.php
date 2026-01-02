 <?php
require_once '../config/database.php';
verifierConnexion();

$message = "";
$erreur = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
$nom = $_POST['nom'];
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$specialite = $_POST['specialite'];
$image = $_POST['image'] ?: "default.png";
    
 try {
     
 $check = $conn->prepare("SELECT id FROM developpeurs WHERE email = ?");
 $check->execute([$email]);
        
if($check->rowCount() > 0) {
   $erreur = "Email existe déjà";
} else {
          
$query = "INSERT INTO developpeurs (nom, email, mot_de_passe, specialite, image) 
  VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->execute([$nom, $email, password_hash($mot_de_passe, PASSWORD_DEFAULT), $specialite, $image]);
         
  $message = " Développeur ajouté avec succès!";
 }
} catch(PDOException $e) {
  $erreur = "Erreur: " . $e->getMessage();
 }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ajouter un Développeur</title>
 <style>
 body { font-family: Arial, sans-serif; padding: 20px; }
.form-container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
.success { background: #d4edda; color: #155724; padding: 10px; border-radius: 3px; }
.error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 3px; }
input, select { width: 95%; padding: 10px; margin: 10px 0; }
 button { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 3px; }
</style>
</head>
<body>
<div class="form-container">
<h2> Ajouter un Nouveau Développeur</h2>
<a href="liste_developpeurs.php">← Retour à la liste</a>
  <?php if($message): ?>
    <div class="success"><?php echo $message; ?></div>
<?php endif; ?>

 <?php if($erreur): ?>
<div class="error"><?php echo $erreur; ?></div>
<?php endif; ?>

<form method="POST">
 <input type="text" name="nom" placeholder="Nom complet" required>
 <input type="email" name="email" placeholder="Email" required>
 <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
 <input type="text" name="specialite" placeholder="Spécialité (ex: Frontend, Backend)">
 <input type="text" name="image" placeholder="URL de la photo (optionnel)">   
 <button type="submit">Ajouter Développeur</button>
 </form>
</div>
</body>
</html>