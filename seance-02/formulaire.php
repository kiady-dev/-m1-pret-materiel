<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $equipement_id = $_POST['equipement'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');


    $erreurs = [];
    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if ($date_sortie === '' || $date_retour === '') {
        $erreurs[] = "Les deux dates sont obligatoires.";

    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    if ($equipement_id === '' || !ctype_digit((string) $equipement_id)) {

    $erreurs[] = "Veuillez sélectionner un équipement valide.";

} else {

    $stmt = $pdo->prepare(
        "SELECT id FROM equipements
         WHERE id = ? AND etat = 'Disponible'"
    );

    $stmt->execute([$equipement_id]);

    if (!$stmt->fetch()) {
        $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";
    }
}

if (empty($erreurs)) {

    try {

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie,
             date_retour_prevue, remarques)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $equipement_id,
            $emprunteur,
            $email,
            $date_sortie,
            $date_retour,
            $remarques
        ]);

        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Prêté'
             WHERE id = ? AND etat = 'Disponible'"
        );

        $stmt->execute([$equipement_id]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Cet équipement n'est plus disponible.");
        }

        $pdo->commit();

        header('Location: liste.php');
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $erreurs[] = "Impossible d'enregistrer le prêt.";
    }
}

} else {

    // L'utilisateur vient d'ouvrir la page.
    // On affiche le formulaire ici.

}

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
                    <a class="nav-link" href="liste.php">Equipements</a>
                </li>
            </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <?php if (!empty($erreurs)): ?>

        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>
        <form action="formulaire.php" method="post">
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" class="form-select" name="equipement">
        <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) e($eq['id']) ?>" 
            <?= isset($_GET['equipement']) && $_GET['equipement'] == $eq['id'] ? 'selected' : '' ?>>
                <?= e($eq['designation']) ?>
            </option>
        <?php endforeach; ?>
        </select>
        </div>

        <div class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                </div>
                <div class="col-md-6">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>

  </main>

  <footer>
    <p class="text-center">© 2026 ITUniversity</p>
  </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
