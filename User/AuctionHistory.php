<?php
include("header.php");
include("../Assets/Connection/Connection.php");


$auctionId = isset($_GET['aid']) ? intval($_GET['aid']) : 0;

// Fetch bids for this auction
$query = "SELECT * FROM tbl_bid
          WHERE auction_id = $auctionId 
          ORDER BY bid_time DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f5;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #003087;
        }
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
            background: #fff;
        }
        th, td {
            padding: 12px 18px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #0077b6;
            color: #fff;
            font-size: 1.1rem;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #e6f7ff;
        }
        .you {
            font-weight: bold;
            color: #d00000;
        }
    </style>
</head>
<body>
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
                $userDisplay = ($row['user_id'] == $_SESSION['uid']) ? "<span class='you'>You</span>" : "<span class='you'>User</span>";
                echo "<tr>
                        <td>{$userDisplay}</td>
                        <td>₹{$row['bid_amound']}</td>
                        <td>{$row['bid_time']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No bids placed yet.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php include("footer.php"); ?>
