 <?php
session_start();
if(isset($_SESSION['user_id'])) {
header("Location: index.php");
 exit();
}


$users = [
['id' => 1, 'email' => 'admin@test.com', 'password' => '123456', 'nom' => 'Admin']
];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
$email = $_POST['email'];
$password = $_POST['password'];
    
  foreach($users as $user) {
    if($user['email'] == $email && $user['password'] == $password) {
     $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['nom'];
      header("Location: index.php");
       exit();
}
}
    
  $error = "Invalid email or password";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; }
    .login-box { width: 300px; margin: 100px auto; padding: 20px; background: white; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    input { width: 90%; padding: 10px; margin: 10px 0; }
    button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 3px; }
    .error { color: red; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Connexion</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
     <form method="POST">
<input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
 <button type="submit">Se connecter</button>
</form>
<p><small>Pour tester: admin@test.com / 123456</small></p>
    </div>
</body>
</html>