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
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


  //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];



//Start : Get State Details to Edit
if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
			 $upsqry="update ".AREAS."  set test_id = (?),testname = (?)  , edit_by =(?) , edit_on =(?)  WHERE a_id='".$_REQUEST["editIdVal"]."' ";
			 $var = array($_REQUEST["txttyp"],$_REQUEST["txtStatename"],$name,$date);
			if(!sqlsrv_query($conn, $upsqry, $var)){
				$succMsgVal1="The Shiptype Name is Already Exists!!!";
			}else{
				$succMsgVal="Successfully updated Shiptype details";
			}
}
//End : Get State Details to Edit

//Start : Get Edit State Details
$selQry="select *,b.shptyp_id from ".AREAS." a left join ".TEST." b on a.test_id=b.test_id where a_id='".$_REQUEST["editIdVal"]."'" ;
$getStateResArr=showDBData($conn,$selQry);
//End : Get Edit State Details





$selQry8="select shptyp_id,shptyp_name from ".SHIP." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select test_id,test_name from ".TEST." where stat='A' ";
$query9=showDBData( $conn, $selQry9 );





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
					    <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1> </td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="product/logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Edit Area </td>
							</tr>
							<tr>
								<td align="right"><a href="datapage.php" class="addlink"><em>Home</em></a> | <a href="areaMgmt.php" class="addlink"><em>Back to Area Management</em></a></td>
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
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Shiptype Name</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl" >
													<option value="">Select Level</option>
													<?php  
														  for($icount=0;$icount<count($query8);$icount++){   ?>
													<option value="<?php echo attr($query8[$icount]['shptyp_id']); ?>" <?php if($query8[$icount]['shptyp_id']==$getStateResArr[0]['shptyp_id'] ){?> selected="selected" <?php }?>><?php echo $query8[$icount]['shptyp_name']; ?></option>
													<?php    } ?>
													</select >
												</td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Function Name </td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txttyp" name="txttyp" id="txttyp" >
													<option value="">Select Type</option>
													<?php  
														  for($jcount=0;$jcount<count($query9);$jcount++){   ?>
													<option value="<?php echo attr($query9[$jcount]['test_id']); ?>" <?php if($query9[$jcount]['test_id']==$getStateResArr[0]['test_id'] ){?> selected="selected" <?php }?>><?php echo $query9[$jcount]['test_name']; ?></option>
													<?php    } ?>
													</select >
												</td>
												<td width="10%" align="left" valign="middle">Area Name</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:160px; height:23px; font-size:14px" value="<?php echo attr($getStateResArr[0]['testname']); ?>" required /></td>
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
			<td valign="top">&nbsp; <br></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<script language="javascript" type="text/javascript">
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
			
				$("#lodingDivId").show();
				$("#submitDivId").hide();
				$("#hdnFrmEditAction").val("AddCompleted")
				document.frmAdd.submit();
		}
				//---------------------------------------------------------------------------ajax1  txtlvl2
			$(".txtlvl").change(function()
			{
			var id=$(this).val();
			var dataString = 'shipid='+ id;
			
			$.ajax
			({
			type: "POST",
			url: "ajax_city.php",
			data: dataString,
			cache: false,
			success: function(html)
			{
			$(".txttyp").html(html);
			} 
			});
			
			});		
		
				//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="areaMgmt.php";
		}
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
