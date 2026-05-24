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
   
   bottom:0;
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

serif; font-size:20px; color:red; font-weight:bold; font-style:oblique; text-decoration:underline;"><marquee>Last Updated: Synergy Contact Details(28-12-2022)</marquee></td>
						
					</tr>
<tr>
	<td height="300" align="center" valign="top">
	
		<table width="100%" border="1">
		  <tr>
		  
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms'){ ?><table width="100%" border="1" id="customers">
					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					
					
					<tr>
						<td height="25" align="left"><b>Office Lease Agreement with SMPL.</b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL SMPL LEASE AGREEMENT 01st Feb 2022.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>SMRSPL LEASE AGREEMENT - MUMBAI.</b> </td>
						<td height="25" align="center"><a href="audit/Synergy Maritime LLA 6th.fl. (35225 sq.ft.) 2022 04 20 Final.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>DOC Certificates</b> </td>
						<td height="25" align="center"><a href="audit/DOC Certificates.zip" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>


					<tr>
						<td height="25" colspan="2" align="center"><b>Service Agreements with Vendors</b> 

</td>
						
					</tr>
					<tr>
						<td height="25" align="left"><b>Aloft Hotel</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Aloft Hotel.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Anchor Point</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Anchor Point.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Marine Club</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Delhi Marine Club.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Dr Balaji Medical</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Dr Balaji Medical.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Dr Ved Prakash New Delhi</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Dr Ved Prakash New Delhi.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Element H</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement Element H.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Jalhansa Tours Travel</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Jalhansa Tours Travel .pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Sailors Home Delhi</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Sailors Home Delhi.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Shiny Medical New Delhi</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Shiny Medical New Delhi.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>City Hospital</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Synergy Agreement 

City Hospital.jpg" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Niramaya Hospital</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Niramaya 

Hospital.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Quality Life Care Pvt Ltd</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Quality Life Care 

Pvt Ltd.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Ivy Hospital</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Ivy Hospital.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>HillCrew Medical</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/HillCrew 

Medical.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Hoon Marine</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Hoon Marine.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Shore Clinic </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Shore Clinic .pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Apollo Clinic</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Apollo Clinic.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					
					
					<tr>
						<td height="25" align="left"><b>NIROGYAM SERVICE AGREEMENT</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/NIROGYAM 

SERVICE AGREEMENT.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					
					<tr>
						<td height="25" align="left"><b>KT Ship Ltd</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Agreement signed 

by us.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ATIOS Turkey</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Service Agreement 

Delhi Marine Club.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Aurus Shipmanagement P Ltd</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Aurus 

Shipmanagement P Ltd.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Manaco Sri Lanka </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Manaco Sri Lanka 

10th May 2019.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Marine Unity Ltd Russia</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Marine Unity Ltd 

Russia 3rd April 2019.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Sea Agency JSC</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Sea Agency JSC 

dated 1st April 2019.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Unicorn Shipping Services Bangladesh</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Unicorn Shipping 

Services Bangladesh.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>VINIC Vietnam</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/VINIC 

Vietnam.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Tripartite Manning Agreement with SK Korea</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Power of Attorney(MLC Crew contract).pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Manning Agreement with WWSM, Singapore</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/WWSM crewing sub aganecy Agreement.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>AGA Marine Turkey</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/16 AGA Marine Turkey.zip" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Bright Maritime  Romania</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/14 Bright Maritime  Romania.zip" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Co SHip Turkey</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/13 Co SHip Turkey.zip" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>

					
					
					<tr>
						<td height="25" align="left"><b>Haque Sons, Bangladesh  </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/004   Haque  sons- Manning Agency Agreement- Signed.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Denmax, Ukraine </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/004 Denmax Crewing Agreement Ukraine.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Alpha Navigation, Ukraine </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/04   CREWING_SUB-AGENCY_AGREEMENT_ALPHA NAVIGATION_6Aug_.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Nevzat Turkey</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/04   Nevzat Aydin_Turkey Agreement.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ATIS, Ukraine</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/04   Sub Agency agreement ATIS.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>SCM, Russia </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/04   CREWING_SUB-AGENCY_AGREEMENT_SC MANAGEMENT.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>UNK Sagacious, Sri Lanka   </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/004 UNK Sagacious pvt Limited.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Falcon Marine, Bangladesh   </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/004 CREWING SUB AGENCY AGREEMENT FALCON MARINE.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Lowlands, Latvia  </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/004 LOWLAND INTERNATIONAL.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					
					
					

					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
				</table> <?php } else {?> &nbsp; <?php }?>	</td>
		  
		  
		  	
			<td width="34%">
				<table width="100%" border="0" id="customers">
					
					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					

					<tr>
						<td height="25" align="left"><b>Certificate of Incorporation  of the 

