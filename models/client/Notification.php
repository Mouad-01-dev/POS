<?php
class Notification {
    public static function selectByClient($conn, $clientId) {
        $clientId = intval($clientId);
        $res = mysqli_query($conn, "SELECT * FROM notifications WHERE client_id=$clientId ORDER BY date_creation DESC");
        $data=array(); if($res){ while($row=mysqli_fetch_assoc($res)){ $data[]=$row; } } return $data;
    }
}
?>
