# Sellio - Conception globale

Ce document présente la conception globale du projet **Sellio** (application de point de vente, POS), réalisée de manière simple, au niveau d'un cours de licence.

---

## 1. Dictionnaire de données

| Code | Désignation | Type | Taille / Format | Remarque |
|------|-------------|------|------------------|----------|
| id_utilisateur | Identifiant utilisateur | Entier | INT, auto | Clé primaire |
| nom_utilisateur | Nom complet | Texte | VARCHAR(100) | Obligatoire |
| email | Adresse email | Texte | VARCHAR(150) | Unique, obligatoire |
| mot_de_passe | Mot de passe haché | Texte | VARCHAR(255) | `password_hash()` |
| role | Rôle de l'utilisateur | Énumération | admin/stock/caissier/client | Obligatoire |
| actif | Compte actif | Booléen | TINYINT(1) | 1 = actif, 0 = bloqué |
| tentatives | Nombre d'échecs connexion | Entier | INT | Blocage à 5 |
| derniere_connexion | Date dernière connexion | Date/Heure | DATETIME | Peut être NULL |
| created_at | Date de création | Date/Heure | DATETIME | Par défaut now |
| id_categorie | Identifiant catégorie | Entier | INT, auto | Clé primaire |
| nom_categorie | Nom de la catégorie | Texte | VARCHAR(100) | Unique |
| description_categorie | Description | Texte | TEXT | Facultatif |
| id_parametre | Identifiant paramètres | Entier | INT, auto | Clé primaire |
| nom_magasin | Nom du magasin | Texte | VARCHAR(150) |  |
| adresse_magasin | Adresse | Texte | VARCHAR(255) |  |
| telephone_magasin | Téléphone | Texte | VARCHAR(30) |  |
| taux_tva | Taux de TVA | Décimal | DECIMAL(5,2) | En % |
| devise | Devise | Texte | VARCHAR(10) | Ex : DH |
| logo | Chemin du logo | Texte | VARCHAR(255) | Facultatif |
| id_journal | Identifiant journal | Entier | INT, auto | Clé primaire |
| action | Action réalisée | Texte | VARCHAR(100) | Ex: connexion, ajout produit |
| details | Détails de l'action | Texte | TEXT | Facultatif |
| ip | Adresse IP | Texte | VARCHAR(45) |  |
| date_action | Date de l'action | Date/Heure | DATETIME |  |
| id_produit | Identifiant produit | Entier | INT, auto | Clé primaire |
| nom_produit | Nom du produit | Texte | VARCHAR(150) |  |
| code_barres | Code-barres | Texte | VARCHAR(50) | Unique, 12 chiffres |
| prix_achat | Prix d'achat | Décimal | DECIMAL(10,2) |  |
| prix_vente | Prix de vente | Décimal | DECIMAL(10,2) |  |
| stock | Quantité en stock | Entier | INT |  |
| seuil_alerte | Seuil d'alerte | Entier | INT | Rupture si stock <= seuil |
| date_peremption | Date de péremption | Date | DATE | NULL si non périssable |
| image | Image du produit | Texte | VARCHAR(255) | Chemin fichier |
| id_fournisseur | Identifiant fournisseur | Entier | INT, auto | Clé primaire |
| nom_fournisseur | Nom fournisseur | Texte | VARCHAR(150) |  |
| telephone_fournisseur | Téléphone | Texte | VARCHAR(30) |  |
| adresse_fournisseur | Adresse | Texte | VARCHAR(255) |  |
| id_approvisionnement | Identifiant approvisionnement | Entier | INT, auto | Clé primaire |
| quantite_appro | Quantité approvisionnée | Entier | INT | > 0 |
| prix_achat_appro | Prix d'achat unitaire | Décimal | DECIMAL(10,2) | Au moment de l'achat |
| date_appro | Date d'approvisionnement | Date/Heure | DATETIME |  |
| id_mouvement | Identifiant mouvement | Entier | INT, auto | Clé primaire |
| type_mouvement | Type de mouvement | Énumération | entree/sortie/ajustement |  |
| quantite_mouvement | Quantité | Entier | INT |  |
| motif | Motif du mouvement | Texte | VARCHAR(255) |  |
| date_mouvement | Date du mouvement | Date/Heure | DATETIME |  |
| id_inventaire | Identifiant inventaire | Entier | INT, auto | Clé primaire |
| stock_theorique | Stock théorique | Entier | INT | Stock système |
| stock_reel | Stock réel compté | Entier | INT | Stock physique |
| date_inventaire | Date inventaire | Date/Heure | DATETIME |  |
| id_caisse | Identifiant caisse | Entier | INT, auto | Clé primaire |
| date_ouverture | Date ouverture | Date/Heure | DATETIME |  |
| date_fermeture | Date fermeture | Date/Heure | DATETIME | NULL si ouverte |
| fond_initial | Fond initial | Décimal | DECIMAL(10,2) |  |
| total_encaisse | Total encaissé | Décimal | DECIMAL(10,2) |  |
| ecart | Écart de caisse | Décimal | DECIMAL(10,2) | réel - théorique |
| id_vente | Identifiant vente | Entier | INT, auto | Clé primaire |
| date_vente | Date de vente | Date/Heure | DATETIME |  |
| total | Total vente | Décimal | DECIMAL(10,2) |  |
| remise | Remise | Décimal | DECIMAL(10,2) | Montant remise |
| id_ligne_vente | Identifiant ligne | Entier | INT, auto | Clé primaire |
| quantite_vendue | Quantité vendue | Entier | INT |  |
| prix_unitaire | Prix unitaire | Décimal | DECIMAL(10,2) | Prix au moment vente |
| id_paiement | Identifiant paiement | Entier | INT, auto | Clé primaire |
| mode_paiement | Mode de paiement | Énumération | especes/carte |  |
| montant_recu | Montant reçu | Décimal | DECIMAL(10,2) |  |
| monnaie_rendue | Monnaie rendue | Décimal | DECIMAL(10,2) |  |
| id_retour | Identifiant retour | Entier | INT, auto | Clé primaire |
| quantite_retour | Quantité retournée | Entier | INT |  |
| motif_retour | Motif du retour | Texte | VARCHAR(255) |  |
| statut_retour | Statut du retour | Énumération | demande/accepte/refuse |  |
| date_retour | Date du retour | Date/Heure | DATETIME |  |
| id_carte | Identifiant carte fidélité | Entier | INT, auto | Clé primaire |
| code_carte | Code carte | Texte | VARCHAR(30) | Unique, scannable |
| points | Points fidélité | Entier | INT | 1 point / 10 DH |
| niveau | Niveau fidélité | Énumération | Bronze/Argent/Or |  |
| id_promotion | Identifiant promotion | Entier | INT, auto | Clé primaire |
| pourcentage | Pourcentage remise | Décimal | DECIMAL(5,2) |  |
| date_debut | Date début | Date | DATE |  |
| date_fin | Date fin | Date | DATE |  |
| id_avis | Identifiant avis | Entier | INT, auto | Clé primaire |
| note | Note | Entier | INT | 1 à 5 |
| commentaire | Commentaire | Texte | TEXT |  |
| date_avis | Date avis | Date/Heure | DATETIME |  |
| id_reclamation | Identifiant réclamation | Entier | INT, auto | Clé primaire |
| message_reclamation | Message | Texte | TEXT |  |
| statut_reclamation | Statut | Énumération | ouverte/traitee |  |
| date_reclamation | Date réclamation | Date/Heure | DATETIME |  |
| id_favori | Identifiant favori | Entier | INT, auto | Clé primaire |

