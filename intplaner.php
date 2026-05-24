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

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1 ";
$query128=showDBData( $conn, $selQry128 );

$selQry129="SELECT  vssl_name  FROM ".VESSELMASTER." order by vssl_name asc";
$query129=showDBData( $conn, $selQry129 );



function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.cr_id = '" .($_REQUEST["txtcrwid"])."')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.cr_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["gender"]) && $_REQUEST["gender"]!="" ){
		$conidition.=" AND( a.type = '" .addslashes($_REQUEST["gender"])."')";
	}
	
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.dept = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["typ"]) && $_REQUEST["typ"]!="" ){
		$conidition.=" AND( a.int_fr = '" .addslashes($_REQUEST["typ"])."')";
	}
	
	if(isset($_REQUEST["seloffice"]) && $_REQUEST["seloffice"]!="" ){
		$conidition.=" AND( a.offce = '" .addslashes($_REQUEST["seloffice"])."')";
	}
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( CONVERT(date,a.dt) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	
     $selQry="SELECT  a.id,a.dt,a.cr_nme,a.fl_name,a.cr_id,a.plan_by,a.pr,c.rank,b.typ,d.dept,e.name,f.office,a.tm_slt as tm,g.tm_slt,a.vssl,a.doa,a.int_off
              FROM ".INTERVIEWPLANNER." a   left join ".RANKMASTER." c on a.rank=c.id  left join ".INTERVIEWTYPE." b on  a.type=b.id  left join ".INTERVIEWDEPT."  d on a.dept=d.id  left join ".INTERVIEWFOR." e on a.int_fr=e.id  left join ".INTERVIEWOFFICE." f on a.offce=f.id left join ".INTERVIEWTIMESLOT."  g on a.tm_slt=g.id where a.id !='' and a.stat='A' $conidition order by a.dt desc";
$getlvlResArr=showDBData( $conn, $selQry );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Date,Crewname,CDC,Rank,Type,Department,Company,Planner,Office,Timeslot\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
$contents.=get_date($getlvlResArr[$iCount]['dt']).",";
$contents.=$getlvlResArr[$iCount]['cr_nme'].",";
$contents.=$getlvlResArr[$iCount]['cr_id'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";

$contents.=$getlvlResArr[$iCount]['typ'].",";
$contents.=$getlvlResArr[$iCount]['dept'].",";
$contents.=$getlvlResArr[$iCount]['name'].",";
$contents.=$getlvlResArr[$iCount]['plan_by'].",";
$contents.=$getlvlResArr[$iCount]['office'].",";
$contents.=$getlvlResArr[$iCount]['tm_slt']."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=interviewplanner-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.cr_id = '" .($_REQUEST["txtcrwid"])."')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.cr_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["gender"]) && $_REQUEST["gender"]!="" ){
		$conidition.=" AND( a.type = '" .addslashes($_REQUEST["gender"])."')";
	}
	
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.dept = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["typ"]) && $_REQUEST["typ"]!="" ){
		$conidition.=" AND( a.int_fr = '" .addslashes($_REQUEST["typ"])."')";
	}
	
	if(isset($_REQUEST["seloffice"]) && $_REQUEST["seloffice"]!="" ){
		$conidition.=" AND( a.offce = '" .addslashes($_REQUEST["seloffice"])."')";
	}
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( CONVERT(date,a.dt) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if($conidition!=''){
      $selQry="SELECT  a.id,a.dt,a.cr_nme,a.cr_id,a.plan_by,a.pr,a.fl_name,c.rank,b.typ,d.dept,e.name,f.office,a.tm_slt as tm,g.tm_slt,h.fullname,i.shptyp_name,a.vssl,a.doa,a.int_off  FROM ".INTERVIEWPLANNER." a   left join ".RANKMASTER." c on a.rank=c.id  left join ".INTERVIEWTYPE." b on  a.type=b.id  left join ".INTERVIEWDEPT."  d on a.dept=d.id  left join ".INTERVIEWFOR." e on a.int_fr=e.id  left join ".INTERVIEWOFFICE." f on a.offce=f.id left join ".INTERVIEWTIMESLOT."  g on a.tm_slt=g.id left join ".ADMIN." h on a.t_add_by=h.username left join ".SHIP." i on a.vssl_typ=i.shptyp_id where a.id !='' and a.stat='A' $conidition order by a.dt desc";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
}
	

}

