<?php


include "../includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$date = date('Y-m-d');
$selQry="select * from ".HOLIDAYS." where stat='A' and f_date=? /* Param: $date */";
$query=showDBData( $conn, $selQry );

{

 $temp=         '<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#0054A8">
				
				<p align="left"> <b>Dear Synergyians</b>,<br> </p>
				
				<br>
				
				<img src="https://www.synergymarinegroup.com/wp-content/uploads/2016/11/logo.png" alt="Synergy Greetings" height="480" width="620" align="middle" >
				<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				<img src="https://www.synergymarinegroup.com/wp-content/uploads/2016/11/logo.png" alt="Synergy Greetings" height="48" width="62"  align="middle" >
				</body>
				</html>';

require 'PHPMailerAutoload.php';

$mail = new PHPMailer;

//$mail->SMTPDebug = 3;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'vijayakumar.r@synergyship.com';                 // SMTP username
$mail->Password = 'Vk@2017';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to
//$mail->SMTPDebug = 4;
$mail->setFrom('vijayakumar.r@synergyship.com', 'Synergy Greetings');
//$mail->addAddress('vijay@synergyship.com');               // Name is optional

//$mail->addAddress('debabrata.p@synergyship.com', 'Joe User');     // Add a recipient
//$mail->addAddress('joe@synergyship.com');               // Name is optional
//$mail->addAddress('venkat.n@synergyship.com');               // Name is optional
//$mail->addAddress('vijayakumar.r@synergyship.com', 'Information');
//$mail->addAddress('Venkateswarlu.b@synergyship.com', 'Information');

//$mail->addAddress('ilaiyakumar@synergyship.com', 'Information');
//$mail->addAddress('dilipkumar.k@synergyship.com');               // Name is optional
//$mail->addAddress('vijay@synergyship.com');               // Name is optional
$mail->addAddress('natarajan.v@quadrasystems.net');
//$mail->addAddress('rvkvijaynagai@gmail.com');

//$mail->addAddress('synergy@amosconnect.com');               // Name is optional
//$mail->addAddress('natarajan.v@quadrasystems.net', 'Information');

//$mail->addAddress('arun.k@synergymanning.com', 'Information');
$mail->addReplyTo('vijayakumar.r@synergyship.com', 'Information');
//$mail->addCC('competency@synergyship.com');
//$mail->addBCC('venky.229@gmail.com');

//$mail->addAttachment('C:\xampp\htdocs\CompetencyManagement\images\backg.jpg', 'img.jpg');         // Add attachments
//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Sample Greetings';
$mail->Body    = $temp;
				
				//echo $mail->Body;
$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

//if(!$mail->send()) {
//    echo 'Message could not be sent.';
//    echo 'Mailer Error: ' . $mail->ErrorInfo;
//} else {
//    echo 'Message has been sent';
//}


}		

?>
