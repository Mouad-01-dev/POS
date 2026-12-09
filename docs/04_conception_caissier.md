# Conception - Acteur : Caissier

Ce document décrit la conception pour l'acteur **Caissier** de l'application Sellio.

---

## 1. Diagramme de cas d'utilisation (COV)

```mermaid
flowchart LR
    Caissier((Caissier))

    UC1([Se connecter])
    UC2([Ouvrir la caisse])
    UC3([Effectuer une vente avec scan])
    UC4([Mettre une vente en attente])
    UC5([Encaisser le paiement])
    UC6([Imprimer le ticket])
    UC7([Traiter un retour / remboursement])
    UC8([Consulter l'historique des ventes])
    UC9([Fermer la caisse])
    UC10([Se déconnecter])

    Caissier --- UC1
    Caissier --- UC2
    Caissier --- UC3
    Caissier --- UC4
    Caissier --- UC5
    Caissier --- UC6
    Caissier --- UC7
    Caissier --- UC8
    Caissier --- UC9
    Caissier --- UC10

    UC3 -.->|inclut| UC2
    UC5 -.->|inclut| UC3
    UC6 -.->|inclut| UC5
    UC9 -.->|inclut| UC2
```

---

## 2. Description textuelle des cas d'utilisation

### CU1 - Effectuer une vente avec scan de code-barres

| Élément | Description |
|---------|-------------|
| **Acteur** | Caissier |
| **Pré-condition** | Le caissier est connecté. Une caisse est ouverte. Des produits existent en stock. |
| **Scénario nominal** | 1. Le caissier ouvre l'écran de vente. 2. Le champ de scan est automatiquement focus. 3. Le caissier scanne un code-barres (lecteur USB = clavier + Entrée) ou le saisit. 4. Le JavaScript intercepte `keydown` (Enter), envoie la recherche (formulaire/requête simple) et le système retrouve le produit par `code_barres`. 5. Le produit est ajouté au panier (ou quantité +1 si déjà présent). 6. Le système met à jour le total (et la remise éventuelle). 7. Le caissier peut modifier les quantités, retirer un article, appliquer une remise limitée. 8. Le caissier clique sur "Payer" (ou F9). 9. Le système affiche l'écran de paiement. 10. Le caissier saisit le mode (espèces/carte) et le montant reçu. 11. Le système calcule la monnaie rendue. 12. Le système enregistre la vente en transaction mysqli : insertion vente, lignes, paiement, baisse du stock, mouvements de sortie. 13. Le système affiche le ticket imprimable. |
| **Scénarios d'erreur** | E1 : code-barres inconnu -> message "produit introuvable" + bip d'erreur. E2 : stock insuffisant -> refus d'ajout/vente. E3 : montant reçu insuffisant (espèces) -> paiement refusé. E4 : erreur SQL pendant transaction -> `rollback`, aucune vente enregistrée. E5 : caisse non ouverte -> redirection vers ouverture de caisse. |
| **Post-condition** | La vente est enregistrée, le stock est décrémenté, les mouvements sont tracés, le ticket est disponible. |

### CU2 - Ouvrir et fermer la caisse

| Élément | Description |
|---------|-------------|
| **Acteur** | Caissier |
| **Pré-condition** | Le caissier est connecté. |
| **Scénario nominal (ouverture)** | 1. Le caissier ouvre la page "Ouverture de caisse". 2. Il saisit le fond initial. 3. Le système vérifie le montant et le CSRF. 4. Le système crée une caisse avec date d'ouverture et fond initial. 5. Le système redirige vers l'écran de vente. |
| **Scénario nominal (fermeture)** | 1. Le caissier ouvre "Fermeture de caisse". 2. Le système calcule le total encaissé (ventes de la caisse). 3. Le caissier saisit le montant réellement compté. 4. Le système calcule l'écart (réel - théorique). 5. Le système enregistre la date de fermeture, total encaissé et écart. 6. Le système affiche le récapitulatif. |
| **Scénarios d'erreur** | E1 : caisse déjà ouverte -> impossible d'en ouvrir une seconde. E2 : fond initial négatif -> erreur. E3 : fermeture sans caisse ouverte -> message d'erreur. E4 : CSRF invalide -> refus. |
| **Post-condition** | Ouverture : une caisse active existe. Fermeture : la caisse est clôturée avec écart calculé. |

