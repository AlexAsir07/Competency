<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


$selQry="SELECT (qus),options  FROM [working].[dbo].[cpt_dns_ans] a left join [working].[dbo].[cpt_dns_qus] b  on a.qus_id=b.qus_id  where a.answer='Y' and b.stat='A' ";
$getlvlResArr=showDBData( $conn, $selQry ); ?>
<table width="100%" border="1"  >
																		<tr>
																			<td> S.no</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Question</td>
																			<td width="10%" align="center" class="table_th">Answer</td>
																		</tr>
<?php if($getlvlResArr[0]["qus"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){ ?>
																		<tr>
																			<td><?php echo $iCount+1;?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["qus"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["options"]);?></td></tr><?php 
}
}
?>
</table>