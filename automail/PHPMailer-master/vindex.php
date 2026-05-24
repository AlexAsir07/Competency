<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
</body>
</html>
<?php

include "../includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$f_name = array();
$date = date('Y-m-d');
$selQry="select * from ".HOLIDAYS." where stat='A' and f_date=? /* Param: $date */";
$query=showDBData( $conn, $selQry );

//$selQry1="select vssl_mail as EmailId from ".VESSEL." where stat='A' and vssl_mail!=''";
//$query1=showDBData( $conn, $selQry1 );

$conn1=estDBConnForcontinentalwhotwo();

$selQry1="select * from Shippalm.dbo.vw_vessels where EmailId!='' ";
$query1=showDBData( $conn1, $selQry1 );

if($query[0]['festival_name']!=''){
$temp='Please Open the attachment(PDF Format) with the Adobe Reader.';

//echo count($query);
//exit;

require 'PHPMailerAutoload.php';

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
$mail->addReplyTo('greetings@synergymanning.com', 'Information');
$mail->addAddress('greetings@synergymanning.com','Synergy Greetings');
//	$mail->addCC('competency@synergyship.com');
	$mail->addBCC('vijayakumar.r@synergyship.com');
	$mail->addBCC('arun.k@synergymanning.com');
	$mail->addBCC('sanjoytewary@synergymanning.com');
	$mail->addBCC('anshul.r@synergymanning.com');
	$mail->addBCC('james.a@synergymanning.com');

for($icount=0;$icount<count($query1);$icount++){
	$mail->addBCC($query1[$icount]['EmailId']);               // Name is optional
//echo $query1[$icount]['EmailId'];
}
for($jcount=0;$jcount<count($query);$jcount++){
	$mail->addAttachment('../files/'.$query[$jcount]['p_image'], $query[$jcount]['festival_name']);         // Add attachments
	$f_name[]=$query[$jcount]['festival_name'];
}

	//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
	//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$string = implode(' & ', $f_name);

//echo $string;
//exit;


$mail->Subject = $string.' Greetings';
$mail->Body    = $temp;
				
				//echo $mail->Body;
$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';

//if(!$mail->send()) {
//    echo 'Message could not be sent.';
//    echo 'Mailer Error: ' . $mail->ErrorInfo;
//} else {
//    echo 'Message has been sent';
//}

}

else
{



echo "No greetings";


require 'PHPMailerAutoload.php';

$temp='No Greetings today!!!';

$mail = new PHPMailer;

//$mail->SMTPDebug = 3;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'greetings@synergymanning.com';                 // SMTP username
$mail->Password = 'Welcome@123';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 25;                                    // TCP port to connect to
//$mail->SMTPDebug = 4;
$mail->setFrom('greetings@synergymanning.com', 'Synergy Greetings');
$mail->addReplyTo('greetings@synergymanning.com', 'Information');
//$mail->addAddress('greetings@synergymanning.com','Synergy Greetings');
//	$mail->addCC('competency@synergyship.com');
	$mail->addAddress('vijayakumar.r@synergyship.com');
//	$mail->addBCC('arun.k@synergymanning.com');
//	$mail->addBCC('sanjoytewary@synergymanning.com');
//	$mail->addBCC('anshul.r@synergymanning.com');
//	$mail->addBCC('james.a@synergymanning.com');


	//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
	//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

//$string = implode(' & ', $f_name);

//echo $string;
//exit;


$mail->Subject ='Greetings';
$mail->Body    = $temp;
				
				//echo $mail->Body;
$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';

if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
   echo 'Message has been sent';
}






}				

?>
