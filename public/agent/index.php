<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Categorie.php';
require_once __DIR__ . '/../../classes/Stock.php';
verifierRole(Role::AGENT);

$idPharmacie = (int) $_SESSION['idPharmacie']; // l'agent ne voit QUE sa pharmacie
$erreur = '';

// Ajout de quantité (formulaire d'une ligne du tableau)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stock = new Stock($idPharmacie, (int) $_POST['idMedicament']);
    if ($stock->ajouterQuantite((int) $_POST['quantite'])) {
        header('Location: index.php?ok=1');
        exit;
    }
    $erreur = 'La quantité doit être supérieure à 0.';
}

// Filtre par catégorie (vide = toutes)
$idCategorie = ($_GET['categorie'] ?? '') !== '' ? (int) $_GET['categorie'] : null;
$stockPharmacie = Pharmacie::consulterStock($idPharmacie, $idCategorie);
$categories     = Categorie::listerToutes();

$titre = 'Espace Agent — ' . Pharmacie::nomDe($idPharmacie);
require __DIR__ . '/../../includes/entete.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Stock mis à jour.</div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Stock</h1>
    <a href="ajouter_medicament.php" class="btn btn-success">+ Médicament</a>
</div>

<!-- Filtre par catégorie -->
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

<table class="table table-bordered bg-white align-middle">
    <thead class="table-success">
        <tr><th>Médicament</th><th>Catégorie</th><th>Prix (FCFA)</th><th>Quantité</th><th>Ajouter</th></tr>
    </thead>
    <tbody>
    <?php foreach ($stockPharmacie as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['libelle']) ?></td>
            <td><?= htmlspecialchars($m['categorie']) ?></td>
            <td><?= number_format((float) $m['prix'], 0, ',', ' ') ?></td>
            <td>
                <span class="badge <?= (int) $m['quantite'] === 0 ? 'bg-danger' : 'bg-success' ?>"><?= $m['quantite'] ?></span>
            </td>
            <td>
                <form method="post" class="d-flex gap-1">
                    <input type="hidden" name="idMedicament" value="<?= $m['idmedicament'] ?>">
                    <input type="number" name="quantite" min="1" class="form-control form-control-sm" style="width: 90px" required>
                    <button class="btn btn-sm btn-success">+</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
