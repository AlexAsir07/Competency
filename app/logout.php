<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
			//update the values
			 $dt = new DateTime();
			 $date= $dt->format('Y-m-d H:i:s');
			 $upsqry="update ".HISTORY."  set log_out = (?) WHERE c_id = '".$_SESSION["SESS_ADM_ID"]."' and log_out is null ";
			 $var = array($date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }

session_destroy();
header("Location:index.php");
?>