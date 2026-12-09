# Conception - Acteur : Gestionnaire de stock

Ce document décrit la conception pour l'acteur **Gestionnaire de stock** de l'application Sellio.

---

## 1. Diagramme de cas d'utilisation (COV)

```mermaid
flowchart LR
    Stock((Gestionnaire de stock))

    UC1([Se connecter])
    UC2([Ajouter un produit avec code-barres])
    UC3([Modifier / supprimer un produit])
    UC4([Gérer les fournisseurs])
    UC5([Approvisionner un produit])
    UC6([Consulter les mouvements de stock])
    UC7([Réaliser un inventaire])
    UC8([Consulter les alertes stock/péremption])
    UC9([Imprimer des étiquettes code-barres])
    UC10([Importer des produits CSV])
    UC11([Se déconnecter])

    Stock --- UC1
    Stock --- UC2
    Stock --- UC3
    Stock --- UC4
    Stock --- UC5
    Stock --- UC6
    Stock --- UC7
    Stock --- UC8
    Stock --- UC9
    Stock --- UC10
    Stock --- UC11

    UC2 -.->|inclut| UC1
    UC5 -.->|inclut| UC2
    UC7 -.->|inclut| UC2
    UC9 -.->|inclut| UC2
```

---

## 2. Description textuelle des cas d'utilisation

### CU1 - Ajouter un produit avec code-barres

| Élément | Description |
|---------|-------------|
| **Acteur** | Gestionnaire de stock |
| **Pré-condition** | Le gestionnaire est connecté. Les catégories existent (ou une catégorie par défaut). |
| **Scénario nominal** | 1. Le gestionnaire ouvre "Produits" puis clique sur "Ajouter". 2. Le système affiche le formulaire (nom, catégorie, prix achat, prix vente, stock initial, seuil alerte, date de péremption, image). 3. Le gestionnaire saisit les informations. 4. Le système génère un code-barres unique à 12 chiffres (ou valide celui saisi). 5. Le gestionnaire valide le formulaire. 6. Le système contrôle les champs et le CSRF, vérifie l'unicité du code-barres. 7. Si une image est fournie, le système la contrôle (`getimagesize`) et l'enregistre (`move_uploaded_file`). 8. Le système insère le produit en base. 9. Le système crée un mouvement de stock d'entrée si le stock initial > 0. 10. Le système affiche un message de succès. |
| **Scénarios d'erreur** | E1 : champ obligatoire manquant / prix négatif -> message d'erreur. E2 : code-barres déjà existant -> régénération ou message d'erreur. E3 : image invalide -> refus. E4 : CSRF invalide -> refus de la requête. |
| **Post-condition** | Le produit est créé avec un code-barres unique. Le stock initial est tracé par un mouvement. |

### CU2 - Approvisionner un produit

