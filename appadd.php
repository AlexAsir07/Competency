<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
error_reporting(E_ERROR | E_PARSE);
//Check Admin Login
 
$conidition="";
//Start:Get State Details
if(isset($_REQUEST["hdnFrmAddAction"]) && $_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	if($_REQUEST["txtStatename"]!=""){
		$wConditon.=" and ( a.crew_id like '%".$_REQUEST["txtStatename"]."%'";
	}
	if($_REQUEST["txtStatename"]!=""){
		$wConditon.=" or (a.crew_name+ ' ' +LTRIM(a.lastname) LIKE '%".$_REQUEST["txtStatename"]."%') ";
	}
	if($_REQUEST["txtStatename"]!=""){
		$wConditon.=" or (a.crew_name+ ' ' +LTRIM(b.rank) LIKE '%".$_REQUEST["txtStatename"]."%')";
	}
	if($_REQUEST["txtStatename"]!=""){
		$wConditon.=" or a.lastname like '%".$_REQUEST["txtStatename"]."%'";
	}
	if($_REQUEST["txtStatename"]!=""){
		$wConditon.=" or (b.rank LIKE '%".$_REQUEST["txtStatename"]."%') )";
	}
$selQry="SELECT a.c_id,a.lastname,a.crew_id,a.crew_name,b.rank FROM ".CREWVIEW." a  left join ".RANKMASTER." b on a.Rank=b.id  where a.c_id!=''  $wConditon order by a.crew_id asc";
$getlvlResArr=showDBData( $conn, $selQry );
}

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Appraisal Trainings</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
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
												<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Appraisal  Manangment </td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="appview.php" class="addlink"><em>View</em></a>| &nbsp; <a href="apptr.php" class="addlink"><em>Tr.Wise</em></a></td>
											</tr>
											
											
											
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
																			<td width="17%" height="38" align="left" valign="middle" class="table_th"></td>
																			<td width="0%" align="center" valign="middle" class="table_th"></td>
																			<td width="12%" height="38" align="left" valign="middle" class="table_th"></td>
																			<td width="21%" align="left" valign="middle">Crew id / Crew name </td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="49%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:154px; height:23px; font-size:14px; "  value="<?php  isset($_REQUEST["txtStatename"]); echo strip_tags(stripslashes($_REQUEST["txtStatename"])); ?>" /></td>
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
																<?php if(isset($_REQUEST["hdnFrmAddAction"]) && $_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){ ?>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="5%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew ID</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Crew Name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="23%" align="center" class="table_th">Actions</td>
																		</tr>
																		<?php
																		if($getlvlResArr[0]["c_id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_id"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_name"])." ".stripslashes($getlvlResArr[$iCount]["lastname"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			
																			<td align="center"><a href="appedit1.php?editIdVal=<?php echo $getlvlResArr[$iCount]["c_id"];?>&sname=<?php echo h(\$_REQUEST["txtStatename"]); ?>" class="table_td">Add</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="appedit.php?editIdVal=<?php echo $getlvlResArr[$iCount]["c_id"];?>&sname=<?php echo h(\$_REQUEST["txtStatename"]); ?>" class="table_td">Edit</a>&nbsp;&nbsp;</td>
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="9" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
																<?php } ?>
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
			window.location="appadd.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
		}
	</script>
	
</body>
</html>
