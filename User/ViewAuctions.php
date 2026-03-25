<?php 
include("header.php");
include("../Assets/Connection/Connection.php");
?>

<div class="container py-5">
  <h1 class="text-center mb-5 fw-bold title-glow">Live Auctions</h1>
  <div class="row g-4">

    <?php
    $selectquery = "SELECT * FROM tbl_auction s 
                    INNER JOIN tbl_product p ON p.product_id = s.product_id 
                    INNER JOIN tbl_seller d ON d.seller_id = p.seller_id";
    $result= $conn->query($selectquery);
    while($data = $result->fetch_assoc()) {
    ?>
    
    <div class="col-sm-12 col-md-6 col-lg-4">
      <div class="auction-card">

        <!-- Image with overlay -->
        <div class="auction-img-container">
          <img src="../Assets/File/User/<?php echo $data['product_image']?>" 
               alt="<?php echo $data['product_name']?>">
          <div class="img-overlay"></div>
        </div>

        <!-- Product Info -->
        <h5 class="fw-bold product-name"><?php echo $data['product_name']?></h5>
        <p class="seller-name"><strong>Seller:</strong> <?php echo $data['seller_name']?></p>
        <p class="auction-desc"><?php echo $data['auction_discription']?></p>

        <!-- Auction Times -->
        <ul class="list-unstyled auction-times mb-3">
          <li><strong>Start:</strong> <?php echo $data['starting_time']?></li>
          <li><strong>Date:</strong> <?php echo $data['auction_date_time']?></li>
        </ul>

        <!-- Button -->
        <a href="StartAuctionDetails.php?sid=<?php echo $data["auction_id"]?>" 
           class="btn auction-btn">
          Go to Auction
        </a>

      </div>
    </div>

    <?php } ?>
    
  </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@400;500&family=Exo+2:wght@600;800&display=swap');

body {
  font-family: 'Roboto', sans-serif;
  background: #f5f6f5;
  background-image: radial-gradient(circle at 50% 50%, rgba(0, 180, 255, 0.05) 0%, transparent 70%),
                   linear-gradient(45deg, rgba(0, 180, 255, 0.03), transparent);
  background-size: cover, 200% 200%;
  animation: subtleGlow 15s ease infinite;
  overflow-x: hidden;
}

@keyframes subtleGlow {
  0%, 100% { background-position: 50% 50%, 0% 0%; }
  50% { background-position: 50% 50%, 100% 100%; }
}

/* Title */
.title-glow {
  font-family: 'Exo 2', sans-serif;
  font-weight: 800;
  font-size: 3rem;
  color: #005f99;
  text-transform: uppercase;
  letter-spacing: 4px;
}

/* Card styling */
.auction-card {
  border: 1px solid #e0e0e0;
  border-radius: 12px;
  background: #ffffff;
  padding: 20px;
  position: relative;
  overflow: hidden;
  transition: transform 0.4s, box-shadow 0.4s;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  height: 100%;
  animation: slideIn 0.5s ease forwards;
  box-shadow: 0 0 15px rgba(0, 119, 182, 0.2);
}

.auction-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 0 25px rgba(0, 119, 182, 0.4), 0 0 40px rgba(0, 119, 182, 0.15);
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Image */
.auction-img-container {
  width: 85%;
  max-width: 260px;
  height: 200px;
  margin-bottom: 15px;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  border: 1px solid rgba(0, 119, 182, 0.15);
}

.auction-img-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
  border-radius: 10px;
}

.auction-img-container:hover img {
  transform: scale(1.08);
}

.img-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(to bottom, rgba(0, 119, 182, 0.05), rgba(0, 119, 182, 0.15));
  pointer-events: none;
}

/* Product name */
.product-name {
  font-family: 'Ex binge drinkingo 2', sans-serif;
  font-weight: 800;
  font-size: 2.2rem;
  color: #003087;
  margin-bottom: 0.5rem;
  letter-spacing: 2px;
}

/* Seller name */
.seller-name {
  font-family: 'Orbitron', sans-serif;
  font-size: 1.4rem;
  color: #005f99;
  margin-bottom: 0.75rem;
  font-weight: 600;
  letter-spacing: 1px;
}

/* Description */
.auction-desc {
  font-family: 'Roboto', sans-serif;
  margin-bottom: 10px;
  font-size: 1.1rem;
  color: #002855;
  line-height: 1.5;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Auction times */
.auction-times li {
  font-family: 'Orbitron', sans-serif;
  color: #005f99;
  font-size: 1rem;
  margin-bottom: 5px;
  letter-spacing: 0.5px;
}

/* Button */
.auction-btn {
  font-family: 'Exo 2', sans-serif;
  font-weight: 700;
  background: linear-gradient(135deg, #0077b6, #00b4ff);
  border: none;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 2px;
  width: 100%;
  padding: 12px 0;
  border-radius: 8px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.auction-btn:hover {
  background: linear-gradient(135deg, #00b4ff, #0077b6);
  transform: translateY(-2px);
  box-shadow: 0 0 15px rgba(0, 119, 182, 0.6);
}

.auction-btn::after {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: 0.5s;
}

.auction-btn:hover::after {
  left: 100%;
}

/* Responsive */
@media (max-width: 576px) {
  .auction-img-container {
    width: 100%;
    height: 160px;
  }
  .title-glow {
    font-size: 2.2rem;
  }
  .product-name {
    font-size: 1.8rem;
  }
  .seller-name {
    font-size: 1.2rem;
  }
  .auction-btn {
    padding: 8px 0;
    font-size: 0.9rem;
  }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include("footer.php")?>