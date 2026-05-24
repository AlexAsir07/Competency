<?php  
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$conn=estDBConnForcontinentalwhoswho();

$tech_arr=array(1=>'Cooperation offered to Office in management of vessel. Communication - with Charterers, Owners, Agents, Synergy  ',2=>'Reporting to office - technical / machinery related matters, vessel condition, maintenance, voyage reports, deviations from planned operations, etc.',3=>'Port Operation- Prepare vessel for port arrival, Dealing with Stevedores, Surveyors, PSC inspectors, Security of vessel.',4=>'Control / Update  Survey status / Certificates',5=>'Maintenance-  Vessel seaworthiness, Cosmetic upkeep, Cleanliness and Hygiene on board, PMS compliance..');


$marine_arr=array(1=>'Safety Administration- Quality of Safety committee meetings and reports from vessel',2=>'Navigation: Bridge Team Management, Compliance with and implementation of safe Navigation practices on board',3=>'Port Operations- Moorings, Cargo planning, Cargo / Ballast operations, Initiative to protect Owners interests',4=>'SMM  Compliance with check lists, procedures, PTW system / Preparation of Risk Assessments',5=>'Training of crew on board - Emergency preparedness of vessel, Crew training logs, Drill records,.',6=>'Compliance with regulatory requirements - MARPOL, STCW guidelines, Safety guidelines, Drug and Alcohol policy ...  ',7=>'Inter Departmental Co-operation and relations',8=>'Implementation of QHSE management system on board - Vessel performance vs Company`s KPI',9=>'Discipline',10=>'Punctuality / Time keeping',11=>'Dependability',12=>'Sobriety',13=>'Communication skills',14=>'Comradeship / Helpful',15=>'Ability to perform under pressure / Resilience');


$fpd_arr=array(1=>'Crew Management - Motivation of crew, crew morale, Dealing with Crew grievances.',2=>'Mentoring  Chief Officer, 2nd Officer, 3rd Officer and cadets on board for higher responsibilities.',3=>'Matters of Crew welfare on board are managed well.');






function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

 function tr_fn($tr_val){

$conn=estDBConnForcontinentalwhoswho();

$selQry8="select p_id,
stuff(
(
    select ','+ [tr_id] from  ".TRAINING." where p_id = t.p_id for XML path('')
),1,1,'') as remarks
from (select distinct p_id from  ".TRAINING." where stat='A' and p_id=$tr_val )t";
$query8=showDBData($conn,$selQry8);

//return count($query8);
	
	 $tr_in=str_replace(",","','",$query8[0]['remarks']);
	$selQry9="select * from ".SELECTTRAINING." where stat='A' and id in ('".$tr_in."') ";
	$query9=showDBData( $conn, $selQry9 );
	//return count($query9);
	for($o=0;$o<count($query9);$o++){
		 $trv_arr[]=$query9[$o]['tr_nme'];
	}
	 return $trv_in=implode(",",$trv_arr);
}

function get_t($dtval,$typ){

$conn=estDBConnForcontinentalwhoswho();
$selQry10="select * from ".REMARKS." where stat='A' and p_id=$dtval and type=? /* Param: $typ */ ";
$query10=showDBData( $conn, $selQry10 );
	if(! empty ($query10[0]['id'])){
		//return 1;
		for($c=0;$c<count($query10);$c++){
			$rem_arr[$c+1]=array("val"=>$query10[$c]['val'],"remarks"=>$query10[$c]['remarks']);
		}
		return $rem_arr;
	}else{
		return "";
	}
}

function get_cmt($dtval,$typ,$ud){
	if($typ=='Z'){
		$typ="T','M";
	}
$conn=estDBConnForcontinentalwhoswho();
$selQry11="select * from ".RESULT." where stat='A' and p_id=$dtval and typ_id in ('$typ') and add_by=? /* Param: $ud */ ";
$query11=showDBData( $conn, $selQry11 );
	if($query11[0]['id']!=0){
		//return 1;
		for($c=0;$c<count($query11);$c++){
			$rem_arr[$c]=array("val"=>$query11[$c]['val'],"remarks"=>$query11[$c]['remarks'],"id"=>$query11[$c]['id']);
		}
		return $rem_arr;
	}else{
		return "";
	}

}

function get_cmt1($dtval,$typ){
	if($typ=='Z'){
		$typ="T','M";
	}
$conn=estDBConnForcontinentalwhoswho();
$selQry12="select * from ".RESULT." where stat='A' and p_id=$dtval and typ_id in ('$typ')  ";
$query12=showDBData( $conn, $selQry12 );
	  $ven= $query12[0]['id'];
	if($ven!=0){
		//return 1345;
		for($c=0;$c<count($query12);$c++){
			$rem_arr[$c]=array("val"=>$query12[$c]['val'],"remarks"=>$query12[$c]['remarks'],"id"=>$query12[$c]['id']);
		}
		return $rem_arr;
	}else{
		return "";
	}

}

function get_id($dec,$val,$us){
	$pd_arr=array(1=>"T",2=>"M",3=>"F",4=>"S",5=>"C",7=>"C");
	$d_val=$pd_arr[$val];
	$conn=estDBConnForcontinentalwhoswho();
	$selQry13="select * from ".REMARKS." where stat='A' and p_id=$dec and type=? /* Param: $d_val */ ";
	$query13=showDBData( $conn, $selQry13 );
	if($query13[0]['id']!=''){
		$selQry14="select * from ".REMARKS." where stat='A' and p_id=$dec and type=? /* Param: $d_val */ and add_by=? /* Param: $us */ ";
		$query14=showDBData( $conn, $selQry14 );
		if($query13[0]['id']!=''){
		return "";
		}
		else{
		return 9;
		}
	}else{
		return "";
	}
}


$date = date('Y-m-d H:i:s');
$date1 = date('d-m-Y');

$str = $_REQUEST['id'];
 
