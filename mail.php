<html>
<head>
<title>Sending HTML email using PHP</title>
</head>
<body>
<?php
   $to = "rvkvijaynagai@gmail.com";
   $subject = "This is subject";
   $message = "<b>This is HTML message.</b>";
   $message .= "<h1>This is headline.</h1>";
   $header = "From:rvkvijaynagai@gmail.com \r\n";
   $header = "Cc:rvkvijaynagai@gmail.com \r\n";
   $header .= "MIME-Version: 1.0\r\n";
   $header .= "Content-type: text/html\r\n";
   $retval = mail ($to,$subject,$message,$header);
   if( $retval == true )
   {
      echo "Message sent successfully...";
   }
   else
   {
      echo "Message could not be sent...";
   }
?>
<div class="login-view1">
    <ul>
    	<li class="himage"><img src="images/sample.jpg" width="155" height="28"/></li>
    	<li><input type="search"  name="inputsearch" class="input"  placeholder="Enter Crew Detail" value="<?php echo h(\$_REQUEST["inputsearch"]); ?>"/>&nbsp;</li>
        <input type="button" class="sbutton" onClick="return callsearch();" value="Search" style="height:20px; width:60px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" />
        <li></li>
      <li class="logout"><a href="demo/logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;"><em>Logout</em></a></li>
    	
    </ul>
    
</div></body>
</html>