<?php

ini_set('max_execution_time', 3000);
error_reporting(0);
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";

$conn=estDBConnForcontinentalwhoswho();
if(isset($_SESSION["SESS_ADMIN_ID"])=="" ){?><script>window.location="index.php";</script><?php }

$cur_date = date('Y-m-d');
$st1_arr=array(6,7,8,9,10);
$st_arr=array(1,2,3,4,5);
function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	
	$encoded = my_simple_crypt( $eval, 'e' );
	return $encoded;

}

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}





 $selQry10="select * from ".VISACOUNTRY." where stat=1 ";
$query10=showDBData( $conn, $selQry10 );

 $selQry6="select * from ".VISALOCATION." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

 $selQry7="select * from ".VISAOFFICE." where stat=1 order by name asc";
$query7=showDBData( $conn, $selQry7 );

 $selQry8="select * from ".VISAREQUEST." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

 $selQry9="select * from ".VISATYPE." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

  $selQry11="select id,name,username from ".USTEAM." where stat='1' ";
$query11=showDBData( $conn, $selQry11 );

 $selQry5="select id,rank as name from ".RANKMASTER." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

 $selQry12="select * from ".VISASTATUS." where stat=1 ";
$query12=showDBData( $conn, $selQry12 );

$selQry13="select * from ".VISAVENDOR." where stat=1 ";
$query13=showDBData( $conn, $selQry13 );

$selQry14="select * from ".VISAMANAGERSTATUS." where stat=1 ";
$query14=showDBData( $conn, $selQry14 );

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}
function get_st($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".VISASTATUS." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	if(isset($_REQUEST["txtname"]) && $_REQUEST["txtname"]!="" ){
		$conidition.=" AND( a.crew_name like '%" .addslashes($_REQUEST["txtname"])."%')";
	}
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( a.man_pic = '" .addslashes($_REQUEST["selpic"])."')";
	}
	
	if(isset($_REQUEST["selrnk"]) && $_REQUEST["selrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrnk"])."')";
	}
	if(isset($_REQUEST["selloc"]) && $_REQUEST["selloc"]!="" ){
		$conidition.=" AND( a.visa_location = '" .addslashes($_REQUEST["selloc"])."')";
	}
	if(isset($_REQUEST["selven"]) && $_REQUEST["selven"]!="" ){
		$conidition.=" AND( a.vendor = '" .($_REQUEST["selven"])."')";
	}
	if(isset($_REQUEST["seltyp"]) && $_REQUEST["seltyp"]!="" ){
		$conidition.=" AND( a.visa_typ = '" .addslashes($_REQUEST["seltyp"])."')";
	}
	if(isset($_REQUEST["selreq"]) && $_REQUEST["selreq"]!="" ){
		$conidition.=" AND( a.visa_req = '" .($_REQUEST["selreq"])."')";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		$conidition.=" AND( a.status = '" .addslashes($_REQUEST["selst"])."'  or a.status1 = '" .addslashes($_REQUEST["selst"])."' or a.status2 = '" .addslashes($_REQUEST["selst"])."')";
	}
	
	
	if(isset($_REQUEST["selpteam"]) && $_REQUEST["selpteam"]!="" ){
		$conidition.=" AND( a.visa_pic = '" .addslashes($_REQUEST["selpteam"])."')";
	}
	if(isset($_REQUEST["selinv"]) && $_REQUEST["selinv"]!="" ){
		$conidition.=" AND( a.inv_num is " .$_REQUEST["selinv"].")";
	}
	if(isset($_REQUEST["selcoun"]) && $_REQUEST["selcoun"]!="" ){
		$conidition.=" AND( a.visa_contry = '" .addslashes($_REQUEST["selcoun"])."')";
	}
	if(isset($_REQUEST["txtsjobid"]) && $_REQUEST["txtsjobid"]!="" ){
		$conidition.=" AND( a.qut like '%" .addslashes($_REQUEST["txtsjobid"])."%')";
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
	
	
	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by a.add_on desc,id desc ";
	}
	
	//if($conidition!=''){
		$selQry="SELECT top 2500 a.*,b.name as vi_country,c.name as vi_location,d.name as mann_pic,e.name as vi_req,f.name as vi_typ,g.name as vi_status,h.name as vi_vendor,i.name process,a.visa_ins,j.name as company FROM ".VISADETAIL." a  left join ".VISACOUNTRY." b on a.visa_contry=b.id  
