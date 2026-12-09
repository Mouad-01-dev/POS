# Conception - Acteur : Administrateur

Ce document décrit la conception pour l'acteur **Administrateur** de l'application Sellio.

---

## 1. Diagramme de cas d'utilisation (COV)

```mermaid
flowchart LR
    Admin((Administrateur))

    UC1([Se connecter])
    UC2([Créer un compte utilisateur])
    UC3([Modifier / désactiver un utilisateur])
    UC4([Consulter le tableau de bord])
    UC5([Consulter les ventes])
    UC6([Consulter le journal d'activité])
    UC7([Exporter les ventes en CSV])
    UC8([Configurer les paramètres du magasin])
    UC9([Sauvegarder la base de données])
    UC10([Se déconnecter])

    Admin --- UC1
    Admin --- UC2
    Admin --- UC3
    Admin --- UC4
    Admin --- UC5
    Admin --- UC6
    Admin --- UC7
    Admin --- UC8
    Admin --- UC9
    Admin --- UC10

    UC2 -.->|inclut| UC1
    UC4 -.->|inclut| UC1
    UC7 -.->|inclut| UC6
```

> Remarque : l'administrateur doit être connecté pour accéder aux fonctions de gestion. L'export CSV peut être réalisé depuis la consultation des ventes/journal.

---

## 2. Description textuelle des cas d'utilisation

### CU1 - Créer un compte utilisateur

| Élément | Description |
|---------|-------------|
| **Acteur** | Administrateur |
| **Pré-condition** | L'administrateur est connecté. La page "Utilisateurs" est accessible. |
| **Scénario nominal** | 1. L'administrateur clique sur "Ajouter un utilisateur". 2. Le système affiche le formulaire (nom, email, mot de passe, rôle). 3. L'administrateur saisit les informations et valide. 4. Le système vérifie les champs et le jeton CSRF. 5. Le système vérifie que l'email n'existe pas déjà. 6. Le système hache le mot de passe (`password_hash`) et insère l'utilisateur en base. 7. Le système enregistre l'action dans le journal. 8. Le système affiche un message de succès et redirige vers la liste. |
| **Scénarios d'erreur** | E1 : champ obligatoire manquant -> message d'erreur, formulaire conservé. E2 : email invalide -> message d'erreur. E3 : email déjà utilisé -> message "cet email existe déjà". E4 : jeton CSRF invalide -> refus de la requête. |
| **Post-condition** | Le nouvel utilisateur est créé (actif = 1) et peut se connecter selon son rôle. |

### CU2 - Consulter le tableau de bord

| Élément | Description |
|---------|-------------|
| **Acteur** | Administrateur |
| **Pré-condition** | L'administrateur est connecté. |
| **Scénario nominal** | 1. L'administrateur ouvre le tableau de bord. 2. Le système calcule les indicateurs : ventes du jour, chiffre d'affaires du mois, bénéfice, panier moyen, top produits, ventes par jour (7 derniers jours), ventes par caissier. 3. Le système affiche les cartes KPI et le graphique en barres (div Tailwind). 4. L'administrateur consulte les informations. |
| **Scénarios d'erreur** | E1 : aucune vente enregistrée -> affichage de valeurs à 0 et message "Aucune donnée". E2 : session expirée -> redirection vers la page de connexion. |
| **Post-condition** | Les statistiques sont affichées. Aucune modification en base. |

### CU3 - Consulter le journal et exporter les ventes

| Élément | Description |
|---------|-------------|
| **Acteur** | Administrateur |
| **Pré-condition** | L'administrateur est connecté. |
| **Scénario nominal** | 1. L'administrateur ouvre la page "Journal d'activité". 2. Le système affiche la liste des actions (utilisateur, action, détails, IP, date) avec pagination. 3. L'administrateur peut filtrer/rechercher. 4. L'administrateur clique sur "Exporter les ventes (CSV)". 5. Le système récupère les ventes (avec filtres si appliqués). 6. Le système génère un fichier CSV (`fputcsv`) et l'envoie au navigateur (`header Content-Type: text/csv`). 7. Le système enregistre l'action d'export dans le journal. |
| **Scénarios d'erreur** | E1 : aucune donnée à exporter -> message d'information. E2 : erreur d'écriture/flux -> message d'erreur. E3 : session expirée -> redirection vers connexion. |
| **Post-condition** | Le journal est consulté. Un fichier CSV est téléchargé si l'export est demandé. |

### CU4 - Configurer les paramètres du magasin

| Élément | Description |
|---------|-------------|
| **Acteur** | Administrateur |
| **Pré-condition** | L'administrateur est connecté. |
| **Scénario nominal** | 1. L'administrateur ouvre la page "Paramètres". 2. Le système affiche les paramètres actuels (nom, adresse, téléphone, TVA, devise, logo). 3. L'administrateur modifie les champs et valide. 4. Le système vérifie les données et le jeton CSRF. 5. Si un logo est envoyé, le système contrôle le fichier (`getimagesize`, extension) puis le sauvegarde (`move_uploaded_file`). 6. Le système met à jour la table `parametres`. 7. Le système journalise l'action et affiche un message de succès. |
| **Scénarios d'erreur** | E1 : champ invalide (TVA négative, téléphone vide) -> message d'erreur. E2 : image invalide -> refus du fichier. E3 : CSRF invalide -> refus. |
| **Post-condition** | Les paramètres du magasin sont mis à jour. |

