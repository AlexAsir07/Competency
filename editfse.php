<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";
require 'PHPMailer-master/PHPMailerAutoload.php';

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');

$st_arr=array(9,10,11,12,13,14,15,16,30,19,20,21,22,25);



function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}

function get_id($date){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 c_id from ".CREWVIEW." where crew_id='".$date."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['c_id'];
}
function get_rank($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 rank from ".RANKMASTER." where id='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['rank'];
}

function get_name($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 name from ".VISAOFFICE." where id='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['name'];
}

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   $date = date_format($date, 'd/m/Y');
		if($date=='01/01/1900'){
			return ""; 
		}else{
			return $date; 
		}
   }
}

function get_count($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".FLAG." where stat='A' and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}

function get_pic($id){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry555="select * from ".PIC." where name='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return "This Job is being handled by   ".$query555[0]['name']."  /  Mob - ".$query555[0]['mobile']." / EMAIL ID - ".$query555[0]['mail'].".";
}
function get_pic_mail($id){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry555="select * from ".PIC." where name='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['mail'];
}
function get_pic_id($id){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry555="select * from ".PIC." where name='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['e_id'];
}
function get_stat($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry6="select name from ".FLAGSTATUS." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	if($query6[0]['name']==''){
		return "";
	}else{
		return $query6[0]['name'];
	}
	
}

$selQry5="select * from ".FLAGNAME." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".PIC." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".ENDORSEMENT." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );



$selQry8="select * from ".POPIC." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );


$selQry12="SELECT  a.*,b.email as man_email,c.type as vesseltype    FROM ".FSE." a 
left join ".VISAOFFICE." b on a.man_pic=b.id 
left join ".FLAGVESSEL." c on a.vssl=c.name 
 where a.id='".$_REQUEST["id"]."' ";
$query12=showDBData( $conn, $selQry12 );

 $selQry9="select * from ".FLAGSTATUS." where stat=1 and typ=1 ";
$query9=showDBData( $conn, $selQry9 );

 $selQry10="select * from ".FLAGSTATUS." where stat=1 and typ=2 ";
$query10=showDBData( $conn, $selQry10 );

 $selQry11="select * from ".FLAGSTATUS." where stat=1 and typ=3 ";
