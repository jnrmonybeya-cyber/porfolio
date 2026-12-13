# Portfolio Dynamique — PHP 8 + MySQL

Un portfolio personnel bilingue (FR/EN) entièrement administrable, sans framework, construit avec PHP 8, MySQL et du JavaScript vanilla.

---

## Aperçu des fonctionnalités

- **Bilingue FR/EN** : bascule instantanée côté client, sans rechargement de page.
- **Sections** : Héro avec titre animé, À propos avec statistiques comptées, Compétences par catégorie, Projets en carrousel, Parcours (timeline), Contact.
- **Administration complète** : toutes les données (textes, photo, CV, projets, compétences, parcours) sont modifiables depuis une interface d'admin protégée par mot de passe haché (bcrypt).
- **Sécurité** : protection CSRF sur tous les formulaires POST, noms de fichiers aléatoires, validation MIME côté serveur, anti-brute-force sur la connexion admin.

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend | PHP 8 (PDO, sessions, password_hash) |
| Base de données | MySQL 8 / MariaDB |
| Frontend | HTML5, CSS3 variables, JavaScript vanilla (TypeWriter, carrousel, scroll reveal) |
| Serveur local | WampServer (Apache + PHP + MySQL) |

---

## Structure du projet

```
portfolio/
├── index.php          # Page publique (tout le site en une page)
├── admin.php          # Interface d'administration (protégée)
├── install.php        # Script d'installation unique (à supprimer après usage)
├── config.php         # Connexion PDO, helpers (h, csrf, up, settings)
├── assets/
│   ├── style.css      # Styles (variables CSS, responsive, dark-ready)
│   ├── app.js         # Logique front : langue, typewriter, carrousel, counters
│   └── photo.jpg      # Photo de profil par défaut
├── database/
│   └── schema.sql     # Structure des tables (admins, settings, projects, skills, education)
└── uploads/           # Fichiers uploadés (photos projets, CV PDF)
    └── .htaccess      # Interdit l'exécution de scripts dans uploads/
```

---

## Installation locale (WampServer)

### Prérequis
- WampServer ≥ 3.x avec PHP ≥ 8.0 et MySQL/MariaDB

### Étapes

1. **Copie le dossier** dans `C:\wamp64\www\portfolio`.

2. **Démarre WampServer** (icône verte dans la barre système).

3. **Configure la base de données** si nécessaire : ouvre `config.php` et adapte les constantes :
   ```php
   const DB_HOST='localhost', DB_NAME='portfolio', DB_USER='root', DB_PASS='';
   ```
   Avec WampServer en installation standard, les valeurs par défaut fonctionnent.

4. **Lance l'installation** : ouvre [http://localhost/portfolio/install.php](http://localhost/portfolio/install.php) dans ton navigateur. Choisis un identifiant et un mot de passe (10 caractères minimum). Ce script crée la base de données, importe le schéma et enregistre l'administrateur.

5. **Supprime `install.php`** immédiatement après.

6. Accède au site :
   - **Site public** → [http://localhost/portfolio/](http://localhost/portfolio/)
   - **Administration** → [http://localhost/portfolio/admin.php](http://localhost/portfolio/admin.php)

---

## Utilisation de l'administration

Connecte-toi sur `admin.php` avec les identifiants créés à l'installation.

| Section | Ce que tu peux faire |
|---------|----------------------|
| **Paramètres** | Prénom, nom, titres animés, texte d'accueil, à propos, disponibilité, contacts (email, téléphone, LinkedIn, GitHub), statistiques, photo de profil, CV PDF |
| **Projets** | Ajouter / modifier / supprimer un projet : titre FR/EN, description FR/EN, points clés, technologies, lien projet, lien GitHub, image, ordre, visibilité |
| **Compétences** | Gérer les catégories et les compétences, avec traduction FR/EN |
| **Parcours** | Ajouter / modifier / supprimer des entrées de timeline (formation, expérience) |
| **Mot de passe** | Modifier le mot de passe administrateur |

---

## Base de données

Le schéma (`database/schema.sql`) crée cinq tables :

| Table | Contenu |
|-------|---------|
| `admins` | Comptes administrateurs (mots de passe bcrypt) |
| `settings` | Toutes les données textuelles et fichiers du site (clé → valeur FR + EN) |
| `projects` | Projets avec titres, descriptions, tags, liens, image, ordre |
| `skills` | Compétences groupées par catégorie |
| `education` | Entrées du parcours / timeline |

---

## Déploiement en production

> GitHub Pages ne fait pas tourner PHP. Il faut un hébergeur PHP/MySQL.

Hébergeurs compatibles (gratuits ou pas chers) : **InfinityFree**, **Hostinger**, **o2switch**, **PlanetHoster**.

### Étapes de déploiement

1. Crée une base de données MySQL chez ton hébergeur.
2. Importe `database/schema.sql` via phpMyAdmin.
3. Mets à jour `config.php` avec les identifiants de connexion fournis par l'hébergeur.
4. Upload tous les fichiers (FTP ou panneau de contrôle).
5. Ouvre `install.php` sur le domaine pour créer le compte admin.
6. Supprime `install.php`.

---

## Licence

Projet personnel — libre d'utilisation et d'adaptation.
