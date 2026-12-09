# Conception - Acteur : Client

Ce document décrit la conception pour l'acteur **Client** de l'application Sellio.

---

## 1. Diagramme de cas d'utilisation (COV)

```mermaid
flowchart LR
    Client((Client))

    UC1([S'inscrire])
    UC2([Se connecter])
    UC3([Consulter le catalogue])
    UC4([Consulter le détail produit])
    UC5([Consulter mes achats / tickets])
    UC6([Consulter carte fidélité / points])
    UC7([Déposer une réclamation])
    UC8([Donner un avis])
    UC9([Gérer les favoris])
    UC10([Consulter les promotions])
    UC11([Gérer le profil])
    UC12([Se déconnecter])

    Client --- UC1
    Client --- UC2
    Client --- UC3
    Client --- UC4
    Client --- UC5
    Client --- UC6
    Client --- UC7
    Client --- UC8
    Client --- UC9
    Client --- UC10
    Client --- UC11
    Client --- UC12

    UC5 -.->|inclut| UC2
    UC6 -.->|inclut| UC2
    UC7 -.->|inclut| UC5
    UC8 -.->|inclut| UC2
```

---

## 2. Description textuelle des cas d'utilisation

### CU1 - S'inscrire et obtenir sa carte de fidélité

| Élément | Description |
|---------|-------------|
| **Acteur** | Client (visiteur) |
| **Pré-condition** | Le client n'a pas encore de compte. La page d'inscription est accessible. |
| **Scénario nominal** | 1. Le client ouvre la page d'inscription. 2. Il saisit nom, email, mot de passe, confirmation. 3. Le système vérifie les champs, le format email (`filter_var`), la confirmation du mot de passe et le CSRF. 4. Le système vérifie que l'email est disponible. 5. Le système hache le mot de passe (`password_hash`). 6. Le système insère l'utilisateur avec le rôle `client`. 7. Le système génère un code carte unique et crée la carte fidélité (points = 0, niveau = Bronze). 8. Le système affiche un message de succès et redirige vers la connexion. |
| **Scénarios d'erreur** | E1 : champ manquant / email invalide -> message d'erreur. E2 : mots de passe différents -> message d'erreur. E3 : email déjà utilisé -> message d'erreur. E4 : CSRF invalide -> refus. |
| **Post-condition** | Le compte client est créé. Une carte fidélité associée est créée automatiquement. |

### CU2 - Consulter ses achats et ses points

| Élément | Description |
|---------|-------------|
| **Acteur** | Client |
| **Pré-condition** | Le client est connecté. |
| **Scénario nominal** | 1. Le client ouvre "Mes achats". 2. Le système récupère les ventes liées au client. 3. Le système affiche la liste (date, total, détails, lien ticket). 4. Le client ouvre "Ma carte fidélité". 5. Le système récupère la carte (code, points, niveau). 6. Le système calcule le niveau (Bronze/Argent/Or) et la progression vers le niveau suivant. 7. Le système affiche le code-barres de la carte (scannable en caisse). |
| **Scénarios d'erreur** | E1 : aucun achat -> message "Aucun achat pour le moment". E2 : carte introuvable (cas rare) -> carte créée automatiquement ou message. E3 : session expirée -> redirection connexion. |
| **Post-condition** | Le client consulte son historique et ses points. Aucune modification métier (hors éventuelle mise à jour niveau). |

### CU3 - Déposer une réclamation

| Élément | Description |
|---------|-------------|
| **Acteur** | Client |
| **Pré-condition** | Le client est connecté. Le client possède au moins une vente (pour une réclamation liée à une vente). |
| **Scénario nominal** | 1. Le client ouvre "Réclamations". 2. Le système affiche le formulaire et la liste des ventes du client. 3. Le client sélectionne une vente, saisit le message et valide. 4. Le système vérifie les données et le CSRF. 5. Le système vérifie que la vente appartient bien au client connecté. 6. Le système insère la réclamation avec statut "ouverte". 7. Le système affiche un message de confirmation et l'historique des réclamations. |
| **Scénarios d'erreur** | E1 : message vide -> erreur. E2 : vente ne appartenant pas au client -> refus (sécurité). E3 : CSRF invalide -> refus. |
| **Post-condition** | La réclamation est enregistrée avec le statut "ouverte". |

