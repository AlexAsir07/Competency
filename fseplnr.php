<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File

ini_set('max_input_vars','20000' );
error_reporting(E_ERROR | E_PARSE);
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$cur_date = date('Y-m-d');
$st_arr=array(9,10,11,12,13,14,15,16,30,19,20,21,22,25);
function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}
function get_st($val){
	$conn=estDBConnForcontinentalwhoswho();
	if($val!=''){
	 $selQry6="select name from ".FLAGSTATUS." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
	}else{
	return "";
	}
}
function get_nm($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select name from ".ENDORSEMENT." where stat='A' and id in ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			for($iss=0;$iss<count($query6);$iss++){
				 $vss[]=$query6[$iss]['name'];
			}
			return implode(",",$vss);
	}else{
	return "";
	}
}
function get_nm1($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select name from ".ENDORSEMENT." where stat='A' and id in ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			for($iss=0;$iss<count($query6);$iss++){
				 $vss[]=$query6[$iss]['name'];
			}
			return implode(";",$vss);
	}else{
	return "";
	}
}
function get_rnm($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select name from ".VISAOFFICE." where stat='1' and id = ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			
			return $query6[0]['name'];
	}else{
	return "";
	}
}
function get_curr($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select currency as name from ".FLAG." where stat='A' and id = ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			
			return $query6[0]['name'];
	}else{
	return "";
	}
}
function get_vendor($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select vendor_code as name from ".FLAG." where stat='A' and id = ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			
			return $query6[0]['name'];
	}else{
	return "";
	}
}
function dt_diff($date){
	$cur_date = date('Y-m-d');
	//return $date;
	$date1=date_create($date);
	$date2=date_create($cur_date);
	$diff=date_diff($date1,$date2);
	return $diff->format("%a");
	
}
//echo dt_diff('2021-10-01');

$selQry5="select * from ".FLAGNAME." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".PIC." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry8="select * from ".ENDORSEMENT." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

 $selQry9="select * from ".FLAGSTATUS." where stat=1  ";
$query9=showDBData( $conn, $selQry9 );

 $selQry10="select * from ".VISAOFFICE." where stat=1 order by name asc";
$query10=showDBData( $conn, $selQry10 );

$selQry11="SELECT  vssl as vssl_name    FROM ".FSE." where  vssl !='' and vssl not like '%EX-%'   group by vssl order by vssl asc";
$query11=showDBData( $conn, $selQry11 );

$selQry66="select * from ".POPIC." where stat='A' ";
$query66=showDBData( $conn, $selQry66 );



