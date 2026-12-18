<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Categorie.php';
require_once __DIR__ . '/../../classes/Medicament.php';
require_once __DIR__ . '/../../classes/Stock.php';
verifierRole(Role::PROPRIETAIRE);

// Cas d'utilisation « ajouter un médicament » (propriétaire)
$idPharmacie = (int) ($_GET['idPharmacie'] ?? 0);
if (!Pharmacie::appartientA($idPharmacie, (int) $_SESSION['idUtilisateur'])) {
    header('Location: index.php'); // pas sa pharmacie
    exit;
}
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnexion();
    try {
        // Transaction : les 2 INSERT réussissent ensemble, ou aucun n'est gardé
        $pdo->beginTransaction();

        if ($_POST['mode'] === 'existant') {
            // Cas 1 : le médicament existe déjà dans le catalogue
            $idMedicament = (int) $_POST['idMedicament'];
        } else {
            // Cas 2 : nom tapé à la main.
            // S'il existe déjà dans le catalogue (ex. créé par une autre pharmacie), on le réutilise ;
            // sinon on le crée.
            $idMedicament = Medicament::trouverParLibelle($_POST['libelle']);
            if ($idMedicament === null) {
                $medicament = new Medicament(trim($_POST['libelle']), (float) $_POST['prix'], (int) $_POST['idCategorie']);
                $idMedicament = $medicament->ajouterMedicament()->getIdMedicament();
            }
        }

        // Dans les 2 cas : on le met dans le stock de la pharmacie
        (new Stock($idPharmacie, $idMedicament))->mettreEnStock((int) $_POST['quantite']);

        $pdo->commit();
        header("Location: stock.php?idPharmacie=$idPharmacie&ok=1");
        exit;
    } catch (InvalidArgumentException $e) {
        $pdo->rollBack(); // on annule tout
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $pdo->rollBack(); // on annule tout
        $erreur = ($e->getCode() === '23505')
            ? 'Ce médicament est déjà dans votre stock : utilisez le bouton + dans la page Stock.'
            : "Une erreur est survenue lors de l'enregistrement.";
    }
}

$horsStock  = Medicament::listerHorsStock($idPharmacie);
$categories = Categorie::listerToutes();
$titre  = 'Espace Propriétaire';
$retour = 'stock.php?idPharmacie=' . $idPharmacie;
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter un médicament — <?= htmlspecialchars(Pharmacie::nomDe($idPharmacie)) ?></h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<div class="row g-3">
    <!-- Cas 1 : médicament déjà dans le catalogue -->
    <div class="col-md-6">
        <form method="post" class="card card-body h-100">
            <h2 class="h6">Médicament déjà connu</h2>
            <input type="hidden" name="mode" value="existant">
            <select name="idMedicament" class="form-select mb-2" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($horsStock as $m): ?>
                    <option value="<?= $m['idmedicament'] ?>"><?= htmlspecialchars($m['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="quantite" min="0" class="form-control mb-3" placeholder="Quantité" required>
            <button class="btn btn-success mt-auto">Ajouter au stock</button>
        </form>
    </div>

    <!-- Cas 2 : nouveau médicament -->
    <div class="col-md-6">
        <form method="post" class="card card-body h-100">
            <h2 class="h6">Nouveau médicament</h2>
            <input type="hidden" name="mode" value="nouveau">
            <input name="libelle" class="form-control mb-2" placeholder="Libellé" required>
            <input type="number" name="prix" min="0" step="1" class="form-control mb-2" placeholder="Prix (FCFA)" required>
            <select name="idCategorie" class="form-select mb-2" required>
                <option value="">-- Catégorie --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['idcategorie'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="quantite" min="0" class="form-control mb-3" placeholder="Quantité" required>
            <button class="btn btn-success mt-auto">Créer et ajouter</button>
        </form>
    </div>
</div>
<a href="stock.php?idPharmacie=<?= $idPharmacie ?>" class="btn btn-link mt-3">Retour au stock</a>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
