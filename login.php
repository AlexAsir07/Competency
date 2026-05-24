<?php
//created by vk
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
$conn=estDBConnForcontinentalwhoswho();
if(isset($_REQUEST['username']) && $_REQUEST['username']!='' && isset($_REQUEST['password']) && $_REQUEST['password'] !=''){
$random='';
$log='';
$username=str_replace("'","",$_REQUEST['username']);
$password=str_replace("'","",$_REQUEST['password']);



if ( str_contains($username, ' ') || str_contains($username, ':') ||str_contains($username, '=') || str_contains($username, '&') || str_contains($username, 'update') || str_contains($username, 'delete') ||str_contains($username, 'truncate') || str_contains($password, '=') || str_contains($password, '&') || str_contains($password, 'update') || str_contains($password, 'delete') ||str_contains($password, 'truncate') || str_contains($password, ':') || str_contains($password, ' ') ) {
   

	$message['status']='Fail';


} else {
	
	//$username='vk';
//$password='vk';
//$random=10;
//$log='';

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

	   $sql ="select distinct c_id,username,password,usertype from ".LOGINDETAILS." where username='".$username."' and password='".$password."' and stat='A' ";
 	$query=showDBData($conn,$sql);
	
	
			
				//echo "Yes";
			
			
	
	
	
 if($query[0]['c_id']==""){
	 
		$message['status']='Fail';
	
 }else{
		
		
		 $selQry6="select * from ".HISTORY."  where c_id='".$_SESSION["SESS_ADMIN_ID"]."'  and log_out is null  ";
		$query6=showDBData( $conn, $selQry6 );
		$query6[0]['id'];

		if($query6[0]['id']==''){

			$insqry="insert into ".HISTORY." (username,password,user_type,user_ip,log_in,ran_id,c_id,sysname) values (?,?,?,?,?,?,?,?) ";
			$var = array($query[0]['username'],$query[0]['password'],$query[0]['usertype'],$ip,$date,$val,$query[0]['c_id'],$hostname);
			if (!sqlsrv_query($conn, $insqry, $var))
				 {
			$message['status']='Fail';
				 }else{
					$_SESSION["SESS_ADMIN_ID"]=$query[0]['c_id'];
					$_SESSION["user"]=$query[0]['usertype'];
					$_SESSION["name"]=$query[0]['username'];
					$_SESSION["pass"]=$query[0]['password'];
					$_SESSION["ran"]=$val;
					$_SESSION['timestamp']=time(); 
					 $message['status']='Success';
					$message['typ']=$query[0]['usertype'];
	
			
				 }
		}else {
			$message['status']='Fail';
		
		}
    
}
	

}
}else{
	$message['status']='Fail';
}

echo json_encode($message);
?>