left join ".VISALOCATION." c on a.visa_location=c.id
left join ".VISAOFFICE." d on a.man_pic=d.id
left join ".VISAREQUEST." e on a.visa_req=e.id
left join ".VISATYPE." f on a.visa_typ=f.id
left join ".VISASTATUS." g on a.status=g.id
left join ".VISAVENDOR." h on a.vendor=h.id
left join ".USTEAM." i on a.edit_by=i.username
left join ".VISACOMPANY." j on a.visa_comp=j.id
  where  a.stat='1' $conidition $conidition1 ";
		$getlvlResArr=showDBData( $conn, $selQry );
		$params = array();
		$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
		$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
		
	
//Enter the headings of the excel columns
$contents="S.No,Job ID,Invoice Number,Request Date,Invoice Date,Company,Client PO,Client Name,Crew ID,Crew Name,Rank,VISA Country,VISA Type,VISA Status,Passport No,Place of Issue,Current Location,PIC Name,PIC Location,Vendor Name,VISA Fees,Processing Fees,Other Fees,VISA Insurance,SGST,CGST,IGST,Total Amount,Manager Approval,Invoice Status\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
	$vst = get_st(max($getlvlResArr[$iCount]["status"],$getlvlResArr[$iCount]["status1"],$getlvlResArr[$iCount]["status2"]));
$contents.=1+$iCount.",";	

$contents.=trim($getlvlResArr[$iCount]['qut']).",";
$contents.=trim($getlvlResArr[$iCount]['inv']).",";
$contents.=trim(get_date($getlvlResArr[$iCount]['add_on'])).",";
$contents.=trim(get_date($getlvlResArr[$iCount]['inv_dt'])).",";
$contents.=trim($getlvlResArr[$iCount]['company']).",";
$contents.=trim($getlvlResArr[$iCount]['po_num']).",";
$contents.=trim($getlvlResArr[$iCount]['mann_pic']).",";
$contents.=trim($getlvlResArr[$iCount]['crew_id']).",";
$contents.=trim(str_replace(","," ",$getlvlResArr[$iCount]['crew_name'])).",";
$contents.=trim(str_replace(","," ",$getlvlResArr[$iCount]['rnk'])).",";
$contents.=trim($getlvlResArr[$iCount]['vi_country']).",";
$contents.=trim($getlvlResArr[$iCount]['vi_typ']).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($vst)).",";
$contents.=trim($getlvlResArr[$iCount]['ppt']).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['poi'])).",";
$contents.=trim($getlvlResArr[$iCount]['crew_loc']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_pic']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_loc']).",";
$contents.=trim($getlvlResArr[$iCount]['vi_vendor']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_ser_cr']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_cn_cr']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_cr']).",";
$contents.=trim($getlvlResArr[$iCount]['visa_ins']).",";
$contents.=trim(($getlvlResArr[$iCount]['visa_cr']+$getlvlResArr[$iCount]['visa_cn_cr'])*0.09).",";
$contents.=trim(($getlvlResArr[$iCount]['visa_cr']+$getlvlResArr[$iCount]['visa_cn_cr'])*0.09).",";
$contents.="0,";

