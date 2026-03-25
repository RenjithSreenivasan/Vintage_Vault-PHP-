<?php 
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php"); 

if(isset($_POST["btn_submit"]))
{
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];
    $gst = $_POST["txt_gst"];
    $district = $_POST["sel_district"];
    $place = $_POST["sel_place"];
    $password = $_POST["txt_password"];
    $repassword = $_POST["txt_repassword"];
    $photo = $_FILES["img_photo"]["name"];
    $temp = $_FILES["img_photo"]["tmp_name"];
    move_uploaded_file($temp, '../Assets/File/User/'.$photo);
    
    if($password == $repassword)
    {
        $insertQuery = "INSERT INTO tbl_auctioneer(organisation_name, organisation_email, oganisation_contact, oganisation_addresss, gst, place_id, oganisation_password, oganisation_photo) 
                        VALUES('".$name."', '".$email."', '".$contact."','".$address."', '".$gst."', '".$place."', '".$password."', '".$photo."')";
        if($conn->query($insertQuery))
        {
            echo '<script>alert("Auctioneer Added Successfully"); window.location="Addauctioneer.php";</script>';
        }
    }
    else
    {
        echo '<script>alert("Passwords do not match");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Add Auctioneer</title>
    
    <!-- Lottie Animation -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Oxanium:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-red: #cc0000;
            --dark-red: #990000;
            --darker-red: #660000;
            --black: #0d0d0d;
            --dark-gray: #1a1a1a;
            --neon-red: #ff3333;
            --neon-pink: #ff0066;
        }
        
        body {
            background-color: var(--black);
            color: #fff;
            font-family: 'Oxanium', sans-serif;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 0, 102, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(255, 51, 51, 0.05) 0%, transparent 20%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .container {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }
        
        /* Header Animation */
        .page-header {
            position: relative;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            text-align: center;
            background: linear-gradient(90deg, rgba(13,13,13,0.8) 0%, rgba(102,0,0,0.5) 50%, rgba(13,13,13,0.8) 100%);
            border-bottom: 2px solid var(--primary-red);
            box-shadow: 0 0 15px rgba(204, 0, 0, 0.3);
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            background: linear-gradient(to right, #fff, var(--neon-red), var(--neon-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 10px rgba(255, 51, 51, 0.3);
            position: relative;
            display: inline-block;
        }
        
        .page-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(to right, transparent, var(--primary-red), transparent);
        }
        
        /* Form Styling */
        .form-container {
            background-color: var(--dark-gray);
            border: 1px solid var(--darker-red);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
        }
        
        .form-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 1rem;
        }
        
        .form-table td {
            padding: 0.5rem;
        }
        
        .form-label {
            color: var(--neon-red);
            font-weight: 600;
            padding-right: 1rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem;
            background-color: rgba(13, 13, 13, 0.7);
            border: 1px solid var(--darker-red);
            border-radius: 4px;
            color: white;
            font-family: 'Oxanium', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--neon-red);
            box-shadow: 0 0 10px rgba(255, 51, 51, 0.5);
        }
        
        textarea.form-input {
            min-height: 100px;
            resize: vertical;
        }
        
        select.form-input {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ff3333'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-input-button {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: var(--dark-red);
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .file-input-button:hover {
            background-color: var(--darker-red);
        }
        
        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit {
            background-color: var(--dark-red);
            color: white;
            box-shadow: 0 0 10px rgba(204, 0, 0, 0.3);
        }
        
        .btn-submit:hover {
            background-color: var(--darker-red);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(204, 0, 0, 0.4);
        }
        
        .btn-cancel {
            background-color: #333;
            color: white;
        }
        
        .btn-cancel:hover {
            background-color: #222;
            transform: translateY(-2px);
        }
        
        .view-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: var(--neon-red);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
            width: 100%;
        }
        
        .view-link:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(255, 51, 51, 0.3);
        }
        
        /* Background Elements */
        .bg-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }
        
        .bg-element {
            position: absolute;
            opacity: 0.1;
        }
        
        .bg-element-1 {
            top: 20%;
            left: 10%;
            width: 200px;
            height: 200px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .page-header h1 {
                font-size: 1.8rem;
            }
            
            .form-table tr {
                display: flex;
                flex-direction: column;
            }
            
            .form-label {
                padding-bottom: 0.5rem;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-elements">
        <div class="bg-element bg-element-1">
            <lottie-player src="https://assets5.lottiefiles.com/packages/lf20_sk5h1kfn.json" background="transparent" speed="0.5" loop autoplay></lottie-player>
        </div>
    </div>
    
    <div class="container">
        <!-- Animated Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-gavel me-2"></i> Add Auctioneer
            </h1>
        </div>

        <div class="form-container">
            <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
                <table class="form-table">
                    <tr>
                        <td class="form-label">Name</td>
                        <td>
                            <input type="text" name="txt_name" id="txt_name" class="form-input" 
                                   placeholder="Enter Name" required
                                   pattern="^[A-Z]+[a-zA-Z ]*$"
                                   title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Email</td>
                        <td>
                            <input type="email" name="txt_email" id="txt_email" class="form-input" 
                                   placeholder="Enter Email" required/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Contact</td>
                        <td>
                            <input type="text" name="txt_contact" id="txt_contact" class="form-input" 
                                   placeholder="Enter Contact Number" required
                                   pattern="[7-9]{1}[0-9]{9}"
                                   title="Phone number with 7-9 and remaining 9 digits with 0-9"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Address</td>
                        <td>
                            <textarea name="txt_address" id="txt_address" class="form-input" 
                                      placeholder="Enter Address" required></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">GST Number</td>
                        <td>
                            <input type="text" name="txt_gst" id="txt_gst" class="form-input" 
                                   placeholder="Enter GST Number" required/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">District</td>
                        <td>
                            <select name="sel_district" id="sel_district" class="form-input" 
                                    onChange="getPlace(this.value)" required>
                                <option value="">--Select District--</option>
                                <?php 
                                $selectDistrict = "SELECT * FROM tbl_district";
                                $data = $conn->query($selectDistrict);
                                while($row = $data->fetch_assoc()) {
                                    echo '<option value="'.$row["district_id"].'">'.$row["district_name"].'</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Place</td>
                        <td>
                            <select name="sel_place" id="sel_place" class="form-input" required>
                                <option value="">--Select Place--</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Photo</td>
                        <td>
                            <div class="file-input-wrapper">
                                <span class="file-input-button"><i class="fas fa-upload"></i> Choose File</span>
                                <input type="file" name="img_photo" id="img_photo" class="file-input" required/>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Password</td>
                        <td>
                            <input type="password" name="txt_password" id="txt_password" class="form-input" 
                                   placeholder="Enter Password" required
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                   title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Re-Password</td>
                        <td>
                            <input type="password" name="txt_repassword" id="txt_repassword" class="form-input" 
                                   placeholder="Re-enter Password" required
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                   title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        </td>
                    </tr>
                </table>
                
                <div class="btn-group">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-submit">
                        <i class="fas fa-save"></i> Submit
                    </button>
                    <button type="button" name="btn_cancel" id="btn_cancel" class="btn btn-cancel" onclick="window.location='Addauctioneer.php'">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
                
                <a href="AuctioneerList.php" class="view-link">
                    <i class="fas fa-list"></i> View Auctioneer List
                </a>
            </form>
        </div>
    </div>

    <!-- Floating Gavel Animation -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_5itoumpj.json" background="transparent" speed="1" style="width: 100px; height: 100px;" loop autoplay></lottie-player>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
    function getPlace(did)
    {
        $.ajax({
            url: "../Assets/Ajaxpages/Ajaxplace.php?did="+did,
            success: function(html){
                $("#sel_place").html(html);
            }
        });
    }
    </script>

    <?php
    include("../Assets/Templates/Admin/footer.php");
    ?>
</body>
</html>