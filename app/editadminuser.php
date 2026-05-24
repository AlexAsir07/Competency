<?php


error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$c_id=$_REQUEST['cId'];
$fname=$_REQUEST['fname'];
$lname=$_REQUEST['lname'];
$rnk=$_REQUEST['rnk'];



			$upsqry="update ".LOGINDETAILS."  set Fullname = (?),password=(?) WHERE id='".$c_id."' ";
			$var = array($fname,$rnk);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1) {
			
				echo "Yes";
			
			}else{
			
				echo "No";
			
			}






?>