Company</b></td>
						<td height="25" align="center"><a href="audit/COI - Sy. Maritime Recruitment 

Services.pdf" target="_blank"><img src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>RPSL License of the Company </b></td>
						<td height="25" align="center"><a href="audit/RPSL 033.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>RPSL License of the Company (MYANMAR) </b></td>
						<td height="25" align="center"><a href="audit/SMYPL Licence Full Term.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Certificate of Establishment for Branch Offices 

Mumbai </b></td>
						<td height="25" align="center"><a href="audit/Certificate of Establishment Branch 

Office Mumbai.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Certificate of Establishment for Branch Offices 

Delhi</b></td>
						<td height="25" align="center"><a href="audit/Certifiacte of establishmeny Branch 

Office Delhi.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO 9001:2015 Certificate</b></td>
						<td height="25" align="center"><a href="audit/QMS_SYNERGY MARITIME RECRUITMENT SERVICES PRIVATE LIMITED.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MLC certificate</b></td>
						<td height="25" align="center"><a href="audit/SOC_SYNERGY MARITIME RECRUITMENT SERVICES PRIVATE LIMITED.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> 
						 | <a href="audit/MLC_SYNERGY MARITIME RECRUITMENT SERVICES PRIVATE LIMITED.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Declaration MLC 50-02-01</b></td>
						<td height="25" align="center"><a href="audit/Synergy Declaration MLC-50-01-0102-01.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> | <a href="audit/Declaration MLC-50-02-01 dated 03rd June 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
				</td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Communication | Awareness| Review  </b></td>
					</tr>	
					<tr>
						<td height="25" align="left"><b>2020 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2020 1st Qtr Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2020 2nd Qtr Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2020 3rd Qtr Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2020 4th Qtr Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2021 1st Qtr Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/Minutes of Meeting 2nd Quarter Meeting 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr><tr>
						<td height="25" align="left"><b>2021 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/Minutes of Meeting 3rd Quarter Meeting 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2021 4th Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Minutes of Meeting ISO findings dt 28th June 2021</b> </td>
						<td height="25" align="center"><a href="audit/Communication/Minutes of Meeting ISO findings dt 28th June 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2022 01 Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2022 02 Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2022 03 Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2022 04th Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2023 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="audit/Communication/2023 01st Quarter Minutes of Meeting.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Index of Communication 2023</b> </td>
						<td height="25" align="center"><a href="audit/Communication/Index of Communication 2023.xlsx" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>List of Circulars</b> </td>
						<td height="25" align="center"><a href="audit/Communication/to cmt portal list of Circulars.rar" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Crisis Managementand Reaction Group - DG</b> </td>
						<td height="25" align="center"><a href="audit/Communication/Crisis Managementand Reaction Group.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>


					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">MANUALS AND FORMS </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/Copy of M 28 Synergy Contact Details dtd 28 December 2022.pdf" target="_blank">Synergy contact details</a></td>
						<td height="25" align="center"><a href="dms/Copy of M 28 Synergy Contact Details dtd 28 December 2022.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="dms/Policies.zip" target="_blank">Marflet Guidelines and Policies for recruitment</a></td>
						<td height="25" align="center"><a href="dms/Policies.zip" target="_blank"><img 

src="images/what-is-zip.png" width="29" height="36"></a></td>
					</tr>


					<tr>
						<td height="25" align="left"><a href="dms/GTM Manual.pdf" target="_blank">Manual 

GTM</a></td>
						<td height="25" align="center"><a href="dms/GTM Manual.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/FPRM Rev 05 dtd 01st  Oct 22.pdf" 

target="_blank">Manual FPRM</a></td>
						<td height="25" align="center"><a href="dms/FPRM Rev 05 dtd 01st  Oct 22.pdf" 

target="_blank"><img src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/Annexure 3 to FPRM Manning Optimum Manning Scale.xlsx" 

