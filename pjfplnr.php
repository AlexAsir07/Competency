<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
ini_set('max_execution_time', 300);
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$cur_date = date('Y-m-d');

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}



$selQry1290="select * from ".TRAININGMATRIXDET." where stat='A'    ";
$query1290=showDBData( $conn, $selQry1290 );


$selQry5="select * from ".INTERVIEWTYPE." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".INTERVIEWDEPT." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );


$selQry8="select * from ".INTERVIEWFOR." where stat='A'  ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".INTERVIEWOFFICE." where stat='A'  ";
$query9=showDBData( $conn, $selQry9 );

$selQry11="SELECT  vssl_name  FROM ".VESSELMASTER." order by vssl_name asc";
$query11=showDBData( $conn, $selQry11 );

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1 ";
$query128=showDBData( $conn, $selQry128 );

$selQry130="select * from ".GROUP." where stat='A'  ";
$query130=showDBData( $conn, $selQry130 );

$selQry129="SELECT  vssl_name  FROM ".VESSELMASTER." order by vssl_name asc ";
$query129=showDBData( $conn, $selQry129 );

function fn_vj($val,$date){
	$length= strlen($val);

if ($length<5){
	
	if($length==1){
		$val = "0000".$val;
	}else if($length==2){
		 $val = "000".$val;
	}else if($length==3){
		$val = "00".$val;
	}else{
		$val = "0".$val;
	}
	
	
	
}
$date= showDate($date);



$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 c_id from ".CREWVIEW." where crew_id='".$val."' ";
	$query555=showDBData( $conn, $selQry555 );	
	if($query555[0]['c_id']==''){
		$str = $val;
		$val = preg_replace('/\D/', '', $str);
		//$val;
		$selQry556="select top 1 c_id from ".CREWVIEW." where c_id ='".$val."' ";
		$query556=showDBData( $conn, $selQry556 );	
		$crew_code=$query556[0]['c_id'];
	}else{
		$crew_code=$query555[0]['c_id'];
	}
$conn1=estDBConnForcontinentalwhotwo();
if( $conn1 ) {
    

  $selQry111="select  Id from Shippalm.dbo.vwCrewTraining where CrewXid='".$crew_code."' and TrainingXid in(84,85,86) and AttendFrom >= '$date' ";
$query111=showDBData( $conn1, $selQry111 );
		if($query111[0]['Id']!=''){
			return "Completed";
		}else{
			return "Not Completed";
		}

}else{
	
	return 'Connection not established.';
}
}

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
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	
	if($_REQUEST["selgrp"]!=""){
		$selQry131="select * from ".GROUP." where stat='A' and grp_id='" .($_REQUEST["selgrp"])."'  ";
		$query131=showDBData( $conn, $selQry131 );
		
		$vs_id = $query131[0]['vssl_id'];
		$vss_qry= "'".str_replace(",","','",$vs_id)."'";
		$rnk_id = $query131[0]['rank_id'];
		$rnk_qry= "'".str_replace(",","','",$rnk_id)."'";
			$conidition.=" AND( a.vessel in ($vss_qry))";
			$conidition.=" AND( a.rank in  ($rnk_qry))";
		//exit;
	}

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.c_id like '%" .($_REQUEST["txtcrwid"])."%')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.crew_fname like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvs"]) && $_REQUEST["selvs"]!="" ){
		$conidition.=" AND( a.vessel = '" .($_REQUEST["selvs"])."')";
	}
	if(isset($_REQUEST["selrankg"]) && $_REQUEST["selrankg"]!="" ){
		$conidition.=" AND a.rank in (" .($_REQUEST["selrankg"]).")";
	}
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.ice = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["selvsl"]) && $_REQUEST["selvsl"]!="" ){
		$conidition.=" AND( a.vessel_type = '" .addslashes($_REQUEST["selvsl"])."')";
	}
	
	
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( a.date = '" .showDate($_REQUEST["datepicker"])."' )";
	}
	
         $selQry="SELECT a.id,a.[c_id],a.[crew_fname],a.[crew_lname],a.[ice],a.[vessel],a.[date],a.[plan_by],a.[mobile],a.[email],c.rank,b.shptyp_name,a.promotion,a.premark,a.type,a.apprl,a.po_num,a.code FROM ".PJFPLANNER." a  left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vessel_type=b.shptyp_id  
	  where a.id !='' and a.stat='A' $conidition order by a.add_on desc";
