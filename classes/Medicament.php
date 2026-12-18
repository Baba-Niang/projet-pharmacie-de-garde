<?php
require_once __DIR__ . '/Database.php';

// Classe Medicament : un produit du catalogue commun à toutes les pharmacies.
class Medicament
{
    private ?int $idMedicament = null; // connu seulement après l'enregistrement
    private string $libelle;
    private float $prix;
    private int $idCategorie;

    public function __construct(string $libelle, float $prix, int $idCategorie)
    {
        $this->libelle     = $libelle;
        $this->prix        = $prix;
        $this->idCategorie = $idCategorie;
    }

    // ajouterMedicament() : Medicament — enregistre et renvoie le médicament avec son id
    // Échec : PDOException (code 23505 si le libellé existe déjà)
    public function ajouterMedicament(): Medicament
    {
        if (trim($this->libelle) === '') {
            throw new InvalidArgumentException('Le libellé est obligatoire.');
        }
        if ($this->prix < 0) {
            throw new InvalidArgumentException('Le prix ne peut pas être négatif.');
        }
        // RETURNING : PostgreSQL renvoie l'id créé par le SERIAL
        $requete = Database::getConnexion()->prepare(
            'INSERT INTO medicament (libelle, prix, idCategorie)
             VALUES (:libelle, :prix, :idCategorie) RETURNING idMedicament');
        $requete->execute(['libelle' => $this->libelle, 'prix' => $this->prix, 'idCategorie' => $this->idCategorie]);
        $this->idMedicament = (int) $requete->fetchColumn();
        return $this;
    }

    // listerHorsStock(idPharmacie : int) : array — médicaments que la pharmacie n'a pas encore
    public static function listerHorsStock(int $idPharmacie): array
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT idMedicament, libelle FROM medicament
             WHERE idMedicament NOT IN (SELECT idMedicament FROM stocker WHERE idPharmacie = :id)
             ORDER BY libelle');
        $requete->execute(['id' => $idPharmacie]);
        return $requete->fetchAll();
    }

    // trouverParLibelle(libelle : string) : ?int
    // id du médicament qui porte ce nom (sans tenir compte des majuscules), null s'il n'existe pas
    public static function trouverParLibelle(string $libelle): ?int
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT idMedicament FROM medicament WHERE LOWER(libelle) = LOWER(:libelle)');
        $requete->execute(['libelle' => trim($libelle)]);
        $id = $requete->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public function getIdMedicament(): ?int { return $this->idMedicament; }
}
