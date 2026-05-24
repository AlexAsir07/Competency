<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
if($_REQUEST['id']==''){
	?><script>window.location="index.php";</script><?php
}

header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');

$str = $_REQUEST['id'];

$username = my_simple_crypt( $str, 'd' );

function endc($eval){

	$username=str_replace("'","",$eval);
	if ( str_contains($username, ' ') || str_contains($username, ':') ||str_contains($username, '=') || str_contains($username, '&') || str_contains($username, 'update') || str_contains($username, 'delete') ||str_contains($username, 'truncate') ) {
   

	return '';


} else {
	return $username;
}
}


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

$selQry8="select * from ".DEBRIEFQSTAT." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".DEBRIEFTSTAT." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

$selQry7="select * from ".DEBRIEFSTAT." where stat=1 ";
$query7=showDBData( $conn, $selQry7 );


$selQry6="select * from ".DEBRIEFTEAM." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

$selQry="SELECT *  FROM ".DEBRIEFPLANNER." a     where  a.id='".endc($username)."'  ";
$getlvlResArr=showDBData( $conn, $selQry );

if($getlvlResArr[0]['id']==''){
	?><script>window.location="index.php";</script><?php
}


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		
		
			
			 $upsqry="update ".DEBRIEFPLANNER."  set q1 = (?),q1rmk = (?),q2 = (?),q2rmk = (?),q3 = (?),q3rmk = (?),q4 = (?),q4rmk = (?),q5 = (?),q5rmk = (?),q6 = (?),q6rmk = (?),q7 = (?),q7rmk = (?),status = (?),rmk = (?),wel_nme = (?),edit_by = (?),edit_on = (?),tag = (?) WHERE id='".$username."' ";
			 $var = array($_REQUEST["txtq1"],$_REQUEST["txtrmk1"],$_REQUEST["txtq2"],$_REQUEST["txtrmk2"],$_REQUEST["txtq3"],$_REQUEST["txtrmk3"],$_REQUEST["txtq4"],$_REQUEST["txtrmk4"],$_REQUEST["txtq5"],$_REQUEST["txtrmk5"],$_REQUEST["txtq6"],$_REQUEST["txtrmk6"],$_REQUEST["txtq7"],$_REQUEST["txtrmk7"],$_REQUEST["txtstatus"],$_REQUEST["txtcrmk"],$_REQUEST["txtwel"],$_SESSION['name'],$date,$_REQUEST["txttag"]);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					?><script>alert('Successfully Updated');
					window.location="debrief_plnr.php";</script><?php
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Debrief - Status</td>
							</tr>
							<tr>
								<td align="right"><a href="debrief_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtname" name="txtname" value="<?php echo attr($getlvlResArr[0]['name']); ?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtrnk" name="txtrnk" value="<?php echo attr($getlvlResArr[0]['rnk']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Code</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text" id="txtcode" name="txtcode" value="<?php echo attr($getlvlResArr[0]['code']); ?>" >
											  
											  </td>
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vessel </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtvsl" name="txtvsl" value="<?php echo attr($getlvlResArr[0]['vssl']); ?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vessel Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtvsltyp" name="txtvsltyp" value="<?php echo attr($getlvlResArr[0]['vssl_typ']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">DOC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text" id="txtdoc" name="txtdoc" value="<?php echo attr($getlvlResArr[0]['doc']); ?>" >
											  
											  </td>
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Phone </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtphone" name="txtphone" value="<?php echo attr($getlvlResArr[0]['phone']); ?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Email</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtemail" name="txtemail" value="<?php echo attr($getlvlResArr[0]['email']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Owner</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text" id="txtowner" name="txtowner" value="<?php echo attr($getlvlResArr[0]['owner']); ?>" >
											  
											  </td>
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="9"><b><i>Debrief Details</i></b> </td>
												
											</tr>
											
											
											
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">1. Do you have social get togethers onboard? Was there good harmony onboard? </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq1" name="txtq1" id="txtq1" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q1'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk1" name="txtrmk1" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q1rmk']; ?></textarea></td>
												
												
											</tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">2. Are you aware of the Mental wellness program and `We team services` ? </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq2" name="txtq2" id="txtq2" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q2'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk2" name="txtrmk2" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q2rmk']; ?></textarea></td>
												
												
											</tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">3. Have you witnessed or faced any insult, physical abuse, sexual harassment or threat from Seniors / colleagues or subordinates onboard? </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq3" name="txtq3" id="txtq3" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q3'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk3" name="txtrmk3" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q3rmk']; ?></textarea></td>
												
												
											</tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">4. Are you happy with the internet services onboard? </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq4" name="txtq4" id="txtq4" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q4'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk4" name="txtrmk4" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q4rmk']; ?></textarea></td>
												
												
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">5.Did you have sufficient spares and stores supplied to your vessel in order to run it efficiently? </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq5" name="txtq5" id="txtq5" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q5'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk5" name="txtrmk5" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q5rmk']; ?></textarea></td>
												
												
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">6. Do you feel comfortable to approach your seniors / office support team whenever you may need assistance?</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq6" name="txtq6" id="txtq5" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q6'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk6" name="txtrmk6" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q6rmk']; ?></textarea></td>
												
												
											</tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" colspan="4">7. Were you happy with the quality of food onboard? Are you happy with the services of Ocean Gourmet?	 </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<select class="txtq7" name="txtq7" id="txtq6" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[0]['q7'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
											
											
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk7" name="txtrmk7" rows="4" cols="30" ><?php echo $getlvlResArr[0]['q7rmk']; ?></textarea></td>
												
												
											</tr>
											
											
										
										    <tr>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle">
												<select class="txtstatus" name="txtstatus" id="txtstatus" >
													  <option value="">Select </option>
													  <?php  
														  for($vbcount=0;$vbcount<count($query7);$vbcount++){   ?>                                            <option value="<?php echo attr($query7[$vbcount]['id']); ?>" <?php if($query7[$vbcount]['id']==$getlvlResArr[0]['status'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vbcount]['name']; ?></option>                                            <?php    } ?>
													</select >
												</td>
                                              <td height="49" align="left" valign="middle" class="add_title">Welfare Officer</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="txtwel" name="txtwel" id="txtwel" >
													  <option value="">Select </option>
													  <?php  
														  for($vbwcount=0;$vbwcount<count($query6);$vbwcount++){   ?>                                            <option value="<?php echo attr($query6[$vbwcount]['id']); ?>" <?php if($query6[$vbwcount]['id']==$getlvlResArr[0]['wel_nme'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vbwcount]['name']; ?></option>                                            <?php    } ?>
													</select >                                                                           							
											  </td>
										      <td width="11%" height="39" align="left" valign="middle" class="add_title">Overall Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtcrmk" name="txtcrmk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['rmk']; ?></textarea></td>
									      </tr>
										   
										   <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title" >Tag</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											        <td width="16%" align="left" valign="middle">
													
												<select class="txttag" name="txttag" id="txttag" >
													  <option value="">Select </option>
													  <?php  
														  for($kbwcount=0;$kbwcount<count($query9);$kbwcount++){   ?>                                            <option value="<?php echo attr($query9[$kbwcount]['name']); ?>" <?php if($query9[$kbwcount]['name']==$getlvlResArr[0]['tag'] ){?> selected="selected" <?php }?> ><?php echo $query9[$kbwcount]['name']; ?></option>                                            <?php    } ?>
													</select >
												</td>
												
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
				window.location="edit_debrief_plnr.php";
		}
		
	</script>
	

</body>
</html>