target="_blank">Annexure 3 to FPRM Manning Optimum Manning Scale</a></td>
						<td height="25" align="center"><a href="dms/Annexure 3 to FPRM Manning Optimum Manning Scale.xlsx" 

target="_blank"><img src="images/excel.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/OPQM Rev 05 dtd 25 May 22.pdf" 

target="_blank">Manual OPQM </a></td>
						<td height="25" align="center"><a href="dms/OPQM Rev 05 dtd 25 May 22.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="dms/Shipboard Main Manual Sep 22.pdf" 

target="_blank">Shipboard Main Manual - NSSM</a></td>
						<td height="25" align="center"><a href="dms/Shipboard Main Manual Sep 22.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>


					<tr>
						<td height="25" align="left"><a href="dms/Standard Operating Procedure Sep 22.pdf" 

target="_blank">Standard Operating Procedure - NSSM</a></td>
						<td height="25" align="center"><a href="dms/Standard Operating Procedure Sep 22.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left">Forms FPRM </td>
						<td height="25" align="center"><a href="https://synergycloud-my.sharepoint.com/:f:/g/personal/vijayakumar_r_synergymanning_com/EjVjFRlm7o5Hv9uqOf6s0C4Bk0vwsmh0V3-x5sd9M-5afQ?e=d3t04h"><img 

src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="dms/M 38 LIST OF DOCUMENTS OF EXTERNAL ORIGIN.pdf" target="_blank">LIST OF DOCUMENTS OF EXTERNAL ORIGIN </a></td>
						<td height="25" align="center"><a href="dms/M 38 LIST OF DOCUMENTS OF EXTERNAL ORIGIN.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/M 36 List of Documents.pdf" target="_blank">LIST OF DOCUMENTS </a></td>
						<td height="25" align="center"><a href="dms/M 36 List of Documents.pdf" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>List of Approved Medical Examiners </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/List of Medical Examiners approved by SMRSPL.xlsx" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>
					</tr>				
					<tr>
						<td height="25" align="left"><b>List of Sub Manning Agency </b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/Copy of Sub Manning Agency.xlsx" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>
					</tr>	
					<tr>
						<td height="25" align="left"><a href="dms/OF-MA-013 Training Matrix for Ship Staff-Working.xlsx">Training Matrix for Ship Staff</a></td>
						<td height="25" align="center"><a href="dms/OF-MA-013 Training Matrix for Ship Staff-Working.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="dms/OF-MA-013 Training Matrix for Ship Staff-Working WEF 16 Jan 2023.pdf">Training Matrix for Ship Staff (WEF 16 Jan 2023)</a></td>
						<td height="25" align="center"><a href="dms/OF-MA-013 Training Matrix for Ship Staff-Working WEF 16 Jan 2023.pdf"><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/SIRE Vessel Inspection Questionnaire -VIQ 7.pdf" 

target="_blank">SIRE Vessel Inspection Questionnaire </a></td>
						<td height="25" align="center"><a href="dms/SIRE Vessel Inspection Questionnaire -VIQ 7.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/01. ISO 9001 2015-ENG.pdf" 

target="_blank">ISO 9001 2015</a></td>
						<td height="25" align="center"><a href="dms/01. ISO 9001 2015-ENG.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/TMSA 3 Book.pdf" 

target="_blank">TMSA 3 </a></td>
						<td height="25" align="center"><a href="dms/TMSA 3 Book.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/AD 07 Rev 1 !5 Dec 2022.docx" 

target="_blank">AD-07 Deviation from procedures </a></td>
						<td height="25" align="center"><a href="dms/AD 07 Rev 1 !5 Dec 2022.docx" 

target="_blank"><img src="images/Word.png"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left">Template - Manning Letters</td>
						<td height="25" align="center"><a  target="_blank" href="https://synergycloud-my.sharepoint.com/:f:/g/personal/vijayakumar_r_synergymanning_com/EmxW6f9WQ3xCtLu2REb7AnwBbB04UF_6HeuyJJtDubbbPA?e=2Acru5"><img 

src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left">ISMS CRM Manual</td>
						<td height="25" align="center"><a  target="_blank" href="dms/ISMS_CRM_Manual_2023.pdf"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>GSSM</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="GSSM/GTM Manual-23 Apr 2023.pdf" 