//$converter = new Encryption;
//$decoded = $converter->decode($str);
$decoded = my_simple_crypt( $str, 'd' );
$u_t=$_SESSION["uid"];
$add_by=$_SESSION["uname"];

$selQry="select * from ".BASICDETAIL." where id=$decoded ";
$query=showDBData( $conn, $selQry );



$selQry1="select * from ".SIGNOFF." where stat='A'";
$query1=showDBData( $conn, $selQry1 );

$selQry2="select * from ".SELECTTRAINING." where stat='A'";
$query2=showDBData( $conn, $selQry2 );

$selQry3="select * from ".SELECTRESULT." where stat='A'";
$query3=showDBData( $conn, $selQry3 );


$selQry4="select * from ".APPRAISAL." where stat='A' and p_id=$decoded ";
$query4=showDBData( $conn, $selQry4 );


$selQry5="select * from ".REMARKS." where stat='A' and p_id=$decoded ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".TRAINING." where stat='A' and p_id=$decoded ";
$query6=showDBData( $conn, $selQry6 );


$selQry7="select * from ".RESULT." where stat='A' and p_id=$decoded ";
$query7=showDBData( $conn, $selQry7 );

//echo $_SESSION["uid"]."vijay";


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){


	//echo "vijayakumar";
	//echo h(\$_REQUEST['selrank']);
	//print_r($_REQUEST['seltr']);
		$i_rnk=$_REQUEST['selrank'];
		$i_fr_dt=showDate($_REQUEST["datepicker"]);
		$i_to_dt=showDate($_REQUEST["datepicker1"]);
		if($_REQUEST['seltr']!=''){
			$tr_id=implode(",",$_REQUEST['seltr']);
		}else{
			$tr_id=$_REQUEST['seltr'];
		}
		$v_remark=$_REQUEST['vrmk'];
		$f_val=$_REQUEST['selres'];
		$f_remark=$_REQUEST['frmk'];
		$s_remark=$_REQUEST['srmk'];
		$c_remark=$_REQUEST['armk'];
		//echo h(\$_REQUEST["datepicker"])."vijay";
		
		if($u_t==1){
			
			if($query4[0]['id']!=''){
			
			 //$upsqry1="update ".APPRAISAL."  set stat = (?),m_on= (?),m_by=(?) WHERE p_id = $decoded";
			 
			 $upsqry2="update ".REMARKS."  set stat = (?),m_on= (?),m_by=(?) WHERE p_id = $decoded and type='T' ";
			 
			 $upsqry3="update ".RESULT."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='T'";
			 $upsqry4="update ".TRAINING."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='T'";
			 $var1 = array('R',$date,$add_by);
			 $var2 = array('R',$date);
			 //$squry1=sqlsrv_query($conn, $upsqry1, $var1);
			 $squry2=sqlsrv_query($conn, $upsqry2, $var1);
			 $squry3=sqlsrv_query($conn, $upsqry3, $var2);
			 $squry4=sqlsrv_query($conn, $upsqry4, $var2);
			 
			 
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            //if (!sqlsrv_query($conn, $upsqry1, $var1)  && !sqlsrv_query($conn, $upsqry2, $var1) && !sqlsrv_query($conn, $upsqry3, $var2) && !sqlsrv_query($conn, $upsqry4, $var2))
            if ($squry2 && $squry3 && $squry4 )
                 {
					
						//echo "vijay";
							for($i=1;$i<6;$i++){
								$tval=$_REQUEST['ans'.$i];
								$trmk=$_REQUEST['a'.$i];
						
							$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
							$var1 = array($decoded,'T',$tval,$trmk,$add_by,$date,'A',$i);
							$quy1=sqlsrv_query($conn, $insqry1, $var1);
								if($quy1){
									
								}
							}
							
							$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var2 = array($decoded,'T',$v_remark,$add_by,$date,'A');
							$quy2=sqlsrv_query($conn, $insqry2, $var2);
								if($quy2){
									$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
									$var3 = array($decoded,'T',$tr_id,$add_by,$date,'A');
									//print_r($var3);
									$quy3=sqlsrv_query($conn, $insqry3, $var3);
									if($quy3){
									
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
									}
								}				
						
                 }
			
			}else{
			//exit;
					
						//echo "vijay";
							for($i=1;$i<6;$i++){
								$tval=$_REQUEST['ans'.$i];
								$trmk=$_REQUEST['a'.$i];
						
							$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
							$var1 = array($decoded,'T',$tval,$trmk,$add_by,$date,'A',$i);
							$quy1=sqlsrv_query($conn, $insqry1, $var1);
								if($quy1){
									
								}
							}
							
							$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var2 = array($decoded,'T',$v_remark,$add_by,$date,'A');
							$quy2=sqlsrv_query($conn, $insqry2, $var2);
								if($quy2){
									$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
									$var3 = array($decoded,'T',$tr_id,$add_by,$date,'A');
									//print_r($var3);
									$quy3=sqlsrv_query($conn, $insqry3, $var3);
									if($quy3){
									
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
									}
								}				
						
					}
			}
		else if($u_t==2){
			if(get_cmt1($decoded,'M')!=''){
			
			
			 $upsqry2="update ".REMARKS."  set stat = (?),m_on= (?),m_by=(?) WHERE p_id = $decoded and type='M' ";
			 $upsqry3="update ".RESULT."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='M'";
			 $upsqry4="update ".TRAINING."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='M'";
			 $var1 = array('R',$date,$add_by);
			 $var2 = array('R',$date);
			 $squry2=sqlsrv_query($conn, $upsqry2, $var1);
			 $squry3=sqlsrv_query($conn, $upsqry3, $var2);
			 $squry4=sqlsrv_query($conn, $upsqry4, $var2);
					for($i=1;$i<16;$i++){
						$tval=$_REQUEST['mans'.$i];
						$trmk=$_REQUEST['ma'.$i];
				
					$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
					$var1 = array($decoded,'M',$tval,$trmk,$add_by,$date,'A',$i);
					$quy1=sqlsrv_query($conn, $insqry1, $var1);
						if($quy1){
							
						}
					}
					
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'M',$v_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
							$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var3 = array($decoded,'M',$tr_id,$add_by,$date,'A');
							//print_r($var3);
							$quy3=sqlsrv_query($conn, $insqry3, $var3);
							if($quy3){
							
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						}	
			 
			
			}else{
			
			
			
					for($i=1;$i<16;$i++){
						$tval=$_REQUEST['mans'.$i];
						$trmk=$_REQUEST['ma'.$i];
				
					$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
					$var1 = array($decoded,'M',$tval,$trmk,$add_by,$date,'A',$i);
					$quy1=sqlsrv_query($conn, $insqry1, $var1);
						if($quy1){
							
						}
					}
					
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'M',$v_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
							$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var3 = array($decoded,'M',$tr_id,$add_by,$date,'A');
							//print_r($var3);
							$quy3=sqlsrv_query($conn, $insqry3, $var3);
							if($quy3){
							
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						}	
					}			
			}
		else if($u_t==3){
			if(get_cmt1($decoded,'F')!=''){
			
			 $upsqry2="update ".REMARKS."  set stat = (?),m_on= (?),m_by=(?) WHERE p_id = $decoded and type='F' ";
			 $upsqry3="update ".RESULT."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='F'";
			 $upsqry4="update ".TRAINING."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='F'";
			 $var1 = array('R',$date,$add_by);
			 $var2 = array('R',$date);
			 $squry2=sqlsrv_query($conn, $upsqry2, $var1);
			 $squry3=sqlsrv_query($conn, $upsqry3, $var2);
			 $squry4=sqlsrv_query($conn, $upsqry4, $var2);
			 
					for($i=1;$i<4;$i++){
						$tval=$_REQUEST['cans'.$i];
						$trmk=$_REQUEST['ca'.$i];
				
					$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
					$var1 = array($decoded,'F',$tval,$trmk,$add_by,$date,'A',$i);
					$quy1=sqlsrv_query($conn, $insqry1, $var1);
						if($quy1){
							
						}
					}
					
					$insqry2="insert into ".RESULT." (p_id,typ_id,val,remarks,add_by,add_on,stat) values (?,?,?,?,?,?,?) ";
					$var2 = array($decoded,'F',$f_val,$f_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
							$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var3 = array($decoded,'F',$tr_id,$add_by,$date,'A');
							//print_r($var3);
							$quy3=sqlsrv_query($conn, $insqry3, $var3);
							if($quy3){
							
								?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						}	
			
			}else{
			
					for($i=1;$i<4;$i++){
						$tval=$_REQUEST['cans'.$i];
						$trmk=$_REQUEST['ca'.$i];
				
					$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
					$var1 = array($decoded,'F',$tval,$trmk,$add_by,$date,'A',$i);
					$quy1=sqlsrv_query($conn, $insqry1, $var1);
						if($quy1){
							
						}
					}
					
					$insqry2="insert into ".RESULT." (p_id,typ_id,val,remarks,add_by,add_on,stat) values (?,?,?,?,?,?,?) ";
					$var2 = array($decoded,'F',$f_val,$f_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
							$insqry3="insert into ".TRAINING." (p_id,typ_id,tr_id,add_by,add_on,stat) values (?,?,?,?,?,?) ";
							$var3 = array($decoded,'F',$tr_id,$add_by,$date,'A');
							//print_r($var3);
							$quy3=sqlsrv_query($conn, $insqry3, $var3);
							if($quy3){
							
								?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						}	
					}	
		}
				
		else if($u_t==4){
			if(get_cmt1($decoded,'S')!=''){
				 $upsqry3="update ".RESULT."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='S'";
				 $var2 = array('R',$date);
				 $squry3=sqlsrv_query($conn, $upsqry3, $var2);
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'S',$s_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						
			}else{
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'S',$s_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
			
			}
			
		}
		
		else if($u_t==5 || $u_t==7){
			if(get_cmt1($decoded,'C')!=''){
				 $upsqry3="update ".RESULT."  set stat = (?),m_on= (?) WHERE p_id = $decoded and typ_id='C'";
				 $var2 = array('R',$date);
				 $squry3=sqlsrv_query($conn, $upsqry3, $var2);
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'C',$c_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
						
			}else{
					$insqry2="insert into ".RESULT." (p_id,typ_id,remarks,add_by,add_on,stat) values (?,?,?,?,?,?) ";
					$var2 = array($decoded,'C',$c_remark,$add_by,$date,'A');
					$quy2=sqlsrv_query($conn, $insqry2, $var2);
						if($quy2){
										?><script>alert('Successfully Entered');
										window.location="sdashboard.php";</script><?php
							}else{
								echo $error="Some error in detail";
							}
			
			}
			
		}
	
	
}
 $selQry7="select b.Fullname,c.name from ".USERASSIGN." a left join ".LOGINDETAILS." b on a.u_id=b.id left  join ".RANK."  c on b.rnk=c.id where  a.p_id=$decoded and a.typ='T' ";
$query7=showDBData( $conn, $selQry7 );

$selQry77="select b.Fullname,c.name from ".USERASSIGN." a left join ".LOGINDETAILS." b on a.u_id=b.id left  join ".RANK."  c on b.rnk=c.id where   a.p_id=$decoded and a.typ='M' ";
$query77=showDBData( $conn, $selQry77 );


$selQry777="select b.Fullname,c.name from ".USERASSIGN." a left join ".LOGINDETAILS." b on a.u_id=b.id left  join ".RANK."  c on b.rnk=c.id where   a.p_id=$decoded and a.typ='F' ";
$query777=showDBData( $conn, $selQry777 );
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script type="text/javascript" src="searchable-option-list-master/sol.js"></script>
	<link rel="stylesheet" href="searchable-option-list-master/sol.css">

  <link rel="stylesheet" href="/resources/demos/style.css">
  <title>E- Appraisal</title>
  
 <style>
	.ontop {
			height: 100%;
			width: 0;
			position: fixed;
			z-index: 1;
			top: 0;
			left: 0;
			background-color: #ECECEC;
			background-color: #ECECEC;
			overflow-x: hidden;
			transition: 0.9s;
			filter: alpha(opacity = 20);	
			}
 </style>
</head>

<body>
	<div id="add_tr" class="ontop" >
				<form class="formadmin" id="formadmin" name="formadmin" method="post"  enctype="multipart/form-data">
  <?php echo csrf_field(); ?>
				<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
				<table width="31%" align="center" border="0" style="margin-top:10%;" >
					<tr height="20%">
						<td width="100%" colspan="2" align="center" style="color:black;"><strong>Add Training</strong></td>
					</tr>
					<tr height="20%">
						<td width="35%" style="color:black;font-weight:bold">Training name</td>
						<td width="65%"><input type="type" name="txttr" id="txttr"  /></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><input type="button"  onclick="addcladbutton('add_tr','txttr')" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" onClick="closeaddbutton('add_tr')"  value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
					</tr>
				</table>
				</form>
			</div>

<div style="width:100%;border:thin;">
<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
<table width="100%" border="0">
  <tr>
    <th scope="col" colspan="8"><img src="img/sy_logo.jpg" height="77" align="left" />&nbsp;
        <div align="center"><b>Performance Appraisal Form</b></div></th>
	 <th scope="col"><a href="sdashboard.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#003399;"><em>back</em></a>&nbsp;|&nbsp;<a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#003399;"><em>Logout</em></a></th>
  </tr>
  <tr>
    <td width="15%">Vessel Name</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $query[0]['vssl'];?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Date</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $date1;?></td>
  </tr>
  <tr>
    <td colspan="9"><b> aa) Purpose of appraisal: </b></td>
  </tr>
  <?php if($query4[0]['p_id']!="" ){ ?>

  <tr>
    <td colspan="3"><select  name="selrank" class="tvk" disabled="disabled" >
					
					<?php  
					for($vjcount=0;$vjcount<count($query1);$vjcount++){   ?>
					<option value="<?php echo attr($query1[$vjcount]['id']); ?>" <?php if($query1[$vjcount]['id']==$query4[0]['pur_app'] ){?> selected="selected"  <?php }?>  ><?php echo $query1[$vjcount]['name']; ?></option>
					<?php    } ?>
    </select></td>
  </tr>
  <tr>
    <td >Period of appraisal</td>
    <td>:</td>
    <td>From :&nbsp;
        <input  type="text" class="tvk" name="datepicker"  value="<?php if($query4[0]['app_fr_dt']!='') { echo get_date($query4[0]['app_fr_dt']); } else { echo $query[0]['fr_dt']; } ?>" readonly="" /></td>
    <td>To :&nbsp;
        <input  type="text" class="tvk" name="datepicker1"  value="<?php  if($query4[0]['app_to_dt']!='') { echo get_date($query4[0]['app_to_dt']); } else { echo $query[0]['to_dt']; } ?>" readonly="" /></td>
  </tr>
  <?php } else{ ?>
  <tr>
    <td colspan="3"><select  name="selrank"  disabled="disabled">
					
					<?php  
					for($vjcount=0;$vjcount<count($query1);$vjcount++){   ?>
					<option value="<?php echo attr($query1[$vjcount]['id']); ?>" <?php if($query1[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query1[$vjcount]['name']; ?></option>
					<?php    } ?>
    </select></td>
  </tr>
  <tr>
    <td >Period of appraisal</td>
    <td>:</td>
    <td>From :&nbsp;
        <input  type="text" name="datepicker"  value="<?php echo get_date($query[0]['fr_dt']); ?>" readonly="" /></td>
    <td>To :&nbsp;
        <input  type="text" name="datepicker1"  value="<?php echo get_date($query[0]['to_dt']); ?>" readonly=""/></td>
  </tr>
  <?php } ?>
  <tr>
    <td >Name of the Appraisee</td>
    <td>:</td>
    <td><?php echo $query[0]['fr_nme'].' '.$query[0]['ls_nme'];?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $query[0]['rnk']; ?></td>
  </tr>
  <tr>
    <td width="15%">Name of the Technical Dept Appraiser</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $query7[0]['Fullname']; ?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $query7[0]['name']; ?></td>
  </tr>
    <tr>
    <td width="15%">Name of the Marine Division Appraiser</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $query77[0]['Fullname']; ?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $query77[0]['name']; ?></td>
  </tr>
    <tr>
    <td width="15%">Name of the Fleet Personal Dept Appraiser</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $query777[0]['Fullname']; ?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $query777[0]['name']; ?></td>
  </tr>
    <tr>
    <td colspan="9"><b> bb)Performance Appraisal of Master:</b><br />aa)Notes for filling Performance Levels:<br />
-	EXCEEDS EXPECTATION	- Performs over and above his job description, takes initiative in next rank job description<br />
-	MEETS EXPECTATION	- Performs as per job description described in SMM<br />
-	UNDER PERFORMANCE	- Needs Motivation / Training / Knowledge<br />
-	UNSUITABLE		- Beyond Motivation / Training / Knowledge level<br />
Notes for filling Explanation:<br />
-	When performance level is mentioned as Under Performance or Unsuitable, the next column should include more detailed remark with evidence or situation.<br />
-	When performance level is marked Under Performance, suggested corrective action / training need to be provided n the space provided in section cc). <br />
</td>
  </tr>
  <tr>
  	<td colspan="9">
		<table border="1" width="100%" style="border:1px solid black;">
			<tr>
				<td width="4%" rowspan="2">S.No</td>
				<td width="33%" rowspan="2">Job Requirement<br />
				  <br />

