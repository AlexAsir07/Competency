<?php

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
  $selqry="select a.crew_name,a.crew_id,b.rank,a.cdc_no,a.result,a.re_result,f.fullname add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."' order by test_date desc) wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,e.remarks,a.lastname from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id left join   ".REMARKS." e  on a.c_id=e.c_id  left join ".ADMIN." f on  a.add_by=f.username where a.c_id='".$_REQUEST['id']."'   ";
$query=showDBData($conn,$selqry);
 $selqry1="select  top 3 c_id,retest_date,avg(convert(int,test_per)) wr_per  from   ".REWRTEST."   where  c_id='".$_REQUEST['id']."' and stat='A'  group by c_id,retest_date   order by  retest_date desc ";
$query1=showDBData($conn,$selqry1);

$selqry721="select  c_id,(SUM(ans)/sum(tot))*100 as mark  FROM ".ATTORALTESTANS." where c_id='".$_REQUEST['id']."'  group by c_id ";
$query721=showDBData($conn,$selqry721);


$selqry71="select top 3 c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by from   ".TESTDETAIL."   where  c_id='".$_REQUEST['id']."' order by ret_on desc ";
$query71=showDBData($conn,$selqry71);



$selqry11="select  top 1  a.c_id,a.or_pr,a.test_date,a.add_by,b.fullname  from   ".ORALREEVALUATION."  a left join ".ADMIN." b on  a.add_by=b.username   where  a.c_id='".$_REQUEST['id']."'  ";
$query11=showDBData($conn,$selqry11);


 $selqry2="select b.test_name,((a.cr_ans*100)/a.tot) as ans from   ".WRANSCUM." as a join ".TESTMAS." b  on a.test_id=b.test_id  where  a.c_id='".$_REQUEST['id']."'    ";
$query2=showDBData($conn,$selqry2);

$selqry3="select distinct y.id,y.c_id,y.remarks,z.fullname add_by,y.add_on from  ".REMARKS." y left join ".ADMIN." z on y.add_by=z.username where y.c_id='".$_REQUEST['id']."' and y.stat!='D' order by y.id desc ";
$query3=showDBData($conn,$selqry3);

$selqry35="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."'  and b.v_type=1 ";	
$query35=showDBData( $conn, $selqry35 );
$val_arr=array();
$val_arr1=array();
for($km=0;$km<count($query35);$km++){
	$val_arr[]=$query35[$km]['vod_code']."---->".$query35[$km]['vod_name'];
	$val_arr1[]=$query35[$km]['vod_id'];
}
$level= implode(",\n",$val_arr);
if($level=='---->'){
$level='No Trainings...';
}
$selqry38="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."' and b.v_type=2 ";	
$query38=showDBData( $conn, $selqry38 );
$val_arr2=array();
$val_arr21=array();
for($mm=0;$mm<count($query38);$mm++){
	$val_arr2[]=$query38[$mm]['vod_code']."---->".$query38[$mm]['vod_name'];
	$val_arr21[]=$query38[$mm]['vod_id'];
}
$level2= implode(",\n",$val_arr2);
if($level2=='---->'){
$level2='No Trainings...';
}
  $selqry381="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."' and b.v_type=3 ";	
$query381=showDBData( $conn, $selqry381 );
$val_arr3=array();
$val_arr31=array();
for($cm=0;$cm<count($query381);$cm++){
	$val_arr3[]=$query381[$cm]['vod_code']."---->".$query381[$cm]['vod_name'];
	$val_arr31[]=$query381[$cm]['vod_id'];
}
$level3= implode(",\n",$val_arr3);
if($level3=='---->'){
$level3='No Trainings...';
}
		  $selqry333="select a.ar_id,b.ar_name,c.rst_name,a.rmk from  ".ERECORD."  a  left join ".EAREA." b on a.ar_id=b.ar_id  left join ".ERESULT." c on a.rst_id=c.rst_id    where  a.c_id='".$_REQUEST['id']."'   and  a.stat='A'  order by a.ar_id asc  ";
	 	  $query333=showDBData( $conn, $selqry333 );




echo "cmt report work in-progress";
    //echo $content;




 	   

	?>

