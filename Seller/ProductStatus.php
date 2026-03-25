<?php 
include("header.php");
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product Status</title>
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
    --accent-green: #4caf50;
    --accent-red: #f44336;
    --accent-blue: #2196f3;
    --accent-orange: #ff9800;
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
  
  .section-title {
    display: flex;
    align-items: center;
    margin: 40px 0 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--primary-color);
  }
  
  .section-title h2 {
    margin-right: 15px;
    font-size: 1.8rem;
    color: var(--text-primary);
  }
  
  .section-title::after {
    content: "";
    flex: 1;
    height: 2px;
    background: linear-gradient(to right, var(--primary-color), transparent);
  }
  
  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
  }
  
  .product-card {
    background-color: var(--dark-card);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
  }
  
  .product-card:hover {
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
  
  .product-name {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-primary);
  }
  
  .product-id {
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
  
  .product-card:hover .card-image img {
    transform: scale(1.05);
  }
  
  .card-body {
    padding: 15px;
    flex-grow: 1;
  }
  
  .product-description {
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
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
  }
  
  .status-accepted {
    background-color: rgba(76, 175, 80, 0.2);
    color: var(--accent-green);
  }
  
  .status-rejected {
    background-color: rgba(244, 67, 54, 0.2);
    color: var(--accent-red);
  }
  
  .btn {
    padding: 8px 16px;
    border-radius: 5px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    border: none;
    cursor: pointer;
  }
  
  .btn-primary {
    background-color: var(--primary-color);
    color: white;
  }
  
  .btn-primary:hover {
    background-color: var(--primary-light);
    transform: translateY(-2px);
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
    .products-grid {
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
    <h1>Product Status Dashboard</h1>
    <p class="subtitle">Manage and track your product listings</p>
  </header>
  
  <div class="section-title">
    <h2>Accepted Products</h2>
  </div>
  
  <div class="products-grid">
    <?php
      $selectquery = "select * from tbl_product s inner join tbl_subcategory p on p.subcategory_id = s.subcategory_id inner join tbl_category d on d.category_id = p.category_id where seller_id= '".$_SESSION["sid"]."' and status = 1";
      $result = $conn->query($selectquery);
      
      if($result->num_rows > 0) {
        $i = 0;
        while($data = $result->fetch_assoc()) {
          $i++;
    ?> 
    <div class="product-card">
      <div class="card-header">
        <div class="product-name"><?php echo $data['product_name']?></div>
        <div class="product-id">#<?php echo $data['product_id']?></div>
      </div>
      
      <div class="card-image">
        <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
      </div>
      
      <div class="card-body">
        <p class="product-description"><?php echo $data['product_discription']?></p>
        
        <div class="details-grid">
          <div class="detail-item">
            <span class="detail-label">Category</span>
            <span class="detail-value"><?php echo $data['category_name']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Subcategory</span>
            <span class="detail-value"><?php echo $data['subcategory_name']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Quantity</span>
            <span class="detail-value"><?php echo $data['count']?> units</span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Listed On</span>
            <span class="detail-value"><?php echo date('M j, Y', strtotime($data['created_at']))?></span>
          </div>
        </div>
        
        <div class="price-info">
          <div class="price-item">
            <div class="price-label">Starting Price</div>
            <div class="price-value">$<?php echo $data["starting_price"]?></div>
          </div>
          <div class="price-item">
            <div class="price-label">Reverse Price</div>
            <div class="price-value">$<?php echo $data["reverse_price"]?></div>
          </div>
        </div>
      </div>
      
      <div class="card-footer">
        <span class="status-badge status-accepted">Approved</span>
        <a href="AuctionDetails.php?pid=<?php echo $data["product_id"]?>" class="btn btn-primary">Auction Details</a>
      </div>
    </div>
    <?php 
        }
      } else {
    ?>
    <div class="empty-state">
      <p>No accepted products found. Your approved listings will appear here.</p>
    </div>
    <?php } ?>
  </div>
  
  <div class="section-title">
    <h2>Rejected Products</h2>
  </div>
  
  <div class="products-grid">
    <?php
      $selectquery = "select * from tbl_product s inner join tbl_subcategory p on p.subcategory_id = s.subcategory_id inner join tbl_category d on d.category_id = p.category_id where seller_id= '".$_SESSION["sid"]."' and status = 2";
      $result = $conn->query($selectquery);
      
      if($result->num_rows > 0) {
        $i = 0;
        while($data = $result->fetch_assoc()) {
          $i++;
    ?> 
    <div class="product-card">
      <div class="card-header">
        <div class="product-name"><?php echo $data['product_name']?></div>
        <div class="product-id">#<?php echo $data['product_id']?></div>
      </div>
      
      <div class="card-image">
        <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
      </div>
      
      <div class="card-body">
        <p class="product-description"><?php echo $data['product_discription']?></p>
        
        <div class="details-grid">
          <div class="detail-item">
            <span class="detail-label">Category</span>
            <span class="detail-value"><?php echo $data['category_name']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Subcategory</span>
            <span class="detail-value"><?php echo $data['subcategory_name']?></span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Quantity</span>
            <span class="detail-value"><?php echo $data['count']?> units</span>
          </div>
          <div class="detail-item">
            <span class="detail-label">Listed On</span>
            <span class="detail-value"><?php echo date('M j, Y', strtotime($data['created_at']))?></span>
          </div>
        </div>
        
        <div class="price-info">
          <div class="price-item">
            <div class="price-label">Starting Price</div>
            <div class="price-value">$<?php echo $data["starting_price"]?></div>
          </div>
          <div class="price-item">
            <div class="price-label">Reverse Price</div>
            <div class="price-value">$<?php echo $data["reverse_price"]?></div>
          </div>
        </div>
      </div>
      
      <div class="card-footer">
        <span class="status-badge status-rejected">Rejected</span>
        <span class="rejected-message">Product not approved</span>
      </div>
    </div>
    <?php 
        }
      } else {
    ?>
    <div class="empty-state">
      <p>No rejected products. All your listings have been approved.</p>
    </div>
    <?php } ?>
  </div>
</div>
</body>
</html>