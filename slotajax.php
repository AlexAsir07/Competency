<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
if(!empty($_POST['id']))
{
		$val = $_REQUEST['active'];
		$user_id = $_REQUEST['id'];
		if($val==0){
			$val1="R";
		}else{
			$val1="A";
		}
			 
			 //echo $val1;
			//$selQry8="select id from ".TRAININGPLANNER."  WHERE id = $user_id and add_by='".$_SESSION['name']."'  ";
			//$query8=showDBData( $conn, $selQry8 );
			
			
			 //if(count($query8[0]['id'])==''){
			 //	echo "NO";
			 //}else{
			 
			 
			// $upsqry="update ".TRAININGPLANNER."  set stat = (?),edit_by= (?),edit_on=(?) WHERE id = $user_id and add_by='".$_SESSION['name']."' ";
			 $upsqry="update ".TRAININGPLANNER."  set stat = (?),edit_by= (?),edit_on=(?) WHERE id = $user_id  ";
			 $var = array($val1,$_SESSION['name'],$date);
			 //print_r($var);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
           			echo "NO";
                 }else{
				 
					echo "YES";
				 }
			//}	 
			
} else {
	echo "NO";
}

?>