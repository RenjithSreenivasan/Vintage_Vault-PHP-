<?php
include("header.php");
include("../Assets/Connection/Connection.php");

$auctionId = isset($_GET['aid']) ? intval($_GET['aid']) : 0;
$userId = $_SESSION['uid'] ?? 0;

// Fetch bids for this auction
$query = "SELECT * FROM tbl_bid b 
          INNER JOIN tbl_user u ON b.user_id = u.user_id
          WHERE auction_id = $auctionId 
          ORDER BY bid_time DESC";

$result = $conn->query($query);
?>

<style>
    body {
        background-color: #000; /* Black background */
        color: #fff; /* White text */
        font-family: Arial, sans-serif;
    }
    h1 {
        text-align: center;
        color: #ffcc00;
    }
    table {
        width: 80%;
        margin: 30px auto;
        border-collapse: collapse;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
        background: #111;
    }
    th, td {
        padding: 12px 18px;
        border: 1px solid #444;
        text-align: center;
    }
    th {
        background: #222;
        color: #ffcc00;
        font-size: 1.1rem;
    }
    tr:nth-child(even) {
        background: #1a1a1a;
    }
    tr:hover {
        background: #333;
    }
    .you {
        font-weight: bold;
        color: #ff4444;
    }
</style>

<h1>Auction History</h1>

<table>
    <tr>
        <th>User</th>
        <th>Amount</th>
        <th>Time</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $userName = ($row['user_id'] == $userId) ? "<span class='you'>You</span>" : $row['user_name'];
            echo "<tr>
                    <td>$userName</td>
                    <td>₹{$row['bid_amound']}</td>
                    <td>{$row['bid_time']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No bids placed yet.</td></tr>";
    }
    ?>
</table>

<?php include("footer.php"); ?>
