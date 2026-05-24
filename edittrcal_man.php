<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
$date1=date('Y-m-d');

//$deck_arr=array("2016-08-02","2016-08-05","2016-08-09","2016-08-12","2016-08-16","2016-08-19","2016-08-23","2016-08-26","2016-08-30","2016-09-02");


//$deck_val=3;
//$engine_val=3;


function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}


function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


 $selQry129="select * from ".TRAININGMATRIXDETMAN." where stat='A'   ";
$query129=showDBData( $conn, $selQry129 );

$selQry="SELECT a.id,a.course_id,a.start_date,a.end_date,a.seat,e.title  FROM ".TRAININGCALENDARMAN." a left join ".TRAININGMATRIXDETMAN." e on a.course_id=e.p_id 
where a.id ='" .$_REQUEST['id']."' and a.stat='A' $conidition order by a.add_on desc";
$getlvlResArr=showDBData( $conn, $selQry );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){



			
			


			
			

			
			
			
				$insqry="update  ".TRAININGCALENDARMAN."  set seat = (?) WHERE id='".$_REQUEST["id"]."' ";
				$var = array($_REQUEST["txtseat"]);
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
						window.location="cal_plnr.php";</script><?php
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
<link rel="icon" type="image/ico" href="./images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="./css/style.css">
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
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="./logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="./mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td height="300" align="center" valign="top">
				<table width="100%" border="1">
				  <tr>
					<td width="100%" valign="top">
						<table width="100%" border="0">
							<tr>
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Training Calendar </td>
							</tr>
							<tr>
								<td align="right"><a href="./trplaner_man.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Training</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											    <td width="16%" align="left" valign="middle"><select class="seltr" name="seltr" id="seltr" disabled="disabled">
                                                  <option value="">Select Training</option>
                                                  <?php  
														  for($vbcount=0;$vbcount<count($query129);$vbcount++){   ?>
                                                  <option value="<?php echo attr($query129[$vbcount]['p_id']); ?>" <?php if($query129[$vbcount]['p_id']==$getlvlResArr[0]['course_id'] ){?> selected="selected" <?php }?> ><?php echo $query129[$vbcount]['title']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
											    <td width="12%" height="39" align="left" valign="middle" class="add_title">Start Date </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" value="<?php echo get_date($getlvlResArr[0]['start_date']);?>" readonly ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">End Date </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" value="<?php echo get_date($getlvlResArr[0]['end_date']);?>" readonly  /></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Seats</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtseat" name="txtseat" value="<?php echo attr($getlvlResArr[0]['seat']); ?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">&nbsp;</td>
												<td width="1%" align="left" valign="middle" class="add_title">&nbsp;</td>
												<td width="18%" align="left" valign="middle">&nbsp;</td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">&nbsp;</td>
												<td width="1%" align="left" valign="middle" class="add_title">&nbsp;</td>
												<td width="28%" align="left" valign="middle">&nbsp;</td>
											</tr>
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="./images/ajax-loader.gif" /></div></td>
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
				var code = $("#seltr").val();
				var cr_nme = $("#datepicker").val();
				var cr_l_nme=$("#datepicker2").val();
				var cr_id = $("#txtseat").val();
				var fil = /^[a-zA-Z0-9]{3,20}$/;
				//var file_type = $("#flname")[0].files[0].type;
				//alert(uploadfile);
				
				
				if(code === '') {
					alert('Please select training');
					$("#seltr").focus();
				}
				
				

				else if(cr_nme === '') {
					//alert(today);
					alert('Please select date');
					$("#datepicker").focus();
				}
				else if(cr_l_nme === '') {
					//alert(today);
					alert('Please select date');
					$("#datepicker2").focus();
				}
				
				else if(cr_id === '') {
					alert('Please Enter Seat count');
					$("#txtseat").focus();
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
				window.location="edittrcal_man.php";
		}

	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="./errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="./errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
