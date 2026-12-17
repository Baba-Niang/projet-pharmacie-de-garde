<?php
session_start();
require_once __DIR__ . '/../classes/Utilisateur.php';

$erreur = '';

// Le formulaire a été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login      = trim($_POST['login'] ?? '');
    $motDePasse = $_POST['motDePasse'] ?? '';

    $utilisateur = new Utilisateur();
    if ($utilisateur->sAuthentifier($login, $motDePasse)) {
        // Connexion réussie -> page d'accueil selon le rôle
        header('Location: ' . Role::pageAccueil($utilisateur->getRole()));
        exit;
    }
    $erreur = 'Login ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Pharmacies de garde</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Retour à l'accueil</a>
                    <h1 class="h4 text-center text-success mb-4">Connexion</h1>

                    <?php if ($erreur): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label for="login" class="form-label">Login</label>
                            <input type="text" id="login" name="login" class="form-control" required
                                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="motDePasse" class="form-label">Mot de passe</label>
                            <input type="password" id="motDePasse" name="motDePasse" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
