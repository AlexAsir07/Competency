<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

			$upsqry="update ".OAPTEMP."  set ans_id = (?) WHERE qus_id='".$_REQUEST["qus_id"]."' and  c_id='".$_REQUEST["c_id"]."'  ";
			$var = array($_REQUEST["ans_id"]);
			//print_r($var);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1){
			
				$selQry5="select (AVG(ans_id)*10) as aver from ".OAPTEMP." where ans_id is not null and c_id='".$_REQUEST["c_id"]."' ";
				$query5=showDBData( $conn, $selQry5 );
				
				echo $query5[0]['aver'];
			
			}else{
			
			echo "notdone";
			
			}
			

?>