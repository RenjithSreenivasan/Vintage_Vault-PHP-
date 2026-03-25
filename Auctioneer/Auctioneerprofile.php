<?php
include("../Assets/Connection/Connection.php");
include("header.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Auctioneer Profile</title>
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
    }
    
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .profile-header h1 {
        color: var(--primary);
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .profile-header p {
        color: var(--on-surface);
        opacity: 0.8;
        font-size: 1.1rem;
    }
    
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
        background-color: var(--surface);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .profile-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    
    .profile-image-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px 20px;
        background: linear-gradient(to bottom, rgba(187, 134, 252, 0.1) 0%, transparent 100%);
        border-bottom: 1px solid var(--border);
    }
    
    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 4px solid var(--primary);
        box-shadow: 0 0 20px rgba(187, 134, 252, 0.5);
        overflow: hidden;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 0 30px rgba(187, 134, 252, 0.7);
    }
    
    .profile-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-details {
        padding: 30px;
    }
    
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    
    .detail-item {
        margin-bottom: 20px;
        padding: 15px;
        background-color: rgba(255, 255, 255, 0.03);
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }
    
    .detail-item:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }
    
    .detail-label {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 8px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .detail-value {
        color: var(--on-surface);
        font-size: 1.1rem;
    }
    
    .action-section {
        padding: 30px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .action-btn {
        padding: 12px 25px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 160px;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-variant) 100%);
        color: var(--on-primary);
    }
    
    .btn-password {
        background: transparent;
        color: var(--secondary);
        border: 2px solid var(--secondary);
    }
    
    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .btn-edit:hover {
        background: linear-gradient(135deg, var(--primary-variant) 0%, var(--primary) 100%);
    }
    
    .btn-password:hover {
        background-color: var(--secondary);
        color: var(--on-secondary);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile-container {
            margin: 0 15px;
        }
        
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .action-section {
            flex-direction: column;
            align-items: center;
        }
        
        .action-btn {
            width: 100%;
            max-width: 300px;
        }
        
        .profile-header h1 {
            font-size: 2rem;
        }
    }
</style>
</head>

<body>
<div class="main-content">
    <div class="profile-header">
        <h1>Auctioneer Profile</h1>
        <p>Manage your account information and settings</p>
    </div>
    
    <div class="profile-container">
        <form id="form1" name="form1" method="post" action="">
        <?php
            $selectquery = "select * from tbl_auctioneer s inner join tbl_place p on p.place_id = s.place_id  inner join tbl_district d on d.district_id = p.district_id where organisation_id  ='".$_SESSION["auid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc())
            {
        ?>

        <div class="profile-image-section">
            <div class="profile-image">
                <img src="../Assets/File/User/<?php echo $data["oganisation_photo"];?>" alt="Profile Photo" />
            </div>
        </div>

        <div class="profile-details">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Name</div>
                    <div class="detail-value"><?php echo $data["organisation_name"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo $data["organisation_email"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Contact</div>
                    <div class="detail-value"><?php echo $data["oganisation_contact"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Address</div>
                    <div class="detail-value"><?php echo $data["oganisation_addresss"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">District</div>
                    <div class="detail-value"><?php echo $data["district_name"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Place</div>
                    <div class="detail-value"><?php echo $data["place_name"];?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">GST Number</div>
                    <div class="detail-value"><?php echo $data["gst"];?></div>
                </div>
            </div>
        </div>

        <div class="action-section">
            <a href="AuEditProfile.php" class="action-btn btn-edit">Edit Profile</a>
            <a href="AuChangePassword.php" class="action-btn btn-password">Change Password</a>
        </div>
        <?php } ?>
        </form>
    </div>
</div>
<?php include("footer.php"); ?>
</body>  
</html>