$conidition1="";
if($_REQUEST["hdnFrmAddAction1"]=="SearchFrmListing1" ){

	
	if(isset($_REQUEST["datepicker2"]) && $_REQUEST["datepicker2"]!="" && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition1.=" AND( CONVERT(date,a.ex_join) between '" .showDate($_REQUEST["datepicker1"])."' and  '" .showDate($_REQUEST["datepicker2"])."' )";
	}
	if(isset($_REQUEST["datepicker2"]) && $_REQUEST["datepicker2"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]==""){
		$conidition1.=" AND( CONVERT(date,a.ex_join) = '" .showDate($_REQUEST["datepicker2"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker2"]==""){
		$conidition1.=" AND( CONVERT(date,a.ex_join) = '" .showDate($_REQUEST["datepicker1"])."')";
	}
	if(isset($_REQUEST["selrank1"]) && $_REQUEST["selrank1"]!="" ){
		$conidition1.=" AND( a.rnk = '" .($_REQUEST["selrank1"])."')";
	}
	if(isset($_REQUEST["selvssltyp"]) && $_REQUEST["selvssltyp"]!="" ){
		$conidition1.=" AND( a.vssl_typ = '" .($_REQUEST["selvssltyp"])."')";
	}
	
	if(isset($_REQUEST["selvssl"]) && $_REQUEST["selvssl"]!="" ){
		$conidition1.=" AND( a.vssl = '" .($_REQUEST["selvssl"])."')";
	}
	
	
	
	
	
	
       $selQry718="SELECT  a.id,a.rnk_exp,a.vssl,a.ex_join,a.join_prt,a.remarks,c.rank,b.shptyp_name,d.fullname
              FROM ".RELEIFPLANNER." a   left join ".RANKMASTER." c on a.rnk=c.id  left join ".SHIP." b on  a.vssl_typ=b.shptyp_id  left join ".ADMIN."  d on a.add_by=d.c_id  				 where a.id !='' and a.stat='A' and a.ex_join >'".$cur_date."' $conidition1 order by a.add_on desc";
$getrelResArr=showDBData( $conn, $selQry718 );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt1 = sqlsrv_query( $conn, $selQry718 , $params, $options );
	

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
												<td align="left"><b>Interview List:</b></td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="addintplaner.php" class="addlink"><em>Add new</em></a></td>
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
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Interview Date </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Crewname</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">CDC</td>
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
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Department</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="radio" name="dept" id="dept" value="<?php echo attr($query6[0]['id']); ?>" <?php if($query6[0]['id']==$_REQUEST['dept']){?>  checked <?php }?> > <?php echo $query6[0]['dept']; ?> &nbsp;
							  <input type="radio" name="dept" value="<?php echo attr($query6[1]['id']); ?>" <?php if($query6[1]['id']==$_REQUEST['dept']){?>  checked <?php }?> > <?php echo $query6[1]['dept']; ?>
							  												</td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Interview Type</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle">
							  
																				<input type="radio" id="gender" name="gender" value="<?php echo attr($query5[0]['id']); ?>" <?php if($query5[0]['id']==$_REQUEST['gender']){?>  checked <?php }?> > <?php echo $query5[0]['typ']; ?> &nbsp;
																				<input type="radio" name="gender" value="<?php echo attr($query5[1]['id']); ?>"  <?php if($query5[1]['id']==$_REQUEST['gender']){?>  checked <?php }?> > <?php echo $query5[1]['typ']; ?> &nbsp;
																				<input type="radio" name="gender" value="<?php echo attr($query5[2]['id']); ?>"  <?php if($query5[2]['id']==$_REQUEST['gender']){?>  checked <?php }?> > <?php echo $query5[2]['typ']; ?>
							  
							  												</td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Interview for</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="radio" name="typ" id="typ" value="<?php echo attr($query8[0]['id']); ?>" <?php if($query8[0]['id']==$_REQUEST['typ']){?>  checked <?php }?> > <?php echo $query8[0]['name']; ?> &nbsp;
							  <input type="radio" name="typ" value="<?php echo attr($query8[1]['id']); ?>" <?php if($query8[1]['id']==$_REQUEST['typ']){?>  checked <?php }?> > <?php echo $query8[1]['name']; ?></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Planned by</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtplrname" name="txtplrname" value="<?php echo h(\$_REQUEST['txtplrname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Office</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="seloffice" name="seloffice" id="seloffice"  >
																			<option value="">Select Office</option>
																				<?php  
																					  for($vlcount=0;$vlcount<count($query9);$vlcount++){   ?>
																				<option value="<?php echo attr($query9[$vlcount]['id']); ?>" <?php if($query9[$vlcount]['id']==$_REQUEST['seloffice'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vlcount]['office']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																		</tr>
																		
																		
																		<tr>
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Vssl. Type</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Vssl. Name</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Int. Type</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Avail. On</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Company</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Sourced by </td>
																			<td width="10%" align="left" valign="middle" class="table_th">Time slot</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Interviewer</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><?php if($getlvlResArr[$iCount]["fl_name"]!=''){ ?><a target="_blank" href="CV/<?php echo $getlvlResArr[$iCount]["fl_name"];?>" > <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["cr_nme"]));?></a><?php } else { ?> <a target="_blank" href="http://shippalm.synergymarinegroup.com/shippalm/" > <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["cr_nme"]));?></a> <?php } ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["shptyp_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vssl"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php if($getlvlResArr[$iCount]["pr"]==1){echo $getlvlResArr[$iCount]["typ"]." - ".$getlvlResArr[$iCount]["int_off"]." (P)"; }else{ echo $getlvlResArr[$iCount]["typ"]." - ".$getlvlResArr[$iCount]["int_off"]; } ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["doa"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["name"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["plan_by"]));?></td>
																			<td  valign="middle" class="table_td" ><?php if($_SESSION['user']=='master' ){ ?>
																			    <select class="seltm" name="seltm" id="seltm" >
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>">Select Slot</option>
                                                                                  <?php  
														$selQry8="select * from ".INTERVIEWTIMESLOT."  where stat='A' ";
														$query8=sqlsrv_query( $conn, $selQry8 );
												   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":".$row8[0]); ?>" <?php if($row8[0]==$getlvlResArr[$iCount]['tm'] ){?> selected="selected" <?php }?>><?php echo $row8[1];?></option>
                                                                                  <?php    } ?>
                                                                                </select>
																			  <?php } else { echo $getlvlResArr[$iCount]["tm_slt"]; ?>
                                                                                <?php  } ?></td>
																			<td  valign="middle" class="table_td" ><?php echo ucfirst(strtolower($getlvlResArr[$iCount]["fullname"]));?></td>
													
													
																			<td width="7%" align="center"  valign="middle" class="table_td"><?php if($_SESSION['SESS_ADMIN_ID']=='3'|| $_SESSION['SESS_ADMIN_ID']=='50'  || $_SESSION['SESS_ADMIN_ID']=='141' ){ ?>
																			    <a href="divadmin.php?name=<?php echo $getlvlResArr[$iCount]["cr_id"] ?>" target="_blank">View</a> | 
																			    <a href="editintplanner.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a>
                                                                                <?php } else if ($_SESSION['user']=='master'){ ?>
																				<a href="divadmin.php?name=<?php echo $getlvlResArr[$iCount]["cr_id"] ?>" target="_blank">View</a>
                                                                                <?php
																				} else { ?>
                                                                                <input class="active" type="checkbox" name="active5" id="active5" value="<?php echo $getlvlResArr[$iCount]["id"] ?>" checked="checked" />
																		  <?php } ?></td>
																			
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
																	<table width="100%" border="0">
																		<tr>
																			<td align="left"><b>Requirement List:</b></td>
																		</tr>
																		<tr>
																			<td align="right"><a href="addrelplaner.php" class="addlink"><em>Add new</em></a></td>
																		</tr>
																	</table>
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Window </td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">From Date </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1" value="<?php echo h(\$_REQUEST['datepicker1']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">To Date </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo h(\$_REQUEST['datepicker2']);?>" ></td>
																			<td width="17%" height="39" align="left" valign="middle" class="add_title">Vssl. Type </td>
																			<td width="2%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="21%" align="left" valign="middle"><select class="selvssltyp" name="selvssltyp" id="selvssltyp"  >
                                                                              <option value="">Select Vessel Type</option>
                                                                              <?php  
																					  for($vrcount=0;$vrcount<count($query128);$vrcount++){   ?>
                                                                              <option value="<?php echo attr($query128[$vrcount]['shptyp_id']); ?>" <?php if($query128[$vrcount]['shptyp_id']==$_REQUEST['selvssltyp'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vrcount]['shptyp_name']; ?></option>
                                                                              <?php    } ?>
                                                                            </select ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                                              <option value="">Select Vessel</option>
                                                                              <?php  
																					  for($vpcount=0;$vpcount<count($query129);$vpcount++){   ?>
                                                                              <option value="<?php echo attr($query129[$vpcount]['vssl_name']); ?>" <?php if($query129[$vpcount]['vssl_name']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query129[$vpcount]['vssl_name']; ?></option>
                                                                              <?php    } ?>
                                                                            </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrank1" name="selrank1" id="selrank1"  >
                                                                              <option value="">Select Rank</option>
                                                                              <?php  
																					  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
                                                                              <option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$_REQUEST['selrank1'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
                                                                              <?php    } ?>
                                                                            </select ></td>
																			<td width="17%" height="39" align="left" valign="middle" class="add_title">&nbsp;</td>
																			<td width="2%" align="left" valign="middle" class="add_title">&nbsp;</td>
																		  <td width="21%" align="left" valign="middle">&nbsp;</td>
																		</tr>
																		
																		
																		<tr>
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun1();" value="Search" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																	  </tr>
																  </table>
																	<br /><br />
																	<table width="100%" border="0">
																	<?php if($getrelResArr[0]["id"]!=""){ ?>
																		<tr>
																			<td width="91%" align="right">Total Crew Count: <b><?php   echo sqlsrv_num_rows($stmt1); ?></b></td>
																			<td width="9%" align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ></a></td>
																		</tr>
																	</table>
																	<?php } ?>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="3%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="15%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Rank Exp. </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Vssl. Type</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Vessel</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Expt. Joining</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Joining Port </td>
																			<td width="12%" align="left" valign="middle" class="table_th">Planned by</td>
																			<td width="16%" align="left" valign="middle" class="table_th">Remarks</td>
																			
																		</tr>
																		<?php
																		
																		if($getrelResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getrelResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getrelResArr[$iCount]["rank"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getrelResArr[$iCount]["rnk_exp"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getrelResArr[$iCount]["shptyp_name"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ($getrelResArr[$iCount]["vssl"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date(($getrelResArr[$iCount]["ex_join"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getrelResArr[$iCount]["join_prt"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getrelResArr[$iCount]["fullname"]));?></td>
																			
																			
																			<td  valign="middle" class="table_td" ><textarea><?php echo stripslashes($getrelResArr[$iCount]["remarks"]); ?></textarea></td>
													
													
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="13" align="center" height="50" class="table_th">No Records</td>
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
			window.location="intplaner.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				var date = $("#datepicker").val();
				if(date === '') {
					alert('Please Select Date');
					$("#datepicker").focus();
				}else{

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
					document.frmstate.submit();
				}
				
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
					url: "intajax.php",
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
						url: "statajax.php",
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
	<link rel="stylesheet" id="current-theme" href="../crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="../crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
