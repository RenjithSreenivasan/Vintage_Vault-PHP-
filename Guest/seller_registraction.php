<?php include("../Assets/Connection/Connection.php"); ?>

<?php
if (isset($_POST["btn_submit"])) 
{
    // Input sanitization
    $name      = htmlspecialchars($_POST["txt_name"]);
    $email     = filter_var($_POST["txt_email"], FILTER_SANITIZE_EMAIL);
    $contact   = htmlspecialchars($_POST["txt_contact"]);
    $aadhaar   = htmlspecialchars($_POST["txt_aadhaar"]);
    $address   = htmlspecialchars($_POST["txt_address"]);
    $gender    = htmlspecialchars($_POST["btn_gender"]);
    $dob       = $_POST["txt_dob"];
    $district  = (int)$_POST["sel_district"];
    $place     = (int)$_POST["sel_place"];
    $password  = $_POST["txt_password"];
    $repassword = $_POST["txt_repassword"];
    
    // File upload handling
    $photo_name = $_FILES["img_photo"]["name"];
    $photo_tmp  = $_FILES["img_photo"]["tmp_name"];
    $photo_ext  = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    
    if ($password == $repassword && in_array($photo_ext, $allowed_ext)) 
    {
        $new_filename = uniqid('user_', true) . '.' . $photo_ext;
        $upload_path = '../Assets/File/User/' . $new_filename;
        
        if (move_uploaded_file($photo_tmp, $upload_path)) 
        {
            // Store plain password directly (NOT recommended)
            $insertQuery = $conn->prepare("INSERT INTO tbl_seller (seller_name, seller_email, seller_contact, seller_aadhaar, seller_address, seller_gender, seller_dob, place_id, seller_photo, seller_password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $insertQuery->bind_param(
                "ssssssisss",
                $name,
                $email,
                $contact,
                $aadhaar,
                $address,
                $gender,
                $dob,
                $place,
                $new_filename,
                $password  // Plain password stored
            );
            
            if ($insertQuery->execute()) 
            {
                echo "<script>alert('Registration Successful!'); window.location='Login.php';</script>";
            } 
            else 
            {
                echo "<script>alert('Registration Failed: Database Error');</script>";
            }
        } 
        else 
        {
            echo "<script>alert('File Upload Failed');</script>";
        }
    } 
    else 
    {
        if ($password != $repassword) 
        {
            echo "<script>alert('Passwords do not match');</script>";
        } 
        else 
        {
            echo "<script>alert('Invalid file type. Only JPG, JPEG, PNG & GIF allowed');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Seller Registration</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Playfair+Display:wght@400;700&display=swap');

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Playfair Display', 'Georgia', serif;
            color: #e8dccb;
            background-image: url('../Assets/Templates/Main/img/1920x1080/01.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .registration-card {
            background: rgba(45, 27, 24, 0.8);
            border-radius: 12px;
            border: 1px solid rgba(232, 220, 203, 0.2);
            padding: 40px;
            width: 600px;
            max-width: 100%;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3), inset 0 0 10px rgba(232, 220, 203, 0.05);
            backdrop-filter: blur(10px);
        }

        .registration-card h1 {
            color: #f5e8d9;
            margin-bottom: 30px;
            font-size: 2.5em;
            letter-spacing: 2px;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #e8dccb;
            font-size: 1.1em;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group input[type="password"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            background: rgba(232, 220, 203, 0.1);
            border: 1px solid rgba(232, 220, 203, 0.3);
            border-radius: 6px;
            color: #f5e8d9;
            font-size: 1em;
            font-family: 'Playfair Display', serif;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #b06f52;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1), 0 0 8px #b06f5244;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .radio-option {
            display: flex;
            align-items: center;
        }

        .radio-option input {
            margin-right: 8px;
        }

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .form-actions input[type="submit"] {
            padding: 14px 30px;
            background: linear-gradient(45deg, #b06f52, #8a533c);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            font-family: 'Playfair Display', serif;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
        }

        .form-actions input[type="submit"]:hover {
            background: linear-gradient(45deg, #8a533c, #b06f52);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        .form-actions input[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .form-actions input[type="submit"][name="btn_cancel"] {
            background: linear-gradient(45deg, #555, #333);
        }

        .form-actions input[type="submit"][name="btn_cancel"]:hover {
            background: linear-gradient(45deg, #333, #555);
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle input {
            padding-right: 40px;
        }

        .toggle-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b06f52;
            cursor: pointer;
            opacity: 0.8;
            transition: opacity 0.2s;
        }

        .toggle-icon:hover {
            opacity: 1;
        }
        .file-upload {
    margin-bottom: 25px;
}

.file-upload-wrapper {
    position: relative;
    margin-top: 8px;
}

.file-input {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 10;
}

.file-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px;
    background: rgba(232, 220, 203, 0.1);
    border: 2px dashed rgba(232, 220, 203, 0.3);
    border-radius: 6px;
    transition: all 0.3s ease;
    text-align: center;
    min-height: 120px;
}

.file-label:hover {
    border-color: #b06f52;
    background: rgba(176, 111, 82, 0.1);
}

.file-icon {
    font-size: 2em;
    margin-bottom: 10px;
    color: #b06f52;
}

.file-text {
    font-size: 1.1em;
    color: #f5e8d9;
    margin-bottom: 5px;
}

.file-hint {
    font-size: 0.9em;
    color: rgba(232, 220, 203, 0.7);
}

.file-preview {
    margin-top: 15px;
    display: none;
    text-align: center;
}

.file-preview img {
    max-width: 150px;
    max-height: 150px;
    border-radius: 4px;
    border: 1px solid rgba(232, 220, 203, 0.2);
}

/* When file is selected */
.file-input:focus + .file-label,
.file-input.has-file + .file-label {
    border-color: #b06f52;
    background: rgba(176, 111, 82, 0.05);
}

.file-input.has-file + .file-label .file-text {
    color: #b06f52;
}
.home-link {
            position: absolute;
            top: 16px;
            left: 16px;
        }

        .home-link a {
            color: #b06f52; /* Rusty orange matching the theme */
            font-weight: bold;
            text-decoration: none;
            font-family: 'Playfair Display', serif;
            font-size: 1.1em;
            display: flex;
            align-items: center;
        }

        .home-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="registration-card">
        <div class="home-link">
          <a href="../index.php">&#8592; Home</a>
        </div>
        <h1>Seller Registration</h1>
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="txt_name">Name</label>
                <input type="text" name="txt_name" id="txt_name" placeholder="Enter Name" required 
                       pattern="^[A-Z]+[a-zA-Z ]*$" 
                       title="Name allows only alphabets, spaces and first letter must be capital letter"/>
            </div>

            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required />
            </div>

            <div class="form-group">
                <label for="txt_contact">Contact</label>
                <input type="text" name="txt_contact" id="txt_contact" placeholder="Enter Contact Number" required 
                       pattern="[7-9]{1}[0-9]{9}" 
                       title="Phone number with 7-9 and remaining 9 digits with 0-9"/>
            </div>
            <div class="form-group">
                <label for="txt_aadhaar">Aadhaar number</label>
                <input type="text" name="txt_aadhaar" id="txt_aadhaar" placeholder="Enter Aadhaar Number" required 
                       pattern="[0-9]{12}"
                       title="Enter a valid 12-digit Aadhar number, digits only"/>
            </div>

            <div class="form-group">
                <label for="txt_address">Address</label>
                <textarea name="txt_address" id="txt_address" placeholder="Enter Address" required></textarea>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" name="btn_gender" id="btn_male" value="Male" required />
                        <label for="btn_male">Male</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="btn_gender" id="btn_female" value="Female" />
                        <label for="btn_female">Female</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="txt_dob">Date of Birth</label>
                <input type="date" name="txt_dob" id="txt_dob" required/>
            </div>

            <div class="form-group">
                <label for="sel_district">District</label>
                <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
                    <option value="">--Select district--</option>
                    <?php 
                    $selectDistrict = "SELECT * FROM tbl_district";
                    $data = $conn->query($selectDistrict);
                    while($row = $data->fetch_assoc()) {
                        echo '<option value="'.$row["district_id"].'">'.$row["district_name"].'</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sel_place">Place</label>
                <select name="sel_place" id="sel_place" required>
                    <option value="">--Select Place--</option>
                </select>
            </div>

            <div class="form-group file-upload">
    <label for="img_photo">Profile Photo</label>
    <div class="file-upload-wrapper">
        <input type="file" name="img_photo" id="img_photo" accept="image/*" required class="file-input" />
        <label for="img_photo" class="file-label">
            <span class="file-icon">📷</span>
            <span class="file-text">Choose a file</span>
            <span class="file-hint">(Max 2MB, JPG/PNG)</span>
        </label>
        <div class="file-preview" id="filePreview"></div>
    </div>
</div>

            <div class="form-group password-toggle">
                <label for="txt_password">Password</label>
                <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required 
                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters"/>
                <span class="toggle-icon" onclick="togglePassword('txt_password')">👁️</span>
            </div>

            <div class="form-group password-toggle">
                <label for="txt_repassword">Re-Password</label>
                <input type="password" name="txt_repassword" id="txt_repassword" placeholder="Re-enter Password" required 
                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                       title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters"/>
                <span class="toggle-icon" onclick="togglePassword('txt_repassword')">👁️</span>
            </div>

            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
                <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel">
            </div>
        </form>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
        function getPlace(did) {
            $.ajax({
                url: "../Assets/Ajaxpages/Ajaxplace.php?did="+did,
                success: function(html) {
                    $("#sel_place").html(html);
                }
            });
        }

        function togglePassword(id) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>