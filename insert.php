<?php
 require("conn.php");

if (
    isset($_POST["cin_etudiant"]) &&
    isset($_POST["nom_etudiant"]) &&
    isset($_POST["prenom_etudiant"]) &&
    isset($_POST["filiere"])
) {
    $cin     = $_POST["cin_etudiant"];
    $nom     = $_POST["nom_etudiant"];
    $prenom  = $_POST["prenom_etudiant"];
    $filiere = $_POST["filiere"];

    $stmt = $pdo->prepare("
        INSERT INTO etudiants 
        (cin_etudiant, nom_etudiant, prenom_etudiant, filiere)
        VALUES 
        (:cin, :nom, :prenom, :filiere)
    ");

    $stmt->execute([
        ":cin"     => $cin,
        ":nom"     => $nom,
        ":prenom"  => $prenom,
        ":filiere" => $filiere
    ]);

    header("Location:accueil.php");
} else {
    echo "Tous les champs sont requis.";
}
?>