### CU5 - Sauvegarder la base de données

| Élément | Description |
|---------|-------------|
| **Acteur** | Administrateur |
| **Pré-condition** | L'administrateur est connecté. Le serveur dispose des droits d'écriture. |
| **Scénario nominal** | 1. L'administrateur clique sur "Sauvegarder la base". 2. Le système génère un script SQL de sauvegarde (structure + données des tables). 3. Le système enregistre le fichier de sauvegarde sur le serveur (ou le propose au téléchargement). 4. Le système ajoute une entrée dans le journal. 5. Le système affiche un message de confirmation. |
| **Scénarios d'erreur** | E1 : échec d'écriture du fichier -> message d'erreur. E2 : base inaccessible -> message d'erreur. |
| **Post-condition** | Un fichier de sauvegarde SQL est créé. |

---

## 3. MCT (Modèle Conceptuel de Traitements)

### MCT - CU1 : Créer un compte utilisateur

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande d'ajout d'utilisateur | Afficher le formulaire de création | Formulaire affiché |
| Formulaire soumis | Vérifier les données (champs, email, CSRF) | Données valides ou erreurs |
| Données valides | Créer l'utilisateur (hachage mot de passe + insertion) | Utilisateur créé + journal + message succès |
| Données invalides | Renvoyer les erreurs | Message d'erreur affiché |

### MCT - CU2 : Consulter le tableau de bord

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture du dashboard | Calculer les indicateurs (ventes, CA, bénéfice, top produits) | Indicateurs calculés |
| Indicateurs calculés | Générer les données du graphique 7 jours | Graphique prêt |
| Données prêtes | Afficher le tableau de bord | KPI et graphique affichés |

### MCT - CU3 : Consulter le journal et exporter les ventes

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture du journal | Charger la liste des actions (pagination/filtres) | Journal affiché |
| Demande d'export CSV | Extraire les ventes selon filtres | Données extraites |
| Données extraites | Générer le fichier CSV et l'envoyer | Fichier CSV téléchargé + action journalisée |

### MCT - CU4 : Configurer les paramètres du magasin

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture des paramètres | Charger les paramètres existants | Formulaire pré-rempli |
| Formulaire soumis | Contrôler les champs + logo + CSRF | Données valides ou erreurs |
| Données valides | Mettre à jour les paramètres | Paramètres enregistrés + journal |

### MCT - CU5 : Sauvegarder la base de données

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande de sauvegarde | Lire la structure et les données des tables | Script SQL généré |
| Script généré | Écrire le fichier / proposer le téléchargement | Sauvegarde disponible + journal |

---

## 4. MOT (Modèle Organisationnel de Traitements)

### MOT - CU1 : Créer un compte utilisateur

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Ouvrir le formulaire et saisir les informations | Navigateur web (PC) | Administrateur | Manuel | 1-2 min |
| Contrôle | Vérifier champs, email, unicité, CSRF | Serveur web (PHP) | Système | Automatique | < 1 s |
| Traitement | Hacher le mot de passe et insérer l'utilisateur | Serveur + MySQL | Système | Automatique | < 1 s |
| Sortie | Enregistrer le journal et afficher le résultat | Serveur + Navigateur | Système | Automatique | < 1 s |

### MOT - CU2 : Consulter le tableau de bord

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Demande | Ouvrir le tableau de bord | Navigateur web | Administrateur | Manuel | 5 s |
| Calcul | Calculer KPI et statistiques (SQL) | Serveur + MySQL | Système | Automatique | < 2 s |
| Affichage | Afficher cartes KPI et graphique | Navigateur web | Système | Automatique | < 1 s |
| Consultation | Lire et analyser les indicateurs | Navigateur web | Administrateur | Manuel | 1-5 min |

### MOT - CU3 : Consulter le journal et exporter les ventes

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Consultation | Ouvrir le journal / filtrer | Navigateur web | Administrateur | Manuel | 1-2 min |
| Recherche | Récupérer les lignes du journal (SQL) | Serveur + MySQL | Système | Automatique | < 1 s |
| Décision | Cliquer sur "Exporter CSV" | Navigateur web | Administrateur | Manuel | 5 s |
| Export | Générer et télécharger le CSV | Serveur + Navigateur | Système | Automatique | < 2 s |

### MOT - CU4 : Configurer les paramètres du magasin

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Modifier les paramètres et/ou logo | Navigateur web | Administrateur | Manuel | 1-3 min |
| Contrôle | Valider les champs, CSRF et image | Serveur web (PHP) | Système | Automatique | < 1 s |
| Enregistrement | Mettre à jour la table parametres | Serveur + MySQL | Système | Automatique | < 1 s |
| Confirmation | Afficher le message de succès | Navigateur web | Système | Automatique | < 1 s |

### MOT - CU5 : Sauvegarder la base de données

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Déclenchement | Cliquer sur "Sauvegarder" | Navigateur web | Administrateur | Manuel | 5 s |
| Génération | Générer le script SQL de sauvegarde | Serveur web (PHP/MySQL) | Système | Automatique | 2-10 s |
| Stockage | Sauvegarder/télécharger le fichier | Serveur / Navigateur | Système | Automatique | < 2 s |
| Traçabilité | Ajouter une entrée dans le journal | Serveur + MySQL | Système | Automatique | < 1 s |
