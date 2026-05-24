<?php
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
echo $selQry="SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.lastname,a.bid FROM
 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname,t2.c_id as bid from ".CREWVIEW." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id  left join ".LOGINDETAILS." t2  on t1.c_id=t2.c_id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
 ) a ";
$query=showDBData( $conn, $selQry );


?>
