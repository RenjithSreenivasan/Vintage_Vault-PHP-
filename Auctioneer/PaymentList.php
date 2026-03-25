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
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            background-color: #121212;
            color: #e0e0e0;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-title {
            text-align: center;
            margin: 20px 0 30px;
            color: #bb86fc;
            font-size: 32px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card {
            background: #1e1e1e;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid #333;
        }

        .card-header {
            background: linear-gradient(135deg, #332940 0%, #1f1b24 100%);
            padding: 18px 25px;
            border-bottom: 1px solid #333;
            font-weight: 600;
            color: #bb86fc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 25px;
            overflow-x: auto;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            color: #e0e0e0;
        }

        .payment-table th {
            background-color: #2c2c2c;
            color: #bb86fc;
            text-align: left;
            padding: 16px 15px;
            font-weight: 600;
            font-size: 16px;
            border-bottom: 2px solid #333;
        }

        .payment-table td {
            padding: 16px 15px;
            border-bottom: 1px solid #333;
            font-size: 15px;
        }

        .payment-table tr {
            transition: background-color 0.3s;
        }

        .payment-table tr:nth-child(even) {
            background-color: #1a1a1a;
        }

        .payment-table tr:hover {
            background-color: #2a2a2a;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #333;
            transition: transform 0.3s;
        }

        .product-img:hover {
            transform: scale(1.05);
        }

        .status-success {
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
            font-weight: 500;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .status-pending {
            background: linear-gradient(135deg, #ff9800 0%, #ef6c00 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
            font-weight: 500;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .table-controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #1e1e1e;
            border-radius: 8px;
            padding: 5px 15px;
            border: 1px solid #333;
        }

        .search-box input {
            background: transparent;
            border: none;
            color: #e0e0e0;
            padding: 10px;
            width: 250px;
            outline: none;
            font-size: 15px;
        }

        .search-box i {
            color: #bb86fc;
            font-size: 18px;
        }

        .entries-filter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .entries-filter select {
            background: #1e1e1e;
            color: #e0e0e0;
            border: 1px solid #333;
            padding: 10px;
            border-radius: 8px;
            outline: none;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination {
            display: flex;
            gap: 8px;
        }

        .pagination button {
            background: #2c2c2c;
            color: #e0e0e0;
            border: 1px solid #333;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pagination button:hover {
            background: #bb86fc;
            color: #121212;
        }

        .pagination button.active {
            background: #bb86fc;
            color: #121212;
            font-weight: 600;
        }

        .entries-info {
            color: #aaa;
            font-size: 14px;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 25px;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #333;
        }

        /* Responsive styles */
        @media (max-width: 1024px) {
            .container {
                padding: 15px;
            }
            
            .payment-table {
                font-size: 14px;
            }
            
            .payment-table th, 
            .payment-table td {
                padding: 12px 10px;
            }
        }

        @media (max-width: 768px) {
            .table-controls {
                flex-direction: column;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .card-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .table-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 600px) {
            .payment-table {
                font-size: 13px;
            }
            
            .product-img {
                width: 50px;
                height: 50px;
            }
            
            .status-success, 
            .status-pending {
                font-size: 12px;
                padding: 6px 12px;
            }
            
            .payment-table th, 
            .payment-table td {
                padding: 10px 8px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 24px;
            }
            
            .payment-table {
                font-size: 12px;
            }
            
            .product-img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-title">Payment History</h1>
        
      

        <div class="card">
            
            <div class="card-body">
                <table class="payment-table" id="payment-table">
                    <thead>
                        <tr>
                            <th>Si No</th>
                            <th>Product</th>
                            <th>Product Name</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $selectquery = "SELECT * FROM tbl_payment p
                                        INNER JOIN tbl_auction a ON a.auction_id = p.auction_id  
                                        INNER JOIN tbl_product d ON d.product_id = a.product_id
                                        INNER JOIN tbl_user u ON u.user_id = p.user_id";
                        $result = $conn->query($selectquery);
                        $i = 0;
                        while ($data = $result->fetch_assoc()) {
                            $i++;
                            ?>
                            <tr> 
                                <td><?php echo $i ?></td>
                                <td><img src="../Assets/File/User/<?php echo $data['product_image'] ?>" class="product-img" /></td>
                                <td><?php echo $data['product_name'] ?></td>
                                <td><?php echo $data['user_name'] ?></td>
                                <td><?php echo $data['user_email'] ?></td>
                                <td><?php echo $data['user_contact'] ?></td>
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

    <script>
        // Simple search/filter functionality
        function filterTable() {
            const input = document.getElementById('search-input');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('payment-table');
            const tr = table.getElementsByTagName('tr');
            
            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName('td');
                let show = false;
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        if (td[j].innerHTML.toLowerCase().indexOf(filter) > -1) {
                            show = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = show ? '' : 'none';
            }
        }
        
        function changeEntries() {
            // This would typically reload the page with new pagination settings
            // For this example, we'll just show an alert
            const select = document.getElementById('entries-select');
            alert('Showing ' + select.value + ' entries per page');
        }
    </script>
</body>
</html>