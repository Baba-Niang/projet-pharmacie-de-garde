<?php
// Cas d'utilisation : consulter la pharmacie de garde, consulter le stock par catégorie
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Categorie.php';
verifierRole(Role::AGENT);

$idPharmacie = (int) $_SESSION['idPharmacie']; // l'agent ne voit QUE sa pharmacie

// Pharmacie(s) de garde aujourd'hui : celles qui ont une dateFin (voir rechercherPharmacie)
$deGarde = array_filter(Pharmacie::rechercherPharmacie(''), function ($p) {
    return $p['datefin'] !== null;
});

$idCategorie = ($_GET['categorie'] ?? '') !== '' ? (int) $_GET['categorie'] : null;
$stockPharmacie = Pharmacie::consulterStock($idPharmacie, $idCategorie);
$categories     = Categorie::listerToutes();

$titre = 'Espace Agent — ' . Pharmacie::nomDe($idPharmacie);
require __DIR__ . '/../../includes/entete.php';
?>
<div class="alert alert-success">
    <strong>De garde aujourd'hui :</strong>
    <?php if (count($deGarde) === 0): ?>
        aucune pharmacie.
    <?php else: ?>
        <?php foreach ($deGarde as $p): ?>
            <?= htmlspecialchars($p['nom']) ?> (<?= htmlspecialchars($p['adresse']) ?>, <?= htmlspecialchars($p['telephone']) ?>)
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<h1 class="h4 mb-3">Stock de ma pharmacie</h1>
<form method="get" class="d-flex gap-2 mb-3" style="max-width: 400px">
    <select name="categorie" class="form-select">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['idcategorie'] ?>" <?= $idCategorie === (int) $c['idcategorie'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-success">Filtrer</button>
</form>

<table class="table table-bordered bg-white">
    <thead class="table-success"><tr><th>Médicament</th><th>Catégorie</th><th>Prix (FCFA)</th><th>Quantité</th></tr></thead>
    <tbody>
    <?php foreach ($stockPharmacie as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['libelle']) ?></td>
            <td><?= htmlspecialchars($m['categorie']) ?></td>
            <td><?= number_format((float) $m['prix'], 0, ',', ' ') ?></td>
            <td><span class="badge <?= (int) $m['quantite'] === 0 ? 'bg-danger' : 'bg-success' ?>"><?= $m['quantite'] ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
