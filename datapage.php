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
$selQry="select count(lvl_id) as lvlTotal from ".LEVEL." where stat='A' ";
$lvlResArr=showDBData( $conn, $selQry );
//End : Get Tour Packages Details

//Start : Get Tour Type Details
$selQry="select count(typ_id) as typTotal from ".TYPE." where stat='A' ";
$typResArr=showDBData( $conn, $selQry );
//End : Get Tour Packages Details

//Start : Get Rank Details
$selQry="select count(id) as rnkTotal from ".RANKMASTER." where stat='A' ";
$rnkResArr=showDBData( $conn, $selQry );
//End : Get Rank Details

//Start : Get Shiptype Details
$selQry="select count(shptyp_id) as shptypTotal from ".SHIP." where stat='A' ";
$shptypResArr=showDBData( $conn, $selQry );
//End : Get Shiptype Details

//Start : Get Functions Details
$selQry="select count(test_id) as funTotal from ".TEST." where stat='A' ";
$funResArr=showDBData( $conn, $selQry );
//End : Get Functions Details

//Start : Get Area Details
$selQry="select count(a_id) as areaTotal from ".AREAS." where stat='A' ";
$areaResArr=showDBData( $conn, $selQry );
//End : Get Area Details


//Start : Get VOD Details
$selQry="select count(id) as areaTotal from ".VODAREACUM." where stat='A' ";
$vodResArr=showDBData( $conn, $selQry );
//End : Get VOD Details


//Start : Get Written Question Details
$selQry="select count(qus_id) as wqusTotal from ".WRQUSMASTER." where stat='A' ";
$wqusResArr=showDBData( $conn, $selQry );
//End : Get Package Type Details

//Start : Get Oral Question Details
$selQry="select count(rqus_id) as oqusTotal from ".ORALTESTMASTER." where stat='A' ";
$oqusResArr=showDBData( $conn, $selQry );
//End : Get Product Type Details

//Start : Get Written Question Details - manila
$selQry="select count(qus_id) as wqusTotal from ".WRQUSMASTERMAN." where stat='A' ";
$wqusResArrman=showDBData( $conn, $selQry );
//End : Get Package Type Details

//Start : Get Oral Question Details - manila
$selQry="select count(rqus_id) as oqusTotal from ".ORALTESTMASTERMAN." where stat='A' ";
$oqusResArrman=showDBData( $conn, $selQry );
//End : Get Product Type Details

////Start : Get Result Details
//$selQry="select count(transMakeID) as transMakeTotal from ".TRANSPORTMAKE."";
//$transMakeResArr=showDBData( $conn, $selQry );;
////End : Get Product Type Details


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<style>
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
						<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">Managements</td>
						<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">No of Records</td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="levelMgmt.php">Level Management</a></td>
						<td height="25" align="center"><a href="levelMgmt.php"><?php echo $lvlResArr[0]["lvlTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="typMgmt.php">Type Management</a></td>
						<td height="25" align="center"><a href="typMgmt.php"><?php echo $typResArr[0]["typTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="rnkMgmt.php">Rank Management </a></td>
						<td height="25" align="center"><a href="rnkMgmt.php"><?php echo $rnkResArr[0]["rnkTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="shptypMgmt.php">Shiptype Management </a></td>
						<td height="25" align="center"><a href="shptypMgmt.php"><?php echo $shptypResArr[0]["shptypTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="fncMgmt.php">Function Management </a></td>
						<td height="25" align="center"><a href="fncMgmt.php"><?php echo $funResArr[0]["funTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="areaMgmt.php">Area Management </a></td>
						<td height="25" align="center"><a href="areaMgmt.php"><?php echo $areaResArr[0]["areaTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="vodMgmt.php">VOD Linking</a></td>
						<td height="25" align="center"><a href="vodMgmt.php"><?php echo $vodResArr[0]["areaTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wquestion.php">Written Question Management for India </a></td>
						<td height="25" align="center"><a href="wquestion.php"><?php echo $wqusResArr[0]["wqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="oquestion.php">Oral Question Management for India </a></td>
						<td height="25" align="center"><a href="oquestion.php"><?php echo $oqusResArr[0]["oqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="wmquestion.php">Written Question Management for Philippines </a></td>
						<td height="25" align="center"><a href="wmquestion.php"><?php echo $wqusResArrman[0]["wqusTotal"];?></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="omquestion.php">Oral Question Management for Philippines </a></td>
						<td height="25" align="center"><a href="omquestion.php"><?php echo $oqusResArrman[0]["oqusTotal"];?></a></td>
					</tr>
<!--					<tr>
						<td height="25" align="left"><a href="product/packageTypeMgmt.php">Result Management</a></td>
						<td height="25" align="center"><a href="product/packageTypeMgmt.php"><?php echo $paxTypeResArr[0]["paxTypeTotal"];?></a></td>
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
