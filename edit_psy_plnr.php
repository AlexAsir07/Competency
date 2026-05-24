<?php
// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]==""){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
error_reporting(0);
E_ALL & ~E_NOTICE & ~E_DEPRECATED;

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}
function get_stat($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry6="select name from ".PYSCHOSTATUS." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	if($query6[0]['name']==''){
		return "";
	}else{
		return $query6[0]['name'];
	}
	
}


$selQry5="select * from ".PYSCHORANK." where stat=1 ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".VESSELMASTER." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".PYSCHOCOMPANY." where stat=1 order by name asc";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".PYSCHOLOCATION." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".VISATYPE." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select * from ".VISAOFFICE." where stat=1 order by name asc";
$query10=showDBData( $conn, $selQry10 );

$selQry11="select * from ".PYSCHOSTATUS." where stat=1 order by id asc";
$query11=showDBData( $conn, $selQry11 );



 $selQry="SELECT a.id,a.cr_name,a.cr_code,a.dob,a.email,a.phone,a.cr_loc,a.doj,a.po,a.remark,b.name as rank,c.name as company,d.name as pic,d.email as man_email,e.name as location,a.add_on,f.name as vessel_name,a.psy_status,a.psy_remark,g.name as psy_stat,a.sea_fbk  FROM ".PYSCHODETAILS." a 
		 left join ".PYSCHORANK." b on a.rnk=b.id 
		 left join ".PYSCHOCOMPANY." c on a.comp=c.id 
		 left join ".VISAOFFICE." d on a.man_pic=d.id 
		 left join ".PYSCHOLOCATION." e on a.man_loc=e.id 
		 left join ".FLAGVESSEL." f on a.vessel=f.id
		 left join ".PYSCHOSTATUS." g on a.psy_status=g.id
		 
		 
	  where a.id =".$_REQUEST["id"]." and a.stat=1 $conidition order by a.add_on desc";
$getlvlResArr=showDBData( $conn, $selQry );
	  

if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

    $upsqry="update ".PYSCHODETAILS."  set psy_status = (?),psy_remark = (?) , sea_fbk = (?) , edit_by = (?),edit_on = (?)  WHERE id='".$_REQUEST["id"]."' ";
			 $var = array($_REQUEST["selpstat"],$_REQUEST["txprmk"],$_REQUEST["txfdbk"],$_SESSION['name'],$date);
				//print_r($var);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left"> <b>Dear Recruiter</b>,<br> </p>
				<p>Good Day !!</p><br>
				
				<p>Please note your request  '.$getlvlResArr[0]['rank'].' - '.$getlvlResArr[0]['cr_name'].' status is '.get_stat($_REQUEST["selpstat"]).'.  
 				</p><br>

				<p style="background-color: yellow;"><b>Remarks:  <span  >'.$_REQUEST["txprmk"].'</span></b></p>
				
				
				
				';
				
				
				
				$temp.='
				
				
				
				
				<p align="left">Warm Regards,<br><b>TEAM PSYCHOMETRIC<br></b></p>
				</body>
				</html>';	
					
					
				//echo $temp;
				
				
				
				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'psychometricrequests@synergymanning.com';                 // SMTP username
				$mail->Password = 'Kulof-35';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('psychometricrequests@synergymanning.com');
				$mail->addReplyTo('psychometricrequests@synergymanning.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
				
				
				
					$mail->addAddress($getlvlResArr[0]['man_email']);    
					          
					
					
				
				$mail->addCC('priyadharshini.b@synergymanning.com'); 
				$mail->addCC('princess@synergymanning.com');
				$mail->addCC('pavithra.m@synergymanning.com');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Updates on Psychometric test for your request.';    
				$mail->Body    = $temp;
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				 if(!$mail->send()) {
					//echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					?><script>alert('Successfully Updated');
					window.location="psy_plnr.php";</script><?php
				} 
				
				}else{
					$succMsgVal1= "Error in adding";
				}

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
	
	<style>
	  .required::after {
        content: ' *';
        color: red;
      }
  
  </style>
