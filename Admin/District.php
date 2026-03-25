<?php
include("../Assets/Templates/Admin/header.php");
include("../Assets/Connection/Connection.php");
if (isset($_POST["btn_submit"]))
{
    $district=$_POST["txt_district"];
    $hid=$_POST["txt_hidden"];
    if($hid =="")
    {
        $insertquery="insert into tbl_district(district_name) values('".$district."')";
        if($conn -> query($insertquery))
        {
            echo '<script>alert("District Added"); window.location="District.php";</script>';
        }
    }
    else
    {
        $updateQuery = "update tbl_district set district_name = '".$district."' where district_id = '".$hid."'";
        if($conn -> query($updateQuery))
        {
            echo '<script>alert("District Updated"); window.location="District.php";</script>';
        }
    }
}

if(isset($_GET["did"]))
{
    $deleteQuery = "delete from tbl_district where district_id = '".$_GET["did"]."'";
    if($conn -> query($deleteQuery))
    {
        echo '<script>alert("District Deleted"); window.location="District.php";</script>';
    }
}

$eid="";
$ename="";
if(isset($_GET["eid"]))
{
    $selectdistrict = "select * from tbl_district where district_id = '".$_GET["eid"]."'";
    $districtRow = $conn -> query($selectdistrict);
    if($districtData = $districtRow-> fetch_assoc())
    {
        $eid = $districtData["district_id"];
        $ename= $districtData["district_name"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - District Management</title>
    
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
        
        /* Form Styling */
        .form-container {
            max-width: 600px;
            margin: 0 auto 3rem;
            padding: 2rem;
            background-color: var(--dark-gray);
            border: 1px solid var(--darker-red);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(204, 0, 0, 0.2);
        }
        
        .form-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 1rem;
        }
        
        .form-table td {
            padding: 1rem;
        }
        
        .form-label {
            color: var(--neon-red);
            font-weight: 600;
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
        
        .btn-submit {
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
        
        .btn-cancel {
            padding: 0.75rem 1.5rem;
            background-color: #333;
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
        
        .btn-submit:hover {
            background-color: var(--darker-red);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(204, 0, 0, 0.4);
        }
        
        .btn-cancel:hover {
            background-color: #444;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        }
        
        /* Table Styling */
        .table-red-black {
            width: 80%;
            margin: 0 auto;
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
        
        .action-link {
            color: var(--neon-red);
            text-decoration: none;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }
        
        .action-link:hover {
            color: #fff;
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
        @media (max-width: 992px) {
            .table-red-black {
                width: 95%;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 1rem;
            }
            
            .table-red-black {
                display: block;
                overflow-x: auto;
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
                <i class="fas fa-map-marked-alt me-2"></i> District Management
            </h1>
        </div>

        <form id="form1" name="form1" method="post" action="">
            <div class="form-container">
                <table class="form-table">
                    <tr>
                        <td class="form-label">District Name</td>
                        <td>
                            <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $eid?>"/>
                            <input type="text" name="txt_district" id="txt_district" class="form-input" 
                                   value="<?php echo $ename?>" required
                                   pattern="^[A-Z]+[a-zA-Z ]*$"
                                   title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">
                                <?php echo ($eid == "") ? 'Add District' : 'Update District' ?>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="reset" name="btn_cancel" id="btn_cancel" class="btn-cancel">
                                Cancel
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="table-responsive" style="margin-top: 2rem;">
                <table class="table table-red-black">
                    <thead>
                        <tr>
                            <th>SINO</th>
                            <th>District</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $SelQry = "SELECT * FROM tbl_district";
                        $result = $conn->query($SelQry);
                        $i = 0;
                        while($data = $result->fetch_assoc()) {
                            $i++;
                        ?>
                        <tr>
                            <td><?php echo $i?></td>
                            <td><?php echo $data['district_name']?></td>
                            <td>
                                <a href="District.php?eid=<?php echo $data['district_id']?>" class="action-link">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="District.php?did=<?php echo $data['district_id']?>" class="action-link" onclick="return confirm('Are you sure you want to delete this district?')">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php 
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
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