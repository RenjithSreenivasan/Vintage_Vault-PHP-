<?php 
include("header.php");
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Auctions</title>
<style>
  :root {
    --dark-bg: #121212;
    --dark-card: #1e1e1e;
    --dark-card-hover: #252525;
    --dark-border: #333;
    --primary-color: #7e57c2;
    --primary-light: #9575cd;
    --text-primary: #e0e0e0;
    --text-secondary: #aaa;
    --accent-blue: #2196f3;
    --accent-orange: #ff9800;
    --accent-green: #4caf50;
    --accent-red: #f44336;
  }
  
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  body {
    background-color: var(--dark-bg);
    color: var(--text-primary);
    padding: 20px;
    line-height: 1.6;
    min-height: 100vh;
  }
  
  .container {
    max-width: 1400px;
    margin: 0 auto;
  }
  
  header {
    text-align: center;
    margin-bottom: 30px;
    padding: 20px;
    background: linear-gradient(to right, #1a1a1a, #2c2c2c);
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
  }
  
  h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    color: var(--text-primary);
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
  }
  
  .subtitle {
    color: var(--text-secondary);
    font-size: 1.1rem;
  }
  
  .auctions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
  }
  
  .auction-card {
    background-color: var(--dark-card);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
  }
  
  .auction-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    background-color: var(--dark-card-hover);
  }
  
  .card-header {
    padding: 15px;
    border-bottom: 1px solid var(--dark-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .auction-name {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-primary);
  }
  
  .auction-id {
    color: var(--text-secondary);
    font-size: 0.9rem;
  }
  
  .card-image {
    height: 200px;
    overflow: hidden;
    position: relative;
  }
  
  .card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .auction-card:hover .card-image img {
    transform: scale(1.05);
  }
  
  .card-body {
    padding: 15px;
    flex-grow: 1;
  }
  
  .auction-description {
    color: var(--text-secondary);
    margin-bottom: 15px;
    font-size: 0.95rem;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-bottom: 15px;
  }
  
  .detail-item {
    display: flex;
    flex-direction: column;
  }
  
  .detail-label {
    font-size: 0.8rem;
    color: var(--text-secondary);
    margin-bottom: 3px;
  }
  
  .detail-value {
    font-weight: 500;
    color: var(--text-primary);
  }
  
  .price-info {
    background: linear-gradient(to right, #2a2a2a, #1f1f1f);
    padding: 12px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    margin: 15px 0;
  }
  
  .price-item {
    text-align: center;
  }
  
  .price-label {
    font-size: 0.8rem;
    color: var(--text-secondary);
  }
  
  .price-value {
    font-weight: bold;
    color: var(--accent-orange);
  }
  
  .card-footer {
    padding: 15px;
    border-top: 1px solid var(--dark-border);
  }
  
  .status-badge {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-block;
    width: 100%;
    text-align: center;
  }
  
  .status-not-started {
    background-color: rgba(33, 150, 243, 0.2);
    color: var(--accent-blue);
  }
  
  .status-running {
    background-color: rgba(255, 152, 0, 0.2);
    color: var(--accent-orange);
  }
  
  .status-ended {
    background-color: rgba(76, 175, 80, 0.2);
    color: var(--accent-green);
  }
  
  .empty-state {
    text-align: center;
    padding: 40px;
    background-color: var(--dark-card);
    border-radius: 10px;
    grid-column: 1 / -1;
  }
  
  .empty-state p {
    color: var(--text-secondary);
    font-size: 1.1rem;
    margin-bottom: 20px;
  }
  
  @media (max-width: 768px) {
    .auctions-grid {
      grid-template-columns: 1fr;
    }
    
    .details-grid {
      grid-template-columns: 1fr;
    }
    
    .price-info {
      flex-direction: column;
      gap: 10px;
    }
  }
</style>
</head>

<body>
<div class="container">
  <header>
    <h1>Auctions Dashboard</h1>
    <p class="subtitle">Track and manage your auction listings</p>
  </header>
  
  <div class="auctions-grid">
    <?php
      $selectquery = "SELECT * FROM tbl_auction s 
        INNER JOIN tbl_product p ON p.product_id  = s.product_id  
        INNER JOIN tbl_seller d ON d.seller_id = p.seller_id 
        WHERE d.seller_id= '".$_SESSION["sid"]."'";
      $result= $conn->query($selectquery);
      
      if($result->num_rows > 0) {
        $i=0;
        while($data = $result->fetch_assoc()) {
          $i++;
    ?> 
    <div class="auction-card">
      <div class="card-header">
        <div class="auction-name"><?php echo $data['product_name']?></div>
        <div class="auction-id">#<?php echo $data['auction_id']?></div>
      </div>
      
      <div class="card-image">
        <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
      </div>
      
      <div class="card-body">
        <div class="details-grid">
          <div class="detail-item">
            <span class="detail-label">Seller</span>
            <span class="detail-value"><?php echo $data['seller_name']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Starting Time</span>
            <span class="detail-value"><?php echo $data['starting_time']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Auction Date & Time</span>
            <span class="detail-value"><?php echo $data['auction_date_time']?></span>
          </div>
        </div>
        
        <p class="auction-description"><?php echo $data['auction_discription']?></p>
        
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
      </div>
      
      <div class="card-footer">
        <?php 
          if($data["auction_status"] == 0){
              echo "<div class='status-badge status-not-started'>Auction Not Started</div>";
          }
          elseif($data["auction_status"] == 1){
              echo "<div class='status-badge status-running'>Auction Running</div>";
          }
          elseif($data["auction_status"] == 2){
              echo "<div class='status-badge status-ended'>Auction Ended - Winning Price: ₹".$data["total_amound"]."</div>";
          }
        ?>
      </div>
    </div>
    <?php 
        }
      } else {
    ?>
    <div class="empty-state">
      <p>No auctions found. Your auction listings will appear here.</p>
    </div>
    <?php } ?>
  </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>