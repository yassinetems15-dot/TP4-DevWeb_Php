# TP4 - Application Web Dynamique (PHP, MySQL, MVC)

Projet réalisé dans le cadre du module **Développement Web 1** (1CI - Groupe 2).

Ce TP transforme une page web statique (réalisée aux TP1, TP2 et TP3 en HTML/CSS/JavaScript) en une véritable application web dynamique. L'application gère les inscriptions d'étudiants à une formation d'ingénieur en informatique, avec enregistrement en base de données, interface d'administration et authentification.

## Fonctionnalités

- Affichage dynamique des modules de la formation depuis la base de données
- Formulaire d'inscription avec validation côté client (JavaScript) et côté serveur (PHP)
- Enregistrement des inscriptions dans une base MySQL
- Interface d'administration (CRUD) pour consulter, modifier et supprimer les inscriptions
- Authentification par session pour protéger l'accès à l'administration
- Mot de passe haché avec `password_hash()`
- Organisation du code selon l'architecture MVC (Modèle - Vue - Contrôleur)

## Technologies utilisées

- **PHP** (côté serveur, extension `mysqli`)
- **MySQL** (persistance des données)
- **HTML5 / CSS3** (structure et style)
- **JavaScript** (validation et interactivité)
- **XAMPP** (Apache + PHP + MySQL en local)

## Structure du projet

```
TP4-DevWeb_Php/
├── config/         # Fichiers de configuration
├── controllers/    # Contrôleurs (logique de l'application)
├── models/         # Modèles (accès aux données)
├── public/         # Fichiers accessibles publiquement
├── views/          # Vues (pages affichées)
├── web1/           # Version du projet (fichiers PHP, CSS, JS)
├── index.php
└── README.md
```

Le dossier `web1/` contient notamment :

- `index.php` — page d'accueil avec le formulaire d'inscription
- `db.php` — connexion centralisée à la base de données
- `inscription.php` — traitement du formulaire d'inscription
- `admin.php` — interface d'administration des inscriptions
- `Connexion.php` / `Deconnexion.php` — gestion de la session admin
- `modifier.php` / `supprimer.php` — modification et suppression d'une inscription
- `style.css` / `script.js` — style et interactions

## Installation et exécution

1. Installer **XAMPP** et placer le projet dans le dossier `htdocs` :
   ```
   C:\xampp\htdocs\web1\
   ```

2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.

3. Ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin/`) et créer une base de données nommée `web1`, puis exécuter le script SQL de création des tables.

4. Vérifier la configuration de la connexion dans `db.php` (nom de la base, utilisateur, mot de passe et port MySQL).

   > Remarque : sur ma machine, MySQL tourne sur le port **3307** au lieu du port standard 3306. Si votre MySQL utilise le port 3306, il faut adapter ce paramètre dans `db.php`.

5. Accéder à l'application via :
   ```
   http://localhost/web1/
   ```

## Base de données

La base `web1` repose sur une relation **plusieurs-à-plusieurs** entre les étudiants et les modules, ce qui nécessite une table de liaison. Le jeu de caractères `utf8mb4` est utilisé pour gérer correctement les accents.

## Auteur

**TEMSAMANI Yassine** — 1CI Groupe 2
