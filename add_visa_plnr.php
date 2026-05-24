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


function get_count($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".VISACOUNTRY." where stat=1 and id=$val ";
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

$selQry11="select * from ".VISADOC." where stat=1 ";
$query11=showDBData( $conn, $selQry11 );


$selQry12="select * from ".VISASTATE." where stat=1 ";
$query12=showDBData( $conn, $selQry12 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		$selQry2="select top 1 qut_num from ".VISADETAIL." where stat=1 order by qut_num desc";
		$query2=showDBData( $conn, $selQry2 );

		if($query2[0]['qut_num']!=0 || $query2[0]['qut_num']!=''){
			
			
		$inv="AP-JD-24-".$query2[0]['qut_num']+1;
			$inum = $query2[0]['qut_num']+1;
		}else{
			$inv="AP-JD-24-1";
			$inum = 1;
		}
		
			
				$insqry="insert into ".VISADETAIL." ([man_pic],[visa_contry],[visa_typ],[visa_req],[crew_id],[crew_name],[rnk],[ppt],[crew_phone],[crew_email],[crew_loc],poi,doe,[stat],[add_by],[add_on],status,po_num,qut,qut_num,doj,u_rem) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["selmanpic"],$_REQUEST["selvicunt"],$_REQUEST["selvityp"],$_REQUEST["selvireq"],$_REQUEST["txtcrewid"],$_REQUEST["txtname"],$_REQUEST['txtrank'],$_REQUEST["txtpassport"],$_REQUEST['txtphone'],$_REQUEST["txtemail"],$_REQUEST['txtstate'],$_REQUEST['txtpoi'],showDate($_REQUEST['txtdoe']),"1",$_SESSION['name'],$date,"1",$_REQUEST["txtpo"],$inv,$inum,showDate($_REQUEST["txtdoj"]),$_REQUEST["txturem"]);
				//print_r($var);
			$quy1=sqlsrv_query($conn, $insqry, $var);
				if($quy1){
					
				
				$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#fcc5ef">
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>You have received a VISA request for  '.$_REQUEST["txtcrewid"].' - '.$_REQUEST["txtname"].' , for Country '.get_count($_REQUEST["selvicunt"]).'</p>
				<p> Your Job is '.$inv.'</p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>TEAM ANCHOR POINT</b></p>
				</body>
				</html>';	
					
					
				
				
				
				
				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'visabooking@synergymanning.com';                 // SMTP username
				$mail->Password = 'Anchorpoint@2025';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('visabooking@synergymanning.com');
				$mail->addReplyTo('visabooking@synergymanning.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
					$mail->addBCC('viswa@anchorpoint.in');
				
				
					
					$mail->addAddress('visa@anchorpoint.in');              
					
					
				   
					
					
				
				//$mail->addCC('astitva.s@molsynergy.com');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Request for VISA Process for '.$_REQUEST["txtname"].'  Country '.get_count($_REQUEST["selvicunt"]).' ';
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
					window.location="visa_plnr.php";</script><?php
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
$( "#txtdoj" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add VISA Request</td>
							</tr>
							<tr>
								<td align="right"><a href="visa_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												
												
												<td width="11%" height="39" align="left" valign="middle" class="required">Manning PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selmanpic" name="selmanpic" id="selmanpic" >
													  <option value="">Select </option>
													  <?php  
														  for($vacount=0;$vacount<count($query7);$vacount++){   ?>                                            <option value="<?php echo attr($query7[$vacount]['id']); ?>" <?php if($query7[$vacount]['id']==$_REQUEST['selmanpic'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vacount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="required">Visa Country</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvicunt" name="selvicunt" id="selvicunt" >
													  <option value="">Select </option>
													  <?php  
														  for($vzcount=0;$vzcount<count($query5);$vzcount++){   ?>                                            <option value="<?php echo attr($query5[$vzcount]['id']); ?>" <?php if($query5[$vzcount]['id']==$_REQUEST['selvicunt'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vzcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="required">Type of Visa</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvityp" name="selvityp" id="selvityp" >
													  <option value="">Select </option>
													  <?php  
														  for($vycount=0;$vycount<count($query9);$vycount++){   ?>                                            <option value="<?php echo attr($query9[$vycount]['id']); ?>" <?php if($query9[$vycount]['id']==$_REQUEST['selvityp'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vycount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 
											</tr>
											    <tr>
												
												
												
											  
											  <td width="11%" height="39" align="left" valign="middle" class="required">Type of Request</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvireq" name="selvireq" id="selvireq" >
													  <option value="">Select </option>
													  <?php  
														  for($vtcount=0;$vtcount<count($query8);$vtcount++){   ?>                                            <option value="<?php echo attr($query8[$vtcount]['id']); ?>" <?php if($query8[$vtcount]['id']==$_REQUEST['selvireq'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vtcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											</tr>
											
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
												<td width="12%" height="39" align="left" valign="middle" class="required">Passport</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpassport" name="txtpassport" value="<?php echo h(\$_REQUEST['txtpassport']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Place Of Issue</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpoi" name="txtpoi" value="<?php echo h(\$_REQUEST['txtpoi']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="required">Date of Expiry<br><span style="color:#FF6600; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><em>Date Format: dd/mm/yyyy</em></span></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdoe" name="txtdoe" value="<?php echo h(\$_REQUEST['txtdoe']);?>"></td>
												
												
									      </tr>
										  
										   <tr>
												<td width="12%" height="39" align="left" valign="middle" class="required">Present Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
												
												<select class="txtstate" name="txtstate" id="txtstate" >
													  <option value="">Select </option>
													  <?php  
														  for($vucount=0;$vucount<count($query12);$vucount++){   ?>                                            <option value="<?php echo attr($query12[$vucount]['name']); ?>" <?php if($query12[$vucount]['name']==$_REQUEST['txtstate'] ){?> selected="selected" <?php }?> ><?php echo $query12[$vucount]['name']; ?></option>                                            <?php    } ?>
													</select >
												
												</td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Phone</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtphone" name="txtphone" value="<?php echo h(\$_REQUEST['txtphone']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Email</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtemail" name="txtemail" value="<?php echo h(\$_REQUEST['txtemail']);?>"></td>
												
									      </tr>
										   <tr>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpo" name="txtpo" value="<?php echo h(\$_REQUEST['txtpo']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" >Date of Joining<br><span style="color:#FF6600; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><em>Date Format: dd/mm/yyyy</em><br><em>Mandatory for non-US visa</em></span></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdoj" name="txtdoj" value="<?php echo h(\$_REQUEST['txtdoj']);?>"></td>
												<td width="12%" height="39" align="left" valign="middle" >Remarks</td>
												<td width="1%" align="left" valign="middle" >:</td>
												<td width="28%" align="left" valign="middle"><textarea id="txturem" name="txturem"><?php echo h(\$_REQUEST['txturem']);?></textarea></td>
											</tr>
											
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
				var man_pic = $("#selmanpic").val();
				var vi_country = $("#selvicunt").val();
				var vi_type =$("#selvityp").val();
				var vi_req = $("#selvireq").val();
				var vi_location = $("#selvilocation").val();
				
				var cr_id = $("#txtcrewid").val();
				var cr_name = $("#txtname").val();
				var cr_rank = $("#txtrank").val();
				var cr_passport = $("#txtpassport").val();
				var cr_cdc = $("#txtcdc").val();
				var cr_phone = $("#txtphone").val();
				var cr_email = $("#txtemail").val();
				var cr_location = $("#txtstate").val();
				var cr_sid = $("#txtsid").val();
				var cr_poi = $("#txtpoi").val();
				var cr_doe = $("#txtdoe").val();
				var cr_doj = $("#txtdoj").val();
				
				if(man_pic === '') {
					alert('Please Select Manning PIC');
					$("#selmanpic").focus();
				}
				

				else if(vi_country === '') {
					
					alert('Please Select country');
					$("#selvicunt").focus();
				}
				else if(vi_type === '') {
					//alert(today);
					alert('Please Select Type');
					$("#selvityp").focus();
				}
				
				else if(vi_req === '') {
					alert('Please Select Request');
					$("#selvireq").focus();
				}
						
				
				else if( cr_location === '') {
					alert('Please Select Location');
					$("#txtstate").focus();
				}
				
				
				
				else if( cr_id === '') {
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
				else if( cr_passport === '') {
					alert('Please enter Seafarer Passport');
					$("#txtpassport").focus();
				}
				else if( cr_poi === '') {
					alert('Please enter Place of Issue');
					$("#txtpoi").focus();
				}
				else if( cr_doe === '') {
					alert('Please enter Date ');
					$("#txtdoe").focus();
				}
				
				else if( cr_doj === '' && vi_country!='23') {
					alert('Please enter Date of Joining ');
					$("#txtdoj").focus();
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
				window.location="add_visa_plnr.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
