<?php
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$name=$_REQUEST['name'];
$date = date('Y-m-d H:i:s');
$byname=$_SESSION["name"];
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
if($byname!=""){

	if($_REQUEST['wr']==1){
			$selQry221="SELECT c_id,(sum(cr_ans)*100/SUM(tot)) ans FROM ".WRANSCUM." where c_id='".$_REQUEST['id']."' group by c_id ";
			$query221=showDBData( $conn, $selQry221 );
			if($query221[0]['ans']<60){
			
				$selQry1="SELECT test_id,(sum(cr_ans)*100/SUM(tot)) ans FROM ".WRANSCUM." where c_id='".$_REQUEST['id']."' group by test_id ";
				$query1=showDBData( $conn, $selQry1 );
				for($kcount=0;$kcount<count($query1);$kcount++){
					if($query1[$kcount]['ans']<60){
					
						$selqry="select a.c_id,a.result,a.add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."') wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,(SELECT distinct
													NameList=STUFF((SELECT ','+remarks FROM ".REMARKS." WHERE c_id=A.c_id FOR XML PATH('')) , 1 , 1 , '' )
													FROM 
													".REMARKS." A where c_id='".$_REQUEST['id']."'
													  ) as remarks from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id   where a.c_id='".$_REQUEST['id']."' ";
						$query=showDBData($conn,$selqry);
						
							{
								$insqry1=" insert into ".REWRTEST." (c_id,test_id,test_per,retest_date,retest_by,stat) values     (?,?,?,?,?,?) ";
								$var1=array($_REQUEST['id'],$query1[$kcount]['test_id'],$query1[$kcount]['ans'],$date,$byname,'A');
								if (!sqlsrv_query($conn, $insqry1, $var1) )
								{
									die('Error: ' . sqlsrv_errors());
								}
								else
								{
							
									$sql2 ="delete  from  ".WRANSCUM." where c_id='".$_REQUEST['id']."' and test_id='".$query1[$kcount]['test_id']."' ";
									$query2=sqlsrv_query($conn,$sql2);
										if($query1[$kcount]['test_id']==2){
											$sql4 ="delete  from  ".MRES." where c_id='".$_REQUEST['id']."'  ";
											$query4=sqlsrv_query($conn,$sql4);
										}else{
											$sql5 ="delete  from  ".WRANS." where c_id='".$_REQUEST['id']."' and test_id='".$query1[$kcount]['test_id']."' ";
											$query5=sqlsrv_query($conn,$sql5);
										}
											$sql55 ="delete  from  ".WTEMP." where c_id='".$_REQUEST['id']."' and test_id='".$query1[$kcount]['test_id']."' ";
											$query55=sqlsrv_query($conn,$sql55);
									if (!$query2 && !$query4 && !$query5)
									{
										die('Error: ' . sqlsrv_errors());
									}else{
									
										 $upsqry1="update ".LOGINDETAILS."  set stat = (?) WHERE  c_id='".$_REQUEST['id']."'";
										 $var1 = array('A');
										//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
										if (sqlsrv_query($conn, $upsqry1, $var1) )
											 {
												header("Location:divadmin.php?name=$name ");			
											 }
												
									}
								}
							}
						
						}
						
						
						
				
		
				}
	
			}
			else{
			

	 $selqry="select a.c_id,a.result,a.add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."') wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,(SELECT distinct
								NameList=STUFF((SELECT ','+remarks FROM ".REMARKS." WHERE c_id=A.c_id FOR XML PATH('')) , 1 , 1 , '' )
								FROM 
								".REMARKS." A where c_id='".$_REQUEST['id']."'
								  ) as remarks from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id   where a.c_id='".$_REQUEST['id']."' ";
	$query=showDBData($conn,$selqry);
	
	if($query[0]['c_id']==""){
		
		echo "error";
	}else{
		
	//echo $insqry=" insert into ".TESTDETAIL." (c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by,ret_by,ret_on) values     (?,?,?,?,?,?,?,?,?,?,?) ";
	//$var=array($query[0]['c_id'],$query[0]['ans'],$query[0]['res'],$query[0]['remarks'],$query[0]['result'],$query[0]['wr_date'],$query[0]['or_date'],$query[0]['add_date'],$query[0]['add_by'],$byname,$date);
	//print_r($var);
	if($query[0]['wr_date']==''){
		$wr_date='';
	}else{
		$wr_date=$query[0]['wr_date'];
	}
	$insqry=" insert into ".TESTDETAIL." (c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by,ret_by,ret_on) values     (?,?,?,?,?,?,?,?,?,?,?) ";
	$var=array($query[0]['c_id'],number_format($query[0]['ans'],2),number_format($query[0]['res'],2),$query[0]['remarks'],$query[0]['result'],$wr_date,$query[0]['or_date'],$query[0]['add_date'],$query[0]['add_by'],$byname,$date);
	//print_r($var);
	
	
		if (!sqlsrv_query($conn, $insqry, $var) )
		{
			die('Error: ' . sqlsrv_errors());
			
		}else{
		
			echo $sql ="delete  from  ".CREWDETAILS." where c_id='".$_REQUEST['id']."' ";
			$query1=sqlsrv_query($conn,$sql);
			if (!$query1)
			{
				die('Error: ' . sqlsrv_errors());
			}else{
				header("Location:divadmin.php?name=$name ");			
			}
		}
	
	}
	
					//header("Location:divadmin.php?name=$name ");	
			}
	}
	else{
	 $selqry="select a.c_id,a.result,a.add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."') wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,(SELECT distinct
								NameList=STUFF((SELECT ','+remarks FROM ".REMARKS." WHERE c_id=A.c_id FOR XML PATH('')) , 1 , 1 , '' )
								FROM 
								".REMARKS." A where c_id='".$_REQUEST['id']."'
								  ) as remarks from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id   where a.c_id='".$_REQUEST['id']."' ";
	$query=showDBData($conn,$selqry);
	
	if($query[0]['c_id']==""){
		
		echo "error";
	}else{
		
	//echo $insqry=" insert into ".TESTDETAIL." (c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by,ret_by,ret_on) values     (?,?,?,?,?,?,?,?,?,?,?) ";
	//$var=array($query[0]['c_id'],$query[0]['ans'],$query[0]['res'],$query[0]['remarks'],$query[0]['result'],$query[0]['wr_date'],$query[0]['or_date'],$query[0]['add_date'],$query[0]['add_by'],$byname,$date);
	//print_r($var);
	if($query[0]['wr_date']==''){
		$wr_date='';
	}else{
		$wr_date=$query[0]['wr_date'];
	}
	$insqry=" insert into ".TESTDETAIL." (c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by,ret_by,ret_on) values     (?,?,?,?,?,?,?,?,?,?,?) ";
	$var=array($query[0]['c_id'],number_format($query[0]['ans'],2),number_format($query[0]['res'],2),$query[0]['remarks'],$query[0]['result'],$wr_date,$query[0]['or_date'],$query[0]['add_date'],$query[0]['add_by'],$byname,$date);
	//print_r($var);
	
	
		if (!sqlsrv_query($conn, $insqry, $var) )
		{
			die('Error: ' . sqlsrv_errors());
			
		}else{
		
			echo $sql ="delete  from  ".CREWDETAILS." where c_id='".$_REQUEST['id']."' ";
			$query1=sqlsrv_query($conn,$sql);
			if (!$query1)
			{
				die('Error: ' . sqlsrv_errors());
			}else{
				header("Location:divadmin.php?name=$name ");			
			}
		}
	
	}
	
	}


}else{
	header("Location:divadmin.php?name=$name ");
}
?>