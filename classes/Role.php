<?php
// Enum Role : les 3 rôles possibles d'un utilisateur.
// La valeur (texte) est exactement celle de la colonne role en base.

enum Role: string
{
    case ADMINISTRATEUR = 'administrateur';
    case PROPRIETAIRE   = 'proprietaire';
    case AGENT          = 'agent';

    // Page d'accueil de chaque rôle après connexion
    public function pageAccueil(): string
    {
        return match ($this) {
            Role::ADMINISTRATEUR => 'admin/index.php',
            Role::PROPRIETAIRE   => 'proprietaire/index.php',
            Role::AGENT          => 'agent/index.php',
        };
    }
}
