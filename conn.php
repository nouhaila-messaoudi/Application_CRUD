<?php
$dsn = "mysql:host=localhost;port=3306;dbname=gestion_etudiants;charset=utf8";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass);
    
} catch (PDOException $e) {
    die('Erreur : ' . $e->getMessage());
}
?>