### CU4 - Donner un avis sur un produit

| Élément | Description |
|---------|-------------|
| **Acteur** | Client |
| **Pré-condition** | Le client est connecté. Le produit existe. |
| **Scénario nominal** | 1. Le client ouvre la page détail d'un produit. 2. Le système affiche le produit et les avis existants. 3. Le client choisit une note (1 à 5 étoiles) et saisit un commentaire. 4. Le système vérifie la note, le commentaire et le CSRF. 5. Le système insère l'avis en base. 6. Le système affiche l'avis dans la liste. |
| **Scénarios d'erreur** | E1 : note hors plage 1-5 -> erreur. E2 : commentaire vide (si obligatoire) -> erreur. E3 : CSRF invalide -> refus. |
| **Post-condition** | L'avis est enregistré et visible sur la fiche produit. |

---

## 3. MCT (Modèle Conceptuel de Traitements)

### MCT - CU1 : S'inscrire et obtenir sa carte de fidélité

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande d'inscription | Afficher le formulaire d'inscription | Formulaire affiché |
| Formulaire soumis | Vérifier identité, email, mot de passe, CSRF | Données valides ou erreurs |
| Données valides | Créer compte client + créer carte fidélité | Compte et carte créés |

### MCT - CU2 : Consulter ses achats et ses points

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture "Mes achats" | Charger les ventes du client | Historique affiché |
| Ouverture "Fidélité" | Charger carte, points, niveau | Carte fidélité affichée |
| Consultation ticket | Charger le détail d'une vente | Ticket affiché |

### MCT - CU3 : Déposer une réclamation

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture réclamations | Charger ventes du client + réclamations existantes | Formulaire affiché |
| Formulaire soumis | Vérifier appartenance vente, message, CSRF | Données valides ou refus |
| Données valides | Enregistrer la réclamation (statut ouverte) | Réclamation enregistrée |

### MCT - CU4 : Donner un avis sur un produit

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture fiche produit | Charger produit et avis | Fiche affichée |
| Soumission avis | Vérifier note/commentaire/CSRF | Avis valide ou erreur |
| Avis valide | Enregistrer l'avis | Avis publié |

---

## 4. MOT (Modèle Organisationnel de Traitements)

### MOT - CU1 : S'inscrire et obtenir sa carte de fidélité

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Remplir le formulaire d'inscription | Navigateur web | Client | Manuel | 1-2 min |
| Contrôle | Vérifier email, mot de passe, CSRF | Serveur (PHP) | Système | Automatique | < 1 s |
| Création | Créer utilisateur + carte fidélité | Serveur + MySQL | Système | Automatique | < 1 s |
| Confirmation | Afficher message et rediriger | Navigateur web | Système | Automatique | < 1 s |

### MOT - CU2 : Consulter ses achats et ses points

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Demande | Ouvrir achats / fidélité | Navigateur web | Client | Manuel | 5 s |
| Recherche | Récupérer ventes et carte | Serveur + MySQL | Système | Automatique | < 1 s |
| Affichage | Afficher historique, points, code-barres | Navigateur web | Système | Automatique | < 1 s |
| Consultation | Lire les informations | Navigateur web | Client | Manuel | 1-3 min |

### MOT - CU3 : Déposer une réclamation

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Sélectionner vente et écrire le message | Navigateur web | Client | Manuel | 2 min |
| Contrôle | Vérifier propriété de la vente + CSRF | Serveur (PHP) | Système | Automatique | < 1 s |
| Enregistrement | Insérer la réclamation | Serveur + MySQL | Système | Automatique | < 1 s |
| Suivi | Afficher statut de la réclamation | Navigateur web | Client/Système | Mixte | 30 s |

### MOT - CU4 : Donner un avis sur un produit

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Consultation | Ouvrir la fiche produit | Navigateur web | Client | Manuel | 30 s |
| Saisie | Choisir note (étoiles) et commentaire | Navigateur web (JS) | Client | Manuel | 1 min |
| Contrôle | Vérifier note/commentaire/CSRF | Serveur (PHP) | Système | Automatique | < 1 s |
| Publication | Enregistrer et afficher l'avis | Serveur + MySQL + Navigateur | Système | Automatique | < 1 s |
