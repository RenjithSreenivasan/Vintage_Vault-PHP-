<?php 
include("../Assets/Connection/Connection.php");
include("header.php");

if(isset($_POST["btn_change"]))
{
     $old=$_POST["txt_oldpassword"];
     $new=$_POST["txt_newpassword"];
     $repass=$_POST["txt_repassword"];
     
     $selquery="select oganisation_password from tbl_auctioneer where organisation_id ='".$_SESSION["auid"]."'";
     $res=$conn->query($selquery);
     $data=$res->fetch_assoc();
     if($old == $data["oganisation_password"])
     {
         if($new == $repass)
         {    
        $updateQuery = "update tbl_auctioneer set oganisation_password ='".$new."' where organisation_id  = '".$_SESSION["auid"]."'";
        if($conn -> query($updateQuery))
        {
            ?>
        <script>
        alert("Password Changed");
        window.location="Auctioneerprofile.php";
        </script>
        <?php
            
        }
     }
     else
        {
            ?>
        <script>
        alert("Invalid New Password");
        window.location="Auctioneerprofile.php";
        </script>
        <?php
            
        }
     }
else
     {
            ?>
        <script>
        alert("incorrect");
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
<title>Change Password</title>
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
        align-items: center;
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
        max-width: 500px;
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
        width: 40%;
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
        gap: 15px;
        margin-top: 20px;
    }
    
    .form-button {
        padding: 12px 25px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 160px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-variant) 100%);
        color: var(--on-primary);
    }
    
    .btn-cancel {
        background: transparent;
        color: var(--secondary);
        border: 2px solid var(--secondary);
    }
    
    .form-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .btn-submit:hover {
        background: linear-gradient(135deg, var(--primary-variant) 0%, var(--primary) 100%);
    }
    
    .btn-cancel:hover {
        background-color: var(--secondary);
        color: var(--on-secondary);
    }
    
    .password-requirements {
        margin-top: 20px;
        padding: 15px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        font-size: 0.9rem;
        color: var(--on-surface);
        opacity: 0.8;
    }
    
    .password-requirements ul {
        padding-left: 20px;
        margin-top: 5px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 600px) {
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
        
        .button-group {
            flex-direction: column;
            align-items: center;
        }
        
        .form-button {
            width: 100%;
            max-width: 300px;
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
            <h1>Change Password</h1>
        </div>
        
        <form id="form1" name="form1" method="post" action="">
            <table class="form-table">
                <tr>
                    <td>Old Password</td>
                    <td>
                        <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="form-input" required/>
                    </td>
                </tr>
                <tr>
                    <td>New Password</td>
                    <td>
                        <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-input" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    </td>
                </tr>
                <tr>
                    <td>Re-Type Password</td>
                    <td>
                        <input type="password" name="txt_repassword" id="txt_repassword" class="form-input" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    </td>
                </tr>
            </table>
            
            <div class="password-requirements">
                <strong>Password Requirements:</strong>
                <ul>
                    <li>At least 8 characters long</li>
                    <li>Contains at least one uppercase letter</li>
                    <li>Contains at least one lowercase letter</li>
                    <li>Contains at least one number</li>
                </ul>
            </div>
            
            <div class="button-group">
                <input type="submit" name="btn_change" id="btn_change" value="Change Password" class="form-button btn-submit" />
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" class="form-button btn-cancel" onclick="window.location.href='Auctioneerprofile.php'" />
            </div>
        </form>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>