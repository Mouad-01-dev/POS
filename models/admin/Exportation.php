<?php
// models/admin/Exportation.php

class Exportation {

    // Exporter les ventes en CSV
    public static function exporterVentesCSV($conn) {
        $sql = "SELECT v.id, v.date_vente, u.nom as caissier, c.nom as client, v.total, v.remise
                FROM ventes v
                LEFT JOIN utilisateurs u ON v.caissier_id = u.id
                LEFT JOIN utilisateurs c ON v.client_id = c.id
                ORDER BY v.date_vente DESC";
        $result = mysqli_query($conn, $sql);

        // En-têtes HTTP pour téléchargement CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ventes_export.csv"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 pour Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($output, array('ID', 'Date vente', 'Caissier', 'Client', 'Total', 'Remise'));

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                fputcsv($output, array(
                    $row['id'],
                    $row['date_vente'],
                    $row['caissier'],
                    $row['client'],
                    $row['total'],
                    $row['remise']
                ));
            }
        }
        fclose($output);
        exit;
    }
}
?>
