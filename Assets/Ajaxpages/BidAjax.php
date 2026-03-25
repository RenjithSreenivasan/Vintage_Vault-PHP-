<?php
include("../Connection/Connection.php");
session_start();
if (!isset($_SESSION['uid'])) {
    echo "You must be logged in to place a bid.";
    exit;
}
$uid = $_SESSION['uid'];

if (isset($_GET['aid']) && isset($_GET['amount'])) {
    $aid = intval($_GET['aid']);
    $amount = intval($_GET['amount']);
    $uid = $_SESSION['uid']; // assuming you stored logged-in user id in session

    // Get auction starting price
    $auctionQuery = "SELECT starting_price FROM tbl_auction a inner join tbl_product p on  a.product_id=p.product_id WHERE auction_id='$aid'";
    $auctionResult = $conn->query($auctionQuery);
    $auctionData = $auctionResult->fetch_assoc();
    $startingPrice = $auctionData['starting_price'];

    // Get latest bid
    $bidQuery = "SELECT MAX(bid_amound) as latestBid FROM tbl_bid WHERE auction_id='$aid'";
    $bidResult = $conn->query($bidQuery);
    $bidData = $bidResult->fetch_assoc();
    $latestBid = $bidData['latestBid'];

    // Validation
    if ($latestBid) {
        if ($amount <= $latestBid) {
            echo "Bid must be higher than the latest bid (₹$latestBid)";
            exit;
        }
    } else {
        if ($amount < $startingPrice) {
            echo "Bid must be at least starting price (₹$startingPrice)";
            exit;
        }
    }

    // Insert bid
    $insertQuery = "INSERT INTO tbl_bid (auction_id, user_id, bid_amound,  bid_time) 
                    VALUES ('$aid', '$uid', '$amount', NOW())";
    if ($conn->query($insertQuery)) {
        $bidId = $conn->insert_id;
        $updatequery = "UPDATE tbl_auction SET last_bid_time = NOW() + 30,  total_amound='".$amount."', user_id='".$uid."',bid_id='".$bidId."' WHERE auction_id = '$aid'";
    $conn->query($updatequery);


        echo "Bid placed successfully: ₹$amount";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
