<?php

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$c_id=$_REQUEST['cId'];


$sql ="select remarks from ".REMARKS." where id='".$c_id."' ";
$query=showDBData($conn,$sql);

$name_arr['remark']=$query[0]['remarks'];
$name_arr['id']=$c_id;

//print_r($name_arr);
echo json_encode($name_arr);

?>