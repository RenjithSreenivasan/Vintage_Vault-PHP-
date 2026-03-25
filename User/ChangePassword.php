<?php 
include("../Assets/Connection/Connection.php");
include("header.php");

if(isset($_POST["btn_change"]))
{
    $old=$_POST["txt_oldpassword"];
    $new=$_POST["txt_newpassword"];
    $repass=$_POST["txt_repassword"];
    
    $selquery="SELECT user_password FROM tbl_user WHERE user_id='".$_SESSION["uid"]."'";
    $res=$conn->query($selquery);
    $data=$res->fetch_assoc();

    if($old == $data["user_password"])
    {
        if($new == $repass)
        {   
            $updateQuery = "UPDATE tbl_user SET user_password ='".$new."' WHERE user_id = '".$_SESSION["uid"]."'";
            if($conn -> query($updateQuery))
            {
                ?>
                <script>
                alert("Password Changed Successfully!");
                window.location="MyProfile.php";
                </script>
                <?php
            }
        }
        else
        {
            ?>
            <script>
            alert("New Password & Confirm Password do not match");
            </script>
            <?php
        }
    }
    else
    {
        ?>
        <script>
        alert("Incorrect Old Password");
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<title>Change Password | Vintage Vault</title>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }
    .change-container {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        max-width: 500px;
        margin: 60px auto;
        padding: 30px;
    }
    .change-header {
        text-align: center;
        margin-bottom: 25px;
    }
    .change-header h1 {
        font-size: 2rem;
        color: #333;
    }
    .form-group {
        margin-bottom: 18px;
        display: flex;
        flex-direction: column;
    }
    .form-group label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #444;
    }
    .form-group input {
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ddd;
        font-size: 1rem;
        transition: 0.3s;
    }
    .form-group input:focus {
        border-color: #6c757d;
        outline: none;
        box-shadow: 0 0 5px rgba(108,117,125,0.3);
    }
    .btn-actions {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-top: 20px;
    }
    .btn {
        flex: 1;
        padding: 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        border: none;
        transition: 0.3s;
    }
    .btn-change {
        background: #343a40;
        color: #fff;
    }
    .btn-change:hover {
        background: #23272b;
    }
    .btn-cancel {
        background: #6c757d;
        color: #fff;
    }
    .btn-cancel:hover {
        background: #5a6268;
    }
</style>
</head>

<body>
<div class="change-container">
    <div class="change-header">
        <h1>Change Password</h1>
    </div>
    <form method="post">
        <div class="form-group">
            <label for="txt_oldpassword">Old Password</label>
            <input type="password" name="txt_oldpassword" id="txt_oldpassword" placeholder="Enter Old Password" 
                   required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                   title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters"/>
        </div>
        
        <div class="form-group">
            <label for="txt_newpassword">New Password</label>
            <input type="password" name="txt_newpassword" id="txt_newpassword" placeholder="Enter New Password" 
                   required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                   title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters"/>
        </div>
        
        <div class="form-group">
            <label for="txt_repassword">Re-Type New Password</label>
            <input type="password" name="txt_repassword" id="txt_repassword" placeholder="Re-enter New Password" 
                   required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                   title="Must match the new password"/>
        </div>
        
        <div class="btn-actions">
            <button type="submit" name="btn_change" class="btn btn-change">Change Password</button>
            <a href="MyProfile.php" class="btn btn-cancel" style="text-align:center; line-height:36px;">Cancel</a>
        </div>
    </form>
</div>

<?php include("footer.php")?>
</body>
</html>
