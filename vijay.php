<?php
//created by vk
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

echo gethostname();
echo  getenv("HOMEPATH");
echo  $_SERVER['LOGON_USER'];
echo "SELECT distinct
							NameList=STUFF((SELECT ','+(((cr_ans)*100)/sum(tot)) FROM ".WRANSCUM." WHERE c_id=A.c_id FOR XML PATH('')) , 1 , 1 , '' )
							FROM 
							".WRANSCUM." A where c_id='".$_REQUEST['id']."' ";
?>