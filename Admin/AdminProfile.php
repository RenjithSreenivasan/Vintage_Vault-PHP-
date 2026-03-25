<?php 
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Admin Profile</title>
    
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
            max-width: 800px;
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
        
        /* Profile Card Styling */
        .profile-card {
            background-color: var(--dark-gray);
            border: 1px solid var(--darker-red);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .profile-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .profile-table tr {
            border-bottom: 1px solid var(--darker-red);
        }
        
        .profile-table tr:last-child {
            border-bottom: none;
        }
        
        .profile-table td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .profile-label {
            font-weight: bold;
            color: var(--neon-red);
            width: 30%;
        }
        
        .profile-value {
            color: #fff;
        }
        
        /* Action Links */
        .action-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .action-link {
            color: var(--neon-red);
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .action-link:hover {
            color: #fff;
            transform: translateY(-2px);
            text-shadow: 0 0 10px rgba(255, 51, 51, 0.5);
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
                max-width: 95%;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .profile-table td {
                display: block;
                width: 100%;
                box-sizing: border-box;
            }
            
            .profile-label {
                width: 100%;
                padding-bottom: 0.5rem;
            }
            
            .action-links {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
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
                <i class="fas fa-user-cog me-2"></i> Admin Profile
            </h1>
        </div>

        <form id="form1" name="form1" method="post" action="">
            <div class="profile-card">
                <?php
                $selectquery = "SELECT * FROM tbl_adminreg WHERE Admin_id = '".$_SESSION["aid"]."'";
                $row = $conn->query($selectquery);
                if($data = $row->fetch_assoc()) {
                ?>
                <table class="profile-table">
                    <tr>
                        <td class="profile-label">Name</td>
                        <td class="profile-value"><?php echo $data["Admin_name"];?></td>
                    </tr>
                    <tr>
                        <td class="profile-label">Email</td>
                        <td class="profile-value"><?php echo $data["Admin_email"];?></td>
                    </tr>
                    <tr>
                        <td class="profile-label">Contact</td>
                        <td class="profile-value"><?php echo $data["Admin_contact"];?></td>
                    </tr>
                </table>
                
                <div class="action-links">
                    <a href="AEditProfile.php" class="action-link">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                    <a href="AChangePassword.php" class="action-link">
                        <i class="fas fa-key"></i> Change Password
                    </a>
                </div>
                <?php } ?>
            </div>
        </form>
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