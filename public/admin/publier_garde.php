<?php
// Cas d'utilisation « publier la pharmacie de garde » (acteur : administrateur)
// L'administrateur choisit une pharmacie et une semaine (du lundi au dimanche).
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
require_once __DIR__ . '/../../classes/Garde.php';
verifierRole(Role::ADMINISTRATEUR);

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lundi = DateTime::createFromFormat('Y-m-d', $_POST['semaine'] ?? '');
    if ($lundi === false) {
        $erreur = 'Semaine invalide.';
    } else {
        $dimanche = (clone $lundi)->modify('+6 days');
        $garde = new Garde((int) $_POST['idPharmacie'], $lundi->format('Y-m-d'), $dimanche->format('Y-m-d'));
        try {
            if ($garde->publierGarde()) {
                header('Location: index.php?ok=1'); // garde visible depuis l'accueil
                exit;
            }
            $erreur = 'Il y a déjà une garde pour cette semaine.';
        } catch (PDOException $e) {
            $erreur = 'Pharmacie introuvable.';   // ex. identifiant modifié à la main
        }
    }
}

$pharmacies = Pharmacie::listerAvecProprietaire();

// Les 8 prochaines semaines, à partir du lundi de la semaine en cours
$semaines = [];
$lundi = new DateTime('monday this week');
for ($i = 0; $i < 8; $i++) {
    $dimanche = (clone $lundi)->modify('+6 days');
    $semaines[$lundi->format('Y-m-d')] = 'Du ' . $lundi->format('d/m') . ' au ' . $dimanche->format('d/m/Y');
    $lundi->modify('+7 days');
}

$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Publier la pharmacie de garde</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body" style="max-width: 500px">
    <label class="form-label">Pharmacie</label>
    <select name="idPharmacie" class="form-select mb-2" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($pharmacies as $p): ?>
            <option value="<?= $p['idpharmacie'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <label class="form-label">Semaine</label>
    <select name="semaine" class="form-select mb-3" required>
        <?php foreach ($semaines as $valeur => $libelle): ?>
            <option value="<?= $valeur ?>"><?= $libelle ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-success">Publier</button>
    <a href="index.php" class="btn btn-link">Annuler</a>
</form>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
