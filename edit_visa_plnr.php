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

//$st_arr=array(6,7,8,9,10);
$st_arr=array(1,2,3,4,5);


function get_count($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select name from ".VISACOUNTRY." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}



function get_stat($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry6="select name from ".VISASTATUS." where stat=1 and id=$val ";
	$query6=showDBData( $conn, $selQry6 );
	if($query6[0]['name']==''){
		return "";
	}else{
		return $query6[0]['name'];
	}
	
}

function get_user($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry6="select name from ".USTEAM." where stat=1 and username=? /* Param: $val */ ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['name'];
}
function get_user_location($val){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry6="select location from ".USTEAM." where stat=1 and username=? /* Param: $val */ ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['location'];
}
function get_pic($id){
	
	$conn=estDBConnForcontinentalwhoswho();
	echo $selQry555="select * from ".USTEAM." where name='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return "This Job is being handled by   ".$query555[0]['name']."  /  Mob - ".$query555[0]['mobile']." / EMAIL ID - ".$query555[0]['mail'].".";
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

 $selQry10="select * from ".VISASTATUS." where stat=1 and typ=1 ";
$query10=showDBData( $conn, $selQry10 );

$selQry11="select * from ".VISAVENDOR." where stat=1 ";
$query11=showDBData( $conn, $selQry11 );

 $selQry12="select * from ".VISASTATUS." where stat=1 and typ=2 ";
$query12=showDBData( $conn, $selQry12 );

 $selQry13="select * from ".VISASTATUS." where stat=1 and typ=3 ";
$query13=showDBData( $conn, $selQry13 );


 $selQry14="select * from ".VISAPAYMENTSTATUS." where stat=1  ";
$query14=showDBData( $conn, $selQry14 );

$selQry15="select * from ".VISACOMPANY." where stat=1  ";
$query15=showDBData( $conn, $selQry15 );



$selQry="SELECT a.*,b.name as vi_country,c.name as vi_location,d.name as mann_pic,d.email as man_email,e.name as vi_req,f.name as vi_typ,g.name as vi_status,h.name as vi_vendor  FROM ".VISADETAIL." a  left join ".VISACOUNTRY." b on a.visa_contry=b.id  
left join ".VISALOCATION." c on a.visa_location=c.id
left join ".VISAOFFICE." d on a.man_pic=d.id
left join ".VISAREQUEST." e on a.visa_req=e.id
left join ".VISATYPE." f on a.visa_typ=f.id
left join ".VISASTATUS." g on a.status=g.id
left join ".VISAVENDOR." h on a.vendor=h.id

  where  a.stat='1'and a.id =".$_REQUEST["id"]." ";
$getlvlResArr=showDBData( $conn, $selQry );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

		if($_SESSION["user"]=="visa"){
				
			
				
				 $upsqry="update ".VISADETAIL."  set status = (?),status1 = (?),status2 = (?),vendor = (?),remark = (?),visa_ser_cr = (?),visa_cn_cr = (?), visa_cr = (?) ,edit_by = (?),edit_on = (?), bio_date = (?) , int_date = (?) , app_date = (?), visa_pic = (?), visa_loc = (?), po_num =(?) , visa_ins =(?), payment_status=(?)  WHERE id='".$_REQUEST["id"]."' ";
			 $var = array($_REQUEST["selvistat"],$_REQUEST["selvistat1"],$_REQUEST["selvistat2"],$_REQUEST["selvivendor"],$_REQUEST["txtrmk"],$_REQUEST["txtvisrchr"],$_REQUEST["txtvicnchr"],$_REQUEST["txtvichr"],$_SESSION['name'],$date,showDate($_REQUEST['txtbio']),showDate($_REQUEST['txtint']),showDate($_REQUEST['txtapp']),$_REQUEST["txtvispic"],$_REQUEST["txtvislocation"],$_REQUEST["txtpo"],$_REQUEST["txtinsfee"],$_REQUEST["selpvistat"]);
				//print_r($var);

				if($_REQUEST["selvistat2"]!=0 ){
					
					$stats ="Operational status is changed as ".get_stat($_REQUEST["selvistat"])."<br>Visa status is changed as ".get_stat($_REQUEST["selvistat1"])."<br>Delivery status is changed as ".get_stat($_REQUEST["selvistat2"]); 
				}else if ($_REQUEST["selvistat1"]!=0 and $_REQUEST["selvistat2"]==0){
					$stats ="Operational status is changed as ".get_stat($_REQUEST["selvistat"])."<br>Visa status is changed as ".get_stat($_REQUEST["selvistat1"]); 
				}else{
					$stats ="Operational status is changed as ".get_stat($_REQUEST["selvistat"]); 
				}
			$quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
					
						$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#fcc5ef">
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>Your VISA request for  '.$_REQUEST["txtcrewid"].' - '.$_REQUEST["txtname"].' Country '.get_count($getlvlResArr[0]["visa_contry"]).'
				<br>'.$stats.'. </p>
				<p><b><i>'.get_pic($getlvlResArr[0]['visa_pic']).'</b></i></p>
				';
				$temp.='<p>Biometrics Date - '.($_REQUEST['txtbio']).'</p>
				<p>Interview Date - '.($_REQUEST['txtint']).'</p>
				<p>Appointment Date - '.($_REQUEST['txtapp']).'</p>
				
				';
				$temp.='
				<p><b>Remarks:  <span  style="color: red;">'.$_REQUEST["txtrmk"].'</span></b></p>				
				

				<p><span  style="background-color: green;"><b><i>For 1st Level escalations please contact below team members</b></i></span></p>
				
<p>For Chennai: Lakshmi Narayanan : 9043616140  - lakshminarayanan.s@anchorpoint.in</p>
<p>For Mumbai: Vishal Bhanage: 9833628572 - vishal.bhanage@anchorpoint.in</p>
<p>For Delhi: Kamal Singh: 9717688664 - kamal.singh@anchorpoint.in</p>
<p><span  style="background-color: green;"><b><i>For 2nd Level escalations please contact below </b></i></span></p>
<p>In case unable to reach any of above team members kindly contact capt Viswanathan viswa@anchorpoint.in </p>
<br>



				
				<p align="left">Warm Regards,<br><b>TEAM ANCHOR POINT</b></p>
				</body>
				</html>';	
					
					
				//echo $temp;
				
				
				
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
				
				
				
					$mail->addAddress($getlvlResArr[0]['man_email']);              
					$mail->addAddress($getlvlResArr[0]['crew_email']);   
					
				
				$mail->addCC('visa@synergymanning.com');
				$mail->addCC('visa@anchorpoint.in');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'VISA Process - Update';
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
					window.location="visa_plnr.php";</script><?php
				}
				}else{
					$succMsgVal1= "Error in adding";
				}
			
		}else{
			if($_REQUEST["txtpo"]!=''){
			$upsqry="update ".VISADETAIL."  set visa_ser_cr = (?),visa_cn_cr = (?), visa_cr = (?) ,edit_by = (?),edit_on = (?),acc_ver = (?), po_num =(?) , visa_ins =(?), payment_status=(?) , visa_comp =(?) WHERE id='".$_REQUEST["id"]."' ";
			 $var = array($_REQUEST["txtvisrchr"],$_REQUEST["txtvicnchr"],$_REQUEST["txtvichr"],$_SESSION['name'],$date,$_REQUEST["selverst"],$_REQUEST["txtpo"],$_REQUEST["txtinsfee"],$_REQUEST["selpvistat"],$_REQUEST["selvcomp"]);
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
    <link rel="stylesheet" href="css/style.css">
<script>
  $(function() {
    $( "#txtbio" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-1:+1",
     dateFormat:"dd/mm/yy"
    });
    $( "#txtint" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-1:+1",
     dateFormat:"dd/mm/yy"
    });
   $( "#txtapp" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-1:+1",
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Update VISA Request</td>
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
												
												
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Manning PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selmanpic" name="selmanpic" id="selmanpic" >
													  <option value="">Select </option>
													  <?php  
														  for($vacount=0;$vacount<count($query7);$vacount++){   ?>                                            <option value="<?php echo attr($query7[$vacount]['id']); ?>" <?php if($query7[$vacount]['id']==$getlvlResArr[0]['man_pic'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vacount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Visa Country</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvicunt" name="selvicunt" id="selvicunt" >
													  <option value="">Select </option>
													  <?php  
														  for($vzcount=0;$vzcount<count($query5);$vzcount++){   ?>                                            <option value="<?php echo attr($query5[$vzcount]['id']); ?>" <?php if($query5[$vzcount]['id']==$getlvlResArr[0]['visa_contry'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vzcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Type of Visa</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvityp" name="selvityp" id="selvityp" >
													  <option value="">Select </option>
													  <?php  
														  for($vycount=0;$vycount<count($query9);$vycount++){   ?>                                            <option value="<?php echo attr($query9[$vycount]['id']); ?>" <?php if($query9[$vycount]['id']==$getlvlResArr[0]['visa_typ'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vycount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  
											</tr>
											<tr>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Type of Request</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvireq" name="selvireq" id="selvireq" >
													  <option value="">Select </option>
													  <?php  
														  for($vtcount=0;$vtcount<count($query8);$vtcount++){   ?>                                            <option value="<?php echo attr($query8[$vtcount]['id']); ?>" <?php if($query8[$vtcount]['id']==$getlvlResArr[0]['visa_req'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vtcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Job ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtjid" name="txtjid" value="<?php echo attr($getlvlResArr[0]['qut']); ?>"></td>
											</tr>
											
											
											
											<tr>
												<td colspan="12"> <b>Seafarer Detail</b></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcrewid" name="txtcrewid" value="<?php echo attr($getlvlResArr[0]['crew_id']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtname" name="txtname" value="<?php echo attr($getlvlResArr[0]['crew_name']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtrank" name="txtrank" value="<?php echo attr($getlvlResArr[0]['rnk']); ?>"></td>
												
									      </tr>
										   
										   <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Passport</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle" ><input type="text" id="txtsid" name="txtsid" value="<?php echo attr($getlvlResArr[0]['ppt']); ?>"></td>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Place Of Issue</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpoi" name="txtpoi" value="<?php echo attr($getlvlResArr[0]['poi']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date of Expiry</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdoe" name="txtdoe" value="<?php if($getlvlResArr[0]['doe']=='NULL' || $getlvlResArr[0]['doe']=='1900-01-01' ){ echo ''; }else{ echo date_format($getlvlResArr[0]['doe'],'d/m/Y'); }  ?>"></td>
												</tr>
												<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Present Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcdc" name="txtcdc" value="<?php echo attr($getlvlResArr[0]['crew_loc']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Phone</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtphone" name="txtphone" value="<?php echo attr($getlvlResArr[0]['crew_phone']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Email</td>                                         
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtemail" name="txtemail" value="<?php echo attr($getlvlResArr[0]['crew_email']); ?>"></td>
												
									      </tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtpo" name="txtpo" value="<?php echo attr($getlvlResArr[0]['po_num']); ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" >Date of Joining</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtdoj" name="txtdoj" value="<?php if($getlvlResArr[0]['doj'] == NULL || $getlvlResArr[0]['doj']=='1900-01-01' ){ echo ''; }else{ echo date_format($getlvlResArr[0]['doj'],'d/m/Y'); }  ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" >Remarks</td>
												<td width="1%" align="left" valign="middle" >:</td>
												<td width="28%" align="left" valign="middle"><textarea id="txturem" name="txturem"><?php echo $getlvlResArr[0]['u_rem'];?></textarea></td>
												
									      </tr>
											
											
											<tr>
												<td colspan="12"> <b>Reviewer Detail</b></td>
											</tr>
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtvispic" name="txtvispic" value="<?php echo attr($getlvlResArr[0]['visa_pic']); ?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtvislocation" name="txtvislocation" value="<?php echo get_user_location(trim($getlvlResArr[0]['visa_pic']));?>" readonly></td>
												
									      </tr>
											
											<tr>
												<td colspan="12"> <b>Visa Team </b></td>
											</tr>
											
											 <tr>
												
												
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Operational Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat" name="selvistat" id="selvistat" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query10);$vpcount++){   ?>                                            <option value="<?php echo attr($query10[$vpcount]['id']); ?>" <?php if($query10[$vpcount]['id']==$getlvlResArr[0]['status'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Visa Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat1" name="selvistat1" id="selvistat1" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query12);$vpcount++){   ?>                                            <option value="<?php echo attr($query12[$vpcount]['id']); ?>" <?php if($query12[$vpcount]['id']==$getlvlResArr[0]['status1'] ){?> selected="selected" <?php }?> ><?php echo $query12[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 <td width="11%" height="39" align="left" valign="middle" class="add_title">Delivery  Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvistat2" name="selvistat2" id="selvistat2" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query13);$vpcount++){   ?>                                            <option value="<?php echo attr($query13[$vpcount]['id']); ?>" <?php if($query13[$vpcount]['id']==$getlvlResArr[0]['status2'] ){?> selected="selected" <?php }?> ><?php echo $query13[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											 
											</tr>
											
											
											
											<tr>
												
												
												
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Vendor</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selvivendor" name="selvivendor" id="selvivendor" >
													  <option value="">Select </option>
													  <?php  
														  for($vtcount=0;$vtcount<count($query11);$vtcount++){   ?>                                            <option value="<?php echo attr($query11[$vtcount]['id']); ?>" <?php if($query11[$vtcount]['id']==$getlvlResArr[0]['vendor'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vtcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Remark</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <textarea id="txtrmk" name="txtrmk" rows="4" cols="30" ><?php echo $getlvlResArr[0]['remark']; ?></textarea></td>
											  </td>
											 
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Payment Status</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selpvistat" name="selpvistat" id="selpvistat" >
													  <option value="0">Select </option>
													  <?php  
														  for($vpcount=0;$vpcount<count($query14);$vpcount++){   ?>                                            <option value="<?php echo attr($query14[$vpcount]['id']); ?>" <?php if($query14[$vpcount]['id']==$getlvlResArr[0]['payment_status'] ){?> selected="selected" <?php }?> ><?php echo $query14[$vpcount]['name']; ?></option>                                            <?php    } ?>
													</select >
											  </td>
											</tr>



											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Biometrics Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtbio" name="txtbio" value="<?php if($getlvlResArr[0]['bio_date']=='' ){ echo ''; }else{ if(date_format($getlvlResArr[0]['bio_date'],'d/m/Y')=='01/01/1900'){ echo'';} else {echo date_format($getlvlResArr[0]['bio_date'],'d/m/Y'); }}  ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Interview Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtint" name="txtint" value="<?php if($getlvlResArr[0]['int_date']=='' ){ echo ''; }else{ if(date_format($getlvlResArr[0]['int_date'],'d/m/Y')=='01/01/1900'){ echo'';} else {echo date_format($getlvlResArr[0]['int_date'],'d/m/Y'); }}  ?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Drop-box Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtapp" name="txtapp" value="<?php if($getlvlResArr[0]['app_date']=='' ){ echo ''; }else{ if(date_format($getlvlResArr[0]['app_date'],'d/m/Y')=='01/01/1900'){ echo'';} else {echo date_format($getlvlResArr[0]['app_date'],'d/m/Y'); }}  ?>"></td>
												
									      		</tr>



											 <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">VISA Fee</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="number" id="txtvisrchr" name="txtvisrchr" value="<?php if($getlvlResArr[0]['visa_ser_cr']!=''){ echo $getlvlResArr[0]['visa_ser_cr']; } else { echo 0; }?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">VISA Processing Fee </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="number" id="txtvicnchr" name="txtvicnchr" value="<?php if($getlvlResArr[0]['visa_cn_cr']!=''){ echo $getlvlResArr[0]['visa_cn_cr']; } else { echo 0; }?>"></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Courier and Miscellaneous Fee</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="number" id="txtvichr" name="txtvichr" value="<?php if($getlvlResArr[0]['visa_cr']!=''){ echo $getlvlResArr[0]['visa_cr']; } else { echo 0; }?>"></td>
												
									      </tr>
									<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Insurance Fee</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="number" id="txtinsfee" name="txtinsfee" value="<?php if($getlvlResArr[0]['visa_ins']!=''){ echo $getlvlResArr[0]['visa_ins']; } else { echo 0; }?>"></td>
											</tr>
										  <?php

												if( in_array($getlvlResArr[0]["payment_status"],$st_arr)) {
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
													  <option value="1" <?php if(1==$getlvlResArr[0]['acc_ver'] ){?> selected="selected" <?php }?>>Verified </option>
													  
													</select >
											  </td>
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Billing Company</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle">
											  <select class="selverst" name="selvcomp" id="selvcomp" >
													  <option value="">Select </option>
													  <?php  for($vpscount=0;$vpscount<count($query15);$vpscount++){   ?>                                            
														   <option value="<?php echo attr($query15[$vpscount]['id']); ?>" <?php if($query15[$vpscount]['id']==$getlvlResArr[0]['visa_comp'] ){?> selected="selected" <?php }?> >
															<?php echo $query15[$vpscount]['name']; ?></option>                                            
													  <?php    } ?>

													</select >
											  </td>


											  </tr>
											  <?php
												if($getlvlResArr[0]['inv']!=0 || $getlvlResArr[0]['inv']!="") {
											?>
											 <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Invoice Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtinnum" name="txtinnum" value="<?php echo attr($getlvlResArr[0]['inv']); ?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Invoice Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="txt" id="txtindt" name="txtindt" value="<?php echo date_format($getlvlResArr[0]['inv_dt'],'d/m/Y');?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Commission Charge</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="number" id="txtcchrg" name="txtcchrg" value="<?php echo attr($getlvlResArr[0]['comm_chrg']); ?>"readonly ></td>
												
									      </tr>
										  <?php
												} }
											?>
										  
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
				var visa_status = $("#selvistat").val();
				var visa_vendor = $("#selvivendor").val();
				
				
				
				
				if(visa_status === '') {
					alert('Please Select Status');
					$("#selvistat").focus();
				}
				

				else if(visa_vendor === '') {
					
					alert('Please Select Vendor');
					$("#selvivendor").focus();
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
				window.location="edit_visa_plnr.php";
		}
		
	</script>
	

</body>
</html>
