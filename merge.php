<?php
//and c.stat='A'
ini_set('max_execution_time',6000);

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');

echo $selQry="select  a.cdc_no,c.c_id as a,a.c_id as b,a.crew_id from  ".CREWVIEW." as a  , ".CREWDATA." c    where a.cdc_no=c.cdc_no and c.stat='A'  ";
$query=showDBData( $conn, $selQry );

for($icount=0;$icount<count($query);$icount++){
$selQry1="update  ".CREWDATA." set stat='R'  where cdc_no='".$query[$icount]['cdc_no']."' ";

$query1=updateDBData( $conn, $selQry1 );


$selQry2="update  ".CREWDETAILS." set c_id='".$query[$icount]['b']."',crew_id='".$query[$icount]['crew_id']."'  where c_id='".$query[$icount]['a']."' ";
$query2=updateDBData( $conn, $selQry2 );


$selQry33="update  ".REMARKS." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
$query33=updateDBData( $conn, $selQry33 );


$selQry332="update  ".ERECORD." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
$query332=updateDBData( $conn, $selQry332 );

$selQry3="update  ".TESTDETAIL." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
$query3=updateDBData( $conn, $selQry3 );

$selQry5="update  ".REWRTEST." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
$query5=updateDBData( $conn, $selQry5 );

$selQry6="update  ".VODTR." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
$query6=updateDBData( $conn, $selQry6 );

$selqry4="select c_id from  ".REMARKS ."  where c_id='".$query[$icount]['a']."' or c_id='".$query[$icount]['b']."'  ";
$query4=showDBData( $conn, $selqry4 );

if($query4[0]['c_id']!=''){

$selQry3="update  ".REMARKS." set  m_on=? /* Param: $date */ where c_id='".$query[$icount]['a']."' or c_id='".$query[$icount]['b']."' ";
$query3=updateDBData( $conn, $selQry3 );
}

}
echo "merged";


//get host by name
//echo gethostname();
//echo "<br>";
//get OS
//echo php_uname();

?>