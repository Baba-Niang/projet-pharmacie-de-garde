-- =============================================================
-- Données de test : pharmacies de garde de Diamniadio
-- À exécuter juste après pharmacie_garde.sql (tables vides)
-- Mot de passe de tous les comptes de test : passer123
-- (stocké haché : on ne garde jamais un mot de passe en clair)
-- =============================================================


-- -------------------------------------------------------------
-- 1. Utilisateurs sans pharmacie : 1 administrateur + 2 propriétaires
--    idPharmacie reste NULL : seuls les agents en ont une
--    id attribués automatiquement : 1, 2, 3
-- -------------------------------------------------------------
INSERT INTO utilisateur (nom, prenom, login, motDePasse, role) VALUES
('Ndiaye', 'Awa',     'admin',  '$2y$10$KVXM6sjqkLMfrENeefE/t.83tJnHh0ID.WBX9RAmnO00cztlcX8MS', 'administrateur'),
('Sarr',   'Moussa',  'msarr',  '$2y$10$KVXM6sjqkLMfrENeefE/t.83tJnHh0ID.WBX9RAmnO00cztlcX8MS', 'proprietaire'),
('Fall',   'Aminata', 'afall',  '$2y$10$KVXM6sjqkLMfrENeefE/t.83tJnHh0ID.WBX9RAmnO00cztlcX8MS', 'proprietaire');


-- -------------------------------------------------------------
-- 2. Pharmacies (id 1, 2, 3)
--    idUtilisateur = propriétaire : Moussa Sarr (2) en a deux,
--    Aminata Fall (3) en a une
-- -------------------------------------------------------------
INSERT INTO pharmacie (idUtilisateur, nom, adresse, telephone) VALUES
(2, 'Pharmacie Diamniadio Centre', 'Route nationale 1, Diamniadio',   '33 800 10 10'),
(2, 'Pharmacie de la Gare',        'Près de la gare TER, Diamniadio', '33 800 20 20'),
(3, 'Pharmacie des Sphères',       'Pôle urbain, Diamniadio',         '33 800 30 30');


-- -------------------------------------------------------------
-- 3. Agents : ils travaillent dans une pharmacie (id 4, 5)
--    Ajoutés après les pharmacies, car idPharmacie doit exister
-- -------------------------------------------------------------
INSERT INTO utilisateur (idPharmacie, nom, prenom, login, motDePasse, role) VALUES
(1, 'Diouf', 'Ibrahima', 'idiouf', '$2y$10$KVXM6sjqkLMfrENeefE/t.83tJnHh0ID.WBX9RAmnO00cztlcX8MS', 'agent'),
(3, 'Ba',    'Fatou',    'fba',    '$2y$10$KVXM6sjqkLMfrENeefE/t.83tJnHh0ID.WBX9RAmnO00cztlcX8MS', 'agent');


-- -------------------------------------------------------------
-- 4. Catégories (id 1 à 4)
-- -------------------------------------------------------------
INSERT INTO categorie (libelle) VALUES
('Antalgiques'),
('Antibiotiques'),
('Antipaludéens'),
('Vitamines');


-- -------------------------------------------------------------
-- 5. Médicaments (id 1 à 6) : chacun dans une catégorie
-- -------------------------------------------------------------
INSERT INTO medicament (idCategorie, libelle, prix) VALUES
(1, 'Paracétamol 500 mg',            500),
(1, 'Ibuprofène 400 mg',             900),
(2, 'Amoxicilline 500 mg',          1500),
(3, 'Artéméther-Luméfantrine',      2500),
(4, 'Vitamine C 500 mg',             800),
(4, 'Fer + Acide folique',          1200);


-- -------------------------------------------------------------
-- 6. Stock : quantité de chaque médicament dans chaque pharmacie
--    (idPharmacie, idMedicament) ne peut apparaître qu'une fois
-- -------------------------------------------------------------
INSERT INTO stocker (idPharmacie, idMedicament, quantite) VALUES
(1, 1, 120), (1, 2, 40), (1, 3, 25), (1, 5, 60),
(2, 1,  80), (2, 4, 15), (2, 6, 30),
(3, 1, 200), (3, 3, 10), (3, 4, 35), (3, 5, 0);


-- -------------------------------------------------------------
-- 7. Gardes : calculées à partir de la date du jour
--    date_trunc('week', CURRENT_DATE) = le lundi de cette semaine
--    Semaine en cours : Pharmacie Diamniadio Centre (1)
--    Semaine prochaine : Pharmacie des Sphères (3)
-- -------------------------------------------------------------
INSERT INTO garde (idPharmacie, dateDebut, dateFin) VALUES
(1, date_trunc('week', CURRENT_DATE)::date,
    date_trunc('week', CURRENT_DATE)::date + 6),
(3, date_trunc('week', CURRENT_DATE)::date + 7,
    date_trunc('week', CURRENT_DATE)::date + 13);