function get_id($date){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 c_id from ".CREWVIEW." where crew_id='".$date."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['c_id'];
}

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   $date = date_format($date, 'd/m/Y');
		if($date=='01/01/1900'){
			return ""; 
		}else{
			return $date; 
		}
   }
}
function get_date1($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-m-Y');
   }
}
$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	
	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.cr_cd like '%" .($_REQUEST["txtcrwid"])."%')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.name like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvs"]) && $_REQUEST["selvs"]!="" ){
		$conidition.=" AND( a.flag = '" .($_REQUEST["selvs"])."')";
	}
	if(isset($_REQUEST["selinv"]) && $_REQUEST["selinv"]!="" ){
		$conidition.=" AND( a.inv is " .$_REQUEST["selinv"].")";
	}
	if(isset($_REQUEST["selftg"]) && $_REQUEST["selftg"]!="" ){
		$conidition.=" AND( a.fast_tr = " .$_REQUEST["selftg"].")";
	}
	
	if(isset($_REQUEST["selvsl"]) && $_REQUEST["selvsl"]!="" ){
		$conidition.=" AND( a.ty_ed = '" .addslashes($_REQUEST["selvsl"])."')";
	}
	
	if(isset($_REQUEST["selvessel"]) && $_REQUEST["selvessel"]!="" ){
		$conidition.=" AND( a.vssl like '%" .($_REQUEST["selvessel"])."%')";
	}
	
	if(isset($_REQUEST["selreq"]) && $_REQUEST["selreq"]!="" ){
		$conidition.=" AND( a.man_pic = '" .($_REQUEST["selreq"])."')";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		$conidition.=" AND( a.status = '" .addslashes($_REQUEST["selst"])."'  or a.status1 = '" .addslashes($_REQUEST["selst"])."' or a.status2 = '" .addslashes($_REQUEST["selst"])."')";
	}
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( a.pic = '" .($_REQUEST["selpic"])."')";
	}
	if(isset($_REQUEST["selpicpo"]) && $_REQUEST["selpicpo"]!="" ){
		$conidition.=" AND( a.pic_po = '" .($_REQUEST["selpicpo"])."')";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( CONVERT(date,a.doa) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( CONVERT(date,a.f_trm) = '" .showDate($_REQUEST["datepicker1"])."')";
	}
	
	if(isset($_REQUEST["txtsjobid"]) && $_REQUEST["txtsjobid"]!="" ){
		$conidition.=" AND( a.qut_num like '%" .addslashes($_REQUEST["txtsjobid"])."%')";
	}
	if(isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]!="" && isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]!="" ){
		$conidition.=" AND( CONVERT(date,a.add_on) between '" .showDate($_REQUEST["datepicker3"])."' and  '" .showDate($_REQUEST["datepicker4"])."' )";
	}
	if(isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]!=""  && isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]==""){
		$conidition.=" AND( CONVERT(date,a.add_on) = '" .showDate($_REQUEST["datepicker3"])."')";
	}
	if(isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]!=""  && isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]==""){
		$conidition.=" AND( CONVERT(date,a.add_on) = '" .showDate($_REQUEST["datepicker4"])."')";
	}

	
	
	
           $selQry="SELECT distinct top 5000 a.id,a.cr_cd,a.name,a.l_name,a.rnk,a.vssl,a.flag,a.ty_ed,a.doa,a.ex_cra,a.f_trm,a.status,a.sft_vssl,a.rft_vssl,a.pic,a.pic_po,a.stat,a.rem,c.name as flg,a.qut_num,a.amt,f.name as status1,g.name as status2,h.name as status3,a.doj,a.man_pic,a.add_on,a.cost,a.acc_ver,a.inv,a.inv_num,a.inv_dt,d.owner,d.address,a.cre_stat,a.cre_serial,a.cre_amt,a.cre_dt,a.ser_ch,a.po FROM ".FSE." a  left join  ".FLAGNAME." c on a.flag=c.id   
left join ".FLAGSTATUS." f on a.status1=f.id
left join ".FLAGSTATUS." g on a.status2=g.id
left join ".FLAGSTATUS." h on a.status3=h.id
	   left join ".FLAGVESSEL." d on a.vssl=d.name  where a.id !='' and a.stat='A' $conidition order by a.id desc";
	  
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
//echo "vijay";

error_reporting(E_ERROR | E_PARSE);
//Enter the headings of the excel columns
$contents="Job ID,DOR,Requester,Code,Crewname,Rank,Operational Status,Flag Status,Delivery Status,Vessel,Flag,DOJ,Type of Endorsement,Date of Application,Expiry of CRA,Handed over to team,Accountability,PO Accountability,PO Number,Cost,Currency,Vendor Code,Invoice Amount,Invoice Number,Invoice Date,Credit Date,Credit Amount,Credit Serial,Credit Status,Owner,Address,Invoice Status\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){

$contents.=trim($getlvlResArr[$iCount]['qut_num']).",";
$contents.=date_format($getlvlResArr[$iCount]['add_on'],'d/M/Y').",";
$contents.=trim(get_rnm($getlvlResArr[$iCount]["man_pic"])).",";
$contents.=trim($getlvlResArr[$iCount]['cr_cd']).",";	

$contents.=str_replace(",","",trim($getlvlResArr[$iCount]['name'])).",";

$contents.=trim($getlvlResArr[$iCount]['rnk']).",";
$contents.=trim($getlvlResArr[$iCount]["status1"]).",";
$contents.=trim($getlvlResArr[$iCount]["status2"]).",";
$contents.=trim($getlvlResArr[$iCount]["status3"]).",";
$contents.=trim($getlvlResArr[$iCount]['vssl']).",";
$contents.=trim($getlvlResArr[$iCount]['flg']).",";

if($getlvlResArr[$iCount]['doj']!=''){
	$doj1= date_format($getlvlResArr[$iCount]['doj'],'d/M/Y');
}else{
	$doj1="";
}

