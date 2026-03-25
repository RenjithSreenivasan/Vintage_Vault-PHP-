<?php
include("header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_change"]))
{
     $old=$_POST["txt_oldpassword"];
	 $new=$_POST["txt_newpassword"];
	 $repass=$_POST["txt_repassword"];
	 
	 $selquery="select seller_password from tbl_seller where seller_id ='".$_SESSION["sid"]."'";
	 $res=$conn->query($selquery);
	 $data=$res->fetch_assoc();
	 if($old == $data["seller_password"])
	 {
		 if($new == $repass)
		 {	
		$updateQuery = "update tbl_seller set seller_password ='".$new."' where seller_id = '".$_SESSION["sid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Password Changed");
		window.location="SellerProfile.php";
		</script>
        <?php
			
		}
	 }
	 else
		{
			?>
        <script>
		alert("Invalid New Password");
		window.location="SellerProfile.php";
		</script>
        <?php
			
	    }
	 }
else
	 {
			?>
        <script>
		alert("incorrect");
		window.location="SellerProfile.php";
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
:root {
    --dark-bg: #121212;
    --card-bg: #1e1e1e;
    --text-primary: #e4e4e4;
    --text-secondary: #a0a0a0;
    --accent-color: #7e57c2;
    --accent-hover: #9575cd;
    --border-color: #333333;
    --input-bg: #2d2d2d;
    --error-color: #cf6679;
    --success-color: #4caf50;
}

body {
    background-color: var(--dark-bg);
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.password-container {
    max-width: 500px;
    margin: 2rem auto;
    padding: 0 20px;
}

.password-card {
    background-color: var(--card-bg);
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    padding: 30px;
}

h1 {
    text-align: center;
    color: var(--text-primary);
    margin: 30px 0;
    font-size: 32px;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text-secondary);
}

.form-input {
    width: 100%;
    padding: 12px 15px;
    background-color: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 5px;
    color: var(--text-primary);
    font-size: 16px;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: var(--accent-color);
}

.password-requirements {
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 5px;
    font-style: italic;
}

.button-group {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    flex: 1;
    padding: 14px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: var(--accent-color);
    color: white;
}

.btn-primary:hover {
    background-color: var(--accent-hover);
}

.btn-secondary {
    background-color: #424242;
    color: var(--text-primary);
}

.btn-secondary:hover {
    background-color: #616161;
}
</style>
</head>

<body>
<div class="password-container">
    <h1>Change Password</h1>
    
    <div class="password-card">
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group">
                <label for="txt_oldpassword" class="form-label">Old Password</label>
                <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="form-input" placeholder="Enter Current Password" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pass"/>
            </div>
            
            <div class="form-group">
                <label for="txt_newpassword" class="form-label">New Password</label>
                <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-input" placeholder="Enter New Password" required pattern="(?=.*\d)(?=.*[a-z](?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pass"/>
                <div class="password-requirements">Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters</div>
            </div>
            
            <div class="form-group">
                <label for="txt_repassword" class="form-label">Re-Type Password</label>
                <input type="password" name="txt_repassword" id="txt_repassword" class="form-input" placeholder="Re-enter New Password" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required name="txt_pass"/>
            </div>
            
            <div class="button-group">
                <input type="submit" name="btn_change" id="btn_change" value="Change Password" class="btn btn-primary" />
                <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" class="btn btn-secondary" />
            </div>
        </form>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>