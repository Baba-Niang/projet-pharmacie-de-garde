<?php
// Classe Role : les 3 rôles possibles d'un utilisateur.
// Chaque constante a exactement la valeur de la colonne role en base.
// (Classe de constantes au lieu d'un enum : les enum demandent PHP 8.1.)

final class Role
{
    const ADMINISTRATEUR = 'administrateur';
    const PROPRIETAIRE   = 'proprietaire';
    const AGENT          = 'agent';

    // pageAccueil(role : string) : string — page d'accueil du rôle après connexion
    public static function pageAccueil(string $role): string
    {
        switch ($role) {
            case self::ADMINISTRATEUR: return 'admin/index.php';
            case self::PROPRIETAIRE:   return 'proprietaire/index.php';
            default:                   return 'agent/index.php';
        }
    }
}
