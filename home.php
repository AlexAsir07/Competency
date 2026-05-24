<?php 
error_reporting(0);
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

?>

<!DOCTYPE html>
<html>
<head>
<title>Competency</title>
	<link rel="stylesheet" href="normalize.css">
	<link rel="stylesheet" href="style.css">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
        <link rel="stylesheet" type="text/css" href="http://w2ui.com/src/w2ui-1.4.1.min.css" />
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/2.1.0/jquery.min.js"></script>
    <script type="text/javascript" src="http://w2ui.com/src/w2ui-1.4.1.min.js"></script>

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
    <script type="text/javascript">
function popup() {
    w2popup.open({
        title     : 'Add User Detail',
        body      : '<div><table><tr><td>Name</td><td><input type="text" /></td></tr><tr><td>Name</td><td><input type="text" /></td></tr><tr><td>Name</td><td><input type="text" /></td></tr><tr><td>Name</td><td><input type="text" /></td></tr></table></div>',
        buttons   : '<button class="btn" onclick="w2popup.close();">Close</button> '+
                    '<button class="btn" onclick="w2popup.lock(\'Loading\', true); '+
                    '        setTimeout(function () { w2popup.unlock(); }, 2000);">Lock</button>',
        width     : 500,
        height    : 300,
        overflow  : 'hidden',
        color     : '#333',
        speed     : '0.3',
        opacity   : '0.8',
        modal     : true,
        showClose : true,
        showMax   : true,
        onOpen    : function (event) { console.log('open'); },
        onClose   : function (event) { console.log('close'); },
        onMax     : function (event) { console.log('max'); },
        onMin     : function (event) { console.log('min'); },
        onKeydown : function (event) { console.log('keydown'); }
    });
}
</script>

</head>
<body>

	<div id="header">
	  <h1 style="color:#6600FF"><strong>Competency Management </strong></h1>
	</div>
    <div id="subhead"></div>
	<div id="subhead"></div>
	<div class="footer">  2017 Synergy Group. All rights reserved. Version 2.2.0 </div>
	<section class="loginform cf">
		<form name="login" action="login.php" method="post" accept-charset="utf-8">
  <?php echo csrf_field(); ?>
			<ul>
				<li>
					<label for="usermail">Username</label>
					<input type="text" name="username" id="username" placeholder="username" required>
				</li>
				<li>
					<label for="password">Password</label>
					<input type="password" name="password" id="password" placeholder="password" required></li>
				<li>
					<input type="submit" value="Login">
                    
				</li>
			</ul>
		</form>

	</section>
    <?php
	error_reporting(0);
	if($_REQUEST['name']=='wrong')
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
</html>
	<?php //} ?>
