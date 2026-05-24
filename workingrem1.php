<?php
//and c.stat='A'
ini_set('max_execution_time',6000);

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'Y-m-d h:m:s');
   }
}


$selQry="SELECT  [c_id]
      
      ,[test_date]
      
  FROM [working].[dbo].[cpt_test_ans_cum_detail] where c_id in(50001,3741,2919,50004,50001,2277,6432,6381,3813,6430,3270,864,2346,2346,4413,5266,5266,901,4599,4599,4577,397,397,6720,6690,8237,2161,4111,50213,2530,5652
  ) ";
$query=showDBData( $conn, $selQry );
for($icount=0;$icount<count($query);$icount++){
$date=get_date($query[$icount]['test_date']);
echo $date;
$selQry1="update  ".REMARKS." set s_on=? /* Param: $date */  where c_id='".$query[$icount]['c_id']."' ";
$query1=updateDBData( $conn, $selQry1 );

//
//$selQry2="update  ".CREWDETAILS." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
//$query2=updateDBData( $conn, $selQry2 );
//$selQry3="update  ".TESTDETAIL." set c_id='".$query[$icount]['b']."'  where c_id='".$query[$icount]['a']."' ";
//$query3=updateDBData( $conn, $selQry3 );


}
echo "merged";


//get host by name
//echo gethostname();
//echo "<br>";
//get OS
//echo php_uname();

?>