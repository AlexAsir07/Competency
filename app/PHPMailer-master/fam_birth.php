<?php

include "../includes/common.php";
$conn=estDBConnForcontinentalwhotwo();
require 'PHPMailerAutoload.php';

$date = date('Y-m-d');

$g_arr = array("Daughter"=>"daug_birth.jpg","Spouse"=>"birth.jpg","Son"=>"son_birth.jpg");

$selQry="SELECT  a.Code,(ISNULL(a.FirstName,'')+' '+ISNULL(a.MiddleName,'')+' '+ISNULL(a.LastName,'')) as name,(ISNULL(b.FirstName,'')+' '+ISNULL(b.MiddleName,'')+' '+ISNULL(b.LastName,'')) as fname,b.DateofBirth,a.Email,b.Relation  FROM [ShipPalm].[dbo].[vw_Crew] a   left join [ShipPalm].[dbo].[vw_CrewFamilyDetail] b on a.Id=b.CrewXId where a.Email!='' and month(b.DateOfBirth) = month('$date')  AND day(b.DateOfBirth) = day('$date')";
$query=showDBData( $conn, $selQry );

//$coun=count($query);
$coun=1;
for($i=0;$i<$coun;$i++)
{

//echo count($query);

//echo $query[$i]['Relation']."<br>";
//echo $query[$i]['fname']."<br>";
$relation=$query[$i]['Relation'];

 $temp=         '<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#0054A8">
				
				<p align="left"> <b>Dear '.ucfirst($query[$i]['name']).'&nbsp;&nbsp;San</b>,<br> </p>
				
				<br>
				Happy Birthday to your '.ucfirst($query[$i]['Relation']).',&nbsp;&nbsp '.ucfirst($query[$i]['fname']).' !!!
				<br><br>
				
				<img src="http://competency.synergyship.com/b_images/'.$g_arr[$relation].'" alt="Synergy Greetings" height="480" width="620" align="middle" >
				
				<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				<img src="https://www.synergymarinegroup.com/upload/logo.jpg" alt="Synergy Logo"  height="48" width="62"  align="middle" >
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
$mail->Password = 'Welcome@123';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to
//$mail->SMTPDebug = 4;
$mail->setFrom('greetings@synergymanning.com', 'Synergy Greetings');
//$mail->addAddress('vijay@synergyship.com');               // Name is optional

//$mail->addAddress('debabrata.p@synergyship.com', 'Joe User');     // Add a recipient
//$mail->addAddress('joe@synergyship.com');               // Name is optional
//$mail->addAddress('venkat.n@synergyship.com');               // Name is optional
//$mail->addAddress('vijayakumar.r@synergyship.com', 'Information');
//$mail->addAddress('Venkateswarlu.b@synergyship.com', 'Information');
//$mail->addAddress('hariprakash.b@synergyship.com', 'Information');
//$mail->addAddress('ilaiyakumar@synergyship.com', 'Information');
//$mail->addAddress('dilipkumar.k@synergyship.com');               // Name is optional
//$mail->addAddress('vijay@synergyship.com');               // Name is optional
//$mail->addAddress('natarajan.v@quadrasystems.net');
//$mail->addAddress('rvkvijaynagai@gmail.com');
$mail->addAddress($query[$i]['Email']);
//$mail->addAddress('synergy@amosconnect.com');               // Name is optional
//$mail->addAddress('natarajan.v@quadrasystems.net', 'Information');

//$mail->addAddress('arun.k@synergymanning.com', 'Information');
//$mail->addReplyTo('vijayakumar.r@synergyship.com', 'Information');
$mail->addCC('competency@synergyship.com');
//$mail->addBCC('venky.229@gmail.com');

//$mail->addAttachment('C:\xampp\htdocs\CompetencyManagement\images\backg.jpg', 'img.jpg');         // Add attachments
//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Birthday Greetings';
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