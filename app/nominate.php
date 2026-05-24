<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$name = $_SESSION["SESS_ADM_ID"];
$tech_arr=array(1=>'T',2=>'M',3=>'F');
$nomi_arr=array(1=>'tech',2=>'marine',3=>'fleet');
if($_REQUEST['cId']){

			 $insqry4="update ".USERASSIGN."  set u_id = (?)  WHERE p_id='".$_REQUEST['cId']."' and typ='".$tech_arr[$_REQUEST['typ']]."' ";
			$var4 = array($_REQUEST['u_id']);
			//print_r($var4);
			$quy4=sqlsrv_query($conn, $insqry4, $var4);
			//exit;


$selQry1="SELECT top 1 b.email  FROM ".USERASSIGN." a left join ".LOGINDETAILS." b  on a.u_id=b.id where  a.p_id='".$_REQUEST['cId']."' and a.typ='".$tech_arr[$_REQUEST['typ']]."' ";
$query1=showDBData( $conn, $selQry1 );

$selQry="select * from ".BASICDETAIL." where id='".$_REQUEST['cId']."' ";
$query=showDBData( $conn, $selQry );
			  $insqry5="update ".FLEETMANAGEMENT."  set ".$nomi_arr[$_REQUEST['typ']]." = (?) , edit_by =(?) , edit_on =(?)  WHERE vessel='".$query[0]['vssl']."'  ";
			$var5 = array($_REQUEST['u_id'],$name,$date);
			//print_r($var5);
			
			$quy5=sqlsrv_query($conn, $insqry5, $var5);
			//exit;

			if($quy4 && $quy5) {
				//echo "vijay";
				
$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#FFFF99">
				
				<p align="left"> <b>Dear Sir</b>,<br> </p>
				
				<br>
				
				<p> Please give the Appraisal of '.$query[0]['rnk'].' - '.$query[0]['fr_nme'].' '.$query[0]['ls_nme'].' vessel  '.$query[0]['vssl'].'.</p>
				<p><a href="https://competency.synergymarinegroup.com/app/">Click here to login</a></p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				</body>
				</html>';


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
				
				for($icount=0;$icount<count($query1);$icount++){
					$mail->addAddress($query1[$icount]['email']);               // Name is optional
				//echo $query1[$icount]['EmailId'];
				}
				
					//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'E-Appraisal';
				$mail->Body    = $temp;
								
								//echo $mail->Body;
								//exit;
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				
				if(!$mail->send()) {
					//echo 'Message could not be sent.';
					//echo 'Mailer Error: ' . $mail->ErrorInfo;
					echo 1;
				} else {
					//echo 'Message has been sent';
					echo "Email sent successfully";
				}

					//echo 0;

			



}else{
	echo 1;
}

}



?>