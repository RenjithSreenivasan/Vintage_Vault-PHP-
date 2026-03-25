<?php
include("header.php");
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@400;500&family=Exo+2:wght@600;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f6f5;
            background-image: radial-gradient(circle at 50% 50%, rgba(0, 180, 255, 0.05) 0%, transparent 70%),
                            linear-gradient(45deg, rgba(0, 180, 255, 0.03), transparent);
            background-size: cover, 200% 200%;
            animation: subtleGlow 15s ease infinite;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        @keyframes subtleGlow {
            0%, 100% { background-position: 50% 50%, 0% 0%; }
            50% { background-position: 50% 50%, 100% 100%; }
        }

        .page-header {
            text-align: center;
            margin: 30px 0;
        }

        .page-header h1 {
            font-family: 'Exo 2', sans-serif;
            font-weight: 800;
            font-size: 3rem;
            color: #005f99;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 10px;
        }

        .page-header p {
            font-family: 'Roboto', sans-serif;
            font-size: 1.1rem;
            color: #002855;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.5;
        }

        .auction-container {
            max-width: 900px;
            margin: 30px auto 50px auto;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
            overflow: hidden;
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .auction-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 25px rgba(0, 119, 182, 0.4), 0 0 40px rgba(0, 119, 182, 0.15);
        }

        .auction-header {
            background: linear-gradient(135deg, #0077b6, #00b4ff);
            padding: 25px 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .auction-header h2 {
            font-family: 'Exo 2', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff;
            margin: 0;
            letter-spacing: 2px;
        }

        .auction-header i {
            font-size: 2rem;
            color: #fff;
        }

        .auction-content {
            padding: 35px;
        }

        .product-image {
            text-align: center;
            margin-bottom: 35px;
            padding: 15px;
        }

        .product-image img {
            width: 100%;
            max-width: 500px;
            height: auto;
            border-radius: 10px;
            border: 1px solid rgba(0, 119, 182, 0.15);
            transition: transform 0.5s ease;
        }

        .product-image img:hover {
            transform: scale(1.08);
        }

        .product-name {
            font-family: 'Exo 2', sans-serif;
            font-weight: 800;
            font-size: 2.2rem;
            color: #003087;
            margin-bottom: 15px;
            text-align: center;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 15px;
        }

        .product-name:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #0077b6, #00b4ff);
            border-radius: 2px;
        }

        .seller-info {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
        }

        .seller-label {
            font-family: 'Orbitron', sans-serif;
            font-size: 1rem;
            color: #005f99;
            margin-bottom: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .seller-name {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            color: #005f99;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 1px;
        }

        .seller-name i {
            color: #0077b6;
            font-size: 1.2rem;
        }

        .seller-rating {
            margin-top: 10px;
            font-family: 'Roboto', sans-serif;
            color: #002855;
            font-size: 1rem;
        }

        .product-description {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
            font-family: 'Roboto', sans-serif;
            color: #002855;
            line-height: 1.7;
            font-size: 1.1rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            transition: transform 0.4s;
        }

        .product-description:hover {
            transform: translateY(-5px);
        }

        .details-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 35px;
        }

        .detail-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e0e0e0;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
            transition: transform 0.4s;
        }

        .detail-card:hover {
            transform: translateY(-5px);
        }

        .detail-label {
            font-family: 'Orbitron', sans-serif;
            font-size: 1rem;
            color: #005f99;
            margin-bottom: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-family: 'Exo 2', sans-serif;
            font-size: 1.4rem;
            color: #003087;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .price-card {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
        }

        .price-value {
            color: #d00000;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .time-section {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 35px;
            border: 1px solid #e0e0e0;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
        }

        .time-section h3 {
            font-family: 'Exo 2', sans-serif;
            margin-bottom: 25px;
            color: #003087;
            font-size: 1.6rem;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 12px;
        }

        .time-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #0077b6, #00b4ff);
            border-radius: 2px;
        }

        .time-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .time-item {
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
            transition: transform 0.4s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .time-item:hover {
            transform: translateY(-5px);
        }

        .time-label {
            font-family: 'Orbitron', sans-serif;
            font-size: 1rem;
            color: #005f99;
            margin-bottom: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-align: center;
        }

        .time-value {
            font-family: 'Exo 2', sans-serif;
            font-size: 1.2rem;
            color: #003087;
            font-weight: 700;
            letter-spacing: 1px;
            text-align: center;
        }

        .action-section {
            text-align: center;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            margin-top: 20px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
        }

        .participate-btn, .end-btn, .upcoming-btn {
            font-family: 'Exo 2', sans-serif;
            font-weight: 700;
            background: linear-gradient(135deg, #0077b6, #00b4ff);
            border: none;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 18px 45px;
            font-size: 1.2rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .end-btn {
            background: linear-gradient(135deg, #d00000, #ff3333);
        }

        .upcoming-btn {
            background: linear-gradient(135deg, #c7cc28, #d4ff00);
        }

        .participate-btn:hover, .end-btn:hover, .upcoming-btn:hover {
            background: linear-gradient(135deg, #00b4ff, #0077b6);
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(0, 119, 182, 0.6);
        }

        .end-btn:hover {
            background: linear-gradient(135deg, #ff3333, #d00000);
        }

        .upcoming-btn:hover {
            background: linear-gradient(135deg, #d4ff00, #c7cc28);
        }

        .participate-btn::after, .end-btn::after, .upcoming-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .participate-btn:hover::after, .end-btn:hover::after, .upcoming-btn:hover::after {
            left: 100%;
        }

        @media (max-width: 768px) {
            .details-container {
                grid-template-columns: 1fr;
            }

            .time-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 2.2rem;
            }

            .product-name {
                font-size: 1.8rem;
            }

            .auction-header h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 600px) {
            .page-header h1 {
                font-size: 2rem;
            }

            .auction-header h2 {
                font-size: 1.3rem;
            }

            .product-name {
                font-size: 1.6rem;
            }

            .participate-btn, .end-btn, .upcoming-btn {
                padding: 16px 35px;
                font-size: 0.9rem;
            }

            .product-image img {
                max-width: 100%;
            }

            .detail-value {
                font-size: 1.2rem;
            }

            .time-value {
                font-size: 1rem;
            }

            .product-description {
                font-size: 1rem;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>Vintage Vault</h1>
        <p>Discover exceptional items and place your bids in our exclusive auctions</p>
    </div>
    
    <div class="auction-container">
        <div class="auction-header">
            <i class="fas fa-gavel"></i>
            <h2>Auction Details</h2>
        </div>
        
        <div class="auction-content">
            <?php
            $selectquery = "select * from tbl_auction s 
            inner join tbl_product p on p.product_id = s.product_id 
            inner join tbl_seller d on d.seller_id = p.seller_id 
            inner join tbl_subcategory sc on sc.subcategory_id = p.subcategory_id 
            inner join tbl_category c on c.category_id = sc.category_id 
            where auction_id='". $_GET["sid"]."'";
                $row=$conn->query($selectquery);
                if($data=$row->fetch_assoc())
                {
            ?>
            
            <div class="product-image">
                <img src="../Assets/File/User/<?php echo $data["product_image"];?>" alt="<?php echo $data["product_name"];?>">
            </div>
            
            <h2 class="product-name"><?php echo $data['product_name']?></h2>
            
            <div class="seller-info">
                <div class="seller-label">Sold By</div>
                <div class="seller-name">
                    <i class="fas fa-store"></i>
                    <?php echo $data["seller_name"];?>
                </div>
            </div>
            
            <div class="product-description"><?php echo $data["product_discription"];?></div>
            
            <div class="details-container">
                <div class="detail-card">
                    <div class="detail-label">Category</div>
                    <div class="detail-value"><?php echo $data["category_name"];?></div>
                </div>
                
                <div class="detail-card">
                    <div class="detail-label">Subcategory</div>
                    <div class="detail-value"><?php echo $data["subcategory_name"];?></div>
                </div>
                
                <div class="detail-card price-card">
                    <div class="detail-label">Starting Price</div>
                    <div class="detail-value price-value">$<?php echo $data["starting_price"];?></div>
                </div>
                
                <div class="detail-card price-card">
                    <div class="detail-label">Expected Price</div>
                    <div class="detail-value">$<?php echo $data["reverse_price"];?></div>
                </div>
                
                <div class="detail-card">
                    <div class="detail-label">Available Quantity</div>
                    <div class="detail-value"><?php echo $data["count"];?> units</div>
                </div>
            </div>
            
            <div class="time-section">
                <h3>Auction Timing</h3>
                <div class="time-grid">
                    <div class="time-item">
                        <div class="time-label">Starting Time</div>
                        <div class="time-value"><?php echo $data["starting_time"];?></div>
                    </div>
                </div>
            </div>
            
            <?php
                $auctionId = $data['auction_id'];
                $highestBidQuery = "SELECT user_id FROM tbl_auction WHERE auction_id='$auctionId' AND total_amound = (SELECT MAX(total_amound) FROM tbl_auction WHERE auction_id='$auctionId')";
                $highestBidResult = $conn->query($highestBidQuery);
                $highestBidder = $highestBidResult->fetch_assoc()['user_id'] ?? 0;
            ?>
            
            <div class="action-section">
                <?php
                if($data["auction_status"] == 0) {
                ?>
                <button class="upcoming-btn">
                    <i class="fas fa-hand-point-up"></i> Upcoming Auction at <?php echo $data["starting_time"];?>
                </button>
            <?php } else if($data["auction_status"] == 1) { ?>
                <button class="participate-btn" onclick="start()">
                    <i class="fas fa-hand-point-up"></i> Participate in Auction
                </button>
            <?php } else { ?>
                <button class="end-btn" onclick="window.location.href='AuctionHistory.php?aid=<?php echo $data['auction_id']; ?>'">
                 <i class="fas fa-ban"></i> Auction Ended for ₹<?php echo $data["total_amound"];?>. Click to View History
                </button>

                <?php 
                if(isset($_SESSION['uid']) && $_SESSION['uid'] == $highestBidder) {
                ?>
                    <a href="Invoice.php?aid=<?php echo $auctionId ?>" class="participate-btn">Pay Now</a>
                <?php } 
                } ?>
            </div>
        </div>
        <?php } ?>
    </div>
    
    <script>
        function start() {
            window.location.href = "StartUser.php?aid=<?php echo $data["auction_id"]?>";
        }
    </script>

    <?php if (!isset($_GET['reloaded'])): ?>
    <script>
        window.onload = function() {
            const url = new URL(window.location.href);
            url.searchParams.set('reloaded', '1');
            window.location.href = url.toString();
        };
    </script>
    <?php endif; ?>
</body>
</html>
<?php include("footer.php")?>