<?php
session_start();
if(!isset($_SESSION['user'])){
   header("Location: login.php");
   exit();
}
?><?php
require_once "conn.php";
    if(isset($_GET["id"])){
        $id=$_GET["id"];
        
        
        $stm = $pdo->prepare("
        DELETE FROM etudiants
        WHERE id_etudiant = :id 
    ");

     $stm->execute([
        ":id" => $id
        
    ]);


    header("Location: accueil.php");
    
} else 
    echo "id étudiant manquant.";

?>*