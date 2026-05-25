# Projet TP4 - Architecture MVC

## Installation

1. Décompresser ce dossier `web1_mvc` dans : `C:\xampp\htdocs\`
2. Copier les fichiers médias depuis `web1` vers `web1_mvc/public/` :
   - `image-ISGA.webp`
   - `ISGA_la_grande_cole_de_Management_et_dIngnierie.mp4`
   - `isga-audio.mp3`
3. Démarrer XAMPP (Apache + MySQL)
4. Aller sur : `http://localhost/web1_mvc/`

## Structure

```
web1_mvc/
├── config/
│   └── db.php                    Connexion MySQL
├── models/
│   ├── EtudiantModel.php         CRUD étudiants
│   ├── ModuleModel.php           Lecture modules
│   └── InscriptionModel.php      Gestion table de liaison
├── views/
│   ├── inscription_view.php      Formulaire d'inscription
│   ├── admin_view.php            Liste des étudiants
│   ├── modifier_view.php         Formulaire de modification
│   ├── connexion_view.php        Page de login
│   └── succes_view.php           Message de succès
├── controllers/
│   ├── EtudiantController.php    Routeur des actions étudiants
│   └── AuthController.php        Routeur des actions auth
├── public/
│   ├── style.css
│   └── script.js
└── index.php                     Point d'entrée

```

## Routage (URLs)

| URL                                                                | Action               |
|--------------------------------------------------------------------|----------------------|
| `index.php`                                                        | Page d'accueil       |
| `controllers/EtudiantController.php?action=inscription`            | Formulaire inscription |
| `controllers/EtudiantController.php?action=inscrire`               | Traitement formulaire |
| `controllers/EtudiantController.php?action=lister`                 | Liste admin (protégée) |
| `controllers/EtudiantController.php?action=modifier&id=X`          | Modifier étudiant X  |
| `controllers/EtudiantController.php?action=update`                 | Traitement modif     |
| `controllers/EtudiantController.php?action=supprimer&id=X`         | Supprimer étudiant X |
| `controllers/AuthController.php?action=connexion`                  | Page de login        |
| `controllers/AuthController.php?action=login`                      | Traitement login     |
| `controllers/AuthController.php?action=logout`                     | Déconnexion          |

## Identifiants admin

- Utilisateur : `admin`
- Mot de passe : `admin`
