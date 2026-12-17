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
}
