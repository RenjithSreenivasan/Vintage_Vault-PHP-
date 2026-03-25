<?php 

include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn_login"]))
{
    $selUser="select * from tbl_user where user_email='".$_POST["txt_email"]."' and user_password='".$_POST["txt_password"]."'";
    $result_1=$conn->query($selUser);
    
    $selAdmin="select * from tbl_adminreg where Admin_email='".$_POST["txt_email"]."' and Admin_password='".$_POST["txt_password"]."'";
    $result_2=$conn->query($selAdmin);
    
    $selseller="select * from tbl_seller where seller_email='".$_POST["txt_email"]."' and seller_password='".$_POST["txt_password"]."'";
    $result_3=$conn->query($selseller);
    
    $selseller="select * from tbl_auctioneer where organisation_email='".$_POST["txt_email"]."' and oganisation_password='".$_POST["txt_password"]."'";
    $result_4=$conn->query($selseller);
    
    if($dataUser=$result_1->fetch_assoc())
    {
        $_SESSION["uid"]=$dataUser["user_id"];
        $_SESSION["uname"]=$dataUser["user_name"];
        header("Location:../User/HomePage.php");
    }
    else if($dataAdmin=$result_2->fetch_assoc())
    {
        $_SESSION["aid"]=$dataAdmin["Admin_id"];
        $_SESSION["aname"]=$dataAdmin["Admin_name"];
        header("Location:../Admin/AdminHomepage.php");
    }
    else if($dataSeller=$result_3->fetch_assoc())
    {   
        $_SESSION["sid"]=$dataSeller["seller_id"];
        $_SESSION["sname"]=$dataSeller["seller_name"];
        $status=$dataSeller["seller_status"];
        if($status == 1)
        {
        header("Location:../Seller/SellerHomepage.php");
        }
        else
        {
            ?>
        <script>
        alert("Please wait for the Admin to Verify Your Accound");
        </script>
        <?php
        }
    }
    else if($dataSeller=$result_4->fetch_assoc())
    {
        $_SESSION["auid"]=$dataSeller["organisation_id"];
        $_SESSION["auname"]=$dataSeller["organisation_name"];
        header("Location:../Auctioneer/AuctioneerHomepage.php");
    }
    else
    {
        ?>
        <script>
        alert("Inavlid Details");
        </script>
        <?php
    }
}
    


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Playfair+Display:wght@400;700&display=swap');

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Playfair Display', 'Georgia', serif;
            color: #e8dccb; /* Light beige for text */
            /* New background image style */
            background-image: url('../Assets/Templates/Main/img/1920x1080/01.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(45, 27, 24, 0.7); /* Increased transparency for better readability over the image */
            border-radius: 12px;
            /* Border and shadow adjusted for the new theme */
            border: 1px solid rgba(232, 220, 203, 0.2);
            padding: 40px 32px 32px 32px;
            width: 350px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3), inset 0 0 10px rgba(232, 220, 203, 0.05);
            backdrop-filter: blur(10px); /* Add a frosted glass effect */
            
        }

        .login-card h1 {
            color: #f5e8d9; /* Lighter beige for the heading */
            margin-bottom: 24px;
            font-size: 2.8em;
            letter-spacing: 3px;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
        }

        .login-card label {
            display: block;
            text-align: left;
            color: #e8dccb;
            margin-bottom: 6px;
            font-size: 1.1em;
            font-family: 'Playfair Display', serif;
        }

        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            background: rgba(232, 220, 203, 0.1); /* Semi-transparent input fields */
            border: 1px solid rgba(232, 220, 203, 0.3);
            border-radius: 6px;
            color: #f5e8d9;
            font-size: 1em;
            font-family: 'Playfair Display', serif;
            box-sizing: border-box;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .login-card input[type="email"]:focus,
        .login-card input[type="password"]:focus {
            outline: none;
            border-color: #b06f52; /* Rusty orange focus color */
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1), 0 0 8px #b06f5244;
        }

        .input-group {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #b06f52; /* Rusty orange */
            font-size: 1.2em;
            cursor: pointer;
            outline: none;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        .toggle-password:hover {
            opacity: 1;
        }

        .login-card input[type="submit"] {
            width: 100%;
            padding: 14px;
            /* Rusty gradient for the button */
            background: linear-gradient(45deg, #b06f52, #8a533c);
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            font-family: 'Playfair Display', serif;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
        }
        .login-card input[type="submit"]:hover {
            background: linear-gradient(45deg, #8a533c, #b06f52);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }
        /* 'Pressed' effect for the button */
        .login-card input[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .login-card .register-links {
            margin-top: 18px;
            font-size: 0.95em;
            font-family: 'Playfair Display', serif;
            color: #e8dccb;
        }

        .login-card .register-links a {
            color: #b06f52; /* Lighter rusty orange for links */
            text-decoration: none;
            margin: 0 8px;
            font-weight: bold;
            transition: color 0.2s;
        }

        .login-card .register-links a:hover {
            color: #8a533c;
            text-decoration: underline;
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
    <form class="login-card" method="post" action="">
       <div class="home-link">
          <a href="../index.php">&#8592; Home</a>
        </div>
        <h1>Login</h1>
        <label for="txt_email">Email</label>
        <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required />
        <label for="txt_password">Password</label>
        <div class="input-group">
            <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required />
            <button type="button" class="toggle-password">
                &#128065;
            </button>
        </div>
        <input type="submit" name="btn_login" id="btn_login" value="Login" />
        <div class="register-links">
            <a href="seller_registraction.php">New Seller</a> /
            <a href="User_registraction.php">New User</a> /
            <a href="RecoveryPassword.php">Forgotten Password</a>
        </div>
    </form>
    <script>
       
    </script>
</body>
</html>