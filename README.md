# Projet Plateforme des pharmacies de garde de Diamniadio

Site web qui permet aux habitants de Diamniadio de trouver rapidement **la pharmacie de garde de la semaine**, sans créer de compte.

Projet réalisé à l'**ISEP Amadou Trawaré de Diamniadio**, filière Développement Back-End (2026-2027).

---

## Le problème

Le soir, le dimanche ou les jours fériés, l'habitant ne sait pas quelle pharmacie est ouverte. Il se déplace d'une pharmacie à l'autre.

## La solution

Un site où :
- le visiteur voit tout de suite la pharmacie de garde (nom, adresse, téléphone, propriétaire) ;
- l'administrateur publie chaque semaine la pharmacie de garde ;
- les pharmacies gèrent leur stock de médicaments.

---

## Les acteurs

| Acteur | Connexion | Ce qu'il peut faire |
|---|---|---|
| Visiteur | Non | Voir la pharmacie de garde, chercher une pharmacie |
| Administrateur | Oui | Ajouter une pharmacie et son propriétaire (un seul formulaire), publier la garde de la semaine |
| Propriétaire | Oui | Ajouter des médicaments, voir son stock par catégorie |
| Agent | Oui | Voir le stock de sa pharmacie |

Tous les comptes sont dans **une seule table `utilisateurs`**. C'est le **rôle** qui les différencie.

---

## Technologies

- **HTML5 / CSS3 / Bootstrap 5** : les pages et le design (adapté au téléphone)
- **PHP** avec **PDO** (PHP Data Objects) : la logique et l'accès à la base
- **PostgreSQL** : la base de données
- **CSV** (Comma-Separated Values) : export des données
- **UML / Merise** : la conception (PowerDesigner)

---

## Organisation du projet

```
projet-pharmacie-de-garde/
├── docs/        → énoncé, diagrammes UML, MCD
├── database/    → script SQL de création de la base
├── config/      → connexion à la base (config.example.php)
├── classes/     → les classes PHP (Pharmacie, Garde, Stock...)
├── includes/    → parties communes (sécurité, en-tête, pied de page)
└── public/      → les pages du site
    ├── admin/
    ├── proprietaire/
    ├── agent/
    └── assets/  → css, js, images
```

---

## Conception

Les diagrammes sont dans le dossier `docs/` :
- diagrammes de cas d'utilisation ;
- diagramme de classes ;
- diagrammes de séquence (s'authentifier, rechercher la pharmacie de garde, ajouter une pharmacie, publier la garde, ajouter un médicament, consulter le stock) ;
- MCD (Modèle Conceptuel de Données).

---

## Installation

1. Cloner le projet :
   ```bash
   git clone https://github.com/Baba-Niang/projet-pharmacie-de-garde.git
   ```
2. Créer la base PostgreSQL avec le script du dossier `database/`.
3. Copier `config/config.example.php` en `config/config.php`, puis y mettre ses identifiants PostgreSQL.
4. Lancer le serveur PHP (par exemple avec XAMPP) et ouvrir le dossier `public/` dans le navigateur.

> Le fichier `config/config.php` n'est pas envoyé sur GitHub : il contient le mot de passe de la base.

---

## Auteurs

Projet réalisé en équipe par :
- **Baba Niang**
- **Alice Delphine Ndioukhane**
- **Benjamin Thomas Diouf**

Étudiants à l'ISEP Amadou Trawaré de Diamniadio — Développement Back-End.