target="_blank">GTM Manual-23 Apr 2023</a></td>
						<td height="25" align="center"><a href="GSSM/GTM Manual-23 Apr 2023.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="GSSM/GTM Appendix 6 GSSM Manning KPI.xlsx">GTM Appendix 6 GSSM Manning KPI</a></td>
						<td height="25" align="center"><a href="GSSM/GTM Appendix 6 GSSM Manning KPI.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>





					<tr>
						<td colspan="2" align="center"><b>MOLTA</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/TMSA Element 3 - 3.1.1.pdf" 

target="_blank">TMSA 3 </a></td>
						<td height="25" align="center"><a href="audit/TMSA Element 3 - 3.1.1.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Vol 4 Annex XVI Training Matrix.pdf" 

target="_blank">Vol 4 Annex XVI Training Matrix</a></td>
						<td height="25" align="center"><a href="audit/Vol 4 Annex XVI Training Matrix.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Ratings promotion SMS Extract.pdf" 

target="_blank">Ratings promotion SMS Extract</a></td>
						<td height="25" align="center"><a href="audit/Ratings promotion SMS Extract.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Marlins online Test for English Language.pdf" 

target="_blank">Marlins online Test for English Language</a></td>
						<td height="25" align="center"><a href="audit/Marlins online Test for English Language.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/MMC - FSD 002A to 002D-2022.pdf" 

target="_blank">MMC - FSD 002A to 002D-2022</a></td>
						<td height="25" align="center"><a href="audit/MMC - FSD 002A to 002D-2022.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/TNKM&T 22001 Tanker Standard Training Matrix 2022.pdf" 

target="_blank">TNKM&T 22001 Tanker Standard Training Matrix 2022</a></td>
						<td height="25" align="center"><a href="audit/TNKM&T 22001 Tanker Standard Training Matrix 2022.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Tanker Standard Training Matrix 2022.pdf" 

target="_blank">Tanker Standard Training Matrix 2022</a></td>
						<td height="25" align="center"><a href="audit/Tanker Standard Training Matrix 2022.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left">MOLTA Forms </td>
						<td height="25" align="center"><a href="https://synergycloud-my.sharepoint.com/:f:/g/personal/vijayakumar_r_synergymanning_com/EjjAeDbhVvBDtRPx2yZa8PABwFUoEHW87_mRP5CqvLScNA?e=0Ggde8"><img 

src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
				
					<tr>
						<td colspan="2" align="center"><b>Command Orientation Programme </b></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>Master</b></td>
						<td height="25" align="center"><a href="audit/Command Orientation/PF-04A Master Command Orientation Programme.docx" ><img src="images/word.png"  width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Chief Engineer</b></td>
						<td height="25" align="center"><a href="audit/Command Orientation/PF-04B Chief Engineer Orientation Programme.docx" ><img src="images/word.png"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Chief Officer</b></td>
						<td height="25" align="center"><a href="audit/Command Orientation/PF-04C Chief Officer Orientation Programme.docx" ><img src="images/word.png"  width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Second Engineer</b></td>
						<td height="25" align="center"><a href="audit/Command Orientation/PF-04D Second Engg Orientation Programme.docx"> <img src="images/word.png"  width="29" height="36" /></a></td>
					</tr>



					<tr>
						<td colspan="2" align="center"><b>CREW WELFARE</b></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Insurance</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Officers</b></td>
						<td height="25" align="center"><a href="dms/Insurance Manual - OFFICERS- Synergy Marine 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Ratings</b></td>
						<td height="25" align="center"><a href="dms/Insurance Manual - RATINGS - Synergy Marine 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>

					
					<tr>
						<td colspan="2" align="center"><b>Management Instruction</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Covid/Managers Instructions(023-22)- COVID HANDBOOK AND OUTBREAK MANAGEMENT PLAN.pdf" target="_blank">MI - (023-22)</a></td>
						<td height="25" align="center"><a href="audit/Covid/Managers Instructions(023-22)- COVID HANDBOOK AND OUTBREAK MANAGEMENT PLAN.pdf" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a>
 | <a href="audit/Covid/Appendices  [MI 23-2022].zip" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="audit/Covid/COVID-19 HANDBOOK AND OUTBREAK MANAGEMENT PLAN -Rev 6.pdf" target="_blank" >COVID-19 HANDBOOK AND OUTBREAK MANAGEMENT PLAN</a></td>
						<td height="25" align="center"><a href="audit/Covid/COVID-19 HANDBOOK AND OUTBREAK MANAGEMENT PLAN -Rev 6.pdf" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="audit/Covid/Managers Instruction(024-22) - COVID-19 CREW CHANGE GUIDELINES amid COVID-19.pdf" target="_blank">Managers Instructions (024-22)- COVID Handbook and Outbreak Management</a></td>
						<td height="25" align="center"><a href="audit/Covid/Managers Instruction(024-22) - COVID-19 CREW CHANGE GUIDELINES amid COVID-19.pdf" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a> | <a href="audit/Covid/Appendices [MI 24-22] Covid19 Crew Change Guidelines amid COVID-19.zip" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					<tr>
						<td height="25" align="left"><a href="audit/Covid/Manager Instruction 043-22 Covid 19 Crew Change Guidelines.pdf" target="_blank">Managers Instructions (043-22)- COVID Handbook and Outbreak Management</a></td>
						<td height="25" align="center"><a href="audit/Covid/Manager Instruction 043-22 Covid 19 Crew Change Guidelines.pdf" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a> | <a href="audit/Covid/Appendices [MI 43-22] Covid19 Crew Change Guidelines.rar" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Debriefing Process</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/debrief/Debrief form M20.xlsx">Debrief form M20</a></td>
						<td height="25" align="center"><a href="dms/debrief/Debrief form M20.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/debrief/MI 10 -2023 ( Debrief & NCS Process Responsibilities).pdf" target="_blank" >MI 10 -2023 ( Debrief & NCS Process Responsibilities)</a></td>
						<td height="25" align="center"><a href="dms/debrief/MI 10 -2023 ( Debrief & NCS Process Responsibilities).pdf" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/debrief/NCS process flow chart.pdf" target="_blank" >NCS process flow chart</a></td>
						<td height="25" align="center"><a href="dms/debrief/NCS process flow chart.pdf" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>

					<tr>
						<td colspan="2" align="center"><b>Vessel wise CBA </b></td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="left"><b><a 

