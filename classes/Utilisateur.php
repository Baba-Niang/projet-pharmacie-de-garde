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
    private string $role; // une des constantes de Role
    private ?int $idPharmacie = null; // rempli seulement pour un agent

    // sAuthentifier(login : string, motDePasse : string) : bool
    // Vrai si le login existe ET que le mot de passe correspond au hachage.
    // Faux sinon (login inconnu ou mauvais mot de passe).
    public function sAuthentifier(string $login, string $motDePasse): bool
    {
        // 1. Chercher l'utilisateur par son login (requête préparée)
        // LOWER : « Admin » et « admin » désignent le même compte
        $sql = 'SELECT * FROM utilisateur WHERE LOWER(login) = LOWER(:login)';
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
        $this->role          = $ligne['role'];
        $this->idPharmacie   = $ligne['idpharmacie'];

        // 4. Ouvrir la session
        session_regenerate_id(true); // nouvel identifiant de session (sécurité)
        $_SESSION['idUtilisateur'] = $this->idUtilisateur;
        $_SESSION['nomComplet']    = $this->prenom . ' ' . $this->nom;
        $_SESSION['role']          = $this->role;
        $_SESSION['idPharmacie']   = $this->idPharmacie;
        return true;
    }

    // seDeconnecter() : void — vide et détruit la session
    public static function seDeconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // ajouterUtilisateur(nom, prenom, login, motDePasse : string, role : string, idPharmacie : ?int) : int
    // Retourne l'idUtilisateur du compte créé (utile pour relier la pharmacie à son propriétaire)
    // Échec : InvalidArgumentException (champ vide, mot de passe trop court, login déjà pris)
    public static function ajouterUtilisateur(string $nom, string $prenom, string $login,
                                              string $motDePasse, string $role, ?int $idPharmacie = null): int
    {
        // Vérifications côté serveur (le HTML « required » peut être contourné)
        $nom = trim($nom); $prenom = trim($prenom); $login = trim($login);
        if ($nom === '' || $prenom === '' || $login === '') {
            throw new InvalidArgumentException('Tous les champs sont obligatoires.');
        }
        if (strlen($motDePasse) < 6) {
            throw new InvalidArgumentException('Le mot de passe doit contenir au moins 6 caractères.');
        }
        if (self::loginExiste($login)) {
            throw new InvalidArgumentException('Ce login existe déjà.');
        }

        $sql = 'INSERT INTO utilisateur (nom, prenom, login, motDePasse, role, idPharmacie)
                VALUES (:nom, :prenom, :login, :motDePasse, :role, :idPharmacie)
                RETURNING idUtilisateur'; // PostgreSQL renvoie l'id qu'il vient de créer
        $requete = Database::getConnexion()->prepare($sql);
        $requete->execute([
            'nom'         => $nom,
            'prenom'      => $prenom,
            'login'       => $login,
            'motDePasse'  => password_hash($motDePasse, PASSWORD_DEFAULT), // jamais en clair
            'role'        => $role,
            'idPharmacie' => $idPharmacie,
        ]);
        return (int) $requete->fetchColumn();
    }

    // aLeRole(idUtilisateur : int, role : string) : bool — vrai si ce compte existe avec ce rôle
    public static function aLeRole(int $idUtilisateur, string $role): bool
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT COUNT(*) FROM utilisateur WHERE idUtilisateur = :id AND role = :role');
        $requete->execute(['id' => $idUtilisateur, 'role' => $role]);
        return (int) $requete->fetchColumn() === 1;
    }

    // loginExiste(login : string) : bool — sans tenir compte des majuscules
    public static function loginExiste(string $login): bool
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT COUNT(*) FROM utilisateur WHERE LOWER(login) = LOWER(:login)');
        $requete->execute(['login' => trim($login)]);
        return (int) $requete->fetchColumn() > 0;
    }

    // listerParRole(role : string) : array — tous les utilisateurs d'un rôle
    public static function listerParRole(string $role): array
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT idUtilisateur, nom, prenom, login FROM utilisateur WHERE role = :role ORDER BY nom');
        $requete->execute(['role' => $role]);
        return $requete->fetchAll();
    }

    // listerAgentsDuProprietaire(idProprietaire : int) : array — agents de toutes ses pharmacies
    public static function listerAgentsDuProprietaire(int $idProprietaire): array
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT u.nom, u.prenom, u.login, p.nom AS pharmacie
             FROM utilisateur u
             JOIN pharmacie p ON p.idPharmacie = u.idPharmacie
             WHERE u.role = :role AND p.idUtilisateur = :id
             ORDER BY p.nom, u.nom');
        $requete->execute(['role' => Role::AGENT, 'id' => $idProprietaire]);
        return $requete->fetchAll();
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
