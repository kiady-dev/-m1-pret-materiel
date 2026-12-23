<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM equipements WHERE id = ?"
);

$stmt->execute([$id]);

$equipement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$equipement) {
    http_response_code(404);
    die("Erreur 404 : équipement introuvable.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM prets
     WHERE equipement_id = ?
     ORDER BY date_sortie DESC"
);

$stmt->execute([$id]);

$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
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
                        <?= e($equipement['reference']) ?> . <?= e($equipement['designation']) ?>

                        <?php if ($equipement['etat'] === 'Disponible'): ?>
                            <span class="badge text-bg-success"><?= e($equipement['etat']) ?></span>
                        <?php elseif ($equipement['etat'] === 'Prêté'): ?>
                            <span class="badge text-bg-warning"><?= e($equipement['etat']) ?></span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary"><?= e($equipement['etat']) ?></span>
                        <?php endif; ?>
                    </h3>

                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                      class="btn btn-primary">
                        Emprunter
                    </a>
                    <?php else: ?>
                        <span class="badge text-bg-secondary">Non disponible</span>
                    <?php endif; ?>

                </div>
            </div>
  
    <div class="mb-3">
      <h2>Historique des prêts</h2>
        <ul class="list-group">
          <?php foreach ($prets as $pret): ?>
                <li class="list-group-item">

                    <strong><?= e($pret['emprunteur']) ?></strong>
                    · Sortie : <?= e($pret['date_sortie']) ?>
                    · Retour prévu : <?= e($pret['date_retour_prevue']) ?>
                    · Retour effectif :

                    <?php if ($pret['date_retour_effective']): ?>
                        <?= e($pret['date_retour_effective']) ?>
                    <?php else: ?>
                        Non retourné
                    <?php endif; ?>

                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    

  </main>

  <footer>
    <p class="text-center">© 2026 ITUniversity</p>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
