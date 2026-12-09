<?php
// models/admin/Sauvegarde.php

class Sauvegarde {

    // Sauvegarde simple de la base de données (structure + données)
    public static function sauvegarderBase($conn, $dbName) {
        $sqlScript = "";
        $sqlScript .= "-- Sauvegarde Sellio\n";
        $sqlScript .= "-- Date : " . date('Y-m-d H:i:s') . "\n\n";

        // Récupérer la liste des tables
        $tables = array();
        $result = mysqli_query($conn, "SHOW TABLES");
        if ($result) {
            while ($row = mysqli_fetch_row($result)) {
                $tables[] = $row[0];
            }
        }

        foreach ($tables as $table) {
            // Structure de la table
            $resCreate = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
            if ($resCreate) {
                $rowCreate = mysqli_fetch_assoc($resCreate);
                $sqlScript .= "\n-- Structure de la table `$table`\n";
                $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";
                $sqlScript .= $rowCreate['Create Table'] . ";\n\n";
            }

            // Données de la table
            $resData = mysqli_query($conn, "SELECT * FROM `$table`");
            if ($resData) {
                $numFields = mysqli_num_fields($resData);
                while ($row = mysqli_fetch_row($resData)) {
                    $sqlScript .= "INSERT INTO `$table` VALUES(";
                    for ($i = 0; $i < $numFields; $i++) {
                        if (isset($row[$i])) {
                            $val = mysqli_real_escape_string($conn, $row[$i]);
                            $sqlScript .= "'" . $val . "'";
                        } else {
                            $sqlScript .= "NULL";
                        }
                        if ($i < ($numFields - 1)) {
                            $sqlScript .= ",";
                        }
                    }
                    $sqlScript .= ");\n";
                }
            }
        }

        return $sqlScript;
    }
}
?>