The items mentioned in this column are directly with reference to job description of Master  as detailed in: 
<b>SMM Chapter 18.10</b>
Appraiser should refer to same for better understanding of appraise s job responsibilities.
			  </td>
				<td  align="center" colspan="4">Performance Level (Tick)				</td>
				<td width="34%" >Explanation			  </td>
			 
			</tr>
			<tr>
				<td width="7%" height="60">Exceeds Expectation</td>
				<td width="8%">Meets Expectation</td>
				<td width="7%">Under Performance</td>
				<td width="7%">Unsuitable</td>
				<td>If performance level has been indicated as
Under Performance or Unsuitable   
Provide a detailed remark with evidence / situation.
</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="6"><b>Technical Department</b></td>
			</tr>
			<?php  $rm_val=get_t($decoded,'T');
				//print_r(get_t($decoded));
			if($query5[0]['id']!="" && get_t($decoded,'T')!="" ){ 
			$a=1;
			for($i=1;$i<6;$i++){
			 //echo "vv".$rm_val[$i]['val']."kk"; 
			 ?>
			<tr class="td">
				<td><?php echo $i; ?></td>
				<td><?php echo $tech_arr[$i]; ?></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a); ?>"   <?php if($rm_val[$i]['val']==1){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+1); ?>"  <?php if($rm_val[$i]['val']==2){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+2); ?>" <?php if($rm_val[$i]['val']==3){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+3); ?>" <?php if($rm_val[$i]['val']==4){?> checked <?php }?> /> </td>
				<td ><textarea class="tvk" id="a<?php echo $i; ?>" name="a<?php echo $i; ?>" style="width:100%" ><?php echo $rm_val[$i]['remarks']; ?></textarea></td>
			</tr>
			<?php  } }  else {
			$a=1;
			for($i=1;$i<6;$i++){ ?>
			<tr class="td">
				<td><?php echo $i; ?></td>
				<td><?php echo $tech_arr[$i]; ?></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a); ?>"   <?php if($_REQUEST['ans'.$i]==1){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+1); ?>"  <?php if($_REQUEST['ans'.$i]==2){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+2); ?>" <?php if($_REQUEST['ans'.$i]==3){?>  checked <?php }?> /></td>
				<td ><input class="tvk" type="radio" id="ans<?php echo $i; ?>" name="ans<?php echo $i; ?>" value="<?php echo attr($a+3); ?>" <?php if($_REQUEST['ans'.$i]==4){?> checked <?php }?> /> </td>
				<td ><textarea class="tvk" id="a<?php echo $i; ?>" name="a<?php echo $i; ?>" style="width:100%" ><?php echo h($_REQUEST['a'.$i]); ?></textarea></td>
			</tr>
			<?php }  }   ?>
			<tr> 
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td colspan="6"><b>Fleet Personal Department</b></td>
			</tr>
			<?php 
			if($query5[0]['id']!="" && get_t($decoded,'F')!="" ){ 
			$a=1; 
			for($j=1;$j<4;$j++){
			  ?>
			<tr>
				<td><?php echo $j; ?></td>
				<td><?php echo $fpd_arr[$j]; ?></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a); ?>" <?php if($query5[$j]['val']==1){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+1); ?>" <?php if($query5[$j]['val']==2){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+2); ?>" <?php if($query5[$j]['val']==3){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+3); ?>" <?php if($query5[$j]['val']==4){?>  checked <?php }?> /></td>
				<td><textarea class="fvk" id="ca<?php echo $j; ?>" name="ca<?php echo $j; ?>" style="width:100%"><?php echo $query5[$k]['remarks'];; ?></textarea></td>
			</tr>
			<?php   }} else{
			
			for($j=1;$j<4;$j++){  ?>
			<tr>
				<td><?php echo $j; ?></td>
				<td><?php echo $fpd_arr[$j]; ?></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a); ?>" <?php if($_REQUEST['cans'.$j]==1){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+1); ?>" <?php if($_REQUEST['cans'.$j]==2){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+2); ?>" <?php if($_REQUEST['cans'.$j]==3){?>  checked <?php }?> /></td>
				<td><input class="fvk" type="radio" id="cans<?php echo $j; ?>" name="cans<?php echo $j; ?>" value="<?php echo attr($a+3); ?>" <?php if($_REQUEST['cans'.$j]==4){?>  checked <?php }?> /></td>
				<td><textarea class="fvk" id="ca<?php echo $j; ?>" name="ca<?php echo $j; ?>" style="width:100%"><?php echo h($_REQUEST['ca'.$j]); ?></textarea></td>
			</tr>
			<?php } }?>
			
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td colspan="6"><b>Marine Division</b></td>
			</tr>
			
			<?php 
			$rmm_val=get_t($decoded,'M');
			if($query5[0]['id']!="" && get_t($decoded,'M')!="" ){ 
			$a=1;
			
			for($k=1;$k<9;$k++){  
			?>
			<tr>
				<td><?php echo $k; ?></td>
				<td><?php echo $marine_arr[$k]; ?></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a); ?>" <?php if($query5[$k]['val']==1){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+1); ?>" <?php if($query5[$k]['val']==2){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+2); ?>" <?php if($query5[$k]['val']==3){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+3); ?>" <?php if($query5[$k]['val']==4){?>  checked <?php }?> /></td>
				<td><textarea class="mvk" id="ma<?php echo $k; ?>" name="ma<?php echo $k; ?>" style="width:100%"><?php echo $rmm_val[$k]['remarks']; ?></textarea></td>
			</tr>
			<?php   } } 
			else{
			$a=1; 
			for($k=1;$k<9;$k++){  ?>
			<tr>
				<td><?php echo $k; ?></td>
				<td><?php echo $marine_arr[$k]; ?></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a); ?>"  <?php if($_REQUEST['mans'.$k]==1){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+1); ?>" <?php if($_REQUEST['mans'.$k]==2){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+2); ?>" <?php if($_REQUEST['mans'.$k]==3){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $k; ?>" name="mans<?php echo $k; ?>" value="<?php echo attr($a+3); ?>" <?php if($_REQUEST['mans'.$k]==4){?>  checked <?php }?> /></td>
				<td><textarea class="mvk" id="ma<?php echo $k; ?>" name="ma<?php echo $k; ?>" style="width:100%"><?php echo h($_REQUEST['ma'.$k]); ?></textarea></td>
			</tr>
			<?php } } ?>
			
			
			
			<tr>
				<td></td>
				<td colspan="6"> Other General Areas<br />
