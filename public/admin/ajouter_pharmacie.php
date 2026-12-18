<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Utilisateur.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
verifierRole(Role::ADMINISTRATEUR);

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pharmacie = new Pharmacie(
            trim($_POST['nom']), trim($_POST['adresse']), trim($_POST['telephone']),
            (int) $_POST['idProprietaire']
        );
        $pharmacie->ajouterPharmacie();
        header('Location: index.php?ok=1');
        exit;
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $erreur = "Une erreur est survenue lors de l'enregistrement.";
    }
}

// Liste des propriétaires pour la liste déroulante
$proprietaires = Utilisateur::listerParRole(Role::PROPRIETAIRE);

$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter une pharmacie</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body" style="max-width: 500px">
    <input name="nom" class="form-control mb-2" placeholder="Nom de la pharmacie" required>
    <input name="adresse" class="form-control mb-2" placeholder="Adresse" required>
    <input name="telephone" class="form-control mb-2" placeholder="Téléphone (ex. 33 800 10 10)"
           pattern="[0-9 +]{7,20}" title="Chiffres, espaces et + seulement" required>
    <select name="idProprietaire" class="form-select mb-3" required>
        <option value="">-- Choisir le propriétaire --</option>
        <?php foreach ($proprietaires as $u): ?>
            <option value="<?= $u['idutilisateur'] ?>">
                <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom'] . ' (' . $u['login'] . ')') ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-link">Annuler</a>
</form>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
