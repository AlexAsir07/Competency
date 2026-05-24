<?php

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

if(!empty($_POST['cId']))
{
$c_id=$_REQUEST['cId'];


$sql ="select * from ".ADMIN." where c_id='".$c_id."' ";
$query=showDBData($conn,$sql);

$name_arr['fname']=$query[0]['fullname'];
$name_arr['uname']=$query[0]['username'];
$name_arr['pwd']=$query[0]['password'];

//print_r($name_arr);
echo json_encode($name_arr);


}else{
?><script>window.location="index.php";</script><?php }
?>