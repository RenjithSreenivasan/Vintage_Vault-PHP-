<?php 
include("header.php");
include("../Assets/Connection/Connection.php");?>
<?php
if(isset($_GET["rid"]))
{
$updateQuery = "update tbl_product set status = 1 where product_id = '".$_GET["rid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Accepted");
		window.location="RejectedProductList.php";
		</script>
        <?php
			
		}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Rejected Products List</title>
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
    
    .nav-links {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .nav-link {
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 200px;
        text-align: center;
    }
    
    .nav-link-verification {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-variant) 100%);
        color: white;
    }
    
    .nav-link-accepted {
        background: linear-gradient(135deg, var(--success) 0%, #2e7d32 100%);
        color: white;
    }
    
    .nav-link-rejected {
        background: linear-gradient(135deg, var(--error) 0%, #b71c1c 100%);
        color: white;
    }
    
    .nav-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin: 0 auto;
        max-width: 1400px;
    }
    
    .product-card {
        background-color: var(--surface);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    
    .product-card::before {
        content: "Rejected";
        position: absolute;
        top: 15px;
        right: -30px;
        background: var(--error);
        color: white;
        padding: 5px 40px;
        font-size: 0.8rem;
        font-weight: 600;
        transform: rotate(45deg);
        z-index: 1;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .product-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .product-card:hover .product-image img {
        transform: scale(1.05);
    }
    
    .product-details {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 10px;
        line-height: 1.3;
    }
    
    .product-description {
        color: var(--on-surface);
        opacity: 0.9;
        margin-bottom: 15px;
        line-height: 1.5;
        flex-grow: 1;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .product-meta {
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
    
    .product-actions {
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
    
    .btn-accept {
        background: linear-gradient(135deg, var(--success) 0%, #2e7d32 100%);
        color: white;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        grid-column: 1 / -1;
    }
    
    .empty-state h3 {
        color: var(--primary);
        margin-bottom: 15px;
        font-size: 1.5rem;
    }
    
    .empty-state p {
        color: var(--on-surface);
        opacity: 0.8;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .nav-links {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .nav-link {
            width: 100%;
            max-width: 300px;
        }
        
        .page-header h1 {
            font-size: 2rem;
        }
        
        .product-meta {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>
<div class="main-content">
    <div class="page-header">
        <h1>Rejected Products List</h1>
    </div>
    
    <div class="nav-links">
        <a href="ProductVerification.php" class="nav-link nav-link-verification">Verification</a>
        <a href="AcceptedProductlist.php" class="nav-link nav-link-accepted">Accepted Products</a>
        <a href="RejectedProductList.php" class="nav-link nav-link-rejected">Rejected Products</a>
    </div>
    
    <div class="products-grid">
        <?php
        $selectquery = "select * from tbl_product s inner join tbl_subcategory p on p.subcategory_id = s.subcategory_id inner join tbl_category d on d.category_id = p.category_id where status = 2";
        $result= $conn->query($selectquery);
        
        if ($result->num_rows > 0) {
            $i=0;
            while($data = $result->fetch_assoc())
            {
                $i++;
        ?>
        <div class="product-card">
            <div class="product-image">
                <img src="../Assets/File/User/<?php echo $data['product_image']?>" alt="<?php echo $data['product_name']?>" />
            </div>
            
            <div class="product-details">
                <h3 class="product-title"><?php echo $data['product_name']?></h3>
                
                <p class="product-description"><?php echo $data['product_discription']?></p>
                
                <div class="product-meta">
                    <div class="meta-item">
                        <span class="meta-label">Count</span>
                        <span class="meta-value"><?php echo $data['count']?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Category</span>
                        <span class="meta-value"><?php echo $data['category_name']?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Subcategory</span>
                        <span class="meta-value"><?php echo $data['subcategory_name']?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Created</span>
                        <span class="meta-value"><?php echo date('M j, Y', strtotime($data['created_at']))?></span>
                    </div>
                </div>
                
                <div class="price-info">
                    <div class="price-item">
                        <div class="price-label">Starting Price</div>
                        <div class="price-value">₹<?php echo $data["starting_price"]?></div>
                    </div>
                    <div class="price-item">
                        <div class="price-label">Reverse Price</div>
                        <div class="price-value">₹<?php echo $data["reverse_price"]?></div>
                    </div>
                </div>
                
                <div class="product-actions">
                    <a href="RejectedProductlist.php?rid=<?php echo $data["product_id"]?>" class="action-btn btn-accept" onclick="return confirm('Are you sure you want to accept this product?')">Accept</a>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo '<div class="empty-state">
                    <h3>No Rejected Products</h3>
                    <p>There are currently no rejected products in the system.</p>
                  </div>';
        }
        ?>
    </div>
</div>

<script>
// Confirmation before accepting products
function confirmAction() {
    return confirm('Are you sure you want to accept this product?');
}
</script>

</body>
</html>