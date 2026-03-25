<?php 
include("header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_update"]))
{
     $photo = $_POST["old_photo"];
	
	if(isset($_FILES["img_photo"]["name"]) && $_FILES["img_photo"]["name"] != "")
	{
	$photo=$_FILES["img_photo"]["name"];
	$temp=$_FILES["img_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/File/User/'.$photo);
	}
	
		$updateQuery = "update tbl_seller set 
		seller_name = '".$_POST["txt_name"]."',
		seller_email = '".$_POST["txt_email"]."',
		seller_contact = '".$_POST["txt_contact"]."',
		seller_address = '".$_POST["txt_address"]."',
		seller_photo = '".$photo."' 
		where seller_id = '".$_SESSION["sid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("updated");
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
<title>Edit Profile</title>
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
}

body {
    background-color: var(--dark-bg);
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.edit-container {
    max-width: 600px;
    margin: 2rem auto;
    padding: 0 20px;
}

.edit-card {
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
    margin-bottom: 20px;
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

.photo-preview {
    text-align: center;
    margin-bottom: 20px;
}

.current-photo {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--accent-color);
    margin-bottom: 15px;
}

.file-input {
    margin-top: 10px;
}

.btn-update {
    display: block;
    width: 100%;
    padding: 14px;
    background-color: var(--accent-color);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 20px;
}

.btn-update:hover {
    background-color: var(--accent-hover);
}

.form-note {
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 5px;
    font-style: italic;
}
</style>
</head>

<body>
<div class="edit-container">
    <h1>Edit Profile</h1>
    
    <div class="edit-card">
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
        <?php
            $selectquery = "select * from tbl_seller where seller_id ='".$_SESSION["sid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
        ?>
        
        <div class="photo-preview">
            <img src="../Assets/File/User/<?php echo $data["seller_photo"]; ?>" class="current-photo" />
            <input type="hidden" name="old_photo" value="<?php echo $data["seller_photo"]; ?>" />
            
            <div class="form-group">
                <label class="form-label">Change Photo</label>
                <input type="file" name="img_photo" id="img_photo" class="file-input" />
            </div>
        </div>
        
        <div class="form-group">
            <label for="txt_name" class="form-label">Name</label>
            <input type="text" name="txt_name" id="txt_name" class="form-input" value="<?php echo $data["seller_name"];?>" required="required" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/>
            <div class="form-note">Name must start with a capital letter and contain only alphabets and spaces</div>
        </div>
        
        <div class="form-group">
            <label for="txt_email" class="form-label">Email</label>
            <input type="email" name="txt_email" id="txt_email" class="form-input" value="<?php echo $data["seller_email"];?>"/>
        </div>
        
        <div class="form-group">
            <label for="txt_contact" class="form-label">Contact</label>
            <input type="text" name="txt_contact" id="txt_contact" class="form-input" value="<?php echo $data["seller_contact"];?>" required="required" pattern="[7-9]{1}[0-9]{9}" title="Phone number with 7-9 and remaing 9 digit with 0-9"/>
            <div class="form-note">Phone number must start with 7-9 and have 10 digits total</div>
        </div>
        
        <div class="form-group">
            <label for="txt_address" class="form-label">Address</label>
            <input type="text" name="txt_address" id="txt_address" class="form-input" value="<?php echo $data["seller_address"];?>" required/>
        </div>
        
        <input type="submit" name="btn_update" id="btn_update" value="Update Profile" class="btn-update" />
        
        <?php } ?>
        </form>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>