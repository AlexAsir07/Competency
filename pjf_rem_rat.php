<?php
error_reporting(0);
include "includes/common.php";

$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$date1=date("Y-m-d");
$date2=date("Y-m-d",strtotime("-1 day"));
//$date2=date("Y-m-d H:i:s",strtotime("-14 month"));
$time1 = " 16:30:01";
$time2 = " 09:30:01";
$dt_t1 = $date1.$time2;
$dt_t2 = $date2.$time1;
require 'PHPMailer-master/PHPMailerAutoload.php';
function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}
function get_nation($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 nationality from ".CREWTRDATA." where crew_id='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['nationality'];
}
function get_dep($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 dept from ".RANKMASTER." where rank='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	if($query555[0]['dept'] == '1'){
		return "Deck";
	}else{
		return "Engine";
	}		
	
}
function get_pr($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 dept from ".RANKMASTER." where rank='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	if($query555[0]['dept'] == '1'){
		return "Deck Officer";
	}else{
		return "Engine Officer";
	}	
}

      	  $selQry1="SELECT a.id,a.crew_fname,a.crew_lname,c.rank,b.shptyp_name,a.vessel,a.plan_by,a.c_id,a.mobile,a.email,a.cdc,a.tremark,a.ice,a.promotion,a.type,a.code,a.app_by FROM ".PJFPLANNER." a   left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vessel_type=b.shptyp_id  
	  where a.id !='' and a.stat='A'  and a.app_on between '$dt_t2' and '$dt_t1' and a.mail_snd is null and a.rank in (1,8,9,18,21,27,28,29,30,32,40,41,44,45,46,48,52,69) order by a.app_on desc";
		$getlvlResArr1=showDBData( $conn, $selQry1 );

	if($getlvlResArr1[0]['id']!=''){
	

	   

		 			


$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				
				
				<p align="left"> <b>Dear Team</b>, </p>
				
				<p>Good Day!!!</p>
				<p> Kindly Provide PJF link for the below officers
				<br>
				<br>
				<table border="1">
				<tr> 	
				
				<td>Crew Name</td>
				<td>Crew Id</td>
				<td>AHOY Id</td>
				<td>Rank</td>
				<td>Nationality</td>
				<td>Email</td>
				<td>Type of vessel</td>
				<td>Department</td>
				<td>Profile</td>
				<td>Ex or New</td>
				<td>Mobile Number</td>
				<td>Vesselname</td>
				
				<td>ICE</td>
				<td>Promotion</td>
				<td>Manning PIC</td>
				<td>Training PIC</td>
				
				</tr>
				 ';
				
				for($vcount=0;$vcount<count($getlvlResArr1);$vcount++){
					$insqry1="update ".PJFPLANNER."  set mail_snd = (?) WHERE stat='A' and id='".$getlvlResArr1[$vcount]['id']."' and mail_snd is null ";
			$var1 = array("1");
			//print_r($var1);
			
			$quy1=sqlsrv_query($conn, $insqry1, $var1);
					if($getlvlResArr1[$vcount]['ice']==1){ 
						$ice_cls= "Yes"; 
					}else { 
						$ice_cls= "No"; 
					}
					if($getlvlResArr1[$vcount]['type']==1){ 
						$s_type= "Ex-Synergy"; 
					}else { 
						$s_type= "New to Synergy"; 
					}
					if($getlvlResArr1[$vcount]['promotion']==1){ 
						$prm= "Yes"; 
					}else { 
						$prm= "No"; 
					}
				$temp.='
				<tr>
				
				<td>'.$getlvlResArr1[$vcount]['crew_fname'].' '.$getlvlResArr1[$vcount]['crew_lname'].'</td>
				<td>'.$getlvlResArr1[$vcount]['c_id'].'</td>
				<td>'.$getlvlResArr1[$vcount]['code'].'</td>
				<td>'.$getlvlResArr1[$vcount]['rank'].'</td>
				<td>'.get_nation($getlvlResArr1[$vcount]['c_id']).'</td>
				<td>'.$getlvlResArr1[$vcount]['email'].'</td>
				<td>'.$getlvlResArr1[$vcount]['shptyp_name'].'</td>
				<td>'.get_dep($getlvlResArr1[$vcount]['rank']).'</td>
				<td>'.get_pr($getlvlResArr1[$vcount]['rank']).'</td>
				<td>'.$s_type.'</td>
				<td>'.$getlvlResArr1[$vcount]['mobile'].'</td>
				<td>'.$getlvlResArr1[$vcount]['vessel'].'</td>
				<td>'.$ice_cls.'</td>
				<td>'.$prm.'</td>
				<td>'.$getlvlResArr1[$vcount]['plan_by'].'</td>
				<td>'.$getlvlResArr1[$vcount]['app_by'].'</td>
				</tr>';
				
			
				
				}
				
				
				$temp.='
				</table>
				<p>Note: <br>   
For e-mail requiring my personal attention, please address to my personal ID in addition to the common ID(sudhanraj.s@synergymanning.com) <br>
For urgent matters requiring immediate attention, kindly follow up with call to my mobile +918056229944<br></p>
<br>
<br>


				<p align="left">Warm Regards,<br><b>Training - SMRSPL<br></b></p>
				</body>
				</html>';


				//echo "ll";

				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'coursebooking@synergymanning.com';                 // SMTP username
				$mail->Password = 'BOoking@2023';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('coursebooking@synergymanning.com');
				$mail->addReplyTo('coursebooking@synergymanning.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
				$mail->addAddress('renukha.d@synergyship.com'); 
   				$mail->addAddress('training@molsynergy.com'); 
				//$mail->addCC('astitva.s@molsynergy.com');
				
				$mail->addCC('tanvi.a@synergymanning.com');
				$mail->addCC('nyan@synergyyangon.com');
				//$mail->addCC('renukha.d@synergyship.com');
				//$mail->addCC('arun.h@synergymanning.com');
      				//$mail->addCC('ratings@synergymanning.com');
				
				//for($icount=0;$icount<count($query1);$icount++){
					//$mail->addAddress('mannar.m@synergymanning.com');               // Name is optional
					/* if($getlvlResArr[$vkcount]['course_id'] == 23 || $getlvlResArr[$vkcount]['course_id'] ==15 ){
						$mail->addAddress('komala.m@molsynergy.com');
						
					}elseif($getlvlResArr[$vkcount]['course_id'] == 31 || $getlvlResArr[$vkcount]['course_id'] ==42){
						$mail->addAddress('famida.s@molsynergy.com');
						
					}else{
						$mail->addAddress('sasikala.s@molsynergy.com');
						

					} */
					//$mail->addCC('astitva.s@molsynergy.com');
					//$mail->addCC('training@synergymanning.com');
					//$mail->addCC('training@molsynergy.com');

					
				//}
				
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Requesting for PJF Link';
				$mail->Body    = $temp;
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				if(!$mail->send()) {
					//echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					echo "Email sent successfully";
				}
					//echo 0;

			


	

	}else{
		echo "No Trainings";
	}




?>