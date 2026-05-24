<?php 

error_reporting(0);
$id=$_REQUEST['cId'];
$mrank_arr=array(200);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');

$selQry2="select id,crew_fr,cdc from ".NMMASTER." where id=? /* Param: $id */ ";
$query2=showDBData( $conn, $selQry2 );
	$cid=$query2[0]['id'];
	$us=$query2[0]['crew_fr'];
	$ps=$query2[0]['crew_fr'].$query2[0]['id'];
	
			$insqry="insert into ".NMLOGIN." (c_id,username,password,usertype,stat,add_by,add_on) values (?,?,?,?,?,?,?) ";
			$var = array($cid,$us, $ps, 'user','A',$_SESSION["name"],$date);
			if (!sqlsrv_query($conn, $insqry, $var)){
				echo 1;
			}else{
				echo 0;
			}


?>