---

## 2. MCD global (Merise)

### 2.1 Règles de gestion (principales)

- Un utilisateur possède un rôle (admin, stock, caissier, client) et un seul.
- Une catégorie contient zéro ou plusieurs produits ; un produit appartient à une seule catégorie.
- Un produit peut être approvisionné plusieurs fois ; un approvisionnement concerne un seul produit, un seul fournisseur et est réalisé par un gestionnaire de stock.
- Un produit peut avoir plusieurs mouvements de stock.
- Un gestionnaire de stock réalise des inventaires ; chaque inventaire concerne un produit.
- Un caissier ouvre plusieurs caisses (dans le temps) ; une caisse est ouverte par un seul caissier.
- Une vente est enregistrée sur une caisse, par un caissier, et peut être associée à un client (ou non).
- Une vente contient une ou plusieurs lignes de vente ; chaque ligne concerne un seul produit.
- Une vente donne lieu à un ou plusieurs paiements (simplement 1 dans la version de base).
- Un retour concerne une vente et un produit.
- Un client possède au plus une carte de fidélité.
- Un produit peut avoir plusieurs promotions, avis ; un client peut donner des avis, des réclamations, des favoris.
- Le journal enregistre les actions des utilisateurs.

### 2.2 MCD (diagramme ER avec cardinalités)

