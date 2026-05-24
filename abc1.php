<?php 

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$time1=$_REQUEST['time'];
$time2 = date('H:i:s');

$cdc=$_SESSION['SESS_ADMIN_ID'];
$values=array();
$qus_id1=$_REQUEST['qusId'] ;
$ans_id1=count($_REQUEST['ansId']);
$date = date('Y-m-d H:i:s');
//$ans_id=implode(",",$_REQUEST['ansId']);

$selQry1="select mans_ar from ".MARR."  where mqa_id=? /* Param: $qus_id1 */ and  stat='A'  ";
$query1=showDBData( $conn, $selQry1 );

//$ans_arr=$query1[0]['mans_ar'];
//if($ans_id===$ans_arr){
//echo "vijay";
//}else{
//echo false;
//}

$qus_arr=$_REQUEST['qus'];
$ans_arr=$_REQUEST['ansId'];


//print_r($qus_arr);

$qans_arr=array();
for($i=0;$i<$ans_id1;$i++){
$j=$i+$i;
$key=$qus_arr[$j];
$val=$ans_arr[$i];
$qans_arr[$key]=$val;

}
ksort($qans_arr);
$ans_id=array_values($qans_arr);

$ans=implode(",",$ans_id);
$ans_arr=$query1[0]['mans_ar'];
$ans_arr1=explode(",",$ans_arr);
$wrans=0;

//print_r($ans_arr1);
//print_r($ans_id);

$qvalues=count($ans_arr1);
for($k=0;$k<count($ans_arr1);$k++){
if($ans_arr1[$k]==$ans_id[$k]){
	 $wrans+="1";
}else{
	 $wrans+="0";
}

}
//echo $wrans;
//exit;
$selQry3="select * from ".MRES."  where mqus_id=? /* Param: $qus_id1 */ and c_id=? /* Param: $cdc */   ";
$query3=showDBData( $conn, $selQry3 );

if($query3[0]['c_id']!=""){

			$selQry6="select mans_ar from ".MARR."  where mqa_id=? /* Param: $qus_id1 */ and  stat='A'  ";
			$query6=showDBData( $conn, $selQry6 );

			$insqry="update ".MRES." set ans_arr=(?),rgt_wrg=(?),tot_qus=(?) WHERE c_id=? /* Param: $cdc */  and mqus_id=? /* Param: $qus_id1 */ ";
			$var = array($ans,$wrans,$qvalues);

            if (!sqlsrv_query($conn, $insqry, $var) )
			 {
				echo false; 
			 }else{
				$selQry2="select  sum(rgt_wrg) as ans , sum(tot_qus) as tot from ".MRES."  where c_id=? /* Param: $cdc */ ";
				$query2=showDBData( $conn, $selQry2 );
				
//				for($icount=0;$icount<count($query2);$icount++){
//					$values[]=$query2[$icount]['rgt_wrg'];
//				}
				//print_r($values);
				$total= count($values);
				$wrong=$counts['0'];
				$correct=$total-$wrong;
				$insqry1="insert into ".WRANSCUM." (c_id,test_id,cr_ans,wr_ans,nt_ans,tot,test_date,test_st_time,test_ed_time) values (?,?,?,?,?,?,?,?,?) ";
				$var1 = array($cdc,$_REQUEST['test_id'],$correct,$wrong,"0",$total,$date,$time1,$time2);
				if (!sqlsrv_query($conn, $insqry1, $var1))
				{
					echo false; 
				}else{
					echo true; 
				}
				
			 }
			 
}else{

			$insqry="insert into ".MRES." (c_id,mqus_id,a_ans_arr,ans_arr,rgt_wrg,tot_qus) values (?,?,?,?,?,?) ";
			$var = array($cdc,$qus_id1,$ans_arr,$ans,$wrans,$qvalues);

            if (!sqlsrv_query($conn, $insqry, $var) )
			 {
				echo false; 
			 }else{
				$selQry2="select sum(rgt_wrg) as ans , sum(tot_qus) as tot from ".MRES."  where c_id=? /* Param: $cdc */ ";
				$query2=showDBData( $conn, $selQry2 );
				
//				for($icount=0;$icount<count($query2);$icount++){
//					$values[]=$query2[$icount]['rgt_wrg'];
//				}
				//print_r($values);
			    $total= $query2[0]['tot'];
				$correct=$query2[0]['ans'];
				$wrong=$total-$correct;
				$insqry1="insert into ".WRANSCUM." (c_id,test_id,cr_ans,wr_ans,nt_ans,tot,test_date,test_st_time,test_ed_time) values (?,?,?,?,?,?,?,?,?) ";
				$var1 = array($cdc,$_REQUEST['test_id'],$correct,$wrong,"0",$total,$date,$time1,$time2);
				if (!sqlsrv_query($conn, $insqry1, $var1))
				{
					echo false; 
				}else{
					echo true; 
				}
				
			 }

}

//foreach ($_REQUEST['qus'] as $selectedOption){
//		$selectedOption;
//}
//




























?>