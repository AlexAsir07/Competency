<?php
error_reporting(0);
include "includes/common.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$date1=date("Y-m-d H:i:s",strtotime("-40 day"));
//$date2=date("Y-m-d H:i:s",strtotime("-14 month"));

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
	
	//return date('d-M-Y', strtotime($date. ' + 45 days'));  
    $date_new=date_format($date, 'd-M-Y');
	return date('d-M-Y', strtotime($date_new. ' + 45 days'));  
   }
}
    $selQry55="select   distinct top 1 e.u_id,
stuff((SELECT distinct ', ' + cast(ab.id as varchar(10))
       FROM ".BASICDETAIL." ab 

left join ".APPRAISAL." cb on ab.id=cb.p_id
left join ".RESULT." db on ab.id=db.p_id
left join ".USERASSIGN." eb on ab.id=eb.p_id
 where eb.u_id=e.u_id and ab.avl=2 and ab.fr_dt <='$date1' and cb.pur_app=6
 and db.add_by is null and eb.id !=''
       FOR XML PATH('')),1,1,'') as vals

 from ".BASICDETAIL." a 

left join ".APPRAISAL." c on a.id=c.p_id
left join ".RESULT." d on a.id=d.p_id
left join ".USERASSIGN." e on a.id=e.p_id
 where a.avl=2 and a.fr_dt <='$date1' and c.pur_app=6
 and d.add_by is null and e.id !=''   ";
$query55=showDBData( $conn, $selQry55 );


	
	for($vkcount=0;$vkcount<count($query55);$vkcount++){  
		
$user=$query55[$vkcount]['u_id'];
 $valwm=($query55[$vkcount]['vals']);

   $selQry="select * from ".BASICDETAIL." where id in ($valwm) ";
$query=showDBData( $conn, $selQry );

  $selQry1="select email from ".LOGINDETAILS." where id = $user ";
$query1=showDBData( $conn, $selQry1 );

    $query1[0]['email'];

$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#FF8040">
				
				<p align="left"> <b>Dear Sir</b>,<br> </p>
				<br>
				<p> URGENT !! <br>
				<p> The mid-term appraisal for below officers is overdue or due within next 5 days. <br><br> ';
				
				for($vcount=0;$vcount<count($query);$vcount++){
				$temp.='<b><td width="110">'.$query[$vcount]['fr_nme'].' '.$query[$vcount]['ls_nme'].' - '. $query[$vcount]['rnk'] .' - '.$query[$vcount]['cr_cd'].' - '. $query[$vcount]['vssl'] .' DUE BEFORE ('.get_date($query[$vcount]['fr_dt']).').</td> </b>
				
				<br>';
				
				}
				$temp.='<p><a href="https://competency.synergymarinegroup.com/app/">Click here to login</a></p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				</body>
				</html>';


				//echo "ll";

				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'appraisals@synergymanning.com';                 // SMTP username
				$mail->Password = 'Vup95509';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('appraisals@synergymanning.com', 'E-Appraisal');
				$mail->addReplyTo('appraisals@synergymanning.com', 'Information');
				//$mail->addAddress('greetings@synergymanning.com','Synergy Greetings');
					//$mail->addCC('rimpi.k@synergymanning.com');
					//$mail->addCC('rajkumar.g@synergymanning.com');
					//$mail->addCC('nalwa.c@synergymanning.com');
					$mail->addBCC('vijayakumar.r@synergymanning.com');
//					$mail->addBCC('arun.k@synergymanning.com');
//					$mail->addBCC('sanjoytewary@synergymanning.com');
//					$mail->addBCC('anshul.r@synergymanning.com');
//					$mail->addBCC('james.a@synergymanning.com');
				
				//for($icount=0;$icount<count($query1);$icount++){
					$mail->addAddress($query1[0]['email']);               // Name is optional
					//$mail->addAddress($query1[0]['Technical']);               // Name is optional
					//$mail->addAddress($query1[0]['Fleet']);               // Name is optional
					//echo $query1[0]['Master'];
				//}
				
					//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'E-Appraisal - Overdue';
				$mail->Body    = $temp;
								
								//echo $mail->Body;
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






?>