> Lecture Merise : côté entité, on indique la cardinalité (0,1) ou (1,1) ou (0,n) ou (1,n).  
> Le diagramme ci-dessous (Mermaid `erDiagram`) représente les entités et associations avec cardinalités.

```mermaid
erDiagram
    UTILISATEUR ||--o{ JOURNAL : "effectue"
    UTILISATEUR ||--o{ APPROVISIONNEMENT : "realise"
    UTILISATEUR ||--o{ INVENTAIRE : "realise"
    UTILISATEUR ||--o{ CAISSE : "ouvre"
    UTILISATEUR ||--o{ VENTE : "encaisse"
    UTILISATEUR ||--o{ VENTE : "passe"
    UTILISATEUR ||--o| CARTE_FIDELITE : "possede"
    UTILISATEUR ||--o{ AVIS : "donne"
    UTILISATEUR ||--o{ RECLAMATION : "depose"
    UTILISATEUR ||--o{ FAVORI : "ajoute"

    CATEGORIE ||--o{ PRODUIT : "contient"
    FOURNISSEUR ||--o{ APPROVISIONNEMENT : "fournit"
    PRODUIT ||--o{ APPROVISIONNEMENT : "concerne"
    PRODUIT ||--o{ MOUVEMENT_STOCK : "subit"
    PRODUIT ||--o{ INVENTAIRE : "controle"
    PRODUIT ||--o{ LIGNE_VENTE : "apparait_dans"
    PRODUIT ||--o{ PROMOTION : "beneficie"
    PRODUIT ||--o{ AVIS : "recoit"
    PRODUIT ||--o{ FAVORI : "est_favori"
    PRODUIT ||--o{ RETOUR : "est_retourne"

    CAISSE ||--o{ VENTE : "enregistre"
    VENTE ||--|{ LIGNE_VENTE : "contient"
    VENTE ||--|{ PAIEMENT : "reglee_par"
    VENTE ||--o{ RETOUR : "fait_l_objet"
    VENTE ||--o{ RECLAMATION : "concerne"

    UTILISATEUR {
        int id PK
        string nom
        string email
        string mot_de_passe
        string role
        bool actif
        int tentatives
        datetime derniere_connexion
        datetime created_at
    }

    CATEGORIE {
        int id PK
        string nom
        string description
    }

    PRODUIT {
        int id PK
        string nom
        string code_barres
        decimal prix_achat
        decimal prix_vente
        int stock
        int seuil_alerte
        date date_peremption
        string image
        int categorie_id FK
    }

    FOURNISSEUR {
        int id PK
        string nom
        string telephone
        string adresse
    }

    APPROVISIONNEMENT {
        int id PK
        int produit_id FK
        int fournisseur_id FK
        int gestionnaire_id FK
        int quantite
        decimal prix_achat
        datetime date_appro
    }

    MOUVEMENT_STOCK {
        int id PK
        int produit_id FK
        string type
        int quantite
        string motif
        datetime date_mouvement
    }

    INVENTAIRE {
        int id PK
        int produit_id FK
        int gestionnaire_id FK
        int stock_theorique
        int stock_reel
        datetime date_inventaire
    }

    CAISSE {
        int id PK
        int caissier_id FK
        datetime date_ouverture
        datetime date_fermeture
        decimal fond_initial
        decimal total_encaisse
        decimal ecart
    }

    VENTE {
        int id PK
        datetime date_vente
        decimal total
        decimal remise
        int caisse_id FK
        int caissier_id FK
        int client_id FK
    }

    LIGNE_VENTE {
        int id PK
        int vente_id FK
        int produit_id FK
        int quantite
        decimal prix_unitaire
    }

    PAIEMENT {
        int id PK
        int vente_id FK
        string mode
        decimal montant_recu
        decimal monnaie_rendue
    }

    RETOUR {
        int id PK
        int vente_id FK
        int produit_id FK
        int quantite
        string motif
        string statut
        datetime date_retour
    }

    CARTE_FIDELITE {
        int id PK
        int client_id FK
        string code_carte
        int points
        string niveau
    }

    PROMOTION {
        int id PK
        int produit_id FK
        decimal pourcentage
        date date_debut
        date date_fin
    }

    AVIS {
        int id PK
        int client_id FK
        int produit_id FK
        int note
        string commentaire
        datetime date_avis
    }

    RECLAMATION {
        int id PK
        int client_id FK
        int vente_id FK
        string message
        string statut
        datetime date_reclamation
    }

    FAVORI {
        int id PK
        int client_id FK
        int produit_id FK
    }

    JOURNAL {
        int id PK
        int utilisateur_id FK
        string action
        string details
        string ip
        datetime date_action
    }

    PARAMETRE {
        int id PK
        string nom_magasin
        string adresse
        string telephone
        decimal taux_tva
        string devise
        string logo
    }
```

