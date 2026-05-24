<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$date1=date('Y-m-d');
function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}

if($_REQUEST['tr_id']){

$selqry3="select * from  ".TRAININGCALENDARMAN." where  course_id='".$_REQUEST['tr_id']."' and stat='A'  and start_date >='$date1' order by start_date asc ";
$query3=showDBData( $conn, $selqry3 );
	if($query3[0]['id']!=''){
		echo '<option value="" selected="selected">Select Slot</option>';
		for($i=0;$i<count($query3);$i++)
		{
			$id=$query3[$i]['id'];
			$data=get_date($query3[$i]['start_date'])."-".get_date($query3[$i]['end_date']);
			echo '<option value="'.$id.'">'.$data.'</option>';
		
		}
	}else {
		echo '<option value="" selected="selected">No Slot Available</option>';
	}
}



?>