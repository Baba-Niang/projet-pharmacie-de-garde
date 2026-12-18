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
    <link href="assets/css/style.css?v=5" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark px-3">
    <!-- À gauche : logo + nom du site -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <img src="assets/img/logo.svg" alt="Logo pharmacie" class="logo">
        Pharmacies de garde
    </a>
    <!-- À droite : drapeau + accès professionnel -->
    <div class="d-flex align-items-center gap-3">
        <img src="assets/img/drapeau-senegal.svg" alt="Drapeau du Sénégal" title="Sénégal" class="drapeau">
        <a href="connexion.php" class="btn btn-outline-light btn-sm">Espace professionnel</a>
    </div>
</nav>

<!-- Bandeau d'accueil posé sur l'image de fond -->
<header class="hero container">
    <h1>Trouvez la pharmacie de garde<br>à Diamniadio</h1>
    <p>Les pharmacies ouvertes aujourd'hui, en un coup d'œil.</p>

    <!-- Recherche (GET : le mot clé apparaît dans l'adresse) -->
    <form method="get" class="recherche d-flex">
        <input type="text" name="motCle" class="form-control" placeholder="Nom ou adresse de la pharmacie"
               value="<?= htmlspecialchars($motCle) ?>">
        <button class="btn btn-success">Rechercher</button>
    </form>
</header>

<main class="container pb-2">
    <div class="panneau panneau-photo">
        <h2 class="h5 mb-4">
            <?= count($pharmacies) ?> pharmacie(s)
            <?= $motCle !== '' ? 'pour « ' . htmlspecialchars($motCle) . ' »' : '' ?>
        </h2>

        <?php if ($motCle !== ''): ?>
            <!-- Lien vers l'accueil sans mot-clé = toutes les pharmacies -->
            <a href="index.php" class="btn btn-outline-secondary btn-sm mb-4">&times; Effacer la recherche (voir toutes les pharmacies)</a>
        <?php endif; ?>

        <?php if (count($pharmacies) === 0): ?>
            <div class="alert alert-warning">Aucune pharmacie trouvée.</div>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($pharmacies as $p): ?>
                <?php $deGarde = $p['datefin'] !== null; ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 carte-pharmacie <?= $deGarde ? 'de-garde' : '' ?>">
                        <div class="card-body">
                            <?php if ($deGarde): ?>
                                <span class="badge bg-success badge-garde mb-3">
                                    De garde jusqu'au <?= date('d/m/Y', strtotime($p['datefin'])) ?>
                                </span>
                            <?php endif; ?>
                            <h3 class="h5"><?= htmlspecialchars($p['nom']) ?></h3>
                            <p class="mb-1">📍 <?= htmlspecialchars($p['adresse']) ?></p>
                            <p class="mb-0">📞 <?= htmlspecialchars($p['telephone']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<footer class="pied">© 2026 — Pharmacies de garde de Diamniadio</footer>
</body>
</html>
