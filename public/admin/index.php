<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
verifierRole(Role::ADMINISTRATEUR);

$pharmacies = Pharmacie::listerAvecProprietaire();
$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Enregistrement réussi.</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Pharmacies</h1>
    <div>
        <a href="ajouter_proprietaire.php" class="btn btn-outline-success">+ Propriétaire</a>
        <a href="ajouter_pharmacie.php" class="btn btn-success">+ Pharmacie</a>
    </div>
</div>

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
<?php require __DIR__ . '/../../includes/pied.php'; ?>
