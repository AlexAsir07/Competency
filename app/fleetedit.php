<?php
/*
* @version		$Id: stateAdd.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
//Check Admin Login
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }



 //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];


//Start : Get State Details to Edit
if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
			 $upsqry="update ".FLEETMANAGEMENT."  set marine = (?),tech = (?),fleet = (?) ,fleeteng = (?) , edit_by =(?) , edit_on =(?) WHERE id='".$_REQUEST["editIdVal"]."' ";
			 $var = array($_REQUEST["txtmar"],$_REQUEST["txttech"],$_REQUEST["txtflt"],$_REQUEST["txtflte"],$name,$date);
			 //print_r($var);
			if(!sqlsrv_query($conn, $upsqry, $var)){
				$succMsgVal1="Error Occurs!!!";
			}else{
				$succMsgVal="Successfully updated rank details";
			}
}
//End : Get State Details to Edit

//Start : Get Edit State Details

$selQry="select * from ".FLEETMANAGEMENT." where id='".$_REQUEST["editIdVal"]."'" ;
$getStateResArr=showDBData($conn,$selQry);


$selQry8="select distinct vssl  from ".BASICDETAIL." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );



$selQry2="select * from ".LOGINDETAILS." where usertype=1 and stat='A' ";
$query2=showDBData( $conn, $selQry2 );

$selQry3="select * from ".LOGINDETAILS." where usertype=2 and stat='A' ";
$query3=showDBData( $conn, $selQry3 );

$selQry4="select * from ".LOGINDETAILS." where usertype=3 and stat='A' ";
$query4=showDBData( $conn, $selQry4 );



$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="<?php echo WEBSITE_MAINPATH_CSS;?>mm_entertainment.css" rel="stylesheet" type="text/css" />

<?php //Start : Wysiwyg Editer Files ?>
<script type="text/javascript" src="htmlEditor/scripts/jquery-1.3.2.js"></script>
<script type="text/javascript" src="htmlEditor/scripts/jHtmlArea-0.7.5.js"></script>
<link rel="Stylesheet" type="text/css" href="htmlEditor/style/jHtmlArea.css" />
<script type="text/javascript">
	$(function() {
		$("textarea").htmlarea(); // Initialize jHtmlArea's with all default values
		//window.setTimeout(function() { $("form").submit(); }, 3000);
	});
</script>
<?php //End : Wysiwyg Editer Files ?>
</head>
<body bgcolor="#ECECEC">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>E-Appraisal</h1> </td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td height="300" align="center" valign="top">
				<table width="100%" border="1">
				  <tr>
					<td width="100%" valign="top">
						<table width="100%" border="0">
							<tr>
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Edit Fleet </td>
							</tr>
							<tr>
								<td align="right"><a href="dashboard.php" class="addlink"><em>Home</em></a> | <a href="fleetmgnt.php" class="addlink"><em>Back to Fleet Management</em></a></td>
							</tr>
							<tr>
								<td align="center">
									<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
									<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
									<input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
										<table width="87%" border="0"><?php
											if($succMsgVal!=""){?>
												<tr>
													<td align="center" valign="middle" class="succMag" colspan="9"><?php echo $succMsgVal;?></td>
												</tr><?php
											}?><?php 
											if($succMsgVal1!=""){?>
												<tr>
													<td align="center" valign="middle"colspan="9" style="color:#FF0000"><?php echo $succMsgVal1;?></td>
												</tr><?php
											}?> 
											
												<tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Vessel Name</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtvssl" name="txtvssl" id="txtvssl" disabled="true" >
													<option value="">Select Vessel</option>
													<?php  
														  for($icount=0;$icount<count($query8);$icount++){   ?>
													<option value="<?php echo attr($query8[$icount]['vssl']); ?>" <?php if($query8[$icount]['vssl']==$getStateResArr[0]['vessel'] ){?> selected="selected" <?php }?>><?php echo $query8[$icount]['vssl']; ?></option>
													<?php    } ?>
													</select >
												</td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Marine Supdt </td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtmar" name="txtmar" id="txtmar" >
													<option value="">Select Marine Supdt</option>
													<?php  
														  for($jcount=0;$jcount<count($query3);$jcount++){   ?>
													<option value="<?php echo attr($query3[$jcount]['id']); ?>" <?php if($query3[$jcount]['id']==$getStateResArr[0]['marine'] ){?> selected="selected" <?php }?> ><?php echo $query3[$jcount]['Fullname']; ?></option>
													<?php    } ?>
													</select >
												</td>
												<td width="10%" align="left" valign="middle">Technical Supdt</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" valign="middle"><select class="txttech" name="txttech" id="txttech" >
													<option value="">Select Technical Supdt</option>
													<?php  
														  for($kcount=0;$kcount<count($query2);$kcount++){   ?>
													<option value="<?php echo attr($query2[$kcount]['id']); ?>" <?php if($query2[$kcount]['id']==$getStateResArr[0]['tech'] ){?> selected="selected" <?php }?>  ><?php echo $query2[$kcount]['Fullname']; ?></option>
													<?php    } ?>
													</select ></td>
												<td width="10%" align="left" valign="middle">Fleet Head (Deck)</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" valign="middle"><select class="txtflt" name="txtflt" id="txtflt" >
													<option value="">Select Fleet Head</option>
													<?php  
														  for($mcount=0;$mcount<count($query4);$mcount++){   ?>
													<option value="<?php echo attr($query4[$mcount]['id']); ?>" <?php if($query4[$mcount]['id']==$getStateResArr[0]['fleet'] ){?> selected="selected" <?php }?> ><?php echo $query4[$mcount]['Fullname']; ?></option>
													<?php    } ?>
													</select ></td>	
												<td width="10%" align="left" valign="middle">Fleet Head (Engine)</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" valign="middle"><select class="txtflte" name="txtflte" id="txtflte" >
													<option value="">Select Fleet Head</option>
													<?php  
														  for($mcount=0;$mcount<count($query4);$mcount++){   ?>
													<option value="<?php echo attr($query4[$mcount]['id']); ?>" <?php if($query4[$mcount]['id']==$getStateResArr[0]['fleeteng'] ){?> selected="selected" <?php }?> ><?php echo $query4[$mcount]['Fullname']; ?></option>
													<?php    } ?>
													</select ></td>	
											</tr>
											
										    
											
											
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Back" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="ajax-loader.gif" /></div></td>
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
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
			var contactNo = $("#txtStatename").val();
			var filter = /^[a-zA-Z0-9() ]+$/;
			if($("#txtStatename").val()==""){
				inlineMsg('txtStatename','Please enter Statename',3);	
				$("#txtStatename").focus();
				return false;
				}else if(!filter.test(contactNo)) {
					alert('Enter a valid Statename.');
					$("#txtStatename").focus();
					return false;

				}
				$("#lodingDivId").show();
				$("#submitDivId").hide();
				$("#hdnFrmEditAction").val("AddCompleted")
				document.frmAdd.submit();
		}
				//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="fleetmgnt.php";
		}
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
