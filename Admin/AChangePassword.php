<?php
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_change"]))
{
    $old = $_POST["txt_oldpassword"];
    $new = $_POST["txt_newpassword"];
    $repass = $_POST["txt_repassword"];
    
    $selquery = "SELECT seller_password FROM tbl_seller WHERE seller_id = '".$_SESSION["sid"]."'";
    $res = $conn->query($selquery);
    $data = $res->fetch_assoc();
    
    if($old == $data["seller_password"])
    {
        if($new == $repass)
        {    
            $updateQuery = "UPDATE tbl_seller SET seller_password = '".$new."' WHERE seller_id = '".$_SESSION["sid"]."'";
            if($conn->query($updateQuery))
            {
                echo '<script>alert("Password Changed"); window.location="SellerProfile.php";</script>';
            }
        }
        else
        {
            echo '<script>alert("New passwords do not match"); window.location="SellerProfile.php";</script>';
        }
    }
    else
    {
        echo '<script>alert("Incorrect current password"); window.location="SellerProfile.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Change Password</title>
    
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
            display: flex;
            flex-direction: column;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .container {
            position: relative;
            z-index: 2;
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            flex: 1;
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
            font-size: 2rem;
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
        .password-form {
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
            font-weight: bold;
            color: var(--neon-red);
            padding-right: 1rem;
            white-space: nowrap;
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
        
        /* Button Styling */
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--dark-red), var(--darker-red));
            color: white;
            box-shadow: 0 0 10px rgba(204, 0, 0, 0.3);
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, var(--darker-red), #550000);
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(204, 0, 0, 0.5);
        }
        
        .btn-cancel {
            background: linear-gradient(135deg, #333, #222);
            color: white;
        }
        
        .btn-cancel:hover {
            background: linear-gradient(135deg, #222, #111);
            transform: translateY(-2px);
        }
        
        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            background-color: var(--black);
            border-radius: 2px;
            overflow: hidden;
        }
        
        .strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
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
            width: 150px;
            height: 150px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
                max-width: 95%;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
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
                <i class="fas fa-key me-2"></i> Change Password
            </h1>
        </div>

        <form id="form1" name="form1" method="post" action="" class="password-form">
            <table class="form-table">
                <tr>
                    <td class="form-label">Current Password</td>
                    <td>
                        <input type="password" name="txt_oldpassword" id="txt_oldpassword" class="form-input" 
                               required placeholder="Enter current password" 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                    </td>
                </tr>
                <tr>
                    <td class="form-label">New Password</td>
                    <td>
                        <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-input" 
                               required placeholder="Enter new password" 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                        <div class="password-strength">
                            <div class="strength-bar" id="strength-bar"></div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="form-label">Confirm Password</td>
                    <td>
                        <input type="password" name="txt_repassword" id="txt_repassword" class="form-input" 
                               required placeholder="Re-enter new password" 
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
                    </td>
                </tr>
            </table>
            
            <div class="btn-group">
                <input type="submit" name="btn_change" id="btn_change" value="Change Password" class="btn btn-submit"/>
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" class="btn btn-cancel" onclick="window.location='AChangePassword.php'"/>
            </div>
        </form>
    </div>

    <!-- Floating Lock Animation -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <lottie-player src="https://assets1.lottiefiles.com/packages/lf20_esgqvs1g.json" background="transparent" speed="1" style="width: 80px; height: 80px;" loop autoplay></lottie-player>
    </div>

    <script>
        // Password strength indicator
        document.getElementById('txt_newpassword').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strength-bar');
            let strength = 0;
            
            // Check for length
            if (password.length > 7) strength += 1;
            
            // Check for uppercase letters
            if (password.match(/[A-Z]/)) strength += 1;
            
            // Check for numbers
            if (password.match(/[0-9]/)) strength += 1;
            
            // Check for special characters
            if (password.match(/[^A-Za-z0-9]/)) strength += 1;
            
            // Update strength bar
            const width = strength * 25;
            strengthBar.style.width = width + '%';
            
            // Update color based on strength
            if (strength < 2) {
                strengthBar.style.backgroundColor = '#ff3333'; // Red
            } else if (strength < 4) {
                strengthBar.style.backgroundColor = '#ffcc00'; // Yellow
            } else {
                strengthBar.style.backgroundColor = '#00cc66'; // Green
            }
        });
    </script>

    <?php
    include("../Assets/Templates/Admin/footer.php");
    ?>
</body>
</html>