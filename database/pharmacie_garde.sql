-- =============================================================
-- Base de données : pharmacies de garde de Diamniadio
-- SGBD : PostgreSQL
-- =============================================================


-- -------------------------------------------------------------
-- 1. Suppression des anciennes tables (si elles existent)
--    CASCADE supprime aussi les clés étrangères qui les relient
-- -------------------------------------------------------------
DROP TABLE IF EXISTS stocker     CASCADE;
DROP TABLE IF EXISTS garde       CASCADE;
DROP TABLE IF EXISTS medicament  CASCADE;
DROP TABLE IF EXISTS categorie   CASCADE;
DROP TABLE IF EXISTS pharmacie   CASCADE;
DROP TABLE IF EXISTS utilisateur CASCADE;


-- -------------------------------------------------------------
-- 2. Création des tables
--    SERIAL = entier qui se numérote tout seul (1, 2, 3...)
-- -------------------------------------------------------------

-- Tous les comptes (administrateur, propriétaire, agent)
-- idPharmacie : rempli seulement pour un agent (pharmacie où il travaille)
CREATE TABLE utilisateur (
    idUtilisateur  SERIAL        PRIMARY KEY,
    idPharmacie    INTEGER       NULL,
    nom            VARCHAR(50)   NOT NULL,
    prenom         VARCHAR(50)   NOT NULL,
    login          VARCHAR(50)   NOT NULL UNIQUE,
    motDePasse     VARCHAR(255)  NOT NULL,
    role           VARCHAR(20)   NOT NULL,
    CONSTRAINT ck_utilisateur_role
        CHECK (role IN ('administrateur', 'proprietaire', 'agent'))
);

-- Une pharmacie appartient à un seul propriétaire (idUtilisateur)
CREATE TABLE pharmacie (
    idPharmacie    SERIAL        PRIMARY KEY,
    idUtilisateur  INTEGER       NOT NULL,
    nom            VARCHAR(50)   NOT NULL,
    adresse        VARCHAR(100)  NOT NULL,
    telephone      VARCHAR(20)   NOT NULL
);

-- Une garde = une pharmacie de garde pour une période (une semaine)
CREATE TABLE garde (
    idGarde        SERIAL        PRIMARY KEY,
    idPharmacie    INTEGER       NOT NULL,
    dateDebut      DATE          NOT NULL,
    dateFin        DATE          NOT NULL,
    CONSTRAINT ck_garde_dates CHECK (dateFin >= dateDebut)
);

CREATE TABLE categorie (
    idCategorie    SERIAL        PRIMARY KEY,
    libelle        VARCHAR(50)   NOT NULL UNIQUE
);

-- Un médicament appartient à une seule catégorie
CREATE TABLE medicament (
    idMedicament   SERIAL        PRIMARY KEY,
    idCategorie    INTEGER       NOT NULL,
    libelle        VARCHAR(50)   NOT NULL UNIQUE,
    prix           DECIMAL(10,2) NOT NULL CHECK (prix >= 0)
);

-- Association « stocker » : quantité d'un médicament dans une pharmacie
-- Clé primaire double : une seule ligne par couple (pharmacie, médicament)
CREATE TABLE stocker (
    idPharmacie    INTEGER       NOT NULL,
    idMedicament   INTEGER       NOT NULL,
    quantite       INTEGER       NOT NULL DEFAULT 0 CHECK (quantite >= 0),
    PRIMARY KEY (idPharmacie, idMedicament)
);


-- -------------------------------------------------------------
-- 3. Clés étrangères
--    Ajoutées à la fin car utilisateur et pharmacie
--    se référencent l'une l'autre
--    ON DELETE RESTRICT : impossible de supprimer une ligne
--    encore utilisée ailleurs
-- -------------------------------------------------------------

-- Un agent travaille dans une pharmacie
ALTER TABLE utilisateur
    ADD CONSTRAINT fk_utilisateur_travailler
    FOREIGN KEY (idPharmacie) REFERENCES pharmacie (idPharmacie)
    ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Un propriétaire possède une pharmacie
ALTER TABLE pharmacie
    ADD CONSTRAINT fk_pharmacie_posseder
    FOREIGN KEY (idUtilisateur) REFERENCES utilisateur (idUtilisateur)
    ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Une garde concerne une pharmacie
ALTER TABLE garde
    ADD CONSTRAINT fk_garde_etre_de_garde
    FOREIGN KEY (idPharmacie) REFERENCES pharmacie (idPharmacie)
    ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Un médicament appartient à une catégorie
ALTER TABLE medicament
    ADD CONSTRAINT fk_medicament_appartenir
    FOREIGN KEY (idCategorie) REFERENCES categorie (idCategorie)
    ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Le stock relie une pharmacie et un médicament
ALTER TABLE stocker
    ADD CONSTRAINT fk_stocker_pharmacie
    FOREIGN KEY (idPharmacie) REFERENCES pharmacie (idPharmacie)
    ON DELETE RESTRICT ON UPDATE RESTRICT;

ALTER TABLE stocker
    ADD CONSTRAINT fk_stocker_medicament
    FOREIGN KEY (idMedicament) REFERENCES medicament (idMedicament)
    ON DELETE RESTRICT ON UPDATE RESTRICT;


-- -------------------------------------------------------------
-- 4. Index sur les clés étrangères (recherches plus rapides)
--    Les clés primaires ont déjà leur index automatiquement
-- -------------------------------------------------------------
CREATE INDEX idx_utilisateur_pharmacie ON utilisateur (idPharmacie);
CREATE INDEX idx_pharmacie_utilisateur ON pharmacie (idUtilisateur);
CREATE INDEX idx_garde_pharmacie       ON garde (idPharmacie);
CREATE INDEX idx_garde_dates           ON garde (dateDebut, dateFin);
CREATE INDEX idx_medicament_categorie  ON medicament (idCategorie);
CREATE INDEX idx_stocker_medicament    ON stocker (idMedicament);
