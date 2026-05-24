<?php

error_reporting(0);
include "includes/common.php";
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$conn=estDBConnForcontinentalwhoswho();

if(!empty($_POST['cId']))
{
$c_id=$_REQUEST['cId'];


$sql ="select * from ".CREWDATA." where c_id='".$c_id."' ";
$query=showDBData($conn,$sql);

$name_arr['fname']=$query[0]['crew_name'];
$name_arr['lname']=$query[0]['lastname'];
$name_arr['rnk']=$query[0]['Rank'];
$name_arr['cdc']=$query[0]['cdc_no'];

//print_r($name_arr);
echo json_encode($name_arr);
}else{
?><script>window.location="index.php";</script><?php }
?>