<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$name = $_SESSION["SESS_ADM_ID"];


$add_by=$_SESSION["uname"];
if($_REQUEST['cId']){


		
				require 'PHPMailer-master/PHPMailerAutoload.php';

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
				
				
				
					//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'E-Appraisal';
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