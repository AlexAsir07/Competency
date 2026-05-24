<?php
ini_set('max_execution_time',6000);
$rk_arr=array("Chief Engineer"=>1,"Master"=>2);
include "includes/common.php";

$conn=estDBConnForcontinentalwhotwo();
if( $conn ) {
     echo "Connection established.";
$conn1=estDBConnForcontinentalwhoswho();
//$selqry1="delete from ".CREWVIEW." ";
//$query1=sqlsrv_query( $conn1, $selqry1 );


$date = date('Y-m-d H:i:s');
$v_date=date('Y-m-d');

$uname=$_SESSION["uname"]; 
 echo $selqry3="select  b.Id,b.FirstName,b.LastName,b.Code,a.RankName,a.VesselName,CONVERT(date,a.FromDate) as FromDate  from Shippalm.dbo.vwCrewServiceRecords a  left join Shippalm.dbo.vwCrewList b on a.CrewXId=b.Id  where CONVERT(date,a.Todate)='$v_date' and a.RankName in ('Chief Engineer','Master') and b.Id is not null  ";
$query3=sqlsrv_query( $conn, $selqry3 );
while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC))  {
$conn1=estDBConnForcontinentalwhoswho();
//	 $selqry="select id,rank from ".RANKMASTER." where rank='".$row3['5']."' ";
//	 $query=sqlsrv_query( $conn1, $selqry );
	// while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_NUMERIC)){
		$var=array($row3[0],$row3[1],$row3[2],$row3[6],$row3['3'],trim($row3[4]),$row3[5],$uname,$date,'A','1');
//print_r($var);
		 $dt = $row3[6]->format('Y-m-d');
		 $selqry1="select * from ".BASICDETAIL." where c_id='".$row3[0]."' and vssl='".$row3[5]."' and CONVERT(date,fr_dt)='$dt'   ";
	 $query1=showDBData( $conn1, $selqry1 );
		if($query1[0]['id']==''){
				//print_r($var);
			$insqry=" insert into ".BASICDETAIL." (c_id,fr_nme,ls_nme,fr_dt,cr_cd,rnk,vssl,add_by,add_on,stat,avl) values     (?,?,?,?,?,?,?,?,?,?,?) ";
					if (!sqlsrv_query($conn1, $insqry, $var) )
						 {
					die('Error: ' . sqlsrv_errors());
						 }
			}		 
					 
		// }
				 
}


echo "updated";
}else{
     echo "Connection could not be established";
     //die( print_r( sqlsrv_errors(), true));
}
?>
