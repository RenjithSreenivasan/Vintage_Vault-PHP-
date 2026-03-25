<?php
include("header.php");
include("../Assets/Connection/Connection.php");
 ?>
<?php
if(isset($_POST["btn_submit"]))
{
	$name = $_POST["txt_title"];
	$seller =$_POST["seller_id"];
	$discription = $_POST["txt_discription"];
	$count = $_POST["txt_count"];
	$category = $_POST["sel_category"];
	$subcategory = $_POST["sel_subcategory"];
	$sprice = $_POST["txt_sprice"];
	$rprice = $_POST["txt_rprice"];
	$photo=$_FILES["img_photo"]["name"];
	$temp=$_FILES["img_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/File/User/'.$photo);
	$insertQuery = "insert into tbl_product(product_name, seller_id, product_discription, count, subcategory_id, starting_price, reverse_price, product_image, created_at) values('".$name."','".$_SESSION["sid"]."', '".$discription."', '".$count."', '".$subcategory."', '".$sprice."', '".$rprice."', '".$photo."', CURRENT_TIMESTAMP)";
	if($conn -> query($insertQuery))
	{
		
		?>
         <script>
		alert("Inserted");
		window.location="AddProduct.php";
		</script>
        <?php
		
		
		}
}
	
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Product</title>
<style>
:root {
    --dark-bg: #121212;
    --card-bg: rgba(30, 30, 30, 0.9);
    --text-primary: #e4e4e4;
    --text-secondary: #a0a0a0;
    --accent-color: #7e57c2;
    --accent-hover: #9575cd;
    --border-color: #333333;
    --input-bg: rgba(45, 45, 45, 0.8);
}

body {
    background: var(--dark-bg) url('../Assets/File/Background/auction-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    position: relative;
}

body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(18, 18, 18, 0.85);
    z-index: -1;
}

.product-container {
    max-width: 700px;
    margin: 2rem auto;
    padding: 0 20px;
}

.product-card {
    background-color: var(--card-bg);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    overflow: hidden;
    padding: 30px;
    backdrop-filter: blur(10px);
}

h1 {
    text-align: center;
    color: var(--text-primary);
    margin: 30px 0;
    font-size: 36px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text-secondary);
}

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 12px 15px;
    background-color: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 5px;
    color: var(--text-primary);
    font-size: 16px;
    box-sizing: border-box;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: var(--accent-color);
    box-shadow: 0 0 0 2px rgba(126, 87, 194, 0.3);
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
}

.file-input {
    margin-top: 5px;
}

.file-input-label {
    display: inline-block;
    padding: 10px 15px;
    background-color: var(--accent-color);
    color: white;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.file-input-label:hover {
    background-color: var(--accent-hover);
}

input[type="file"] {
    display: none;
}

.btn-submit {
    display: block;
    width: 100%;
    padding: 16px;
    background-color: var(--accent-color);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 30px;
}

.btn-submit:hover {
    background-color: var(--accent-hover);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form-col {
    flex: 1;
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
}
</style>
</head>

<body>
<div class="product-container">
    <h1>Add Product</h1>
    
    <div class="product-card">
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="txt_title" class="form-label">Title</label>
                <input type="text" name="txt_title" id="txt_title" class="form-input" placeholder="Enter Product Title" required="required"/>
                <input type="hidden" name="seller_id" id="seller_id" placeholder="seller_id"/>
            </div>
            
            <div class="form-group">
                <label for="txt_discription" class="form-label">Description</label>
                <textarea name="txt_discription" id="txt_discription" class="form-textarea" placeholder="Enter Product Description" required></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Product Image</label>
                <label for="img_photo" class="file-input-label">Choose File</label>
                <input type="file" name="img_photo" id="img_photo" required="required" class="file-input"/>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_count" class="form-label">Count</label>
                        <input type="text" name="txt_count" id="txt_count" class="form-input" placeholder="Enter Count" />
                    </div>
                </div>
                
                <div class="form-col">
                    <div class="form-group">
                        <label for="sel_category" class="form-label">Category</label>
                        <select name="sel_category" id="sel_category" class="form-select" onChange="getSubCategory(this.value)" required="required">
                            <option value="">--Select Category--</option>
                            <?php 
                            $selectDistrict = "select * from tbl_category";
                            $data = $conn -> query($selectDistrict);
                            while($row = $data ->fetch_assoc())
                            {
                            ?>
                            <option value="<?php echo $row["category_id"] ?>"><?php echo $row["category_name"] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="sel_subcategory" class="form-label">SubCategory</label>
                <select name="sel_subcategory" id="sel_subcategory" class="form-select" required="required">
                    <option value="">--Select SubCategory--</option>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_sprice" class="form-label">Starting Price</label>
                        <input type="text" name="txt_sprice" id="txt_sprice" class="form-input" placeholder="Enter Starting Price" required="required"/>
                    </div>
                </div>
                
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_rprice" class="form-label">Reverse Price</label>
                        <input type="text" name="txt_rprice" id="txt_rprice" class="form-input" placeholder="Enter Your Expected Price" required="required"/>
                    </div>
                </div>
            </div>
            
            <input type="submit" name="btn_submit" id="btn_submit" value="Add Product" class="btn-submit" />
        </form>
    </div>
</div>
<script src="../Assets/JQ/jQuery.js"></script> 
<script >
function getSubCategory(did)
{

	$.ajax({
	  url:"../Assets/Ajaxpages/Ajaxsubcategory.php?did="+did,
	  success: function(html){
		$("#sel_subcategory").html(html);
	  }
	});
}

</script>
<?php include("footer.php"); ?>
</body>
</html>