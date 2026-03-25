<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recover Your Account - Vintage Vault</title>
<style>
/* Modern CSS Reset and Base Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f5f5f5;
  color: #333;
  line-height: 1.6;
}

.required {
  color: #e74c3c;
}

/* Header styles */
header {
  background-color: #2c3e50;
  color: white;
  padding: 1rem 0;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Main content styling */
.main-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  padding: 2rem;
}

.recovery-card {
  background: white;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 450px;
  padding: 2.5rem;
  text-align: center;
}

.recovery-card h2 {
  color: #2c3e50;
  margin-bottom: 1.5rem;
  font-size: 1.8rem;
  font-weight: 600;
}

.recovery-card p.instructions {
  color: #7f8c8d;
  margin-bottom: 1.5rem;
  font-size: 0.95rem;
}

/* Form styling */
.form-group {
  margin-bottom: 1.5rem;
  text-align: left;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #2c3e50;
}

.form-group input[type="text"] {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1rem;
  transition: border-color 0.3s;
}

.form-group input[type="text"]:focus {
  border-color: #3498db;
  outline: none;
  box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.error-message {
  color: #e74c3c;
  font-size: 0.85rem;
  margin-top: 0.3rem;
  display: block;
}

/* Button styling */
.btn {
  background-color: #3498db;
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: background-color 0.3s;
  width: 100%;
}

.btn:hover {
  background-color: #2980b9;
}

/* Footer styling */
footer {
  background-color: #ecf0f1;
  padding: 1.5rem 0;
  text-align: center;
  color: #7f8c8d;
  margin-top: 2rem;
}

/* Responsive adjustments */
@media (max-width: 576px) {
  .recovery-card {
    padding: 1.5rem;
  }
}
</style>
</head>

<body>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require'phpMail/src/Exception.php';
require 'phpMail/src/PHPMailer.php';
require 'phpMail/src/SMTP.php';

session_start();
include("../Assets/connection/connection.php");
include("header.php");

if(isset($_POST["btnotp"]))
{
$email=$_POST["txtemail"];
$email=test_input($email);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
	{
	?>
    <script>
    alert("Invalid email");
	window.location="RecoveryPassword.php";
	</script>
    <?php
    }	
else
{	
	
	$_SESSION["femail"]=$_POST["txtemail"];
	$ran=rand(100000,999999);
		$_SESSION["token"]=$ran;


    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'vintagevault454@gmail.com'; // Your gmail
		$mail->Password = 'oxzo irlm vzkc ccxw'; // Your gmail app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;
  
    $mail->setFrom('vintagevault454@gmail.com'); // Your gmail
  
    $mail->addAddress($_POST["txtemail"]);
  
    $mail->isHTML(true);
  
    $mail->Subject = "Recover Password";
    $mail->Body = "Hello"." , "."Your OTP for New Password is"." ".$_SESSION["token"]."";
  if($mail->send())
  {

		?>
		<script>
	 window.location="OTP.php";
		
		</script>
        <?php
	
  }
  else
  {
		?>
		<script>
		    alert("Failed");
		
		</script>
        <?php
	
  }

}
  	}
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>
<div class="main-container">
  <div class="recovery-card">
    <h2>Account Recovery</h2>
    <p class="instructions">Enter your email address and we'll send you an OTP to reset your password.</p>
    <form id="form1" name="form1" method="post" action="">
      <div class="form-group">
        <label for="txtemail">Email Address <span class="required">*</span></label>
        <input type="text" name="txtemail" id="txtemail" placeholder="Enter your email" onfocusout="validateEmail(this)" required="required" autocomplete="off" />
        <span id="email" class="error-message"></span>
      </div>
      <button type="submit" name="btnotp" id="btnotp" class="btn">Send OTP</button>
    </form>
  </div>
</div>
<?php 
include("footer.php");
?>
</body>
</html>
<script src="../Assests/JQuery/jQuery.js"></script>
<script src="Validation.js"></script>