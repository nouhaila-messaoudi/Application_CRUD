<?php
session_start();
if(!isset($_SESSION['user'])){
   header("Location: login.php");
   exit();
}
?>

<DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestion Étudiants</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background: #f6f7fb; }
    .card { border: 0; border-radius: 16px; }
    .shadow-soft { box-shadow: 0 10px 30px rgba(0,0,0,.08); }
    .form-label { font-weight: 600; }
    .table thead th { white-space: nowrap; }
    .badge-soft {
      background: rgba(13,110,253,.10);
      color: #0d6efd;
      border: 1px solid rgba(13,110,253,.18);
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="container py-4 py-md-5">

    <div class="row justify-content-center">
      <div class="col-lg-10">

        <!-- HEADER -->
      <div class="header-box d-flex align-items-center justify-content-between mb-4 shadow-soft">
  <div>
    <h1 class="h3 mb-1 section-title">Gestion des Étudiants</h1>
    <div class="text-muted">Ajouter un étudiant puis afficher la liste</div>
  </div>

  <div class="d-flex align-items-center gap-2">
    <span class="badge badge-soft rounded-pill px-3 py-2">
      Formulaire + Tableau
    </span>

    <a href="logout.php" class="btn btn-outline-danger btn-sm">
      🚪 Déconnexion
    </a>
    <div class="header-box d-flex align-items-center justify-content-between mb-4 shadow-soft">
  </div>
  </div>
</div>


        <!-- FORM CARD -->
        <div class="card shadow-soft mb-4">
          <div class="card-body p-4 p-md-5">
            <h2 class="h5 mb-3">Ajouter un étudiant</h2>

            <!-- Remplace action="insert_etudiant.php" par ton fichier PHP -->
            <form action="insert.php" method="POST" class="needs-validation" novalidate>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label" for="cin_etudiant">CIN</label>
                  <input
                    type="text"
                    class="form-control"
                    id="cin_etudiant"
                    name="cin_etudiant"
                    maxlength="10"
                    placeholder="Ex: AB123456"
                    required
                  />
                  <div class="invalid-feedback">Veuillez saisir le CIN.</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label" for="nom_etudiant">Nom</label>
                  <input
                    type="text"
                    class="form-control"
                    id="nom_etudiant"
                    name="nom_etudiant"
                    placeholder="Nom"
                    required
                  />
                  <div class="invalid-feedback">Veuillez saisir le nom.</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label" for="prenom_etudiant">Prénom</label>
                  <input
                    type="text"
                    class="form-control"
                    id="prenom_etudiant"
                    name="prenom_etudiant"
                    placeholder="Prénom"
                    required
                  />
                  <div class="invalid-feedback">Veuillez saisir le prénom.</div>
                </div>

                <div class="col-md-12">
                  <label class="form-label" for="filiere">Filière</label>
                  <select class="form-select" id="filiere" name="filiere" required>
                    <option value="" selected disabled>Choisir une filière...</option>
                    <option value="Développement Digital">Développement Digital</option>
                    <option value="Digital Design">Digital Design</option>
                    <option value="Réseaux & Sécurité">Réseaux & Sécurité</option>
                    <option value="Management Hôtelier">Management Hôtelier</option>
                  </select>
                  <div class="invalid-feedback">Veuillez sélectionner une filière.</div>
                </div>
              </div>

              <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                  Enregistrer
                </button>
                <button type="reset" class="btn btn-outline-secondary px-4">
                  Vider
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card shadow-soft">
          <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
              <h2 class="h5 mb-0">Liste des étudiants</h2>

              <!-- optionnel : recherche front (simple) -->
              <div class="input-group" style="max-width: 320px;">
                <span class="input-group-text">🔎</span>
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher...">
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0" id="studentsTable">
                <thead class="table-light">
                  <tr>
                   
                    <th>CIN</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Filière</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>

                <tbody>

               <?php
                    require_once "conn.php"; 

                    $stm = $pdo->prepare("SELECT * FROM etudiants");
                    $stm->execute();
                    $stm->setFetchMode(PDO::FETCH_ASSOC);

                    while ($etudiants = $stm->fetch()) {
                        echo '<tr>
                    
                    <td>'.$etudiants['cin_etudiant'].'</td>
                    <td>'.$etudiants['nom_etudiant'].'</td>
                    <td>'.$etudiants['prenom_etudiant'].'</td>
                    <td><span class="badge text-bg-primary">'.$etudiants['filiere'].'</span></td>
                    <td class="text-end">
                        <a href="afficher.php?id='.$etudiants['id_etudiant'].'" class="btn btn-info btn-sm">Afficher</a>
                        <a href="modifier.php?id='.$etudiants['id_etudiant'].'" class="btn btn-warning btn-sm">Modifier</a>
                        <a href="supprimer.php?id='.$etudiants['id_etudiant'].'" class="btn btn-danger btn-sm">Supprimer</a>
                    </td>

                
                  </tr>';
      
                    }
?>

                  <!-- Exemple statique : à remplacer par un foreach PHP -->
                  

                  
                </tbody>
              </table>
            </div>

            
        </div>

      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Validation Bootstrap (front)
    (() => {
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();

    // Recherche simple dans le tableau (optionnel)
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('studentsTable');
    searchInput?.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase().trim();
      const rows = table.querySelectorAll('tbody tr');
      rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  </script>
</body>
</html>