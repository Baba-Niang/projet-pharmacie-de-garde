<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Garde.php';
require_once __DIR__ . '/../../classes/Categorie.php';
verifierRole(Role::ADMINISTRATEUR);

$pharmacies = Pharmacie::listerAvecProprietaire();
$gardes     = Garde::listerAVenirToutes();
$categories = Categorie::listerToutes();
$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Enregistrement réussi.</div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="publier_garde.php" class="btn btn-success">Publier une garde</a>
    <a href="ajouter_pharmacie.php" class="btn btn-outline-success">+ Pharmacie</a>
    <a href="ajouter_proprietaire.php" class="btn btn-outline-success">+ Propriétaire</a>
    <a href="ajouter_agent.php" class="btn btn-outline-success">+ Agent</a>
    <a href="ajouter_categorie.php" class="btn btn-outline-success">+ Catégorie</a>
</div>

<h1 class="h4">Gardes publiées</h1>
<table class="table table-bordered bg-white mb-4">
    <thead class="table-success"><tr><th>Pharmacie de garde</th><th>Du</th><th>Au</th></tr></thead>
    <tbody>
    <?php foreach ($gardes as $g): ?>
        <tr>
            <td><?= htmlspecialchars($g['nom']) ?></td>
            <td><?= date('d/m/Y', strtotime($g['datedebut'])) ?></td>
            <td><?= date('d/m/Y', strtotime($g['datefin'])) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2 class="h4">Pharmacies</h2>
<table class="table table-bordered bg-white">
    <thead class="table-success">
        <tr><th>Nom</th><th>Adresse</th><th>Téléphone</th><th>Propriétaire</th></tr>
    </thead>
    <tbody>
    <?php foreach ($pharmacies as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['adresse']) ?></td>
            <td><?= htmlspecialchars($p['telephone']) ?></td>
            <td><?= htmlspecialchars($p['proprietaire']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<h2 class="h4 mt-4">Catégories de médicaments</h2>
<p>
    <?php foreach ($categories as $c): ?>
        <span class="badge bg-success fs-6 me-1 mb-1"><?= htmlspecialchars($c['libelle']) ?></span>
    <?php endforeach; ?>
</p>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
