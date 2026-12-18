<?php
require_once __DIR__ . '/Database.php';

// Classe Pharmacie : une officine, qui appartient à un propriétaire.
class Pharmacie
{
    private string $nom;
    private string $adresse;
    private string $telephone;
    private int $idProprietaire;

    public function __construct(string $nom, string $adresse, string $telephone, int $idProprietaire)
    {
        $this->nom            = trim($nom);
        $this->adresse        = trim($adresse);
        $this->telephone      = trim($telephone);
        $this->idProprietaire = $idProprietaire;
    }

    // ajouterPharmacie() : void — enregistre la pharmacie en base
    // Échec : InvalidArgumentException (champ vide, téléphone invalide, pharmacie déjà existante)
    public function ajouterPharmacie(): void
    {
        if ($this->nom === '' || $this->adresse === '') {
            throw new InvalidArgumentException('Le nom et l\'adresse sont obligatoires.');
        }
        // Téléphone : 7 à 20 caractères, chiffres, espaces ou +
        if (!preg_match('/^[0-9 +]{7,20}$/', $this->telephone)) {
            throw new InvalidArgumentException('Numéro de téléphone invalide (chiffres, espaces et + seulement).');
        }
        // Doublon : même nom ET même adresse (sans tenir compte des majuscules)
        $requete = Database::getConnexion()->prepare(
            'SELECT COUNT(*) FROM pharmacie WHERE LOWER(nom) = LOWER(:nom) AND LOWER(adresse) = LOWER(:adresse)');
        $requete->execute(['nom' => $this->nom, 'adresse' => $this->adresse]);
        if ((int) $requete->fetchColumn() > 0) {
            throw new InvalidArgumentException('Cette pharmacie existe déjà à cette adresse.');
        }

        $sql = 'INSERT INTO pharmacie (nom, adresse, telephone, idUtilisateur)
                VALUES (:nom, :adresse, :telephone, :idUtilisateur)';
        Database::getConnexion()->prepare($sql)->execute([
            'nom'           => $this->nom,
            'adresse'       => $this->adresse,
            'telephone'     => $this->telephone,
            'idUtilisateur' => $this->idProprietaire,
        ]);
    }

    // listerAvecProprietaire() : array — toutes les pharmacies + nom du propriétaire
    public static function listerAvecProprietaire(): array
    {
        $sql = 'SELECT p.idPharmacie, p.nom, p.adresse, p.telephone,
                       u.prenom || \' \' || u.nom AS proprietaire
                FROM pharmacie p
                JOIN utilisateur u ON u.idUtilisateur = p.idUtilisateur
                ORDER BY p.nom';
        return Database::getConnexion()->query($sql)->fetchAll();
    }

    // rechercherPharmacie(motCle : string) : array
    // Toutes les pharmacies dont le nom ou l'adresse contient motCle ('' = toutes),
    // celles de garde aujourd'hui en premier (dateFin = null si pas de garde).
    public static function rechercherPharmacie(string $motCle): array
    {
        $sql = 'SELECT p.nom, p.adresse, p.telephone, g.dateFin
                FROM pharmacie p
                LEFT JOIN garde g ON g.idPharmacie = p.idPharmacie
                                 AND CURRENT_DATE BETWEEN g.dateDebut AND g.dateFin';
        $parametres = [];
        if ($motCle !== '') {
            $sql .= ' WHERE p.nom ILIKE :nom OR p.adresse ILIKE :adresse';
            $parametres = ['nom' => "%$motCle%", 'adresse' => "%$motCle%"];
        }
        $sql .= ' ORDER BY (g.idGarde IS NULL), p.nom';
        $requete = Database::getConnexion()->prepare($sql);
        $requete->execute($parametres);
        return $requete->fetchAll();
    }

    // consulterStock(idPharmacie : int, idCategorie : ?int) : array
    // Stock de la pharmacie, filtré par catégorie si idCategorie n'est pas null.
    public static function consulterStock(int $idPharmacie, ?int $idCategorie = null): array
    {
        $sql = 'SELECT m.idMedicament, m.libelle, m.prix, c.libelle AS categorie, s.quantite
                FROM stocker s
                JOIN medicament m ON m.idMedicament = s.idMedicament
                JOIN categorie c  ON c.idCategorie  = m.idCategorie
                WHERE s.idPharmacie = :idPharmacie';
        $parametres = ['idPharmacie' => $idPharmacie];
        if ($idCategorie !== null) {
            $sql .= ' AND m.idCategorie = :idCategorie';
            $parametres['idCategorie'] = $idCategorie;
        }
        $sql .= ' ORDER BY m.libelle';
        $requete = Database::getConnexion()->prepare($sql);
        $requete->execute($parametres);
        return $requete->fetchAll();
    }

    // listerParProprietaire(idUtilisateur : int) : array — les pharmacies d'un propriétaire
    public static function listerParProprietaire(int $idUtilisateur): array
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT idPharmacie, nom, adresse, telephone FROM pharmacie WHERE idUtilisateur = :id ORDER BY nom');
        $requete->execute(['id' => $idUtilisateur]);
        return $requete->fetchAll();
    }

    // appartientA(idPharmacie : int, idUtilisateur : int) : bool
    // Sécurité : empêche un propriétaire d'agir sur la pharmacie d'un autre.
    public static function appartientA(int $idPharmacie, int $idUtilisateur): bool
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT COUNT(*) FROM pharmacie WHERE idPharmacie = :p AND idUtilisateur = :u');
        $requete->execute(['p' => $idPharmacie, 'u' => $idUtilisateur]);
        return (int) $requete->fetchColumn() === 1;
    }

    // nomDe(idPharmacie : int) : string
    public static function nomDe(int $idPharmacie): string
    {
        $requete = Database::getConnexion()->prepare('SELECT nom FROM pharmacie WHERE idPharmacie = :id');
        $requete->execute(['id' => $idPharmacie]);
        return (string) $requete->fetchColumn();
    }
}
