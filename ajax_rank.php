<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

if($_REQUEST['levelid'] ) {

$selqry3="select * from  ".SHIP." where  stat='A' ";
$query3=showDBData( $conn, $selqry3 );
		echo '<option value="" selected="selected">Select Shiptype</option>';
	for($i=0;$i<count($query3);$i++)
	{
		$id=$query3[$i]['shptyp_id'];
		$data=$query3[$i]['shptyp_name'];
		 echo '<option value="'.$id.'">'.$data.'</option>';
	
	}


}
?>