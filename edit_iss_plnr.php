<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');





function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}


function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

$selQry5="select * from ".RISKLEVEL." where stat=1 ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".ISSUESUPERS." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".ISSUEVESSELTYPE." where stat=1 ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".ISSUECATEGORY." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".ISSUEDOC." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

$selQry="SELECT *  FROM ".ISSUEPLANNER." a   left join ".RISKLEVEL." b on a.risk_lvl=b.id   where  a.id='".$_REQUEST["id"]."'  ";
$getlvlResArr=showDBData( $conn, $selQry );




if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		
		
			
				$upsqry="update ".ISSUEPLANNER."  set doi = (?),status = (?),crmk = (?),edit_by = (?),edit_on = (?) WHERE id='".$_REQUEST["id"]."' ";
			 $var = array($_REQUEST["txtdoi"],$_REQUEST["selst"],$_REQUEST["txtcrmk"],$_SESSION['name'],$date);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					?><script>alert('Successfully Updated');
					window.location="iss_plnr.php";</script><?php
				}else{
					$succMsgVal1= "Error in adding";
				}
			
			

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="css/style.css">
<script>
  $(function() {
    $( "#datepicker" ).datepicker({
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Update Manning Issue Tracker - Status</td>
							</tr>
							<tr>
								<td align="right"><a href="iss_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo date_format($getlvlResArr[0]['date'],'d/m/Y');?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Source of Issue</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><textarea id="txtsoi" name="txtsoi" rows="4" cols="30" ><?php echo $getlvlResArr[0]['soi']; ?></textarea></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type/Office</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="txtvssltyp" name="txtvssltyp" id="txtvssltyp" >
													  <option value="">Select </option>
													  <?php  
														  for($vacount=0;$vacount<count($query7);$vacount++){   ?>                                            <option value="<?php echo attr($query7[$vacount]['id']); ?>" <?php if($query7[$vacount]['id']==$getlvlResArr[0]['vo'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vacount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  
											  </td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Details of Issue/Feedbacks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtdoi" name="txtdoi" rows="4" cols="30" ><?php echo $getlvlResArr[0]['doi']; ?></textarea></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Issue Category </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtisscat" name="txtisscat" id="txtisscat" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['iss_cat'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Risk Level </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrsklvl" name="selrsklvl" id="selrsklvl" >
													  <option value="">Select Level</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query5);$vmcount++){   ?>                                            <option value="<?php echo attr($query5[$vmcount]['id']); ?>" <?php if($query5[$vmcount]['id']==$getlvlResArr[0]['risk_lvl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">P.I.C</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle">
												<select class="txtpic" name="txtpic" id="txtpic" >
													  <option value="">Select </option>
													  <?php  
														  for($vccount=0;$vccount<count($query6);$vccount++){   ?>                                            <option value="<?php echo attr($query6[$vccount]['id']); ?>" <?php if($query6[$vccount]['id']==$getlvlResArr[0]['pic'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vccount]['name']; ?></option>                                            <?php    } ?>
													</select >
												</td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Target Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo date_format($getlvlResArr[0]['tr_dt'],'d/m/Y');?>"></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk" name="txtrmk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['rmk']; ?></textarea></td>
											</tr>
										    <tr>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">DOC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle">
												<select class="txtdoc" name="txtdoc" id="txtdoc" >
													  <option value="">Select Level</option>
													  <?php  
														  for($vbcount=0;$vbcount<count($query9);$vbcount++){   ?>                                            <option value="<?php echo attr($query9[$vbcount]['id']); ?>" <?php if($query9[$vbcount]['id']==$getlvlResArr[0]['doc'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vbcount]['name']; ?></option>                                            <?php    } ?>
													</select >
												</td>
                                              <td height="49" align="left" valign="middle" class="add_title">Status</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="selst" name="selst" id="selst" >
													  <option value="">Select Status</option>
													  <option value="Open" <?php if($getlvlResArr[0]['status']=="Open" ){?> selected="selected" <?php }?> >Open</option>
													  <option value="Closed" <?php if($getlvlResArr[0]['status']=="Closed" ){?> selected="selected" <?php }?> >Closed</option>
													</select >	
											  </td>
										      <td width="11%" height="39" align="left" valign="middle" class="add_title">Closing Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtcrmk" name="txtcrmk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['crmk']; ?></textarea></td>
									      </tr>
										   
										   
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
				var stat = $("#selst").val();
				var crmk = $("#txtcrmk").val();
				
				if( stat === '') {
					alert('Please select Status');
					$("#selst").focus();
				}
				else if( crmk === '') {
					alert('Please enter closing remark');
					$("#selst").focus();
				}
				
				
				
				
				
				else
				{
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();
				}
		}				
		//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="edit_iss_plnr.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
