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



$selQry1="select * from ".USPLANNER." where id='".$_REQUEST["id"]."' ";
$query1=showDBData( $conn, $selQry1 );


$selQry5="select id,rank as name from ".RANKMASTER." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select id,name from ".USSTATUS." where stat='1' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select id,name from ".USVISATYPE." where stat='1' ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select id,name from ".USCOMPANY." where stat='1' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select id,name from ".USTEAM." where stat='1' ";
$query9=showDBData( $conn, $selQry9 );

$selQry4="select id,name from ".USAPPROVAL." where stat='1' ";
$query4=showDBData( $conn, $selQry4 );

$selQry3="select id,name from ".USLOCATION." where stat='1' ";
$query3=showDBData( $conn, $selQry3 );

$selQry2="select id,name from ".USCATEGORY." where stat='1' ";
$query2=showDBData( $conn, $selQry2 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		if(sanitize_filename($_FILES["flname"]["name"])!=''){
			$fileNamevalue = time().sanitize_filename(sanitize_filename($_FILES["flname"]["name"]));
			$uploaddir      = "US/";
			$uploadfile     = $uploaddir . $fileNamevalue;
			move_uploaded_file($_FILES['flname']['tmp_name'], $uploadfile);
		}else{
			$fileNamevalue=$_REQUEST["hdnfilename"];
		}
		
			
				$upsqry="update ".USPLANNER."  set conf_num =(?), urmk =(?), app_status=(?), status = (?),sign_by = (?),path = (?),edit_by = (?),edit_on = (?) WHERE id='".$_REQUEST["id"]."' ";
			 $var = array($_REQUEST["txtconf"],$_REQUEST["txturmk"],$_REQUEST["selast"],$_REQUEST["selst"],$_REQUEST["selsign"],$fileNamevalue,$_SESSION['name'],$date);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					?><script>alert('Successfully Updated');
					window.location="us_plnr.php";</script><?php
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; ">US VISA Application</td>
							</tr>
							<tr>
								<td align="right"><a href="us_plnr.php" class="addlink"><em>Back</em></a> </td>
							</tr>
							<tr>
								<td align="center">
									<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
									<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
									<input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
									<input type="hidden" name="hdnfilename" id="hdnfilename" value="<?php echo attr($query1[0]['path']); ?>" />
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Application Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo date_format($query1[0]['app_dt'],'d/m/Y');?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Letter Head Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtrefnum" name="txtrefnum" value="<?php echo attr($query1[0]['us_ref_num']); ?>" readonly /></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtsname" name="txtsname" value="<?php echo attr($query1[0]['app_name']); ?>" readonly /></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Passport Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="txtpptnum" name="txtpptnum" value="<?php echo attr($query1[0]['ppt_no']); ?>" readonly /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date Of Birth</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1" value="<?php echo date_format($query1[0]['app_dob'],'d/m/Y');?>" readonly >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Rank </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrnk" name="selrnk" id="selrnk"  disabled="true" >
													  <option value="">Select Rank</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query5);$vmcount++){   ?>                                            <option value="<?php echo attr($query5[$vmcount]['id']); ?>" <?php if($query5[$vmcount]['id']==$query1[0]['rnk'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Appointment Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker3" name="datepicker3" value="<?php echo date_format($query1[0]['appt_dt'],'d/m/Y');?>" readonly ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Appointment Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selaloc" name="selaloc" id="selaloc" disabled="true" >
													  <option value="">Select</option>

													  <?php  
														  for($vicount=0;$vicount<count($query3);$vicount++){   ?>                                            <option value="<?php echo attr($query3[$vicount]['id']); ?>" <?php if($query3[$vicount]['id']==$query1[0]['appt_loc'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vicount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Submission Location </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selsloc" name="selsloc" id="selsloc" disabled="true" >
													  <option value="">Select</option>
													  <?php  
														  for($vjcount=0;$vjcount<count($query3);$vjcount++){   ?>                                            <option value="<?php echo attr($query3[$vjcount]['id']); ?>" <?php if($query3[$vjcount]['id']==$query1[0]['sub_loc'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vjcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
											</tr>
											
											
											
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Planned Ship</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="txtplnship" name="txtplnship" value="<?php echo attr($query1[0]['pln_ship']); ?>" readonly /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date of Joining</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo date_format($query1[0]['doj'],'d/m/Y');?>" readonly >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Port of Joining </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<input type="text" id="txtpoj" name="txtpoj" value="<?php echo attr($query1[0]['poj']); ?>" readonly /></td>
											</tr>
											
											
											
											
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Company name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><select class="selcomp" name="selcomp" id="selcomp" disabled="true" >
													  <option value="">Select</option>
													  <?php  
														  for($vccount=0;$vccount<count($query8);$vccount++){   ?>                                            <option value="<?php echo attr($query8[$vccount]['id']); ?>" <?php if($query8[$vccount]['id']==$query1[0]['cmp_name'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vccount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Visa Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="selvtyp" name="selvtyp" id="selvtyp" disabled="true" >
													  <option value="">Select</option>
													  <?php  
														  for($vbcount=0;$vbcount<count($query7);$vbcount++){   ?>                                            <option value="<?php echo attr($query7[$vbcount]['id']); ?>" <?php if($query7[$vbcount]['id']==$query1[0]['visa_typ'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vbcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">Visa Category</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="selvcat" name="selvcat" id="selvcat" disabled="true" >
													  <option value="">Select</option>
													  <?php  
														  for($vgcount=0;$vgcount<count($query2);$vgcount++){   ?>                                            <option value="<?php echo attr($query2[$vgcount]['id']); ?>" <?php if($query2[$vgcount]['id']==$query1[0]['visa_cat'] ){?> selected="selected" <?php }?> ><?php echo $query2[$vgcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												
											</tr>
											
										    <tr>
											
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Processed By</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selpteam" name="selpteam" id="selpteam" disabled="true" >
													  <option value="">Select</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query9);$vdcount++){   ?>                                            <option value="<?php echo attr($query9[$vdcount]['id']); ?>" <?php if($query9[$vdcount]['id']==$query1[0]['hnd_by'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
											
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Requested By</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtreq" name="txtreq" value="<?php echo attr($query1[0]['req_by']); ?>" readonly /></td>
                                              <td width="12%" height="39" align="left" valign="middle" class="add_title" >Reference Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtref" name="txtref" value="<?php echo attr($query1[0]['ref_num']); ?>"   readonly /></td>
										     
									      </tr>
										   
										   <tr>
											
										      <td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk" name="txtrmk" rows="3" cols="20"  readonly ><?php echo $query1[0]['rmk']; ?></textarea></td>
												
									      </tr>
										  <tr>
												<td colspan="9">&nbsp;</td>
										  </tr>
										  <tr>
												<td colspan="9" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique;">Update below details</td>
										  </tr>
										  <tr>
												<td colspan="9">&nbsp;</td>
										  </tr>
										  <tr>
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Signed By</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selsign" name="selsign" id="selsign" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query4);$vecount++){   ?>                                            <option value="<?php echo attr($query4[$vecount]['id']); ?>" <?php if($query4[$vecount]['id']==$query1[0]['sign_by'] ){?> selected="selected" <?php }?> ><?php echo $query4[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													
											 <td height="49" align="left" valign="middle" class="add_title">Visa Status</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="selst" name="selst" id="selst" >
													  <option value="">Select Status</option>
													  <?php  
														  for($vacount=0;$vacount<count($query6);$vacount++){   ?>                                            <option value="<?php echo attr($query6[$vacount]['id']); ?>" <?php if($query6[$vacount]['id']==$query1[0]['status'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vacount]['name']; ?></option>                                            <?php    } ?>
													</select >	
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Scan Document<br><b><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>(kindly upload PDF format only.)</em></span></b></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="file" class="flname" name="flname" id="flname"  />
										      </td>
										   </tr>
										   <tr>
											<td height="49" align="left" valign="middle" class="add_title">Application Status</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="selast" name="selast" id="selast" >
													  <option value="">Select Status</option>
													  <option value="Open" <?php if($query1[0]['app_status'] =="Open" ){?> selected="selected" <?php }?> >Open</option>
													  <option value="Cancelled" <?php if($query1[0]['app_status'] =="Cancelled" ){?> selected="selected" <?php }?> >Cancelled</option>
													  <option value="Closed" <?php if($query1[0]['app_status'] =="Closed" ){?> selected="selected" <?php }?> >Closed</option>
													  
													</select >	
											  </td>
											  <td width="12%" height="39" align="left" valign="middle" class="add_title" >Confirmation Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtconf" name="txtconf" value="<?php echo attr($query1[0]['conf_num']); ?>"    /></td>
											   <td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txturmk" name="txturmk" rows="3" cols="20"   ><?php echo $query1[0]['urmk']; ?></textarea></td>
										   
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
				var sign = $("#selsign").val();
				var st = $("#selst").val();
				var file =$("#flname").val();
				
				
				
				
				
				if(sign === '') {
					alert('Please Select Approver');
					$("#selsign").focus();
				}
				

				else if(st === '') {
					
					alert('Please select the Visa Status');
					$("#selst").focus();
				}
				else if(file === '') {
					alert('Please upload the scan document');
					$("#flname").focus();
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
				window.location="edit_us_plnr.php?id=<?php echo h(\$_REQUEST["id"]); ?> ";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
