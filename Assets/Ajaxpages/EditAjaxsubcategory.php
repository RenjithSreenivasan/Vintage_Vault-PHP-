<?php
include("../Connection/Connection.php");

echo '<option value="">--SubCategory--</option>';

$sel = "SELECT * FROM tbl_subcategory WHERE category_id='" . $_GET["did"] . "'";
$re = $conn->query($sel);
while($row = $re->fetch_assoc()) {
    echo "<option value='".$row["subcategory_id"]."'>".$row["subcategory_name"]."</option>";
}
?>