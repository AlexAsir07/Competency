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
		  
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms' || $_SESSION["user"]=='qmshead'){ ?><table width="100%" border="1" id="customers">
					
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
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR5KxzItkVMrym-ZYOmU3YBsjSuNudOcbIG8mKB1C9VOA?e=vuPj5n" 

target="_blank"><b>RPS License of Inhouse Crewing Offices</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/ErR5KxzItkVMrym-ZYOmU3YBsjSuNudOcbIG8mKB1C9VOA?e=vuPj5n" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit%2FISO%20Certificates%202024%2FISO%20Certificate&p=true&ga=1" 

target="_blank"><b>ISO Certificate</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FInternal%20%26%20External%20Audit%20%2D%20Level%201%20Access%2FIndia%2FISO%20Audit%2FISO%20Certificates%202024%2FISO%20Certificate&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eh8KkZmZwdpIjqGCuyEPoVgBgiwkDhL_2G5OBHmfEYyIag?e=lQQuwA" 

target="_blank"><b>DOC of inhouse ISM Managers</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Eh8KkZmZwdpIjqGCuyEPoVgBgiwkDhL_2G5OBHmfEYyIag?e=lQQuwA" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoxnxiD3RpZBqPia7rp08mgBHzyTf2TgUaOwUbDZasMUjw?e=BlalNH" 

target="_blank"><b>Manning Tripartite Agreements</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EoxnxiD3RpZBqPia7rp08mgBHzyTf2TgUaOwUbDZasMUjw?e=BlalNH" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EsOS0Iv5nORAmVb2qAFckiUB7DW4r_icMwyQU29Gqb7v-Q?e=7TOnFJ" 

target="_blank"><b>Lease Agreements of Crewing offices SMRSPL</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EsOS0Iv5nORAmVb2qAFckiUB7DW4r_icMwyQU29Gqb7v-Q?e=7TOnFJ" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FCompany%20Approved%20Medical%20Examiners&p=true&ga=1" 

target="_blank"><b>Company Approved Medical Examiners</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/sites/QMS_MANNING/Shared%20Documents/Forms/AllItems.aspx?id=%2Fsites%2FQMS%5FMANNING%2FShared%20Documents%2FQMS%2FCompliance%20and%20Regulatory%20Information%2FCompany%20Approved%20Medical%20Examiners&p=true&ga=1" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvZsm3ZFqWNMgDJ50-NNvV8BpY7IvqbSeKa_fAUnpKzfOw?e=fPceRh" 

target="_blank"><b>Foreign Sub Manning Agencies</b></a> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvZsm3ZFqWNMgDJ50-NNvV8BpY7IvqbSeKa_fAUnpKzfOw?e=fPceRh" 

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
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					

					<tr>
						<td height="25" align="left"><b>Certificate of Incorporation  of the 

Company</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZsC1U7intZAtdUQaY4uAqEBwjjcI469K9BEgOwjc9Z8FQ?e=kc1dHg" target="_blank"><img src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>RPSL License of the Company </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYmdXncztU9EhxT6gQZP7joB7vvrkf99aRtWtY85eLKihQ?e=AGiI75"
 target="_blank"><img 

" src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>RPSL License of the Company (MYANMAR) </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcZHz3NnE6VMhFq6YQ2EnRoB2_OKPFRKrS_la_0ccWYurQ?e=lrI161" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Certificate of Establishment for Branch Offices 

Mumbai </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Edo9VoKhLllEiVoaceMrjJEByy9KpumUZ70LJQL2AcCHDQ?e=qEc739" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Certificate of Establishment for Branch Offices 

