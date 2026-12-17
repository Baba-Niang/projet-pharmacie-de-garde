<?php
require_once __DIR__ . '/Database.php';

// Classe Garde : période pendant laquelle une pharmacie est de garde.
class Garde
{
    private int $idPharmacie;
    private string $dateDebut; // format AAAA-MM-JJ
    private string $dateFin;

    public function __construct(int $idPharmacie, string $dateDebut, string $dateFin)
    {
        $this->idPharmacie = $idPharmacie;
        $this->dateDebut   = $dateDebut;
        $this->dateFin     = $dateFin;
    }

    // publierGarde() : bool
    // Faux si dateFin < dateDebut, ou s'il y a déjà une garde sur cette période
    // (une seule pharmacie de garde par semaine). Vrai si la garde est enregistrée.
    public function publierGarde(): bool
    {
        if ($this->dateFin < $this->dateDebut) {
            return false;
        }
        $pdo = Database::getConnexion();

        // Deux périodes se chevauchent si : début1 <= fin2 ET fin1 >= début2
        $requete = $pdo->prepare('SELECT COUNT(*) FROM garde
                                  WHERE dateDebut <= :fin AND dateFin >= :debut');
        $requete->execute(['fin' => $this->dateFin, 'debut' => $this->dateDebut]);
        if ((int) $requete->fetchColumn() > 0) {
            return false;
        }

        $pdo->prepare('INSERT INTO garde (idPharmacie, dateDebut, dateFin) VALUES (:id, :debut, :fin)')
            ->execute(['id' => $this->idPharmacie, 'debut' => $this->dateDebut, 'fin' => $this->dateFin]);
        return true;
    }

    // consulterGardeEnCours(idPharmacie : int) : ?Garde — null si pas de garde aujourd'hui
    public static function consulterGardeEnCours(int $idPharmacie): ?Garde
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT dateDebut, dateFin FROM garde
             WHERE idPharmacie = :id AND CURRENT_DATE BETWEEN dateDebut AND dateFin');
        $requete->execute(['id' => $idPharmacie]);
        $ligne = $requete->fetch();
        return $ligne ? new Garde($idPharmacie, $ligne['datedebut'], $ligne['datefin']) : null;
    }

    // listerAVenir(idPharmacie : int) : array — gardes en cours et futures
    public static function listerAVenir(int $idPharmacie): array
    {
        $requete = Database::getConnexion()->prepare(
            'SELECT dateDebut, dateFin FROM garde
             WHERE idPharmacie = :id AND dateFin >= CURRENT_DATE ORDER BY dateDebut');
        $requete->execute(['id' => $idPharmacie]);
        return $requete->fetchAll();
    }

    // listerAVenirToutes() : array — gardes en cours et futures de toutes les pharmacies
    public static function listerAVenirToutes(): array
    {
        return Database::getConnexion()->query(
            'SELECT p.nom, g.dateDebut, g.dateFin
             FROM garde g JOIN pharmacie p ON p.idPharmacie = g.idPharmacie
             WHERE g.dateFin >= CURRENT_DATE ORDER BY g.dateDebut')->fetchAll();
    }

    public function getDateDebut(): string { return $this->dateDebut; }
    public function getDateFin(): string   { return $this->dateFin; }
}
