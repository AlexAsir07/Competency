<?php
ini_set('max_execution_time',6000);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d');
$sql ="select * from ".LOGINDETAILS." where stat='A' ";
$query=showDBData($conn,$sql);

for($i=0;$i<count($query);$i++){

if(date_format($query[$i]['add_on'],'Y-m-d')<$date){
			$upsqry="update ".LOGINDETAILS."  set stat = (?) WHERE c_id='".$query[$i]['c_id']."' ";
			$var = array('R');
			$quy1=sqlsrv_query($conn, $upsqry, $var);
			if($quy1){
				//
			
			}else{
				//	echo "error";
			}
			
			
			
			
}

}
echo "updated";

?>