Delhi</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ee7vWOSpTvxIq5B1-XbtlggB2nj9pKS1sQLKrqggdvhQ5A?e=L2eANQ" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO 9001:2015 Certificate</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EV9V3n3kFyNFqFyZSLVtHu0BIFYAzRu_avUK1ifThLpVGg?e=IpQANF" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Declaration MLC 50-02-01</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ET5zzH0hJtZBsWBBzQHVQokBPMgx9mA0Zr5ffhogioJz0Q?e=sqx3cp" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> 
						 | <a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESonHWQNTtpJrZA3DsJh22EB5pxvIDKL228rHXztwKwsyQ?e=nwHzwV" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MLC certificate</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUYAx0s--kVNrFu-6d3dbnsBJcHjGgBW_oUPBLcqf0yyaQ?e=AQqw9c" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> | <a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EVZ6VL42YBNMkmfAYLXxGBQBx0M5BzRPOoAvJWD2IKjfoA?e=WKDdJ8" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
				</td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Communication | Awareness| Review  </b></td>
					</tr>	
					<tr>
						<td height="25" align="left"><b>2020 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYCKij5l6Z1KmbvZVEbuK4gBZM0WZtFT2sSoIvuyKlbXkw?e=ukpRWV" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ETUqy7AL4RVFqsukK_Rg8ckB7m7m8B7k7ugYjiiLxjhVRw?e=KDGE1l" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ETWvU2qs72FFmSlnx68tJ_4BCNwvoo6rOdFjkAXU5bOKZA?e=JFOwGu" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2020 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EX1eD78yBxZNgfLbXDxPUrwBEcCfLB9HUjVd4A9UVBSM1Q?e=yFm4O8" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERrtwSA2wVpBq5P8_BjIidUBH3hXfBof2S4r5ap4g-gLYA?e=b4fhhF" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EVi8ShKo20tOhmD4eVPfGPcB9h8oR6b5E8EVoG-2RJOE3w?e=tL4REx" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr><tr>
						<td height="25" align="left"><b>2021 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaBFhJurdgBAtCrFKqHNvL8B5JVqIiIe7JxfL4mAFQRTCg?e=vvAKaW" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2021 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdwJ1q2jwKpDvElXsZPun_gBIisNMuj3oOEkV2TBuL0V0g?e=ePXMsg" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Minutes of Meeting ISO findings dt 28th June 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQELFsn3hfRFlYv3YhYBKXwBDeByqSKyByGFFseqoLZkEQ?e=wXxWm0" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaxDR_Z0tilMhaywBtLB_G4B4XK9DgHDlNfc4CBXuwYuyA?e=93UI6D" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EXlBWiuFfc9Atgu70EzdnxEB97v9xAz63jLHSAhl5rynvQ?e=faf04a" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERLeC3FqKexGo4a95l1pvakBrucuxDfm0Y9_eQwGkHScVQ?e=AuP5cW" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2022 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQQpvU5QDyBJvMHqtIMmBMcBjLS0MIVRMwPwtRQOBTI9Aw?e=1KHa5h" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2023 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESmCTVpNDFRGsq-0Vziz06IBnznZWovGooznjXBEvn0U1A?e=1B6ctL" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2023 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESD5geTxt8FLr9ur9odvrwoByu7kIt8liU7gNwwc_fS0AQ?e=bDwCcd" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2023 3rd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaDzNK0WuxNBrCfE9QjxPnYBNuaMz5DZ108LO9hlf_07jw?e=COXAK1" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2023 4th Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EekmE5BZIZVLhstuCGhRq40Bhcww66aBkJutOPg9PmXrug?e=D1ND83" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2024 1st Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfMhe5QJbDVFnGLMK-KUR44BjmNOxKoeNicl-kxkHNN9-Q?e=k31wab" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>2024 2nd Qtr Minutes of Meeting</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESYgTibpw8BMmAjpDCU8-rwBINt82SbU5-Pxkeq4lksQig?e=ro3jnM" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					



					<tr>
						<td height="25" align="left"><b>Index of Communication 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EeXs1nBB5QJEmyFEDRWemNwBVtMgyyrezPN2fB-Hdsv3-w?e=H6fgzS" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>List of Circulars</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EU9RuVpq6p1Eo1oP_Lz3Jk8BYjG1nwRfpnbTCch2uMshNQ?e=Dk90Ns" target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Crisis Managementand Reaction Group - DG</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZB7op9cnKhIrlhxBA00swwBBhdBz4O2PsyIIKMAfpRHSQ?e=p4rJzS" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>


					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">MANUALS AND FORMS </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfLchhDZYSxKmvrXWSB9sRUBTb2WrAg2vrSYgDtVVfsvdw?e=enSGjT" target="_blank">Synergy contact details</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfLchhDZYSxKmvrXWSB9sRUBTb2WrAg2vrSYgDtVVfsvdw?e=enSGjT" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Et4OH_1xLnxMrnQT6EiEgvcB1sXusUZ20LZpQXIwt7MtzA?e=xsQHei" target="_blank">Crewcoordinators details</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Et4OH_1xLnxMrnQT6EiEgvcB1sXusUZ20LZpQXIwt7MtzA?e=xsQHei" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EcnhkgUcZupJtdn188RIVhgBVaDbsIMpcRifD54kx23cxA?e=YfOgAn" target="_blank">Marflet Guidelines and Policies for recruitment</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EcnhkgUcZupJtdn188RIVhgBVaDbsIMpcRifD54kx23cxA?e=YfOgAn" target="_blank"><img 

src="images/what-is-zip.png" width="29" height="36"></a></td>
					</tr>


					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQ1VrKyTG7ZPndhGlQFMRmQBQVyjckBF1GJzE8sj9cfqWg?e=LNYHob" target="_blank">Manual 

GTM</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQ1VrKyTG7ZPndhGlQFMRmQBQVyjckBF1GJzE8sj9cfqWg?e=LNYHob" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ETnRBAEE_FZHpVgF_LOq8A4BxyoqT24IfU1fIg97WEA90Q?e=C721eC" 

target="_blank">Manual FPRM</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ETnRBAEE_FZHpVgF_LOq8A4BxyoqT24IfU1fIg97WEA90Q?e=C721eC" 

target="_blank"><img src="images/pdf.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ETYensKFGdFOuh6-fCjHn94BcZwI6gk6dC2YwgkMO14JvQ?e=1JcWWd" 

target="_blank">Annexure 3 to FPRM Manning Optimum Manning Scale</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ETYensKFGdFOuh6-fCjHn94BcZwI6gk6dC2YwgkMO14JvQ?e=1JcWWd" 

target="_blank"><img src="images/excel.jpg" width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERSSRcfrmT9Ci2D0f00iUAMBrzna6jTnmyiCQjrHWswpVQ?e=WtV8yO" 

