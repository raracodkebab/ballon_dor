<?php
$host = "localhost";
$user = "root";          
$password = "";          
$database = "ballon_dor"; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Test de connexion
    // echo "<p style='color: green;'>Connexion réussie à la base de données !</p>";
} catch (PDOException $e) {
    die("<p style='color: red;'>Erreur de connexion : " . $e->getMessage() . "</p>");
}
?>

