<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$name = $_SESSION["SESS_ADM_ID"];
$sod=$_REQUEST['sod'];
$rsn=$_REQUEST['s_rsn'];

$add_by=$_SESSION["uname"];
if($_REQUEST['cId']){

$selQry1="select id from ".APPRAISAL." where p_id='".$_REQUEST['cId']."' ";
$query1=showDBData( $conn, $selQry1 );

$selQry="select * from ".BASICDETAIL." where id='".$_REQUEST['cId']."' ";
$query=showDBData( $conn, $selQry );
$frdt=$query[0]['fr_dt'];

	if($query1[0]['id']==''){
	
	
	
				$insqry="insert into ".APPRAISAL." (p_id,pur_app,app_fr_dt,app_to_dt,add_by,add_on,stat) values (?,?,?,?,?,?,?) ";
				$var = array($_REQUEST['cId'],$rsn,$frdt,$sod,$add_by,$date,'A');
				$quy=sqlsrv_query($conn, $insqry, $var);
				if($quy){
				
					echo "Saved successfully";
				
				}else{
					echo 1;
				}
				
	}else{
				$insqry="update  ".APPRAISAL."  set pur_app=(?),app_fr_dt=(?),app_to_dt=(?),add_by=(?),add_on=(?),stat=(?) WHERE p_id='".$_REQUEST['cId']."' ";
				$var = array($rsn,$frdt,$sod,$add_by,$date,'A');
				//print_r($var);
				$quy=sqlsrv_query($conn, $insqry, $var);
				if($quy){
				
					echo "Saved successfully";
				
				}else{
					echo 1;
				}
	
	}
}