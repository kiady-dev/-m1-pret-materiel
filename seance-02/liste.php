<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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
                    <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                </li>
            </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><button type="button" class="btn btn-outline-info">Voir</button></td>
        </tr>
        <tr>
          <td>VP-002</td><td>Haut Parleur</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><button type="button" class="btn btn-outline-info">Voir</button></td>
        </tr>
        <tr>
          <td>VP-003</td><td>Souris</td>
          <td><span class="badge text-bg-danger">Prêté</span></td>
          <td><button type="button" class="btn btn-outline-info">Voir</button></td>
        </tr>
        <tr>
          <td>VP-004</td><td>Moniteur</td>
          <td><span class="badge text-bg-warning">En panne</span></td>
          <td><button type="button" class="btn btn-outline-info">Voir</button></td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer>
    <p class="text-center">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