### CU3 - Traiter un retour / remboursement

| Élément | Description |
|---------|-------------|
| **Acteur** | Caissier |
| **Pré-condition** | Le caissier est connecté. La vente existe. |
| **Scénario nominal** | 1. Le caissier ouvre la page "Retour". 2. Il recherche la vente (par numéro/date). 3. Le système affiche les lignes de la vente. 4. Le caissier sélectionne le produit, la quantité à retourner et le motif. 5. Le système vérifie la quantité (<= quantité vendue) et le CSRF. 6. Le système enregistre la demande de retour (statut "demande" ou "accepte" selon règle simple). 7. En cas d'acceptation, le système réintègre le stock et crée un mouvement "entree" (motif retour). 8. Le système affiche la confirmation. |
| **Scénarios d'erreur** | E1 : quantité retournée invalide -> erreur. E2 : vente introuvable -> message. E3 : erreur SQL -> rollback. |
| **Post-condition** | Le retour est enregistré. Le stock est ajusté si le retour est accepté. |

### CU4 - Mettre une vente en attente

| Élément | Description |
|---------|-------------|
| **Acteur** | Caissier |
| **Pré-condition** | Le caissier est connecté. Le panier contient au moins un article. |
| **Scénario nominal** | 1. Le caissier clique sur "Mettre en attente". 2. Le JavaScript sérialise le panier (`JSON.stringify`) et l'enregistre dans `localStorage`. 3. Le système (côté client) vide le panier courant et affiche un message. 4. Plus tard, le caissier clique sur "Reprendre la vente". 5. Le JavaScript lit `localStorage`, recharge le panier et met à jour l'affichage. |
| **Scénarios d'erreur** | E1 : panier vide -> action impossible. E2 : données localStorage invalides -> panier ignoré et message. E3 : produit plus en stock au moment du paiement -> contrôle serveur au paiement. |
| **Post-condition** | Le panier est temporairement sauvegardé localement puis restauré. Aucune vente n'est créée tant que le paiement n'est pas validé. |

---

## 3. Diagramme de séquence - "Effectuer une vente avec scan"

```mermaid
sequenceDiagram
    autonumber
    actor C as Caissier
    participant J as JS (ecran vente)
    participant V as Vue vente.php
    participant Ctrl as VenteController
    participant M as Model Produit/Vente
    participant DB as MySQL (mysqli)

    C->>J: Scanne code-barres (Enter)
    J->>Ctrl: Requête recherche produit (code_barres)
    Ctrl->>M: chercherParCodeBarres(code)
    M->>DB: SELECT produit WHERE code_barres=?
    DB-->>M: Produit trouvé / null
    M-->>Ctrl: résultat
    alt Produit trouvé
        Ctrl-->>J: Données produit (JSON/HTML)
        J->>J: Ajouter au panier / +1 quantité
        J->>J: Recalculer total
        J-->>C: Affiche panier mis à jour + bip
    else Produit introuvable
        Ctrl-->>J: Erreur
        J-->>C: Message "Produit introuvable"
    end

    C->>J: Clique "Payer" (F9)
    J->>Ctrl: POST valider vente (panier, remise, mode, montant)
    Ctrl->>Ctrl: Vérifier CSRF + rôle caissier + caisse ouverte
    Ctrl->>M: enregistrerVente(transaction)
    M->>DB: BEGIN TRANSACTION
    M->>DB: INSERT vente
    M->>DB: INSERT lignes_vente
    M->>DB: INSERT paiement
    M->>DB: UPDATE produits (stock - quantite)
    M->>DB: INSERT mouvements_stock (sortie)
    alt Tout OK
        M->>DB: COMMIT
        DB-->>M: OK
        M-->>Ctrl: id vente
        Ctrl-->>V: Redirection ticket
        V-->>C: Ticket imprimable
    else Erreur (stock/SQL)
        M->>DB: ROLLBACK
        M-->>Ctrl: Erreur
        Ctrl-->>V: Message d'erreur
        V-->>C: Vente annulée
    end
```

