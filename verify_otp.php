<?php
//created by vk
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";

$conn=estDBConnForcontinentalwhoswho();

$username=$_REQUEST['email'];
$password=$_REQUEST['otp'];

if($username!='' && $password !=''){
$random='';
$log='';
 $username=str_replace("'","",$_REQUEST['email']);
 $password=str_replace("'","",$_REQUEST['otp']);



if ( str_contains($username, ' ') || str_contains($username, ':') ||str_contains($username, '=') || str_contains($username, '&') || str_contains($username, 'update') || str_contains($username, 'delete') ||str_contains($username, 'truncate') || str_contains($password, '=') || str_contains($password, '&') || str_contains($password, 'update') || str_contains($password, 'delete') ||str_contains($password, 'truncate') || str_contains($password, ':') || str_contains($password, ' ') ) {
   

	$message['status']='Fail';


} else {
	
	//$username='vk';
//$password='vk';
//$random=10;
//$log='';
//echo "vijay";
$user_arr=array('master','padmin');
$ip_arr=array('172.16.24.75','172.16.25.63','49.37.162.14');
$ip = getenv("REMOTE_ADDR") ;
$hostname= gethostbyaddr($_SERVER['REMOTE_ADDR']);

if($random==""){
 $val= rand(1,999999999);
//$time = date('H:i:s');
//$time2 = "3 Hours 30 Minutes";

//$timestamp = strtotime($time);
//$date = date("Y-m-d H:i:s", $timestamp);
$dt = new DateTime();
$date= $dt->format('Y-m-d H:i:s');

}else{
 $val=$random;
 $date = $log;
}

	$ip = getenv("REMOTE_ADDR") ; 

	
	  $sql1 ="select distinct c_id,username,usertype,email from ".OTP." where email='".$username."' and otp_hash='".$password."' ";
	$query1=showDBData($conn,$sql1);
	if($query1) {
	
		if($query1[0]['c_id']==""){
				 
					$message['status']='Fail';
		}else{
			
				$insqry="insert into ".HISTORY." (username,password,user_type,user_ip,log_in,ran_id,sysname) values (?,?,?,?,?,?,?) ";
				$var = array($query1[0]['username'],$query1[0]['email'],$query1[0]['usertype'],$ip, $date,$val,$hostname);
				// Delete old OTPs for this email
				$delsql ="DELETE FROM ".OTP." WHERE email='".$username."' ";
				$query2=sqlsrv_query( $conn, $delsql );
				
				$query5=sqlsrv_query($conn, $insqry, $var);
					$message['status']='Success';
					$_SESSION["SESS_ADMIN_ID"]=$query1[0]['c_id'];
					$_SESSION["user"]=$query1[0]['usertype'];
					$_SESSION["name"]=$query1[0]['username'];
					$_SESSION["pass"]=$query1[0]['email'];
					$_SESSION["ran"]=$val;
					$_SESSION["full"]=$query1[0]['username'];
					$_SESSION['timestamp']=time();	 
					
					
					 
		}
	
	}else{
		$message['status']='Fail';
	}
 
	

}
}else{
	$message['status']='Fail';
}

echo json_encode($message);
?>