<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

function get_rank($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 rank from ".RANKMASTER." where id='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['rank'];
}

	 $selqry3="select * from ".CREWVIEW." where crew_id='".$_REQUEST['id']."' ";
	 $query3=showDBData( $conn, $selqry3 );
	 
	 
		 $var=array($query3[0]['crew_name'],$query3[0]['lastname'],$query3[0]['Rank'],$query3[0]['cdc_no'],$query3[0]['indos'],$query3[0]['phone'],$query3[0]['email'],$query3[0]['c_id'],$query3[0]['status'],$query3[0]['vssl_name'],get_rank($query3[0]['Rank']));
		
	 	 echo json_encode($var);
					 
		
				 



?>