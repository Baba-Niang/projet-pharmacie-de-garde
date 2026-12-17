<?php
// Classe Database : fournit UNE seule connexion PDO pour tout le site.
// La connexion est créée au premier appel, puis réutilisée.

class Database
{
    // Garde la connexion une fois créée (null au départ)
    private static ?PDO $connexion = null;

    // getConnexion() : PDO
    // Échec : lance une PDOException (mauvais mot de passe, base absente...)
    public static function getConnexion(): PDO
    {
        if (self::$connexion === null) {
            // 1. Lire les paramètres dans config/config.php
            $config = require __DIR__ . '/../config/config.php';

            // 2. Construire le DSN : "pilote:host=...;port=...;dbname=..."
            $dsn = 'pgsql:host=' . $config['host']
                 . ';port=' . $config['port']
                 . ';dbname=' . $config['dbname'];

            // 3. Créer l'objet PDO avec les bonnes options
            self::$connexion = new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreur SQL = exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // lignes en tableau associatif
                PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
            ]);
        }
        return self::$connexion;
    }
}
