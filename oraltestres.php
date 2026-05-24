<?php
// ============================================================================
// SECURITY WARNING: This file requires additional manual security review
// The following items need to be addressed:
// 1. Convert all SQL queries to use parameterized statements
// 2. Wrap all output in h() or attr() functions to prevent XSS
// 3. Sanitize all file uploads with sanitize_filename()
// 4. Add CSRF protection to all forms
// See SECURITY_FIXES.md for detailed instructions
// ============================================================================

error_reporting(0);
$val=array();
$qus_arr=array();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$cdc=$_REQUEST['hdntestval'];
$date = date('Y-m-d H:i:s');
$dt=$_REQUEST['hdndt'];
$count=$_REQUEST['hdnFrmAddAction'];
	for($i=1;$i<=$count;$i++){
		 $value="score".$i;
		 $value1="txt".$i;
		 $qus="hdnqusval".$i;
//		 echo $cdc;
//		 echo h($_REQUEST[$qus]);
//		 echo h($_REQUEST[$value]);
//		 echo 10;
//		 echo h($_REQUEST[$value1]);
//		 echo "A ";
//
		if($_REQUEST[$value]!=""){
					$insqry="insert into ".ORALTESTANS." (c_id,rqus_id,ans,tot,remarks,test_date,addby) values (?,?,?,?,?,?,?) ";
					$var = array($cdc,$_REQUEST[$qus],$_REQUEST[$value], "10",$_REQUEST[$value1],$date,$_SESSION["name"]);
//					echo $insqryss="insert into ".ORALTESTANS." c_id='".$cdc."',rqus_id='".$_REQUEST[$qus]."',ans='".$_REQUEST[$value]."',tot='10',remarks='".$_REQUEST[$value1]."',test_date='".$date."',addby='".$_SESSION["name"]."' ";
					print_r($var);
					if (!sqlsrv_query($conn, $insqry, $var)) 
						 {
					die('Error: ' . sqlsrv_errors());
						 }
		}
		 
	}
		header("Location: esheet.php?name=$cdc&id=$cdc&dt=$dt");
?>