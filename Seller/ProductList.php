<?php
include("header.php");
include("../Assets/Connection/Connection.php");
?>

<?php 

if(isset($_GET["did"]))
{
	
	$deleteQuery = "delete from tbl_product where product_id = '".$_GET["did"]."'";
	
	if($conn -> query($deleteQuery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="ProductList.php";
        </script>
		<?php
		}
	
	
	}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Your Product</title>
<style>
:root {
    --dark-bg: #121212;
    --card-bg: #1e1e1e;
    --text-primary: #e4e4e4;
    --text-secondary: #a0a0a0;
    --accent-color: #7e57c2;
    --accent-hover: #9575cd;
    --border-color: #333333;
    --success-color: #4caf50;
    --danger-color: #f44336;
}

body {
    background-color: var(--dark-bg);
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.products-container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 20px;
}

h1 {
    text-align: center;
    color: var(--text-primary);
    margin: 30px 0;
    font-size: 32px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.product-card {
    background-color: var(--card-bg);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
}

.product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid var(--border-color);
}

.product-content {
    padding: 20px;
}

.product-title {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 10px 0;
    color: var(--text-primary);
}

.product-description {
    color: var(--text-secondary);
    margin-bottom: 15px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 15px;
}

.detail-item {
    display: flex;
    flex-direction: column;
}

.detail-label {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 3px;
}

.detail-value {
    font-size: 14px;
    color: var(--text-primary);
    font-weight: 500;
}

.price-section {
    display: flex;
    justify-content: space-between;
    margin: 15px 0;
    padding: 12px;
    background-color: rgba(126, 87, 194, 0.1);
    border-radius: 6px;
}

.price-item {
    text-align: center;
}

.price-label {
    font-size: 12px;
    color: var(--text-secondary);
}

.price-value {
    font-size: 16px;
    font-weight: 600;
    color: var(--accent-color);
}

.product-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s;
    text-decoration: none;
    text-align: center;
}

.btn-edit {
    background-color: var(--accent-color);
    color: white;
    flex: 1;
    margin-right: 8px;
}

.btn-edit:hover {
    background-color: var(--accent-hover);
}

.btn-delete {
    background-color: var(--danger-color);
    color: white;
    flex: 1;
    margin-left: 8px;
}

.btn-delete:hover {
    background-color: #e53935;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: var(--text-secondary);
    grid-column: 1 / -1;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    display: block;
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .product-details {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>
<div class="products-container">
    <h1>Your Products</h1>
    
    <div class="products-grid">
        <?php
        $selectquery = "select * from tbl_product s inner join tbl_subcategory p on p.subcategory_id = s.subcategory_id inner join tbl_category d on d.category_id = p.category_id where seller_id= '".$_SESSION["sid"]."'";
        $result= $conn->query($selectquery);
        $i=0;
        
        if($result->num_rows > 0) {
            while($data = $result->fetch_assoc())
            {
                $i++;
        ?> 
        
        <div class="product-card">
            <img src="../Assets/File/User/<?php echo $data['product_image']?>" class="product-image" />
            
            <div class="product-content">
                <h3 class="product-title"><?php echo $data['product_name']?></h3>
                
                <p class="product-description"><?php echo $data['product_discription']?></p>
                
                <div class="product-details">
                    <div class="detail-item">
                        <span class="detail-label">Count</span>
                        <span class="detail-value"><?php echo $data['count']?></span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Category</span>
                        <span class="detail-value"><?php echo $data['category_name']?></span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Subcategory</span>
                        <span class="detail-value"><?php echo $data['subcategory_name']?></span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Created Date</span>
                        <span class="detail-value"><?php echo date('M j, Y', strtotime($data['created_at']))?></span>
                    </div>
                </div>
                
                <div class="price-section">
                    <div class="price-item">
                        <span class="price-label">Starting Price</span>
                        <span class="price-value">₹<?php echo $data["starting_price"]?></span>
                    </div>
                    
                    <div class="price-item">
                        <span class="price-label">Reverse Price</span>
                        <span class="price-value">₹<?php echo $data["reverse_price"]?></span>
                    </div>
                </div>
                
                <div class="product-actions">
                    <a href="EditProduct.php?eid=<?php echo $data["product_id"]?>" class="btn btn-edit">Edit</a>
                    <a href="ProductList.php?did=<?php echo $data["product_id"]?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                </div>
            </div>
        </div>
        
        <?php
            }
        } else {
            echo '<div class="empty-state">
                <i>📦</i>
                <h3>No Products Found</h3>
                <p>You haven\'t added any products yet.</p>
            </div>';
        }
        ?>
    </div>
</div>

<script>
// Add confirmation for delete action
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if(!confirm('Are you sure you want to delete this product?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
<?php include("footer.php"); ?>
</body>
</html>