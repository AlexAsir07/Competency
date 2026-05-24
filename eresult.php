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
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();


$byid=$_SESSION["SESS_ADMIN_ID"];
$byname=$_SESSION["name"];
$cr_id=$_REQUEST['hdncrid'];
$cr_nm=$_REQUEST['hdncrnm'];
$date = date('Y-m-d H:i:s');
$count=$_REQUEST['hdncount'];

		  $selqry="select id from  ".ERECORD."   where  c_id='".$cr_id."'   and  stat='A'   ";
	 	  $query=showDBData( $conn, $selqry );
	if($query[0]['id']!=''){
	
			$upsqry="update ".ERECORD."  set stat = (?)  WHERE c_id='".$cr_id."' ";
			$var = array('R');
			$quy1=sqlsrv_query($conn, $upsqry, $var);
	
	}

	for($i=0;$i<$count;$i++){
		 $rs="e_val".$i;
		 $rmk="txt".$i;
		 $ar_id="hdnarid".$i;
//		 echo $cdc;
//		 echo h($_REQUEST[$qus]);
//		 echo h($_REQUEST[$value]);
//		 echo 10;
//		 echo h($_REQUEST[$value1]);
//		 echo "A ";
//
		
					$insqry="insert into ".ERECORD." (c_id,ar_id,rst_id,rmk,stat,int_p,add_by,add_on) values (?,?,?,?,?,?,?,?) ";
					$var = array($cr_id,$_REQUEST[$ar_id],$_REQUEST[$rs],$_REQUEST[$rmk],"A",$byid,$byname,$date);
//					echo $insqryss="insert into ".ORALTESTANS." c_id='".$cdc."',rqus_id='".$_REQUEST[$qus]."',ans='".$_REQUEST[$value]."',tot='10',remarks='".$_REQUEST[$value1]."',test_date='".$date."',addby='".$_SESSION["name"]."' ";
					print_r($var);
					if (!sqlsrv_query($conn, $insqry, $var)) 
						 {
					die('Error: ' . sqlsrv_errors());
						 }
		 
	}
	//echo "success";
		header("Location: remarkpage.php?id=$cr_id&name=$cr_nm");
		
	
?>