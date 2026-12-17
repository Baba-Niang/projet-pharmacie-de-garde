<?php
// En-tête commun des espaces connectés. Avant l'include, définir $titre.
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success px-3">
    <a class="navbar-brand" href="index.php"><?= htmlspecialchars($titre) ?></a>
    <div class="text-white">
        <?= htmlspecialchars($_SESSION['nomComplet']) ?>
        <a href="../deconnexion.php" class="btn btn-outline-light btn-sm ms-2">Se déconnecter</a>
    </div>
</nav>
<div class="container my-4">
