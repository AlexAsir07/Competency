<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
if(!empty($_POST['option']))
{
		$split_data = explode(':', $_POST['option']);
		$val = $split_data[1];
		$user_id = $split_data[0];
		$admin=$_SESSION['name'];
			 $upsqry="update ".CREWDETAILS."  set result = (?),add_by= (?),add_date=(?) WHERE c_id = $user_id";
			 $var = array($val,$admin,$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET result =$val,add_by=$admin,add_date=$date WHERE c_id = $user_id") or mysql_error(); 
			     if (!sqlsrv_query($conn, $upsqry, $var) )           {      die('Error: ' . sqlsrv_errors());           }
			echo "Updated";
} else {
	echo "Invalid Requests";
}

?>