<?php


// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$ms_ar=array('master','training');

if($_SESSION["SESS_ADMIN_ID"]=="" && in_array($_SESSION["user"],$ms_ar)){?><script>window.location="index.php";</script><?php }

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

//$conidition="";
//   $selQry="SELECT a.c_id,b.crew_id,b.crew_name,b.lastname,c.rank,f.vssl_name,a.r_st_date,a.r_ed_date,a.tr_id,a.add_on,g.ed_dt,g.fl_nme        FROM ".APPTRAINNEEDCUM." a  left join  ".CREWVIEW." b on a.c_id=b.c_id left join ".RANKMASTER." c on b.Rank=c.id  left join ".VESSEL." f on a.vssl_id=f.v_id  left join ".TRAININGFINISHED."  g on a.c_id=g.c_id where a.c_id !='' $conidition order by a.r_ed_date desc";
//$getlvlResArr=showDBData( $conn, $selQry );


function get_fdt($cid,$date){
//$conn=estDBConnForcontinentalwhotwo();
//$selQry55="select top 1 * from [ShipPalm].[dbo].[vwCrewTraining] where CrewXId =? /* Param: $cid */ and TrainingXId=6  ";
//$query55=showDBData( $conn, $selQry55 );
//
//if($query55[0]['AttendTo']!=''){
//return date_format($query55[0]['AttendTo'],'d/m/Y');
//}else{
//return "";
//}
//return $date;
$conn=estDBConnForcontinentalwhoswho();
$selQry55="select top 1 * from ".TRAININGFINISHED." where c_id =? /* Param: $cid */ and ed_dt>'$date' and type='A' order by  ed_dt desc  ";
$query55=showDBData( $conn, $selQry55 );

if($query55[0]['ed_dt']!=''){
return date_format($query55[0]['ed_dt'],'d/m/Y');
}else{
return "";
}
}
function get_file($cid,$date){
//$conn=estDBConnForcontinentalwhotwo();
//$selQry55="select top 1 * from [ShipPalm].[dbo].[vwCrewTraining] where CrewXId =? /* Param: $cid */ and TrainingXId=6  ";
//$query55=showDBData( $conn, $selQry55 );
//return $query55[0]['FileName'];

//return $date;
$conn=estDBConnForcontinentalwhoswho();
$selQry55="select top 1 * from ".TRAININGFINISHED." where c_id =? /* Param: $cid */ and ed_dt>'$date' and type='A' order by  ed_dt desc  ";
$query55=showDBData( $conn, $selQry55 );
return $query55[0]['fl_nme'];

}


function get_training($values){
$conn=estDBConnForcontinentalwhoswho();
$arr = explode(",", $values);
 $val=implode(",",$arr);
//$val=$values;
if($val!==""){$selQry420="SELECT distinct STUFF(       (SELECT ',' + app_tr         FROM ".APPTRAIN." where app_tr_id in ($val)        FOR XML PATH (''))       , 1, 1, '')  res FROM         ".APPTRAIN." a
WHERE a.app_tr_id in ($val) ";
 $selQry4201231=showDBData( $conn, $selQry420 );
 return $selQry4201231[0]['res'];
}else{
return "";
}

//if($getlvlResArr1[0]['res']!=""){
// return $getlvlResArr1[0]['res'];
// }
// else
// {
// return "";
// }
}


$selQry5="select * from ".APPTRAIN." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".RANKMASTER." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