S 	 Satisfactory 		 No issues<br />
N 	 Needs improvement 	 If marked, then please provide reason(s)<br />
</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td>S</td>
				<td>N</td>
				<td colspan="3">If N - Provide a detailed remark with evidence or situation.</td>
			</tr>
			<?php $rm_val=get_t($decoded,'M');
			if($query5[0]['id']!=""  && get_t($decoded,'M')!="" ){ 
			$a=2;
			for($l=9;$l<16;$l++){
			 //echo "vv".$query5[$i]['a_id']."kk".$i; 
			 ?>
			
			
			<tr>
				<td><?php echo $l; ?></td>
				<td><?php echo $marine_arr[$l]; ?></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $l; ?>" name="mans<?php echo $l; ?>" value="<?php echo attr($a); ?>" <?php if($rm_val[$l]['val']==2){?>  checked <?php }?>  /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $l; ?>" name="mans<?php echo $l; ?>" value="<?php echo attr($a+1); ?>" <?php if($rm_val[$l]['val']==3){?>  checked <?php }?> /></td>
				<td colspan="3"><textarea class="mvk" id="ma<?php echo $l; ?>" name="ma<?php echo $l; ?>" style="width:100%"><?php echo $rm_val[$l]['remarks']; ?></textarea></td>
			</tr>
			<?php  } } else { 
			$a=2;
			for($l=9;$l<16;$l++){
			?>
			<tr>
				<td><?php echo $l; ?></td>
				<td><?php echo $marine_arr[$l]; ?></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $l; ?>" name="mans<?php echo $l; ?>" value="<?php echo attr($a); ?>" <?php if($_REQUEST['ans'.$l]==2){?>  checked <?php }?> /></td>
				<td><input class="mvk" type="radio" id="mans<?php echo $l; ?>" name="mans<?php echo $l; ?>" value="<?php echo attr($a+1); ?>"  <?php if($_REQUEST['ans'.$l]==3){?>  checked <?php }?> /></td>
				<td colspan="3"><textarea class="mvk" id="ma<?php echo $l; ?>" name="ma<?php echo $l; ?>" style="width:100%"><?php echo h($_REQUEST['a'.$l]); ?></textarea></td>
			</tr>
			<?php } } ?>
			
		</table>
	</td>
  </tr>