### 2.3 Cardinalités (notation Merise, résumé)

| Association | Entité A | Card. A | Entité B | Card. B |
|-------------|----------|---------|----------|---------|
| APPARTENIR | CATEGORIE | (1,1) côté produit | PRODUIT | (0,n) côté catégorie |
| EFFECTUER | UTILISATEUR | (0,n) | JOURNAL | (1,1) |
| FOURNIR | FOURNISSEUR | (0,n) | APPROVISIONNEMENT | (1,1) |
| CONCERNER | PRODUIT | (0,n) | APPROVISIONNEMENT | (1,1) |
| REALISER_APPRO | UTILISATEUR(stock) | (0,n) | APPROVISIONNEMENT | (1,1) |
| MOUVOIR | PRODUIT | (0,n) | MOUVEMENT_STOCK | (1,1) |
| INVENTORIER | PRODUIT | (0,n) | INVENTAIRE | (1,1) |
| REALISER_INV | UTILISATEUR(stock) | (0,n) | INVENTAIRE | (1,1) |
| OUVRIR | UTILISATEUR(caissier) | (0,n) | CAISSE | (1,1) |
| ENREGISTRER | CAISSE | (0,n) | VENTE | (1,1) |
| ENCAISSER | UTILISATEUR(caissier) | (0,n) | VENTE | (1,1) |
| PASSER | UTILISATEUR(client) | (0,n) | VENTE | (0,1) |
| CONTENIR | VENTE | (1,n) | LIGNE_VENTE | (1,1) |
| PORTER_SUR | PRODUIT | (0,n) | LIGNE_VENTE | (1,1) |
| REGLER | VENTE | (1,n) | PAIEMENT | (1,1) |
| RETOURNER | VENTE | (0,n) | RETOUR | (1,1) |
| POSSEDER | UTILISATEUR(client) | (0,1) | CARTE_FIDELITE | (1,1) |
| BENEFICIER | PRODUIT | (0,n) | PROMOTION | (1,1) |
| DONNER | UTILISATEUR(client) | (0,n) | AVIS | (1,1) |
| RECEVOIR | PRODUIT | (0,n) | AVIS | (1,1) |
| DEPOSER | UTILISATEUR(client) | (0,n) | RECLAMATION | (1,1) |
| CONCERNER_REC | VENTE | (0,n) | RECLAMATION | (1,1) |
| FAVORISER | UTILISATEUR(client) | (0,n) | FAVORI | (1,1) |

---

## 3. MLD global (Modèle Logique de Données)

Les clés primaires sont en **gras**, les clés étrangères sont préfixées par `#`.

