<?php
require_once __DIR__ . '/Database.php';

// Classe Categorie : famille de médicaments (Antalgiques, Antibiotiques...).
class Categorie
{
    // listerToutes() : array — toutes les catégories, par ordre alphabétique
    public static function listerToutes(): array
    {
        return Database::getConnexion()
            ->query('SELECT idCategorie, libelle FROM categorie ORDER BY libelle')
            ->fetchAll();
    }

    // normaliser(texte : string) : string
    // Prépare un libellé pour la comparaison : minuscules, sans accents, sans « s » final.
    // Ex. : « Antibiotiques » -> « antibiotique », « Antipaludéens » -> « antipaludeen »
    private static function normaliser(string $texte): string
    {
        $accents = ['é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','à'=>'a','â'=>'a','î'=>'i','ï'=>'i',
                    'ô'=>'o','ù'=>'u','û'=>'u','ç'=>'c','É'=>'e','È'=>'e','Ê'=>'e','À'=>'a','Ç'=>'c'];
        $texte = strtolower(strtr(trim($texte), $accents));
        return rtrim($texte, 's');
    }

    // ajouterCategorie(libelle : string) : void
    // Échec : InvalidArgumentException si le libellé est vide, si la catégorie existe déjà,
    // ou si une catégorie presque identique existe (faute de frappe probable).
    public static function ajouterCategorie(string $libelle): void
    {
        $libelle = trim($libelle);
        if ($libelle === '') {
            throw new InvalidArgumentException('Le libellé est obligatoire.');
        }

        $nouveau = self::normaliser($libelle);
        foreach (self::listerToutes() as $c) {
            $existant = self::normaliser($c['libelle']);

            // 1. Même mot (majuscules, accents ou pluriel mis à part)
            if ($existant === $nouveau) {
                throw new InvalidArgumentException('Cette catégorie existe déjà : « ' . $c['libelle'] . ' ».');
            }
            // 2. Presque le même mot : levenshtein() compte le nombre de lettres
            //    à ajouter, enlever ou changer pour passer d'un mot à l'autre.
            //    « anthibiotique » -> « antibiotique » = 1 lettre de différence.
            if (levenshtein($existant, $nouveau) <= 2) {
                throw new InvalidArgumentException('Une catégorie très proche existe déjà : « '
                    . $c['libelle'] . ' ». Vérifiez l\'orthographe.');
            }
        }

        Database::getConnexion()
            ->prepare('INSERT INTO categorie (libelle) VALUES (:libelle)')
            ->execute(['libelle' => $libelle]);
    }
}
