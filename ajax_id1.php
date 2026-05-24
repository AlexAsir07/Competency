<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


	 
	  $Date = showDate($_REQUEST['id']);
 $result= date('d/m/Y', strtotime($Date. ' + 90 days'));
	
	 $var=array($result);
	 
		
		
	 	 echo json_encode($var);
					 
		
				 



?>