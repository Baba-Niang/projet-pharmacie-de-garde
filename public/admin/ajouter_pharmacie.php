<?php
// Cas d'utilisation « ajouter une pharmacie » (acteur : administrateur)
// Un seul formulaire : la pharmacie ET son propriétaire.
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/Utilisateur.php';
require_once __DIR__ . '/../../classes/Pharmacie.php';
verifierRole(Role::ADMINISTRATEUR);

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnexion();
    try {
        // Transaction : le propriétaire et la pharmacie sont enregistrés ensemble, ou aucun des deux
        $pdo->beginTransaction();

        // 1. Le propriétaire : déjà inscrit (on prend son id) ou nouveau (on crée son compte)
        $idProprietaire = (int) ($_POST['idProprietaire'] ?? 0);
        if ($idProprietaire === 0) {
            $idProprietaire = Utilisateur::ajouterUtilisateur(
                $_POST['nomProprietaire'] ?? '', $_POST['prenomProprietaire'] ?? '',
                $_POST['login'] ?? '', $_POST['motDePasse'] ?? '', Role::PROPRIETAIRE
            );
        } elseif (!Utilisateur::aLeRole($idProprietaire, Role::PROPRIETAIRE)) {
            throw new InvalidArgumentException('Propriétaire introuvable.');
        }

        // 2. La pharmacie, reliée à ce propriétaire
        $pharmacie = new Pharmacie(
            $_POST['nomPharmacie'] ?? '', $_POST['adresse'] ?? '', $_POST['telephone'] ?? '', $idProprietaire
        );
        $pharmacie->ajouterPharmacie();

        $pdo->commit();
        header('Location: index.php?ok=1');
        exit;
    } catch (InvalidArgumentException $e) {
        $pdo->rollBack(); // on annule tout
        $erreur = $e->getMessage();
    } catch (PDOException $e) {
        $pdo->rollBack(); // on annule tout
        $erreur = "Une erreur est survenue lors de l'enregistrement.";
    }
}

// Propriétaires déjà inscrits : un propriétaire peut avoir plusieurs pharmacies
$proprietaires = Utilisateur::listerParRole(Role::PROPRIETAIRE);

// ancien(champ : string) : string — valeur déjà tapée, pour ne pas tout ressaisir après une erreur
function ancien(string $champ): string
{
    return htmlspecialchars($_POST[$champ] ?? '');
}

$titre = 'Espace Administrateur';
require __DIR__ . '/../../includes/entete.php';
?>
<h1 class="h4 mb-3">Ajouter une pharmacie et son propriétaire</h1>
<?php if ($erreur): ?><div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

<form method="post" class="card card-body">
    <div class="row g-4">
        <!-- Partie 1 : la pharmacie -->
        <div class="col-md-6">
            <h2 class="h6 text-success">1. La pharmacie</h2>
            <label for="nomPharmacie" class="form-label mb-1">Nom</label>
            <input id="nomPharmacie" name="nomPharmacie" class="form-control mb-2" maxlength="50"
                   value="<?= ancien('nomPharmacie') ?>" required>
            <label for="adresse" class="form-label mb-1">Adresse</label>
            <input id="adresse" name="adresse" class="form-control mb-2" maxlength="100"
                   value="<?= ancien('adresse') ?>" required>
            <label for="telephone" class="form-label mb-1">Téléphone</label>
            <input id="telephone" name="telephone" class="form-control" placeholder="Ex. : 33 800 10 10"
                   pattern="[0-9 +]{7,20}" title="Chiffres, espaces et + seulement"
                   value="<?= ancien('telephone') ?>" required>
        </div>

        <!-- Partie 2 : le propriétaire -->
        <div class="col-md-6">
            <h2 class="h6 text-success">2. Le propriétaire</h2>
            <select id="idProprietaire" name="idProprietaire" class="form-select mb-3" aria-label="Propriétaire">
                <option value="0">Nouveau propriétaire</option>
                <?php foreach ($proprietaires as $u): ?>
                    <option value="<?= $u['idutilisateur'] ?>"
                        <?= ancien('idProprietaire') === (string) $u['idutilisateur'] ? 'selected' : '' ?>>
                        Déjà inscrit : <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Champs utiles seulement pour un nouveau propriétaire -->
            <fieldset id="nouveauProprietaire" class="row g-2">
                <div class="col-6">
                    <label for="prenomProprietaire" class="form-label mb-1">Prénom</label>
                    <input id="prenomProprietaire" name="prenomProprietaire" class="form-control" maxlength="50"
                           value="<?= ancien('prenomProprietaire') ?>" required>
                </div>
                <div class="col-6">
                    <label for="nomProprietaire" class="form-label mb-1">Nom</label>
                    <input id="nomProprietaire" name="nomProprietaire" class="form-control" maxlength="50"
                           value="<?= ancien('nomProprietaire') ?>" required>
                </div>
                <div class="col-6">
                    <label for="login" class="form-label mb-1">Login</label>
                    <input id="login" name="login" class="form-control" maxlength="50" autocomplete="off"
                           value="<?= ancien('login') ?>" required>
                </div>
                <div class="col-6">
                    <label for="motDePasse" class="form-label mb-1">Mot de passe</label>
                    <input id="motDePasse" name="motDePasse" type="password" class="form-control"
                           minlength="6" autocomplete="new-password" required>
                </div>
            </fieldset>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-success">Enregistrer</button>
        <a href="index.php" class="btn btn-link">Annuler</a>
    </div>
</form>

<script>
    // Propriétaire déjà inscrit choisi : on cache et on désactive les champs du nouveau
    // (un champ désactivé n'est ni obligatoire ni envoyé)
    const choix  = document.getElementById('idProprietaire');
    const champs = document.getElementById('nouveauProprietaire');
    function adapterFormulaire() {
        const nouveau = choix.value === '0';
        champs.disabled = !nouveau;
        champs.hidden   = !nouveau;
    }
    choix.addEventListener('change', adapterFormulaire);
    adapterFormulaire();
</script>
<?php require __DIR__ . '/../../includes/pied.php'; ?>
