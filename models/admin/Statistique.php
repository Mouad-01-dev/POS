<?php
// models/admin/Statistique.php
// Méthodes statiques pour le tableau de bord et les statistiques

class Statistique {

    // Ventes du jour
    public static function ventesDuJour($conn) {
        $sql = "SELECT COUNT(*) as total, COALESCE(SUM(total),0) as chiffre FROM ventes WHERE DATE(date_vente) = CURDATE()";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            return $row;
        }
        return array('total' => 0, 'chiffre' => 0);
    }

    // Chiffre d'affaires du mois
    public static function chiffreAffaireMois($conn) {
        $sql = "SELECT COALESCE(SUM(total),0) as chiffre FROM ventes WHERE MONTH(date_vente) = MONTH(CURDATE()) AND YEAR(date_vente) = YEAR(CURDATE())";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            return $row['chiffre'];
        }
        return 0;
    }

    // Bénéfice du mois (prix_vente - prix_achat) * quantite
    public static function beneficeMois($conn) {
        $sql = "SELECT COALESCE(SUM((l.prix_unitaire - p.prix_achat) * l.quantite),0) as benefice
                FROM lignes_vente l
                INNER JOIN produits p ON l.produit_id = p.id
                INNER JOIN ventes v ON l.vente_id = v.id
                WHERE MONTH(v.date_vente) = MONTH(CURDATE()) AND YEAR(v.date_vente) = YEAR(CURDATE())";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            return $row['benefice'];
        }
        return 0;
    }

    // Panier moyen
    public static function panierMoyen($conn) {
        $sql = "SELECT COALESCE(AVG(total),0) as panier FROM ventes";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            return $row['panier'];
        }
        return 0;
    }

    // Top produits (les plus vendus)
    public static function topProduits($conn, $limit = 5) {
        $limit = intval($limit);
        $sql = "SELECT p.nom, SUM(l.quantite) as quantite_vendue, SUM(l.quantite * l.prix_unitaire) as total_vente
                FROM lignes_vente l
                INNER JOIN produits p ON l.produit_id = p.id
                GROUP BY l.produit_id, p.nom
                ORDER BY quantite_vendue DESC
                LIMIT $limit";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Ventes des 7 derniers jours (pour graphique)
    public static function ventes7Jours($conn) {
        $sql = "SELECT DATE(date_vente) as jour, COALESCE(SUM(total),0) as total
                FROM ventes
                WHERE date_vente >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(date_vente)
                ORDER BY jour ASC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Ventes par caissier
    public static function ventesParCaissier($conn) {
        $sql = "SELECT u.nom, COUNT(v.id) as nb_ventes, COALESCE(SUM(v.total),0) as total_ventes
                FROM ventes v
                INNER JOIN utilisateurs u ON v.caissier_id = u.id
                GROUP BY v.caissier_id, u.nom
                ORDER BY total_ventes DESC";
        $result = mysqli_query($conn, $sql);
        $data = array();
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Totaux simples pour dashboard
    public static function totalProduits($conn) {
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM produits");
        $row = mysqli_fetch_assoc($result);
        return $row ? $row['total'] : 0;
    }

    public static function totalClients($conn) {
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM utilisateurs WHERE role='client'");
        $row = mysqli_fetch_assoc($result);
        return $row ? $row['total'] : 0;
    }
}
?>
