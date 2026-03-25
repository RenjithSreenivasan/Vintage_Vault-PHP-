<?php
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");
?>
<?php
if(isset($_GET["aid"]))
{
$updateQuery = "update tbl_seller set seller_status = 1 where seller_id = '".$_GET["aid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Acceped");
		window.location="SellerVerification.php";
		</script>
        <?php
			
		}
}
?>
<?php
if(isset($_GET["rid"]))
{
$updateQuery = "update tbl_seller set seller_status = 2 where seller_id = '".$_GET["rid"]."'";
		if($conn -> query($updateQuery))
		{
			?>
        <script>
		alert("Rejected");
		window.location="SellerVerification.php";
		</script>
        <?php
			
		}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Verification</title>
    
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
        }
        
        /* Header Animation */
        .page-header {
            position: relative;
            padding: 2rem 0;
            margin-bottom: 3rem;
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
            background-color: var(--dark-gray);
            color: #fff;
            border: 1px solid var(--darker-red);
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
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
        
        .table-red-black tbody tr:nth-child(odd) {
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
        }
        
        /* Buttons */
        .btn-red {
            background: linear-gradient(135deg, var(--dark-red), var(--darker-red));
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 0 10px rgba(204, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-red:hover {
            background: linear-gradient(135deg, var(--darker-red), #550000);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(204, 0, 0, 0.5);
        }
        
        .btn-red::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom right, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.5s ease;
            opacity: 0;
        }
        
        .btn-red:hover::before {
            opacity: 1;
            animation: shine 1.5s infinite;
        }
        
        .btn-green {
            background: linear-gradient(135deg, #00802b, #006622);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 0 10px rgba(0, 179, 60, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-green:hover {
            background: linear-gradient(135deg, #006622, #004d1a);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(0, 179, 60, 0.5);
        }
        
        .btn-green::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom right, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.5s ease;
            opacity: 0;
        }
        
        .btn-green:hover::before {
            opacity: 1;
            animation: shine 1.5s infinite;
        }
        
        @keyframes shine {
            0% { left: -50%; top: -50%; }
            100% { left: 150%; top: 150%; }
        }
        
        /* Image Styling */
        .seller-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid var(--primary-red);
            box-shadow: 0 0 10px rgba(204, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .seller-img:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(204, 0, 0, 0.5);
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
            top: 10%;
            left: 5%;
            width: 200px;
            height: 200px;
        }
        
        .bg-element-2 {
            bottom: 15%;
            right: 8%;
            width: 250px;
            height: 250px;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .status-pending {
            background-color: #ffcc00;
            color: #000;
        }
        
        .status-accepted {
            background-color: #00b33c;
            color: #fff;
        }
        
        .status-rejected {
            background-color: #cc0000;
            color: #fff;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .table-responsive {
                overflow-x: auto;
            }
            
            .page-header h1 {
                font-size: 2rem;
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
    
    <div class="container-fluid pt-4 px-4">
        <!-- Animated Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-user-shield me-2"></i> Seller Verification
            </h1>
            <p class="text-muted mt-2">Manage new seller</p>
        </div>

        <div class="table-responsive">
            <table class="table table-red-black table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>SINO</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Aadhaar</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>District</th>
                        <th>Place</th>
                        <th>Photo</th>
                       
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selectquery = "SELECT * FROM tbl_seller s 
                                    INNER JOIN tbl_place p ON p.place_id = s.place_id  
                                    INNER JOIN tbl_district d ON d.district_id = p.district_id";
                    $result = $conn->query($selectquery);
                    $i = 0;
                    while ($data = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['seller_name'] ?></td>
                            <td><?php echo $data['seller_email'] ?></td>
                            <td><?php echo $data['seller_contact'] ?></td>
                            <td><?php echo $data['seller_aadhaar'] ?></td>
                            <td><?php echo $data['seller_address'] ?></td>
                            <td><?php echo $data['seller_gender'] ?></td>
                            <td><?php echo $data['seller_dob'] ?></td>
                            <td><?php echo $data["district_name"] ?></td>
                            <td><?php echo $data["place_name"] ?></td>
                            <td>
                                <img src="../Assets/File/User/<?php echo $data['seller_photo'] ?>" class="seller-img" />
                            </td>
                           
                            <td>
                                <a href="sellerVerification.php?aid=<?php echo $data["seller_id"] ?>" class="btn btn-green btn-sm mb-1">
                                    <i class="fas fa-check-circle me-1"></i> Accept
                                </a>
                                <a href="sellerVerification.php?rid=<?php echo $data["seller_id"] ?>" class="btn btn-red btn-sm" onclick="return confirm('Are you sure you want to reject this seller?')">
                                    <i class="fas fa-times-circle me-1"></i> Reject
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FloatingController -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_0fhjvt0r.json" background="transparent" speed="1" style="width: 100px; height: 100px;" loop autoplay></lottie-player>
    </div>

    <?php
    include("../Assets/Templates/Admin/footer.php");
    ?>
</body>
</html>