$query11=showDBData( $conn, $selQry11 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
				
				if($_SESSION["user"]=="flag"  ){
	
				if($_REQUEST["selend"]!=''){
				
				//echo h(\$_REQUEST["selend"]);
				 $vessel1= implode(",",$_REQUEST["selend"]);
				}else{
					$vessel1='';
				}
				
				 $upsqry="update ".FSE."  set flag = (?),ty_ed = (?), doa = (?), cra_iss = (?) ,ex_cra = (?),f_trm = (?),sft_vssl = (?),pic = (?),pic_po = (?),po = (?),cost = (?),rem = (?), status1 =(?), status2 =(?),status3 =(?),edit_by = (?),edit_on = (?) WHERE id='".$_REQUEST["id"]."' ";
				
				$var = array($_REQUEST["selvssl"],$vessel1,showDate($_REQUEST["txtdoa"]),showDate($_REQUEST["txtdoa"]),showDate($_REQUEST["txtcra"]),showDate($_REQUEST["txtrft"]),showDate($_REQUEST["txtsft"]),$_REQUEST["selacc"],$_REQUEST["selaccpo"],$_REQUEST["txtpo"],$_REQUEST["txtcost"],$_REQUEST["txtprem"],$_REQUEST["selvistat"],$_REQUEST["selvistat1"],$_REQUEST["selvistat2"],$_SESSION['name'],$date);
				//print_r($var);
				//echo $string_version = implode(',', $var);
				if($_REQUEST["selvistat2"]!=0 ){
					
					$stats ="<b>Operational status</b> is changed as ".get_stat($_REQUEST["selvistat"])."<br><b>Flag status</b> is changed as ".get_stat($_REQUEST["selvistat1"])."<br><b>Delivery status</b> is changed as ".get_stat($_REQUEST["selvistat2"]); 
				}else if ($_REQUEST["selvistat1"]!=0 and $_REQUEST["selvistat2"]==0){
					
					$stats ="<b>Operational status</b> is changed as ".get_stat($_REQUEST["selvistat"])."<br><b>Flag status</b> is changed as ".get_stat($_REQUEST["selvistat1"]); 
				}else{
					$stats ="<b>Operational status</b> is changed as ".get_stat($_REQUEST["selvistat"]); 
				}
				$quy1=sqlsrv_query($conn, $upsqry, $var);
					if($quy1){
					
						$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p><br>
				
				<p>Your FLAG Update for  '.$_REQUEST["txtcrwid"].' - '.$_REQUEST["txtcrwname"].' Country '.get_count($query12[0]["flag"]).' 
 				<br>'.$stats.'. </p><br>

				<p><b>Remarks:  <span  style="color: red;">'.$_REQUEST["txtprem"].'</span></b></p>
				
				<p><b><i>'.get_pic($query12[0]['pic']).'</b></i></p>
				
				';
				
				
				
				$temp.='
				
				<p>For any queries, please contact the above concerned flag coordinators.</p>
				
				 

<p><span  style="background-color: green;"><b><i>For 1st Level escalations please contact below team members</b></i></span></p>
<p>Ms Priyanka Lourdes / priyanka.lourdes@bigwavesinternational.com / +917550084459</p>
<p>Mr Singaraja / singaraja.sannasi@bigwavesinternational.com / +919597075835</p>
<p>Ms Lekshmi / lekshmi@bigwavesinternational.com / +919048482170</p>
<p><span  style="background-color: green;"><b><i>For 2nd Level escalations please contact below </b></i></span></p>
<p>In case unable to reach any of above team members kindly call capt Viswanathan viswa@bigwavesinternational.com / +91 7400404522 </p><br>
<p><b>Note:</b> <span  style="background-color: yellow;">CRA will be issued within 2-3 working days excluding weekends after application is submitted. Issuance of CRA is subjected to the evaluation, verification, and legal clearance by the Flag Consulates. Flag Consulates shall remain closed on weekends & respective public holidays.</span ></p>
				
				
				<p align="left">Warm Regards,<br><b>BIGWAVES INTERNATIONAL <br></b></p>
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
				
				
				
					$mail->addAddress($query12[0]['man_email']);    
					$mail->addAddress(get_pic_mail($query12[0]['pic']));          
					
					
				$mail->addCC('flaglicense@bigwavesinternational.com');
				//$mail->addCC('flaglicense@synergymanning.com');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'FLAG Update for Crew - '.$_REQUEST['txtcrwname'].' Vessel -  '.$query12[0]["vssl"].' Flag - '.get_count($query12[0]["flag"]).' Job ID -'.$query12[0]["qut_num"];    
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
					window.location="fseplnr.php";</script><?php
				} 
				}else{
					$succMsgVal1= "Error in adding";
					//die("Select Query Error -> ".sqlsrv_errors());
				} 
} else if ($_SESSION["user"]=="flagacc"){
			if($_REQUEST["txtpo"]!=''){
			$upsqry="update ".FSE."  set cost = (?) ,edit_by = (?),edit_on = (?),acc_ver = (?), po =(?) , amt =(?), ser_ch = (?), cre_stat = (?), cre_amt = (?) WHERE id='".$_REQUEST["id"]."' ";
				
				$var = array($_REQUEST["txtcost"],$_SESSION['name'],$date,$_REQUEST["selverst"],$_REQUEST["txtpo"],$_REQUEST["txtamt"],$_REQUEST["txtsch"],$_REQUEST["selcerst"],$_REQUEST["txtcramt"]);
				//print_r($var);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					$succMsgVal1= "Sucessfully Updated";
				}else{
					$succMsgVal1= "Error in adding";
				}
			}else{
				$succMsgVal1= "Kindly fill the PO number.";
			}
				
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
     <script>
  $(function() {
    $( "#txtdoa" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
$( "#txticra" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
  
	$( "#txtcra" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtrft" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtsft" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtrftv" ).datepicker({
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Edit Flag State Endorsement </td>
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
												
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Code/Ext ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo attr($query12[0]['cr_cd']); ?>" readonly /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Name </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname"  value="<?php echo attr($query12[0]['name']); ?>" readonly ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="selrank" name="selrank" class="selrank" value="<?php echo attr($query12[0]['rnk']); ?>" readonly />
                                                    </td>
												
											</tr>
											
											<tr>
											
											  
												  <td width="12%" height="39" align="left" valign="middle" class="add_title">Date Of Joining </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle" ><input type="text" id="txteml" name="txteml" value="<?php echo get_date($query12[0]['doj']);?>" readonly /></td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['vssl']); ?>" readonly /></td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['vesseltype']); ?>" readonly /></td>
											</tr>
											<tr>
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Manning PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo get_name($query12[0]['man_pic']);?>" readonly /></td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Phone</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['phone']); ?>" readonly /></td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Email</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['email']); ?>" readonly /></td>
											</tr>
											<tr>
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Requester Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo attr($query12[0]['u_rem']); ?>" readonly /></td>
											 
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Fasttrack Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  	<td width="28%" align="left" valign="middle"><input type="text" id="txtfst" name="txtfst" value="<?php if($query12[0]['fast_tr']==1){ echo "Yes"; } elseif($query12[0]['fast_tr']==2) { echo "NO"; } else { echo "Not Selected";} ?>" readonly /></td>
											 

											</tr>


											<tr>
												<td colspan="12"> <b>Flag Detail</b></td>
											</tr>
										    <tr>
												
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Flag</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                  <option value="">Select Flag</option>
												 
												  
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query5);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query5[$vlcount]['id']); ?>" <?php if($query5[$vlcount]['id']==$query12[0]['flag'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vlcount]['name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Type of Endorsement
 </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select  name="selend[]" id="selend" multiple >
													  
													  <?php  
														  for($vmcount=0;$vmcount<count($query7);$vmcount++){   ?>                                            <option value="<?php echo attr($query7[$vmcount]['id']); ?>"  <?php if(in_array($query7[$vmcount]['id'],explode(",",$query12[0]['ty_ed']) )){?> selected="selected" <?php }?> ><?php echo $query7[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select >												</td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date of Application
</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtdoa" name="txtdoa" value="<?php echo get_date($query12[0]['doa']);?>" ></td>
												
												
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">CRA Issue Date
</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txticra" name="txticra" value="<?php echo get_date($query12[0]['cra_iss']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Expiry of CRA</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<input type="text" id="txtcra" name="txtcra" value="<?php echo get_date($query12[0]['ex_cra']);?>" >
												</td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Receipt of Full Term </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
														<input type="text" id="txtrft" name="txtrft" value="<?php echo get_date($query12[0]['f_trm']);?>" >																				</td>
													
											  
											  </td>
	
											</tr>
										   
                                             
										
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Handed Over To Team </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle">
											  <input type="text" id="txtsft" name="txtsft" value="<?php echo get_date($query12[0]['sft_vssl']);?>" >
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Accountability</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>


												<td align="left" valign="middle" >
						<input type="text" id="selacc" name="selacc" value="<?php echo attr($query12[0]['pic']); ?>" readonly />

</td>
											
													<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Accountability</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><select class="selaccpo" name="selaccpo" id="selaccpo" >
													  <option value="">Select</option>
													  <?php  
														  for($vrcount=0;$vrcount<count($query8);$vrcount++){   ?>                                            <option value="<?php echo attr($query8[$vrcount]['name']); ?>" <?php if($query8[$vrcount]['name']==$query12[0]['pic_po'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vrcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												
											  
											  </tr>
											  <tr>
												
												
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Operational Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat" name="selvistat" id="selvistat" style="width: 150px;" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query9);$vpcount++){   ?>                                            <option value="<?php echo attr($query9[$vpcount]['id']); ?>" <?php if($query9[$vpcount]['id']==$query12[0]['status1'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Flag Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat1" name="selvistat1" id="selvistat1"  style="width: 150px;" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query10);$vpcount++){   ?>                                            <option value="<?php echo attr($query10[$vpcount]['id']); ?>" <?php if($query10[$vpcount]['id']==$query12[0]['status2'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Delivery  Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat2" name="selvistat2" id="selvistat2" style="width: 150px;" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query11);$vpcount++){   ?>                                            <option value="<?php echo attr($query11[$vpcount]['id']); ?>" <?php if($query11[$vpcount]['id']==$query12[0]['status3'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 
											</tr>
											  <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtpo" name="txtpo" value="<?php echo attr($query12[0]['po']); ?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Cost</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtcost" name="txtcost" value="<?php echo attr($query12[0]['cost']); ?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><textarea id="txtprem" name="txtprem"><?php echo $query12[0]['rem'];?></textarea></td>
											
											
											  
											  </tr>
										    <tr>
												
									    </tr>
										 <?php
												if(($query12[0]['acc_ver']!=0 || $query12[0]['acc_ver'] ='null') && in_array($query12[0]["status2"],$st_arr)) {
											?>
										  <tr>
												<td colspan="12"> <b>Accounts Team </b></td>
											</tr>
											<tr>
												
												
												
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Verify Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selverst" name="selverst" id="selverst" >
													  <option value="">Select </option>
													  <option value="1" <?php if(1==$query12[0]['acc_ver'] ){?> selected="selected" <?php }?>>Verified </option>
													  
													</select >
											  </td>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Total Amount</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtamt" name="txtamt" value="<?php echo attr($query12[0]['amt']); ?>" ></td>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Service Charge</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtsch" name="txtsch" value="<?php echo attr($query12[0]['ser_ch']); ?>" ></td>
											  </tr>
											  <?php
												if($query12[0]['inv_num']!=0 || $query12[0]['inv_num']!="" ) {
											?>
											 <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Invoice Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtinnum" name="txtinnum" value="<?php echo attr($query12[0]['inv_num']); ?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Invoice Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="txt" id="txtindt" name="txtindt" value="<?php echo get_date($query12[0]['inv_dt']);?>" readonly></td>
												
												
									      </tr>
										  <tr>
												
												
												
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Credit Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selcerst" name="selcerst" id="selcerst" >
													  <option value="">Select </option>
													  <option value="1" <?php if(1==$query12[0]['cre_stat'] ){?> selected="selected" <?php }?>>Yes </option>
													  
													</select >
											  </td>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Total Credit Amount</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtcramt" name="txtcramt" value="<?php echo attr($query12[0]['cre_amt']); ?>" ></td>
											
											  </tr>
										  
										  
										  
										  <?php
												} }
											?>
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
	$(document).ready(function(){
		
		$("#dvtr").hide();
	//---------------------------------------------------------------------------Level Change  
		$("#txtcrwid").change(function()
		{
		var id=$(this).val();
		var dataString = 'id='+ id;
		//alert(id);
		
			$.ajax
			({
			type: "POST",
			url: "ajax_id.php",
			data: dataString,
			cache: false,
			dataType: "json",
			success: function(data) {
				//alert(data[7]);
				if(data[7]===null){
					var tr_data='';
				}else{
					var tr_data=data[7];
				}
				//alert(tr_data);
				
				//alert(dataString1);
				$("#txtcrwname").val(data[0]);
				$("#txtcrwname2").val(data[1]);
				$(".selrank").val(data[10]);
				$("#txteml").val(data[8]);
				$("#txtmob").val(data[9]);
				
				//$("#txtcrwname").val(data[0]);
				//$("#txtcrwname2").val(data[1]);
			}
			});
		
		});
		$("#txticra").change(function()
		{
			var id=$(this).val();
			var dataString = 'id='+ id;
		//alert(id);
		
			$.ajax
			({
			type: "POST",
			url: "ajax_id1.php",
			data: dataString,
			cache: false,
			dataType: "json",
			success: function(data) {
				$("#txtcra").val(data[0]);
				}
			});
		});
	
	});
	
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				
				
				var end = $("#selend").val();
				
				
				var doa = $("#txtdoa").val();
				var cra = $("#txtcra").val();
				var rft = $("#txtrft").val();
				
				var sft = $("#txtsft").val();
				var po_acc = $("#selaccpo").val();
				
				var po = $("#txtpo").val();
				var cost = $("#txtcost").val();
				
				var plannedby = $("#selacc").val();
				
				var op_stat = $("#selvistat").val();
				var flag_stat = $("#selvistat1").val();
				var del_stat = $("#selvistat2").val();
			
			
				
				
				
								
				
				
				
				
				
				
				
				
				/* if( cra === '') {
					alert('Please Enter Expiry of CRA');
					$("#txtcra").focus();
				}
				 else if( rft === '') {
					alert('Please Enter  Receipt of Full Term');
					$("#txtrft").focus();
				}
				else if( sft === '') {
					alert('Please Enter Shipment of FT to vessel');
					$("#txtsft").focus();
				}else if( rftv === '') {
					alert('Please Enter  Receipt of FT by vessel');
					$("#txtrftv").focus();
				} */
				
				
				
				
				 if( plannedby === '') {
					alert('Please Select Accountability');
					$("#selacc").focus();
				}
				else if( op_stat === '1') {
					alert('Please Operational Status');
					$("#selvistat").focus();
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
				window.location="editfse.php?id=<?php echo h(\$_REQUEST['id']);?>";
		}
		
	</script>
	

</body>
</html>
