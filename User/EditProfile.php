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

    $updateQuery = "UPDATE tbl_user SET 
        user_name = '".$_POST["txt_name"]."',
        user_email = '".$_POST["txt_email"]."',
        user_contact = '".$_POST["txt_contact"]."',
        user_address = '".$_POST["txt_address"]."',
        user_photo = '".$photo."' 
        WHERE user_id = '".$_SESSION["uid"]."'";
    if($conn -> query($updateQuery))
    {
        ?>
        <script>
        alert("Profile Updated Successfully!");
        window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Edit Profile | Vintage Vault</title>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .edit-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
        }
        .edit-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .edit-header h1 {
            font-size: 2rem;
            color: #333;
        }
        .profile-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8f9fa;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }
        .form-group input {
            padding: 10px;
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
        .photo-section {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-submit {
            display: block;
            width: 100%;
            padding: 12px;
            background: #343a40;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #23272b;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="edit-container">
    <div class="edit-header">
        <h1>Edit Profile</h1>
    </div>

    <form method="post" enctype="multipart/form-data">
        <?php
        $selectquery = "SELECT * FROM tbl_user WHERE user_id ='".$_SESSION["uid"]."'";
        $row=$conn->query($selectquery);
        if($data=$row->fetch_assoc())
        {
        ?>
        
        <div class="photo-section">
            <img src="../Assets/File/User/<?php echo $data["user_photo"]; ?>" class="profile-img" alt="Profile Photo"/>
            <input type="hidden" name="old_photo" value="<?php echo $data["user_photo"]; ?>" />
            <div class="form-group">
                <label>Change Photo</label>
                <input type="file" name="img_photo" id="img_photo" />
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="txt_name" value="<?php echo $data["user_name"];?>" 
                       required pattern="^[A-Z]+[a-zA-Z ]*$"
                       title="Name allows only alphabets, spaces and must start with a capital letter"/>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="txt_email" value="<?php echo $data["user_email"];?>"/>
            </div>

            <div class="form-group">
                <label>Contact</label>
                <input type="text" name="txt_contact" value="<?php echo $data["user_contact"];?>"
                       pattern="[7-9]{1}[0-9]{9}" 
                       title="Phone number must start with 7-9 and have 10 digits"/>
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="txt_address" value="<?php echo $data["user_address"];?>" required/>
            </div>
        </div>

        <button type="submit" name="btn_update" class="btn-submit">Update Profile</button>

        <?php } ?>
    </form>
</div>

<?php include("footer.php")?>
</body>
</html>
