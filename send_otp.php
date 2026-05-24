<?php
//created by vk
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();

if(isset($_REQUEST['email']) && $_REQUEST['email']!=''){
$random='';
$log='';
$email=str_replace("'","",$_REQUEST['email']);

//echo h(\$_REQUEST['email']);
//exit;

if ( str_contains($email, ' ') || str_contains($email, ':') ||str_contains($email, '=') || str_contains($email, '&') || str_contains($email, 'update') || str_contains($email, 'delete') ||str_contains($email, 'truncate')) {
   

	$message['status']='Fail';


} else {
	
	

	 $sql ="select distinct c_id,username,usertype from ".ADMIN." where mail='".$email."'  and stat='A' ";
 	$query=showDBData($conn,$sql);
	
	
			
				//echo "Yes";
			
			
	
	
	
 if($query[0]['c_id']!=""){
	 
	 //echo $query[0]['c_id'];
 
 // Generate OTP
$otp = rand(100000, 999999);

// Hash OTP (important 🔐)
$otp_hash = $otp;

// Expiry (5 minutes)
$expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

$date = date('Y-m-d H:i:s');

// Delete old OTPs for this email
$delsql ="DELETE FROM ".OTP." WHERE email=? /* Param: $email */";
$query1=secure_query($conn, $delsql, array(/* Add params here */));


// Insert new OTP
$inssql ="INSERT INTO ".OTP." (email, otp_hash, expires_at,c_id,created_at,username,usertype) VALUES (?, ?, ?,?,?,?,?)";
$var = array($email, $otp_hash, $expires,$query[0]['c_id'],$date,$query[0]['username'],$query[0]['usertype']);
//print_r($var);
$quy1=sqlsrv_query($conn, $inssql, $var);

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
				$mail->setFrom('greetings@synergymanning.com');
				$mail->addReplyTo('greetings@synergymanning.com', 'Information');
				
					
					//$mail->addBCC('vijayakumar.r@synergymanning.com');
					$mail->addAddress($email);
					
				
					
					//$mail->addAddress('visa@anchorpoint.in');              
					
					
				   
					
					
				
				//$mail->addCC('vijayakumar.r@synergymanning.com');
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'Your OTP Code  ';
				$mail->Body    = "<h3>Your OTP is: <b>$otp</b></h3><p>Valid for 5 minutes.</p>";
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				if(!$mail->send()) {
					$message['status']='Fail';
				} else {
					$message['status']='Success';

				}


$message['status']='Success';

	
 }else{
		
		
		
			$message['status']='Fail';
		
		
    
}
	

}
}else{
	$message['status']='Fail';
}

echo json_encode($message);
?>