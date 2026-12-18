<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Utilisateur.php';
verifierRole(Role::ADMINISTRATEUR);

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        Utilisateur::ajouterUtilisateur(
            trim($_POST['nom']), trim($_POST['prenom']), trim($_POST['login']),
            $_POST['motDePasse'], Role::PROPRIETAIRE
        );
        header('Location: index.php?ok=1'); // retour à la liste
        exit;
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();   // erreur de saisie : message clair pour l'utilisateur
    } catch (PDOException $e) {
        $erreur = "Une erreur est survenue lors de l'enregistrement.";   // erreur technique : on n'affiche pas le détail SQL
    }
}

$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter un propriétaire</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body" style="max-width: 500px">
    <input name="nom" class="form-control mb-2" placeholder="Nom" required>
    <input name="prenom" class="form-control mb-2" placeholder="Prénom" required>
    <input name="login" class="form-control mb-2" placeholder="Login" required>
    <input name="motDePasse" type="password" class="form-control mb-3" placeholder="Mot de passe" minlength="6" required>
    <button class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-link">Annuler</a>
</form>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
