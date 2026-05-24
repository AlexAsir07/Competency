<?php
error_reporting(0);
$val=array();
$qus_arr=array();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$time1=$_REQUEST['hdnFrmAddAction1'];
$time2 = date('H:i:s');
$count=$_REQUEST['hdnFrmAddAction'];
$date = date('Y-m-d H:i:s');
$test=$_REQUEST['hdntestval'];
$cdc=$_REQUEST['hdnFrmAddid'];
$selQry1="select test_id,cr_ans,tot from ".WRANSCUM."  where test_id='".$test."'  and c_id='".$_SESSION['SESS_ADMIN_ID']."' ";
$query1=sqlsrv_query( $conn, $selQry1 );
$row_count = sqlsrv_has_rows($query1); 
if( $row_count==true) {
	header("Location:userpage.php?err=noinsert");
}else {
	for($i=1;$i<=$count;$i++){
		 $value="radio".$i;
		 $ans_value=explode("_", $_REQUEST[$value]);
		 $ans_id=$ans_value[0];
		 $ans=ucfirst($ans_value[1]);
		 $qus="hdnqusval".$i;
		 $qus_id=$_REQUEST[$qus];
		 if($ans==""){
			$insqry="insert into ".WRANS." (c_id,qus_id,ans,ans_id,test_id) values (?,?,?,?,?) ";
			$var = array($cdc, $qus_id, "D",$ans_id,$test);
			if (!sqlsrv_query($conn, $insqry, $var))
				 {
			print_r($var);
			die('Error: ' . sqlsrv_errors());
			
				 }
			 $qus_arr[]=$qus_id;
			 $val[]="D";
		 }else{
			$insqry="insert into ".WRANS." (c_id,qus_id,ans,ans_id,test_id) values (?,?,?,?,?) ";
			$var = array($cdc, $qus_id,$ans,$ans_id,$test);
			if (!sqlsrv_query($conn, $insqry, $var))
				 {
			 print_r($var);
			die('Error: ' . sqlsrv_errors());
			
				 }
			 $qus_arr[]=$qus_id;
			 $val[]=$ans;
		 }
		
	}
	$keyval=array_count_values($val);
			$insqry="insert into ".WRANSCUM." (c_id,test_id,cr_ans,wr_ans,nt_ans,tot,test_date,test_st_time,test_ed_time) values (?,?,?,?,?,?,?,?,?) ";
			if($keyval['Y']==""){ $cr_ans=0; }else { $cr_ans=$keyval['Y']; }
			if($keyval['N']==""){ $wr_ans=0; }else { $wr_ans=$keyval['N']; }
			if($keyval['D']==""){ $nt_ans=0; }else { $nt_ans=$keyval['D']; }
			$var = array($cdc,$test,$cr_ans,$wr_ans,$nt_ans,$count,$date,$time1,$time2);
			if (!sqlsrv_query($conn, $insqry, $var))
				 {
			die('Error: ' . sqlsrv_errors());
				 }
		header("Location:userpage.php");
		echo "Correct Answer is :".$cr_ans."  out of ".$count."<br>";
		echo "Wrong Answer is :".$wr_ans."<br>";
		echo "Not Answer is :".$nt_ans."<br>";
}
?>