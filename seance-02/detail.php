<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Détail équipement | Prêt de matériel</title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
      <div class="container"> 
        <h1>Prêt de matériel</h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="liste.php">Equipements</a>
                </li>
            </ul>
        </div>
      </div>
    </nav>
  </header>

  <div> <a href="liste.php" class="btn btn-secondary m-3">← Retour à la liste</a> </div>

  <main class="container my-4">
    <h2>Détail de l'équipement</h2>
              <div class="card mb-4">
                <div class="card-body">

                    <h3 class="card-title">
                        VP-001 · Vidéoprojecteur
                        <span class="badge text-bg-success">Disponible</span>
                    </h3>

                    <p class="card-text">
                        Salle B12 · acheté en 2023
                    </p>

                    <a href="formulaire.html" class="btn btn-primary">
                        Emprunter
                    </a>

                </div>
            </div>
  
    <div class="mb-3">
      <h2>Historique des prêts</h2>
        <ul class="list-group">
          <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
          <li class="list-group-item">Rasoa  · 03/11 → 05/11</li>
        </ul>
    </div>
    
    

  </main>

  <footer>
    <p class="text-center">© 2026 ITUniversity</p>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
