
<?php
include("../Connection/Connection.php");

?>



<?php

$sel="select * from tbl_product p  inner join tbl_seller s on p.seller_id=s.seller_id where p.product_id='".$_GET["did"]."'";
$re=$conn->query($sel);
		while($row=$re->fetch_assoc())
		{
			?>
            <input type="hidden" name="sel_seller2" value="<?php echo $row["seller_id"];?>" /><?php echo $row["seller_name"];?>
            <?php
		}
	



?>