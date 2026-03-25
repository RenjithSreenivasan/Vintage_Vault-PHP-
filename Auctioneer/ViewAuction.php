<?php 
include("header.php");
include("../Assets/Connection/Connection.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Auctioneer::ViewAuctions</title>
<style>
    /* Modern Dark Theme Styles */
    :root {
        --primary: #bb86fc;
        --primary-variant: #985eff;
        --secondary: #03dac6;
        --background: #121212;
        --surface: #1e1e1e;
        --error: #cf6679;
        --success: #4caf50;
        --on-primary: #000000;
        --on-secondary: #000000;
        --on-background: #e0e0e0;
        --on-surface: #e0e0e0;
        --surface-hover: #252525;
        --border: #333333;
    }
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    
    body {
        background-color: var(--background);
        color: var(--on-background);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        padding: 0;
        margin: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    .main-content {
        flex: 1;
        padding: 20px;
    }
    
    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .page-header h1 {
        color: var(--primary);
        font-size: 2.5rem;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: 1px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .auctions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin: 0 auto;
        max-width: 1400px;
    }
    
    .auction-card {
        background-color: var(--surface);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    
    .auction-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .auction-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .auction-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .auction-card:hover .auction-image img {
        transform: scale(1.05);
    }
    
    .auction-details {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .auction-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 10px;
        line-height: 1.3;
    }
    
    .auction-description {
        color: var(--on-surface);
        opacity: 0.9;
        margin-bottom: 15px;
        line-height: 1.5;
        flex-grow: 1;
    }
    
    .auction-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
    }
    
    .meta-item {
        display: flex;
        flex-direction: column;
    }
    
    .meta-label {
        font-size: 0.8rem;
        color: var(--primary);
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }
    
    .meta-value {
        font-size: 0.95rem;
        color: var(--on-surface);
        font-weight: 500;
    }
    
    .price-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
        padding: 12px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
    }
    
    .price-item {
        text-align: center;
    }
    
    .price-label {
        font-size: 0.8rem;
        color: var(--secondary);
        margin-bottom: 3px;
    }
    
    .price-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--on-surface);
    }
    
    .auction-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .action-btn {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }
    
    .btn-start {
        background: linear-gradient(135deg, var(--success) 0%, #2e7d32 100%);
        color: white;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .auctions-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .auction-meta {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>
<div class="main-content">
    <div class="page-header">
        <h1>View Auctions</h1>
    </div>
    
    <div class="auctions-grid">
        <?php
        $selectquery = "select * from tbl_auction s inner join tbl_product p on p.product_id = s.product_id inner join tbl_seller d on d.seller_id = p.seller_id";
        $result= $conn->query($selectquery);
        $i=0;
        while($data = $result->fetch_assoc())
        {
            $i++;
        ?>
        <div class="auction-card">
            <div class="auction-image">
                <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
            </div>
            
            <div class="auction-details">
                <h3 class="auction-title"><?php echo $data['product_name']?></h3>
                
                <p class="auction-description"><?php echo $data['auction_discription']?></p>
                
                <div class="auction-meta">
                    <div class="meta-item">
                        <span class="meta-label">Seller</span>
                        <span class="meta-value"><?php echo $data['seller_name']?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Starting Time</span>
                        <span class="meta-value"><?php echo $data['starting_time']?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Date & Time</span>
                        <span class="meta-value"><?php echo $data['auction_date_time']?></span>
                    </div>
                </div>
                
                <div class="price-info">
                    <div class="price-item">
                        <div class="price-label">Starting Price</div>
                        <div class="price-value">₹<?php echo $data["starting_price"]?></div>
                    </div>
                    <div class="price-item">
                        <div class="price-label">Expected Price</div>
                        <div class="price-value">₹<?php echo $data["reverse_price"]?></div>
                    </div>
                </div>
                
                <div class="auction-actions">
                    <a href="StartAuctionDetails.php?sauctionid=<?php echo $data["auction_id"]?>" class="action-btn btn-start">Start Auction</a>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</div>
<?php include("footer.php")?>
</body>
</html>