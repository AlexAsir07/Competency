<?php
// Include the Data Base Connection and common settings File
include "includes/common.php";
include "includes/enc.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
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

function get_count($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".VISAOFFICE." where stat='1' and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}

function get_rank($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry6="select name from ".PYSCHORANK." where stat=1 and id=? /* Param: $val */ ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}
function get_mail($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select email as name from ".VISAOFFICE." where stat='1' and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}


$selQry5="select * from ".PYSCHORANK." where stat=1 ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".VESSELMASTER."  ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".PYSCHOCOMPANY." where stat=1 order by name asc";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".PYSCHOLOCATION." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".VISATYPE." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select * from ".VISAOFFICE." where stat=1 order by name asc";
$query10=showDBData( $conn, $selQry10 );

if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

   $insqry="INSERT INTO [dbo].[psy_main_details]([cr_name],[cr_code],[dob],[rnk],[email],[phone],[cr_loc],[vessel],[comp],[man_pic],[man_loc],[doj],[po],[remark],[stat],[add_by],[add_on]) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
	$var = array($_REQUEST["textname"],$_REQUEST["crewid"],showDate($_REQUEST["txtdob"]),$_REQUEST["selrank"],$_REQUEST["txtmail"],$_REQUEST["pnumber"],$_REQUEST['clocation'],$_REQUEST["selvssl"],$_REQUEST['selcompany'],$_REQUEST["selmanpic"],$_REQUEST['selmanpicl'],showDate($_REQUEST['txtjdate']),$_REQUEST['po'],$_REQUEST['txtrmk'],"1",$_SESSION['name'],$date);
				//print_r($var);
	$quy1=sqlsrv_query($conn, $insqry, $var);
		if($quy1){	
			$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>You have received a Psychometric request from  '.get_count($_REQUEST["selmanpic"]).' .Below are the details of the candidates <br><br>

Name : '.$_REQUEST["textname"].' <br>
Rank: '.get_rank($_REQUEST["selrank"]).' <br>
Joining date: '.$_REQUEST["txtjdate"].' <br>
Email Id: '.$_REQUEST["txtmail"].' <br>
Phone no: '.$_REQUEST["pnumber"].' <br>
</p>
				
				';
				$mailid= get_mail($_REQUEST["selmanpic"]);

				$temp.='<p align="left">Warm Regards,<br><b>TEAM PSYCHOMETRIC</b></p>
				</body>
				</html>';	
					
					
				
				
				
				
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
					$mail->addCC($mailid);
					$mail->addAddress('priyadharshini.b@synergymanning.com'); 
					$mail->addAddress('princess@synergymanning.com');
					$mail->addAddress('pavithra.m@synergymanning.com');
				
					
					//$mail->addAddress('visa@anchorpoint.in');              
					
					
				   
					
					
				
				//$mail->addCC('vijayakumar.r@synergymanning.com');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Request for VISA Psychometric for '.$_REQUEST["textname"].'  ';
				$mail->Body    = $temp;
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				if(!$mail->send()) {
					//echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					?><script>alert('Successfully Entered');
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
												<td width="28%" align="left" valign="middle"><input type="text" id="textname" name="textname" value</td>

												<td width="12%" height="39" align="left" valign="middle" class="required">Crew Code
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="crewid" name="crewid" value</td>

										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="required">Date of Birth
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdob" name="txtdob" value</td>


												
												<td width="11%" height="39" align="left" valign="middle" class="required">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selrank" name="selrank" id="selrank" >
													  <option value="">Select</option>
													  <?php  
														  for($acount=0;$acount<count($query5);$acount++){   ?> 
														  <option value="<?php echo attr($query5[$acount]['id']); ?>" <?php if($query5[$acount]['name']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query5[$acount]['name']; ?></option>                                           
														  <?php    } ?>
											</Select>
</tr>

<td width="12%" height="39" align="left" valign="middle" class="required">Email address
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtmail" name="txtmail" value</td>

<td width="12%" height="39" align="left" valign="middle" class="required">Contact Number
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="pnumber" name="pnumber" value</td>
</tr>

<tr>
<td width="12%" height="39" align="left" valign="middle" class="required">Candidate Location
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="clocation" name="clocation" value</td>

										
												
<td width="11%" height="39" align="left" valign="middle" class="required">Vessel Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvssl" name="selvssl" id="selvssl" >
												  <option value="">Select</option>
												  <?php  
														  for($bcount=0;$bcount<count($query6);$bcount++){   ?> 
														  <option value="<?php echo attr($query6[$bcount]['id']); ?>" <?php if($query6[$bcount]['id']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query6[$bcount]['vssl_name']; ?></option>                                           
														  <?php    } ?>
											</Select>

</tr>

												
												
<td width="11%" height="39" align="left" valign="middle" class="required">Company Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selcompany" name="selcompany" id="selcompany" >
													  <option value="">Select</option>
													  <?php  
														  for($ccount=0;$ccount<count($query7);$ccount++){   ?> 
														  <option value="<?php echo attr($query7[$ccount]['id']); ?>" <?php if($query7[$ccount]['name']==$_REQUEST['selcompany'] ){?> selected="selected" <?php }?> ><?php echo $query7[$ccount]['name']; ?></option>                                           
														  <?php    } ?>
											</Select>

									
												
<td width="11%" height="39" align="left" valign="middle" class="required">Manning executive Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selmanpic" name="selmanpic" id="selmanpic" >
													  <option value="">Select</option>
													   <?php  
														  for($dcount=0;$dcount<count($query10);$dcount++){   ?> 
														  <option value="<?php echo attr($query10[$dcount]['id']); ?>" <?php if($query10[$dcount]['name']==$_REQUEST['selmanpic'] ){?> selected="selected" <?php }?> ><?php echo $query10[$dcount]['name']; ?></option>                                           
														  <?php    } ?>
											</Select>
</tr>

<td width="11%" height="39" align="left" valign="middle" class="required">Manning executive Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selmanpicl" name="selmanpicl" id="selmanpicl" >
													  <option value="">Select</option> 
													   <?php  
														  for($ecount=0;$ecount<count($query8);$ecount++){   ?> 
														  <option value="<?php echo attr($query8[$ecount]['id']); ?>" <?php if($query8[$ecount]['name']==$_REQUEST['selmanpicl'] ){?> selected="selected" <?php }?> ><?php echo $query8[$ecount]['name']; ?></option>                                           
														  <?php    } ?>
											</Select>

												<td width="12%" height="39" align="left" valign="middle" class="required">Joining Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtjdate" name="txtjdate" value </td>
<tr>

<tr>
												<td width="12%" height="39" align="left" valign="middle" class="required">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="po" name="po" value</td>
<td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <textarea id="txtrmk" name="txtrmk" rows="4" cols="30" ></textarea></td>
											  </td>

																			  
													</select >
											  </td>
												  
											
										  <tr>
												
												
											</tr>
											<tr>
												<td height="23" colspan="12" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Add" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
				window.location="add_psy_plnr.php";
		}
		
	</script>
	

</body>
</html>

