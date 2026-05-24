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

//Check Admin Login


$selQry5="select * from ".DNSFUNCTION." where stat='A'";
$query5=showDBData( $conn, $selQry5 );


//Start:Get Delete Data
if(isset($_REQUEST["deleteId"]) && $_REQUEST["deleteId"]!=""){
			 $upsqry="update ".DNSQUESTION."  set stat = (?) WHERE qus_id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var = array('R');
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 
			 
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
			if ($quy1 )
			{
				$succMsgVal="Successfully deleted ";
			}else{
				die('Error: ' . sqlsrv_errors());
			}
}
//End:Get Delete Data


$conidition="";
//Start:Get State Details
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" || $_REQUEST["txtStatename"]!=""){
	if(isset($_REQUEST["txtlvl"]) && $_REQUEST["txtlvl"]!="" ){
		$conidition.=" AND( a.fn_id = '" .addslashes($_REQUEST["txtlvl"])."')";
	}
	
	if(isset($_REQUEST["txtStatename"]) && $_REQUEST["txtStatename"]!="" ){
		$conidition.=" AND( a.qus like '%" .addslashes($_REQUEST["txtStatename"])."%')";
	}
	

}
$selQry="SELECT distinct a.qus_id,a.qus,a.image_filename,d.fn_nme  FROM ".DNSQUESTION." a  left join ".DNSFUNCTION." d on a.fn_id=d.id  where a.stat='A' and a.qus_id !='' $conidition order by a.qus_id asc ";
$getlvlResArr=showDBData( $conn, $selQry ); 
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );

$setTokenVal=time().rand(9, 999999);
$seftsidePanelVal=1;
//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="<?php echo WEBSITE_MAINPATH_CSS;?>mm_entertainment.css" rel="stylesheet" type="text/css" />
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
												<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Written Question Manangment </td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a>&nbsp; |&nbsp;<a href="adddns.php" class="addlink"><em>Add</em></a> </td>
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
																	<table width="76%" height="125" border="0">
																		<tr>
																			<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search</td>
																		</tr>
																		<tr>
																			<td width="8%" height="39" align="left" valign="middle" class="add_title">Level</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="41%" align="left" valign="middle">
																				 <select class="txtlvl" name="txtlvl" id="txtlvl" style="width:80%;" >
																				 <option value="">Select Level</option>
																				<?php  
																					  for($jcount=0;$jcount<count($query5);$jcount++){   ?>
																				<option value="<?php echo attr($query5[$jcount]['id']); ?>" <?php if($query5[$jcount]['id']==$_REQUEST['txtlvl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['fn_nme']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="11%" height="39" align="left" valign="middle" class="add_title">Question</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="38%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:80%; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtStatename"])); ?>" /></td>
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
																<td width="84%" height="70%" align="center" >


																	<table width="100%">
																	<?php if($getlvlResArr[0]["qus_id"]!=""){ ?>
																		<tr>
																			<td align="right">Total : <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			
																		</tr>
																	<?php	}?>
																	</table>


																	<table width="100%" border="1"  >
																		<tr>
																			<td width="5%" height="39" align="left" valign="middle" class="table_th">No.</td>
																			<td width="25%" align="left" valign="middle" class="table_th">Function</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Question</td>
																			<td width="10%" align="center" class="table_th">Actions</td>
																		</tr>
																		<?php
																		if($getlvlResArr[0]["qus_id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["fn_nme"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["qus"]);?></td>
																			<td align="center"><a href="editdns.php?editIdVal=<?php echo $getlvlResArr[$iCount]["qus_id"];?>&sname=<?php echo h(\$_REQUEST["txtStatename"]); ?>" class="table_td">Edit</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="wdns.php?deleteId=<?php echo $getlvlResArr[$iCount]["qus_id"];?>&txtStatename=<?php echo h(\$_REQUEST["txtStatename"]); ?>" onClick="return confirm('Are you want to delete this Question?');" class="table_td">Delete</a></td>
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
			window.location="wegcd.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
		}


				//---------------------------------------------------------------------------Level Change  
		$(".txtlvl").change(function()
		{
		var id=$(this).val();
		var dataString = 'levelid='+ id;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtdep").html(html);
		$(".txtfunc").html('');
		$(".txtshptyp").html('');
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Department Change
		$("#txtdep").change(function()
		{
		var typeid=$(this).val();
		var levelid=$("#txtlvl").val();
		var dataString = 'levelid='+ levelid;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_rank.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtshptyp").html(html);
		$(".txtfunc").html('');
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Shiptype Change
		$(".txtshptyp").change(function()
		{
		var id=$(this).val();
		var levelid=$("#txtlvl").val();
		var typeid=$("#txtdep").val();
		var dataString = 'shipid='+ id +'&levelid='+levelid +'&typeid='+typeid;
		//alert(dataString);
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		//alert(html);
		$(".txtfunc").html(html);
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//-------------------------------------------------------------------------Function Change
		$(".txtfunc").change(function()
		{



		var id=$(this).val();
		var dataString = 'id='+ id;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtarea").html(html);
		} 
		});
		});		
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="../crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="../crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
