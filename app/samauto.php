<?php
error_reporting(0);
include "includes/common.php";

$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$date1=date("Y-m-d",strtotime("-30 day"));
$date2 = date('Y-m-d H:i:s');
//$date2=date("Y-m-d H:i:s",strtotime("-14 day"));


function get_date($date){

if($date==NULL) { 
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}
function get_date1($date){

if($date==NULL) { 
  return ""; 
  } else {
   return date_format($date, 'Y-m-d');
   }
}
   $selQry55="select  * from ".BASICDETAIL." where avl=1 and fr_dt >'2021-03-01' and fr_dt <'$date1'    ";
$query55=showDBData( $conn, $selQry55 );
//exit;
if($query55[0]['id']!=''){
	for($vkcount=0;$vkcount<count($query55);$vkcount++){ 
//echo "kumar";	
		if($query55[$vkcount][rnk]=='Master'){
			    $selQry1="select top 1 a.marine m,a.fleet f,a.tech t,b.email Master,c.email Technical,d.email Fleet from ".FLEETMANAGEMENT." a left join ".LOGINDETAILS." b on a.marine=b.id left join ".LOGINDETAILS." c on a.tech=c.id left join ".LOGINDETAILS." d on a.fleet=d.id where a.vessel='".$query55[$vkcount][vssl]."' 
			  and (a.marine!='' or a.fleet !='' or a.tech !='' ) and ( a.marine!=2 or a.fleet !=4 or a.tech !=1) ";
			$query1=showDBData( $conn, $selQry1 );
	}else{
		
			   $selQry1="select top 1 a.marine m,a.fleeteng f,a.tech t,b.email Master,c.email Technical,d.email Fleet from ".FLEETMANAGEMENT." a left join ".LOGINDETAILS." b on a.marine=b.id left join ".LOGINDETAILS." c on a.tech=c.id left join ".LOGINDETAILS." d on a.fleeteng=d.id  where a.vessel='".$query55[$vkcount][vssl]."' and (a.marine!='' or a.fleeteng !='' or a.tech !='' ) and ( a.marine!=2 or a.fleet !=4 or a.tech !=1) ";
			$query1=showDBData( $conn, $selQry1 );	
		
	}
	//echo $query1[0]['Master'];
//exit;

$conn1=estDBConnForcontinentalwhotwo();
 $q_date=get_date1($query55[$vkcount][fr_dt]);
  $selQry65="select count(crewxid) id from [ShipPalm].[dbo].[vwCrewServiceRecords] where crewxid='".$query55[$vkcount][c_id]."' and RankName ='".$query55[$vkcount][rnk]."' and ToDate<'$q_date'   and companyname like '%synergy%' group by crewxid";

$query65=showDBData( $conn1, $selQry65 );
//echo "vijay";
if($query65[0]['id']==''){
if ($query1[0]['t'] !='' and $query1[0]['m'] !='' and $query1[0]['f']!=''){
	

 $selQry="select * from ".BASICDETAIL." where id='".$query55[$vkcount]['id']."' ";
$query=showDBData( $conn, $selQry );
$frdt=$query[0]['fr_dt'];
		
				echo $query[0]['cr_cd']."<br>";
			
				
				
			}else{
				
					echo $query55[$vkcount][cr_cd]."vk<br>";
			}
		}else{
			//echo "No items<br>";
		}

	}
	
}





?>