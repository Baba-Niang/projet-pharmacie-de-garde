<?php
// Modèle des paramètres de connexion à PostgreSQL.
// Copier ce fichier en config.php puis remplir avec ses propres valeurs.
// config.php n'est pas envoyé sur GitHub (.gitignore) car il contient le mot de passe.

return [
    'host'     => 'localhost',        // machine où tourne PostgreSQL
    'port'     => '5432',             // port par défaut de PostgreSQL
    'dbname'   => 'pharmacie_garde',  // nom de la base
    'user'     => 'postgres',         // utilisateur PostgreSQL
    'password' => 'ton_mot_de_passe', // mot de passe choisi à l'installation
];
