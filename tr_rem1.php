<?php
error_reporting(0);
include "includes/common.php";

$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$date1=date("Y-m-d");
$date2=date("Y-m-d",strtotime("-1 day"));
//$date2=date("Y-m-d H:i:s",strtotime("-14 month"));
$time1 = " 11:01:01";
$time2 = " 16:00:01";
$dt_t1 = $date1.$time2;
$dt_t2 = $date1.$time1;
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
	$selQry555="select top 1 nationality from ".CREWTRDATA." where cdc_no='".$id."' ";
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

      	 $selQry="SELECT  distinct d.id as cur_id,a.course_id  FROM ".TRAININGPLANNER." a left join ".TRAININGMATRIXDET." e on a.course_id=e.p_id left join ".TRAININGCALENDAR." d on a.[course_dt_id]=d.id left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vssl_typ=b.shptyp_id  
	  where a.id !='' and a.stat='A' and  a.app_on between '$dt_t2' and '$dt_t1' and a.course_id in (15,23,31,42) and a.m_tr is null ";
	 $getlvlResArr=showDBData( $conn, $selQry );

	if($getlvlResArr[0]['cur_id']!=''){
	for($vkcount=0;$vkcount<count($getlvlResArr);$vkcount++){ 


	    $selQry1="SELECT a.id,a.cr_fname,a.cr_lname,c.rank,b.shptyp_name,a.vssl_name,e.title,d.start_date,d.end_date,a.plan_by,a.code,a.mobile,a.email,a.cdc,a.tremark,a.ah_code,a.app_by FROM ".TRAININGPLANNER." a left join ".TRAININGMATRIXDET." e on a.course_id=e.p_id left join ".TRAININGCALENDAR." d on a.[course_dt_id]=d.id left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vssl_typ=b.shptyp_id  
	  where a.id !='' and a.stat='A' and a.course_dt_id='".$getlvlResArr[$vkcount]['cur_id']."'  and a.app_on between '$dt_t2' and '$dt_t1' and a.m_tr is null order by a.add_on desc";
$getlvlResArr1=showDBData( $conn, $selQry1 );

		 	$insqry1="update ".TRAININGPLANNER."  set m_tr = (?) WHERE stat='A' and course_dt_id='".$getlvlResArr[$vkcount]['cur_id']."'  and app_on between '$dt_t2' and '$dt_t1' and m_tr is null ";
			$var1 = array("1");
			//print_r($var1);
			
			$quy1=sqlsrv_query($conn, $insqry1, $var1);		


$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				
				
				<p align="left"> <b>Dear Team</b>, </p>
				
				<p>Good Day!!!</p>
				<p> Kindly Provide '.$getlvlResArr1[0]['title'].' LMS link for the below officer
				<br>
				<br>
				<table border="1">
				<tr> 	
				<td>Date</td>
				<td>Crew Name</td>
				<td>Crew Id</td>
				<td>AHOY Id</td>
				<td>Rank</td>
				<td>Nationality</td>
				<td>Email</td>
				<td>Type of vessel</td>
				<td>Department</td>
				<td>Profile</td>
				<td>Mobile Number</td>
				<td>Manning PIC</td>
				<td>Training PIC</td>
				<td>Status of Completion</td>
				<td>Course Name</td>
				
				</tr>
				 ';
				
				for($vcount=0;$vcount<count($getlvlResArr1);$vcount++){
				$temp.='
				<tr>
				<td>'.get_date($getlvlResArr1[$vcount]['start_date']).'</td>
				<td>'.$getlvlResArr1[$vcount]['cr_fname'].' '.$getlvlResArr1[$vcount]['cr_lname'].'</td>
				<td>'.$getlvlResArr1[$vcount]['code'].'</td>
				<td>'.$getlvlResArr1[$vcount]['ah_code'].'</td>
				<td>'.$getlvlResArr1[$vcount]['rank'].'</td>
				<td>'.get_nation($getlvlResArr1[$vcount]['cdc']).'</td>
				<td>'.$getlvlResArr1[$vcount]['email'].'</td>
				<td>'.$getlvlResArr1[$vcount]['shptyp_name'].'</td>
				<td>'.get_dep($getlvlResArr1[$vcount]['rank']).'</td>
				<td>'.get_pr($getlvlResArr1[$vcount]['rank']).'</td>
				<td>'.$getlvlResArr1[$vcount]['mobile'].'</td>
				<td>'.$getlvlResArr1[$vcount]['plan_by'].'</td>
				<td>'.$getlvlResArr1[$vcount]['app_by'].'</td>
				<td></td>
				<td>'.$getlvlResArr1[$vcount]['title'].'</td>
				
				
				</tr>';
				
			
				
				}
				
				
				$temp.='
				</table>
				<p>Note: <br>   
For e-mail requiring my personal attention, please address to my personal ID in addition to the common ID( mannar.m@syergymanning.com) <br>
For urgent matters requiring immediate attention, kindly follow up with call to my mobile +919789871827<br></p>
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
				
				
				//for($icount=0;$icount<count($query1);$icount++){
					$mail->addAddress('mannar.m@synergymanning.com');               // Name is optional
					if($getlvlResArr[$vkcount]['course_id'] == 23 || $getlvlResArr[$vkcount]['course_id'] ==15 ){
						$mail->addAddress('komala.m@molsynergy.com');
						
					}elseif($getlvlResArr[$vkcount]['course_id'] == 31 || $getlvlResArr[$vkcount]['course_id'] ==42){
						$mail->addAddress('famida.s@molsynergy.com');
						
					}else{
						$mail->addAddress('sasikala.s@molsynergy.com');
						

					}
					$mail->addCC('astitva.s@molsynergy.com');
					$mail->addCC('training@synergymanning.com');
					$mail->addCC('training@molsynergy.com');

					
				//}
				
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Requesting for '.$getlvlResArr1[0]['title'].'  LMS Link';
				$mail->Body    = $temp;
								
								echo $mail->Body;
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

			


	}

	}else{
		echo "No Trainings";
	}




?>