$contents.=$getlvlResArr[$iCount]['othr_chrg'].",";
$contents.=trim($getlvlResArr[$iCount]['manager_app']).",";
$st='';
if($getlvlResArr[$iCount]["manager_app"]=="Approved"){
if(($getlvlResArr[$iCount]["acc_ver"]=='' || $getlvlResArr[$iCount]["acc_ver"]==0 || $getlvlResArr[$iCount]["acc_ver"]==null) && ($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)){
	$st= "Need To Verify";
}
}
$contents.=($st)."\n";

}
//$contents.=get_date($getlvlResArr[$iCount]['app_dt']).",";
// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=Job Report-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["txtname"]) && $_REQUEST["txtname"]!="" ){
		$conidition.=" AND( a.crew_name like '%" .addslashes($_REQUEST["txtname"])."%')";
	}
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( a.man_pic = '" .addslashes($_REQUEST["selpic"])."')";
	}
	
	if(isset($_REQUEST["selrnk"]) && $_REQUEST["selrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrnk"])."')";
	}
	if(isset($_REQUEST["selloc"]) && $_REQUEST["selloc"]!="" ){
		$conidition.=" AND( a.visa_location = '" .addslashes($_REQUEST["selloc"])."')";
	}
	if(isset($_REQUEST["selven"]) && $_REQUEST["selven"]!="" ){
		$conidition.=" AND( a.vendor = '" .($_REQUEST["selven"])."')";
	}
	if(isset($_REQUEST["seltyp"]) && $_REQUEST["seltyp"]!="" ){
		$conidition.=" AND( a.visa_typ = '" .addslashes($_REQUEST["seltyp"])."')";
	}
	if(isset($_REQUEST["selreq"]) && $_REQUEST["selreq"]!="" ){
		$conidition.=" AND( a.visa_req = '" .($_REQUEST["selreq"])."')";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		$conidition.=" AND( a.status = '" .addslashes($_REQUEST["selst"])."'  or a.status1 = '" .addslashes($_REQUEST["selst"])."' or a.status2 = '" .addslashes($_REQUEST["selst"])."')";
	}
	if(isset($_REQUEST["selmang"]) && $_REQUEST["selmang"]!="" ){
		if($_REQUEST["selmang"]=="NULL"){
		$conidition.=" AND( a.payment_status in(1,2,3,4,5) and a.manager_app  is NULL)";
		}else{
		$conidition.=" AND( a.manager_app = '" .($_REQUEST["selmang"])."')";
		}
	}
	
	if(isset($_REQUEST["selpteam"]) && $_REQUEST["selpteam"]!="" ){
		$conidition.=" AND( a.visa_pic = '" .addslashes($_REQUEST["selpteam"])."')";
	}
	
	if(isset($_REQUEST["selcoun"]) && $_REQUEST["selcoun"]!="" ){
		$conidition.=" AND( a.visa_contry = '" .addslashes($_REQUEST["selcoun"])."')";
	}
	if(isset($_REQUEST["txtsjobid"]) && $_REQUEST["txtsjobid"]!="" ){
		$conidition.=" AND( a.qut like '%" .addslashes($_REQUEST["txtsjobid"])."%')";
	}
	if(isset($_REQUEST["selinv"]) && $_REQUEST["selinv"]!="" ){
		$conidition.=" AND( a.inv_num is " .$_REQUEST["selinv"].")";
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
	
	
	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by a.add_on desc,id desc ";
	}
	
	//if($conidition!=''){
		$selQry="SELECT top 2500 a.*,b.name as vi_country,c.name as vi_location,d.name as mann_pic,e.name as vi_req,f.name as vi_typ,g.name as vi_status,h.name as vi_vendor,i.name process,j.name payment  FROM ".VISADETAIL." a  left join ".VISACOUNTRY." b on a.visa_contry=b.id  
left join ".VISALOCATION." c on a.visa_location=c.id
left join ".VISAOFFICE." d on a.man_pic=d.id
left join ".VISAREQUEST." e on a.visa_req=e.id
left join ".VISATYPE." f on a.visa_typ=f.id
left join ".VISASTATUS." g on a.status=g.id
left join ".VISAVENDOR." h on a.vendor=h.id
left join ".USTEAM." i on a.edit_by=i.username
left join ".VISAPAYMENTSTATUS." j on a.payment_status=j.id

  where  a.stat='1' $conidition $conidition1 ";
		$getlvlResArr=showDBData( $conn, $selQry );
		$params = array();
		$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
		$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