target="_blank">Manual OPQM </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERSSRcfrmT9Ci2D0f00iUAMBrzna6jTnmyiCQjrHWswpVQ?e=WtV8yO" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWe5SZRX1GZDtrxpghbrh_cBjVGL3f7rCg0mMNDbNxI8VQ?e=7F8OmC" 

target="_blank">Shipboard Main Manual - NSSM</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWe5SZRX1GZDtrxpghbrh_cBjVGL3f7rCg0mMNDbNxI8VQ?e=7F8OmC" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>


					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaMjn7jOBTZDgAA6ndvEp-UBjtKsZJEcduS-8qXPpWqNiA?e=uya4sF" 

target="_blank">Standard Operating Procedure - NSSM</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaMjn7jOBTZDgAA6ndvEp-UBjtKsZJEcduS-8qXPpWqNiA?e=uya4sF" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left">Forms FPRM </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EvVrcGZ2rRFCh43PmICK0F4BJSyOC5OyDQiEUDfjlGcyNQ?e=Z8xUAo" target="_blank"><img 

src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcdY-xje0OBPiliqqeATzIgBT4iucRhrWZDF7NMKWei6cA?e=o1Hw1O" target="_blank">LIST OF DOCUMENTS </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcdY-xje0OBPiliqqeATzIgBT4iucRhrWZDF7NMKWei6cA?e=o1Hw1O" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfE6w9-D4YRPu-N6wi-g604BQncvWH_Ped7HXJg1-seHKQ?e=2YWw9y" target="_blank">LIST OF DOCUMENTS OF EXTERNAL ORIGIN  </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfE6w9-D4YRPu-N6wi-g604BQncvWH_Ped7HXJg1-seHKQ?e=2YWw9y" target="_blank"><img 

src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>List of Approved Medical Examiners </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ER40_nEXHDdJk1OomxxYIPMBX8uih5u3UAu-yCRFp7vp0A?e=mcV6eX" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>
					</tr>				
					<tr>
						<td height="25" align="left"><b>List of Sub Manning Agency </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EXCassMNaPNAhIhhJK1o2isB9IZMZ-P9wkcM1Lpik3D7FA?e=m74eHO" target="_blank"><img src="images/excel.jpg"  width="29" height="36"></a></td>
					</tr>	
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EY3cbyKta2RGrxpJvKM0U_4B01gSBNGzgUB1VQ1HCF-TbQ?e=KH9t2a" target="_blank">Training Matrix for Ship Staff</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EY3cbyKta2RGrxpJvKM0U_4B01gSBNGzgUB1VQ1HCF-TbQ?e=KH9t2a" target="_blank" ><img src="images/excel.jpg" width="29" height="36" ></a></td>
					</tr>
					
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUZjq5goQCxOnt8MSMPbxHoBqwKr5ph9yClQhJsDZvG1YA?e=ijy2hA" 

target="_blank">SIRE Vessel Inspection Questionnaire </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUZjq5goQCxOnt8MSMPbxHoBqwKr5ph9yClQhJsDZvG1YA?e=ijy2hA" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EelbtP-W1tFLqYM_VMFf9j4BgA63jOk8ajCzy3AoYajWfQ?e=SKeLpx" 

target="_blank">ISO 9001 2015</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EelbtP-W1tFLqYM_VMFf9j4BgA63jOk8ajCzy3AoYajWfQ?e=SKeLpx" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWdAdWoQvw9DgfzVEHJVlUgBFZXBEE5aOuWqajjwGPr9dg?e=6OtIUa" 

target="_blank">TMSA 3 </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWdAdWoQvw9DgfzVEHJVlUgBFZXBEE5aOuWqajjwGPr9dg?e=6OtIUa" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/EX1HL1KhL0VBuJwo2NNfrNAB8-vHu5IZlHqjD6A0NxqPhQ?e=YJOKVK" 

target="_blank">AD-07 Deviation from procedures </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/EX1HL1KhL0VBuJwo2NNfrNAB8-vHu5IZlHqjD6A0NxqPhQ?e=YJOKVK" 

target="_blank"><img src="images/Word.png"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left">Template - Manning Letters</td>
						<td height="25" align="center"><a  target="_blank" href="https://synergycloud-my.sharepoint.com/:f:/g/personal/vijayakumar_r_synergymanning_com/EmxW6f9WQ3xCtLu2REb7AnwBbB04UF_6HeuyJJtDubbbPA?e=2Acru5"><img 

src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left">ISMS CRM Manual</td>
						<td height="25" align="center"><a  target="_blank" href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQ3SrbRIjlxHr0esf4QDwv8B_-gHdYr0yIQEWuyCXFNL6Q?e=QWjs0B"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>GSSM</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZHd1eTUzARPgYpmZxx3hKIBQUlpzPJ75g5R98n5AVFSKw?e=xvE4zW" 

