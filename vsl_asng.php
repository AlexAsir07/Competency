<?php
error_reporting(0);
include "includes/common.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
function get_mail($val){
	$conn=estDBConnForcontinentalwhoswho();
	if($val!=''){
	 $selQry6="select mail from ".USTEAM." where  id=? /* Param: $val */ ";
	$query6=showDBData( $conn, $selQry6 );
	return $query6[0]['mail'];
	}else{
	return "";
	}
}

if(!empty($_POST['option']))
{
		
		$split_data = explode(':', $_POST['option']);
		$val = $split_data[1];
		$user_id = $split_data[0];
		$newval = $split_data[2];
		
			$vk=$_SESSION['name'];
		
			 $upsqry="update ".VISADETAIL."  set visa_pic = (?),asn_by= (?),asn_dt=(?) WHERE id = $user_id";
			 $var = array($val,$vk,$date);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
				 
		 $selQry="SELECT    a.*,c.name as country FROM ".VISADETAIL." a  left join  ".VISACOUNTRY." c on a.visa_contry=c.id where a.id = $user_id ";
	  
		 $mailid = get_mail($newval);
		
		$getlvlResArr=showDBData( $conn, $selQry );		 
				 
			$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#fcc5ef">
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>You have assigned to VISA request for  '.$getlvlResArr[0]["crew_id"].' - '.$getlvlResArr[0]["crew_name"].'  for Country  '.$getlvlResArr[0]["country"].' .</p>
				<br>
				<p> Your Job is '.$getlvlResArr[0]["qut"].'</p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>ANCHORPOINT<br></b></p>
				</body>
				</html>';	
					
					
				
				//echo $temp;
				
				
				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'visabooking@synergymanning.com';                 // SMTP username
				$mail->Password = 'Anchorpoint@2025';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('visabooking@synergymanning.com');
				$mail->addReplyTo('visabooking@synergymanning.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
					//$mail->addBCC('viswanathan.v@synergymanning.com');
				
				
					              
					$mail->addAddress($mailid);
					
				
				
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'VISA Assinged for JOB ID -  '.$getlvlResArr[0]["qut"].'  ';
				$mail->Body    = $temp;
								
								// $mail->Body;
								
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				if(!$mail->send()) {
					echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					echo "Assigned to the user";
				}	 
			
} else {
	echo "Invalid Requests";
}

?>