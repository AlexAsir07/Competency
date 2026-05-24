<?php
ini_set('max_execution_time',6000);

include "includes/common.php";

$conn1=estDBConnForcontinentalwhoswho();
$selqry1="delete from ".CREWVIEW." ";
$query1=sqlsrv_query( $conn1, $selqry1 );
$conn=estDBConnForcontinentalwhotwo();
$uname=$_SESSION["name"]; 
$selqry3="select  a.Id,a.Code,a.FirstName,a.CrewinVessel,a.DateofBirth,a.RankName,b.DocumentNo,a.LastName from Shippalm.dbo.vwCrewList a,Shippalm.dbo.vwCrewTravelDocuments b  where a.id=b.CrewXid and DocumentCategory like 'cdc%'   ";
$query3=sqlsrv_query( $conn, $selqry3 );
while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC))  {
$conn1=estDBConnForcontinentalwhoswho();
	 $selqry="select id,rank from ".RANKMASTER." where rank='".$row3['5']."' ";
	 $query=sqlsrv_query( $conn1, $selqry );
	 while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_NUMERIC)){
		 $var=array($row3[0],$row3[1],$row3[2],$row3[3],$row3[4],$row[0],$row3[6],$row3[7],'user');
		$insqry=" insert into ".CREWVIEW." (c_id,crew_id,crew_name,vessel,DOJ,Rank,cdc_no,lastname,usertype) values     (?,?,?,?,?,?,?,?,?) ";
				if (!sqlsrv_query($conn1, $insqry, $var) )
					 {
				die('Error: ' . sqlsrv_errors());
					 }
		 }
				 
}

?>
