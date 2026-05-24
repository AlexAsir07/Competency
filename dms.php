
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
   
  
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:11px;
   
}
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #4CAF50;
  color: white;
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
				<td align="right" style="padding-right:10px;"><a href="divadmin.php" style="font-family:Arial, Helvetica, 

sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Home</em></a> | <a href="logout.php" style="font-family:Arial, Helvetica, 

sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
		  
			<td width="33%"><?php if(  $_SESSION["user"]=='qmshead'){ ?>
			<table width="100%" border="1" id="customers">
					
					<tr>
						<td colspan="2" align="center"><b>Compliance and Regulatory Information</b></td>
					</tr>
					<tr>
						<td width="53%" height="49"  style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EkRjNcAMeRZEjoE2_nmtHEoBfXH8QhA95eulfGpJtibtIg?e=a7hxZa" 

target="_blank"><b>Bank Guarantee to DGS valid till 2029</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EkRjNcAMeRZEjoE2_nmtHEoBfXH8QhA95eulfGpJtibtIg?e=a7hxZa" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR5KxzItkVMrym-ZYOmU3YBsjSuNudOcbIG8mKB1C9VOA?e=YtF5xP" 

target="_blank"><b>RPS License of Inhouse Crewing Offices</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR5KxzItkVMrym-ZYOmU3YBsjSuNudOcbIG8mKB1C9VOA?e=YtF5xP" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EhA0nHkAAgNIvTXvN3SP1XUBzbWY7fcvFxYihoCunzQxjw?e=D9aKLU" 

target="_blank"><b>ISO Certificate</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EhA0nHkAAgNIvTXvN3SP1XUBzbWY7fcvFxYihoCunzQxjw?e=D9aKLU" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eh8KkZmZwdpIjqGCuyEPoVgBgiwkDhL_2G5OBHmfEYyIag?e=b1YEur" 

target="_blank"><b>DOC of inhouse ISM Managers</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eh8KkZmZwdpIjqGCuyEPoVgBgiwkDhL_2G5OBHmfEYyIag?e=b1YEur" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoxnxiD3RpZBqPia7rp08mgBHzyTf2TgUaOwUbDZasMUjw?e=aWd0ek" 

target="_blank"><b>Manning Tripartite Agreements</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoxnxiD3RpZBqPia7rp08mgBHzyTf2TgUaOwUbDZasMUjw?e=aWd0ek" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EsOS0Iv5nORAmVb2qAFckiUB7DW4r_icMwyQU29Gqb7v-Q?e=xF1RVz" 

target="_blank"><b>Lease Agreements of Crewing offices SMRSPL</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EsOS0Iv5nORAmVb2qAFckiUB7DW4r_icMwyQU29Gqb7v-Q?e=xF1RVz" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvddWgJrFVBPs6vNfONf4mcBawfMrJw6StbSptZ_IEgwsA?e=3k6ZtE" 

target="_blank"><b>Company Approved Medical Examiners</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvddWgJrFVBPs6vNfONf4mcBawfMrJw6StbSptZ_IEgwsA?e=3k6ZtE" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
<tr>
<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Es3RRhorOsxGo12qixq-JsgBuHPaC_Br04XXPZ8aoSOTtA?e=QI0Vhw" 

target="_blank"><b>CBA 2024</b></a> </td>
						<td height="25" align="center"><a href="" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvZsm3ZFqWNMgDJ50-NNvV8BpY7IvqbSeKa_fAUnpKzfOw?e=bOsi7e" 

target="_blank"><b>Foreign Sub Manning Agencies</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvZsm3ZFqWNMgDJ50-NNvV8BpY7IvqbSeKa_fAUnpKzfOw?e=bOsi7e" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
				</table> <?php } else {?> &nbsp; <?php }?>	</td>
		  
		  
		  	
			<td width="34%">
				<?php if($_SESSION["user"]!='qmshead'){ ?>
				<table width="100%" border="0" id="customers">
					
					<tr>
						<td colspan="2" align="center"><b>Policy and Procedures </b></td>
					</tr>
					<tr>
						<td width="53%" height="49"  style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					
					
					<tr>
                        <td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ElacUjvm2P1MmPUti1ChBJcB3fHSGBdBwibDhjpxRjhGiQ?e=QBpafD"
 
target="_blank"><b>Manuals</b></a> </td>
                        <td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ElacUjvm2P1MmPUti1ChBJcB3fHSGBdBwibDhjpxRjhGiQ?e=QBpafD"
 
target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
                    </tr>
 
						
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EokiDaNm13lCp8zwTwSP11oBINIBm7mQ8wjpMzNBj2ykTQ?e=lLaF8C" 

target="_blank"><b>M - Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EokiDaNm13lCp8zwTwSP11oBINIBm7mQ8wjpMzNBj2ykTQ?e=lLaF8C" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EpdZkVXpSMNJpkPjKV0ip6MBpOlmJDj0QTGuCLvOMTPfZg?e=fyGNXG" 

target="_blank"><b>ML-Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EpdZkVXpSMNJpkPjKV0ip6MBpOlmJDj0QTGuCLvOMTPfZg?e=fyGNXG" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ElMO8bTRtGBAhxUTOoU8qoIB1qMm56e4mz1jwhO3rFeYBA?e=C28lG4"

target="_blank"><b>Vendor Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ElMO8bTRtGBAhxUTOoU8qoIB1qMm56e4mz1jwhO3rFeYBA?e=C28lG4" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr> 
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eij9G8uaClVFhUZP-HylddsBT3LvW6FmhoyBtWT8J-2GCw?e=CtqRqG"

target="_blank"><b>QHSE Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eij9G8uaClVFhUZP-HylddsBT3LvW6FmhoyBtWT8J-2GCw?e=CtqRqG" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr> 
					<tr>
						<td colspan="2" align="center"><b>Communication and awareness</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/El0-XkXI2YJAiQ943cJ4f1IBBlnCs7tQCGEOz4RULQZp_A?e=p3Q9JC" 

target="_blank"><b>Internal Circular</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/El0-XkXI2YJAiQ943cJ4f1IBBlnCs7tQCGEOz4RULQZp_A?e=p3Q9JC" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvRGYAAa4KhEkGBAWDWI5W8BO9FLurEdlsYyI8rwzpYj2Q?e=tDFlAL" 

target="_blank"><b>MOM Manning</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvRGYAAa4KhEkGBAWDWI5W8BO9FLurEdlsYyI8rwzpYj2Q?e=tDFlAL" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR08-HeLslMlORUGhYZtSYBGdIX8-dY2WZtVyRuzVdFnA?e=bb3p5H" 

target="_blank"><b>Management instructions</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR08-HeLslMlORUGhYZtSYBGdIX8-dY2WZtVyRuzVdFnA?e=bb3p5H" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EkvUkQJbQhBIvfxZufsk3AwBPnzuTwxRjAOawS4dmPvbzQ?e=iqtwLE"

target="_blank"><b>Active Vessels</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EkvUkQJbQhBIvfxZufsk3AwBPnzuTwxRjAOawS4dmPvbzQ?e=iqtwLE" 
target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Epnt7w10o-VJq1T9BV-QJs8BHOXJgy_0iJtPMPKZdN4mRg?e=OxHHbl" 

target="_blank"><b>New recruitment and  Promotion</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Epnt7w10o-VJq1T9BV-QJs8BHOXJgy_0iJtPMPKZdN4mRg?e=OxHHbl" 
 target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EqkMLp4e45hEuEPnrqRh6SsB6X_778H2WYZgMktMpzZckA?e=VOYKc8" 

target="_blank"><b>Approved Medical and Foreign manning Agency</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EqkMLp4e45hEuEPnrqRh6SsB6X_778H2WYZgMktMpzZckA?e=VOYKc8" 
target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EV9nRHs1ZTVOkZ9MDV0bV3IBBSL6URtM47g3-uDlulRWUw?e=6nRFza" 

target="_blank"><b>Approved Crew Change Agency Contact Details</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EV9nRHs1ZTVOkZ9MDV0bV3IBBSL6URtM47g3-uDlulRWUw?e=6nRFza" 
target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Performance Monitoring and evaluation</b></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EtAi5AGeR8xLhgwLWfe1IzQBP15KDoyif0UQDy7ugKa8tw?e=psNBVc" 

target="_blank"><b> Annual RPS Inspection Report</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EtAi5AGeR8xLhgwLWfe1IzQBP15KDoyif0UQDy7ugKa8tw?e=psNBVc" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoHeFVSUY7BJp9UaTBB8pigBIgOTV4We4Pv4nmq4IyshUg?e=GNKoEb"


target="_blank"><b>ISO Audits</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoHeFVSUY7BJp9UaTBB8pigBIgOTV4We4Pv4nmq4IyshUg?e=GNKoEb" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr><tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Ep_FxOF1KYpCllFKNotkQAABtAD7pKO35431ohbKSNfDag?e=XmaUdL"


target="_blank"><b>E-library </b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Ep_FxOF1KYpCllFKNotkQAABtAD7pKO35431ohbKSNfDag?e=XmaUdL" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Ship Manager Audits</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoodIMx-lPpFo1Xov36Rw9IBQsdyw7oLM7YsiYLzBT_eig?e=IdwN9I" 

target="_blank"><b>SMPL Audits</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoodIMx-lPpFo1Xov36Rw9IBQsdyw7oLM7YsiYLzBT_eig?e=IdwN9I" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Euyi8OqFxUZNt3PEaAulwvwBY3K1ZZ7o2HySl2isg8T-Fw?e=jxkewC" 

target="_blank"><b> MARFLET</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Euyi8OqFxUZNt3PEaAulwvwBY3K1ZZ7o2HySl2isg8T-Fw?e=jxkewC" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnPTcCGyqVRCjWgQtuhYpEoBrtjpRRublrt99JdxJlM6BQ?e=Qybajj" 

target="_blank"><b>MOLTA</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnPTcCGyqVRCjWgQtuhYpEoBrtjpRRublrt99JdxJlM6BQ?e=Qybajj" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					
					
				</table>
				<?php } ?>
			</td>
			<td width="33%"><?php if( $_SESSION["user"]!='qmshead'){ ?><table width="100%" border="1" id="customers">
					<tr>
						<td width="53%" height="49"  style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Internal Audits</b></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Etw2ORyloD5Bu5VUEdxT3aQB-06F7-cem-rkU4x3aPdpsw?e=JfmNjG" 

target="_blank"><b> SMRSPL - Audit</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Etw2ORyloD5Bu5VUEdxT3aQB-06F7-cem-rkU4x3aPdpsw?e=JfmNjG" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Vendor Audits</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EtUyXS0rMCdOlN8kzkBn58MBrwwYZr2osVMbxeS7Bjq8aQ?e=yOQti6" 

target="_blank"><b> Vendor Audit</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EtUyXS0rMCdOlN8kzkBn58MBrwwYZr2osVMbxeS7Bjq8aQ?e=yOQti6" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Feedbacks</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EmG_FP-I0lFGiWpb-i8ppyEBd1jUu8fjdjMeHVNLxGzqeQ?e=2nKGx7" 

target="_blank"><b> Feedbacks</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EmG_FP-I0lFGiWpb-i8ppyEBd1jUu8fjdjMeHVNLxGzqeQ?e=2nKGx7" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Operations Results</b></td>
					</tr>
					<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eqx-FX0CVbZOj3nc0SOxiG4B0g55NV6BF9WS97ERv4adfQ?e=9MCniJ" 

target="_blank"><b>Management Review</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eqx-FX0CVbZOj3nc0SOxiG4B0g55NV6BF9WS97ERv4adfQ?e=9MCniJ" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EpKqCIS9UdlCjZV24Y_3O08B6tqYGGNuxo46sZCwd0Ysxw?e=gfYhpm" 

target="_blank"><b>KPI</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EpKqCIS9UdlCjZV24Y_3O08B6tqYGGNuxo46sZCwd0Ysxw?e=gfYhpm" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Training matrix </b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnVof7YHyWNOieeZWWjDaFIBsrRKaeIVBWKMJ7ay_nMzXg?e=2MJe5f" 

target="_blank"><b>Training matrix</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnVof7YHyWNOieeZWWjDaFIBsrRKaeIVBWKMJ7ay_nMzXg?e=2MJe5f" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EjybzdJwoDpJi0Zq0Z2zFVUBf9fklQD9xGO7T2b7qupTAA?e=87XmQa" 

target="_blank"><b>Seably   Training </b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EjybzdJwoDpJi0Zq0Z2zFVUBf9fklQD9xGO7T2b7qupTAA?e=87XmQa" 
			              target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					

					
				</table> <?php } else {?> &nbsp; <?php }?></td>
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
</table>

	<div id="footer" align="center" >&#169; 2024 Synergy Group. All rights reserved.</div>

</body>
</html>
