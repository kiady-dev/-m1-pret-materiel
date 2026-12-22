<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible"')->fetchAll();
?>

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
         <?php if (empty($equipements)): ?>
          <tr>
            <td colspan="4" class="text-center">Aucun équipement trouvé.</td>
          </tr>
  
        <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td>
              <?php if ($eq['etat'] === 'Disponible'): ?>
                <span class="badge text-bg-success"><?= e($eq['etat']) ?></span>
            </td>
            <td>
              <?php elseif ($eq['etat'] === 'Prêté'): ?>
                <span class="badge text-bg-warning"><?= e($eq['etat']) ?></span>
              <?php else: ?>
                <span class="badge text-bg-secondary"><?= e($eq['etat']) ?></span>
              <?php endif; ?>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

  <footer>
    <p class="text-center">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
