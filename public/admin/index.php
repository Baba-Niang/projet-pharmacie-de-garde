<?php
require_once __DIR__ . '/../../includes/auth.php';
verifierRole(Role::ADMINISTRATEUR); // seul ce rôle peut ouvrir cette page
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success px-3">
    <span class="navbar-brand">Espace Administrateur</span>
    <a href="../deconnexion.php" class="btn btn-outline-light btn-sm">Se déconnecter</a>
</nav>
<div class="container mt-4">
    <h1 class="h4">Bienvenue <?= htmlspecialchars($_SESSION['nomComplet']) ?></h1>
</div>
</body>
</html>
