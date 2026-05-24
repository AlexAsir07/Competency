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


$selQry11="SELECT  vssl_name  FROM ".VESSELMASTER." order by vssl_name asc";
$query11=showDBData( $conn, $selQry11 );

$selQry12="SELECT  *    FROM ".INTERVIEWPLANNER." where id='".$_REQUEST["id"]."' ";
$query12=showDBData( $conn, $selQry12 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

if(sanitize_filename($_FILES["flname"]["name"])!=''){
		$fileNamevalue = time().sanitize_filename(sanitize_filename($_FILES["flname"]["name"]));
		$uploaddir      = "CV/";
		$uploadfile     = $uploaddir . $fileNamevalue;
		move_uploaded_file($_FILES['flname']['tmp_name'], $uploadfile);
}else{
		$fileNamevalue=$_REQUEST["hdnfilename"];
}

$stat='A';
//			if((!in_array(showDate($_REQUEST["datepicker"]),$master_arr))){
//			echo "vk";
//			}else{
//			
//			echo "ck";
//			}
		
		//echo $fileNamevalue;
		//exit;
		//echo "vijayakumar";
			
//				$insqry="insert into ".INTERVIEWPLANNER." (dt,cr_nme,cr_id,rank,type,dept,int_fr,plan_by,offce,add_by,add_on,stat,pr,fl_name,vssl_typ,vssl,doa,ind) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
//				$var = array(showDate($_REQUEST["datepicker"]),$_REQUEST["txtcrwname"],$_REQUEST["txtcrwid"],$_REQUEST["selrank"],$_REQUEST["gender"],$dept,$_REQUEST["typ"],$_REQUEST["txtplrname"],$_REQUEST['seloffice'],$_SESSION['name'],$date,$stat,$_REQUEST["ans"],$fileNamevalue,$_REQUEST['selvsl'],$_REQUEST['selvssl'],showDate($_REQUEST["datepicker2"]),$_REQUEST["txtindos"]);
//				//print_r($var);
//				$quy1=sqlsrv_query($conn, $insqry, $var);
//					if($quy1){
					
			 $upsqry="update ".INTERVIEWPLANNER."  set dt = (?),cr_nme = (?),cr_id = (?),rank = (?),type = (?),int_fr = (?),plan_by = (?),offce = (?),edit_by = (?),edit_on = (?),stat = (?),pr = (?),vssl_typ = (?),vssl = (?),doa = (?),ind = (?),int_off = (?) , fl_name = (?) WHERE id='".$_REQUEST["id"]."' ";
			 $var = array(showDate($_REQUEST["datepicker"]),$_REQUEST["txtcrwname"],$_REQUEST["txtcrwid"],$_REQUEST["selrank"],$_REQUEST["gender"],$_REQUEST["typ"],$_REQUEST["txtplrname"],$_REQUEST['seloffice'],$_SESSION['name'],$date,$stat,$_REQUEST["ans"],$_REQUEST['selvsl'],$_REQUEST['selvssl'],showDate($_REQUEST["datepicker2"]),$_REQUEST["txtindos"],$_REQUEST['selinoffice'],$fileNamevalue);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 if($quy1){
					
					
						?><script>alert('Successfully Updated');
						window.location="intplaner.php";</script><?php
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Edit Interview Planner </td>
							</tr>
							<tr>
								<td align="right"><a href="intplaner.php" class="addlink"><em>Home</em></a> </td>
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
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo date_format($query12[0]['dt'],'d/m/Y');?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Firstname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo attr($query12[0]['cr_nme']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Lastname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtcrwname2" name="txtcrwname2" value="<?php echo h(\$_REQUEST['txtcrwname2']);?>" /></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">CDC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo attr($query12[0]['cr_id']); ?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
                                                    <option value="">Select Rank</option>
                                                    <?php  
														  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
                                                    <option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$query12[0]['rank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
                                                    <?php    } ?>
                                                  </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrank" name="selvsl" id="selvsl" >
													  <option value="">Select Vessel</option>
													  <option value="Molta Vessel">Molta Vessel</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query128);$vmcount++){   ?>                                            <option value="<?php echo attr($query128[$vmcount]['shptyp_id']); ?>" <?php if($query128[$vmcount]['shptyp_id']==$query12[0]['vssl_typ'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vmcount]['shptyp_name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Indos no </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtindos" name="txtindos" value="<?php echo attr($query12[0]['ind']); ?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                  <option value="">Select Vessel</option>
												  <option value="Molta Vessel">Molta Vessel</option>
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query11);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query11[$vlcount]['vssl_name']); ?>" <?php if($query11[$vlcount]['vssl_name']==$query12[0]['vssl'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vlcount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Dat of Aval. </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo  date_format($query12[0]['doa'],'d/m/Y');?>"></td>
											</tr>
										    <tr>
                                              <td height="49" align="left" valign="middle" class="add_title">Promotion Test</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" id="ans" name="ans" value="1" <?php if ($query12[0]['pr']==1){  ?>checked="checked" <?php } ?>  />
										        Yes &nbsp;
										        <input type="radio" name="ans" value="2" <?php if ($query12[0]['pr']==2){  ?>checked="checked" <?php } ?>/>
										        No</td>
										      <td height="49" align="left" valign="middle" class="add_title">Interview for</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" name="typ" id="typ" value="<?php echo attr($query8[0]['id']); ?>" <?php if ($query8[0]['id']==$query12[0]['int_fr']){  ?>checked="checked" <?php } ?> />
                                                  <?php echo $query8[0]['name']; ?> &nbsp;
                                                  <input type="radio" name="typ" value="<?php echo attr($query8[1]['id']); ?>" <?php if ($query8[1]['id']==$query12[0]['int_fr']){  ?>checked="checked" <?php } ?> />
                                                  <?php echo $query8[1]['name']; ?></td>
										      <td height="49" align="left" valign="middle" class="add_title">Interview Type</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" id="gender" name="gender" value="<?php echo attr($query5[0]['id']); ?>"<?php if ($query5[0]['id']==$query12[0]['type']){  ?>checked="checked" <?php } ?> />
                                                  <?php echo $query5[0]['typ']; ?> &nbsp;
                                                  <input type="radio" name="gender" value="<?php echo attr($query5[1]['id']); ?>" <?php if ($query5[1]['id']==$query12[0]['type']){  ?>checked="checked" <?php } ?> />
                                                  <?php echo $query5[1]['typ']; ?>
                                                  <input type="radio" name="gender" value="<?php echo attr($query5[2]['id']); ?>" <?php if ($query5[2]['id']==$query12[0]['type']){  ?>checked="checked" <?php } ?> />
                                                  <?php echo $query5[2]['typ']; ?> </td>
									      </tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Office</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><select class="seloffice" name="seloffice" id="seloffice"  >                                          <option value="">Select Office</option>                                          <?php  
														  for($vlcount=0;$vlcount<count($query9);$vlcount++){   ?>                                          <option value="<?php echo attr($query9[$vlcount]['id']); ?>" <?php if($query9[$vlcount]['id']==$query12[0]['offce'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vlcount]['office']; ?></option>                                          <?php    } ?>                                        </select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Planned by</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtplrname" name="txtplrname" value="<?php echo attr($query12[0]['plan_by']); ?>" /></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">CV / Appraisal </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="file" class="flname" name="flname" id="flname"  />
												<input type="hidden" name="hdnfilename" id="hdnfilename" value="<?php echo attr($query12[0]['fl_name']); ?>" />
										      <span>Upload only PDF Files.</span></td>
										    </tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Interviewer Location </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle" colspan="7"><select class="selinoffice" name="selinoffice" id="selinoffice"  >  
																										<option value="">Select Office</option>   
																										<option value="Chennai" <?php if ($query12[0]['int_off']=='Chennai'){  ?> selected="selected"  <?php  }?> > Chennai</option>
																										<option value="Mumbai" <?php if ($query12[0]['int_off']=='Mumbai'){  ?> selected="selected"  <?php  }?> >Mumbai</option> 
																										<option value="Delhi" <?php if ($query12[0]['int_off']=='Delhi'){  ?> selected="selected"  <?php  }?> >Delhi</option> 	
																										<option value="Kochi" <?php if ($query12[0]['int_off']=='Kochi'){  ?> selected="selected"  <?php  }?> >Kochi</option>   
														                                     </select ></td>
												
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
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();
		}				
		//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="addintplaner.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
