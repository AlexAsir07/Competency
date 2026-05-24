<?php
error_reporting(0);
include "includes/common.php";

$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

	
if(!empty($_POST['option']))
{
		
		$split_data = explode(':', $_POST['option']);
		$val = $split_data[1];
		$user_id = $split_data[0];
		$newval = $split_data[2];
		
			$vk=$_SESSION['name'];
		
			 $upsqry="update ".VISADETAIL."  set manager_app = (?),asn_by= (?),asn_dt=(?) WHERE id = $user_id";
			 $var = array($val,$vk,$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
				 
		  echo "Assigned";
			
} else {
	echo "Invalid Requests";
}

?>