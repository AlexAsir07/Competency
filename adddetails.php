<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

  //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];



if($_REQUEST['id']){

			$insqry="insert into ".VESSEL." (vssl_name,stat,add_by,add_on) values (?,?,?,?) ";
			$var = array($_REQUEST['id'],'A',$name,$date);
			
			
			if(!sqlsrv_query($conn, $insqry, $var))
			{



			}else{
				$selqry3="select * from  ".VESSEL." where  stat='A' ";
				$query3=showDBData( $conn, $selqry3 );
				
					echo '<option value="" selected="selected">Select vessel</option>';
					for($i=0;$i<count($query3);$i++)
					{
						$id=$query3[$i]['v_id'];
						$data=$query3[$i]['vssl_name'];
						echo '<option value="'.$id.'">'.$data.'</option>';
					
					}
			}



}


if($_REQUEST['eid']){

			$insqry="insert into ".SIGNOFF." (sign_name,stat,add_by,add_on) values (?,?,?,?) ";
			$var = array($_REQUEST['eid'],'A',$name,$date);
			
			
			if(!sqlsrv_query($conn, $insqry, $var))
			{



			}else{
				$selqry3="select * from  ".SIGNOFF." where  stat='A' ";
				$query3=showDBData( $conn, $selqry3 );
				
					echo '<option value="" selected="selected">Select vessel</option>';
					for($i=0;$i<count($query3);$i++)
					{
						$id=$query3[$i]['sign_id'];
						$data=$query3[$i]['sign_name'];
						echo '<option value="'.$id.'">'.$data.'</option>';
					
					}
			}



}



if($_REQUEST['tid']){

			$insqry="insert into ".APPTRAIN." (app_tr,stat,add_by,add_on) values (?,?,?,?) ";
			$var = array($_REQUEST['tid'],'A',$name,$date);
			
			
			if(!sqlsrv_query($conn, $insqry, $var))
			{



			}else{
				$selqry3="select * from  ".APPTRAIN." where  stat='A' ";
				$query3=showDBData( $conn, $selqry3 );
				
					echo '<option value="" selected="selected">Select vessel</option>';
					for($i=0;$i<count($query3);$i++)
					{
						$id=$query3[$i]['app_tr_id'];
						$data=$query3[$i]['app_tr'];
						echo '<option value="'.$id.'">'.$data.'</option>';
					
					}
			}



}

?>