<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$name = $_SESSION["SESS_ADM_ID"];

if($_REQUEST['cId']){

$selQry1="select * from ".BASICDETAIL."   where id='".$_REQUEST['cId']."'    ";
$query1=showDBData( $conn, $selQry1 );

$var=array($query1[0]['c_id'],$query1[0]['fr_nme'],$query1[0]['ls_nme'],$query1[0]['fr_dt'],$query1[0]['cr_cd'],trim($query1[0]['rnk']),$query1[0]['vssl'],$uname,$date,'A','1');

$insqry=" insert into ".BASICDETAIL." (c_id,fr_nme,ls_nme,fr_dt,cr_cd,rnk,vssl,add_by,add_on,stat,avl) values     (?,?,?,?,?,?,?,?,?,?,?) ";

$quy1=sqlsrv_query($conn, $insqry, $var);
			if($quy1){
				 echo "Successfully Created"; 
			}else{
				 echo 1;
			}


}





?>