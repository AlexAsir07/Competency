<?php
/*
* @version		$Id: index.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
//Check Admin Login
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

 $_SESSION["SESS_ADMIN_ID"];
//Start : Get Tour Level Details


//Start : Get Written Question Details
$selQry="select count(qus_id) as wtosqusTotal from ".TOSQUESTION." where stat='A' ";
$wqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details

//Start : Get Written Question Details
$selQry="select count(qus_id) as wdkqusTotal from ".DCQUESTION." where stat='A' ";
$wdkqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details

//Start : Get Written Question Details
$selQry="select count(qus_id) as wegqusTotal from ".EDQUESTION." where stat='A' ";
$wegqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details



//Start : Get Written Question Details
$selQry="select count(qus_id) as wdnsqusTotal from ".DNSQUESTION." where stat='A' ";
$wdnsqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details


//Start : Get Written Question Details
$selQry="select count(qus_id) as wnmqusTotal from ".NMQUESTION." where stat='A' ";
$wnmqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<style>
*{
	margin:0px;
}
#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
   
}

</style>
</head>
<body bgcolor="#ECECEC">
<table width="100%" height="600" border="0" cellspacing="0" cellpadding="0">
<tr bgcolor="#999999">
	<td>
		<table width="100%" border="0">
			<tr bgcolor="#999999">
				<td width="20%" height="30">&nbsp;</td>
				<td width="60%" align="center" class="logotitle" ><h1>Competency Management</h1></td>
				<td width="20%" height="30" align="center">&nbsp;</td>
			</tr>
			<tr bgcolor="#999999">
				<td height="32" align="center">&nbsp;</td>
				<td height="32" align="center" class="logotitle">&nbsp;</td>
				<td align="right" style="padding-right:10px;"><a href="divadmin.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Home</em></a> | <a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
			</tr>
		</table>
	</td>
</tr>
<tr>
	<td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
</tr>
<tr>
	<td><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
</tr>
<tr>
	<td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
</tr>
<tr>
	<td height="300" align="center" valign="top">
		<table width="100%" border="1">
		  <tr>
			<td width="30%">&nbsp;</td>
			<td width="40%">
				<table width="100%" border="0" id="navigation">
					<tr>
						<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">Exams</td>
						<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">No of Questions </td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wtos.php">Tr. OS (Written) </a></td>
						<td height="25" align="center"><a href="wtos.php"><?php echo $wqusResArr[0]["wtosqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wdkcd.php">Deck Cadet (Written) </a></td>
						<td height="25" align="center"><a href="wdkcd.php"><?php echo $wdkqusResArr[0]["wdkqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wegcd.php">Engine Cadet (Written) </a></td>
						<td height="25" align="center"><a href="wegcd.php"><?php echo $wegqusResArr[0]["wegqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wdns.php">DNS (Written) </a></td>
						<td height="25" align="center"><a href="wdns.php"><?php echo $wdnsqusResArr[0]["wdnsqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wnm.php">Navios Manuals (Written) </a></td>
						<td height="25" align="center"><a href="wnm.php"><?php echo $wnmqusResArr[0]["wnmqusTotal"];?></a></td>
					</tr>
					
<!--					<tr>
						<td height="25" align="left"><a href="product/packageTypeMgmt.php">Result Management</a></td>
						<td height="25" align="center"><a href="product/packageTypeMgmt.php"><</a></td>
					</tr>
-->					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
				</table>
			</td>
			<td width="30%">&nbsp;</td>
		  </tr>
		</table>
	</td>
</tr>
<tr>
	<td>&nbsp;<br>&nbsp;<br>	</td>
</tr>
<tr>
	<td valign="top">&nbsp;<br></td>
</tr>
<tr>
	<td id="footer" align="center" style="margin-top:2%">© 2015 Synergy Group. All rights reserved. </td>
</tr>
</table>
</body>
</html>