href="https://competency.synergymarinegroup.com/fleetmgnt.php" target="_blank">CBA Link</a></b> </td>
						
					</tr>

					<tr>
						<td colspan="2" align="center"><b>Wages Chart as per CBA</b></td>
					</tr>
					<tr>
						<td height="25"  align="left"><b><a 

href="https://synergycloud-my.sharepoint.com/:x:/g/personal/vijayakumar_r_synergymanning_com/EebI7PCqoeVDmV2URs8DVesBg73u0ceiOpSIlss6d4Z2Tg?e=8vbfmm" target="_blank">Officers</a></b> </td>
<td height="25"  align="left"><b><a 

href="https://synergycloud-my.sharepoint.com/:x:/g/personal/vijayakumar_r_synergymanning_com/EVJphyGuM2RMrjV1ciFpE88BB-r_YvhmWYamHp-V6uNguw?e=ADAwQW" target="_blank">Ratings</a></b> </td>
						
					</tr>
					
					
					<tr>
						<td colspan="2" align="center"><b>Take over planner | List of Vessels</b></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="dms/Takeover/All Manning Vessels.xls">All Manning Vessels</a></td>
						<td height="25" align="center"><a href="dms/Takeover/All Manning Vessels.xls"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/Takeover/Take over planner May 2023.xlsx">Takeover</a></td>
						<td height="25" align="center"><a href="dms/Takeover/Take over planner May 2023.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					
					
					
					
					<tr>
						<td colspan="2" align="center"><b>New and Promotion List</b></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="dms/New Recruited Jan to July 2023.xlsx">Jan - Jul 2023 - New</a></td>
						<td height="25" align="center"><a href="dms/New Recruited Jan to July 2023.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a href="dms/Promotion  Jan to July 2023.xlsx">Jan - Jul 2023 - Promotion</a></td>
						<td height="25" align="center"><a href="dms/Promotion  Jan to July 2023.xlsx"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					
					
				</table>
			</td>
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms'){ ?><table width="100%" border="1" id="customers">
					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Annual RPS Inspection Report</b> 

</td>
					</tr>

					<tr>
						<td height="25" align="left"><b>First Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="audit/01st Anuual RPS Inspection RPT 14th 

Oct 2015.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Second Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="audit/2nd Anuual RPS Inspection RPT 3rd 

May 2016.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Third Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="audit/3rd Annual RPS Inspection RPT 5th 

