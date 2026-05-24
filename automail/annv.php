<?php

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
error_reporting(0);
require 'PHPMailer-master/PHPMailerAutoload.php';

$date = date('Y-m-d');

$selQry="SELECT  *  FROM ".ANNVPLANNER."   where  month(date_of_anniversary) = month('$date')  AND day(date_of_anniversary) = day('$date') and stat=1";
$query=showDBData( $conn, $selQry );
$coun=count($query);
//$coun=1;
if($query[0]['id']!=''){
for($i=0;$i<$coun;$i++)
{

 $temp=         '<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left" > <b>Dear Mr. '.$query[$i]['seafarer_name'].'&nbsp;</b>,<br> </p>
				
				<br>
				
Happy Anniversary!!! 
<br>
Wishing you a year of prosperity, innovation, and success. May your endeavors be rewarding and your journey with us in Synergy Marine Group be filled with growth and achievements. Here`s to reaching new heights and making a lasting impact. 
<br>
Cheers to another year of excellence!"
<br>
Wishing you and your family good health and safe times ahead.

				<br>
				<br>
				<img src="https://competency.synergymarinegroup.com/automail/files/anniv.png" alt="Synergy Greetings"  align="middle" >
				<br><p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				</body>
				</html>';
//
//
$mail = new PHPMailer;

//$mail->SMTPDebug = 3;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'greetings@synergymanning.com';                 // SMTP username
$mail->Password = 'Daw40948';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to
//$mail->SMTPDebug = 4;
$mail->setFrom('greetings@synergymanning.com', 'Synergy Greetings');



//for($j=0;$j<$coun;$j++)
//{
//$mail->addAddress($query[$j]['email']);

//}


//$mail->addBCC('arun.k@synergymanning.com', 'Information');

$mail->addAddress($query[$i]['email_id']);
$mail->addBCC('nutan.m@synergymanning.com');
$mail->addBCC('vijayakumar.r@synergymanning.com');


$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Anniversary Wishes!!!';
$mail->Body    = $temp;
				
				//echo $mail->Body;
$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';


if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}


}
}else{
		echo "No Greetings";
}

?>