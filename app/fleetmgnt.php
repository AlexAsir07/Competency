<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
//Check Admin Login
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }

error_reporting(E_ERROR | E_PARSE);
 //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["uname"];

 
//Start:Get Delete Data
if(isset($_REQUEST["deleteId"]) && $_REQUEST["deleteId"]!=""){
			 $upsqry="update ".FLEETMANAGEMENT."  set stat = (?) , edit_by =(?) , edit_on =(?) WHERE id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var = array('R',$name,$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }else{
				 $succMsgVal="Successfully Removed";
				 }
}
//End:Get Delete Data


//vessel,marine,fleet,tech,fleeteng
	  
	  
//Start:Get State Details
if(isset($_REQUEST["hdnFrmAddAction"]) && $_REQUEST["hdnFrmAddAction"]=="SearchFrmListing"){
	if(isset($_REQUEST["txtStatename"]) && $_REQUEST["txtStatename"]!="" ){
		$conidition=" AND a.vessel like '%" .addslashes($_REQUEST["txtStatename"])."%'";
	}
	if(isset($_REQUEST["txtgrp"]) && $_REQUEST["txtgrp"]!="" ){
		$conidition=" AND a.group_id = '" .($_REQUEST["txtgrp"])."'";
	}
	if(isset($_REQUEST["txtflte"]) && $_REQUEST["txtflte"]!="" ){
		$conidition=" AND ( a.marine = '" .($_REQUEST["txtflte"])."'  or 
a.tech = '" .($_REQUEST["txtflte"])."' or a.fleet = '" .($_REQUEST["txtflte"])."' or	a.fleeteng = '" .($_REQUEST["txtflte"])."'	)";
	}
	
}
   $selQry="SELECT a.id,b.Fullname Marine,c.Fullname Techinal,d.Fullname Fleetdeck,e.Fullname Fleeteng,a.vessel,f.group_name FROM ".FLEETMANAGEMENT." a left  join ".LOGINDETAILS." b on a.marine=b.id  left join ".LOGINDETAILS." c on a.tech=c.id  left join ".LOGINDETAILS." d on a.fleet=d.id left join ".LOGINDETAILS." e on a.fleeteng=e.id left join ".GROUP." f on a.group_id= f.id where a.stat='A' and a.id !='' $conidition order by a.id asc";
$getlvlResArr=showDBData( $conn, $selQry );

$selQry2="select * from ".LOGINDETAILS." where  stat='A' and usertype in(1,2,3) order by Fullname asc";
$query2=showDBData( $conn, $selQry2 );

$selQry88="select  id,group_name  from ".GROUP." where stat='A'  ";
$query88=showDBData( $conn, $selQry88 );

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="<?php echo WEBSITE_MAINPATH_CSS;?>mm_entertainment.css" rel="stylesheet" type="text/css" />
</head>
<body bgcolor="#ECECEC">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>E-Appraisal</h1></td>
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
			<td bgcolor="#cc3300" height="2"><img src="mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td height="300" align="center" valign="top">
				<table width="100%" border="0">
				  <tr>
				  	<td>
						<table width="100%" border="1">
							<tr>
								<td width="100%" valign="top">	
								  	<table width="100%" align="right" border="0"  >
										<tr>
											<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Fleet Management </td>
										</tr>
										<tr>
											<td align="right"><a href="dashboard.php" class="addlink"><em>Home</em></a> | <a href="fleetadd.php" class="addlink"><em>Add</em></a> </td>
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
															<td width="100%" align="center">
																<table width="70%" border="0">
																	<tr>
																		<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Type </td>
																	</tr>
																	<tr>
																		
																	    <td width="10%" align="left" valign="middle">Vessel Name</td>
																		
																		<td width="1%" align="center" valign="middle" class="table_th">:</td>
																	  <td width="25%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:154px; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtStatename"])); ?>"/></td>
																	  
<td width="10%" height="38" align="left" valign="middle" class="table_th">Group</td>
																		<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		<td width="15%" height="38" align="left" valign="middle" class="table_th"><select class="txtgrp" name="txtgrp" id="txtgrp" >
													<option value="">Select Group</option>
													<?php  
														  for($mhcount=0;$mhcount<count($query88);$mhcount++){   ?>
													<option value="<?php echo attr($query88[$mhcount]['id']); ?>" <?php if($query88[$mhcount]['id']==$_REQUEST['txtgrp'] ){?> selected="selected" <?php }?> ><?php echo $query88[$mhcount]['group_name']; ?></option>
													<?php    } ?>
													</select > </td>
																		
																		<td width="10%" height="38" align="left" valign="middle" class="table_th">Super</td>
																		<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		<td width="15%" height="38" align="left" valign="middle" class="table_th"><select class="txtflte" name="txtflte" id="txtflte" >
													<option value="">Select </option>
													<?php  
														  for($mcount=0;$mcount<count($query2);$mcount++){   ?>
													<option value="<?php echo attr($query2[$mcount]['id']); ?>" <?php if($query2[$mcount]['id']==$_REQUEST['txtflte'] ){?> selected="selected" <?php }?>><?php echo $query2[$mcount]['Fullname']; ?></option>
													<?php    } ?>
													</select > </td>
																		
																	</tr>
																	<tr>
																		<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Submit" />
																	&nbsp;&nbsp;&nbsp;
																	<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																	</tr>
															  </table>
															</td>
														</tr>
														<tr>
															<td width="84%" align="center">
																<table width="100%" border="1" >
																	<tr>
																		<td width="4%" height="39" align="left" valign="middle" class="table_th">No.</td>
																		<td width="15%" align="left" valign="middle" class="table_th">Vessel Name</td>
																		<td width="8%" align="left" valign="middle" class="table_th">Group</td>
																		<td width="15%" align="left" valign="middle" class="table_th">Technical Supdt</td>
																		<td width="15%" align="left" valign="middle" class="table_th">Marine Supdt</td>
																		<td width="15%" align="left" valign="middle" class="table_th">Fleet Head(Deck|)</td>
																		<td width="15%" align="left" valign="middle" class="table_th">Fleet Head(Engine)</td>
																		<td width="20%" align="center" class="table_th">Actions</td>
																	</tr>
																	<?php
																	if($getlvlResArr[0]["id"]!=""){
																	for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																	<tr>
																		<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vessel"]);?></td>
																		
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["group_name"]);?></td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["Techinal"]);?></td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["Marine"]);?></td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["Fleetdeck"]);?></td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["Fleeteng"]);?></td>
																		<td align="center"><a href="fleetedit.php?editIdVal=<?php echo $getlvlResArr[$iCount]["id"];?>" class="table_td">Edit</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="fleetmgnt.php?deleteId=<?php echo $getlvlResArr[$iCount]["id"];?>" onClick="return confirm('Are you want to delete this details?');" class="table_td">Delete</a></td>
																	</tr>
																	<?php
																	}
																	}else{?>
																	<tr>
																		<td colspan="8" align="center" height="50" class="table_th">No Records</td>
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
			window.location="fleetmgnt.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
		}
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