<script>
  $(function() {
    $( "#txtjdate" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
$( "#txtdob" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-70:-16",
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Psychometric Portal</td>
							</tr>
							<tr>
								<td align="right"><a href="psy_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="required">Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="textname" name="textname" value="<?php echo attr($getlvlResArr[0]['cr_name']); ?>" readonly ></td>

												<td width="12%" height="39" align="left" valign="middle" class="required">Crew Code
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="crewid" name="crewid" value="<?php echo attr($getlvlResArr[0]['cr_code']); ?>" readonly ></td>

										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="required">Date of Birth
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  value="<?php echo date_format($getlvlResArr[0]['dob'],'d/m/Y');?>" readonly ></td>


												
												<td width="11%" height="39" align="left" valign="middle" class="required">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text"  value="<?php echo ($getlvlResArr[0]['rank']);?>" readonly >
</tr>

<td width="12%" height="39" align="left" valign="middle" class="required">Email address
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  value="<?php echo ($getlvlResArr[0]['email']);?>" readonly ></td>

<td width="12%" height="39" align="left" valign="middle" class="required">Contact Number
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  <input type="text"  value="<?php echo ($getlvlResArr[0]['phone']);?>" readonly ></td>
</tr>

<tr>
<td width="12%" height="39" align="left" valign="middle" class="required">Candidate Location
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  value="<?php echo ($getlvlResArr[0]['cr_loc']);?>" readonly ></td>

										
												
<td width="11%" height="39" align="left" valign="middle" class="required">Vessel Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text"  value="<?php echo ($getlvlResArr[0]['vessel_name']);?>" readonly >

</tr>

												
												
<td width="11%" height="39" align="left" valign="middle" class="required">Company Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text"  value="<?php echo ($getlvlResArr[0]['company']);?>" readonly >

									
												
<td width="11%" height="39" align="left" valign="middle" class="required">Manning executive Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text"  value="<?php echo ($getlvlResArr[0]['pic']);?>" readonly >
</tr>

<td width="11%" height="39" align="left" valign="middle" class="required">Manning executive Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <input type="text"  value="<?php echo ($getlvlResArr[0]['location']);?>" readonly >

												<td width="12%" height="39" align="left" valign="middle" class="required">Joining Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  value="<?php echo date_format($getlvlResArr[0]['doj'],'d/m/Y');?>" readonly > </td>
<tr>

<tr>
												<td width="12%" height="39" align="left" valign="middle" class="required">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text"  value="<?php echo ($getlvlResArr[0]['po']);?>" readonly ></td>
<td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <textarea id="txturem" name="txturem" readonly><?php echo $getlvlResArr[0]['remark'];?></textarea></td>
											  </td>											
											</tr>
										  <tr>
												<td colspan="12"> <b>Psychometric Team </b></td>
											</tr>
											
											 <tr>
												
												
												<td width="11%" height="39" align="left" valign="middle" class="add_title"> Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat" name="selpstat" id="selpstat" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query11);$vpcount++){   ?>                                            <option value="<?php echo attr($query11[$vpcount]['id']); ?>" <?php if($query11[$vpcount]['id']==$getlvlResArr[0]['psy_status'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <textarea id="txprmk" name="txprmk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['psy_remark']; ?></textarea></td>
											  </td>
											 
											</tr>
											<tr>
												
												
												
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Seafarer Feedback</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <textarea id="txfdbk" name="txfdbk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['sea_fbk']; ?></textarea></td>
											  </td>
											 
											</tr>
											<tr>
												<td height="23" colspan="12" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
				
				
				var cr_id = $("#crewid").val();
				var cr_name = $("#textname").val();
				var cr_rank = $("#selrank").val();
				var cr_dob = $("#txtdob").val();				
				var cr_vssl = $("#selvssl").val();
				var cr_phone = $("#pnumber").val();
				var cr_email = $("#txtmail").val();
				var cr_location = $("#clocation").val();				
				var man_pic = $("#selmanpic").val();
				var comp = $("#selcompany").val();
				var doj =$("#txtjdate").val();
				var pic_location = $("#selmanpicl").val();				
				var po = $("#po").val();
				
				
				if(cr_name === '') {
					alert('Please enter the Candidate Name');
					$("#textname").focus();
				}		
				else if(cr_id === '') {
					
					alert('Please enter the Code');
					$("#crewid").focus();
				}
				else if(cr_dob === '') {
					//alert(today);
					alert('Please Select DOB');
					$("#txtdob").focus();
				}				
				else if(cr_rank === '') {
					alert('Please Select Rank');
					$("#selrank").focus();
				}				
				else if( cr_email === '') {
					alert('Please enter Email ID');
					$("#txtmail").focus();
				}	
				else if( cr_phone === '') {
					alert('Please enter Contact Number');
					$("#pnumber").focus();
				}				
				else if( cr_location === '') {
					alert('Please enter Candidate Location');
					$("#clocation").focus();
				}
				else if( cr_vssl === '') {
					alert('Please Select Vessel');
					$("#selvssl").focus();
				}
				else if( comp === '') {
					alert('Please Select Company');
					$("#selcompany").focus();
				}
				else if( man_pic === '') {
					alert('Please Select Manning Pic');
					$("#selmanpic").focus();
				}
				else if( pic_location === '') {
					alert('Please Select Location ');
					$("#selmanpicl").focus();
				}
				
				else if( doj === '' ) {
					alert('Please enter Date of Joining ');
					$("#txtjdate").focus();
				}
				
				
				else if( po === '' ) {
					alert('Please enter PO number ');
					$("#po").focus();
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
				window.location="edit_psy_plnr.php";
		}
		
	</script>
	

</body>
</html>