May 2017.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Fourth Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="audit/4th Annaul RPS Inspection RPT 17 May 

2018.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Fifth Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="audit/5th RPS Renewal Inspection Rpt 03 

June 2019.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>First Annual RPS Inspection Report - 2020</b></td>
						<td height="25" align="center"><a href="audit/1st Annaul RPS Inspection Rpt 28th Sep 

2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Second Annual Inspection Report 2021 </b></td>
						<td height="25" align="center"><a href="audit/ins rpt 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Third Annual Inspection Report 2022 </b></td>
						<td height="25" align="center"><a href="audit/3rd Annual RPS Inspection.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>Change of Address RPS Inspection </b></td>
						<td height="25" align="center"><a href="audit/RPS Inspection Report dtd 22 June 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" colspan="2" align="center"><b>Management Review </b></td>
						
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H2 2018</b> </td>
						<td height="25" align="center"><a href="audit/Management Review Report H2 

2018.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H1 2019</b> </td>
						<td height="25" align="center"><a href="audit/Management Review 2019 H 1.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H1 2020</b> </td>
						<td height="25" align="center"><a href="audit/Review of Crewing operations details H 

I 2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2020 </b> </td>
						<td height="25" align="center"><a href="audit/Management Review H2 2020.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2020 for SMSL 

Singapore</b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL Manning Performance Review 

of Crewing operations details - 2020 SMSL.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2021 </b> </td>
						<td height="25" align="center"><a href="audit/Management Review H2 2021.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2022 </b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL MR 2022 H2.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					

					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2020</b> </td>
						<td height="25" align="center"><a href="audit/Manning KPI 2020.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2021</b> </td>
						<td height="25" align="center"><a href="audit/KPI Q1 Q2 Q3 and Q4 of 2021.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2022</b> </td>
						<td height="25" align="center"><a href="audit/Copy of Manning KPI 2022.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1 2023</b> </td>
						<td height="25" align="center"><a href="audit/Copy of Manning KPI 2023.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MOLTA KPI Q1,Q2 & Q3 2022</b> </td>
						<td height="25" align="center"><a href="audit/2022 Q1 Q2 and Q3 MOLTS KPI.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Audits</b></td>
					</tr>	
					<tr>
						<td height="25" align="left"><b>ISO Audit 2018</b> </td>
						<td height="25" align="center"><a href="audit/2018 ISO.zip" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2019</b> </td>
						<td height="25" align="center"><a href="audit/2019 ISO.zip" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2020</b> </td>
						<td height="25" align="center"><a href="audit/2020 ISO.zip" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Renewal Audit 2021</b> </td>
						<td height="25" align="center"><a href="audit/Synergy Maritime Recruit_20210622163244.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/Form QA-050-080-09(R0) Provisional Audit Report.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a> | <a href="audit/OFI_opportunities for improvements(2022) - Copy.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Deviation from Procedure - ISO Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/DocScanner 2 Jun 2022 09-58.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>2016 MOL SYN TRG Audit Report</b> </td>
						<td height="25" align="center"><a href="audit/2016 MOL SYN TRG Audit Report.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>2018 MOL SYN TRAINING CENTRE AUDIT</b> </td>
						<td height="25" align="center"><a href="audit/2018 MOL SYN TRAINING CENTRE AUDIT.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>2019 MOL SYN TRG Audit Report</b> </td>
						<td height="25" align="center"><a href="audit/2019 MOL SYN TRG Audit Report.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MOL TRG CENTER AUDIT 2020</b> </td>
						<td height="25" align="center"><a href="audit/2020 MOL TRG CENTER AUDIT.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					
					
					
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2019</b> </td>
						<td height="25" align="center"><a href="audit/SMPL.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi office audit</b> </td>
						<td height="25" align="center"><a href="audit/DELHI.pdf" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2020</b> </td>
						<td height="25" align="center"><a href="audit/OF-MA-023 - Internal Audit Report - 

Chennai 24 Mar 2020 with closure dtls.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2020</b> </td>
						<td height="25" align="center"><a href="audit/OF-MA-023 - Internal Audit Report - Mumbai 10 Mar 20.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2020</b> </td>
						<td height="25" align="center"><a href="audit/OF-MA-023 - Internal Audit Report - 

