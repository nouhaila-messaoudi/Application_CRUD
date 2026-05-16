<?php
require_once "conn.php";

if (
    isset($_POST['id_etudiant']) &&
    isset($_POST["cin_etudiant"]) &&
    isset($_POST["nom_etudiant"]) &&
    isset($_POST["prenom_etudiant"]) &&
    isset($_POST["filiere"])
) {
    $id_mod = $_POST['id_etudiant'];
        $cin = $_POST['cin_etudiant'];
        $nom = $_POST['nom_etudiant'];
        $prenom = $_POST['prenom_etudiant'];
        $filiere = $_POST['filiere'];

  $stmt = $pdo->prepare("
    UPDATE etudiants 
    SET 
        cin_etudiant = :cin, 
        nom_etudiant = :nom, 
        prenom_etudiant = :prenom, 
        filiere = :filiere 
    WHERE id_etudiant = :id
");

$stmt->execute([
    ":cin"     => $cin,
    ":nom"     => $nom,
    ":prenom"  => $prenom,
    ":filiere" => $filiere,
    ":id"      => $id_mod
]);

header("Location: accueil.php");
        exit();
    }

?>