| Élément | Description |
|---------|-------------|
| **Acteur** | Gestionnaire de stock |
| **Pré-condition** | Le gestionnaire est connecté. Le produit et le fournisseur existent. |
| **Scénario nominal** | 1. Le gestionnaire ouvre la page "Approvisionnements". 2. Le système affiche le formulaire (produit, fournisseur, quantité, prix d'achat). 3. Le gestionnaire choisit le produit et le fournisseur, saisit la quantité et valide. 4. Le système vérifie les données et le CSRF. 5. Le système démarre une transaction mysqli. 6. Le système insère l'approvisionnement. 7. Le système augmente le stock du produit (`stock = stock + quantite`). 8. Le système insère un mouvement de stock de type "entree". 9. Le système valide la transaction (`commit`). 10. Le système affiche un message de succès. |
| **Scénarios d'erreur** | E1 : quantité <= 0 -> message d'erreur. E2 : produit/fournisseur introuvable -> message d'erreur. E3 : erreur SQL -> `rollback`, message d'erreur. |
| **Post-condition** | Le stock du produit est augmenté. L'approvisionnement et le mouvement d'entrée sont enregistrés. |

### CU3 - Réaliser un inventaire

| Élément | Description |
|---------|-------------|
| **Acteur** | Gestionnaire de stock |
| **Pré-condition** | Le gestionnaire est connecté. Des produits existent. |
| **Scénario nominal** | 1. Le gestionnaire ouvre la page "Inventaire". 2. Le système affiche la liste des produits avec le stock théorique. 3. Le gestionnaire scanne un code-barres ou sélectionne un produit, puis saisit le stock réel compté. 4. Le gestionnaire valide. 5. Le système vérifie les données et le CSRF. 6. Le système calcule l'écart (stock réel - stock théorique). 7. Le système enregistre la ligne d'inventaire. 8. Si l'écart est différent de 0, le système met à jour le stock du produit et crée un mouvement de type "ajustement". 9. Le système affiche le résultat (écart) et un message de confirmation. |
| **Scénarios d'erreur** | E1 : stock réel négatif ou non numérique -> message d'erreur. E2 : produit introuvable -> message d'erreur. E3 : erreur SQL -> rollback si transaction utilisée. |
| **Post-condition** | L'inventaire est enregistré. Le stock est ajusté si nécessaire, avec traçabilité. |

### CU4 - Imprimer des étiquettes code-barres

| Élément | Description |
|---------|-------------|
| **Acteur** | Gestionnaire de stock |
| **Pré-condition** | Le gestionnaire est connecté. Les produits ont un code-barres. |
| **Scénario nominal** | 1. Le gestionnaire ouvre la page "Étiquettes". 2. Le système affiche la liste des produits avec leur code-barres. 3. Le gestionnaire sélectionne un ou plusieurs produits (ou une quantité d'étiquettes). 4. Le système génère l'aperçu des étiquettes (nom, prix, code-barres). 5. Le code-barres est affiché via la police "Libre Barcode 39" (ou dessin JS simple). 6. Le gestionnaire clique sur "Imprimer". 7. Le navigateur lance l'impression (`window.print()`). |
| **Scénarios d'erreur** | E1 : aucun produit sélectionné -> message d'information. E2 : produit sans code-barres -> code généré au préalable ou message d'avertissement. |
| **Post-condition** | Les étiquettes sont imprimées. Aucune modification métier obligatoire en base. |

---

## 3. MCT (Modèle Conceptuel de Traitements)

### MCT - CU1 : Ajouter un produit avec code-barres

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande d'ajout produit | Afficher le formulaire + catégories | Formulaire affiché |
| Saisie du produit | Générer/contrôler le code-barres | Code-barres prêt |
| Formulaire soumis | Vérifier données, CSRF, image | Données valides ou erreurs |
| Données valides | Insérer produit + mouvement initial | Produit créé, stock tracé |

### MCT - CU2 : Approvisionner un produit

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Demande d'approvisionnement | Afficher formulaire produit/fournisseur | Formulaire affiché |
| Formulaire soumis | Vérifier quantité, références, CSRF | Données valides ou erreurs |
| Données valides | Enregistrer approvisionnement + augmenter stock + créer mouvement (transaction) | Stock mis à jour |
| Erreur SQL | Annuler la transaction | Aucune modification partielle |

### MCT - CU3 : Réaliser un inventaire

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture inventaire | Afficher produits et stock théorique | Liste affichée |
| Scan/saisie du stock réel | Retrouver le produit et calculer l'écart | Écart calculé |
| Validation inventaire | Enregistrer inventaire + ajuster stock si écart | Stock corrigé et tracé |

### MCT - CU4 : Imprimer des étiquettes code-barres

| Événement | Opération | Résultat |
|-----------|-----------|----------|
| Ouverture page étiquettes | Charger les produits et codes-barres | Liste affichée |
| Sélection des produits | Générer l'aperçu des étiquettes | Aperçu prêt |
| Clic sur imprimer | Lancer l'impression navigateur | Étiquettes imprimées |

---

## 4. MOT (Modèle Organisationnel de Traitements)

### MOT - CU1 : Ajouter un produit avec code-barres

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Remplir le formulaire produit | Navigateur web | Gestionnaire stock | Manuel | 2-3 min |
| Génération | Générer un code-barres unique | Serveur (PHP) | Système | Automatique | < 1 s |
| Contrôle | Valider champs, image, CSRF | Serveur (PHP) | Système | Automatique | < 1 s |
| Enregistrement | Insérer produit et mouvement initial | Serveur + MySQL | Système | Automatique | < 1 s |

### MOT - CU2 : Approvisionner un produit

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Saisie | Sélectionner produit/fournisseur et quantité | Navigateur web | Gestionnaire stock | Manuel | 1 min |
| Contrôle | Vérifier les données | Serveur (PHP) | Système | Automatique | < 1 s |
| Transaction | Insérer appro + maj stock + mouvement | Serveur + MySQL | Système | Automatique | < 1 s |
| Confirmation | Afficher message de succès | Navigateur web | Système | Automatique | < 1 s |

### MOT - CU3 : Réaliser un inventaire

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Préparation | Ouvrir la liste d'inventaire | Navigateur web | Gestionnaire stock | Manuel | 30 s |
| Comptage | Compter le stock réel / scanner produit | Magasin + PC | Gestionnaire stock | Manuel | 2-10 min |
| Saisie | Entrer le stock réel | Navigateur web | Gestionnaire stock | Manuel | 30 s |
| Traitement | Calculer écart, enregistrer, ajuster stock | Serveur + MySQL | Système | Automatique | < 1 s |

### MOT - CU4 : Imprimer des étiquettes code-barres

| Phase | Opération | Poste de travail | Acteur | Manuel/Auto | Durée |
|-------|-----------|------------------|--------|-------------|-------|
| Sélection | Choisir les produits à étiqueter | Navigateur web | Gestionnaire stock | Manuel | 1 min |
| Génération | Afficher l'aperçu des étiquettes | Navigateur web | Système | Automatique | < 1 s |
| Impression | Lancer `window.print()` | Navigateur + imprimante | Gestionnaire stock | Manuel | 30 s |
| Contrôle visuel | Vérifier les étiquettes imprimées | Imprimante | Gestionnaire stock | Manuel | 1 min |
