<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reset Password - Vintage Vault</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

.reset-card {
  background: white;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 500px;
  padding: 2.5rem;
}

.reset-card h2 {
  color: #2c3e50;
  margin-bottom: 1.5rem;
  font-size: 1.8rem;
  font-weight: 600;
  text-align: center;
}

/* Form styling */
.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #2c3e50;
}

.input-with-icon {
  position: relative;
}

.input-with-icon input {
  width: 100%;
  padding: 12px 15px;
  padding-right: 40px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 1rem;
  transition: border-color 0.3s;
}

.input-with-icon input:focus {
  border-color: #3498db;
  outline: none;
  box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.toggle-password {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  color: #7f8c8d;
}

.error-message {
  color: #e74c3c;
  font-size: 0.85rem;
  margin-top: 0.3rem;
  display: block;
}

/* Password requirements styling */
.password-requirements {
  background-color: #f8f9fa;
  border-radius: 5px;
  padding: 15px;
  margin-top: 10px;
  display: none;
}

.password-requirements p {
  font-size: 0.9rem;
  margin-bottom: 8px;
  color: #6c757d;
}

.requirement {
  display: flex;
  align-items: center;
  margin-bottom: 5px;
  font-size: 0.85rem;
}

.requirement i {
  margin-right: 8px;
  font-size: 0.75rem;
}

.requirement.valid {
  color: #28a745;
}

.requirement.invalid {
  color: #6c757d;
}

/* Button styling */
.btn-reset {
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
  margin-top: 1rem;
}

.btn-reset:hover {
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
  .reset-card {
    padding: 1.5rem;
  }
}
</style>
</head>

<body>
<?php
session_start();
include("../Assets/connection/connection.php");
include("header.php");

if(isset($_POST["btnreset"]))
{
	if($_POST["txtnew"]==$_POST["txtconfirm"])
	{
		$sela="select * from tbl_adminreg where Admin_email='".$_SESSION["femail"]."'";
		$rowa=$conn->query($sela);
		$selo="select * from tbl_auctioneer where organisation_email='".$_SESSION["femail"]."'";
		$rowo=$conn->query($selo);
    $selu="select * from tbl_seller where seller_email='".$_SESSION["femail"]."'";
		$rows=$conn->query($selu);
		$selu="select * from tbl_user where user_email='".$_SESSION["femail"]."'";
		$rowu=$conn->query($selu);
		
		if($dataa=$rowa->fetch_assoc())
		{
			$up="update tbl_adminreg set Admin_password='".$_POST["txtnew"]."' where Admin_email='".$_SESSION["femail"]."'";
			$conn->query($up);
			header("Location:Login.php");
		}
		else if($datao=$rowo->fetch_assoc())
		{
			$up="update tbl_auctioneer set oganisation_password='".$_POST["txtnew"]."' where organisation_email='".$_SESSION["femail"]."'";
			$conn->query($up);
			?>
            <script>
			alert("Reset Successfully");
			window.location="Login.php";
            </script>
            <?php
		}
    else if($datas=$rows->fetch_assoc())
		{
			$up="update tbl_seller set seller_password='".$_POST["txtnew"]."' where seller_email='".$_SESSION["femail"]."'";
			$conn->query($up);
			?>
            <script>
			alert("Reset Successfully");
			window.location="Login.php";
            </script>
            <?php
		}
		else if($datau=$rowu->fetch_assoc())
		{
			$up="update tbl_user set user_password='".$_POST["txtnew"]."' where user_email='".$_SESSION["femail"]."'";
			$conn->query($up);
			?>
            <script>
			alert("Reset Successfully");
			window.location="Login.php";
            </script>
            <?php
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
}
?>
<div class="main-container">
  <div class="reset-card">
    <h2>Reset Your Password</h2>
    <form id="form1" name="form1" method="post" action="">
      <div class="form-group">
        <label for="txtnew">New Password <span class="required">*</span></label>
        <div class="input-with-icon">
          <input type="password" name="txtnew" id="txtnew" placeholder="Enter new password" required/>
          <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        </div>
        <div class="password-requirements" id="message">
          <p>Password must contain:</p>
          <div class="requirement invalid" id="letter">
            <i class="fas fa-check-circle"></i>
            <span>A lowercase letter</span>
          </div>
          <div class="requirement invalid" id="capital">
            <i class="fas fa-check-circle"></i>
            <span>A capital (uppercase) letter</span>
          </div>
          <div class="requirement invalid" id="number">
            <i class="fas fa-check-circle"></i>
            <span>A number</span>
          </div>
          <div class="requirement invalid" id="length">
            <i class="fas fa-check-circle"></i>
            <span>Minimum 8 characters</span>
          </div>
        </div>
      </div>
      
      <div class="form-group">
        <label for="txtconfirm">Confirm Password <span class="required">*</span></label>
        <div class="input-with-icon">
          <input type="password" name="txtconfirm" id="txtconfirm" placeholder="Confirm your password" onkeyup="validateConfirmPassword()" required />
          <span id="scpassword" class="error-message"></span>
        </div>
      </div>
      
      <button type="submit" name="btnreset" id="btnreset" class="btn-reset">Reset Password</button>
    </form>
  </div>
</div>
<?php 
include("Footer.php");
?>
</html>
<script src="../Assests/JQuery/jQuery.js"></script>
<script>
//--------------------------------Password Validation------------------------------------------------------ 

//password validation
var myInput = document.getElementById("txtnew");
var letter = document.getElementById("letter");
var capital = document.getElementById("capital");
var number = document.getElementById("number");
var length = document.getElementById("length");

// When the user clicks on the password field, show the message box
myInput.onfocus = function() {
  document.getElementById("message").style.display = "block";
}

// When the user clicks outside of the password field, hide the message box
myInput.onblur = function() {
  document.getElementById("message").style.display = "none";
}

// When the user starts to type something inside the password field
myInput.onkeyup = function() {
  // Validate lowercase letters
  var lowerCaseLetters = /[a-z]/g;
  if(myInput.value.match(lowerCaseLetters)) {  
    letter.classList.remove("invalid");
    letter.classList.add("valid");
  } else {
    letter.classList.remove("valid");
    letter.classList.add("invalid");
  }
  
  // Validate capital letters
  var upperCaseLetters = /[A-Z]/g;
  if(myInput.value.match(upperCaseLetters)) {  
    capital.classList.remove("invalid");
    capital.classList.add("valid");
  } else {
    capital.classList.remove("valid");
    capital.classList.add("invalid");
  }

  // Validate numbers
  var numbers = /[0-9]/g;
  if(myInput.value.match(numbers)) {  
    number.classList.remove("invalid");
    number.classList.add("valid");
  } else {
    number.classList.remove("valid");
    number.classList.add("invalid");
  }
  
  // Validate length
  if(myInput.value.length >= 8) {
    length.classList.remove("invalid");
    length.classList.add("valid");
  } else {
    length.classList.remove("valid");
    length.classList.add("invalid");
  }
}

//--------------------------------Show Password Eye Icon------------------------------------------------------ 

const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#txtnew');

  togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});


//--------------------------------Confirm Password Validation------------------------------------------------------ 

function validateConfirmPassword() 
{
	var cpassword = document.getElementById("txtconfirm").value;
	var password = document.getElementById("txtnew").value;
	var messageElement = document.getElementById("scpassword");
	
	if(cpassword === password) {
		messageElement.innerHTML = "";
		return true;
	} else {
		messageElement.innerHTML = "Password doesn't match";
		return false;
	}
}
</script>