target="_blank">GTM Manual-23 Apr 2023</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZHd1eTUzARPgYpmZxx3hKIBQUlpzPJ75g5R98n5AVFSKw?e=xvE4zW" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EcPsZdD8vHdEm3YKhrMFOIQBqhkBb-Y-daNwtzXSH_KHMA?e=Oak93n">GTM Appendix 6 GSSM Manning KPI</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EcPsZdD8vHdEm3YKhrMFOIQBqhkBb-Y-daNwtzXSH_KHMA?e=Oak93n"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>





					<tr>
						<td colspan="2" align="center"><b>MOLTA</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWdAdWoQvw9DgfzVEHJVlUgBFZXBEE5aOuWqajjwGPr9dg?e=6OtIUa" 

target="_blank">TMSA 3 </a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWdAdWoQvw9DgfzVEHJVlUgBFZXBEE5aOuWqajjwGPr9dg?e=6OtIUa" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQkpk2tRb7FLqoRxANeZTvwBTtZo2ndzekZtcUEnn5uYWw?e=qB7GuT" 

target="_blank">Vol 4 Annex XVI Training Matrix</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQkpk2tRb7FLqoRxANeZTvwBTtZo2ndzekZtcUEnn5uYWw?e=qB7GuT" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYUfK8B-d2ZJoXbJ1A79M-wBo0En3V4p4K5uWFOv1kjQkw?e=KvXT83" 

target="_blank">Ratings promotion SMS Extract</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYUfK8B-d2ZJoXbJ1A79M-wBo0En3V4p4K5uWFOv1kjQkw?e=KvXT83" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ef7NBQyHR2RBhuLCtOdMo-AB6EMUQAHJ_3Z9MgKcw6sGDA?e=79VAY5" 

target="_blank">Marlins online Test for English Language</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ef7NBQyHR2RBhuLCtOdMo-AB6EMUQAHJ_3Z9MgKcw6sGDA?e=79VAY5" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ET4z1_lOxKVMv9nTqIYke0IBGHXnzXCeurrhpxG8HXey0w?e=YJbA4S" 

target="_blank">MMC - FSD 002A to 002D-2022</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ET4z1_lOxKVMv9nTqIYke0IBGHXnzXCeurrhpxG8HXey0w?e=YJbA4S" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ed97qiDoA9BNn2M8Sf6IxI0BrgOOYnZml-1sWjusu6ALOg?e=D2XyMe" 

target="_blank">TNKM&T 22001 Tanker Standard Training Matrix 2022</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ed97qiDoA9BNn2M8Sf6IxI0BrgOOYnZml-1sWjusu6ALOg?e=D2XyMe" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ec3ohojzc5pJlo9l0-PxGisBYpdKhDIcWZ-1MntKEeSLZA?e=tVah9K.pdf" 

target="_blank">Tanker Standard Training Matrix 2022</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ec3ohojzc5pJlo9l0-PxGisBYpdKhDIcWZ-1MntKEeSLZA?e=tVah9K" 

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
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/EdH2LgYMhEtMsUOqZ-Kl4AEBT-dDfxGKN3x4Cuqw36pL7Q?e=BY3HD1" ><img src="images/word.png" width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Chief Engineer</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/EXrVN7yIrmpJid3lWXTLWh4BCwvDDTagDytYV0GFjjwaUg?e=lQpFGf" ><img src="images/word.png"  width="29" height="36" /></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Chief Officer</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/Ecb_Nxi-rN5JnKeYm8FDNp8B6_qpo5zbYt52XDZI3NuOBA?e=48zkAD" ><img src="images/word.png"  width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Second Engineer</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:w:/s/QMS_MANNING/EbiHqhKZM4xBocltXIoAcAQBBa2-uXnDD55dwZkNC500vA?e=Df6dVG"> <img src="images/word.png"  width="29" height="36" /></a></td>
					</tr>



					<tr>
						<td colspan="2" align="center"><b>CREW WELFARE</b></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Insurance</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Officers</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ea9lMPs0HgxHixvnwIE78PABjrvAYG0X2HFu6_pJr10afg?e=FpO30j" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a> 
						</td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Ratings</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EXF55SO8t69LidSZPf5MUIIB0gskVLaT_OXrkGuqC3yofg?e=OHGEem" target="_blank"><img src="images/pdf.jpg"  width="29" height="36" /></a></td>
					</tr>

					
					<tr>
						<td colspan="2" align="center"><b>Management Instruction</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERMHZOcSNNhMtZECP1HQBfIB0_SGYnb8EK9mz7rAV7IGKw?e=20AgdF" target="_blank">MI - (023-22)</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERMHZOcSNNhMtZECP1HQBfIB0_SGYnb8EK9mz7rAV7IGKw?e=20AgdF" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a>
 | <a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/ERA__Xl1eL5HgA7Mgd1OV-MBmx3kn-Qs1Ov8Pe8T_mJKow?e=f7ehUM" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcAPkiXo-opBlCj08Rs8i88BDjbtMIPB0XXrZ7_k8pknIA?e=dwRwER" target="_blank" >COVID-19 HANDBOOK AND OUTBREAK MANAGEMENT PLAN</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcAPkiXo-opBlCj08Rs8i88BDjbtMIPB0XXrZ7_k8pknIA?e=dwRwER" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Edppvcl0uyBJrvo2me3RqK8BsMpQHymDYoc1OfdUYuBr7A?e=er6ini" target="_blank">Managers Instructions (024-22)- COVID Handbook and Outbreak Management</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Edppvcl0uyBJrvo2me3RqK8BsMpQHymDYoc1OfdUYuBr7A?e=er6ini" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a> | <a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EVU2eM_FC9RNlY_bbEV-iJYBllzIvos4_cLhljLslJGtLg?e=2Q7dpQ" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERF4CiHe3KNJm0nkZUP4yc0Bj4_esrpbpElO-lXVdiDTZw?e=HHqF0z" target="_blank">Managers Instructions (043-22)- COVID Handbook and Outbreak Management</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERF4CiHe3KNJm0nkZUP4yc0Bj4_esrpbpElO-lXVdiDTZw?e=HHqF0z" target="_blank"><img src="images/pdf.jpg" width="29" height="36" ></a> | <a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/ETpKtgTyuA1IjDMrDsMJ-CIB9RIrvP9q23o5gG-g8uUXmA?e=3R7a6E" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><b>Debriefing Process</b></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EQDiJLPuf1dDuZa4feWTuNIBZjtHxcvR4UoyhZIHKxtg7Q?e=qraRAG">Debrief form M20</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EQDiJLPuf1dDuZa4feWTuNIBZjtHxcvR4UoyhZIHKxtg7Q?e=qraRAG"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Eew3u3zSq59DsbyWTi9Y-L0B-rE34MQCZG-UAMyZl8Qf-Q?e=apZNa2" target="_blank" >MI 10 -2023 ( Debrief & NCS Process Responsibilities)</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Eew3u3zSq59DsbyWTi9Y-L0B-rE34MQCZG-UAMyZl8Qf-Q?e=apZNa2" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdlrMeIBu8JNpU5xFmwGdMsBMcs9oz4CBbKXGJNNXu-9Og?e=XNm22S" target="_blank" >NCS process flow chart</a></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdlrMeIBu8JNpU5xFmwGdMsBMcs9oz4CBbKXGJNNXu-9Og?e=XNm22S" target="_blank" ><img src="images/pdf.jpg" width="29" height="36" ></a></td>
					</tr>

					<tr>
						<td colspan="2" align="center"><b>Vessel wise CBA </b></td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="left"><b><a 

