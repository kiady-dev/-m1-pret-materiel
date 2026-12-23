<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = trim($_GET['q'] ?? '');

$stmt = $pdo->prepare( "SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");

$stmt->execute(['%' . $q . '%']);

$equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$titre = "Liste des équipements";
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2>Équipements</h2>
      <form method="GET" action="liste.php" class="mb-3">
            <div class="input-group">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Rechercher un équipement..."
                    value="<?= e($q) ?>"
                >

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>

                <a href="liste.php" class="btn btn-secondary">
                    Réinitialiser
                </a>
            </div>
        </form>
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
<?php
require __DIR__ . '/inc/footer.php';
?>