</table>
<!--// training -->
<table width="100%">
	<tr>
		<td>cc)Training needs identified basis above input:</td>
	</tr>
	
	
	<tr>
		<td ><select id="my-select0" name="seltr[]" multiple="multiple" style="width:60%" class="ask">
					<?php  
					for($vmcount=0;$vmcount<count($query2);$vmcount++){   ?>
					<option value="<?php echo attr($query2[$vmcount]['id']); ?>" <?php if($query2[$vmcount]['id']==$_REQUEST['seltr'] ){?> selected="selected" <?php }?> ><?php echo $query2[$vmcount]['tr_nme']; ?></option>
					<?php    } ?>
        </select>
	    </td>
	</tr>
	  
	 <?php  
	  if($query6[0]['p_id']!=''){ ?>
	<tr>
		<td >Marked Trainings:</td>
	</tr>
	<tr>
		<td ><b><?php print_r(tr_fn($query6[0]['p_id']));?></b></td>
	</tr>
	 <?php } ?>
	  
	  
</table>
<!--// vesselsuper remark -->
<table width="100%">
	<tr>
		<td colspan="3">dd) Vessel Superintendent's Comments:</td>
	</tr>
	
	<?php  
	if(get_cmt1($decoded,'Z')!=''){
		//print_r(get_cmt($decoded,'Z',$add_by));
		if(get_cmt($decoded,'Z',$add_by)!=''){
			$cmt_tr=get_cmt($decoded,'Z',$add_by);
			//print_r($cmt_tr); 
	?>
	<tr>
		
	  <td width="100%"><textarea class="vk" id="vrmk" name="vrmk" style="width:100%"><?php echo $cmt_tr[0]['remarks'];  ?></textarea></td>
	</tr>
	<?php  } else{  if($u_t==1 || $u_t==2){ ?>
	<tr>
		
	  <td width="100%"><textarea class="vk" id="vrmk" name="vrmk" style="width:100%"></textarea></td>
	</tr>
	<?php } }
		$cmt_vr=get_cmt1($decoded,'Z');
		//echo count($cmt_vr);
		for($d=0;$d<count($cmt_vr);$d++){
			if($cmt_vr[$d]['id']!=$cmt_tr[0]['id']){
			
	
	?>
	<tr>
		
	  <td width="100%"><textarea class="vk"  style="width:100%" readonly="readonly"><?php echo $cmt_vr[$d]['remarks'];  ?></textarea></td>
	</tr>
	<?php }}} else { 
	?>
	<tr>
		
	  <td width="100%"><textarea class="vk" id="vrmk" name="vrmk" style="width:100%"><?php echo h(\$_REQUEST['vrmk']); ?></textarea></td>
	</tr>
	<?php }
	?>


