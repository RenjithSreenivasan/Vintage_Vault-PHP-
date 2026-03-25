<?php
include("header.php");
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>My Profile | Vintage Vault</title>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <style>
        .profile-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 50px auto;
            max-width: 800px;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8f9fa;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 0 auto 20px;
            display: block;
        }
        .profile-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .profile-detail {
            margin-bottom: 15px;
        }
        .profile-detail label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        .profile-detail span {
            display: block;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 4px;
            color: #333;
        }
        .profile-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        .profile-actions a {
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .edit-btn {
            background-color: #6c757d;
            color: white;
        }
        .edit-btn:hover {
            background-color: #5a6268;
        }
        .password-btn {
            background-color: #343a40;
            color: white;
        }
        .password-btn:hover {
            background-color: #23272b;
        }
        @media (max-width: 768px) {
            .profile-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="content-md container">
        <div class="profile-container wow fadeInUp">
            <div class="profile-header">
                <h1>My Profile</h1>
            </div>
            
            <?php
            $selectquery = "select * from tbl_user s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id where user_id ='".$_SESSION["uid"]."'";
            $row=$conn->query($selectquery);
            if($data=$row->fetch_assoc()) {
            ?>
            
            <img src="../Assets/File/User/<?php echo $data["user_photo"];?>" class="profile-img" alt="Profile Photo">
            
            <div class="profile-details">
                <div class="profile-detail">
                    <label>Name</label>
                    <span><?php echo $data["user_name"];?></span>
                </div>
                
                <div class="profile-detail">
                    <label>Email</label>
                    <span><?php echo $data["user_email"];?></span>
                </div>
                
                <div class="profile-detail">
                    <label>Contact</label>
                    <span><?php echo $data["user_contact"];?></span>
                </div>
                
                <div class="profile-detail">
                    <label>Address</label>
                    <span><?php echo $data["user_address"];?></span>
                </div>
                
                <div class="profile-detail">
                    <label>District</label>
                    <span><?php echo $data["district_name"];?></span>
                </div>
                
                <div class="profile-detail">
                    <label>Place</label>
                    <span><?php echo $data["place_name"];?></span>
                </div>
            </div>
            
            <div class="profile-actions">
                <a href="EditProfile.php" class="edit-btn">Edit Profile</a>
                <a href="ChangePassword.php" class="password-btn">Change Password</a>
            </div>
            
            <?php } ?>
        </div>
    </div>

    <?php include("footer.php")?>
    
    <!-- PAGE LEVEL SCRIPTS -->
    <script src="../Assets/Templates/Main/js/components/wow.min.js" type="text/javascript"></script>
    <script>
        new WOW().init();
    </script>
</body>
</html>