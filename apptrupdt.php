<?php

$ans_arr=array(17=>1,44=>2,9=>3,94=>5,3=>12,57=>19,15=>21,51=>23,94=>37,50=>45,55=>60,57=>63,94=>88,14=>24,15=>20,96=>85,14=>27,57=>89,35=>91,108=>1,122=>2,44=>3,88=>5,25=>19,6=>21,16=>23,88=>37,25=>63,88=>88,82=>24,6=>20,7=>85,82=>27,25=>89,93=>91,52=>2,123=>5,58=>19,16=>21,45=>23,123=>37,40=>45,58=>63,123=>88,16=>20,58=>89,139=>91,6=>2,78=>3,36=>5,7=>21,5=>23,36=>37,36=>88,46=>24,7=>20,46=>27,78=>2,53=>3,124=>3,19=>23,121=>23);


ini_set('max_execution_time',6000);

include "includes/common.php";

$conn=estDBConnForcontinentalwhotwo();
if( $conn ) {
     echo "Connection established.";
$conn1=estDBConnForcontinentalwhoswho();

$uname=$_SESSION["name"]; 
$selqry3="select  a.crewxid,a.trainingxid,'T' type,a.attendfrom,a.attendto,'A' stat from Shippalm.dbo.vwCrewTraining a  where  a.trainingxid in (17,44,9,94,3,57,15,51,94,50,55,57,94,14,15,96,14,57,35,108,122,44,88,25,6,16,88,25,88,82,6,7,82,25,93,52,123,58,16,45,123,40,58,123,16,58,139,6,78,36,7,5,36,36,46,7,46,78,53,124,19,121)

  ";
$query3=sqlsrv_query( $conn, $selqry3 );
while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC))  {
$conn1=estDBConnForcontinentalwhoswho();
		$var=array($row3[0],$ans_arr[$row3[1]],$row3[2],$row3[3],$row3[4],$row3[5],0);
		//print_r($var)."<br>"; 
			$insqry=" insert into ".APPTR." (c_id,tr_id,type,st_dt,ed_dt,stat,v_id) values     (?,?,?,?,?,?,?) ";
					if (!sqlsrv_query($conn1, $insqry, $var) )
						 {
					die('Error: ' . sqlsrv_errors());
						 }
					 
				 
}


echo "updated";
}else{
     echo "Connection could not be established";
     //die( print_r( sqlsrv_errors(), true));
}
?>
