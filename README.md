# Sellio - Application de Point de Vente (POS)

Projet p?dagogique (licence) : application POS en **PHP natif orient? objet** (style TP), architecture **MVC simple**, base **MySQL** via **mysqli proc?dural**.

## 1. Pr?requis

- **XAMPP** (Windows/Linux/macOS) ou **Laragon** (Windows)
- PHP 8.x (inclus dans XAMPP/Laragon)
- MySQL / MariaDB (inclus)
- Navigateur web (Chrome/Firefox)

## 2. Activer les serveurs

### Option A - XAMPP
1. Installer XAMPP : https://www.apachefriends.org/
2. Ouvrir le **XAMPP Control Panel**.
3. Cliquer **Start** sur **Apache** et **Start** sur **MySQL**.
4. V?rifier : Apache sur le port 80 (ou 8080) et MySQL sur 3306.
5. Si Apache ne d?marre pas (port 80 occup?) : Config > httpd.conf -> remplacer Listen 80 par Listen 8080, puis utiliser http://localhost:8080/...

### Option B - Laragon
1. Installer Laragon : https://laragon.org/
2. Ouvrir Laragon et cliquer **D?marrer tout** (Start All).
3. Apache/Nginx et MySQL d?marrent automatiquement.

## 3. Installation du projet

1. Copier le dossier du projet dans le dossier web :
   - XAMPP (Windows) : C:\xampp\htdocs\pos (ou sellio)
   - Laragon : C:\laragon\www\pos
2. V?rifier la connexion MySQL dans config/Connection.php :
   - serveur : localhost
   - utilisateur : 
oot
   - mot de passe : ` (vide par d?faut)
   - base : sellio_db
3. **Cr?er la base + tables + donn?es de test** (? ex?cuter une seule fois) :
   - Ouvrir dans le navigateur : http://localhost/pos/database.php
   - Le script cr?e la base sellio_db, les 19 tables et ins?re les comptes/donn?es de d?monstration.
4. Ouvrir l'application :
   - http://localhost/pos/

> Alternative : importer sql/sellio.sql via phpMyAdmin (http://localhost/phpmyadmin).

## 4. Comptes de d?monstration

| R?le | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | admin@sellio.ma | Admin@123 |
| Gestionnaire stock | stock@sellio.ma | Stock@123 |
| Caissier | caissier@sellio.ma | Caissier@123 |
| Client | client@sellio.ma | Client@123 |

Les mots de passe sont stock?s hach?s (password_hash / password_verify).

## 5. Structure du projet (MVC simple, style TP)

`
pos/
??? index.php                 # Point d'entr?e (inclut le login)
??? database.php              # Cr?ation BDD + tables + donn?es test (ex?cuter 1 fois)
??? config/Connection.php     # Classe Connection (mysqli)
??? models/                   # Utilisateur + admin/stock/caissier/client
??? controllers/              # login/logout/inscription + scripts par r?le
??? views/                    # auth + vues par r?le
??? includes/                 # auth.php, headers/footers par r?le
??? assets/                   # css, js (admin/stock/caissier/client), uploads
??? sql/sellio.sql            # Script SQL (MPD)
??? docs/                     # Conception (MCD/MLD/UML/cas d'utilisation/s?quences)
`

## 6. Fonctionnalit?s principales

- **Admin** : dashboard (CA/jour-mois, ventes/jour, top produits, ruptures), CRUD utilisateurs + activation/blocage, CRUD cat?gories, consultation ventes, statistiques (Chart.js CDN), export ventes CSV, journal d'activit?, param?tres, sauvegarde BDD.
- **Stock** : CRUD produits (code-barres unique 12 chiffres, image), import CSV, fournisseurs, approvisionnements (transaction + mouvement entr?e), mouvements, inventaire (?cart + ajustement), alertes rupture/p?remption, impression ?tiquettes code-barres.
- **Caissier** : ouverture/fermeture caisse (?cart), POS avec scan code-barres (champ focus + Entr?e, bip, +1 si d?j? scann?), recherche produit, panier, remise, paiement esp?ces/carte, monnaie, ticket imprimable, retours, historique. Vente en transaction (stock d?cr?ment?, mouvements sortie, points fid?lit?).
- **Client** : inscription (carte fid?lit? cr??e), catalogue (filtre/tri), d?tail produit + avis (?toiles) + favoris, historique achats + ticket, fid?lit? (points/niveau), promotions, r?clamations, profil.

## 7. Notes techniques

- PHP natif POO, **sans framework, sans Composer, sans PDO, sans namespaces/autoload**.
- MySQL via **mysqli proc?dural** (mysqli_connect, mysqli_query, mysqli_fetch_assoc, ...).
- Tailwind CSS via CDN : https://cdn.tailwindcss.com/3.4.17 (connexion internet requise pour le style). Chart.js via CDN (admin stats).
- JS simple (pas de librairie, pas de fetch) : scan code-barres, panier localStorage, mode sombre localStorage.
- S?curit? : sessions, expiration 30 min, contr?le de r?le (includes/auth.php), mots de passe hach?s, mysqli_real_escape_string + intval/floatval, htmlspecialchars ? l'affichage.
- Pour r?initialiser : r?-ex?cuter database.php (ou r?-importer sql/sellio.sql).

## 8. Git / GitHub

`ash
git init
git add .
git commit -m "Initial commit - Sellio POS"
# puis ajouter un remote GitHub :
# git remote add origin https://github.com/<user>/<repo>.git
# git push -u origin master
`

Un fichier .gitignore est fourni (uploads, fichiers OS/IDE).
