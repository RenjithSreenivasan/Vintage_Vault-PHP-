<?php
include("../Connection/Connection.php");

$auction_id = $_GET['aid'];

$fetch = "SELECT b.bid_amound, b.bid_time, u.user_name 
          FROM tbl_bid b 
          INNER JOIN tbl_user u ON u.user_id = b.user_id 
          WHERE b.auction_id = '$auction_id' 
          ORDER BY b.bid_id DESC LIMIT 10";

$res = $conn->query($fetch);
while ($row = $res->fetch_assoc()) {
    $timeOnly = date("H:i:s", strtotime($row['bid_time']));
    echo "<div><strong>{$row['user_name']}</strong>: ₹{$row['bid_amound']} <small>at $timeOnly</small></div>";
}
?>
