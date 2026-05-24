<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

  //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];
if($_REQUEST['tid']){

			$upsqry="update ".BASICDETAIL."  set avl = (?),edit_by = (?),edit_on=(?)  WHERE id='".$_REQUEST['tid']."' ";
			$var = array(2,$name,$date);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1) {

					echo "Updated";

			}else{
				
					echo "Not Updated";
			}



}
?>