<?php
// À inclure en haut de chaque page protégée.
require_once __DIR__ . '/../classes/Role.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// verifierRole(string ...$rolesAutorises) : void   (ex. verifierRole(Role::AGENT))
// Renvoie vers la page de connexion si personne n'est connecté
// ou si le rôle de l'utilisateur n'est pas autorisé sur cette page.
function verifierRole(string ...$rolesAutorises): void
{
    $roleSession = $_SESSION['role'] ?? null;

    if ($roleSession === null || !in_array($roleSession, $rolesAutorises, true)) {
        header('Location: /projet-pharmacie-de-garde/public/connexion.php');
        exit;
    }
}
