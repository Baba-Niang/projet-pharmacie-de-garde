<?php
// En-tête commun des espaces connectés.
// Avant l'include : définir $titre ; $retour est facultatif (page précédente).
// Sur toute page autre que index.php, un bouton « Retour » est affiché.
$pageActuelle = basename($_SERVER['PHP_SELF']);
if (!isset($retour)) {
    $retour = 'index.php'; // par défaut : accueil de l'espace
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=5" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark px-3">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <img src="../assets/img/logo.svg" alt="Logo pharmacie" class="logo">
        <?= htmlspecialchars($titre) ?>
    </a>
    <div class="d-flex align-items-center gap-2 text-white">
        <img src="../assets/img/drapeau-senegal.svg" alt="Drapeau du Sénégal" title="Sénégal" class="drapeau me-1">
        <a href="index.php" class="btn btn-outline-light btn-sm">Accueil de l'espace</a>
        <a href="../index.php" class="btn btn-outline-light btn-sm">Voir le site</a>
        <span class="ms-2"><?= htmlspecialchars($_SESSION['nomComplet']) ?></span>
        <a href="../deconnexion.php" class="btn btn-light btn-sm">Se déconnecter</a>
    </div>
</nav>
<div class="container my-4">
<div class="panneau panneau-photo">
<?php if ($pageActuelle !== 'index.php'): ?>
    <a href="<?= htmlspecialchars($retour) ?>" class="btn btn-outline-secondary btn-sm mb-3">&larr; Retour</a>
<?php endif; ?>
