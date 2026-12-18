<?php
// Cas d'utilisation « consulter le stock par catégorie » (propriétaire) + ajout de quantité
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Categorie.php';
require_once __DIR__ . '/../../classes/Stock.php';
verifierRole(Role::PROPRIETAIRE);

$idPharmacie = (int) ($_GET['idPharmacie'] ?? 0);
if (!Pharmacie::appartientA($idPharmacie, (int) $_SESSION['idUtilisateur'])) {
    header('Location: index.php'); // pas sa pharmacie
    exit;
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stock    = new Stock($idPharmacie, (int) $_POST['idMedicament']);
    $quantite = (int) $_POST['quantite'];

    // Le bouton cliqué (+ ou −) envoie action = ajouter ou retirer
    if (($_POST['action'] ?? '') === 'retirer') {
        $reussi = $stock->retirerQuantite($quantite);
        $erreur = 'Impossible : la quantité doit être supérieure à 0 et ne pas dépasser le stock disponible.';
    } else {
        $reussi = $stock->ajouterQuantite($quantite);
        $erreur = 'La quantité doit être supérieure à 0.';
    }
    if ($reussi) {
        header("Location: stock.php?idPharmacie=$idPharmacie&ok=1");
        exit;
    }
}

$idCategorie = ($_GET['categorie'] ?? '') !== '' ? (int) $_GET['categorie'] : null;
$stockPharmacie = Pharmacie::consulterStock($idPharmacie, $idCategorie);
$categories     = Categorie::listerToutes();

$titre = 'Espace Propriétaire';
require __DIR__ . '/../../includes/entete.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Stock mis à jour.</div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Stock — <?= htmlspecialchars(Pharmacie::nomDe($idPharmacie)) ?></h1>
    <a href="ajouter_medicament.php?idPharmacie=<?= $idPharmacie ?>" class="btn btn-success">+ Médicament</a>
</div>

<form method="get" class="d-flex gap-2 mb-3" style="max-width: 450px">
    <input type="hidden" name="idPharmacie" value="<?= $idPharmacie ?>">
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
        <tr><th>Médicament</th><th>Catégorie</th><th>Prix (FCFA)</th><th>Quantité</th><th>Ajouter / Retirer</th></tr>
    </thead>
    <tbody>
    <?php foreach ($stockPharmacie as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['libelle']) ?></td>
            <td><?= htmlspecialchars($m['categorie']) ?></td>
            <td><?= number_format((float) $m['prix'], 0, ',', ' ') ?></td>
            <td><span class="badge <?= (int) $m['quantite'] === 0 ? 'bg-danger' : 'bg-success' ?>"><?= $m['quantite'] ?></span></td>
            <td>
                <form method="post" class="d-flex gap-1">
                    <input type="hidden" name="idMedicament" value="<?= $m['idmedicament'] ?>">
                    <input type="number" name="quantite" min="1" class="form-control form-control-sm" style="width: 90px" required>
                    <button name="action" value="ajouter" class="btn btn-sm btn-success" title="Ajouter">+</button>
                    <button name="action" value="retirer" class="btn btn-sm btn-outline-danger" title="Retirer">&minus;</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<a href="index.php" class="btn btn-link">Retour à mes pharmacies</a>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
