<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

  //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];
if($_REQUEST['tid']){

			$insqry="insert into ".SELECTTRAINING." (tr_nme,stat,add_by,add_on) values (?,?,?,?) ";
			$var = array($_REQUEST['tid'],'A',$name,$date);
			
			
			if(!sqlsrv_query($conn, $insqry, $var))
			{



			}else{
				$selqry3="select * from  ".SELECTTRAINING." where  stat='A' ";
				$query3=showDBData( $conn, $selqry3 );
				
					//echo '<option value="" selected="selected">Select vessel</option>';
					for($i=0;$i<count($query3);$i++)
					{
						$id=$query3[$i]['id'];
						$dat=$query3[$i]['tr_nme'];
						$data[$id] =$dat ;
						
						
						//echo '<option value="'.$id.'">'.$data.'</option>';
						
					}
					echo json_encode($data);
			}



}
?>