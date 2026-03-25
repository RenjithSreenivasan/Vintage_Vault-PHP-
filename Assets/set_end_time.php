<?php
include("Connection/Connection.php");

if (isset($_GET['aid'])) {
    $endTime = $_GET['endTime'];
    $auctionId = $_GET['aid'];

    $endDateTime = date("Y-m-d H:i:s", $endTime / 1000);

    $query = "UPDATE tbl_auction SET end_time = '".$endDateTime."', auction_status = 1 WHERE auction_id = '".$auctionId."'";
    $conn->query($query);
}
?>