function get_training12($values){
$conn=estDBConnForcontinentalwhoswho();
$arr = explode(",", $values);
 $val=implode(",",$arr);
//$val=$values;
	if($val!==""){
		  $selQry420="SELECT distinct STUFF(
				 (SELECT ';' + app_tr 
				  FROM ".APPTRAIN." where app_tr_id in ($val)
				  FOR XML PATH (''))
				 , 1, 1, '')  res FROM         ".APPTRAIN." a
	WHERE a.app_tr_id in ($val) ";
	 $selQry4201231=showDBData( $conn, $selQry420 );
	 return $selQry4201231[0]['res'];
	}else{
	return "";
	}
}
function get_date($date){

if(date_format($date ,'d/m/Y')=="01/01/1900" ) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
//echo "vijay";
$contents='';
	if(isset($_REQUEST["txtcrew"]) && $_REQUEST["txtcrew"]!="" ){
		$conidition.=" AND( b.crew_id like '%" .addslashes($_REQUEST["txtcrew"])."%')";
	}
	if(isset($_REQUEST["txtcrewname"]) && $_REQUEST["txtcrewname"]!="" ){
		$conidition.=" AND( b.crew_name like '%" .addslashes($_REQUEST["txtcrewname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( b.Rank = '" .addslashes($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvssl"]) && $_REQUEST["selvssl"]!="" ){
		$conidition.=" AND( a.vssl_id = '" .addslashes($_REQUEST["selvssl"])."')";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( a.r_ed_date between '" .showDate($_REQUEST["datepicker"])."' and  '" .showDate($_REQUEST["datepicker1"])."' )";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]==""){
		$conidition.=" AND( a.r_ed_date = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker"]==""){
		$conidition.=" AND( a.r_ed_date = '" .showDate($_REQUEST["datepicker1"])."')";
	}

//Enter the headings of the excel columns
$contents="Crewid,Crewname,Rank,Vessel,Review Start Date,Review End Date,Training,Entered on\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.
$selQry="SELECT a.c_id,b.crew_id,b.crew_name,b.lastname,c.rank,f.vssl_name,a.r_st_date,a.r_ed_date,a.tr_id,a.add_on,g.ed_dt,g.fl_nme        FROM ".APPTRAINNEEDCUM." a left join  ".CREWVIEW." b on a.c_id=b.c_id left join ".RANKMASTER." c on b.Rank=c.id  left join ".VESSEL." f on a.vssl_id=f.v_id  left join ".TRAININGFINISHED."  g on a.c_id=g.c_id  where a.c_id !=''  $conidition order by a.r_ed_date desc";
$getlvlResArr=showDBData( $conn, $selQry );

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
$contents.=$getlvlResArr[$iCount]['crew_id'].",";
$contents.=$getlvlResArr[$iCount]['crew_name'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";
$contents.=$getlvlResArr[$iCount]['vssl_name'].",";
$contents.=get_date($getlvlResArr[$iCount]['r_st_date']).",";

$contents.=get_date($getlvlResArr[$iCount]['r_ed_date']).",";

$contents.=get_training12($getlvlResArr[$iCount]['tr_id']).",";
$contents.=get_date($getlvlResArr[$iCount]['add_on'])."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=apprasialreport".date('d-m-Y').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
if($_REQUEST["selvssl"]!=""){
	$rank= implode(",",$_REQUEST["selvssl"]);
	}
	if(isset($_REQUEST["txtcrew"]) && $_REQUEST["txtcrew"]!="" ){
		$conidition.=" AND( b.crew_id like '%" .addslashes($_REQUEST["txtcrew"])."%')";
	}
	if(isset($_REQUEST["txtcrewname"]) && $_REQUEST["txtcrewname"]!="" ){
		$conidition.=" AND( b.crew_name like '%" .addslashes($_REQUEST["txtcrewname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( b.Rank = '" .addslashes($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvssl"]) && $_REQUEST["selvssl"]!="" ){
		$conidition.=" AND( d.tr_id in (" .($rank)."))";
	}
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( r_ed_date between '" .showDate($_REQUEST["datepicker"])."' and  '" .showDate($_REQUEST["datepicker1"])."' )";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]==""){
		$conidition.=" AND( r_ed_date = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker"]==""){
		$conidition.=" AND(r_ed_date = '" .showDate($_REQUEST["datepicker1"])."')";
	}
 $selQry="SELECT distinct a.c_id,b.crew_id,b.crew_name,b.lastname,c.rank,d.tr_id,(select top 1 r_st_date from ".APPTRAINNEEDCUM." where c_id=d.c_id order by r_st_date desc) as r_st_date,(select top 1 r_ed_date from ".APPTRAINNEEDCUM." where c_id=d.c_id order by r_st_date desc) as r_ed_date,(select top 1 ed_dt from ".TRAININGFINISHED." where c_id=d.c_id and tr_id=d.tr_id order by r_st_date desc) as ed_dt,(select top 1 tr_dt from ".TRAININGFINISHED." where c_id=d.c_id and tr_id=d.tr_id order by r_st_date desc) as tr_dt,(select top 1 fl_nme from ".TRAININGFINISHED." where c_id=d.c_id and tr_id=d.tr_id order by r_st_date desc) as fl_nme  FROM ".APPTRAINNEED." d left join ".APPTRAINNEEDCUM." a on d.c_id=a.c_id left join ".CREWVIEW." b on a.c_id=b.c_id left join ".RANKMASTER." c on b.Rank=c.id left join ".VESSEL." f on a.vssl_id=f.v_id where d.c_id !='' $conidition order by fl_nme desc,ed_dt desc,tr_id asc ";
$getlvlResArr=showDBData( $conn, $selQry );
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
<title>Appraisal</title>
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
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	

  });
  </script>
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
												<td align="right"><a href="appadd.php" class="addlink"><em>Home</em></a> &nbsp;</td>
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
														<table width="100%" border="0">
															<tr>
																<td width="84%" align="center">
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search </td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">From Date</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']) ?>" /></td>
																			<td width="23%" align="left" valign="middle">To Date</td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1" value="<?php echo h(\$_REQUEST['datepicker1']) ?>" /></td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">Crew ID</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><input type="text" id="txtcrew" name="txtcrew" value="<?php echo h(\$_REQUEST['txtcrew']) ?>" /></td>
																			<td width="23%" align="left" valign="middle">Crew name</td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><input type="text" id="txtcrewname" name="txtcrewname"  value="<?php echo h(\$_REQUEST['txtcrewname']) ?>"  /></td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><select class="selrank" name="selrank" id="selrank" >
													<option value="">Select Rank</option>
													<?php  
														  for($jcount=0;$jcount<count($query6);$jcount++){   ?>
													<option value="<?php echo attr($query6[$jcount]['id']); ?>" <?php if($query6[$jcount]['id']==$_REQUEST['selrank']){?> selected="selected" <?php }?> ><?php echo $query6[$jcount]['rank']; ?></option>
													<?php    } ?>
											  </select ></td>
																			<td width="23%" align="left" valign="middle">Vessel</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><select class="selvssl" name="selvssl[]" id="selvssl"  multiple="multiple"  size="10">
													<option value="">Select Trainings</option>
													<?php  
														  for($icount=0;$icount<count($query5);$icount++){   ?>
													<option value="<?php echo attr($query5[$icount]['app_tr_id']); ?>" <?php if(in_array($query5[$icount]['app_tr_id'],explode(",",$rank) )){?> selected="selected" <?php }?> ><?php echo $query5[$icount]['app_tr']; ?></option>
													<?php    } ?>
											  </select ></td>
																		</tr>
																		<tr>
																				<td height="40" colspan="6" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Submit" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																			</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" align="center" >
																	<table width="100%">
																		<tr>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ></a></td>
																		</tr>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="5%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Crew ID</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="10%" align="left" valign="middle" class="table_th">ReviewStartDate</td>
																			<td width"10%" align="left" valign="middle" class="table_th">ReviewEndDate</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Training Required Identified</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Training Completed Date</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Training Target Date</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Document</td>
																		</tr>
																		<?php
																		if($getlvlResArr[0]["c_id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_id"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo date_format($getlvlResArr[$iCount]["r_st_date"],'d/m/Y');?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo date_format($getlvlResArr[$iCount]["r_ed_date"],'d/m/Y');?></td>
																			<td align="left" valign="middle" class="table_td"> <?php  echo get_training($getlvlResArr[$iCount]["tr_id"]); ?></td>
																			
																			
																			
																			<td align="left" valign="middle" class="table_td"><?php if($getlvlResArr[$iCount]["ed_dt"]!='' ){ if(date_format($getlvlResArr[$iCount]["ed_dt"],'d/m/Y')!='01/01/1900'){
																			echo date_format($getlvlResArr[$iCount]["ed_dt"],'d/m/Y'); }}?> </td>
																			<td align="left" valign="middle" class="table_td"><?php if($getlvlResArr[$iCount]["tr_dt"]!='' ){ if(date_format($getlvlResArr[$iCount]["tr_dt"],'d/m/Y')!='01/01/1900'){
																			echo date_format($getlvlResArr[$iCount]["tr_dt"],'d/m/Y'); }}?> </td>
																			
																			<td align="left" valign="middle" class="table_td"><?php  if($getlvlResArr[$iCount]["fl_nme"]!=''){ ?><a target="_blank" href="upload//<?php  echo $getlvlResArr[$iCount]["fl_nme"]; ?>" ><img src="images/pdf.png" width="16" height="16"/></a> <?php } ?></td>
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="10" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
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
			window.location="apptr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
		}
		function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="../crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="../crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
