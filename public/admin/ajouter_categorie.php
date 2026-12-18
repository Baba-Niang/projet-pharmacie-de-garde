<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Categorie.php';
verifierRole(Role::ADMINISTRATEUR);

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        Categorie::ajouterCategorie($_POST['libelle'] ?? '');
        header('Location: index.php?ok=1');
        exit;
    } catch (InvalidArgumentException $e) {
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $erreur = "Une erreur est survenue lors de l'enregistrement.";
    }
}

$categories = Categorie::listerToutes();
$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter une catégorie de médicaments</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body mb-4" style="max-width: 500px">
    <input name="libelle" class="form-control mb-3" placeholder="Ex. : Antihistaminiques" maxlength="50" required>
    <button class="btn btn-success">Enregistrer</button>
</form>

<h2 class="h6">Catégories existantes</h2>
<p>
    <?php foreach ($categories as $c): ?>
        <span class="badge bg-secondary me-1"><?= htmlspecialchars($c['libelle']) ?></span>
    <?php endforeach; ?>
</p>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
