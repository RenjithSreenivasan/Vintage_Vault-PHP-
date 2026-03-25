<?php 
include("header.php");
include("../Assets/Connection/Connection.php");


if(isset($_POST["btn_update"])) {
    $photo = $_POST["old_photo"];

    if(isset($_FILES["img_photo"]["name"]) && $_FILES["img_photo"]["name"] != "") {
        $photo = $_FILES["img_photo"]["name"];
        $temp = $_FILES["img_photo"]["tmp_name"];
        move_uploaded_file($temp, '../Assets/File/User/' . $photo);
    }

    $updateQuery = "UPDATE tbl_product SET 
        product_name = '" . $_POST["txt_name"] . "',
        product_discription = '" . $_POST["txt_discription"] . "',
        starting_price = '" . $_POST["txt_sprice"] . "',
        reverse_price = '" . $_POST["txt_rprice"] . "',
        created_at = '" . $_POST["txt_date"] . "',
        count = '" . $_POST["txt_count"] . "',
        subcategory_id = '" . $_POST["sel_subcategory"] . "',
        product_image = '" . $photo . "' 
        WHERE product_id = '" . $_GET["eid"] . "'";

    if($conn->query($updateQuery)) {
        echo "<script>alert('Updated'); window.location='ProductList.php';</script>";
    }
}

$productData = null;
$selectquery = "SELECT p.*, s.category_id 
                FROM tbl_product p 
                JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
                WHERE p.product_id = '" . $_GET["eid"] . "'";
$row = $conn->query($selectquery);
if($data = $row->fetch_assoc()) {
    $productData = $data;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Product</title>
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

.image-preview {
    margin-top: 15px;
    text-align: center;
}

.image-preview img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 5px;
    border: 1px solid var(--border-color);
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
    <h1>Edit Product</h1>
    
    <div class="product-card">
        <form method="post" enctype="multipart/form-data">
            <div class="image-preview">
                <img src="../Assets/File/User/<?php echo $data["product_image"]; ?>" id="previewImage" />
                <input type="hidden" name="old_photo" value="<?php echo $data["product_image"]; ?>" />
            </div>
            
            <div class="form-group">
                <label class="form-label">Change Image</label>
                <label for="img_photo" class="file-input-label">Choose New File</label>
                <input type="file" name="img_photo" id="img_photo" onchange="previewFile()" />
            </div>
            
            <div class="form-group">
                <label for="txt_name" class="form-label">Title</label>
                <input type="text" name="txt_name" id="txt_name" class="form-input" value="<?php echo $data["product_name"]; ?>" required />
            </div>
            
            <div class="form-group">
                <label for="txt_discription" class="form-label">Description</label>
                <textarea name="txt_discription" id="txt_discription" class="form-textarea" required><?php echo $data["product_discription"]; ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_count" class="form-label">Count</label>
                        <input type="number" name="txt_count" id="txt_count" class="form-input" value="<?php echo $data["count"]; ?>" min="1" required />
                    </div>
                </div>
                
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_date" class="form-label">Created Date</label>
                        <input type="date" name="txt_date" id="txt_date" class="form-input" value="<?php echo date("Y-m-d", strtotime($data["created_at"])); ?>" required />
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="sel_category" class="form-label">Category</label>
                        <select name="sel_category" id="sel_category" class="form-select" onchange="getSubCategory(this.value)" required>
                            <option value="">--Select Category--</option>
                            <?php 
                            $categoryQuery = "SELECT * FROM tbl_category";
                            $catResult = $conn->query($categoryQuery);
                            while($row = $catResult->fetch_assoc()) {
                                $selected = ($row["category_id"] == $data["category_id"]) ? "selected" : "";
                                echo "<option value='".$row["category_id"]."' $selected>".$row["category_name"]."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-col">
                    <div class="form-group">
                        <label for="sel_subcategory" class="form-label">SubCategory</label>
                        <select name="sel_subcategory" id="sel_subcategory" class="form-select" required>
                            <option value="">--Select SubCategory--</option>
                            <?php
                            $subQuery = "SELECT * FROM tbl_subcategory WHERE category_id='" . $data["category_id"] . "'";
                            $subResult = $conn->query($subQuery);
                            while($sub = $subResult->fetch_assoc()) {
                                $selected = ($sub["subcategory_id"] == $data["subcategory_id"]) ? "selected" : "";
                                echo "<option value='".$sub["subcategory_id"]."' $selected>".$sub["subcategory_name"]."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_sprice" class="form-label">Starting Price ($)</label>
                        <input type="number" name="txt_sprice" id="txt_sprice" class="form-input" value="<?php echo $data["starting_price"]; ?>" step="0.01" min="0" required />
                    </div>
                </div>
                
                <div class="form-col">
                    <div class="form-group">
                        <label for="txt_rprice" class="form-label">Reverse Price ($)</label>
                        <input type="number" name="txt_rprice" id="txt_rprice" class="form-input" value="<?php echo $data["reverse_price"]; ?>" step="0.01" min="0" required />
                    </div>
                </div>
            </div>
            
            <input type="submit" name="btn_update" value="Update Product" class="btn-submit" />
        </form>
    </div>
</div>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getSubCategory(categoryId) {
    $.ajax({
        url: "../Assets/Ajaxpages/EditAjaxsubcategory.php?did=" + categoryId,
        success: function(html) {
            $("#sel_subcategory").html(html);
        }
    });
}

function previewFile() {
    const preview = document.getElementById('previewImage');
    const file = document.querySelector('input[type=file]').files[0];
    const reader = new FileReader();

    reader.onloadend = function() {
        preview.src = reader.result;
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = "";
    }
}
</script>
</body>
</html>
<?php }
include("footer.php");
?>