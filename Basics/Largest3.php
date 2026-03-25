<?php
$largest="";
if(isset($_POST['btn_submit']))
{
   $num1=$_POST['txt_number1'];
   $num2=$_POST['txt_number2'];
   $num3=$_POST['txt_number3'];
   if($num1>$num2)
   {
	   if($num1>$num3)
	   {
		  $largest=$num1;
	   }
	   else
	   {
		   $largest=$num3;
	   }
	   
   }
   else
   {
	   $largest=$num2;
   }
}




?>





<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Num1</td>
      <td><label for="txt_number1"></label>
      <input type="text" name="txt_number1" id="txt_number1" /></td>
    </tr>
    <tr>
      <td>Num2</td>
      <td><label for="txt.number2"></label>
      <input type="text" name="txt.number2" id="txt.number2" /></td>
    </tr>
    <tr>
      <td>Num3</td>
      <td><label for="txt.number3"></label>
      <input type="text" name="txt.number3" id="txt.number3" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>Largest</td>
      <td><?php echo $largest ?></td>
    </tr>
  </table>
</form>
</body>
</html>