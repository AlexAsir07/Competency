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


$selQry6="SELECT  vssl_name    FROM ".CREWVIEW." where vssl_name not like '%Ex-%' and vssl_name!=''   group by vssl_name  order by vssl_name asc ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1 ";
$query128=showDBData( $conn, $selQry128 );






if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){


			
				$insqry="insert into ".RELEIFPLANNER." (rnk,rnk_exp,vssl_typ,vssl,ex_join,join_prt,remarks,add_by,add_on,stat) values (?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["selrank"],$_REQUEST["txtrnkexp"],$_REQUEST["selvsltyp"],$_REQUEST["selvssl"],showDate($_REQUEST["datepicker"]),$_REQUEST["txtjnprt"],$_REQUEST["txtrem"],$_SESSION["SESS_ADMIN_ID"],$date,'A');
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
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
  <link rel="stylesheet" href="/resources/demos/style.css">
<script>
  $(function() {
    $( "#datepicker" ).datepicker({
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Requirement </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
                                                  <option value="">Select Rank</option>
                                                  <?php  
														  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
                                                  <option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selrank" name="selvssl" id="selvssl" >
                                                  <option value="">Select Vessel</option>
                                                  <?php  
														  for($vncount=0;$vncount<count($query6);$vncount++){   ?>
                                                  <option value="<?php echo attr($query6[$vncount]['vssl_name']); ?>" <?php if($query6[$vncount]['vssl_name']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vncount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrank" name="selvsltyp" id="selvsltyp" >
													  <option value="">Select Vessel Type</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query128);$vmcount++){   ?>                                            <option value="<?php echo attr($query128[$vmcount]['shptyp_id']); ?>" <?php if($query128[$vmcount]['shptyp_id']==$_REQUEST['selvsltyp'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vmcount]['shptyp_name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
										    <tr>
												<td width="12%" height="49" align="left" valign="middle" class="add_title">Rank Exp. </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" class="input" maxlength="5" id="txtrnkexp" name="txtrnkexp" value="<?php echo h(\$_REQUEST['txtrnkexp']);?>" /></td>
												<td width="12%" height="49" align="left" valign="middle" class="add_title">Date of Joining </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" /></td>
												<td width="11%" height="49" align="left" valign="middle" class="add_title">Joining Port </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtjnprt" name="txtjnprt" value="<?php echo h(\$_REQUEST['txtjnprt']);?>" /></td>
										    </tr>
										    <tr>
												<td width="12%" height="75" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" colspan="7" valign="middle"><textarea name="txtrem" cols="80" rows="5" id="txtrem"><?php echo h(\$_REQUEST['txtrem']);?></textarea></td>
										    </tr>
											
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Add" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
			$('.input').keyup(function () {
				if (!this.value.match(/[0-9]/)) {
					this.value = this.value.replace(/[^0-9]/g, '');
				}
			});
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				var date = $("#datepicker").val();
				var cr_nme = $("#txtrnkexp").val();
				var cr_l_nme=$("#txtjnprt").val();
				var cr_id = $("#txtrem").val();
				var rnk = $("#selrank").val();
				var vsl = $("#selvssl").val();
				var typ = $("#selvsltyp").val();
				
				//alert(res[1]);
				if(rnk === '') {
					alert('Please Select Rank');
					$("#selrank").focus();
				}
				else if(vsl === '') {
					alert('Please Select Vessel');
					$("#selvssl").focus();
				}
				else if(typ === '') {
					alert('Please Select Vessel Type');
					$("#selvsltyp").focus();
				}
				

				else if(cr_nme === '') {
					//alert(today);
					alert('Please enter rank exp.');
					$("#txtrnkexp").focus();
				}
				else if(date === '') {
					alert('Please Select Date');
					$("#datepicker").focus();
				}
				else if(cr_l_nme === '') {
					//alert(today);
					alert('Please enter joining port');
					$("#txtjnprt").focus();
				}
				
//				else if(cr_id === '') {
//					alert('Please Enter remarks');
//					$("#txtcrwid").focus();
//				}
				
				
				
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
				window.location="addrelplaner.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
