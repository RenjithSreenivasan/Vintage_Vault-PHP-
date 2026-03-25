<?php  
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - User Management</title>
    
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
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .container-fluid {
            position: relative;
            z-index: 2;
            padding: 20px;
        }
        
        /* Header Animation */
        .page-header {
            position: relative;
            padding: 2rem 0;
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
        
        /* Table Styling */
        .table-red-black {
            width: 100%;
            background-color: var(--dark-gray);
            color: #fff;
            border: 1px solid var(--darker-red);
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .table-red-black thead {
            background: linear-gradient(135deg, var(--black), var(--dark-red));
            color: white;
            text-transform: uppercase;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }
        
        .table-red-black tbody tr {
            transition: all 0.3s ease;
            background-color: rgba(26, 26, 26, 0.7);
        }
        
        .table-red-black tbody tr:nth-child(even) {
            background-color: rgba(13, 13, 13, 0.7);
        }
        
        .table-red-black tbody tr:hover {
            background-color: var(--darker-red) !important;
            transform: translateX(5px);
            box-shadow: 0 0 15px rgba(204, 0, 0, 0.3);
        }
        
        .table-red-black td, .table-red-black th {
            border-color: var(--darker-red);
            vertical-align: middle;
            padding: 1rem;
            text-align: center;
        }
        
        .user-photo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--neon-red);
            box-shadow: 0 0 10px rgba(255, 51, 51, 0.3);
            transition: all 0.3s ease;
        }
        
        .user-photo:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(255, 51, 51, 0.5);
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
            top: 15%;
            left: 10%;
            width: 200px;
            height: 200px;
        }
        
        .bg-element-2 {
            bottom: 15%;
            right: 10%;
            width: 250px;
            height: 250px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .table-red-black {
                display: block;
                overflow-x: auto;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .table-red-black td, .table-red-black th {
                padding: 0.5rem;
                font-size: 0.9rem;
            }
            
            .user-photo {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-elements">
        <div class="bg-element bg-element-1">
            <lottie-player src="https://assets5.lottiefiles.com/packages/lf20_sk5h1kfn.json" background="transparent" speed="1" loop autoplay></lottie-player>
        </div>
        <div class="bg-element bg-element-2">
            <lottie-player src="https://assets5.lottiefiles.com/packages/lf20_5tkzkblw.json" background="transparent" speed="1" loop autoplay></lottie-player>
        </div>
    </div>
    
    <div class="container-fluid">
        <!-- Animated Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-users me-2"></i> User Management
            </h1>
        </div>

        <div class="table-responsive">
            <table class="table table-red-black">
                <thead>
                    <tr>
                        <th>SINO</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>DOB</th>  
                        <th>District</th>
                        <th>Place</th>  
                        <th>Photo</th>  
                        <th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selectquery = "select * from tbl_user s inner join tbl_place p on p.place_id = s.place_id inner join tbl_district d on d.district_id = p.district_id";
                    $result = $conn->query($selectquery);
                    $i = 0;
                    while($data = $result->fetch_assoc()) {
                        $i++;
                    ?> 
                    <tr>
                        <td><?php echo $i?></td>
                        <td><?php echo $data['user_name']?></td>
                        <td><?php echo $data['user_email']?></td>
                        <td><?php echo $data['user_contact']?></td>
                        <td><?php echo $data['user_address']?></td>
                        <td><?php echo $data['user_gender']?></td>
                        <td><?php echo $data['user_dob']?></td>
                        <td><?php echo $data["district_name"]?></td>
                        <td><?php echo $data["place_name"]?></td>
                        <td><img src="../Assets/File/User/<?php echo $data['user_photo']?>" class="user-photo" /></td>
                        <td><?php echo $data['user_password']?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Floating Tags Animation -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_isdnju3k.json" background="transparent" speed="1" style="width: 100px; height: 100px;" loop autoplay></lottie-player>
    </div>

    <?php
    include("../Assets/Templates/Admin/footer.php");
    ?>
</body>
</html>