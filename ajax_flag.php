<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();



	 $selQry5="select * from ".FLAG." where stat='A' and id='" .$_REQUEST["id"]."'";
	 $query5=showDBData( $conn, $selQry5 );
	 
	 
		 $var=array($query5[0]['currency'],$query5[0]['vendor_code']);
		
	 	 echo json_encode($var);
					 
		
				 



?>