$contents.=$doj1.",";

$contents.=trim(get_nm1($getlvlResArr[$iCount]["ty_ed"])).",";

if($getlvlResArr[$iCount]['doa']!=''){
	$da= date_format($getlvlResArr[$iCount]['doa'],'d/M/Y');
}else{
	$da="";
}
$contents.=$da.",";
if($getlvlResArr[$iCount]['ex_cra']!=''){
	$da1= date_format($getlvlResArr[$iCount]['ex_cra'],'d/M/Y');
}else{
	$da1="";
}

$contents.=$da1.",";
if($getlvlResArr[$iCount]['sft_vssl']!=''){
	$da2= date_format($getlvlResArr[$iCount]['sft_vssl'],'d/M/Y');
}else{
	$da2="";
}

$contents.=$da2.",";



$contents.=trim($getlvlResArr[$iCount]['pic']).",";
$contents.=trim($getlvlResArr[$iCount]['pic_po']).",";
$contents.=trim($getlvlResArr[$iCount]['po']).",";
$contents.=trim($getlvlResArr[$iCount]['cost']).",";
$contents.="USD,";
$contents.="Big Waves,";
$contents.=($getlvlResArr[$iCount]['amt']+$getlvlResArr[$iCount]['ser_ch']).",";
$contents.=($getlvlResArr[$iCount]['inv_num']).",";
if($getlvlResArr[$iCount]['inv_dt']!=''){
	$da3= date_format($getlvlResArr[$iCount]['inv_dt'],'d/M/Y');
}else{
	$da3="";
}
$contents.=$da3.",";
$st= "";
if($getlvlResArr[$iCount]["status2"] !=null && in_array($getlvlResArr[$iCount]["status2"],$st_arr) ){


if(($getlvlResArr[$iCount]["acc_ver"]=='' || $getlvlResArr[$iCount]["acc_ver"]==0 || $getlvlResArr[$iCount]["acc_ver"]==null) && ($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)){
	$st= "Need To Verify";

}
}
if($getlvlResArr[$iCount]['cre_dt']!=''){
	$das= date_format($getlvlResArr[$iCount]['cre_dt'],'d/M/Y');
}else{
	$das="";
}
$contents.=$das.",";
$contents.=trim($getlvlResArr[$iCount]['cre_amt']).",";
$contents.=trim($getlvlResArr[$iCount]['cre_serial']).",";
$contents.=trim($getlvlResArr[$iCount]['cre_stat']).",";
$contents.=str_replace(",","",trim($getlvlResArr[$iCount]['owner'])).",";
$contents.=str_replace(",","",trim($getlvlResArr[$iCount]['address'])).",";
$contents.=($st)."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=fsedata-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	
	

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.cr_cd like '%" .($_REQUEST["txtcrwid"])."%')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.name like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvs"]) && $_REQUEST["selvs"]!="" ){
		$conidition.=" AND( a.flag = '" .($_REQUEST["selvs"])."')";
	}
	
	
	if(isset($_REQUEST["selvsl"]) && $_REQUEST["selvsl"]!="" ){
		$conidition.=" AND( a.ty_ed = '" .addslashes($_REQUEST["selvsl"])."')";
	}
	
	if(isset($_REQUEST["selvessel"]) && $_REQUEST["selvessel"]!="" ){
		$conidition.=" AND( a.vssl like '%" .($_REQUEST["selvessel"])."%')";
	}
	if(isset($_REQUEST["selinv"]) && $_REQUEST["selinv"]!="" ){
		$conidition.=" AND( a.inv is " .$_REQUEST["selinv"].")";
	}
	if(isset($_REQUEST["selftg"]) && $_REQUEST["selftg"]!="" ){
		$conidition.=" AND( a.fast_tr = " .$_REQUEST["selftg"].")";
	}
	
	if(isset($_REQUEST["selreq"]) && $_REQUEST["selreq"]!="" ){
		$conidition.=" AND( a.man_pic = '" .($_REQUEST["selreq"])."')";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		$conidition.=" AND( a.status = '" .addslashes($_REQUEST["selst"])."'  or a.status1 = '" .addslashes($_REQUEST["selst"])."' or a.status2 = '" .addslashes($_REQUEST["selst"])."')";
	}
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( a.pic = '" .($_REQUEST["selpic"])."')";
	}
	if(isset($_REQUEST["selpicpo"]) && $_REQUEST["selpicpo"]!="" ){
		$conidition.=" AND( a.pic_po = '" .($_REQUEST["selpicpo"])."')";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( CONVERT(date,a.doa) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( CONVERT(date,a.f_trm) = '" .showDate($_REQUEST["datepicker1"])."')";
	}
	
	if(isset($_REQUEST["txtsjobid"]) && $_REQUEST["txtsjobid"]!="" ){
		$conidition.=" AND( a.qut_num like '%" .addslashes($_REQUEST["txtsjobid"])."%')";
	}
	if(isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]!="" && isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]!="" ){
		$conidition.=" AND( CONVERT(date,a.add_on) between '" .showDate($_REQUEST["datepicker3"])."' and  '" .showDate($_REQUEST["datepicker4"])."' )";
	}
	if(isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]!=""  && isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]==""){
		$conidition.=" AND( CONVERT(date,a.add_on) = '" .showDate($_REQUEST["datepicker3"])."')";
	}
	if(isset($_REQUEST["datepicker4"]) && $_REQUEST["datepicker4"]!=""  && isset($_REQUEST["datepicker3"]) && $_REQUEST["datepicker3"]==""){
		$conidition.=" AND( CONVERT(date,a.add_on) = '" .showDate($_REQUEST["datepicker4"])."')";
	}

	
	}
	
           $selQry="SELECT top 2500 a.id,a.cr_cd,a.name,a.l_name,a.rnk,a.vssl,a.flag,a.ty_ed,a.doa,a.ex_cra,a.f_trm,a.status,a.sft_vssl,a.rft_vssl,a.pic,a.pic_po,a.stat,a.rem,c.name as flg,a.qut_num,a.status1,a.status2,a.status3,a.doj,a.man_pic,a.add_on,a.cost,a.acc_ver,a.inv,a.cre_stat,a.cre_serial FROM ".FSE." a  left join  ".FLAGNAME." c on a.flag=c.id   
	  where a.id !='' and a.stat='A' $conidition order by a.id desc";
	  
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );

	
 $selQry111="SELECT count(a.id) total_cnt FROM ".FSE." a  
	  where a.id !='' and a.stat='A' $conidition ";
	  