$getlvlResArr=showDBData( $conn, $selQry );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Date,Crewname,Code,AHOY ID,Rank,Ice,Type,Promotion,Email,Mobile,VesselType,Vessel,Planned by,PO,Remarks\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
	if($getlvlResArr[$iCount]['promotion']==1){
		$promotion = "Yes";
	}else{
		$promotion = "No";
	}
	if($getlvlResArr[$iCount]['ice']==1){
		$ice = "Yes";
	}else{
		$ice = "No";
	}	
	if($getlvlResArr[$iCount]['type']==1){
		$type = "Ex-Synergy";
	}else{
		$type = "New to Synergy";
	}
	
	
$contents.=date_format($getlvlResArr[$iCount]['date'],'d/M/Y').",";
$contents.=$getlvlResArr[$iCount]['crew_fname']." ".$getlvlResArr[$iCount]['crew_lname'].",";
$contents.=$getlvlResArr[$iCount]['c_id'].",";
$contents.=$getlvlResArr[$iCount]['code'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";
$contents.=$ice.",";
$contents.=$type.",";
$contents.=$promotion.",";
$contents.=$getlvlResArr[$iCount]['email'].",";
$contents.=$getlvlResArr[$iCount]['mobile'].",";
$contents.=$getlvlResArr[$iCount]['shptyp_name'].",";
$contents.=$getlvlResArr[$iCount]['vessel'].",";
$contents.=$getlvlResArr[$iCount]['plan_by'].",";
$contents.=$getlvlResArr[$iCount]['po_num'].",";
$contents.=$getlvlResArr[$iCount]['premark']."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=trainingplanner-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	
	if($_REQUEST["selgrp"]!=""){
		$selQry131="select * from ".GROUP." where stat='A' and grp_id='" .($_REQUEST["selgrp"])."'  ";
		$query131=showDBData( $conn, $selQry131 );
		
		$vs_id = $query131[0]['vssl_id'];
		$vss_qry= "'".str_replace(",","','",$vs_id)."'";
		$rnk_id = $query131[0]['rank_id'];
		$rnk_qry= "'".str_replace(",","','",$rnk_id)."'";
			$conidition.=" AND( a.vessel in ($vss_qry))";
			$conidition.=" AND( a.rank in  ($rnk_qry))";
		//exit;
	}

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.c_id like '%" .($_REQUEST["txtcrwid"])."%')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.crew_fname like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvs"]) && $_REQUEST["selvs"]!="" ){
		$conidition.=" AND( a.vessel = '" .($_REQUEST["selvs"])."')";
	}
	if(isset($_REQUEST["selrankg"]) && $_REQUEST["selrankg"]!="" ){
		$conidition.=" AND a.rank in (" .($_REQUEST["selrankg"]).")";
	}
	
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.ice = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["selvsl"]) && $_REQUEST["selvsl"]!="" ){
		$conidition.=" AND( a.vessel_type = '" .addslashes($_REQUEST["selvsl"])."')";
	}
	
	
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( a.date = '" .showDate($_REQUEST["datepicker"])."' )";
	}
	if($conidition!=''){
           $selQry="SELECT top 200 a.id,a.[c_id],a.[crew_fname],a.[crew_lname],a.[ice],a.[vessel],a.[date],a.[plan_by],a.[mobile],a.[email],c.rank,b.shptyp_name,a.promotion,a.premark,a.tremark,a.type,a.apprl,a.po_num,a.code,a.app_by FROM ".PJFPLANNER." a  left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vessel_type=b.shptyp_id  
	  where a.id !='' and a.stat='A' $conidition order by a.add_on desc";
	  
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
}
	

}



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
					    <td align="right" style="padding-right:10px;"><a href="./logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
												<td align="left"><b>PJF PLANNER:</b></td>
											</tr>
											<tr>
												<td align="right"><a href="./divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="./addpjfplnr.php" class="addlink"><em>Add new</em></a> | &nbsp; <a href="./grpmgmt.php" class="addlink"><em>Group</em></a></td>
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
																			<td width="13%" height="39" align="left" valign="middle" class="add_title"> Date </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Crewname</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Code</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo h(\$_REQUEST['txtcrwid']);?>" ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
																				<option value="">Select Rank</option>
																				<?php  
																					  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
																				<option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Ice Class</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="radio" name="dept" id="dept" value="<?php echo attr($query6[0]['id']); ?>" <?php if($query6[0]['id']==$_REQUEST['dept']){?>  checked <?php }?> > <?php echo "Yes"; ?> &nbsp;
							  <input type="radio" name="dept" value="<?php echo attr($query6[1]['id']); ?>" <?php if($query6[1]['id']==$_REQUEST['dept']){?>  checked <?php }?> > <?php echo "No"; ?>
							  												</td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selrank" name="selvs" id="selvs"  >
                                                                              <option value="">Select Vessel</option>
																			  <option value="New Takeover" <?php if($_REQUEST['selvs']=='New Takeover' ){?> selected="selected" <?php }?>>New Takeover</option>
																			  <option value="Vessel not known" <?php if($_REQUEST['selvs']=='Vessel not known' ){?> selected="selected" <?php }?>>Vessel not known</option>
                                                                              <?php  
																					  for($vlcount=0;$vlcount<count($query11);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query11[$vlcount]['vssl_name']); ?>" <?php if($query11[$vlcount]['vssl_name']==$_REQUEST['selvs'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vlcount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                                            </select ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel type </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="18%" align="left" valign="middle"><select class="selrank" name="selvsl" id="selvsl"  >
                                                                            <option value="">Select Vessel type</option>
                                                                            <?php  
																					 for($vmcount=0;$vmcount<count($query128);$vmcount++){   ?>                                            <option value="<?php echo attr($query128[$vmcount]['shptyp_id']); ?>" <?php if($query128[$vmcount]['shptyp_id']==$_REQUEST['selvsl'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vmcount]['shptyp_name']; ?></option>                                            <?php    } ?>
                                                                          </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Planned by</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtplrname" name="txtplrname" value="<?php echo h(\$_REQUEST['txtplrname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Rank Group</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selrank" name="selrankg" id="selrankg"  >
                                                                            <option value="">Select Rank Group</option>
                                                                            <option value="2,3,4,5,6,10,11,12,13,14,15,16,17,19,20,22,23,24,25,26,33,34,36,37,38,39,42,47,49,51,53,54,55,56,57,62,63,64,65,68" <?php if($_REQUEST['selrankg']=="2,3,4,5,6,10,11,12,13,14,15,16,17,19,20,22,23,24,25,26,33,34,36,37,38,39,42,47,49,51,53,54,55,56,57,62,63,64,65,68" ){?> selected="selected" <?php }?> >Officers</option><option value="1,8,9,18,21,27,28,29,30,32,40,41,44,45,46,48,52,69"
																			<?php if($_REQUEST['selrankg']=="1,8,9,18,21,27,28,29,30,32,40,41,44,45,46,48,52,69" ){?> selected="selected" <?php }?> >Ratings</option>
                                                                          </select ></td>
																		</tr>
																		<tr>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Group</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selrank" name="selgrp" id="selgrp"  >
                                                                            <option value="">Select Group</option>
                                                                            <?php  
																					 for($vmccount=0;$vmccount<count($query130);$vmccount++){   ?>                                            <option value="<?php echo attr($query130[$vmccount]['grp_id']); ?>" <?php if($query130[$vmccount]['grp_id']==$_REQUEST['selgrp'] ){?> selected="selected" <?php }?> ><?php echo $query130[$vmccount]['group_name']; ?></option>                                            <?php    } ?>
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
																			<td align="right">Total Crew Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="./images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="5%" align="left" valign="middle" class="table_th">Date </td>
																			<td width="4%" align="left" valign="middle" class="table_th">Code</td>
																			<td width="4%" align="left" valign="middle" class="table_th">AHOY Id</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Vssl. Type</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Vssl. Name</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Ice class</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Type</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Promotion</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Email</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Mobile</td>
																			<td width="9%" align="left" valign="middle" class="table_th">P.Remarks</td>
																			<td width="9%" align="left" valign="middle" class="table_th">T.Remarks</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Planned by </td>
																			<td width="9%" align="left" valign="middle" class="table_th">PO </td>	
																			<td width="9%" align="left" valign="middle" class="table_th">Verified </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Verified By</td>	
																			<td width="9%" align="left" valign="middle" class="table_th">Training Status</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Shippalm Status</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
																			
																			?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["date"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["c_id"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["code"]);?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["crew_fname"]." ".$getlvlResArr[$iCount]["crew_lname"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["shptyp_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vessel"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php if($getlvlResArr[$iCount]["ice"]==1){ echo "Yes"; } else { echo "No"; }  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php if($getlvlResArr[$iCount]["type"]==1){ echo "Ex-Synergy"; } else { echo "New to Synergy"; }  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php if($getlvlResArr[$iCount]["promotion"]==1){ echo "Yes"; } else { echo "No"; }  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["email"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo $getlvlResArr[$iCount]["mobile"];?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["premark"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["tremark"]));?></td>
																			
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["plan_by"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo $getlvlResArr[$iCount]["po_num"];?></td>
																			<td align="left" valign="middle" class="table_td"> 
<?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['user']=='training' || $_SESSION['SESS_ADMIN_ID']=='143' || $_SESSION['user']=='admin' ){ ?>																			
			<select class="seltm" name="seltm" id="seltm"   <?php if($getlvlResArr[$iCount]["apprl"]==1){ ?>  disabled <?php } ?>>
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>" >Not Verified</option>
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":1"); ?>" 
	 <?php if($getlvlResArr[$iCount]["apprl"]==1){ ?> selected="selected"  disabled <?php } ?> > Verified</option>                                                                              
                                                                                  
                                                                                </select>																
														
<?php } else {?>
 
<?php } ?>	</td>																	<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["app_by"]));?></td>	
																			<td align="left" valign="middle" class="table_td"> 
																			<a href="./training_id_new.php?id=<?php echo get_id($getlvlResArr[$iCount]["c_id"]); ?>" target="_blank">Training Gaps</a>
																			</td>
																			<td align="left" valign="middle" class="table_td"> 
																			<?php ?>

																			</td>
													
																			<td width="7%" align="center"  valign="middle" class="table_td"><?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['SESS_ADMIN_ID']=='143' || $_SESSION['user']=='training'  || $_SESSION['user']=='admin' ){ ?>
																			     
																			    <a href="./editpjfplnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a> |
                                                                                <input class="active" type="checkbox" name="active5" id="active5" value="<?php echo $getlvlResArr[$iCount]["id"] ?>" checked="checked" />
                                                                                <?php
																				} else { ?>
                                                                                <a href="./viewpjfplnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">View</a>
																		  <?php } ?></td>
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="21" align="center" height="50" class="table_th">No Records</td>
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
			window.location="pjfplnr.php";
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
		
		function callFrmSearchFun1(){
		

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.submit();
				
		}
		
		
		function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		$(function(){
		
			$('.seltm').change(function(){
				$.ajax({
					url: "verajax.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						window.location.reload(true);
					}
				});
			});	
			
				$(".active").on('click',function(e){
				
					var check_active = $(this).is(':checked') ? 1 : 0;
					var check_id = $(this).attr('value');

						
					$.ajax({
						url: "slotpjajax.php",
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
			 		
					
				
				});
				
				
		
		
		
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="././crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="././crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
