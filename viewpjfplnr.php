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

$selQry5="select * from ".INTERVIEWTYPE." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".INTERVIEWDEPT." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1 ";
$query128=showDBData( $conn, $selQry128 );


$selQry8="select * from ".INTERVIEWFOR." where stat='A'  ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".INTERVIEWOFFICE." where stat='A'  ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select * from ".INTERVIEWTIMESLOT." where stat='A'  ";
$query10=showDBData( $conn, $selQry10 );


$selQry11="SELECT  vssl_name    FROM ".CREWVIEW." where vssl_name not like '%Ex-%' and vssl_name!=''   group by vssl_name  order by vssl_name asc";
$query11=showDBData( $conn, $selQry11 );


$selQry12="SELECT  *    FROM ".PJFPLANNER." where id='".$_REQUEST["id"]."' ";
$query12=showDBData( $conn, $selQry12 );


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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">View PJF Planner </td>
							</tr>
							<tr>
								<td align="right"><a href="pjfplnr.php" class="addlink"><em>Home</em></a> </td>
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
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo  date_format($query12[0]['date'],'d/m/Y');?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Firstname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo attr($query12[0]['crew_fname']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Lastname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtcrwname2" name="txtcrwname2" value="<?php echo attr($query12[0]['crew_lname']); ?>" /></td>
											</tr>
										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
                                                    <option value="">Select Rank</option>
                                                    <?php  
														  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
                                                    <option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$query12[0]['rank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
                                                    <?php    } ?>
                                                  </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Code/Ext ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo attr($query12[0]['c_id']); ?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Email ID </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle" colspan="7"><input type="text" id="txteml" name="txteml" value="<?php echo attr($query12[0]['email']); ?>" /></td>
											</tr>
										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Assigned Vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                  <option value="">Select Vessel</option>
												  <option value="New Takeover" <?php if($query12[0]['vessel']=='New Takeover' ){?> selected="selected" <?php }?>>New Takeover</option>
												  <option value="Vessel not known" <?php if($query12[0]['vessel']=='Vessel not known' ){?> selected="selected" <?php }?>>Vessel not known</option>
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query11);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query11[$vlcount]['vssl_name']); ?>" <?php if($query11[$vlcount]['vssl_name']==$query12[0]['vessel'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vlcount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrank" name="selvsl" id="selvsl" >
													  <option value="">Select Vessel Type</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query128);$vmcount++){   ?>                                            <option value="<?php echo attr($query128[$vmcount]['shptyp_id']); ?>" <?php if($query128[$vmcount]['shptyp_id']==$query12[0]['vessel_type'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vmcount]['shptyp_name']; ?></option>                                            <?php    } ?>
													</select >												</td>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">Is vessel Ice Class: </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="radio" id="ans" name="ans" value="1" <?php if ($query12[0]['ice']==1) { ?> checked="checked" <?php  } ?> />
										        Yes &nbsp;
										        <input type="radio" name="ans" value="2" <?php if ($query12[0]['ice']==2) { ?> checked="checked" <?php  } ?> />
										        No</td>
	
											</tr>
										   
                                             
										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><select class="seltype" name="seltype" id="seltype" >
													  <option value="">Select</option>
													  <option value="1" <?php if($query12[0]['type']=='1' ){?> selected="selected" <?php }?>>Ex-Synergy</option>
													  <option value="2" <?php if($query12[0]['type']=='2' ){?> selected="selected" <?php }?>>New to Synergy</option>
													  
												</td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Mobile number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['mobile']); ?>" /></td>
											  <td width="12%" height="39" align="left" valign="middle" class="add_title">Is Promotion: </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="radio" id="prm" name="prm" value="1" <?php if ($query12[0]['promotion']==1) { ?> checked="checked" <?php  } ?> />
										        Yes &nbsp;
										        <input type="radio" name="prm" value="2" <?php if ($query12[0]['promotion']==2) { ?> checked="checked" <?php  } ?> />
										        No</td>
										    </tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Planned by</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtplrname" name="txtplrname" value="<?php echo attr($query12[0]['plan_by']); ?>" /></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Planner Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><textarea id="txtprem"><?php echo $query12[0]['premark'];?></textarea></td>
											
											</tr>
										    <tr>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Training Team Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><textarea id="txttrem" name="txttrem"><?php echo $query12[0]['tremark'];?></textarea></td>
											</tr>
											<tr>
											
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
	
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
