<?php

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
error_reporting(0);
require 'PHPMailer-master/PHPMailerAutoload.php';

$date = date('Y-m-d');

//$selQry="SELECT  emp_code,emp_name,dob,email,img  FROM ".SMRSPL."   where  month(dob) = month('$date')  AND day(dob) = day('$date') and isactive=1";
//$query=showDBData( $conn, $selQry );
//exit;
if($query[0]['emp_code']!=''){
 $coun=count($query);
//$coun=1;
for($i=0;$i<$coun;$i++)
{
$name_array[]=$query[$i]['emp_name'];
//echo count($query);
}
//echo $query[0]['emp_name']."<br>";
//exit;
 $temp=         '<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body >
				
				<p align="left" > <b>Dear '.implode(",",$name_array).'&nbsp;</b>,<br> </p>
				
				<br>
				Wishing you a Happy Birthday !!!
				<br>
				<br>
				<img src="https://competency.synergymarinegroup.com/automail/files/birthday.jpg" alt="Synergy Greetings"  align="middle" >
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



for($j=0;$j<$coun;$j++)
{
$mail->addAddress($query[$j]['email']);

}


//$mail->addBCC('arun.k@synergymanning.com', 'Information');

$mail->addBCC('all_chennai@synergymanning.com');
$mail->addBCC('all_mumbai@synergymanning.com');
$mail->addBCC('all_delhi@synergymanning.com');
$mail->addBCC('supers@synergymanning.com');
$mail->addCC('hr@synergymanning.com');
$mail->addBCC('vijayakumar.r@synergymanning.com');
//$mail->addBCC('vijayakumar.r@synergymanning.com');


$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Birthday Wishes!!!';
$mail->Body    = $temp;
				
				//echo $mail->Body;
$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

//if(!$mail->send()) {
//    echo 'Message could not be sent.';
//    echo 'Mailer Error: ' . $mail->ErrorInfo;
//} else {
//    echo 'Message has been sent';
//}


}else{

	echo "No Birthday greetings today";
}


?>