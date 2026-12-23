<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Méthode non autorisée.");
}

$pret_id = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);

if (!$pret_id || $pret_id <= 0) {
    http_response_code(400);
    die("Identifiant de prêt invalide.");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL");

    $stmt->execute([$pret_id]);
    $pret = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pret) {
        throw new Exception("pret introuvable ou deja retourner");
    }

    $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL");

    $stmt->execute([
        date('Y-m-d'),
        $pret_id
    ]);

    $stmt = $pdo->prepare(
        "UPDATE equipements
         SET etat = 'Disponible'
         WHERE id = ?"
    );

    $stmt->execute([$pret['equipement_id']]);

    $pdo->commit();

    header('Location: detail.php?id=' . (int) $pret['equipement_id']);
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);
    die("Impossible d'enregistrer le retour : " . e($e->getMessage()));
}