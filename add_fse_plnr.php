<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
else{ ?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
error_reporting(0);
E_ALL & ~E_NOTICE & ~E_DEPRECATED;



function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}

function get_loc($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".VISALOCATION." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}

function get_ftg($val){
	if($val==1){
		return "Yes";
	}else{
		return "No";
	}
}

function get_count($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".FLAGNAME." where stat='A' and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}


function get_mail($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select email as name from ".VISAOFFICE." where stat='1' and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

$selQry5="select * from ".VISACOUNTRY." where stat=1 ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".VISALOCATION." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".VISAOFFICE." where stat=1 order by name asc";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".VISAREQUEST." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".VISATYPE." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select id,rank as name from ".RANKMASTER." where stat='A' ";
$query10=showDBData( $conn, $selQry10 );

$selQry11="SELECT  name as vssl_name  FROM ".FLAGVESSEL." order by name asc";
$query11=showDBData( $conn, $selQry11 );


$selQry12="select * from ".FLAGNAME." where stat='A' ";
$query12=showDBData( $conn, $selQry12 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		$selQry2="select top 1 qut from ".FSE." where stat='A' order by qut desc";
		$query2=showDBData( $conn, $selQry2 );

		if($query2[0]['qut']!=0 || $query2[0]['qut']!=''){
			
			
		$inv="BG-FS-24-".$query2[0]['qut']+1;
			$inum = $query2[0]['qut']+1;
		}else{
			$inv="BG-FS-24-1";
			$inum = 1;
		}
		$mailid= get_mail($_REQUEST["selmanpic"]);
			
				 $insqry="insert into ".FSE." ([man_pic],[cr_cd],[name],[rnk],[flag],[vssl],[doj],[po],phone,email,[stat],[add_by],[add_on],status1,qut_num,qut,u_rem,fast_tr) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["selmanpic"],$_REQUEST["txtcrewid"],$_REQUEST["txtname"],$_REQUEST['txtrank'],$_REQUEST["txtflag"],$_REQUEST['txtvssl'],showDate($_REQUEST["txtdoe"]),$_REQUEST['txtpo'],$_REQUEST['txtphone'],$_REQUEST['txtemail'],'A',$_SESSION['name'],$date,"1",$inv,$inum,$_REQUEST['txturem'],$_REQUEST['selfast']);
				//print_r($var);
				//echo $string_version = implode(',', $var);
			$quy1=sqlsrv_query($conn, $insqry, $var);
				if($quy1){
					
				
				$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>You have received a FLAG request for  '.$_REQUEST["txtcrewid"].' - '.$_REQUEST["txtname"].' ,  
				<br> <b>Rank </b>- '.$_REQUEST['txtrank'].' 
				<br><b>Vessel name</b> - '.$_REQUEST['txtvssl'].'
				<br><b>Flag</b> for '.get_count($_REQUEST["txtflag"]).'</p>
				<p> Your Job is '.$inv.'</p>
				<p> Fasttrack -'.get_ftg($_REQUEST["selfast"]).'</p>

				';
				
				$temp.='<p align="left">Warm Regards,<br><b>BIGWAVES<br></b></p>
				</body>
				</html>';	
					
					
				
				//echo $temp;
				
				
				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'flagrequests@bigwavesinternational.com';                 // SMTP username
				$mail->Password = '%TGbnji00';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('flagrequests@bigwavesinternational.com');
				$mail->addReplyTo('flagrequests@bigwavesinternational.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
					$mail->addBCC('viswanathan.v@synergymanning.com');
				
				//$mail->addAddress('flaglicense@synergymanning.com');
				$mail->addAddress('flaglicense@bigwavesinternational.com');
					              
					$mail->addCC($mailid);
					
				
				
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'FLAG Request for  Crew - '.$_REQUEST['txtname'].' Vessel -  '.$_REQUEST['txtvssl'].' Flag - '.get_count($_REQUEST["txtflag"]).'   ';
				$mail->Body    = $temp;
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				if(!$mail->send()) {
					echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					?><script>alert('Successfully Entered');
					window.location="fseplnr.php";</script><?php
				}
					//echo 0;

			



					
					
					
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
	
	<style>
	  .required::after {
        content: ' *';
        color: red;
      }
  
  </style>
<script>
  $(function() {
    $( "#txtdoe" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+20",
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add FSE Request</td>
							</tr>
							<tr>
								<td align="right"><a href="fseplnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td colspan="12"> <b>Seafarer Detail</b></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="required">Crew ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcrewid" name="txtcrewid" value="<?php echo h(\$_REQUEST['txtcrewid']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtname" name="txtname" value="<?php echo h(\$_REQUEST['txtname']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
												
												<select class="txtrank" name="txtrank" id="txtrank" >
													  <option value="">Select </option>
													  <?php  
														  for($vucount=0;$vucount<count($query10);$vucount++){   ?>                                            <option value="<?php echo attr($query10[$vucount]['name']); ?>" <?php if($query10[$vucount]['name']==$_REQUEST['txtrank'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vucount]['name']; ?></option>                                            <?php    } ?>
													</select >
												
												</td>
												
												
									      </tr>
										  <tr>
												<td width="12%" height="39" align="left" valign="middle" class="required">Flag</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="txtflag" name="txtflag" id="txtflag" >
													  <option value="">Select </option>
													  <?php  
														  for($vucount=0;$vucount<count($query12);$vucount++){   ?>                                            <option value="<?php echo attr($query12[$vucount]['id']); ?>" <?php if($query12[$vucount]['id']==$_REQUEST['txtflag'] ){?> selected="selected" <?php }?> ><?php echo $query12[$vucount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="txtvssl" name="txtvssl" id="txtvssl" >
													  <option value="">Select </option>
													  <?php  
														  for($vucount=0;$vucount<count($query11);$vucount++){   ?>                                            <option value="<?php echo attr($query11[$vucount]['vssl_name']); ?>" <?php if($query11[$vucount]['vssl_name']==$_REQUEST['txtvssl'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vucount]['vssl_name']; ?></option>                                            <?php    } ?>
													</select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Date of Joining<br><span style="color:#FF6600; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><em>Date Format: dd/mm/yyyy</em></span></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdoe" name="txtdoe" value="<?php echo h(\$_REQUEST['txtdoe']);?>"></td>
												
												
									      </tr>
										  
										   <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpo" name="txtpo" value="<?php echo h(\$_REQUEST['txtpo']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Phone</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtphone" name="txtphone" value="<?php echo h(\$_REQUEST['txtphone']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Email</td>
												<td width="1%" align="left" valign="middle" >:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtemail" name="txtemail" value="<?php echo h(\$_REQUEST['txtemail']);?>"></td>
												
									      </tr>
										   <tr>
													
											</tr>
											
										  <tr>
											


											    <tr>
												
												
												<td width="11%" height="39" align="left" valign="middle" class="required">Manning PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selmanpic" name="selmanpic" id="selmanpic" >
													  <option value="">Select </option>
													  <?php  
														  for($vacount=0;$vacount<count($query7);$vacount++){   ?>                                            <option value="<?php echo attr($query7[$vacount]['id']); ?>" <?php if($query7[$vacount]['id']==$_REQUEST['selmanpic'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vacount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="required">Fasttrack<br><span style="color:#FF6600; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><em>Extra Charges Applicable.</em></span></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selfast" name="selfast" id="selfast" >
													  <option value="">Select </option>
													  
					                                  <option value="1" <?php if(1==$_REQUEST['selfast'] ){?> selected="selected" <?php }?> >Yes</option>  
													  <option value="2" <?php if(2==$_REQUEST['selfast'] ){?> selected="selected" <?php }?> >No</option>
													  </select >
											  </td>
											 <td width="12%" height="39" align="left" valign="middle" >Remarks</td>
												<td width="1%" align="left" valign="middle" >:</td>
												<td width="28%" align="left" valign="middle"><textarea id="txturem" name="txturem"><?php echo h(\$_REQUEST['txturem']);?></textarea></td>
											 
											</tr>
											    
											
											
												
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
				var man_pic = $("#selmanpic").val();
				
				
				var cr_id = $("#txtcrewid").val();
				var cr_name = $("#txtname").val();
				var cr_rank = $("#txtrank").val();
				var cr_flag = $("#txtflag").val();
				var cr_vessel = $("#txtvssl").val();
				var cr_phone = $("#txtphone").val();
				var cr_email = $("#txtemail").val();
				var cr_doj = $("#txtdoe").val();
				var cr_po = $("#txtpo").val();
				var cr_fast = $("#selfast").val();
				
				
				
				

				
				
				
				 if( cr_id === '') {
					alert('Please enter Seafarer ID');
					$("#txtcrewid").focus();
				}
				
				
				else if( cr_name === '') {
					alert('Please enter Seafarer Name');
					$("#txtname").focus();
				}
				else if( cr_rank === '') {
					alert('Please enter Seafarer Rank');
					$("#txtrank").focus();
				}
				else if( cr_flag === '') {
					alert('Please enter Flag');
					$("#txtflag").focus();
				}
				else if( cr_vessel === '') {
					alert('Please enter Vessel');
					$("#txtvssl").focus();
				}
				else if( cr_doj === '') {
					alert('Please enter Date ');
					$("#txtdoe").focus();
				}
				else if( cr_phone === '') {
					alert('Please enter phone number');
					$("#txtphone").focus();
				}
				else if( cr_email === '') {
					alert('Please enter email ');
					$("#txtemail").focus();
				}
				
				
				else if(man_pic === '') {
					alert('Please Select Manning PIC');
					$("#selmanpic").focus();
				}
				
				else if(cr_fast === 0 || cr_fast === '') {
					alert('Please Select Fasttrack Status');
					$("#selfast").focus();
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
				window.location="add_fse_plnr.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
