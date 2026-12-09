<?php
// models/admin/Vente.php

class Vente {

    // Lister toutes les ventes avec filtres simples
    public static function selectAllVentes($conn, $dateDebut = '', $dateFin = '', $caissierId = 0) {
        $sql = "SELECT v.*, u.nom as caissier_nom, c.nom as client_nom
                FROM ventes v
                LEFT JOIN utilisateurs u ON v.caissier_id = u.id
                LEFT JOIN utilisateurs c ON v.client_id = c.id
                WHERE 1=1";

        if ($dateDebut != '') {
            $dateDebut = mysqli_real_escape_string($conn, $dateDebut);
            $sql .= " AND DATE(v.date_vente) >= '$dateDebut'";
        }
        if ($dateFin != '') {
            $dateFin = mysqli_real_escape_string($conn, $dateFin);
            $sql .= " AND DATE(v.date_vente) <= '$dateFin'";
        }
        if (intval($caissierId) > 0) {
            $caissierId = intval($caissierId);
            $sql .= " AND v.caissier_id = $caissierId";
        }

        $sql .= " ORDER BY v.date_vente DESC";

        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public static function selectVenteById($conn, $id) {
        $id = intval($id);
        $sql = "SELECT v.*, u.nom as caissier_nom, c.nom as client_nom, ca.date_ouverture
                FROM ventes v
                LEFT JOIN utilisateurs u ON v.caissier_id = u.id
                LEFT JOIN utilisateurs c ON v.client_id = c.id
                LEFT JOIN caisses ca ON v.caisse_id = ca.id
                WHERE v.id = $id";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    public static function selectLignesByVente($conn, $venteId) {
        $venteId = intval($venteId);
        $sql = "SELECT l.*, p.nom as produit_nom, p.code_barres
                FROM lignes_vente l
                INNER JOIN produits p ON l.produit_id = p.id
                WHERE l.vente_id = $venteId";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public static function selectPaiementByVente($conn, $venteId) {
        $venteId = intval($venteId);
        $sql = "SELECT * FROM paiements WHERE vente_id = $venteId LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}
?>
