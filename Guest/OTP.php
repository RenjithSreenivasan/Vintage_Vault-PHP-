<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Verify OTP - Vintage Vault</title>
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

.otp-card {
  background: white;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 450px;
  padding: 2.5rem;
  text-align: center;
}

.otp-card h2 {
  color: #2c3e50;
  margin-bottom: 1rem;
  font-size: 1.8rem;
  font-weight: 600;
}

.otp-card p.instructions {
  color: #7f8c8d;
  margin-bottom: 1.5rem;
  font-size: 0.95rem;
  line-height: 1.5;
}

.otp-card p.email-note {
  color: #3498db;
  font-weight: 500;
  margin-bottom: 1.5rem;
  font-size: 0.9rem;
}

/* Form styling */
.otp-form {
  margin-top: 1.5rem;
}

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

.otp-input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1.2rem;
  text-align: center;
  letter-spacing: 8px;
  transition: border-color 0.3s;
}

.otp-input:focus {
  border-color: #3498db;
  outline: none;
  box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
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

/* Resend OTP link */
.resend-otp {
  margin-top: 1.5rem;
  font-size: 0.9rem;
  color: #7f8c8d;
}

.resend-otp a {
  color: #3498db;
  text-decoration: none;
}

.resend-otp a:hover {
  text-decoration: underline;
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
  .otp-card {
    padding: 1.5rem;
  }
  
  .otp-input {
    letter-spacing: 5px;
    font-size: 1.1rem;
  }
}
</style>
</head>

<body>
<?php
session_start();
include("header.php");
if(isset($_POST["btnsubmit"]))
{
	if($_SESSION["token"]==$_POST["txtotp"])
	{
		?>
		<script>
		window.location="ResetPassword.php";
		</script>
		<?php
		
	}
	else
	{
		?>
		<script>
		alert("Invalid OTP");
		window.location="OTP.php";
		</script>
		<?php
		
	}
}
?>
<div class="main-container">
  <div class="otp-card">
    <h2>Verify Your Identity</h2>
    <p class="instructions">We've sent a 6-digit verification code to your email address. Please enter it below to continue.</p>
    
    <form id="form1" name="form1" method="post" action="" class="otp-form">
      <div class="form-group">
        <label for="txtotp">Verification Code</label>
        <input type="text" name="txtotp" id="txtotp" class="otp-input" placeholder="Enter 6-digit code" maxlength="6" required="required" autocomplete="off" />
      </div>
      <button type="submit" name="btnsubmit" id="btnsubmit" class="btn">Verify & Continue</button>
    </form>
    
    <div class="resend-otp">
      <p>Didn't receive the code? <a href="RecoveryPassword.php">Resend OTP</a></p>
    </div>
  </div>
</div>
<?php
include("footer.php");
?>
</body>
</html>