</table>
<!--// fleet -->
<table width="100%">
	<tr>
		<td >ee) FPD Superintendent's Comments :</td>
	</tr>
	<tr>
		<td colspan="3">Basis above appraisal, would you recommend </td>
	</tr>
	<?php if(get_cmt1($decoded,'F')){ 
		$cmt_fr=get_cmt1($decoded,'F');
		//echo count($cmt_vr);
		
	
	?>
	<tr>
		<td width="33%"><select class="fvk" name="selres" id="selres"  >
                                                  <option value="">Select Result</option>
					<?php  
					for($vkcount=0;$vkcount<count($query3);$vkcount++){   ?>
					<option value="<?php echo attr($query3[$vkcount]['id']); ?>" <?php if($query3[$vkcount]['id']==$cmt_fr[0]['val'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vkcount]['name']; ?></option>
					<?php    } ?>
	  
	  </select></td>
	  <td width="7%">Comment :</td>
	  <td width="60%"><textarea class="fvk" id="frmk" name="frmk" style="width:100%"><?php echo $cmt_fr[0]['remarks'];  ?></textarea></td>
	</tr>
	<?php } else { ?>
	<tr>
		<td width="33%"><select class="fvk" name="selres" id="selres"  >
                                                  <option value="">Select Result</option>
					<?php  
					for($vkcount=0;$vkcount<count($query3);$vkcount++){   ?>
					<option value="<?php echo attr($query3[$vkcount]['id']); ?>" <?php if($query3[$vkcount]['id']==$_REQUEST['selres'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vkcount]['name']; ?></option>
					<?php    } ?>
	  
	  </select></td>
	  <td width="7%">Comment :</td>
	  <td width="60%"><textarea class="fvk" id="frmk" name="frmk" style="width:100%"><?php echo h(\$_REQUEST['frmk']);  ?></textarea></td>
	</tr>
	<?php } ?>
</table>
<!--// appraise -->
<table width="100%">
	<tr>
		<td >ff) Appraisee's Comments :</td>
	</tr>
	
	<?php  
	if(get_cmt1($decoded,'C')!=''){
		//print_r(get_cmt($decoded,'Z',$add_by));
		if(get_cmt($decoded,'C',$add_by)!=''){
			$cmt_tr=get_cmt($decoded,'C',$add_by);
			//print_r($cmt_tr); 
	?>
	<tr>
		
	  <td width="100%"><textarea class="avk" id="armk" name="armk" style="width:100%"><?php echo $cmt_tr[0]['remarks'];  ?></textarea></td>
	</tr>
	<?php  } else{  if($u_t==1 || $u_t==2){ ?>
	<tr>
		
	  <td width="100%"><textarea class="avk" id="armk" name="armk" style="width:100%"></textarea></td>
	</tr>
	<?php } }
		$cmt_vr=get_cmt1($decoded,'C');
		//echo count($cmt_vr);
		for($d=0;$d<count($cmt_vr);$d++){
			if($cmt_vr[$d]['id']!=$cmt_tr[0]['id']){
			
	
	?>
	<tr>
		
	  <td width="100%"><textarea class="avk"  id="armk" name="armk" style="width:100%" readonly="readonly"><?php echo $cmt_vr[$d]['remarks'];  ?></textarea></td>
	</tr>
	<?php }}} else { 
	?>
	<tr>
		
	  <td width="100%"><textarea class="avk" id="armk" name="armk" style="width:100%"><?php echo h(\$_REQUEST['vrmk']); ?></textarea></td>
	</tr>
	<?php }
	?>
</table>
<!--// senior -->
<table width="100%">
	<tr>
		<td >gg)Senior management remarks ( if any ):</td>
	</tr>
	
	<?php  
	if(get_cmt1($decoded,'S')!=''){
		//print_r(get_cmt($decoded,'Z',$add_by));
		if(get_cmt($decoded,'S',$add_by)!=''){
			$cmt_tr=get_cmt($decoded,'S',$add_by);
			//print_r($cmt_tr); 
	?>
	<tr>
		
	  <td width="100%"><textarea class="svk" id="srmk" name="srmk" style="width:100%"><?php echo $cmt_tr[0]['remarks'];  ?></textarea></td>
	</tr>
	<?php  } else{  if($u_t==1 || $u_t==2){ ?>
	<tr>
		
	  <td width="100%"><textarea class="svk" id="srmk" name="srmk" style="width:100%"></textarea></td>
	</tr>
	<?php } }
		$cmt_vr=get_cmt1($decoded,'S');
		//echo count($cmt_vr);
		for($d=0;$d<count($cmt_vr);$d++){
			if($cmt_vr[$d]['id']!=$cmt_tr[0]['id']){
			
	
	?>
	<tr>
		
	  <td width="100%"><textarea class="svk" id="srmk" name="srmk"  style="width:100%" readonly="readonly"><?php echo $cmt_vr[$d]['remarks'];  ?></textarea></td>
	</tr>
	<?php }}} else { 
	?>
	<tr>
		
	  <td width="100%"><textarea class="svk" id="srmk" name="srmk" style="width:100%"><?php echo h(\$_REQUEST['vrmk']); ?></textarea></td>
	</tr>
	<?php }
	?>
	
	