- **UTILISATEURS**(**id**, nom, email, mot_de_passe, role, actif, tentatives, derniere_connexion, created_at)
- **CATEGORIES**(**id**, nom, description)
- **PARAMETRES**(**id**, nom_magasin, adresse, telephone, taux_tva, devise, logo)
- **JOURNAL**(**id**, #utilisateur_id, action, details, ip, date_action)
- **PRODUITS**(**id**, nom, code_barres, prix_achat, prix_vente, stock, seuil_alerte, date_peremption, image, #categorie_id)
- **FOURNISSEURS**(**id**, nom, telephone, adresse)
- **APPROVISIONNEMENTS**(**id**, #produit_id, #fournisseur_id, #gestionnaire_id, quantite, prix_achat, date_appro)
- **MOUVEMENTS_STOCK**(**id**, #produit_id, type, quantite, motif, date_mouvement)
- **INVENTAIRES**(**id**, #produit_id, #gestionnaire_id, stock_theorique, stock_reel, date_inventaire)
- **CAISSES**(**id**, #caissier_id, date_ouverture, date_fermeture, fond_initial, total_encaisse, ecart)
- **VENTES**(**id**, date_vente, total, remise, #caisse_id, #caissier_id, #client_id)
- **LIGNES_VENTE**(**id**, #vente_id, #produit_id, quantite, prix_unitaire)
- **PAIEMENTS**(**id**, #vente_id, mode, montant_recu, monnaie_rendue)
- **RETOURS**(**id**, #vente_id, #produit_id, quantite, motif, statut, date_retour)
- **CARTES_FIDELITE**(**id**, #client_id, code_carte, points, niveau)
- **PROMOTIONS**(**id**, #produit_id, pourcentage, date_debut, date_fin)
- **AVIS**(**id**, #client_id, #produit_id, note, commentaire, date_avis)
- **RECLAMATIONS**(**id**, #client_id, #vente_id, message, statut, date_reclamation)
- **FAVORIS**(**id**, #client_id, #produit_id)

**Contraintes principales :**
- `UTILISATEURS.email` UNIQUE
- `CATEGORIES.nom` UNIQUE
- `PRODUITS.code_barres` UNIQUE
- `CARTES_FIDELITE.client_id` UNIQUE, `CARTES_FIDELITE.code_carte` UNIQUE
- `VENTES.client_id` peut être NULL (vente sans client fidélité)
- Clés étrangères avec intégrité référentielle (InnoDB)

---

## 4. MPD (Modèle Physique de Données)

Le MPD est le script SQL exécutable MySQL (moteur InnoDB, encodage `utf8mb4`).  
Il sera fourni dans le fichier : **`sql/sellio.sql`**.

Le script contiendra :
- la création de la base `sellio`
- les 19 tables avec types, clés primaires, clés étrangères
- des données de test : 1 compte par rôle (mots de passe hachés), 4 catégories, 2 fournisseurs, 15 produits avec codes-barres, 40 ventes de test réparties sur 14 jours

*(Le script complet sera généré à l'étape 2 du projet.)*

---

## 5. Diagramme de classes UML global

Le diagramme montre l'héritage `Utilisateur` -> 4 acteurs, et les principales associations métiers.

```mermaid
classDiagram
    class Utilisateur {
        +int id
        +string nom
        +string email
        +string motDePasse
        +string role
        +bool actif
        +int tentatives
        +datetime derniereConnexion
        +seConnecter()
        +seDeconnecter()
    }

    class Administrateur {
        +gererUtilisateurs()
        +consulterStatistiques()
        +consulterJournal()
        +exporterVentes()
        +sauvegarderBase()
    }

    class GestionnaireStock {
        +gererProduits()
        +gererFournisseurs()
        +approvisionner()
        +realiserInventaire()
        +imprimerEtiquettes()
    }

    class Caissier {
        +ouvrirCaisse()
        +enregistrerVente()
        +encaisser()
        +fermerCaisse()
        +traiterRetour()
    }

    class Client {
        +sInscrire()
        +consulterCatalogue()
        +consulterAchats()
        +deposerReclamation()
        +donnerAvis()
    }

    Utilisateur <|-- Administrateur
    Utilisateur <|-- GestionnaireStock
    Utilisateur <|-- Caissier
    Utilisateur <|-- Client

    class Categorie {
        +int id
        +string nom
        +string description
    }
    class Produit {
        +int id
        +string nom
        +string codeBarres
        +decimal prixAchat
        +decimal prixVente
        +int stock
        +int seuilAlerte
        +date datePeremption
        +string image
    }
    class Fournisseur {
        +int id
        +string nom
        +string telephone
        +string adresse
    }
    class Approvisionnement {
        +int id
        +int quantite
        +decimal prixAchat
        +datetime dateAppro
    }
    class MouvementStock {
        +int id
        +string type
        +int quantite
        +string motif
        +datetime dateMouvement
    }
    class Inventaire {
        +int id
        +int stockTheorique
        +int stockReel
        +datetime dateInventaire
    }
    class Caisse {
        +int id
        +datetime dateOuverture
        +datetime dateFermeture
        +decimal fondInitial
        +decimal totalEncaisse
        +decimal ecart
    }
    class Vente {
        +int id
        +datetime dateVente
        +decimal total
        +decimal remise
    }
    class LigneVente {
        +int id
        +int quantite
        +decimal prixUnitaire
    }
    class Paiement {
        +int id
        +string mode
        +decimal montantRecu
        +decimal monnaieRendue
    }
    class Retour {
        +int id
        +int quantite
        +string motif
        +string statut
    }
    class CarteFidelite {
        +int id
        +string codeCarte
        +int points
        +string niveau
    }
    class Promotion {
        +int id
        +decimal pourcentage
        +date dateDebut
        +date dateFin
    }
    class Avis {
        +int id
        +int note
        +string commentaire
    }
    class Reclamation {
        +int id
        +string message
        +string statut
    }
    class Favori {
        +int id
    }
    class Journal {
        +int id
        +string action
        +string details
        +string ip
        +datetime dateAction
    }

    Categorie "1" -- "0..*" Produit : contient
    Produit "1" -- "0..*" Approvisionnement : concerne
    Fournisseur "1" -- "0..*" Approvisionnement : fournit
    GestionnaireStock "1" -- "0..*" Approvisionnement : realise
    Produit "1" -- "0..*" MouvementStock : subit
    Produit "1" -- "0..*" Inventaire : controle
    GestionnaireStock "1" -- "0..*" Inventaire : realise

    Caissier "1" -- "0..*" Caisse : ouvre
    Caisse "1" -- "0..*" Vente : enregistre
    Caissier "1" -- "0..*" Vente : encaisse
    Client "0..1" -- "0..*" Vente : passe
    Vente "1" -- "1..*" LigneVente : contient
    Produit "1" -- "0..*" LigneVente : reference
    Vente "1" -- "1..*" Paiement : reglee_par
    Vente "1" -- "0..*" Retour : concerne
    Produit "1" -- "0..*" Retour : retourne

    Client "1" -- "0..1" CarteFidelite : possede
    Produit "1" -- "0..*" Promotion : beneficie
    Client "1" -- "0..*" Avis : donne
    Produit "1" -- "0..*" Avis : recoit
    Client "1" -- "0..*" Reclamation : depose
    Vente "1" -- "0..*" Reclamation : concerne
    Client "1" -- "0..*" Favori : ajoute
    Produit "1" -- "0..*" Favori : est

    Utilisateur "1" -- "0..*" Journal : trace
```

---

## 6. Remarques de conception

- **Héritage** : une seule table `utilisateurs` avec un champ `role` (héritage par table unique, simple à implémenter en PHP/MySQL).
- **Code-barres** : stocké en texte, unique, utilisé au scan (caisse) et pour les étiquettes (stock).
- **Vente** : transaction mysqli pour garantir la cohérence (vente + lignes + paiement + baisse stock + mouvement).
- **Sécurité** : mots de passe hachés, CSRF, requêtes préparées, contrôle de rôle.
- **Simplicité** : pas de framework, pas d'ORM, code lisible pour un contexte de cours.
