<?php


error_reporting(0);
include "includes/common.php";
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$conn=estDBConnForcontinentalwhoswho();

$c_id==str_replace("'","",$_REQUEST['cId']);
$rnk=str_replace("'","",$_REQUEST['rnk']);


$fname=$_REQUEST['fname'];
$lname=$_REQUEST['lname'];


if (str_contains($rnk, '=') || str_contains($rnk, '&') || str_contains($rnk, ' ') || str_contains($rnk, 'delete') ||str_contains($rnk, 'truncate') || str_contains($rnk, ';') 
|| str_contains($c_id, '=') || str_contains($c_id, '&') || str_contains($c_id, ' ') || str_contains($c_id, 'delete') ||str_contains($c_id, 'truncate') || str_contains($c_id, ';') ) {
   

	header("Location:index.php");


} else {

if($c_id!='' && $rnk !=''){

			$upsqry="update ".ADMIN."  set password=(?) WHERE c_id='".$c_id."' ";
			$var = array($rnk);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1) {
			
				echo "Yes";
			
			}else{
			
				echo "No";
			
			}


}else{
		header("Location:index.php");

}

}

?>