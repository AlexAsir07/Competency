<?php
error_reporting(0);
include "includes/common.php";
require 'PHPMailer-master/PHPMailerAutoload.php';
$conn=estDBConnForcontinentalwhoswho();
$date = date('Y-m-d H:i:s');
$date1=date("Y-m-d H:i:s",strtotime("-30 day"));

//$date2=date("Y-m-d H:i:s",strtotime("-14 day"));


function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}

 $selQry55="SELECT   *
  FROM  ".BASICDETAIL."  
  
  
  where fr_dt >'2019-09-30 23:39:03'
  and fr_dt <'2021-02-28 23:39:03'
and avl=1
  and id not in
 (
 SELECT 
      [p_id]
     
  FROM ".APPRAISAL." where pur_app=6) ";
$query55=showDBData( $conn, $selQry55 );

if($query55[0]['id']!=''){
	for($vkcount=0;$vkcount<count($query55);$vkcount++){  
		if($query55[$vkcount][rnk]=='Master'){
			   $selQry1="select top 1 a.marine m,a.fleet f,a.tech t,b.email Master,c.email Technical,d.email Fleet from ".FLEETMANAGEMENT." a left join ".LOGINDETAILS." b on a.marine=b.id left join ".LOGINDETAILS." c on a.tech=c.id left join ".LOGINDETAILS." d on a.fleet=d.id where a.vessel='".$query55[$vkcount][vssl]."' 
			  and (a.marine!='' or a.fleet !='' or a.tech !='' ) and ( a.marine!=2 or a.fleet !=4 or a.tech !=1) ";
			$query1=showDBData( $conn, $selQry1 );
	}else{
		
			  $selQry1="select top 1 a.marine m,a.fleeteng f,a.tech t,b.email Master,c.email Technical,d.email Fleet from ".FLEETMANAGEMENT." a left join ".LOGINDETAILS." b on a.marine=b.id left join ".LOGINDETAILS." c on a.tech=c.id left join ".LOGINDETAILS." d on a.fleeteng=d.id  where a.vessel='".$query55[$vkcount][vssl]."' and (a.marine!='' or a.fleeteng !='' or a.tech !='' ) and ( a.marine!=2 or a.fleet !=4 or a.tech !=1) ";
			$query1=showDBData( $conn, $selQry1 );	
		
	}
	
//exit;
echo $query55[$vkcount][vssl]."#".$query1[0]['Master']."#".$query1[0]['Technical']."#".$query1[0]['Fleet'] ;

if ($query1[0]['t'] !='' and $query1[0]['m'] !='' and $query1[0]['f']!=''){
	

 $selQry="select * from ".BASICDETAIL." where id='".$query55[$vkcount]['id']."' ";
$query=showDBData( $conn, $selQry );
$frdt=$query[0]['fr_dt'];
 $frodt=get_date($query[0]['fr_dt']);
 $to_dt=date('Y-m-d', strtotime($frodt. ' + 40 days'));
 $in_dt=date('Y-m-d', strtotime($frodt. ' + 30 days'));

//exit;
$temp='<html>
				<head>
				<title>Untitled Document</title>
				</head>
				
				<body bgcolor="#FFFF99">
				
				<p align="left"> <b>Dear Sir</b>,<br> </p>
				<p>Gentle Reminder !!</p>
				
				<p>Please submit the mid-term appraisal for  '.$query[0]['rnk'].' - '.$query[0]['fr_nme'].' '.$query[0]['ls_nme'].' - '.$query[0]['cr_cd'].' signed on   '.$query[0]['vssl'].' on '.get_date($query[0]['fr_dt']).' .</p>
				<p><a href="http://competency.synergymarinegroup.com/app/">Click here to login</a></p>
				';
				
				$temp.='<p align="left">Warm Regards,<br><b>Synergy Maritime Recruitment Services Private Limited <br>Synergy Group<br></b></p>
				</body>
				</html>';

			$insqry="insert into ".APPRAISAL." (p_id,pur_app,app_fr_dt,app_to_dt,add_by,add_on,stat) values (?,?,?,?,?,?,?) ";
			$var = array($query55[$vkcount]['id'],'6',$frdt,$to_dt,$add_by,$date,'A');
			//print_r($var);
			
			$quy=sqlsrv_query($conn, $insqry, $var);
			$insqry1="insert into ".USERASSIGN." (p_id,u_id,typ) values (?,?,?) ";
			$insqry2="insert into ".USERASSIGN." (p_id,u_id,typ) values (?,?,?) ";
			$insqry3="insert into ".USERASSIGN." (p_id,u_id,typ) values (?,?,?) ";
			$insqry4="update ".BASICDETAIL."  set avl = (?),edit_by = (?),edit_on=(?),to_dt=(?)  WHERE id='".$query55[$vkcount]['id']."' ";
			$var1 = array($query55[$vkcount]['id'],$query1[0]['t'],'T');
			$var2 = array($query55[$vkcount]['id'],$query1[0]['m'],'M');
			$var3 = array($query55[$vkcount]['id'],$query1[0]['f'],'F');
			$var4 = array(2,'',$in_dt,$to_dt);
			//print_r($var4);
			//exit;
			$quy1=sqlsrv_query($conn, $insqry1, $var1);
			$quy2=sqlsrv_query($conn, $insqry2, $var2);
			$quy3=sqlsrv_query($conn, $insqry3, $var3);
			$quy4=sqlsrv_query($conn, $insqry4, $var4);
			if($quy && $quy1 && $quy2  && $quy3 && $quy4) {
				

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
					$mail->addCC('navneet@synergymanning.com');
					//$mail->addCC('nalwa.c@synergymanning.com');
					$mail->addBCC('vijayakumar.r@synergymanning.com');
//					$mail->addBCC('arun.k@synergymanning.com');
//					$mail->addBCC('sanjoytewary@synergymanning.com');
//					$mail->addBCC('anshul.r@synergymanning.com');
//					$mail->addBCC('james.a@synergymanning.com');
				
				//for($icount=0;$icount<count($query1);$icount++){
					$mail->addAddress($query1[0]['Master']);               // Name is optional
					$mail->addAddress($query1[0]['Technical']);               // Name is optional
					$mail->addAddress($query1[0]['Fleet']);               // Name is optional
					//echo $query1[0]['Master'];
				//}
				
					//$mail->addAttachment('../files/ww.pdf', 'Happy New Year');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML
				
				//$string = implode(' & ', $f_name);
				
				//echo $query[0]['cr_cd'];
				//exit;
				
				
				$mail->Subject = 'E-Appraisal - Reminder';
				$mail->Body    = $temp;
								
								//echo $mail->Body;
				//$mail->AltBody = 'Please Open the attachment(PDF Format) with the Adobe Reader.';
				
				if(!$mail->send()) {
					//echo 'Message could not be sent.';
					echo 'Mailer Error: ' . $mail->ErrorInfo;
					//echo 1;
				} else {
					//echo 'Message has been sent';
					echo "Email sent successfully";
				}
				
								
				}else{
				
					echo 1;
				}

			

		}else{
			echo "No items"."<br>";
		}
	}
}





?>