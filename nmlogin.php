<?php
//created by vk
$username=$_REQUEST['username'];
$password=$_REQUEST['password'];
$random=$_REQUEST['random'];
$log=$_REQUEST['log'];


//$username='vk';
//$password='vk';
//$random=10;
//$log='';

$ip = getenv("REMOTE_ADDR") ;
$hostname= gethostbyaddr($_SERVER['REMOTE_ADDR']);

if($random==""){
 $val= rand(1,999999999);
$time = date('H:i:s');
$time2 = "3 Hours 30 Minutes";

$timestamp = strtotime($time." +".$time2);
$date = date("Y-m-d H:i:s", $timestamp);
//$dt = new DateTime();
//$date= $dt->format('Y-m-d H:i:s');

}else{
 $val=$random;
 $date = $log;
}
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
	$ip = getenv("REMOTE_ADDR") ; 
	$sql ="select distinct c_id,username,password,usertype from ".NMLOGIN." where username='".$username."' and password='".$password."' and stat='A' ";
 	$query=showDBData($conn,$sql);
	
	
	
	
	
 if($query[0]['c_id']==""){

			header("Location:navios_login.php?name=wrong");
		
 }else{
		$_SESSION["SESS_NMADMIN_ID"]=$query[0]['c_id'];
		$_SESSION["nmuser"]=$query1[0]['usertype'];
		$_SESSION["nmname"]=$query[0]['username'];
		$_SESSION["nmpass"]=$query[0]['password'];
		$_SESSION["nmran"]=$val;
		$_SESSION['timestamp']=time();
		

			$insqry="insert into ".NMHISTORY." (username,password,user_type,user_ip,log_in,ran_id,c_id,sysname) values (?,?,?,?,?,?,?,?) ";
			$var = array($query[0]['username'],$query[0]['password'],$query[0]['usertype'],$ip,$date,$val,$query[0]['c_id'],$hostname);
			if (!sqlsrv_query($conn, $insqry, $var))
				 {
			die('Error: ' . sqlsrv_errors());
				 }
	
			header("Location:nmuserpage.php");
}


?>