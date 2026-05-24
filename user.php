<?php 
error_reporting(0);
error_reporting(E_ERROR | E_PARSE);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$ip = getenv("REMOTE_ADDR") ;
$hostname= gethostbyaddr($_SERVER['REMOTE_ADDR']);
//$sqlqur ="select top 1  id,username,password,ran_id,log_in from ".HISTORY." where user_ip=? /* Param: $ip */ and sysname=? /* Param: $hostname */  and log_out is NULL  order by log_in desc";
//$qur=showDBData($conn,$sqlqur);
//if($qur[0]['id']!=""){
//	$usr=$qur[0]['username'];
//	$pass=$qur[0]['password'];
//	$ran=$qur[0]['ran_id'];
//	$log=date_format($qur[0]['log_in'], 'd-M-Y H:i:s');
//	header("Location:login.php?username=$usr&password=$pass&random=$ran&log=$log");
//}else{
isset($_REQUEST['email']);

// Source - https://stackoverflow.com/a/71127489
// Posted by bernd, modified by community. See post 'Timeline' for change history
// Retrieved 2026-04-09, License - CC BY-SA 4.0

set_error_handler(function(int $errno, string $errstr) {
    if ((strpos($errstr, 'Undefined array key') === false) && (strpos($errstr, 'Undefined variable') === false)) {
        return false;
    } else {
        return true;
    }
}, E_WARNING);


function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	
	$encoded = my_simple_crypt( $eval, 'e' );
	return $encoded;

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Competency</title>
	<link rel="stylesheet" href="normalize.css">
	<link rel="stylesheet" href="style.css">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
        <link rel="stylesheet" type="text/css" href="/js/css/w2ui-1.4.1.min.css" />
    <script src="/js/js/jquery.min.js"></script>
    <script type="text/javascript" src="/js/js/w2ui-1.4.1.min.js"></script>
    <style>
	.loginform {
	width: 30%;
	margin-left:35%;
	margin-right:35%;
	padding: 25px;
	background-color:white;
	border-radius: 5px;
    box-shadow: 0px 0px 5px 0px rgba(0, 0, 0, 0.2), 
    			inset 0px 1px 0px 0px rgba(250, 250, 250, 0.5);
    border: 1px solid rgba(0, 0, 0, 0.3);
}

		#head
		{
			background-color:#EEEEEE;	
		}
		
		#header
		{
		
			color:white;
			text-align:center;
			padding:10px;
			font-family:Baskerville, "Palatino Linotype", Palatino, "Century Schoolbook L", "Times New Roman", serif;
			font-size:24px;
		}
		#subhead
		{
		
			color:white;
			text-align:center;
			padding:10px;
			font-size:18px;
			font-family:Baskerville, "Palatino Linotype", Palatino, "Century Schoolbook L", "Times New Roman", serif
		}
		.footer {
		  position: absolute;
		  right: 0;
		  bottom: 0;
		  left: 0;
		  padding: 0.5rem;
		  background-color: #efefef;
		  text-align: center;
		}
	</style>
    

</head>
<body>

	<div id="header">
	  <h1 style="color:#6600FF"><strong>Competency Management </strong></h1>
	</div>
    <div id="subhead"></div>
	<div id="subhead"></div>
	<div class="footer"> &#169; 2026 Synergy Group. All rights reserved. Version 2.2.0 </div>
	<section class="loginform cf">
		<form  method="POST">
  <?php echo csrf_field(); ?>
    <input type="email" name="email" id="email" value="<?php if ($_REQUEST['email']!=''){echo h(\$_REQUEST['email']); }?>"  placeholder="Enter Email" required>
    <button type="submit" id ='otpid'>Send OTP</button><br>



    <input type="number" name="otp" id="otp" placeholder="Enter OTP" required>
    <button type="submit" id ='loginid'>Verify OTP</button>
</form>

	</section>
    <?php
	error_reporting(0);
	if($_REQUEST['name']=='wrong' || $_REQUEST['name']=='error' || $_REQUEST['name']=='special')
	{ ?>
    	<div id=error style="text-align:center;color:red;padding-bottom:5px;"><strong>Username or Password must be Wrong</strong></div>
	<?php } 
		if($_REQUEST['name']=='malfun')
	{ ?>
    	<div id=error style="text-align:center;color:red;padding-bottom:5px;"><strong>One Login at a Time..</strong></div>
	<?php } ?>

         <!--<div style="width:55%;padding-left:45%">
           
           <button style="align-content:center" class="btn" onClick="popup()">New User</button>
         </div> -->             

</body>
<script language="javascript" type="text/javascript">
		$('#otpid').click(function(){
		var email = $("#email").val();
		
		
		
		
		if(email === '') {
				alert('Please Enter Email');
				$("#email").focus();
		}				
		
		else
		{
						
			$.ajax({
				url: 'send_otp.php',
				type: 'post',
				data: {email:email,addData:true},
				dataType: 'JSON',
				async:true,
				success: function(response){	
				   
					if(response.status == 'Success')
					{
					    alert("OTP sent successfully!");
					}else{
						alert("Enter the valid email");
					}						
					
					
				}
			}); // Ajax Call Ends....				
		}
	});
	$('#loginid').click(function(){
		var email = $("#email").val();
		var otp = $("#otp").val();
		
		
		
		if(email === '') {
				alert('Please Enter Email');
				$("#email").focus();
		}	
		else if(otp === '') {
				alert('Please Enter OTP');
				$("#otp").focus();
		}	
		
		else
		{
						
			$.ajax({
				url: 'verify_otp.php',
				type: 'post',
				data: {email:email,otp:otp,addData:true},
				dataType: 'JSON',
				async:true,
				success: function(response){	
				   alert(response.status);
					if(response.status == 'Fail')
					{
					    alert("Enter the valid email & OTP");
					    	
					}else{
						window.location.href = 'divadmin.php';	
					}						
					
					
				}
			}); // Ajax Call Ends....				
		}
	});
	</script>
</html>
	<?php //} ?>
