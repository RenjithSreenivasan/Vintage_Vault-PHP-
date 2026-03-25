<?php 
include("../Assets/Connection/Connection.php");
include("header.php");
if(isset($_POST["btn_update"]))
{
    
        $updateQuery = "update tbl_auctioneer set organisation_name = '".$_POST["txt_name"]."',organisation_email = '".$_POST["txt_email"]."',oganisation_contact = '".$_POST["txt_contact"]."',oganisation_addresss = '".$_POST["txt_address"]."',gst = '".$_POST["txt_gst"]."' where organisation_id  = '".$_SESSION["auid"]."'";
        if($conn -> query($updateQuery))
        {
            ?>
        <script>
        alert("updated");
        window.location="Auctioneerprofile.php";
        </script>
        <?php
            
        }
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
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
    
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background-color: rgba(255, 255, 255, 0.05);
        color: var(--on-surface);
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(187, 134, 252, 0.3);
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
    
    .input-hint {
        display: block;
        font-size: 0.8rem;
        color: var(--secondary);
        margin-top: 5px;
        opacity: 0.8;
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
            <h1>Edit Profile</h1>
        </div>
        
        <form id="form1" name="form1" method="post" action="">
        <?php
            $selectquery = "select * from   tbl_auctioneer where organisation_id ='".$_SESSION["auid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
        ?>

            <table class="form-table">
                <tr>
                    <td>Name</td>
                    <td>
                        <input type="text" name="txt_name" id="txt_name" class="form-input" value="<?php echo $data["organisation_name"];?>" required="required" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/>
                        <span class="input-hint">First letter must be capital, only letters and spaces</span>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                        <input type="email" name="txt_email" id="txt_email" class="form-input" value="<?php echo $data["organisation_email"];?>"/>
                    </td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td>
                        <input type="text" name="txt_contact" id="txt_contact" class="form-input" value="<?php echo $data["oganisation_contact"];?>" required="required" pattern="[7-9]{1}[0-9]{9}" title="Phone number with 7-9 and remaing 9 digit with 0-9" />
                        <span class="input-hint">10-digit number starting with 7, 8, or 9</span>
                    </td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td>
                        <input type="text" name="txt_address" id="txt_address" class="form-input" value="<?php echo $data["oganisation_addresss"];?>" required="required"/>
                    </td>
                </tr>
                <tr>
                    <td>GST</td>
                    <td>
                        <input type="text" name="txt_gst" id="txt_gst" class="form-input" value="<?php echo $data["gst"];?>"/>
                    </td>
                </tr>
            </table>
            
            <div class="button-group">
                <input type="submit" name="btn_update" id="btn_update" value="Update Profile" class="form-button" />
            </div>
            
            <?php } ?>
        </form>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>