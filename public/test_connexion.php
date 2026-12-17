<?php
// Page de test : vérifie la connexion PHP -> PostgreSQL et affiche les gardes.

require __DIR__ . '/../classes/Database.php';

// 1. Le pilote PostgreSQL de PDO est-il activé dans PHP ?
if (!in_array('pgsql', PDO::getAvailableDrivers())) {
    die('Pilote pdo_pgsql absent : activer extension=pdo_pgsql dans php.ini puis redémarrer Apache.');
}

try {
    $pdo = Database::getConnexion();
    echo '<h2>Connexion réussie</h2>';

    // 2. Lire les gardes avec le nom de la pharmacie
    $sql = 'SELECT p.nom, g.dateDebut, g.dateFin
            FROM garde g
            JOIN pharmacie p ON p.idPharmacie = g.idPharmacie
            ORDER BY g.dateDebut';
    $gardes = $pdo->query($sql)->fetchAll();

    // 3. Afficher. Attention : PostgreSQL renvoie les noms de colonnes en minuscules
    //    (dateDebut devient datedebut).
    echo '<ul>';
    foreach ($gardes as $g) {
        echo '<li>' . htmlspecialchars($g['nom'])
           . ' : du ' . $g['datedebut'] . ' au ' . $g['datefin'] . '</li>';
    }
    echo '</ul>';
} catch (PDOException $e) {
    echo '<h2>Échec de connexion</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
}
