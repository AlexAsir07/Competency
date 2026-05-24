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
						<td width="53%" height="20" colspan="2" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:red; font-weight:bold; font-style:oblique; text-decoration:underline;"><marquee>Last Updated: MLC certificate(11-06-2024)</marquee></td>
						
					</tr>
<tr>
	<td height="300" align="center" valign="top">
	
		<table width="100%" border="1">
		  <tr>
		  
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms' || $_SESSION["user"]=='qmshead'){ ?>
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
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FBank%20Guarantee%20to%20DGS%20valid%20till%202029&p=true&ga=1" 

target="_blank"><b>Bank Guarantee to DGS valid till 2029</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FBank%20Guarantee%20to%20DGS%20valid%20till%202029&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FRPS%20License%20of%20Inhouse%20Crewing%20Offices&p=true&ga=1" 

target="_blank"><b>RPS License of Inhouse Crewing Offices</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FRPS%20License%20of%20Inhouse%20Crewing%20Offices&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit%2FISO%20Certificates%202024%2FISO%20Certificate&p=true&ga=1" 

target="_blank"><b>ISO Certificate</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit%2FISO%20Certificates%202024%2FISO%20Certificate&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FDOC%20of%20inhouse%20ISM%20Managers&p=true&ga=1" 

target="_blank"><b>DOC of inhouse ISM Managers</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FDOC%20of%20inhouse%20ISM%20Managers&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FManning%20Tripartite%20Agreements&p=true&ga=1" 

target="_blank"><b>Manning Tripartite Agreements</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FManning%20Tripartite%20Agreements&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FLease%20Agreements%20of%20Crewing%20offices%20SMRSPL&p=true&ga=1" 

target="_blank"><b>Lease Agreements of Crewing offices SMRSPL</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FLease%20Agreements%20of%20Crewing%20offices%20SMRSPL&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FCompany%20Approved%20Medical%20Examiners&p=true&ga=1" 

target="_blank"><b>Company Approved Medical Examiners</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FCompany%20Approved%20Medical%20Examiners&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FForeign%20Sub%20Manning%20Agencies&p=true&ga=1" 

target="_blank"><b>Foreign Sub Manning Agencies</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FForeign%20Sub%20Manning%20Agencies&p=true&ga=1" 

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
						
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FM%20%2D%20Forms&p=true&ga=1" 

target="_blank"><b>M - Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FM%20%2D%20Forms&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FML%20%2D%20Forms&p=true&ga=1" 

target="_blank"><b>ML-Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FML%20%2D%20Forms&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FVendor%20Forms&p=true&ga=1"

target="_blank"><b>Vendor Forms</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FForms%2FVendor%20Forms&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr> <tr>
						<td colspan="2" align="center"><b>Communication and awareness</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20Circular&p=true&ga=1" 

target="_blank"><b>Internal Circular</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20Circular&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FMOM%20Manning&p=true&ga=1" 

target="_blank"><b>MOM Manning</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FMOM%20Manning&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FManagement%20instructions&p=true&ga=1" 

target="_blank"><b>Management instructions</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FManagement%20instructions&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Performance Monitoring and evaluation</b></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FAnnual%20RPS%20Inspection%20Report&p=true&ga=1" 

target="_blank"><b> Annual RPS Inspection Report</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FAnnual%20RPS%20Inspection%20Report&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit&p=true&ga=1"


target="_blank"><b>ISO Audits</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Ship Manager Audits</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FSMRSPL%20%2D%20Audit%2FSMPL%20Group%20Audit&p=true&ga=1" 

target="_blank"><b>SMPL Audits</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FSMRSPL%20%2D%20Audit%2FSMPL%20Group%20Audit&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FMARFLET&p=true&ga=1" 

target="_blank"><b> MARFLET</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FMARFLET&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnPTcCGyqVRCjWgQtuhYpEoBrtjpRRublrt99JdxJlM6BQ" 

target="_blank"><b>MOLTA</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EnPTcCGyqVRCjWgQtuhYpEoBrtjpRRublrt99JdxJlM6BQ" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					
					
				</table>
				<?php } ?>
			</td>
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms'){ ?><table width="100%" border="1" id="customers">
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
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FSMRSPL%20%2D%20Audit%2FSMRSPL%20Audit&p=true&ga=1" 

target="_blank"><b> SMRSPL - Audit</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FSMRSPL%20%2D%20Audit%2FSMRSPL%20Audit&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Vendor Audits</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FVendor%20Audit&p=true&ga=1" 

target="_blank"><b> Vendor Audtit</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FVendor%20Audit&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Feedbacks</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FFeedback&p=true&ga=1" 

target="_blank"><b> Feedbacks</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FFeedback&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Operations Results</b></td>
					</tr>
					<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FManagement%20Review&p=true&ga=1" 

target="_blank"><b>Management Review</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FManagement%20Review&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FKPI&p=true&ga=1" 

target="_blank"><b>KPI</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FKPI&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Training matrix and compliance</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FTraining%20Matrix&p=true&ga=1" 

target="_blank"><b>Training matrix</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FTraining%20Matrix&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FTraining%20Complaince&p=true&ga=1" 

target="_blank"><b>Training Complaince</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FTraining%20Complaince&p=true&ga=1" 
			              target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FActive%20vessels&p=true&ga=1"

target="_blank"><b>Active Vessels</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FActive%20vessels&p=true&ga=1" 
target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FNew%20Recruitment%20%26%20Promotion&p=true&ga=1" 

target="_blank"><b>New recruitment and  Promotion</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FNew%20Recruitment%20%26%20Promotion&p=true&ga=1" 
 target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EqkMLp4e45hEuEPnrqRh6SsB09rH-N19Syzi7C1-OimP0w?e=lhXJSY" 

target="_blank"><b>Approved Medical and Foreign manning Agency</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EqkMLp4e45hEuEPnrqRh6SsB09rH-N19Syzi7C1-OimP0w?e=lhXJSY" 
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
