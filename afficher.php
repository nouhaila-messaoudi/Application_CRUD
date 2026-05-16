<?php
session_start();
if(!isset($_SESSION['user'])){
   header("Location: login.php");
   exit();
}
?>
<?php
require_once "conn.php";

$ligneEtudiant = null;
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sel = $pdo->prepare("SELECT * FROM etudiants WHERE id_etudiant = :id");
    $sel->execute([":id" => $id]);
    $ligneEtudiant = $sel->fetch(PDO::FETCH_ASSOC);
}

if (!$ligneEtudiant) {
    header("Location: accueil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails Étudiant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
        }

        .card {
            border: none;
            border-radius: 16px;
        }

        .shadow-soft {
            box-shadow: 0 12px 28px rgba(0, 0, 0, .08);
        }

        .form-label {
            font-weight: 600;
            color: #6c757d;
        }

        .display-value {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            border-radius: 8px;
            min-height: 45px;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card shadow-soft">
                    <div class="card-body p-4 p-md-5">

                        <h1 class="h4 mb-2">Détails de l'étudiant</h1>
                        <p class="text-muted mb-4">
                            Consultation des informations enregistrées
                        </p>

                        <div class="mb-3">
                            <label class="form-label">CIN</label>
                            <div class="display-value"><?= $ligneEtudiant["cin_etudiant"] ?></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <div class="display-value"><?= $ligneEtudiant["nom_etudiant"] ?></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Prénom</label>
                            <div class="display-value"><?= $ligneEtudiant["prenom_etudiant"] ?></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Filière</label>
                            <div class="display-value">
                                <span class="badge bg-primary"><?= $ligneEtudiant["filiere"] ?></span>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="modifier_etudiant.php?id=<?= $ligneEtudiant['id_etudiant'] ?>" class="btn btn-warning px-4 text-white">
                                Modifier
                            </a>
                            <a href="accueil.php" class="btn btn-outline-secondary px-4">
                                Retour à la liste
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>