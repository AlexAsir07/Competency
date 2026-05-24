<?php

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$c_id=$_REQUEST['cId'];


$sql ="select * from ".LOGINDETAILS." where id='".$c_id."' ";
$query=showDBData($conn,$sql);

$name_arr['fname']=$query[0]['Fullname'];
$name_arr['uname']=$query[0]['username'];
$name_arr['pwd']=$query[0]['password'];

//print_r($name_arr);
echo json_encode($name_arr);


?>