</table>

<div align="center">
<?php  print_r(get_id($decoded,$u_t,$add_by));
if(get_id($decoded,$u_t,$add_by)==''){ ?>
<input type="button" value="Submit" align="middle" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer; " onClick="return callAddValidFun();"  />
<?php }?>
</div>
</form>
</div>
</body>
</html>
<script type="text/javascript">
    $(function() {
	var rid=<?php echo $_SESSION["uid"]; ?>;
	//techincal
	if(rid==1){
		$(".fvk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		
		$('#my-select').searchableOptionList();
		$( "#datepicker" ).datepicker({
			changeMonth:true,
			changeYear:true,
			yearRange:"-30:+30",
			dateFormat:"dd/mm/yy"
		});
		$( "#datepicker1" ).datepicker({
			changeMonth:true,
			changeYear:true,
			yearRange:"-30:+30",
			dateFormat:"dd/mm/yy"
		});
		
	}
	//Marine
	else if(rid==2){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
	}
	//Fleet
	else if(rid==3){
	
		$(".tvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	//senior
	else if(rid==4){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	//appraisee
	else if(rid==5){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}//admin
	else if(rid==6){
	
	}//for appraisee
	else if(rid==7){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	
	
	
	
        // initialize sol
		$('#my-select0').searchableOptionList();
		
	
	
  });
  		function pop3(div) {
				//document.getElementById(div).style.display = 'block';
				document.getElementById(div).style.width = "100%";
			//alert(div);	

		}
		function closeaddbutton(div){
			document.getElementById(div).style.width = "0%";
			//alert('vijay');	
		}
		function addcladbutton(div1,div2){
			//document.getElementById(div1).style.width = "0%";
			//alert('vijay');	
			var tid=document.getElementById(div2).value;
			$.ajax({
				url : "adddetails.php",
				data : { "tid":tid},
				type : "POST",
				datatype: "json",
				success: function(data){
				//var obj = JSON.parse(data);
				//alert(obj.dat);			
			//$('<option>').val('40').text('999').appendTo('#my-select0');	
			document.getElementById(div1).style.width = "0%";			
				}
				
						});

			//alert(number);
		}

  		function callAddValidFun(){
		
				var date1 = $("#datepicker").val();
				var date2 = $("#datepicker1").val();
				var res = $("#selres").val();
				var rnk = $("#selrank").val();
				
				var vrem = $("#vrmk").val();
				var frem = $("#frmk").val();
				var arem = $("#armk").val();
				var srem = $("#srmk").val();
				
				
				var rid=<?php echo $_SESSION["uid"]; ?>;
				if(rid==1){
				
					if(date1 === '') {
						//alert(today);
						alert('Please enter From Date');
						$("#datepicker").focus();
					}
					else if(date2 === '') {
						//alert(today);
						alert('Please enter To Date');
						$("#datepicker1").focus();
					}
					else if(rnk === '') {
						alert('Please select Sign-off reason');
						$("#selrank").focus();
					}				
				
					else if(vrem === '') {
						alert('Please give your comments');
						$("#vrmk").focus();
					}
					else{				
					var tempVar = false;
					for(za=1; za<6; za++) {
							var thing = "ans"+za;
							var something = "#a"+za;
							var otherthing = $( "input[name='"+thing+"']:checked").val();
							var everything = $( "input[name='"+thing+"']:checked").length;
							var somethingelse = $(something).val();
							//alert(za);
							//alert(everything);
							//alert(somethingelse);
							if ((everything == 0) || ((otherthing == 3 || otherthing == 4 )  && somethingelse == ''))
							{
								alert("Please select/explain");
								//document.frm.somethingelse.focus()
								$(something).focus();
								tempVar = true;
								break;
								//return false;
							}	
						}
						
						
							 if(!tempVar){
							$("#lodingDivId").show();
							$("#submitDivId").hide();
							$("#hdnFrmEditAction").val("AddCompleted")
							document.frmAdd.submit();
							}
						}
	//					$("#lodingDivId").show();
	//					$("#submitDivId").hide();
	//					$("#hdnFrmEditAction").val("AddCompleted")
	//					document.frmAdd.submit();
				}
				if(rid==2){
					 if(vrem === '') {
						alert('Please give your comments');
						$("#vrmk").focus();
					}
					else{		
						var tempVar = false;
						for(za=1; za<16; za++) {
								var thing = "mans"+za;
								var something = "#ma"+za;
								var otherthing = $( "input[name='"+thing+"']:checked").val();
								var everything = $( "input[name='"+thing+"']:checked").length;
								var somethingelse = $(something).val();
								//alert(za);
								//alert(everything);
								//alert(somethingelse);
								if ((everything == 0) || ((otherthing == 3 || otherthing == 4 )  && somethingelse == ''))
								{
									alert("Please select/explain");
									//document.frm.somethingelse.focus()
									$(something).focus();
									tempVar = true;
									break;
									//return false;
								}	
							}
							
							if(!tempVar){
							$("#lodingDivId").show();
							$("#submitDivId").hide();
							$("#hdnFrmEditAction").val("AddCompleted")
							document.frmAdd.submit();
							}
						}
				}
				if(rid==3){
					 if(frem === '') {
						alert('Please give your comments');
						$("#frmk").focus();
					}	
					else if(res === '') {
						alert('Please select result');
						$("#selres").focus();
					}
					else{				
						var tempVar = false;
						for(za=1; za<4; za++) {
								var thing = "cans"+za;
								var something = "#ca"+za;
								var otherthing = $( "input[name='"+thing+"']:checked").val();
								var everything = $( "input[name='"+thing+"']:checked").length;
								var somethingelse = $(something).val();
								//alert(za);
								//alert(everything);
								//alert(somethingelse);
								if ((everything == 0) || ((otherthing == 3 || otherthing == 4 )  && somethingelse == ''))
								{
									alert("Please select/explain");
									//document.frm.somethingelse.focus()
									$(something).focus();
									tempVar = true;
									break;
									//return false;
								}	
							}
							
							if(!tempVar){
							$("#lodingDivId").show();
							$("#submitDivId").hide();
							$("#hdnFrmEditAction").val("AddCompleted")
							document.frmAdd.submit();
							}
						}
				
				}
				if(rid==4){
					 if(srem === '') {
						alert('Please give your comments');
						$("#srmk").focus();
					}else{
							$("#lodingDivId").show();
							$("#submitDivId").hide();
							$("#hdnFrmEditAction").val("AddCompleted")
							document.frmAdd.submit();
					}	
				}
				if(rid==5 || rid==7){
					 if(arem === '') {
						alert('Please give your comments');
						$("#armk").focus();
					}else{
							$("#lodingDivId").show();
							$("#submitDivId").hide();
							$("#hdnFrmEditAction").val("AddCompleted")
							document.frmAdd.submit();
					
					}	
				}
				
		}

  </script>