//}
	

}else{
	
  $selQry="SELECT top 2500 a.*,b.name as vi_country,c.name as vi_location,d.name as mann_pic,e.name as vi_req,f.name as vi_typ,g.name as vi_status,h.name as vi_vendor,i.name process,j.name payment  FROM ".VISADETAIL." a  left join ".VISACOUNTRY." b on a.visa_contry=b.id  
left join ".VISALOCATION." c on a.visa_location=c.id
left join ".VISAOFFICE." d on a.man_pic=d.id
left join ".VISAREQUEST." e on a.visa_req=e.id
left join ".VISATYPE." f on a.visa_typ=f.id
left join ".VISASTATUS." g on a.status=g.id
left join ".VISAVENDOR." h on a.vendor=h.id
left join ".USTEAM." i on a.edit_by=i.username
left join ".VISAPAYMENTSTATUS." j on a.payment_status=j.id

  where  a.stat='1'  order by a.add_on desc,id desc";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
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
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-70:+0",
     dateFormat:"dd/mm/yy"
    });
    $( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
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
					    <td align="right" style="padding-right:10px;"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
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
												<td align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:35px;  font-weight:bold;  "><b>Record of  VISA Application</b></td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="https://samudhra.onelooplogistics.com/" class="addlink"><em>Add new application</em></a> </td>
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
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Status of VISA Application </td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Req By</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selpic" name="selpic" id="selpic" >
													  <option value="">Select</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query7);$vmcount++){   ?>                                            <option value="<?php echo attr($query7[$vmcount]['id']); ?>" <?php if($query7[$vmcount]['id']==$_REQUEST['selpic'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Country</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selcoun" name="selcoun" id="selcoun" >
													  <option value="">Select</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query10);$vmcount++){   ?>                                            <option value="<?php echo attr($query10[$vmcount]['id']); ?>" <?php if($query10[$vmcount]['id']==$_REQUEST['selcoun'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Location</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selloc" name="selloc" id="selloc" >
													  <option value="">Select</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query6);$vmcount++){   ?>                                            <option value="<?php echo attr($query6[$vmcount]['id']); ?>" <?php if($query6[$vmcount]['id']==$_REQUEST['selloc'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																		</tr>
																		
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Type</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="seltyp" name="seltyp" id="seltyp" >
													  <option value="">Select</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query9);$vmcount++){   ?>                                            <option value="<?php echo attr($query9[$vmcount]['id']); ?>" <?php if($query9[$vmcount]['id']==$_REQUEST['seltyp'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Request</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selreq" name="selreq" id="selreq" >
													  <option value="">Select</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$_REQUEST['selreq'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><input type="text" id="txtname" name="txtname" value="<?php echo h(\$_REQUEST['txtname']);?>" ></td>
																		</tr>
																		
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrnk" name="selrnk" id="selrnk" >
													  <option value="">Select Rank</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query5);$vmcount++){   ?>                                            <option value="<?php echo attr($query5[$vmcount]['name']); ?>" <?php if($query5[$vmcount]['id']==$_REQUEST['selrnk'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Processed by</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selpteam" name="selpteam" id="selpteam" >
													  <option value="">Select</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query11);$vdcount++){   ?>                                            <option value="<?php echo attr($query11[$vdcount]['name']); ?>" <?php if($query11[$vdcount]['name']==$_REQUEST['selpteam'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Status</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selst" name="selst" id="selst" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query12);$vecount++){   ?>                                            <option value="<?php echo attr($query12[$vecount]['id']); ?>" <?php if($query12[$vecount]['id']==$_REQUEST['selst'] ){?> selected="selected" <?php }?> ><?php echo $query12[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																		</tr>
																		<tr>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Vendor</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selven" name="selven" id="selven" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query13);$vecount++){   ?>                                            <option value="<?php echo attr($query13[$vecount]['id']); ?>" <?php if($query13[$vecount]['id']==$_REQUEST['selven'] ){?> selected="selected" <?php }?> ><?php echo $query13[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													
													<td width="9%" height="39" align="left" valign="middle" class="add_title">Invoice Created</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selinv" name="selinv" id="selinv" >
													  <option value="">Select</option>
													  <option value="not null" <?php if("not null"==$_REQUEST['selinv'] ){?> selected="selected" <?php }?> >Yes</option> 
													  <option value="null" <?php if("null"==$_REQUEST['selinv'] ){?> selected="selected" <?php }?> >No</option> 
													</select ></td>
													
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Sort</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle" colspan="5"><select class="selsrtnm" name="selsrtnm" id="selsrtnm"  >
																				<option value="">Select Field</option>
																				<option value="a.add_on" <?php if($_REQUEST['selsrtnm']=="a.add_on" ){?> selected="selected" <?php }?> >Req Date</option>
																				<option value="d.name" <?php if($_REQUEST['selsrtnm']=="d.name" ){?> selected="selected" <?php }?> >Req By</option>
																				<option value="a.visa_contry" <?php if($_REQUEST['selsrtnm']=="a.visa_contry" ){?> selected="selected" <?php }?> >Country</option>
																				
																				<option value="a.visa_location" <?php if($_REQUEST['selsrtnm']=="a.visa_location" ){?> selected="selected" <?php }?> >Location</option>
																				<option value="a.rnk" <?php if($_REQUEST['selsrtnm']=="a.rnk" ){?> selected="selected" <?php }?> >Rank</option>
																				<option value="a.status" <?php if($_REQUEST['selsrtnm']=="a.status" ){?> selected="selected" <?php }?> >Status</option>
																				
																				<option value="a.edit_by" <?php if($_REQUEST['selsrtnm']=="a.edit_by" ){?> selected="selected" <?php }?> >Processed By</option>
																				<option value="a.visa_typ" <?php if($_REQUEST['selsrtnm']=="a.visa_typ" ){?> selected="selected" <?php }?> >Type</option>
																				<option value="a.vendor" <?php if($_REQUEST['selsrtnm']=="a.vendor" ){?> selected="selected" <?php }?> >Vendor</option>
																		  </select >
																			  <select class="selsrtor" name="selsrtor" id="selsrtor"  >
                                                                                <option value="">Select Sort</option>
																				<option value="asc" <?php if($_REQUEST['selsrtor']=="asc" ){?> selected="selected" <?php }?> >ASCENDING ORDER</option>
																				<option value="desc" <?php if($_REQUEST['selsrtor']=="desc" ){?> selected="selected" <?php }?>>DESCENDING ORDER</option>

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
																		<td width="9%" height="39" align="left" valign="middle" class="add_title">Manager App. Status</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selmang" name="selmang" id="selmang" >
													  <option value="">Select</option>
													<option value="NULL" <?php if($_REQUEST['elmang']=="NULL" ){?> selected="selected" <?php }?>>Pending</option>
													  <?php  
														  for($vecount=0;$vecount<count($query14);$vecount++){   ?>                                            <option value="<?php echo attr($query14[$vecount]['name']); ?>" <?php if($query14[$vecount]['name']==$_REQUEST['selmang'] ){?> selected="selected" <?php }?> ><?php echo $query14[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
</tr>
													


																		<tr>
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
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
																			<td align="right">Total Application Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="5%"  align="left" valign="middle" class="table_th">Job ID</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Req Date</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Req By</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Country</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Rank</td>

																			<td width="7%" align="left" valign="middle" class="table_th">Seafarer Name</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Passport</td>
																			<td width="7%" align="left" valign="middle" class="table_th">State</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Status</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Process By</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Remarks</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Vendor</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Payment</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Manager Approval</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Invoice</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr <?php  if($getlvlResArr[$iCount]["visa_req"]==3){ ?> bgcolor="green" <?php  }   ?>>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																																						<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["qut"]);  ?> </td>
																			<td align="left" valign="middle" class="table_td"><?php echo get_date($getlvlResArr[$iCount]["add_on"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["mann_pic"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vi_country"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rnk"]);  ?></td>

																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["ppt"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["crew_loc"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_st(max($getlvlResArr[$iCount]["status"],$getlvlResArr[$iCount]["status1"],$getlvlResArr[$iCount]["status2"]));?></td>

																			
																			<td align="left" valign="middle" class="table_td"><?php  if($_SESSION["SESS_ADMIN_ID"]==3 || $_SESSION["SESS_ADMIN_ID"]==521 || $_SESSION["SESS_ADMIN_ID"]==526 || $_SESSION["SESS_ADMIN_ID"]==150){ 
?>
<select class="selpicaj" name="selpicaj" id="selpicaj"  >
                                                                              <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0".":0"); ?>">Select</option>
																			 
                                                                              <?php  
																					  for($vgcount=0;$vgcount<count($query11);$vgcount++){   ?>
                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":".$query11[$vgcount]['name'].":".$query11[$vgcount]['id']); ?>" <?php if((trim($query11[$vgcount]['name']))==(trim($getlvlResArr[$iCount]["visa_pic"])) ){?> selected="selected" <?php }?> ><?php echo $query11[$vgcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select >
<?php
																			} else { echo ucfirst(strtolower($getlvlResArr[$iCount]["visa_pic"])); }?>																
																			
																			
																			</td>										
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["remark"]));?></td>			
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["vi_vendor"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["payment"]));?></td>
																			<td align="left" valign="middle" class="table_td"><?php  if(($_SESSION["SESS_ADMIN_ID"]==3 || $_SESSION["SESS_ADMIN_ID"]==521  || $_SESSION["SESS_ADMIN_ID"]==150)  && in_array($getlvlResArr[$iCount]["payment_status"],$st_arr)  && ($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)){ 
																				?>
<select class="selmancaj" name="selmancaj" id="selmancaj"  >
                                                                              <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0".":0"); ?>">Select</option>
																			 
                                                                              <?php  
																					  for($vgcount=0;$vgcount<count($query14);$vgcount++){   ?>
                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":".$query14[$vgcount]['name'].":".$query14[$vgcount]['id']); ?>" <?php if((trim($query14[$vgcount]['name']))==(trim($getlvlResArr[$iCount]["manager_app"])) ){?> selected="selected" <?php }?> ><?php echo $query14[$vgcount]['name']; ?></option>
                                                  <?php    } ?>
                                                                            </select >
<?php
																			} else { echo ucfirst(strtolower($getlvlResArr[$iCount]["manager_app"])); }?>																
																			
																			
																			</td>										
																			
																			<td width="7%" align="center"  valign="middle" class="table_td">
																			<?php if($_SESSION["user"]=='visa'|| $_SESSION["user"]=='visaacc' || $_SESSION["SESS_ADMIN_ID"]=='3' || $_SESSION["SESS_ADMIN_ID"]=='150') {
		if(($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)) {																		
																				?>
																			<a href="edit_visa_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a> | <?php }} ?> <a href="view_visa_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">View</a> </td>
																		
																		<td width="7%" align="center"  valign="middle" class="table_td">								
<?php if(($_SESSION["user"]=='visaacc' || $_SESSION["SESS_ADMIN_ID"]=='3') && in_array($getlvlResArr[$iCount]["status1"],$st1_arr) && $getlvlResArr[$iCount]["inv"]!='' ) { ?>

<a href="ap-print-view.php?id=<?php echo enc($getlvlResArr[$iCount]["id"]); ?>" target="_blank">Invoice View</a>


<?php } elseif(($_SESSION["user"]=='visaacc' || $_SESSION["SESS_ADMIN_ID"]=='3') && $getlvlResArr[$iCount]["manager_app"]=='Approved' ) { 
																			
		if(($getlvlResArr[$iCount]["inv"]=='' || $getlvlResArr[$iCount]["inv"]==0 || $getlvlResArr[$iCount]["inv"]==null)) { 
		 
		 if(($getlvlResArr[$iCount]["acc_ver"]=='' || $getlvlResArr[$iCount]["acc_ver"]==0 || $getlvlResArr[$iCount]["acc_ver"]==null)){?>
																	<p>Need to Verify</p> <?php 


} else{ ?>
																	<a href="ap-print.php?id=<?php echo enc($getlvlResArr[$iCount]["id"]); ?>" target="_blank">Invoice Create</a> <?php } }else { ?> 
																	<a href="ap-print-view.php?id=<?php echo enc($getlvlResArr[$iCount]["id"]); ?>" target="_blank">Invoice View</a> <?php }}?> 
																			
																			</td>
																			
																		</tr>

																		
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="14" align="center" height="50" class="table_th">No Records</td>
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
			window.location="visa_plnr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				var date = $("#datepicker").val();
				

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					
					document.frmstate.submit();
				
				
		}
		
		
		
		function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		
		$(function(){
			
		$('.selpicaj').change(function(){
				$.ajax({
					url: "vsl_asng.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						window.location.reload(true);
					}
				});
			});	

		$('.selmancaj').change(function(){
				$.ajax({
					url: "mang_app.php",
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
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="./crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="./crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
