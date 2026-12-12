<?php
class Vente {
    public static $errorMsg = "";
    public static $successMsg = "";

    // Enregistrer une vente complète en transaction
    public static function enregistrerVente($conn, $caisseId, $caissierId, $clientId, $remise, $panier, $modePaiement, $montantRecu) {
        $caisseId = intval($caisseId);
        $caissierId = intval($caissierId);
        $clientIdSql = ($clientId !== null && intval($clientId) > 0) ? intval($clientId) : "NULL";
        $remise = floatval($remise);
        $modePaiement = mysqli_real_escape_string($conn, $modePaiement);
        $montantRecu = floatval($montantRecu);

        if (count($panier) == 0) { self::$errorMsg = "Panier vide."; return 0; }

        mysqli_begin_transaction($conn);

        // Calcul total
        $total = 0;
        foreach ($panier as $item) {
            $total += floatval($item['prix']) * intval($item['quantite']);
        }
        $total = $total - $remise;
        if ($total < 0) $total = 0;

        // Vérifier stock
        foreach ($panier as $item) {
            $pid = intval($item['id']);
            $qte = intval($item['quantite']);
            $res = mysqli_query($conn, "SELECT stock, nom FROM produits WHERE id=$pid");
            $p = mysqli_fetch_assoc($res);
            if (!$p) { mysqli_rollback($conn); self::$errorMsg = "Produit introuvable."; return 0; }
            if (intval($p['stock']) < $qte) {
                mysqli_rollback($conn);
                self::$errorMsg = "Stock insuffisant pour : " . $p['nom'];
                return 0;
            }
        }

        // Insérer vente
        $sqlV = "INSERT INTO ventes (date_vente, total, remise, caisse_id, caissier_id, client_id) VALUES (NOW(), $total, $remise, $caisseId, $caissierId, $clientIdSql)";
        $okV = mysqli_query($conn, $sqlV);
        if (!$okV) { mysqli_rollback($conn); self::$errorMsg = "Erreur vente."; return 0; }
        $venteId = mysqli_insert_id($conn);

        // Lignes + stock + mouvements
        $okAll = true;
        foreach ($panier as $item) {
            $pid = intval($item['id']);
            $qte = intval($item['quantite']);
            $prix = floatval($item['prix']);
            $ok1 = mysqli_query($conn, "INSERT INTO lignes_vente (vente_id, produit_id, quantite, prix_unitaire) VALUES ($venteId, $pid, $qte, $prix)");
            $ok2 = mysqli_query($conn, "UPDATE produits SET stock = stock - $qte WHERE id=$pid");
            $motif = mysqli_real_escape_string($conn, "Vente #$venteId");
            $ok3 = mysqli_query($conn, "INSERT INTO mouvements_stock (produit_id, type, quantite, motif, date_mouvement) VALUES ($pid, 'sortie', $qte, '$motif', NOW())");
            if (!$ok1 || !$ok2 || !$ok3) { $okAll = false; break; }
        }

        if (!$okAll) { mysqli_rollback($conn); self::$errorMsg = "Erreur lors de l'enregistrement des lignes."; return 0; }

        // Paiement
        $monnaie = $montantRecu - $total;
        if ($monnaie < 0) $monnaie = 0;
        $okP = mysqli_query($conn, "INSERT INTO paiements (vente_id, mode, montant_recu, monnaie_rendue) VALUES ($venteId, '$modePaiement', $montantRecu, $monnaie)");
        if (!$okP) { mysqli_rollback($conn); self::$errorMsg = "Erreur paiement."; return 0; }

        // Points fidélité si client
        if ($clientIdSql !== "NULL") {
            $points = intval($total / 10); // 1 point pour 10 DH
            mysqli_query($conn, "UPDATE cartes_fidelite SET points = points + $points WHERE client_id = $clientIdSql");
            // Mise à jour niveau
            $resC = mysqli_query($conn, "SELECT points FROM cartes_fidelite WHERE client_id=$clientIdSql");
            $carte = mysqli_fetch_assoc($resC);
            if ($carte) {
                $pts = intval($carte['points']);
                $niveau = 'Bronze';
                if ($pts >= 500) { $niveau = 'Or'; }
                else if ($pts >= 200) { $niveau = 'Argent'; }
                $niveau = mysqli_real_escape_string($conn, $niveau);
                mysqli_query($conn, "UPDATE cartes_fidelite SET niveau='$niveau' WHERE client_id=$clientIdSql");
            }
        }

        mysqli_commit($conn);
        self::$successMsg = "Vente enregistrée avec succès.";
        return $venteId;
    }

    public static function selectVentesByCaissier($conn, $caissierId) {
        $caissierId = intval($caissierId);
        $sql = "SELECT v.*, c.nom as client_nom FROM ventes v LEFT JOIN utilisateurs c ON v.client_id=c.id WHERE v.caissier_id=$caissierId ORDER BY v.date_vente DESC";
        $res = mysqli_query($conn, $sql);
        $data = array();
        if ($res) { while($row=mysqli_fetch_assoc($res)) { $data[]=$row; } }
        return $data;
    }
}
?>
