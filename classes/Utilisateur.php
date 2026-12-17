<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Role.php';

// Classe Utilisateur : un compte du site (admin, propriétaire ou agent).
class Utilisateur
{
    private int $idUtilisateur;
    private string $nom;
    private string $prenom;
    private string $login;
    private Role $role;
    private ?int $idPharmacie = null; // rempli seulement pour un agent

    // sAuthentifier(login : string, motDePasse : string) : bool
    // Vrai si le login existe ET que le mot de passe correspond au hachage.
    // Faux sinon (login inconnu ou mauvais mot de passe).
    public function sAuthentifier(string $login, string $motDePasse): bool
    {
        // 1. Chercher l'utilisateur par son login (requête préparée)
        $sql = 'SELECT * FROM utilisateur WHERE login = :login';
        $requete = Database::getConnexion()->prepare($sql);
        $requete->execute(['login' => $login]);
        $ligne = $requete->fetch();

        // 2. Login inconnu ou mot de passe faux -> échec
        if (!$ligne || !password_verify($motDePasse, $ligne['motdepasse'])) {
            return false;
        }

        // 3. Remplir l'objet (colonnes en minuscules avec PostgreSQL)
        $this->idUtilisateur = $ligne['idutilisateur'];
        $this->nom           = $ligne['nom'];
        $this->prenom        = $ligne['prenom'];
        $this->login         = $ligne['login'];
        $this->role          = Role::from($ligne['role']);
        $this->idPharmacie   = $ligne['idpharmacie'];

        // 4. Ouvrir la session
        session_regenerate_id(true); // nouvel identifiant de session (sécurité)
        $_SESSION['idUtilisateur'] = $this->idUtilisateur;
        $_SESSION['nomComplet']    = $this->prenom . ' ' . $this->nom;
        $_SESSION['role']          = $this->role->value;
        $_SESSION['idPharmacie']   = $this->idPharmacie;
        return true;
    }

    // seDeconnecter() : void — vide et détruit la session
    public static function seDeconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public function getRole(): Role
    {
        return $this->role;
    }
}
