<?php 
include("header.php");
include("../Assets/Connection/Connection.php");?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Auctioneer::Start Auction</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;400;500&family=Exo+2:wght@600;800&display=swap');
    
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Roboto', sans-serif;
        background: #121212;
        color: #e0e0e0;
        min-height: 100vh;
        padding: 20px;
    }
    
    .page-header {
        text-align: center;
        margin: 30px 0;
        padding: 20px;
    }
    
    .page-header h1 {
        font-family: 'Exo 2', sans-serif;
        font-weight: 800;
        font-size: 2.8rem;
        color: #00b4ff;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 10px;
        text-shadow: 0 0 10px rgba(0, 180, 255, 0.5);
    }
    
    .auction-container {
        max-width: 800px;
        margin: 0 auto;
        background: #1e1e1e;
        border-radius: 12px;
        border: 1px solid #333;
        box-shadow: 0 0 20px rgba(0, 119, 182, 0.3);
        overflow: hidden;
    }
    
    .product-image {
        text-align: center;
        padding: 25px;
        background: #252525;
        border-bottom: 1px solid #333;
    }
    
    .product-image img {
        width: 200px;
        height: 200px;
        border-radius: 10px;
        border: 2px solid #00b4ff;
        object-fit: cover;
        box-shadow: 0 0 15px rgba(0, 180, 255, 0.3);
        transition: transform 0.3s ease;
    }
    
    .product-image img:hover {
        transform: scale(1.05);
    }
    
    .auction-details {
        padding: 30px;
    }
    
    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .detail-table tr {
        border-bottom: 1px solid #333;
        transition: background 0.3s;
    }
    
    .detail-table tr:hover {
        background: #252525;
    }
    
    .detail-table td {
        padding: 15px 10px;
        vertical-align: top;
    }
    
    .detail-table td:first-child {
        width: 30%;
        font-weight: 500;
        color: #00b4ff;
        font-family: 'Exo 2', sans-serif;
        letter-spacing: 0.5px;
    }
    
    .detail-table td:last-child {
        color: #e0e0e0;
    }
    
    .action-cell {
        text-align: center;
        padding: 25px 10px !important;
    }
    
    .action-btn {
        font-family: 'Exo 2', sans-serif;
        font-weight: 700;
        background: linear-gradient(135deg, #0077b6, #00b4ff);
        border: none;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 15px 30px;
        font-size: 1rem;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 0 15px rgba(0, 180, 255, 0.3);
    }
    
    .action-btn:hover {
        background: linear-gradient(135deg, #00b4ff, #0077b6);
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(0, 180, 255, 0.5);
    }
    
    .action-btn.ended {
        background: linear-gradient(135deg, #d00000, #ff3333);
        cursor: not-allowed;
    }
    
    .action-btn.ended:hover {
        background: linear-gradient(135deg, #ff3333, #d00000);
        transform: none;
    }
    
    .action-btn.running {
        background: linear-gradient(135deg, #00cc66, #00ff88);
    }
    
    .action-btn.running:hover {
        background: linear-gradient(135deg, #00ff88, #00cc66);
    }
    
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2.2rem;
        }
        
        .detail-table td:first-child {
            width: 40%;
        }
        
        .product-image img {
            width: 150px;
            height: 150px;
        }
    }
    
    @media (max-width: 480px) {
        body {
            padding: 10px;
        }
        
        .page-header h1 {
            font-size: 1.8rem;
        }
        
        .detail-table {
            display: block;
        }
        
        .detail-table tr {
            display: block;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 8px;
        }
        
        .detail-table td {
            display: block;
            padding: 8px 5px;
        }
        
        .detail-table td:first-child {
            width: 100%;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        
        .action-cell {
            padding: 15px 5px !important;
        }
        
        .action-btn {
            padding: 12px 25px;
            font-size: 0.9rem;
        }
    }
</style>
</head>

<body>
    <div class="page-header">
        <h1>Start Auction</h1>
    </div>
    
    <div class="auction-container">
        <form id="form1" name="form1" method="post" action="">
            <?php
            $selectquery = "select * from  tbl_auction a
            inner join tbl_product p on p.product_id = a.product_id 
            inner join tbl_seller s on s.seller_id = p.seller_id 
            inner join tbl_subcategory sc on sc.subcategory_id = p.subcategory_id 
            inner join tbl_category c on c.category_id = sc.category_id 
            where auction_id='". $_GET["sauctionid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
            ?>
            
            <div class="product-image">
                <img src="../Assets/File/User/<?php echo $data["product_image"];?>" alt="<?php echo $data["product_name"];?>" />
            </div>
            
            <div class="auction-details">
                <table class="detail-table">
                    <tr>
                        <td>Product Name</td>
                        <td><?php echo  $data['product_name']?></td>
                    </tr>
                    <tr>
                        <td>Seller Name</td>
                        <td><?php echo $data["seller_name"];?></td>
                    </tr>
                    <tr>
                        <td>Product Description</td>
                        <td><?php echo $data["product_discription"];?></td>
                    </tr>
                    <tr>
                        <td>Category</td>
                        <td><?php echo $data["category_name"];?></td>
                    </tr>
                    <tr>
                        <td>SubCategory</td>
                        <td><?php echo $data["subcategory_name"];?></td>
                    </tr>
                    <tr>
                        <td>Starting Price</td>
                        <td>$<?php echo $data["starting_price"];?></td>
                    </tr>
                    <tr>
                        <td>Expected Price</td>
                        <td>$<?php echo $data["reverse_price"];?></td>
                    </tr>
                    <tr>
                        <td>Count</td>
                        <td><?php echo $data["count"];?> units</td>
                    </tr>
                    <tr>
                        <td>Starting Time</td>
                        <td><?php echo $data["starting_time"];?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" class="action-cell">
                            <?php if ($data["auction_status"] == 2) { ?>
                                <button type="button" class="action-btn ended" onclick="window.location.href='AuctionHistory.php?aid=<?php echo $data['auction_id']; ?>'">
                                    <i class="fas fa-ban"></i> Auction Ended For $<?php echo $data["total_amound"]?>. Click to View History
                                </button>
                            <?php } elseif ($data["auction_status"] == 1) { ?>
                                <button type="button" class="action-btn running" onclick="start()">
                                    <i class="fas fa-play-circle"></i> Auction Running
                                </button>
                                <script>
                                  function start() {
                                    const auctionId = <?php echo json_encode($_GET['sauctionid']); ?>;
                                    window.location.href = "Start.php?sauctionid=" + auctionId;
                                  }
                                </script>
                            <?php } else { ?>
                                <button type="button" class="action-btn" onclick="start()">
                                    <i class="fas fa-play"></i> Start Auction
                                </button>
                                <script>
                                  function start() {
                                    const auctionId = <?php echo json_encode($_GET['sauctionid']); ?>;
                                    window.location.href = "Start.php?sauctionid=" + auctionId;
                                  }
                                </script>
                            <?php } ?>
                        </td>
                    </tr>
                </table>
            </div>
            <?php } ?>
        </form>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>