<?php
//and c.stat='A'
ini_set('max_execution_time',6000);

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');

echo $selQry="select  a.cdc_no,c.c_id as a,a.c_id as b,a.crew_id from  ".CREWVIEW." as a  , ".CREWDATA." c    where a.cdc_no=c.cdc_no and c.stat='A'  ";
$query=showDBData( $conn, $selQry );

for($icount=0;$icount<count($query);$icount++){
echo $selQry1="update  ".CREWDATA." set stat='R'  where cdc_no='".$query[$icount]['cdc_no']."' ";

$query1=updateDBData( $conn, $selQry1 );


echo $selQry2="update  ".CREWDETAILS." set c_id='".$query[$icount]['b']."',crew_id='".$query[$icount]['crew_id']."'  where (c_id='".$query[$icount]['a']."' or c_id='".$query[$icount]['b']."')  ";
$query2=updateDBData( $conn, $selQry2 );





}
echo "merged";


//get host by name
//echo gethostname();
//echo "<br>";
//get OS
//echo php_uname();

?>