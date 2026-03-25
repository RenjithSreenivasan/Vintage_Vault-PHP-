<?php 
include("header.php");
include("../Assets/Connection/Connection.php");?>
<?php
if(isset($_GET["rid"]))
{
$updateQuery = "update tbl_product set status = 2 where product_id = '".$_GET["rid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Rejected");
		window.location="AcceptedProductList.php";
		</script>
        <?php
			
		}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Accepted Product List</title>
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
    
    .nav-link-pending {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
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
    
    .product-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 10;
        background: var(--success);
        color: #000;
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
        display: inline-block;
    }
    
    .btn-reject {
        background: linear-gradient(135deg, var(--error) 0%, #b71c1c 100%);
        color: white;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    /* Confirmation modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background: var(--surface);
        padding: 30px;
        border-radius: 12px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }
    
    .modal-header {
        margin-bottom: 20px;
    }
    
    .modal-title {
        font-size: 1.5rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .modal-body {
        margin-bottom: 25px;
        color: var(--on-surface);
    }
    
    .modal-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }
    
    .modal-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .modal-btn-confirm {
        background: var(--error);
        color: white;
    }
    
    .modal-btn-cancel {
        background: var(--secondary);
        color: black;
    }
    
    .modal-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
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
        <h1>Accepted Product List</h1>
    </div>
    
    <div class="nav-links">
        <a href="ProductVerification.php" class="nav-link nav-link-pending">Pending Products</a>
        <a href="RejectedProductList.php" class="nav-link nav-link-rejected">Rejected Products</a>
    </div>
    
    <div class="products-grid">
        <?php
        $selectquery = "select * from tbl_product s inner join tbl_subcategory p on p.subcategory_id = s.subcategory_id inner join tbl_category d on d.category_id = p.category_id where status = 1";
        $result= $conn->query($selectquery);
        $i=0;
        while($data = $result->fetch_assoc())
        {
            $i++;
        ?>
        <div class="product-card">
            <div class="product-status">Accepted</div>
            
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
                    <a href="#" class="action-btn btn-reject" onclick="confirmReject(<?php echo $data['product_id']; ?>, '<?php echo addslashes($data['product_name']); ?>')">Reject</a>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal" id="confirmationModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Confirm Rejection</h3>
        </div>
        <div class="modal-body">
            <p id="modalMessage">Are you sure you want to reject this product?</p>
        </div>
        <div class="modal-actions">
            <button class="modal-btn modal-btn-cancel" onclick="closeModal()">Cancel</button>
            <a id="modalConfirmLink" href="#">
                <button class="modal-btn modal-btn-confirm">Reject</button>
            </a>
        </div>
    </div>
</div>

<script>
    // Confirmation modal functions
    function confirmReject(productId, productName) {
        const modal = document.getElementById('confirmationModal');
        const modalMessage = document.getElementById('modalMessage');
        const modalConfirmLink = document.getElementById('modalConfirmLink');
        
        modalMessage.innerHTML = `Are you sure you want to reject <strong>${productName}</strong>?`;
        modalConfirmLink.href = `AcceptedProductlist.php?rid=${productId}`;
        
        modal.style.display = 'flex';
    }
    
    function closeModal() {
        const modal = document.getElementById('confirmationModal');
        modal.style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('confirmationModal');
        if (event.target === modal) {
            closeModal();
        }
    }
</script>
</body>
</html>