# Sellio - Application de Point de Vente (POS)

Projet pédagogique (licence) : application POS en **PHP natif orienté objet** avec architecture **MVC**, base **MySQL** (mysqli).

## 1. Prérequis

- **XAMPP** (Windows/Linux/macOS) ou **Laragon** (Windows)
- PHP 8.x (inclus dans XAMPP/Laragon)
- MySQL / MariaDB (inclus)
- Un navigateur web moderne

## 2. Installation

### Option A — Avec XAMPP

1. **Installer XAMPP** depuis https://www.apachefriends.org/
2. **Démarrer les serveurs** :
   - Ouvrir le *XAMPP Control Panel*
   - Cliquer sur **Start** pour **Apache**
   - Cliquer sur **Start** pour **MySQL**
   - Vérifier que Apache écoute sur le port 80 (ou 8080) et MySQL sur 3306
3. **Copier le projet** dans le dossier web de XAMPP :
   - Windows : `C:\xampp\htdocs\sellio`
   - (ou cloner/copier ce dossier directement dans `htdocs`)
4. **Créer la base de données** :
   - Ouvrir http://localhost/phpmyadmin
   - Cliquer sur **Importer**
   - Choisir le fichier `sql/sellio.sql`
   - Cliquer sur **Exécuter**
5. **Configurer la connexion** (si besoin) dans `config/config.php` :
   - `DB_HOST` = `localhost`
   - `DB_USER` = `root`
   - `DB_PASS` = `` (vide par défaut sous XAMPP)
   - `DB_NAME` = `sellio`
6. **Créer le premier administrateur** (une seule fois) :
   - Ouvrir http://localhost/sellio/install.php
   - Puis **supprimer** le fichier `install.php`
7. **Ouvrir l'application** :
   - http://localhost/sellio/

### Option B — Avec Laragon

1. **Installer Laragon** depuis https://laragon.org/
2. **Démarrer les serveurs** :
   - Ouvrir Laragon
   - Cliquer sur **Démarrer tout** (Start All)
   - Laragon démarre Apache/Nginx et MySQL
3. **Copier le projet** dans :
   - `C:\laragon\www\sellio`
4. **Créer la base de données** :
   - Ouvrir http://localhost/phpmyadmin (ou HeidiSQL fourni par Laragon)
   - Importer `sql/sellio.sql`
5. **Configurer** `config/config.php` si nécessaire (par défaut Laragon : user `root`, mot de passe vide).
6. Lancer `http://localhost/sellio/install.php` puis supprimer `install.php`.
7. Ouvrir http://localhost/sellio/

## 3. Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | admin@sellio.ma | Admin@123 |
| Gestionnaire stock | stock@sellio.ma | Stock@123 |
| Caissier | caissier@sellio.ma | Caissier@123 |
| Client | client@sellio.ma | Client@123 |

> Les mots de passe sont stockés hachés (`password_hash`) dans la base.

## 4. Structure du projet (MVC)

```
sellio/
├── index.php           # Contrôleur frontal (routeur)
├── install.php         # Création du premier admin (à supprimer)
├── config/             # Configuration
├── core/               # Classes de base (Database, Router, Auth, Csrf...)
├── models/             # Modèles (requêtes SQL) par rôle
├── controllers/        # Contrôleurs par rôle
├── views/              # Vues (HTML/PHP) par rôle
├── assets/             # CSS, JS, uploads
├── sql/                # Script SQL
└── docs/               # Conception (MCD, UML, cas d'utilisation...)
```

## 5. Remarques

- Projet **sans framework**, sans Composer, sans PDO : uniquement **mysqli**.
- Tailwind CSS chargé via CDN (connexion internet requise pour le style).
- Pour réinitialiser la base : ré-importer `sql/sellio.sql` dans phpMyAdmin.

## 6. Dépannage (serveurs)

- **Apache ne démarre pas** : le port 80 est peut-être occupé (Skype/IIS). Dans XAMPP Config > httpd.conf, changer `Listen 80` en `Listen 8080`, puis accéder à `http://localhost:8080/sellio/`.
- **MySQL ne démarre pas** : port 3306 occupé. Changer le port dans XAMPP Config et dans `config/config.php`.
- **Erreur de connexion BDD** : vérifier les identifiants dans `config/config.php`.
- **Page blanche** : activer l'affichage des erreurs dans `php.ini` (`display_errors=On`) ou consulter `apache/logs/error.log`.
