<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

			$upsqry="update ".NMWTEMP."  set ans_id = (?) WHERE qus_id='".$_REQUEST["qus_id"]."' and  c_id='".$_REQUEST["c_id"]."'  ";
			$var = array($_REQUEST["ans_id"]);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1){
			
			echo "done";
			
			}else{
			
			echo "notdone";
			
			}
			

?>