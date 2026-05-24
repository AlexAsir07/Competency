<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

if($_REQUEST['id']){

$selqry3="select * from  ".AREAS." where  test_id='".$_REQUEST['id']."' and stat='A' ";
$query3=showDBData( $conn, $selqry3 );

	echo '<option value="" selected="selected">Select Area</option>';
	for($i=0;$i<count($query3);$i++)
	{
		$id=$query3[$i]['a_id'];
		$data=$query3[$i]['testname'];
		echo '<option value="'.$id.'">'.$data.'</option>';
	
	}

}
if($_REQUEST['shipid']){

	$selqry4="select * from  ".RANKMASTER." where  lvl_id in (".$_REQUEST['levelid'].") and typ_id  in (".$_REQUEST['typeid'].") and stat='A' ";
	$query4=showDBData( $conn, $selqry4 );
	for($icou=0;$icou<count($query4);$icou++){
	
	$qus_id[]=$query4[$icou]['id'];
		
	
	}
	$rank= implode(",",$qus_id);	
	$selqry3="select distinct test_id,test_name from  ".TESTMASTER." where  shptyp_id='".$_REQUEST['shipid']."' and rank in($rank) and stat='A' ";
	$query3=showDBData( $conn, $selqry3 );
	
		echo '<option value="" selected="selected">Select Function</option>';
		for($i=0;$i<count($query3);$i++)
		{
			$id=$query3[$i]['test_id'];
			$data=$query3[$i]['test_name'];
			echo '<option value="'.$id.'">'.$data.'</option>';
		
		}


}



if($_REQUEST['ship_id']){

	$selqry3="select distinct test_id,test_name from  ".TESTMASTER." where  shptyp_id='".$_REQUEST['ship_id']."'  and stat='A' ";
	$query3=showDBData( $conn, $selqry3 );
	
		echo '<option value="" selected="selected">Select Function</option>';
		for($i=0;$i<count($query3);$i++)
		{
			$id=$query3[$i]['test_id'];
			$data=$query3[$i]['test_name'];
			echo '<option value="'.$id.'">'.$data.'</option>';
		
		}


}



if($_REQUEST['levelid'] && !($_REQUEST['shipid'])){
		$selqry3="select * from  ".TYPE." where  stat='A' and lvl_id='".$_REQUEST['levelid']."' ";
		$query3=showDBData( $conn, $selqry3 );
		for($i=0;$i<count($query3);$i++)
		{
			$id=$query3[$i]['typ_id'];
			$data=$query3[$i]['typ_name'];
			echo '<option value="'.$id.'">'.$data.'</option>';
		
		}
	

}



?>