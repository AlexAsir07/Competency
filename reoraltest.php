<?php

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$c_id=$_REQUEST['id'];
$result=$_REQUEST['re'];
$name=$_REQUEST['name'];
$date = date('Y-m-d H:i:s');
$byname=$_SESSION["name"];

	$upsqry1="update ".CREWDETAILS."  set result = (?),re_result = (?),re_add_by = (?),re_add_date = (?) WHERE  c_id='".$c_id."'";
	$var1 = array('',$result,$byname,$date);
	if (sqlsrv_query($conn, $upsqry1, $var1) )
		 {
			
			$sel_query="select ((sum(ans)*100)/sum(tot)) as ans ,test_date,addby from ".ORALTESTANS." where c_id='".$c_id."' group by c_id,test_date,addby ";
			$query=showDBData($conn,$sel_query);
			
			
			$insqry="insert into ".ORALREEVALUATION." (c_id,or_pr,test_date,add_by) values (?,?,?,?) ";
			$var = array($c_id,$query[0]['ans'],$query[0]['test_date'],$query[0]['addby']);
			//print_r($var);
							if (!sqlsrv_query($conn, $insqry, $var) )
								 {
									die('Error: ' . sqlsrv_errors());
								
								 }else{
								 
								 
								 
									$sql5 ="delete  from  ".ORALTESTANS." where c_id='".$c_id."' ";
									$query5=sqlsrv_query($conn,$sql5);
									
									
									$sql6 ="delete  from  ".OTEMP." where c_id='".$c_id."' ";
									$query6=sqlsrv_query($conn,$sql6);
										
									header("Location:oraltest.php?id=$c_id&name=$name ");

								 }
								 
			

		 }

//print_r($name_arr);


?>