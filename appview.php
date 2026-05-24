<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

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
if($date==''){
$date=58;
}
$selQry55="select top 1 * from ".TRAININGFINISHEDNEW." where c_id =? /* Param: $cid */ and tr_id in ($date)  and type='A' order by  ed_dt desc ";
$query55=showDBData( $conn, $selQry55 );

if($query55[0]['ed_dt']!=''){
 $val_dt=date_format($query55[0]['ed_dt'],'d/m/Y');
	 if($val_dt!='01/01/1900'){
	 	return $val_dt;
	 	
	 }else{
			return "";
	 }
}else{
	$selQry155=" select top 1 * from ".TRAININGFINISHED." where c_id =? /* Param: $cid */ and tr_id in ($date)  and type='A' order by  ed_dt desc  ";
$query155=showDBData( $conn, $selQry155 );

if($query155[0]['ed_dt']!=''){
 $val_dt=date_format($query155[0]['ed_dt'],'d/m/Y');
	 if($val_dt!='01/01/1900'){
	 	return $val_dt;
	 	
	 }else{
			return "";
	 }	

}

}


}


function get_trdt($cid,$date){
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

if($date==''){
$date=58;
}
 $selQry555="select top 1 * from ".TRAININGFINISHEDNEW." where c_id =? /* Param: $cid */ and tr_id in ($date)  and type='A' order by  ed_dt desc  ";
$query555=showDBData( $conn, $selQry555 );

if($query555[0]['tr_dt']!=''){
 $val_dt1=date_format($query555[0]['tr_dt'],'d/m/Y');
	 if($val_dt1!='01/01/1900'){
	 	return $val_dt1;
	 	
	 }else{
			return "";
	 }
}else{
	
	 $selQry1555="select top 1 * from ".TRAININGFINISHED." where c_id =? /* Param: $cid */ and tr_id in ($date)  and type='A' order by  ed_dt desc  ";
$query1555=showDBData( $conn, $selQry1555 );

	if($query1555[0]['tr_dt']!=''){
		 $val_dt1=date_format($query1555[0]['tr_dt'],'d/m/Y');
		 if($val_dt1!='01/01/1900'){
			return $val_dt1;
			
		 }else{
				return "";
		 }	
	
	

}
}
}



function get_file($cid,$date){
//$conn=estDBConnForcontinentalwhotwo();
//$selQry55="select top 1 * from [ShipPalm].[dbo].[vwCrewTraining] where CrewXId =? /* Param: $cid */ and TrainingXId=6  ";
//$query55=showDBData( $conn, $selQry55 );
//return $query55[0]['FileName'];

//return $date;
$conn=estDBConnForcontinentalwhoswho();
if($date==''){
$date=58;
}
$selQry55="select top 1 * from ".TRAININGFINISHEDNEW." where c_id =? /* Param: $cid */ and tr_id in ($date) and type='A' order by  ed_dt desc  ";
$query55=showDBData( $conn, $selQry55 );

if($query55[0]['fl_nme']!=''){
 
	 
	 	return $query55[0]['fl_nme'];
	 	
	 
}else{
	$selQry155=" select top 1 * from ".TRAININGFINISHED." where c_id =? /* Param: $cid */ and tr_id in ($date)  and type='A' order by  ed_dt desc  ";
$query155=showDBData( $conn, $selQry155 );


 
	 return $query155[0]['fl_nme'];



}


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


$selQry5="select * from ".VESSEL." where stat='A' order by  vssl_name asc";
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


function get_date1($date){

if(date_format($date ,'d/m/Y')=="01/01/1900" ) {
  return ""; 
  } else {
   return date_format($date, 'm/d/Y');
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
$contents="Crewid,Crewname,Rank,Vessel,Review Start Date,Review End Date,Training,Entered on,Completed Date\n";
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
$contents.=get_date1($getlvlResArr[$iCount]['r_st_date']).",";

$contents.=get_date1($getlvlResArr[$iCount]['r_ed_date']).",";

$contents.=get_training12($getlvlResArr[$iCount]['tr_id']).",";
$contents.=get_date1($getlvlResArr[$iCount]['add_on']).",";
$contents.=get_fdt($getlvlResArr[$iCount]["c_id"],$getlvlResArr[$iCount]["tr_id"])."\n";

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

}
 $selQry="SELECT top 1000 a.c_id,b.crew_id,b.crew_name,b.lastname,c.rank,f.vssl_name,a.r_st_date,a.r_ed_date,a.tr_id,a.add_on        FROM ".APPTRAINNEEDCUM." a left join ".CREWVIEW." b  on a.c_id=b.c_id left join ".RANKMASTER." c on b.Rank=c.id  left join ".VESSEL." f on a.vssl_id=f.v_id   where a.c_id !=''  $conidition order by a.r_ed_date desc";
$getlvlResArr=showDBData( $conn, $selQry );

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
																		  <td width="26%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl" >
													<option value="">Select Vesselname</option>
													<?php  
														  for($icount=0;$icount<count($query5);$icount++){   ?>
													<option value="<?php echo attr($query5[$icount]['v_id']); ?>" <?php if($query5[$icount]['v_id']==$_REQUEST['selvssl']){?> selected="selected" <?php }?> ><?php echo $query5[$icount]['vssl_name']; ?></option>
													<?php    } ?>
											  </select ></td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">From</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" > </td>
																			<td width="23%" align="left" valign="middle">To</td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1"  value="<?php echo h(\$_REQUEST['datepicker1']);?>"></td>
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
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="5%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Crew ID</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Vessel</td>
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
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vssl_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo date_format($getlvlResArr[$iCount]["r_st_date"],'d/m/Y');?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo date_format($getlvlResArr[$iCount]["r_ed_date"],'d/m/Y');?></td>
																			<td align="left" valign="middle" class="table_td"> <?php  echo get_training($getlvlResArr[$iCount]["tr_id"]); ?></td>
																			
																			
																			
																			<td align="left" valign="middle" class="table_td"><?php  echo get_fdt($getlvlResArr[$iCount]["c_id"],$getlvlResArr[$iCount]["tr_id"]); ?> </td>
																			<td align="left" valign="middle" class="table_td"><?php  echo get_trdt($getlvlResArr[$iCount]["c_id"],$getlvlResArr[$iCount]["tr_id"]); ?> </td>
																			<td align="left" valign="middle" class="table_td"><?php  $tf_val=get_file($getlvlResArr[$iCount]["c_id"],$getlvlResArr[$iCount]["tr_id"]); if($tf_val!=''){ ?><a target="_blank" href="upload//<?php  echo $tf_val; ?>" ><img src="images/pdf.png" width="16" height="16"/></a> <?php } ?></td>
																			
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
			window.location="appview.php";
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
	<link rel="stylesheet" id="current-theme" href="./crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="./crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
