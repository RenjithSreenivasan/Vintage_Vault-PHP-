<?php
$server= "localhost";
$username= "root";
$password= "";
$db= "db_miniproject";
$conn= mysqli_connect($server,$username,$password,$db);
if(!$conn)
{
	echo "connection error";
}



?>