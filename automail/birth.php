<?php

include "includes/common.php";
$conn=estDBConnForcontinentalwhotwo();
require 'PHPMailer-master/PHPMailerAutoload.php';

$date = date('Y-m-d');

 $selQry="SELECT  a.Code,(ISNULL(a.FirstName,'')+' '+ISNULL(a.MiddleName,'')+' '+ISNULL(a.LastName,'')) as name,a.DateofBirth,a.Email,
 c.EmailId 
  FROM 
[ShipPalm].[dbo].[vw_Crew] a 
 left join  [ShipPalm].[dbo].vwCrewList b on a.Id=b.Id
 left join [ShipPalm].[dbo].vw_vessels c on b.Vessel=c.Name and b.CurrentStatus='On board'

 where a.Email!='' and month(a.DateOfBirth) = month('$date')  AND day(a.DateOfBirth) = day('$date')
and a.Code not like '%ext%' and b.Active='Active' ";
$query=showDBData( $conn, $selQry );

$coun=count($query);
//$coun=1;
for($i=0;$i<$coun;$i++)
{

//echo count($query);

//echo $query[$i]['FirstName']."<br>";

 $temp=         'Dear Mr. '.$query[$i]['name'].', <br><br>
				   Happy Birthday! <br>

Wishing you a year of prosperity, innovation, and success. May your endeavors be rewarding and your journey with us in Synergy Marine Group be filled with growth and achievements. Here`s to reaching new heights and making a lasting impact. 
<br>
Cheers to another year of excellence!"
<br>
Wishing you and your family good health and safe times ahead.
<br><br>
				
				
				
				Warm Regards,<br>
				Team Synergy. ';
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



$mail->addBCC('vijayakumar.r@synergyship.com', 'Vijay');



$mail->addAddress($query[$i]['Email']);
if($query[$i]['EmailId']!=''){
//$mail->addAddress($query[$i]['EmailId']);
}



$mail->addBCC('arun.k@synergymanning.com', 'Arun');

$mail->addCC('greetings@synergymanning.com');


$mail->addAttachment('https://competency.synergymarinegroup.com/automail/files/birthday.jpg', 'Birthday Greetings'); 

$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Birthday Greetings';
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



?>