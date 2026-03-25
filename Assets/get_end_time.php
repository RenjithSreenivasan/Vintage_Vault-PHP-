<?php
include("Connection/Connection.php");

if (isset($_GET['aid'])) {
    $auctionId = $_GET['aid'];
    $query = "SELECT end_time FROM tbl_auction WHERE auction_id = '$auctionId'";
    $result = $conn->query($query);

    if ($row = $result->fetch_assoc()) {
        echo strtotime($row['end_time']) * 1000;
    } else {
        echo "0";
    }
}
?>