---

## 4. MCT (Modèle Conceptuel de Traitements)

### MCT - CU1 : Effectuer une vente avec scan

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Scan code-barres | Rechercher le produit | Produit trouvé ou erreur |
| Produit trouvé | Ajouter au panier / recalculer total | Panier mis à jour |
| Demande de paiement | Vérifier panier, caisse, stock, CSRF | Paiement autorisé ou refusé |
| Paiement valide | Enregistrer vente en transaction (vente/lignes/paiement/stock/mouvements) | Vente enregistrée + ticket |

### MCT - CU2 : Ouvrir et fermer la caisse

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande d'ouverture | Contrôler fond initial et absence de caisse ouverte | Caisse créée |
| Demande de fermeture | Calculer total encaissé et écart | Caisse clôturée |
| Données invalides | Refuser l'opération | Message d'erreur |

### MCT - CU3 : Traiter un retour / remboursement

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Recherche de vente | Charger la vente et ses lignes | Vente affichée |
| Demande de retour | Vérifier quantité et motif | Retour valide ou refusé |
| Retour accepté | Enregistrer retour + réintégrer stock + mouvement entrée | Stock corrigé, retour tracé |

### MCT - CU4 : Mettre une vente en attente

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Clic "Mettre en attente" | Sauvegarder le panier en localStorage | Panier sauvegardé |
| Clic "Reprendre" | Charger le panier depuis localStorage | Panier restauré |

---

## 5. MOT (Modèle Organisationnel de Traitements)

### MOT - CU1 : Effectuer une vente avec scan

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Scan | Scanner le code-barres | Douchette USB + écran caisse | Caissier | Manuel | 2 s |
| Recherche | Trouver le produit par code-barres | Serveur + MySQL | Système | Automatique | < 1 s |
| Panier | Ajouter produit, quantités, remise | Navigateur (JS) | Caissier/Système | Mixte | 30 s |
| Encaissement | Saisir mode et montant | Navigateur web | Caissier | Manuel | 30 s |
| Validation | Transaction vente + stock + ticket | Serveur + MySQL | Système | Automatique | < 2 s |

### MOT - CU2 : Ouvrir et fermer la caisse

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Ouverture | Saisir le fond initial | Navigateur web | Caissier | Manuel | 30 s |
| Contrôle | Créer la caisse ouverte | Serveur + MySQL | Système | Automatique | < 1 s |
| Fermeture | Compter le montant réel et valider | Navigateur web | Caissier | Manuel | 2 min |
| Calcul | Calculer total encaissé et écart | Serveur + MySQL | Système | Automatique | < 1 s |

### MOT - CU3 : Traiter un retour / remboursement

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Recherche | Retrouver la vente concernée | Navigateur web | Caissier | Manuel | 1 min |
| Saisie | Indiquer produit, quantité, motif | Navigateur web | Caissier | Manuel | 1 min |
| Traitement | Enregistrer retour et ajuster stock | Serveur + MySQL | Système | Automatique | < 1 s |
| Confirmation | Afficher le résultat | Navigateur web | Système | Automatique | < 1 s |

### MOT - CU4 : Mettre une vente en attente

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Décision | Mettre la vente en pause | Navigateur web | Caissier | Manuel | 2 s |
| Sauvegarde | Stocker le panier en localStorage | Navigateur (JS) | Système | Automatique | < 1 s |
| Reprise | Recharger le panier sauvegardé | Navigateur (JS) | Caissier/Système | Mixte | 2 s |
