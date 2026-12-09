<?php
class Promotion {
    public static function selectActives($conn) {
        $sql = "SELECT * FROM promotions WHERE date_debut <= CURDATE() AND date_fin >= CURDATE() ORDER BY date_debut DESC";
        $res = mysqli_query($conn, $sql);
        $data = array();
        if ($res) { while($row=mysqli_fetch_assoc($res)) { $data[]=$row; } }
        return $data;
    }
}
?>
