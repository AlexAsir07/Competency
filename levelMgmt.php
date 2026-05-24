<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
error_reporting(0);

$conn=estDBConnForcontinentalwhoswho();
//Check Admin Login
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


//Date
$date = date('Y-m-d H:i:s');


//functions

function writtenVal($value){

$conn=estDBConnForcontinentalwhoswho();
$selQry1="SELECT count(distinct qus_id) as val FROM ".WRQUSMASTER." where stat='A' and lvl_id  like '%$value%' ";
$query1=showDBData( $conn, $selQry1 );

	if($query1[0]['val']!=""){
		return $query1[0]['val'];
	}else{
		return 0;
	}

}

function oralVal($value){

$conn=estDBConnForcontinentalwhoswho();
$selQry2="SELECT count(distinct rqus_id) as val FROM ".ORALTESTMASTER." where stat='A' and lvl_id like '%$value%' ";
$query2=showDBData( $conn, $selQry2 );

	if($query2[0]['val']!=""){
		return $query2[0]['val'];
	}else{
		return 0;
	}


}

//Start:Get Delete Data
if(isset($_REQUEST["deleteId"]) && $_REQUEST["deleteId"]!=""){
			 $upsqry="update ".LEVEL."  set stat = (?) , edit_by= (?) , edit_on = (?) WHERE lvl_id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var = array('R',$_SESSION["name"],$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }else{
				 $succMsgVal="Successfully deleted level details";
				 }
}
//End:Get Delete Data

//Start:Get State Details
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing"){
	if(isset($_REQUEST["txtStatename"]) && $_REQUEST["txtStatename"]!="" ){
		$conidition=" AND lvl_name like '%" .addslashes($_REQUEST["txtStatename"])."%'";
	}
}
$selQry="SELECT lvl_id,lvl_name FROM ".LEVEL." where stat='A' and lvl_id !='' $conidition order by lvl_id asc";
$getlvlResArr=showDBData( $conn, $selQry );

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
											<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Level Management </td>
										</tr>
										<tr>
											<td align="right"><a href="datapage.php" class="addlink"><em>Home</em></a> | <a href="lvladd.php" class="addlink"><em>Add Level </em></a></td>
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
																		<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Level</td>
																	</tr>
																	<tr>
																		<td width="18%" height="38" align="left" valign="middle" class="table_th"></td>
																		<td width="1%" align="center" valign="middle" class="table_th"></td>
																		<td width="18%" height="38" align="left" valign="middle" class="table_th"> </td>
																	    <td width="18%" align="left" valign="middle">Level Name</td>
																		
																		<td width="1%" align="center" valign="middle" class="table_th">:</td>
																	  <td width="48%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:154px; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtStatename"])); ?>"/></td>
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
															<td width="84%" align="center">
																<table width="100%" border="1" >
																	<tr>
																		<td width="8%" height="39" align="left" valign="middle" class="table_th">No.</td>
																		<td width="35%" align="left" valign="middle" class="table_th">Level Name</td>
																		<td width="20%" align="left" valign="middle" class="table_th">Written</td>
																		<td width="20%" align="left" valign="middle" class="table_th">Oral</td>
																		<td width="23%" align="center" class="table_th">Actions</td>
																	</tr>
																	<?php
																	if($getlvlResArr[0]["lvl_id"]!=""){
																	for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																	<tr>
																		<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																		<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["lvl_name"]);?></td>
																		<td width="20%" align="left" valign="middle" class="table_td"><a href="writtenview.php?editIdVal=<?php echo $getlvlResArr[$iCount]["lvl_id"];?>" ><?php echo writtenVal($getlvlResArr[$iCount]["lvl_id"]); ?></a></td>
																		<td width="20%" align="left" valign="middle" class="table_td"><a href="oralview.php?editIdVal=<?php echo $getlvlResArr[$iCount]["lvl_id"];?>" ><?php  echo oralVal($getlvlResArr[$iCount]["lvl_id"]); ?></a></td>
																		<td align="center"><a href="lvlEdit.php?editIdVal=<?php echo $getlvlResArr[$iCount]["lvl_id"];?>" class="table_td">Edit</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="levelMgmt.php?deleteId=<?php echo $getlvlResArr[$iCount]["lvl_id"];?>" onClick="return confirm('Are you want to delete this Level?');" class="table_td">Delete</a></td>
																	</tr>
																	<?php
																	}
																	}else{?>
																	<tr>
																		<td colspan="5" align="center" height="50" class="table_th">No Records</td>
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
			window.location="levelMgmt.php";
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