$getlvlResArr1=showDBData( $conn, $selQry111 );
$params1 = array();
$options1 =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt1 = sqlsrv_query( $conn, $selQry111 , $params1, $options1 );




//echo get_training('1,2,3,4');

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<link rel="icon" type="image/ico" href="./images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
<script>
  $(function() {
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
    $( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker3" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker4" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	
  });
  </script>
  <style>
  .table_th{
  	font-weight:bold;
  }
  
  </style>
</head>
<body bgcolor="#ECECEC">
	<table width="100%" border="0" cellspacing="0" cellpadding="0" >
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1></td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
						<td height="32" align="center" class="logotitle">&nbsp;</td>
					    <td align="right" style="padding-right:10px;"><a href="./divadmin.php" class="addlink" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Home</em></a> | <a href="./logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td  align="center" valign="top">
				<table width="100%" border="0">
					  <tr>
						<td>
							<table width="100%" border="1">
								<tr>
								
									<td width="100%" valign="top">	
										<table width="100%" align="right" border="0">
											<tr>
												<td align="left"><b>Flag State Endorsement:</b></td>
											</tr>
											
											<?php
											if($succMsgVal!=""){?>
											<tr>
												<td align="center" valign="middle" class="succMag"><?php echo $succMsgVal;?></td>
											</tr>
											<?php
											}?>
											<tr>
												<td  align="center"></td>
											</tr>
											<tr>
												<td align="center">
													<form name="frmstate" id="frmstate" class="form login" method="post">
  <?php echo csrf_field(); ?>
													<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
													<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" />
														<table width="100%" border="0">
															<tr>
																<td width="84%" align="center">
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Window </td>
																		</tr>
																		<tr>
																			
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Crewname</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Code</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo h(\$_REQUEST['txtcrwid']);?>" ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
																				<option value="">Select Rank</option>
																				<?php  
																					  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
																				<option value="<?php echo attr($query7[$vjcount]['rank']); ?>" <?php if($query7[$vjcount]['rank']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																		</tr>
																		<tr>
																			
																			
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Flag</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selrank" name="selvs" id="selvs"  >
                                                                              <option value="">Select Flag</option>
																			 
                                                                              <?php  
																					  for($vlcount=0;$vlcount<count($query5);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query5[$vlcount]['id']); ?>" <?php if($query5[$vlcount]['id']==$_REQUEST['selvs'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vlcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Type of Endorsement </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="18%" align="left" valign="middle"><select class="selrank" name="selvsl" id="selvsl"  >
                                                                            <option value="">Select Type</option>
                                                                            <?php  
																					 for($vmcount=0;$vmcount<count($query8);$vmcount++){   ?>                                            <option value="<?php echo attr($query8[$vmcount]['id']); ?>" <?php if($query8[$vmcount]['id']==$_REQUEST['selvsl'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vmcount]['name']; ?></option>                                            <?php    } ?>
                                                                          </select ></td>
																		  <td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="18%" align="left" valign="middle"><select class="selrank" name="selvessel" id="selvessel"  >
                                                                            <option value="">Select</option>
                                                                            <?php  
																					 for($vwcount=0;$vwcount<count($query11);$vwcount++){   ?>                                            <option value="<?php echo attr($query11[$vwcount]['vssl_name']); ?>" <?php if($query11[$vwcount]['vssl_name']==$_REQUEST['selvessel'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vwcount]['vssl_name']; ?></option>                                            <?php    } ?>
                                                                          </select ></td>
																		</tr>
																		<tr>
																			
																			
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">PIC</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selpic" name="selpic" id="selpic"  >
                                                                              <option value="">Select</option>
																			 
                                                                              <?php  
																					  for($vgcount=0;$vgcount<count($query6);$vgcount++){   ?>
                                                  <option value="<?php echo attr($query6[$vgcount]['name']); ?>" <?php if($query6[$vgcount]['name']==$_REQUEST['selpic'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vgcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select ></td>
																			
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">PO PIC</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selpicpo" name="selpicpo" id="selpicpo"  >
                                                                              <option value="">Select</option>
																			 
                                                                              <?php  
																					  for($vxcount=0;$vxcount<count($query66);$vxcount++){   ?>
                                                  <option value="<?php echo attr($query66[$vxcount]['name']); ?>" <?php if($query66[$vxcount]['name']==$_REQUEST['selpicpo'] ){?> selected="selected" <?php }?> ><?php echo $query66[$vxcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select ></td>
<td width="13%" height="39" align="left" valign="middle" class="add_title">Date of Application </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
<td width="18%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td></td>																		
																			
																		</tr>
																		<tr>
																		<td width="13%" height="39" align="left" valign="middle" class="add_title">Receipt of Full Term</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
<td width="18%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1" value="<?php echo h(\$_REQUEST['datepicker1']);?>" ></td></td>
									<td width="9%" height="39" align="left" valign="middle" class="add_title">Status</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selst" name="selst" id="selst" style="width: 150px;" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query9);$vecount++){   ?>                                            <option value="<?php echo attr($query9[$vecount]['id']); ?>" <?php if($query9[$vecount]['id']==$_REQUEST['selst'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													<td width="9%" height="39" align="left" valign="middle" class="add_title">Requester</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selreq" name="selreq" id="selreq" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query10);$vecount++){   ?>                                            <option value="<?php echo attr($query10[$vecount]['id']); ?>" <?php if($query10[$vecount]['id']==$_REQUEST['selreq'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
</tr>
		
<tr>

<td width="9%" height="39" align="left" valign="middle" class="add_title">Job ID</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtsjobid" name="txtsjobid" value="<?php echo h(\$_REQUEST['txtsjobid']);?>" ></td>
<td width="13%" height="39" align="left" valign="middle" class="add_title">Date of Request From</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
<td width="18%" align="left" valign="middle"><input type="text" id="datepicker3" name="datepicker3" value="<?php echo h(\$_REQUEST['datepicker3']);?>" ></td>
<td width="13%" height="39" align="left" valign="middle" class="add_title">Date of Request To</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
<td width="18%" align="left" valign="middle"><input type="text" id="datepicker4" name="datepicker4" value="<?php echo h(\$_REQUEST['datepicker4']);?>" ></td>
</tr>
<tr>
			<td width="9%" height="39" align="left" valign="middle" class="add_title">Invoice Created</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selinv" name="selinv" id="selinv" >
													  <option value="">Select</option>
													  <option value="not null" <?php if("not null"==$_REQUEST['selinv'] ){?> selected="selected" <?php }?> >Yes</option> 
													  <option value="null" <?php if("null"==$_REQUEST['selinv'] ){?> selected="selected" <?php }?> >No</option> 
													</select ></td>
					<td width="9%" height="39" align="left" valign="middle" class="add_title">Fasttrack</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selftg" name="selftg" id="selftg" >
													  <option value="">Select</option>
													  <option value="1" <?php if("1"==$_REQUEST['selftg'] ){?> selected="selected" <?php }?> >Yes</option> 
													  <option value="2" <?php if("2"==$_REQUEST['selftg'] ){?> selected="selected" <?php }?> >No</option> 
													</select ></td>
</tr>
																
<tr>
																																														
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;">
					<a href="https://flag.bigwavesinternational.com/"><input name="button" type="button" style="height:28px; width:100px; background-color:#2b9e42; border-color:#2b9e42; color:#FFFFFF; font-weight:bold; cursor:pointer;"  value="Add New" /></a>															
																				
	&nbsp;&nbsp;&nbsp;																			
																				<input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="./images/ajax-loader.gif" /></div></td>
																			</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" align="center" >
																	<table width="100%">
																	<?php if($getlvlResArr[0]["id"]!=""){ ?>
																		<tr>
																			<td align="right">Total Count: <b><?php   echo $getlvlResArr1[0]['total_cnt']; ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="./images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="8%" align="left" valign="middle" class="table_th">Job Id</td>
																			<td width="4%" align="left" valign="middle" class="table_th">DOR</td>
																			<td width="4%" align="left" valign="middle" class="table_th">Requester</td>
																			<td width="4%" align="left" valign="middle" class="table_th">Code</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Status</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Vessel</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Flag</td>
																			<td width="7%" align="left" valign="middle" class="table_th">DOJ</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Type of Endorsement</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Date of Application	</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Expiry of CRA</td>
																			
																			
																			<td width="9%" align="left" valign="middle" class="table_th">Accountability</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Cost</td>
																			<td width="9%" align="left" valign="middle" class="table_th">PO PIC</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Remarks</td>
																		
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Invoice</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
																			
																			?>
																		<tr <?php 
if($getlvlResArr[$iCount]["doa"]>$getlvlResArr[$iCount]["f_trm"]){
if(dt_diff(get_date1($getlvlResArr[$iCount]["doa"]))>60){ ?> bgcolor="red" <?php }} ?>>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["qut_num"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["add_on"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_rnm($getlvlResArr[$iCount]["man_pic"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["cr_cd"]);?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["name"]." ".$getlvlResArr[$iCount]["l_name"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rnk"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_st(max($getlvlResArr[$iCount]["status1"],$getlvlResArr[$iCount]["status2"],$getlvlResArr[$iCount]["status3"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vssl"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["flg"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["doj"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_nm($getlvlResArr[$iCount]["ty_ed"]);   ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["doa"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["ex_cra"]); ?></td>
																			
																			
																			<td align="left" valign="middle" class="table_td"> 
<?php  if($_SESSION["SESS_ADMIN_ID"]==3 || $_SESSION["SESS_ADMIN_ID"]==255 || $_SESSION["SESS_ADMIN_ID"]==260 || $_SESSION["SESS_ADMIN_ID"]==250 || $_SESSION["SESS_ADMIN_ID"]==150){ 
?>
<select class="selpicaj" name="selpicaj" id="selpicaj"  >
                                                                              <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>">Select</option>
																			 
                                                                              <?php  
																					  for($vgcount=0;$vgcount<count($query6);$vgcount++){   ?>
                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":".$query6[$vgcount]['name']); ?>" <?php if($query6[$vgcount]['name']==$getlvlResArr[$iCount]["pic"] ){?> selected="selected" <?php }?> ><?php echo $query6[$vgcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select >
<?php
																			} else { echo ucfirst(strtolower($getlvlResArr[$iCount]["pic"])); }?></td>



																			<td align="left" valign="middle" class="table_td"> <?php if($_SESSION["user"]=='flagacc' || $_SESSION["user"]=='flagacc' || $_SESSION["SESS_ADMIN_ID"]=='3'){ echo $getlvlResArr[$iCount]["cost"]; } else { echo ""; }?></td>
<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["pic_po"]));?></td>																		
																			<td align="left" valign="middle" class="table_td"> 
																			<?php echo $getlvlResArr[$iCount]["rem"]; ?>
																			</td>
													
																			<td width="7%" align="center"  valign="middle" class="table_td">
						<?php if($_SESSION["user"]=='flag' || $_SESSION["user"]=='flagacc' || $_SESSION["SESS_ADMIN_ID"]==3 || $_SESSION["SESS_ADMIN_ID"]==150){?>													     
						<a href="./editfse.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a> <?php if($_SESSION["SESS_ADMIN_ID"]==3){?> <input class="active" type="checkbox" name="active5" id="active5" value="<?php echo attr($getlvlResArr[$iCount]["id"]); ?>" checked="checked" /><?php } } ?> </td>
						<td width="7%" align="center"  valign="middle" class="table_td">
																			<?php if(($_SESSION["user"]=='flagacc' || $_SESSION["SESS_ADMIN_ID"]=='3') && in_array($getlvlResArr[$iCount]["status2"],$st_arr) ) { 
																			
		if(($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)) { 
		 
		 if(($getlvlResArr[$iCount]["acc_ver"]=='' || $getlvlResArr[$iCount]["acc_ver"]==0 || $getlvlResArr[$iCount]["acc_ver"]==null)){?>
																	<p>Need to Verify</p> <?php } else{ ?>
																	<a href="flag_invoice.php?id=<?php echo $getlvlResArr[$iCount]["id"]; ?>" target="_blank">Invoice Create</a> <?php } }else { ?> 
																	<a href="flag_invoice_view.php?id=<?php echo $getlvlResArr[$iCount]["id"]; ?>" target="_blank">Invoice View</a> <?php }  if($getlvlResArr[$iCount]["cre_stat"]==1 ) {  if($getlvlResArr[$iCount]["cre_serial"]=="" )  { ?>
																	<a href="credit_invoice.php?id=<?php echo $getlvlResArr[$iCount]["id"]; ?>" target="_blank"> |   Credit Create</a> 
																	<?php } else { ?>
																	<a href="credit_invoice_view.php?id=<?php echo $getlvlResArr[$iCount]["id"]; ?>" target="_blank"> | Credit View</a>
																		
																	<?php }}}?> 
																			
																			</td>
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="18" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
																	<br /><br />
																	
																</td>
															</tr>
														</table>
													</form>
												</td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					  </tr>
				 </table>
			</td>
		</tr>
		<tr>
			<td>&nbsp;<br>&nbsp;<br></td>
		</tr>
		<tr>
			<td valign="top">&nbsp;<br></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<script language="javascript" type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="fseplnr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				//var date = $("#datepicker").val();
				//if(date === '') {
				//	alert('Please Select Date');
				//	$("#datepicker").focus();
				//}else{

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
					document.frmstate.submit();
				//}
				
		}
		
		
		
		
		function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		$(function(){
	
			$(".active").on('click',function(e){
				
					var check_active = $(this).is(':checked') ? 1 : 0;
					var check_id = $(this).attr('value');

						
					$.ajax({
						url: "slotfseajax.php",
						type: "post",
						data: {id: check_id, active: check_active},
						success: function(response){
							//alert(response);
							if($.trim(response)=="NO"){
								alert('Unauthorised to delete');
								window.location.reload(true);
							}else{
								alert('Updated');
								window.location.reload(true);
							}
							
							//adds the echoed response to our container
							//alert('Updated');
							//window.location.reload(true);
						}
					});				
				
				});

				$('.selpicaj').change(function(){
				$.ajax({
					url: "flg_asng.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						window.location.reload(true);
					}
				});
			});	

		});
		
	</script>
	
</body>
</html>
