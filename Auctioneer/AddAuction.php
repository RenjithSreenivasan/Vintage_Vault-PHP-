<?php include("../Assets/Connection/Connection.php"); 
include("header.php");
?>
<?php
if(isset($_POST["btn_submit"]))
{
    $product = $_POST["sel_product"];
    $starting =$_POST["txt_stime"];
    
    $discription = $_POST["txt_discription"];
    $seller = $_POST["sel_seller2"];
    $date = $_POST["txt_date"];
    $insertQuery = "insert into tbl_auction(product_id, starting_time, auction_discription, seller_id, auction_date_time) values('".$product."', '".$starting."', '".$discription."', '".$seller."', '".$date."')";
    if($conn -> query($insertQuery))
    {
        
        ?>
        <script>
        alert("Auction Created Successfully");
        window.location="AuctioneerHomepage.php";
        </script>
        <?php
        
        }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Auction</title>
<style>
    /* Modern Dark Theme Styles */
    :root {
        --primary: #bb86fc;
        --primary-variant: #985eff;
        --secondary: #03dac6;
        --background: #121212;
        --surface: #1e1e1e;
        --error: #cf6679;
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
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    
    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .form-header h1 {
        color: var(--primary);
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .form-container {
        width: 100%;
        max-width: 600px;
        background-color: var(--surface);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        padding: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .form-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .form-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .form-table tr {
        border-bottom: 1px solid var(--border);
    }
    
    .form-table tr:last-child {
        border-bottom: none;
    }
    
    .form-table td {
        padding: 15px 10px;
        vertical-align: middle;
    }
    
    .form-table td:first-child {
        width: 30%;
        font-weight: 600;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }
    
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background-color: rgba(255, 255, 255, 0.05);
        color: var(--on-surface);
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(187, 134, 252, 0.3);
    }
    
    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23bb86fc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 16px;
    }
    
    .button-group {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }
    
    .form-button {
        padding: 12px 35px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 160px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-variant) 100%);
        color: var(--on-primary);
    }
    
    .form-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        background: linear-gradient(135deg, var(--primary-variant) 0%, var(--primary) 100%);
    }
    
    .seller-container {
        padding: 12px 15px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background-color: rgba(255, 255, 255, 0.05);
        min-height: 46px;
        display: flex;
        align-items: center;
    }
    
    .input-hint {
        display: block;
        font-size: 0.8rem;
        color: var(--secondary);
        margin-top: 5px;
        opacity: 0.8;
    }
    
    /* Loading animation for AJAX */
    .loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: var(--primary);
        animation: spin 1s ease-in-out infinite;
        margin-left: 10px;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
            margin: 0 15px;
        }
        
        .form-table td:first-child {
            width: 100%;
            display: block;
            padding-bottom: 5px;
        }
        
        .form-table td {
            display: block;
            padding: 10px 0;
        }
        
        .form-header h1 {
            font-size: 2rem;
        }
    }
</style>
</head>

<body>
<div class="main-content">
    <div class="form-container">
        <div class="form-header">
            <h1>Add Auction</h1>
        </div>
        
        <form id="form1" name="form1" method="post" action="">
            <table class="form-table">
                <tr>
                    <td>Product</td>
                    <td>
                        <select name="sel_product" id="sel_product" class="form-select" onChange="getAddAuction(this.value)" required="required">
                            <option value="">-- Select Product --</option>
                            <?php 
                            $selproduct = "select * from tbl_product where status = 1";
                            $dataproduct = $conn -> query($selproduct);
                            while($row = $dataproduct -> fetch_assoc())
                            {
                            ?>
                            <option value="<?php echo $row["product_id"] ?>">
                            <?php echo  $row["product_name"] ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Seller</td>
                    <td id="sel_seller">
                        <div class="seller-container">
                            <span style="opacity: 0.7;">Select a product first</span>
                        </div>
                        <input type="hidden" name="sel_seller2" id="sel_seller2" value="" />
                    </td>
                </tr>
                <tr>
                    <td>Starting Time</td>
                    <td>
                        <input type="time" id="txt_stime" name="txt_stime" class="form-input" required="required">
                    </td>
                </tr>
                <tr>
                    <td>Description</td>
                    <td>
                        <textarea name="txt_discription" id="txt_discription" class="form-textarea" cols="45" rows="5" required placeholder="Enter auction description..."></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Date</td>
                    <td>
                        <input type="date" id="txt_date" name="txt_date" class="form-input" required="required"/>
                    </td>
                </tr>
            </table>
            
            <div class="button-group">
                <input type="submit" name="btn_submit" id="btn_submit" value="Create Auction" class="form-button" />
            </div>
        </form>
    </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
function getAddAuction(did) {
    if (!did) return;
    
    // Show loading indicator
    $("#sel_seller").html('<div class="seller-container"><span>Loading seller information...</span><span class="loading"></span></div>');
    
    $.ajax({
        url: "../Assets/Ajaxpages/Ajaxseller.php?did=" + did,
        success: function(html) {
            $("#sel_seller").html(html);
        },
        error: function() {
            $("#sel_seller").html('<div class="seller-container" style="color: var(--error);">Error loading seller information</div>');
        }
    });
}
</script>
</body>
</html>