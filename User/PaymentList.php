<?php
include("header.php");
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f9fc;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #1e88e5 0%, #0d47a1 100%);
            color: white;
            padding: 20px 0;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info i {
            font-size: 20px;
        }

        .page-title {
            text-align: center;
            margin: 20px 0 30px;
            color: #1565c0;
            font-size: 28px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header {
            background-color: #e3f2fd;
            padding: 15px 20px;
            border-bottom: 1px solid #bbdefb;
            font-weight: 600;
            color: #0d47a1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 20px;
            overflow-x: auto;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-table th {
            background-color: #bbdefb;
            color: #0d47a1;
            text-align: left;
            padding: 12px 15px;
            font-weight: 600;
        }

        .payment-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e3f2fd;
        }

        .payment-table tr:nth-child(even) {
            background-color: #f5f9ff;
        }

        .payment-table tr:hover {
            background-color: #e3f2fd;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #bbdefb;
        }

        .status-success {
            background-color: #4caf50;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
        }

        .status-pending {
            background-color: #ff9800;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
        }

        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-item {
            background: white;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-item select, .filter-item input {
            border: 1px solid #bbdefb;
            padding: 8px;
            border-radius: 4px;
            outline: none;
        }

        .filter-item select:focus, .filter-item input:focus {
            border-color: #1e88e5;
        }

        .summary {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .summary-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            flex: 1;
            min-width: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #1565c0;
            margin: 10px 0;
        }

        .summary-label {
            color: #546e7a;
            font-size: 14px;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #546e7a;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .payment-table {
                font-size: 14px;
            }
            
            .payment-table th, 
            .payment-table td {
                padding: 8px 10px;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .filter-item {
                width: 100%;
            }
            
            .header-content {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .payment-table {
                font-size: 12px;
            }
            
            .product-img {
                width: 40px;
                height: 40px;
            }
            
            .status-success, 
            .status-pending {
                font-size: 12px;
                padding: 4px 8px;
            }
            
            .card-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">AuctionPay</div>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>User #<?php echo $_SESSION['uid']; ?></span>
            </div>
        </div>
    </header>

    <div class="container">
        <h1 class="page-title">Payment History</h1>
        
        
        </div>

        <div class="card">
            <div class="card-header">
                <span>Your Payment Transactions</span>
                
            </div>
            <div class="card-body">
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>Si No</th>
                            <th>Product</th>
                            <th>Product Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $selectquery = "SELECT * FROM tbl_payment p
                                        INNER JOIN tbl_auction a ON a.auction_id = p.auction_id  
                                        INNER JOIN tbl_product d ON d.product_id = a.product_id
                                        INNER JOIN tbl_user u ON u.user_id = p.user_id
                                        WHERE p.user_id='" . $_SESSION['uid'] . "'";
                        $result = $conn->query($selectquery);
                        $i = 0;
                        while ($data = $result->fetch_assoc()) {
                            $i++;
                            ?>
                            <tr> 
                                <td><?php echo $i ?></td>
                                <td><img src="../Assets/File/User/<?php echo $data['product_image'] ?>" class="product-img" /></td>
                                <td><?php echo $data['product_name'] ?></td>
                                <td>$<?php echo $data['amound'] ?></td>
                                <td>
                                    <?php
                                    if($data['status']==1) {
                                        echo '<span class="status-success"><i class="fas fa-check-circle"></i> Success</span>';
                                    } else {
                                        echo '<span class="status-pending"><i class="fas fa-clock"></i> Pending</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2023 AuctionPay. All rights reserved.</p>
    </footer>
</body>
</html>