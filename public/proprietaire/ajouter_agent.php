<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Utilisateur.php';
verifierRole(Role::PROPRIETAIRE);

$idProprietaire = (int) $_SESSION['idUtilisateur'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPharmacie = (int) $_POST['idPharmacie'];

    if (!Pharmacie::appartientA($idPharmacie, $idProprietaire)) {
        $erreur = 'Cette pharmacie ne vous appartient pas.';
    } else {
        try {
            Utilisateur::ajouterUtilisateur(
                trim($_POST['nom']), trim($_POST['prenom']), trim($_POST['login']),
                $_POST['motDePasse'], Role::AGENT, $idPharmacie
            );
            header('Location: index.php?ok=1');
            exit;
        } catch (PDOException $e) {
            $erreur = ($e->getCode() === '23505') ? 'Ce login existe déjà.' : 'Erreur : ' . $e->getMessage();
        }
    }
}

$pharmacies = Pharmacie::listerParProprietaire($idProprietaire);
$titre = 'Espace Propriétaire';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter un agent</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body" style="max-width: 500px">
    <input name="nom" class="form-control mb-2" placeholder="Nom" required>
    <input name="prenom" class="form-control mb-2" placeholder="Prénom" required>
    <input name="login" class="form-control mb-2" placeholder="Login" required>
    <input name="motDePasse" type="password" class="form-control mb-2" placeholder="Mot de passe" minlength="6" required>
    <select name="idPharmacie" class="form-select mb-3" required>
        <?php foreach ($pharmacies as $p): ?>
            <option value="<?= $p['idpharmacie'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-link">Annuler</a>
</form>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
