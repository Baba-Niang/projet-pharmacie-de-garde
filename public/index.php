<?php
// Page d'accueil du visiteur (pas de connexion) :
// liste des pharmacies, celles de garde aujourd'hui en premier, + recherche.
require_once __DIR__ . '/../classes/Pharmacie.php';

$motCle     = trim($_GET['motCle'] ?? '');
$pharmacies = Pharmacie::rechercherPharmacie($motCle);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacies de garde - Diamniadio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-3">
    <span class="navbar-brand">Pharmacies de garde - Diamniadio</span>
    <a href="connexion.php" class="btn btn-outline-light btn-sm">Espace professionnel</a>
</nav>

<div class="container my-4">
    <h1 class="h4 mb-3">Trouver une pharmacie</h1>

    <!-- Formulaire de recherche (GET : le mot clé apparaît dans l'adresse) -->
    <form method="get" class="d-flex gap-2 mb-4">
        <input type="text" name="motCle" class="form-control" placeholder="Nom ou adresse"
               value="<?= htmlspecialchars($motCle) ?>">
        <button class="btn btn-success">Rechercher</button>
    </form>

    <?php if (count($pharmacies) === 0): ?>
        <div class="alert alert-warning">Aucune pharmacie trouvée.</div>
    <?php endif; ?>

    <div class="row g-3">
        <?php foreach ($pharmacies as $p): ?>
            <?php $deGarde = $p['datefin'] !== null; ?>
            <div class="col-md-4">
                <div class="card h-100 <?= $deGarde ? 'border-success border-2' : '' ?>">
                    <div class="card-body">
                        <?php if ($deGarde): ?>
                            <span class="badge bg-success mb-2">
                                De garde jusqu'au <?= date('d/m/Y', strtotime($p['datefin'])) ?>
                            </span>
                        <?php endif; ?>
                        <h2 class="h5"><?= htmlspecialchars($p['nom']) ?></h2>
                        <p class="mb-1"><?= htmlspecialchars($p['adresse']) ?></p>
                        <p class="mb-0">Tél : <?= htmlspecialchars($p['telephone']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
