<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

 $selQry123="

SELECT SUM(a.cr_ans)*100/SUM(a.tot) as tot,(select c.lvl_id from ".CREWDETAILS." b  left join ".RANKMASTER." c on b.rank=c.id where a.c_id=b.c_id ) level_id FROM ".WRANSCUM." a  where a.c_id='".$_REQUEST['c_id']."'
group by c_id ";
$query123=showDBData( $conn, $selQry123 );

if($query123[0]['tot']>=50 && $query123[0]['level_id']==1){


echo 0;



}elseif ($query123[0]['tot']>=50 && $query123[0]['level_id']==2){

echo 0;

}elseif ($query123[0]['tot']>=40 && $query123[0]['level_id']==3){

echo 0;

}else {

echo 1;
}

?>