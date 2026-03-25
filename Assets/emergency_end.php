<?php
include("Connection/Connection.php");
session_start();

if (isset($_GET['aid'])) {
    $auctionId = $_GET['aid'];
    $now = date("Y-m-d H:i:s");
    $query = "UPDATE tbl_auction SET end_time = '$now', auction_status = 2 WHERE auction_id = '$auctionId'";
    $conn->query($query);
        
}
?>
