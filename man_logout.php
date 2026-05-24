<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
	//update the values
	 $dt = new DateTime();
	 $date= $dt->format('Y-m-d H:i:s');
	 	if($_REQUEST["id"]!=''){
			 $upsqry="update ".HISTORY."  set log_out = (?) WHERE c_id = '".$_REQUEST["id"]."' and  log_out is null ";
			 $var = array($date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
			 {
				die('Error: ' . sqlsrv_errors());
			 }
			 else{
			 
			 	//echo"done";
			
			 
			 $upsqry1="update ".LOGINDETAILS."  set stat = (?) WHERE  c_id='".$_REQUEST['id']."'";
			 $var1 = array('A');
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
				if (!sqlsrv_query($conn, $upsqry1, $var1) )
				 {
					die('Error: ' . sqlsrv_errors());
				 }
				 else{
				 
					echo"Password Reset Successfully";
					
				}
			}
		}
				 

?>