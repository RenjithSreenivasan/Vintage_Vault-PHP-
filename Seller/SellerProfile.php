<?php
include("header.php");
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Seller Profile</title>
<style>
:root {
    --dark-bg: #121212;
    --card-bg: #1e1e1e;
    --text-primary: #e4e4e4;
    --text-secondary: #a0a0a0;
    --accent-color: #7e57c2;
    --accent-hover: #9575cd;
    --border-color: #333333;
}

body {
    background-color: var(--dark-bg);
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.profile-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 0 20px;
}

.profile-card {
    background-color: var(--card-bg);
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    overflow: hidden;
}

.profile-header {
    text-align: center;
    padding: 30px 20px;
    border-bottom: 1px solid var(--border-color);
}

.profile-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--accent-color);
    margin-bottom: 20px;
}

.profile-name {
    font-size: 28px;
    margin: 10px 0;
    color: var(--text-primary);
}

.profile-details {
    padding: 30px;
}

.detail-row {
    display: flex;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 15px;
}

.detail-label {
    width: 30%;
    font-weight: 600;
    color: var(--text-secondary);
}

.detail-value {
    width: 70%;
    color: var(--text-primary);
}

.profile-actions {
    padding: 20px 30px;
    text-align: center;
    border-top: 1px solid var(--border-color);
}

.btn {
    display: inline-block;
    padding: 12px 25px;
    background-color: var(--accent-color);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin: 0 10px;
    transition: background-color 0.3s;
    border: none;
    cursor: pointer;
    font-size: 16px;
}

.btn:hover {
    background-color: var(--accent-hover);
}

h1 {
    text-align: center;
    color: var(--text-primary);
    margin: 30px 0;
    font-size: 32px;
}
</style>
</head>

<body>
<div class="profile-container">
    <h1>Seller Profile</h1>
    
    <div class="profile-card">
        <?php
        $selectquery = "select * from tbl_seller s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id where seller_id ='".$_SESSION["sid"]."'";
        $row=$conn->query($selectquery);
        if($data=$row->fetch_assoc())
        {
        ?>
        
        <div class="profile-header">
            <img src="../Assets/File/User/<?php echo $data["seller_photo"];?>" class="profile-image" />
            <h2 class="profile-name"><?php echo $data["seller_name"];?></h2>
        </div>
        
        <div class="profile-details">
            <div class="detail-row">
                <div class="detail-label">Name</div>
                <div class="detail-value"><?php echo $data["seller_name"];?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Email</div>
                <div class="detail-value"><?php echo $data["seller_email"];?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Contact</div>
                <div class="detail-value"><?php echo $data["seller_contact"];?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Address</div>
                <div class="detail-value"><?php echo $data["seller_address"];?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">District</div>
                <div class="detail-value"><?php echo $data["district_name"];?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Place</div>
                <div class="detail-value"><?php echo $data["place_name"];?></div>
            </div>
        </div>
        
        <div class="profile-actions">
            <a href="SEditProfile.php" class="btn">Edit Profile</a>
            <a href="SChangePassword.php" class="btn">Change Password</a>
        </div>
        
        <?php } ?>
    </div>
</div>

<?php include("footer.php");?>
</body>
</html>