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
		if($val!=0){
			$vk=$_SESSION['name'];
		}else{
			$vk="";
		}
			 $upsqry="update ".INTERVIEWPLANNER."  set tm_slt = (?),t_add_by= (?),t_add_on=(?) WHERE id = $user_id";
			 $var = array($val,$vk,$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
				 
			echo "Updated";
} else {
	echo "Invalid Requests";
}

?>