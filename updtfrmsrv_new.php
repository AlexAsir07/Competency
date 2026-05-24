<?php
ini_set('max_execution_time',12000);

include "includes/common.php";

$conn=estDBConnForcontinentalwhotwo();
if( $conn ) {
     echo "Connection established.";
$conn1=estDBConnForcontinentalwhoswho();
//$selqry1="delete from ".CREWVIEW." ";
//$query1=sqlsrv_query( $conn1, $selqry1 );

$uname=$_SESSION["name"]; 
$selqry3="select   a.Id,a.Code,a.FirstName,a.CrewinVessel,a.DateofBirth,a.RankName,REPLACE(b.DocumentNo, ' ', '') DocumentNo,a.LastName,a.Vessel,c.Email,a.Mobile,a.IndosNumber,a.CurrentStatus from Shippalm.dbo.vwCrewList a left join Shippalm.dbo.vwCrewTravelDocuments b  on a.id=b.CrewXid left join Shippalm.dbo.vw_Crew c on a.id=c.id where  b.DocumentCategory like '%cdc%'  ";
$query3=sqlsrv_query( $conn, $selqry3 );
while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC))  {
$conn1=estDBConnForcontinentalwhoswho();
	 $selqry="select id,rank from ".RANKMASTER." where rank='".$row3['5']."' ";
	 $query=sqlsrv_query( $conn1, $selqry );
	 while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_NUMERIC)){
		$var=array($row3[0],$row3[1],$row3[2],$row3[3],$row3[4],$row[0],trim($row3[6]),$row3[7],'user',$row3[8],$row3[9],$row3[10],$row3[11],$row3[12]);
		
	 $selqry1="select * from ".CREWVIEW." where c_id='".$row3[0]."' ";
	 $query1=showDBData( $conn1, $selqry1 );
		if($query1[0]['c_id']==''){
			$insqry=" insert into ".CREWVIEW." (c_id,crew_id,crew_name,vessel,DOJ,Rank,cdc_no,lastname,usertype,vssl_name,email,phone,indos,status) values     (?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
					if (!sqlsrv_query($conn1, $insqry, $var) )
						 {
					die('Error: ' . sqlsrv_errors());
						 }
			}		 
					 
		 }
				 
}


echo "updated";
}else{
     echo "Connection could not be established";
     //die( print_r( sqlsrv_errors(), true));
}
?>
