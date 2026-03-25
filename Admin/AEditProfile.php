<?php 
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_update"]))
{
    $updateQuery = "UPDATE tbl_adminreg SET Admin_name = '".$_POST["txt_name"]."', Admin_email = '".$_POST["txt_email"]."', Admin_contact = '".$_POST["txt_contact"]."' WHERE Admin_id = '".$_SESSION["aid"]."'";
    if($conn->query($updateQuery))
    {
        echo '<script>alert("Profile Updated"); window.location="AdminProfile.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Edit Profile</title>
    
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
            max-width: 600px;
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
        .profile-form {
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
            padding: 0.75rem;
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
        
        .btn-update {
            padding: 0.75rem 1.5rem;
            background-color: var(--dark-red);
            color: white;
            border: none;
            border-radius: 4px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-update:hover {
            background-color: var(--darker-red);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(204, 0, 0, 0.4);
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
                font-size: 1.5rem;
            }
            
            .form-table tr {
                display: flex;
                flex-direction: column;
            }
            
            .form-label {
                padding-bottom: 0.5rem;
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
                <i class="fas fa-user-edit me-2"></i> Edit Profile
            </h1>
        </div>

        <div class="profile-form">
            <form id="form1" name="form1" method="post" action="">
                <?php
                $selectquery = "SELECT * FROM tbl_adminreg WHERE Admin_id = '".$_SESSION["aid"]."'";
                $row = $conn->query($selectquery);
                if($data = $row->fetch_assoc()) {
                ?>
                <table class="form-table">
                    <tr>
                        <td class="form-label">Name</td>
                        <td>
                            <input type="text" name="txt_name" id="txt_name" class="form-input" 
                                   value="<?php echo $data["Admin_name"];?>" required
                                   pattern="^[A-Z]+[a-zA-Z ]*$"
                                   title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Email</td>
                        <td>
                            <input type="email" name="txt_email" id="txt_email" class="form-input" 
                                   value="<?php echo $data["Admin_email"];?>" required/>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Contact</td>
                        <td>
                            <input type="text" name="txt_contact" id="txt_contact" class="form-input" 
                                   value="<?php echo $data["Admin_contact"];?>" required
                                   pattern="[7-9]{1}[0-9]{9}"
                                   title="Phone number with 7-9 and remaining 9 digits with 0-9"/>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="submit" name="btn_update" id="btn_update" class="btn-update">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </td>
                    </tr>
                </table>
                <?php } ?>
            </form>
        </div>
    </div>

    <!-- Floating Admin Shield Animation -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_yo4yjvjk.json" background="transparent" speed="1" style="width: 100px; height: 100px;" loop autoplay></lottie-player>
    </div>

    <?php
    include("../Assets/Templates/Admin/footer.php");
    ?>
</body>
</html>