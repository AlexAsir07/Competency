<?php

if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$c_id=$_REQUEST['cId'];
$fname=$_REQUEST['fname'];
$lname=$_REQUEST['lname'];
$rnk=$_REQUEST['rnk'];
$cdc=$_REQUEST['cdc'];


if (str_contains($rnk, '=') || str_contains($rnk, '&') || str_contains($rnk, 'update') || str_contains($rnk, 'delete') ||str_contains($rnk, ' ') || str_contains($rnk, ';')  
|| str_contains($c_id, '=') || str_contains($c_id, '&') || str_contains($c_id, 'update') || str_contains($c_id, 'delete') ||str_contains($c_id, ' ') || str_contains($c_id, ';')
|| str_contains($fname, '=') || str_contains($fname, '&') || str_contains($fname, 'update') || str_contains($fname, 'delete') ||str_contains($fname, ' ') || str_contains($fname, ';')
||str_contains($lname, '=') || str_contains($lname, '&') || str_contains($lname, 'update') || str_contains($lname, 'delete') ||str_contains($lname, ' ') || str_contains($lname, ';')
||str_contains($cdc, '=') || str_contains($cdc, '&') || str_contains($cdc, 'update') || str_contains($cdc, 'delete') ||str_contains($cdc, 'truncate') || str_contains($cdc, ';')
) {
   

	header("Location:index.php");


} else {



if($c_id!='' && $lname !='' && $fname!='' && $rnk!=''){

			$upsqry="update ".CREWDATA."  set crew_name = (?),lastname = (?),Rank=(?),cdc_no=(?) WHERE c_id='".$c_id."' ";
			$var = array($fname,$lname,$rnk,$cdc);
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