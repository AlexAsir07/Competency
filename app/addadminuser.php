<?php


error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$rnk_arr = array(1=>1,2=>4,3=>7);
$date = date('Y-m-d H:i:s');
$fname=$_REQUEST['fname'];
$lname=$_REQUEST['name'];
$rnk=$_REQUEST['rank'];
$pass=$_REQUEST['pass'];
$email=$_REQUEST['email'];
$name = $_SESSION["uname"];

			$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#FFFF99">
				
				<p align="left"> <b>Dear Sir</b>,<br> </p>
				
				<br>
				
				<p> Please find the below link and user credentials for E-appraisal, </p>
				<p><a href="https://competency.synergymarinegroup.com/app/index.php">Click here to login</a></p><br>
				<p>Username : '.$lname.'</p>
				<p>Password : '.$rnk.'</p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				</body>
				</html>';

		$selQry1="select id from ".LOGINDETAILS." where username =? /* Param: $fname */  or email ='$email'   ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['id']=="") { 

			$insqry="insert into ".LOGINDETAILS." (Fullname,username,password,usertype,stat,add_by,add_on,email,Shippalm_id,rnk) values (?,?,?,?,?,?,?,?,?,?) ";
			$var = array($fname,$lname,$rnk,$pass,'A',$name,$date,$email,$fname,$rnk_arr[$pass]);
			
			

            if (!sqlsrv_query($conn, $insqry, $var) )
                 {
			
				echo "Error in Adding";
			
			}else{
				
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
					
					$mail->addCC('navneet@synergymanning.com');
					//$mail->addCC('nalwa.c@synergymanning.com');
					$mail->addCC('arun@synergymanning.com');
					$mail->addBCC('vijayakumar.r@synergymanning.com');
					
				
				
					$mail->addAddress($email);               // Name is optional
				//echo $query1[$icount]['EmailId'];
				
				
					//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'E-Appraisal (User Credentials)';
				$mail->Body    = $temp;
								
								//echo $mail->Body;
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				
				if(!$mail->send()) {
					//echo 'Message could not be sent.';
					//echo 'Mailer Error: ' . $mail->ErrorInfo;
					echo "Error in Mail Sending";
				} else {
					//echo 'Message has been sent';
					echo "Admin Added & Email sent successfully !!!";
				}

					//echo 0;

			
				
				
			
			}

		}else{
			
			echo "Username or Email is already exists";
		}




?>