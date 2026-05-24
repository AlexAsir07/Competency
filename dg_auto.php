<?php
ini_set('max_execution_time',12000);

include "includes/common.php";

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}
function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

$conn=estDBConnForcontinentalwhoswho();
if( $conn ) {

$uname=$_SESSION["name"]; 
$selqry3="select  * from ".DEBRIEFDG." a  where  ( a.DG_SIGN_OFF_DATE>'2025-12-31' or a.SIGN_OFF_DATE>'2025-12-31') and ( a.DG_SIGN_OFF_DATE!='' or a.SIGN_OFF_DATE!='')  ";

$query3=sqlsrv_query( $conn, $selqry3 );
while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC))  {

	 //echo get_date($row3[8]);
	 //exit;
	 $selqry1="select * from ".DEBRIEFPLANNER." where imo='".$row3[10]."' and indos='".$row3[12]."' and sign_off_date='".showDate(get_date($row3[13]))."' and stat=1  ";
	 //exit;
$query1=showDBData( $conn, $selqry1 );
		if($query1[0]['id']==''){
			$insqry=" insert into ".DEBRIEFPLANNER." ([name],[code],[rnk],[vssl],[vssl_typ],[doc],[phone],[email],[sign_off_date],[stat],[owner],[imo],[cdc],[indos],[source],auto)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
	$var=array($row3[1],$row3[2],$row3[14],	$row3[3],$row3[4],$row3[5],$row3[6],$row3[7],$row3[13],'1',$row3[9],$row3[10],$row3[11],	$row3[12],'1','1');
					if (!sqlsrv_query($conn, $insqry, $var) )
						 {
					die('Error: ' . sqlsrv_errors());
						 }
			}		 
					 
		 
				 
}


echo "updated";
}else{
     echo "Connection could not be established";
     //die( print_r( sqlsrv_errors(), true));
}
?>
