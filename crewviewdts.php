<?php
ini_set('max_execution_time',6000);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();


			$upsqry="update a set a.cdc_no=b.cdc_no,a.crew_id=b.crew_id,a.crew_name=b.crew_name,a.lastname=b.lastname from ".CREWDETAILS." a inner join ".CREWVIEW."  b on a.c_id=b.c_id
";
			$quy1=updateDBData($conn, $upsqry);
			if($quy1){
			$upsqry1="update a set a.password=b.cdc_no,a.username=b.crew_name  from ".LOGINDETAILS." a inner join ".CREWVIEW."  b on a.c_id=b.c_id
";
			$quy2=updateDBData($conn, $upsqry1);
			if($quy2){
				echo "updated";
				
			}
			
			}else{
					echo "error";
			}

?>