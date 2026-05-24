<?php

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$c_id=$_REQUEST['cId'];


$insqry="update  ".REMARKS."  set m_on=(?),stat=(?) where id='".$c_id."'  ";
$var = array($date,"D");
//$insqry1="insert into Competency.dbo.cpt_login_detail (username,pasword,usertype) values (?,?,?) ";
//$var1 = array($cname, $cdc,"user");

	if (!sqlsrv_query($conn, $insqry, $var) )
	{
		echo "No";
	}else
	{
		echo "Yes";
	}

?>