<?php
require_once __DIR__ . '/Database.php';

// Classe Stock : quantité d'un médicament dans une pharmacie (table stocker).
class Stock
{
    private int $idPharmacie;
    private int $idMedicament;

    public function __construct(int $idPharmacie, int $idMedicament)
    {
        $this->idPharmacie  = $idPharmacie;
        $this->idMedicament = $idMedicament;
    }

    // ajouterQuantite(quantite : int) : bool
    // Faux si quantite <= 0 ou si le médicament n'est pas dans le stock de la pharmacie.
    public function ajouterQuantite(int $quantite): bool
    {
        if ($quantite <= 0) {
            return false;
        }
        $requete = Database::getConnexion()->prepare(
            'UPDATE stocker SET quantite = quantite + :quantite
             WHERE idPharmacie = :idPharmacie AND idMedicament = :idMedicament');
        $requete->execute(['quantite' => $quantite, 'idPharmacie' => $this->idPharmacie, 'idMedicament' => $this->idMedicament]);
        return $requete->rowCount() === 1; // 1 ligne modifiée = réussite
    }

    // mettreEnStock(quantite : int) : void — première entrée du médicament dans la pharmacie
    // Échec : PDOException (23505 si déjà en stock)
    public function mettreEnStock(int $quantite): void
    {
        Database::getConnexion()->prepare(
            'INSERT INTO stocker (idPharmacie, idMedicament, quantite) VALUES (:idPharmacie, :idMedicament, :quantite)')
            ->execute(['idPharmacie' => $this->idPharmacie, 'idMedicament' => $this->idMedicament, 'quantite' => $quantite]);
    }
}