Delhi 20 Mar 2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2020</b> </td>
			<td height="25" align="center"><a href="audit/OF-MA-023- IA Report.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a> | <a href="audit/Closures.zip" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2020</b> </td>
						<td height="25" align="center"><a href="audit/Audit Schedule 2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2021</b> </td>
						<td height="25" align="center"><a href="audit/DELHI OFFICE AUDIT 16TH FEB 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2021</b> </td>
						<td height="25" align="center"><a href="audit/Mumbai ofice Audit 19th FEB 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2021</b> </td>
						<td height="25" align="center"><a href="audit/SMPL Audit 2021.zip" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/DOC Audit 2022.zip" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/Audit Report_new.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/SKM_C36822030311340.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/chennai audit 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2023</b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL-Mumbai.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2023</b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL-Delhi.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2023</b> </td>
						<td height="25" align="center"><a href="audit/SMRSPL-Chennai.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>MOL Training Center Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/MOL TRG CNTR Audit Report 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2021</b> </td>
						<td height="25" align="center"><a href="audit/Audit Schedule 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2022</b> </td>
						<td height="25" align="center"><a href="audit/Audit Schedule 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2023</b> </td>
						<td height="25" align="center"><a href="audit/Audit Schedule 2023.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SHINY MEDICAL CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/SHINY MEDICAL CENTRE 15th Nov 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>VED PRAKASH KOHLI Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/VED PRAKASH KOHLI 15th Nov 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					
					<tr>
						<td height="25" align="left"><b>Herculas Safety Product Pvt Ltd  Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/2021 Herculas Safety Product Pvt Ltd Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>MOL TRAINING CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/MOL TRG Centre Audit Report 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr><tr>
						<td height="25" align="left"><b>BALAJI MEDICAL CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/2021 Balaji Med Centre Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Anchor Point Hospitality Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/2021 Anchor Point Hospitality Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Benzy travels Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/Benzy travels Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Globus Medicare  Audit-2021</b> </td>
						<td height="25" align="center"><a href="audit/Globus Medicare  Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Jalhansa Audit 2021 </b> </td>
						<td height="25" align="center"><a href="audit/2021 Jalhansa Audit Report.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Element H Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/Service Agreements/ELEMENT H - Psychological Support Services.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>SHINY MEDICAL CENTRE Audit-2022</b> </td>
						<td height="25" align="center"><a href="audit/Shiny Medical center (1).pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>ELIXIR HEALTH CARE Audit-2022</b> </td>
						<td height="25" align="center"><a href="audit/ELIXIR HEALTH CARE.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Benzy travels Audit-2022</b> </td>
						<td height="25" align="center"><a href="audit/2022 Benze Audit Report of travel service provider.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Globus Medicare  Audit-2022</b> </td>
						<td height="25" align="center"><a href="audit/Audit Report Globus 13 Dec 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Herculas Safety Product Pvt Ltd  Audit-2023</b> </td>
						<td height="25" align="center"><a href="audit/2023 Herculas Safety Product Pvt Ltd Audit.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>QA 003 and FSD 006</b> </td>
						<td height="25" align="center"><a href="audit/QA 003 and FSD 006 - All Closed.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>OFIs ISO Annual Audit 2022</b> </td>
						<td height="25" align="center"><a href="audit/OFIs ISO Annual Audit 2022.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>



					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					


					
					
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Stakeholder's feedback</b></td>
					</tr>	
					
					<tr>
						<td height="25" align="left"><b>Evaluation of Service providers </b> </td>
						<td height="25" align="center"><a href="audit/M22A -Feedback.zip" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Evaluation of Foreign Manpower supplier 2021 </b> </td>
						<td height="25" align="center"><a href="audit/List of Foreign Manning Agencies and Random Evaluation Sheet 2021.pdf" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>

					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H1 2020</b> </td>
						<td height="25" align="center"><a href="audit/Appendix 10 - Seafarers Feedback June 

2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H2 2020</b> </td>
						<td height="25" align="center"><a href="audit/Appendix 10 - Seafarers Feedback Dec 2020.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H1 2021</b> </td>
						<td height="25" align="center"><a href="audit/Appendix 10 - Seafarers Feedback June 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H2 2021</b> </td>
						<td height="25" align="center"><a href="audit/Appendix 10 - Seafarers Feedback H2 2021.pdf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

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

	<div id="footer" align="center" style="margin-top:2%">&#169; 2023 Synergy Group. All rights reserved.</div>

</body>
</html>
