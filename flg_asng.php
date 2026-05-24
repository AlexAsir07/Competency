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
	 $selQry6="select mail from ".PIC." where  name=? /* Param: $val */ ";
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
		
			$vk=$_SESSION['name'];
		
			 $upsqry="update ".FSE."  set pic = (?),asn_by= (?),asn_dt=(?) WHERE id = $user_id";
			 $var = array($val,$vk,$date);
			//print_r($var);
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
            if (!sqlsrv_query($conn, $upsqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
				 
		 $selQry="SELECT    a.id,a.cr_cd,a.name,a.l_name,a.rnk,a.vssl,c.name as flg,a.qut_num FROM ".FSE." a  left join  ".FLAGNAME." c on a.flag=c.id where a.id = $user_id ";
	  
		 $mailid = get_mail($val);
		
		$getlvlResArr=showDBData( $conn, $selQry );		 
				 
			$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body>
				
				<p align="left"> <b>Dear Team</b>,<br> </p>
				<p>Good Day !!</p>
				
				<p>You have assigned to FLAG request for  '.$getlvlResArr[0]["cr_cd"].' - '.$getlvlResArr[0]["name"].' ,  
				<br> <b>Rank </b>- '.$getlvlResArr[0]["rnk"].' 
				<br><b>Vessel name</b> - '.$getlvlResArr[0]["vssl"].'
				<br><b>Flag</b> for '.$getlvlResArr[0]["flg"].'</p>
				<p> Your Job is '.$getlvlResArr[0]["qut_num"].'</p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>BIGWAVES<br></b></p>
				</body>
				</html>';	
					
					
				
				//echo $temp;
				
				
				$mail = new PHPMailer;
				
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output
				
				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = 'smtp.office365.com;';  // Specify main and backup SMTP servers
				$mail->SMTPAuth = true;                               // Enable SMTP authentication
				$mail->Username = 'flagrequests@bigwavesinternational.com';                 // SMTP username
				$mail->Password = '%TGbnji00';                           // SMTP password
				$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
				$mail->Port = 587;                                    // TCP port to connect to
				//$mail->SMTPDebug = 4;
				$mail->setFrom('flagrequests@bigwavesinternational.com');
				$mail->addReplyTo('flagrequests@bigwavesinternational.com', 'Information');
				
					
					$mail->addBCC('vijayakumar.r@synergymanning.com');
					//$mail->addBCC('viswanathan.v@synergymanning.com');
				
				//$mail->addAddress('flaglicense@synergymanning.com');
				//$mail->addAddress('flaglicense@bigwavesinternational.com');
					              
					$mail->addAddress($mailid);
					
				
				
					
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $string;
				//exit;
				
				
				$mail->Subject = 'FLAG Request for Vessel -  '.$getlvlResArr[0]["vssl"].'  ';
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