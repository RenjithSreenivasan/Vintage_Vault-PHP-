<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST["btn_submit"]))
{
	$type=$_POST["txt_type"];
	$hid=$_POST["txt_hidden"];
	if($hid =="")
	{
	$insertqyery = "insert into tbl_type(type_name) values('".$type."')";
	if($conn -> query($insertqyery))
	{
			?>
        <script>
		alert("Inserted");
		window.location="Type.php";
		</script>
        <?php
	}
	}else
	{
		$updateQuery = "update tbl_type set type_name = '".$type."' where type_id = '".$hid."'";
		if($conn -> query($updateQuery))
		{
			?>
<script>
		alert("updated");
		window.location="Type.php";
		</script>
<?php
	}
	}
	}
?>
<?php 
if(isset($_GET["did"]))
{
	
	$deletequery= "delete from tbl_type where type_id ='".$_GET["did"]."'";
	if($conn -> query($deletequery))
	{
		?>
		<script>
		alert("Deleted");
		window.location="Type.php";
        </script>
		<?php
	}
}

?>

<?php 
$eid="";
$ename="";
if(isset($_GET["eid"]))
{
	$selecttype = "select * from tbl_type where type_id = '".$_GET["eid"]."'";
	$typeRow = $conn -> query($selecttype);
	if($typeData = $typeRow-> fetch_assoc())
	{
		$eid = $typeData["type_id"];
		$ename= $typeData["type_name"];
	}
	
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Type</title>
</head>

<body>
<h1 align="center">Type</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Type</td>
      <td><label for="txt_type"></label>
       <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $eid?>"/>
      <input type="text" name="txt_type" id="txt_type" value="<?php echo $ename?>" required="required" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
      </div></td>
    </tr>
  </table>
  <table width="200" border="1" align="center">
    <tr>
      <td>ID</td>
      <td>Type</td>
      <td>Action</td>

    </tr>
    <?php 
	$selquery= "select * from tbl_type";
	$result=$conn -> query($selquery);
	$i=0;
	while($data = $result -> fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data["type_name"]?></td>
      <td><a href="Type.php?did= <?php echo $data["type_id"]?>">Delete</a><br />
      <a href="Type.php?eid= <?php echo $data["type_id"]?>">Edit</a></td>
 
    </tr>
    <?php }?>
  </table>
</form>
</body>
</html>