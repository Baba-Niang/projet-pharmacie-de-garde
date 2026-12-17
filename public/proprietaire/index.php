<?php
// Cas d'utilisation : consulter la pharmacie de garde, consulter le stock, ajouter un médicament
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Garde.php';
verifierRole(Role::PROPRIETAIRE);

$pharmacies = Pharmacie::listerParProprietaire((int) $_SESSION['idUtilisateur']);
$titre = 'Espace Propriétaire';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Mes pharmacies</h1>
<div class="row g-3">
<?php foreach ($pharmacies as $p): ?>
    <?php $enCours = Garde::consulterGardeEnCours((int) $p['idpharmacie']); ?>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5"><?= htmlspecialchars($p['nom']) ?></h2>
                <p class="text-muted mb-2"><?= htmlspecialchars($p['adresse']) ?> — <?= htmlspecialchars($p['telephone']) ?></p>
                <?php if ($enCours): ?>
                    <span class="badge bg-success">De garde jusqu'au <?= date('d/m/Y', strtotime($enCours->getDateFin())) ?></span>
                <?php else: ?>
                    <span class="badge bg-secondary">Pas de garde aujourd'hui</span>
                <?php endif; ?>

                <h3 class="h6 mt-3">Gardes à venir</h3>
                <ul>
                <?php foreach (Garde::listerAVenir((int) $p['idpharmacie']) as $g): ?>
                    <li>du <?= date('d/m/Y', strtotime($g['datedebut'])) ?> au <?= date('d/m/Y', strtotime($g['datefin'])) ?></li>
                <?php endforeach; ?>
                </ul>
                <a href="stock.php?idPharmacie=<?= $p['idpharmacie'] ?>" class="btn btn-success btn-sm">Voir le stock</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