href="https://synergycloud-my.sharepoint.com/:f:/r/personal/silvia_c_synergymanning_com/Documents/Agreements Uploading 27th May 2022/CBA Copies/CBA 2024?e=5%3ae2ba9b25d3614f4dbf2a6a9893677983&sharingv2=true&fromShare=true&at=9" target="_blank">CBA Link</a></b> </td>
						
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
						<td height="25" align="left"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ETMUzOEJCmZOg377UsdHG40B0-aKlGcvkHrjt9qVGhBOMg?e=j85gB7">All Manning Vessels</a></td>
						<td height="25" align="center"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ETMUzOEJCmZOg377UsdHG40B0-aKlGcvkHrjt9qVGhBOMg?e=j85gB7"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/Ech4Cpoyyn1EpvbyAyuBtgEB8Dbv53Q67_44Xd7YLKLo5A?e=kXNa2y">Takeover</a></td>
						<td height="25" align="center"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/Ech4Cpoyyn1EpvbyAyuBtgEB8Dbv53Q67_44Xd7YLKLo5A?e=kXNa2y"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a target="_blank" href="https://synergycloud-my.sharepoint.com/:x:/g/personal/vijayakumar_r_synergymanning_com/ERX0knItf3FKvI6I-SdF7fkBsN7eB8rZ2_-kV9A07CPt-g?e=AlTrx0">Crew Coordinator list</a></td>
						<td height="25" align="center"><a target="_blank" href="https://synergycloud-my.sharepoint.com/:x:/g/personal/vijayakumar_r_synergymanning_com/ERX0knItf3FKvI6I-SdF7fkBsN7eB8rZ2_-kV9A07CPt-g?e=AlTrx0"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					
					
					
					<tr>
						<td colspan="2" align="center"><b>New and Promotion List</b></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EV22Pr55srhHvWs3vUAa9c4BP12IE44YKWWltdDoBIJJtg?e=CF3G8w">New - 24</a></td>
						<td height="25" align="center"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EV22Pr55srhHvWs3vUAa9c4BP12IE44YKWWltdDoBIJJtg?e=CF3G8w"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EXiWkRqTF9pJlq9dHyIf3SAB9OgATQNvAOTuZyPaoAw4WA?e=b7vtOh">Promotion - 24</a></td>
						<td height="25" align="center"><a target="_blank" href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EXiWkRqTF9pJlq9dHyIf3SAB9OgATQNvAOTuZyPaoAw4WA?e=b7vtOh"><img src="images/excel.jpg" width="29" height="36" ></a></td>

					</tr>
					
					
				</table>
				<?php } ?>
			</td>
			<td width="33%"><?php if($_SESSION["user"]=='master' || $_SESSION["user"]=='qms'){ ?><table width="100%" border="1" id="customers">
					<tr>
						<td width="53%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">File name </td>
						<td width="47%" height="49" align="center" style="font-family:Arial, Helvetica, sans-

serif; font-size:20px; color:#cc3300; font-weight:bold; font-style:oblique; text-decoration:underline;">DOCUMENT</td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Annual RPS Inspection Report</b> </td>
					</tr>

					<tr>
                                               <td height="25" align="left"><b>First Annual RPS Inspection Report</b></td>
                                               <td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYkJRyV82l5Ao1hz-53V18cBybzJgBZz6zounntbCPJMwA?e=0unFwa" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
                                         </tr>

					<tr>
						<td height="25" align="left"><b>Second Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZRSyX_Hjb5JtdEDQ4ydNHMBWiwuZkRu8umvHC87jDhTsg?e=cEcs3g" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Third Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaIwV7XwUUlNpJhWNk-CaXoBALmIcDg_ZYh5IlQgbY2yiw?e=7fCtSk" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Fourth Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWLOJDmlIPFNnYKxOLumBP0BQBJhA71LKo72VHrQruRXUA?e=AUDOYt" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Fifth Annual RPS Inspection Report</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWoNWM0KL5pHoL6B6ERw1GsBbqCSOGwwWca2YsEKjonN7A?e=6n17BX" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>First Annual RPS Inspection Report - 2020</b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdZapWm8EzNMvGn9989-olsB_UXkDcLp7-MBPpw5mSRtaA?e=nyYQ8r" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Second Annual Inspection Report 2021 </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EVvz7cqRBOJMlakflk_-rlYBDJuhXkKOpctE8u1o5OI_Hw?e=HSScaK" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Third Annual Inspection Report 2022 </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWAI81G1-KlDt5_H5MTOHYYBBC_S9BJH8H05AvdzAJbbgQ?e=rzzeyE" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Fourth Annual Inspection Report 2023 </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfxB7K5sPBtEprsQD_I9cugBTMoMZEWZ4htcACVjFJE6qg?e=YdXFY0" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Change of Address RPS Inspection </b></td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZ6kiNGuQLVJvLIdPSsF_m4BiD5GqmHoR6HFYDkvClX-UQ?e=1PZmSj" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" colspan="2" align="center"><b>Management Review </b></td>
						
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H2 2018</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUi7T5DdqUVKnnJTFP9DCY4BY7vVbzp4aMMBsIolyi57lA?e=wzYL4H" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H1 2019</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUDsDlZHSI1EmFphodIoPt0B4NlREj0-rrqenw5Lbyh5YQ?e=25s7rI"
target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review Report H1 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWaJEVovacRKpJoB_Xolh9EBPl-3n7vUHv84lqu9EDNDQA?e=TzgAK6" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2020 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcLJsTRSsmBLkMtLzI7QNfcBM100VRtQDb_CJTf9hBGMVg?e=IaKwhD" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2020 for SMSL 

Singapore</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ech0UZRyNiBBqzjNUlmia2UBb4xdhkgXxN6_8veKY08wXg?e=BGhRiw" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2021 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EVbK2F-P8LRBqJdc77CB9WoB4P-vTaMaUU-Z-EN0NJ8ocg?e=4c2ZTN" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2022 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfwW6z8gmElPratjBdR6EKYBnV4GEQ31tHBXd_MUbCPBzA?e=Zqe0cj" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H1 2023 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQ_P2Oke-GJMl4wAHgIrwxkBct-1tyYUsqPhwm-cCHUtEQ?e=GXdCz6" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Management Review H2 2023 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESwGBqXFwh9AidPqoSdOByEBgV7Q9aHNPBxsz9dcCqIPhQ?e=WRTyOS" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>

					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbW_wFt2XrRHvB3el3f20HkBcVeULWZgrawihBew23BjVQ?e=C0JfIt" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbxTU0PvNC9HqNCZDGO1iwgBk33d29NG1Xhodq5GUPw9pw?e=NHzg29" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUd8CDhg4RxLt5agv8DbrAUBsNzoPHi_ylaLEGyzqnqgDw?e=iWmKTr" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1,Q2,Q3 & Q4 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/ERw0U8tzGB5Gs94Yr4bbfRwBZysdK3hnOl6_ai2w4-U1pA?e=E5Ste9" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>KPI Q1 2024</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EavFz2iuKINNiFILcyfmsyMBciuxDbXBbfgcVoIZDOHv3w?e=vyaAMV" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MOLTA KPI Q1,Q2 & Q3 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EVlwzQJSDERFjYR7CXhaeUABXuipzaSIyww8apZNC_3K9Q?e=C2W99L" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" colspan="2" align="center"><b>Audits</b></td>
					</tr>	
					<tr>
						<td height="25" align="left"><b>ISO Audit 2018</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EUAB9LNdAcZNuqeUzMMTcMMBf-_IXMqKS3koCWirwadctA?e=RsAVYE" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2019</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/ETLSaLaUY7JLrzv6HtbjwGkBK1dol8FTkWD0l8lAhclSXA?e=vWMHWe" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/Edjn2mEEjLREjKGAyqxy5okBKScK1Shi0E37LS3NTMpwCQ?e=npfcCP" target="_blank"><img 

src="images/what-is-zip.png"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Renewal Audit 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ee5UyTZqQUBOjHUFh7mBwyUBvNKBkJWIsK8MdwzvBfKYWg?e=ycCWhb" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EZc6SpCQlBFPsCp9SIT1DgEBZ2v3klaVrR4F1yLkUO-HeQ?e=z9NuHU" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a> | <a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EeyTX-cMFwpOoRKy3kwecS0BPUjJZpsulQPFqblmoAUO4w?e=yFDKyF" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Deviation from Procedure - ISO Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EX4g9LbH60lKsZtipZO9K8IBmGuGs_JSAKOGUWF16tjDKA?e=XY6a4U" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					<tr>
						<td height="25" align="left"><b>2016 MOL SYN TRG Audit Report</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcB9V2L05XNKrmH5vh2vkbIBF28SoHmLvvplXql29JtEiQ?e=zgr44X" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>2018 MOL SYN TRAINING CENTRE AUDIT</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYEblcchqUhNplB25RVWcmUBWhaHxZLxmcA0gbBxuoP-dg?e=RuGDHk" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>2019 MOL SYN TRG Audit Report</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZcdQCLE0wxGhmZiEJWTShIBZ6XCfmCsbXL3HnjzHbDeNw?e=0EFo8C" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>MOL TRG CENTER AUDIT 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESb0Rkty6sdIg5ztve2s71MBi4ek6hIY4hw6ThqlL2l0FA?e=lOHPN6" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					
					
					
					
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2019</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbDpDyNv2ZRNsbb2wYRJv0ABS740NoUgkWBrIT3kZIN-SQ?e=TpLjBD" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi office audit</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQxClF_T3wFDnbZwzJ-FklUBb-gSAK3HvahUF_wqSMJJjg?e=ZOm1NK" target="_blank"><img 

src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQXcIVn2b35PqBwFZy8FowwBRq_3TdUy7jQvR9-sk0mxrQ?e=UZHnuK" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ec8J2g6NPo9MjKr55_dhoLUBWqbQS52zXzVpU6dHnkS2OQ?e=z5paMS" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERSO7Y6-k75BmwGkp0gUq9YB0DRsSpmXMgRL3UWu7A3VOg?e=gliDl3" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2020</b> </td>
			<td height="25" align="center"><a href=https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ESucsiD2YlZDrqQvIp6XOOkBb24L4u75ZnRfzskhVNWK8Q?e=oe6KRJ" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a> | <a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EaKYnhLws6pFhSylmtqoqyQBkUv5m31pesS45iz3muGhWQ?e=6MwODU" 

target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbmV_pdmSHpAlcs-MDINq4QBz7LtOP3tomj_CcuGKbCr7Q?e=dbdBb3" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQxClF_T3wFDnbZwzJ-FklUBb-gSAK3HvahUF_wqSMJJjg?e=ZOm1NK" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ETy1i4OM2N5Msr2cMk38Ck8Bocat67tIOQTlHcuC1FB0iQ?e=JgrM9F" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/ETrz0IqaPf5PvH4-K3B7-eYB7IMivSuhpefVE_a3Bk4dUg?e=3jpwqO" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EZc6SpCQlBFPsCp9SIT1DgEBZ2v3klaVrR4F1yLkUO-HeQ?e=z9NuHU" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMPL Group Audit 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EmwD9QUsJPVFqw0KdzpVEPwBKsTTnOPa5HeIjTppIL5s5w?e=KUK0fe" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SMRSPL Group Audit 2024</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EkRcIa3fKThEl7PUrcx5yDMBDGuQwtcMUcJPiC7TdXl3VA?e=64egPF" target="_blank" ><img src="images/what-is-zip.png" width="29" height="36" ></a></td>

					</tr>

					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ed2l2iUUReNIglfN2fXumcwBcHPwaR9oUKv04ZPzxv7H3w?e=zAVtZf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EWzVfsseGMxHh-n6Ci5A_1QBimEG0Acwr4Py3gw4z5lgnA?e=p6rUSh" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfOrqHeYvXhOjHKoL2WKe7EB4BDN3siNRvU1N3ogpHYZPQ?e=9UEIDv" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Mumbai Audit 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbFjxy6S1PZJmiQKzoyavAgB6kFpW8Ouad55CUKgXndTIQ?e=6YZjbm" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ed78plysRS9Ht9sPdilf6nwBdoaJSoIGMWJEWO0pD0FKow?e=E5Mp9K" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Chennai Audit 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EaJjBLhfH4VMsZKDMbMdNqMB-Q9cX9Uj2owVaAusgklAnw?e=MloToW" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Delhi Audit 2024</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/EjY3IicQI9xIq3Q6Eo_M50sBwQuo1cudyz1QMx9qH1dx5Q?e=sG40CA" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>MOL Training Center Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ET1Mek2ylA1IsMBSkosj1iUBQ3PtYivv14Wsh31tD6SqCQ?e=sf7Ch1" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ef6SVJDYCKJDowK01jxF_woBa3ixi526iw2Ba8AoZdijcw?e=8DLZKm" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EXydxLgzCshCmWdamcUTru0BMeWpDrWZb0tm1PwtkBWUkg?e=kyxSah" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EQvrUJe6tsBJn4dTNEa6iigBclXLuNZ8a8OqskPYDHX15g?e=n760Tc" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Audit Schedule 2024</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERkYb9c281xAmXkE-RAqhiYBfwJX3tmIgS9-IcKp517cJg?e=AS6MJV" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>SHINY MEDICAL CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUG8pqS_Z7NEjF-u3hnVS28BJYQC9b0Q9g4LmmtYjwKV_g?e=b6nUcf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>VED PRAKASH KOHLI Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdoDftOBZCBNgthhsUqeuGUBOfElBh7UbxmlZFB5_fffNw?e=yE1zdm" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					
					<tr>
						<td height="25" align="left"><b>Herculas Safety Product Pvt Ltd  Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ea8Mqfp90_NEvJUQnLVJ_SABbFXN91yx5jx4cierbGPhwg?e=YQplp5" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>MOL TRAINING CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EcTOYrDQ7p9Oitmju0DVD78B6SBib95VlgjKYSEt9jKh1A?e=XmPamb" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr><tr>
						<td height="25" align="left"><b>BALAJI MEDICAL CENTRE Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdrtF1PlYh5OmQhA7SZq8DgBimBCe1SAl9pahqNYpIsz_Q?e=QGE37f" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>


					</tr>
					<tr>
						<td height="25" align="left"><b>Anchor Point Hospitality Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/ERsTKKC4zX5Co3KekpTUfBEBSlXgVbRCP51oPGpvGFw5eg?e=9TmriE" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Benzy travels Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfTkYF6stSZGmyNFaxv7yEMBuwkdYVgjy0WDkcBJE-UV5g?e=yooP6Y" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Globus Medicare  Audit-2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfYi_S6888BFtPPXsumk48cBeOCrNw6-QZLlwGdbKzvl9Q?e=VapD8o" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Jalhansa Audit 2021 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ecj3wfK3DjdMvL8IBZLYAFABm7CKAG8IaWUJR6OAG3Z3ew?e=cb6mAb" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Element H Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Edg317IXc-VKsJb3lROmtXABTCqYXIYGUvizNWXwkoQYpA?e=UNbvuX" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>
					</tr>
					<tr>
						<td height="25" align="left"><b>SHINY MEDICAL CENTRE Audit-2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUG8pqS_Z7NEjF-u3hnVS28BJYQC9b0Q9g4LmmtYjwKV_g?e=b6nUcf" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>ELIXIR HEALTH CARE Audit-2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EV8ygpS_5edItazuPyesdA4BWzlRo25NY1qqqkT-ACVGqg?e=gEGRlD" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Benzy travels Audit-2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EYcxWQvJ4cxCnM2KBrouwvgBumI-2n7e-2bwiFG_1m6TdA?e=GVKaiO" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Globus Medicare  Audit-2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfYi_S6888BFtPPXsumk48cBeOCrNw6-QZLlwGdbKzvl9Q?e=VapD8o" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Herculas Safety Product Pvt Ltd  Audit-2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EeGWJgY930xFr2m6xIFQ7LMBOZ2RqwAzfDvgzkOqDq_EsQ?e=K09Hp7" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>QA 003 and FSD 006</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EUQewe0E7fxJi7acFap7HIYBGDYw56KeNGldAsE6O2TzsA?e=ihHqpg" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>OFIs ISO Annual Audit 2022</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Ea6KVHI42xVLj-CxvtBlsugB5BD9Q1CMCdEHtGdHqbIUmA?e=Pijpa6" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>OFIs ISO Annual Audit 2023</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:x:/s/QMS_MANNING/EYLJmeJEuD1PpUHC4jCAbzoBcL6Kni0pKcs2rLD3cL4gDw?e=u7N2vJ" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>ISO Renewal audit 2024</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:f:/s/QMS_MANNING/Ek36yr8k6UJLsFZGOK9myyoBqnwH_pZ6IfXlKQrMpxAydQ?e=lDD1Yp" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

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
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:u:/s/QMS_MANNING/EfuvgsZ0kkVDsXg2ZAdW7foBWpdCW0CzO_xEHAKDjPGFig?e=LL00xa" 

target="_blank"><img src="images/what-is-zip.png"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Evaluation of Foreign Manpower supplier 2021 </b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EZ7YPWAjXKhLvWV74kPVHHkBVilV2L2X04SsDiq8V4rBBA?e=SWdgY0" 

target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>

					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H1 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EfaHSqaR65lPpashZ81-XSoB_qm8dB9I49Lg97Mq1ioUnw?e=an0LhN" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H2 2020</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/Eb6M_bnAycVJjklfmgakTPsBEgwVk_U1tjEpZlh75ItQ9g?e=BGIGm5" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H1 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EdW1cILTIelFgQXHzEqBIzIBVVBKnQfls4BnXySBXfFfjw?e=pTXFEp" target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

					</tr>
					<tr>
						<td height="25" align="left"><b>Seafarer Feedback H2 2021</b> </td>
						<td height="25" align="center"><a href="https://synergycloud.sharepoint.com/:b:/s/QMS_MANNING/EbdYR4Wn_ANHtt6E0hNnwxEBA2_JPMEtKafvkm2o7bvTiQ?e=1p7pd6"target="_blank"><img src="images/pdf.jpg"  width="29" height="36"></a></td>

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
