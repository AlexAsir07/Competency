<?php
//created by vk
//session_start();
$username=$_REQUEST['u'];
$password=$_REQUEST['p'];


$ip = getenv("REMOTE_ADDR") ;
$hostname= gethostbyaddr($_SERVER['REMOTE_ADDR']);

 $val= rand(1,999999999);
$time = date('H:i:s');
$time2 = "3 Hours 30 Minutes";
$timestamp = strtotime($time." +".$time2);
$date = date("Y-m-d H:i:s", $timestamp);
//$dt = new DateTime();
//$date= $dt->format('Y-m-d H:i:s');
	$ip = getenv("REMOTE_ADDR") ; 
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
	    $sql ="select  a.id,a.username,a.password,b.name usertype,c.name rank,a.Fullname,a.usertype uid,a.rnk from ".LOGINDETAILS." a left join ".RIGHTS." b on a.usertype=b.id  left join ".RANK." c on a.rnk=c.id where a.username='".$username."' and a.password='".$password."' and a.stat='A' ";
 	$query=showDBData($conn,$sql);
	
	//exit;
	
	
 if($query[0]['id']!=""){
 
						$_SESSION["SESS_ADM_ID"]=$query[0]['id'];
						$_SESSION["usertype"]=$query[0]['usertype'];
						$_SESSION["uname"]=$query[0]['username'];
						$_SESSION["passw"]=$query[0]['password'];
						$_SESSION["rank"]=$query[0]['rnk'];
						$_SESSION["fname"]=$query[0]['Fullname'];
						$_SESSION["uid"]=$query[0]['uid'];
						$_SESSION["rand"]=$val;
						$_SESSION['timestamp']=time();
				 $upsqry="update ".HISTORY."  set log_out = (?) WHERE c_id='".$query[0]['id']."'  and log_out is null ";
				 $var = array($date);
				//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
				if (!sqlsrv_query($conn, $upsqry, $var) )
					 {
						//die('Error: ' . sqlsrv_errors());
						header("Location:index.php");
					 }
				$insqry="insert into ".HISTORY." (username,password,user_type,user_ip,log_in,ran_id,sysname,c_id) values (?,?,?,?,?,?,?,?) ";
				$var1 = array($query[0]['username'],$query[0]['password'],$query[0]['uid'],$ip, $date,$val,$hostname,$query[0]['id']);
				//print_r($var1);
				if (!sqlsrv_query($conn, $insqry, $var1))
					 {
							//die('Error: ' . sqlsrv_errors());
							//echo "vijay";
							header("Location:index.php");
					 }
					// print_r($var);
			if($_SESSION["uid"]==7){
				header("Location:dashboard.php");
			
			}else{
				header("Location:sdashboard.php");
			}
 }else{
		
	
			header("Location:index.php");
}


?>