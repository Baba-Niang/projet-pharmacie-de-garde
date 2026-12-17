<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Garde.php';
require_once __DIR__ . '/../../classes/Utilisateur.php';
verifierRole(Role::PROPRIETAIRE);

$idProprietaire = (int) $_SESSION['idUtilisateur'];
$pharmacies = Pharmacie::listerParProprietaire($idProprietaire);
$agents     = Utilisateur::listerAgentsDuProprietaire($idProprietaire);

$titre = 'Espace Propriétaire';
require __DIR__ . '/../../includes/entete.php';
?>
<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Enregistrement réussi.</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Mes pharmacies</h1>
    <div>
        <a href="ajouter_agent.php" class="btn btn-outline-success">+ Agent</a>
        <a href="publier_garde.php" class="btn btn-success">Publier une garde</a>
    </div>
</div>

<div class="row g-3 mb-4">
<?php foreach ($pharmacies as $p): ?>
    <?php $enCours = Garde::consulterGardeEnCours((int) $p['idpharmacie']); ?>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5"><?= htmlspecialchars($p['nom']) ?></h2>
                <p class="mb-2 text-muted"><?= htmlspecialchars($p['adresse']) ?> — <?= htmlspecialchars($p['telephone']) ?></p>
                <?php if ($enCours): ?>
                    <span class="badge bg-success">De garde jusqu'au <?= date('d/m/Y', strtotime($enCours->getDateFin())) ?></span>
                <?php else: ?>
                    <span class="badge bg-secondary">Pas de garde aujourd'hui</span>
                <?php endif; ?>

                <h3 class="h6 mt-3">Gardes publiées à venir</h3>
                <ul class="mb-0">
                <?php foreach (Garde::listerAVenir((int) $p['idpharmacie']) as $g): ?>
                    <li>du <?= date('d/m/Y', strtotime($g['datedebut'])) ?> au <?= date('d/m/Y', strtotime($g['datefin'])) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<h2 class="h5">Mes agents</h2>
<table class="table table-bordered bg-white">
    <thead class="table-success"><tr><th>Nom</th><th>Login</th><th>Pharmacie</th></tr></thead>
    <tbody>
    <?php foreach ($agents as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></td>
            <td><?= htmlspecialchars($a['login']) ?></td>
            <td><?= htmlspecialchars($a['pharmacie']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
