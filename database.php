 <?php
session_start();

$host = "localhost";
$dbname = "gestion_projets";
$username = "root";
$password = "";

try {
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
 $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    die("Connection error: " . $e->getMessage());
}
function verifierConnexion() {
if(!isset($_SESSION['user_id'])) {
header("Location: ../login.php");
exit();
    }
}
?>