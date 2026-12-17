<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Garde.php';
verifierRole(Role::PROPRIETAIRE);

$idProprietaire = (int) $_SESSION['idUtilisateur'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPharmacie = (int) $_POST['idPharmacie'];

    if (!Pharmacie::appartientA($idPharmacie, $idProprietaire)) {
        $erreur = 'Cette pharmacie ne vous appartient pas.';
    } else {
        $garde = new Garde($idPharmacie, $_POST['dateDebut'], $_POST['dateFin']);
        if ($garde->publierGarde()) {
            header('Location: index.php?ok=1');
            exit;
        }
        $erreur = 'Garde refusée : la date de fin est avant la date de début, '
                . 'ou cette période chevauche une garde déjà publiée.';
    }
}

$pharmacies = Pharmacie::listerParProprietaire($idProprietaire);
$titre = 'Espace Propriétaire';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Publier une garde</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body" style="max-width: 500px">
    <label class="form-label">Pharmacie</label>
    <select name="idPharmacie" class="form-select mb-2" required>
        <?php foreach ($pharmacies as $p): ?>
            <option value="<?= $p['idpharmacie'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <label class="form-label">Date de début</label>
    <input type="date" name="dateDebut" class="form-control mb-2" required>
    <label class="form-label">Date de fin</label>
    <input type="date" name="dateFin" class="form-control mb-3" required>
    <button class="btn btn-success">Publier</button>
    <a href="index.php" class="btn btn-link">Annuler</a>
</form>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
