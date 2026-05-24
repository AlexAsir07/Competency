<?php
error_reporting(0);
include "demo/includes/dbconnection.php";
$conn=estDBConnForcontinentalwhoswho();

$wConditon="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing"){
	if($_REQUEST["inputsearch"]!=""){
		$wConditon.=" and crew_id like '%".$_REQUEST["inputsearch"]."%'";
	}
	if($_REQUEST["inputsearch"]!=""){
		$wConditon.=" or crew_name like '%".$_REQUEST["inputsearch"]."%'";
	}
	if($_REQUEST["inputsearch"]!=""){
		$wConditon.=" or vessel like '%".$_REQUEST["inputsearch"]."%'";
	}
		
	if($_REQUEST["inputsearch"]!=""){
		$wConditon.=" or Rank like '%".$_REQUEST["inputsearch"]."%'";
	}
}
$selQry="select * from dbo.cpt_crew_detail where crew_id !='' $wConditon  order by crew_id asc";
$query=sqlsrv_query( $conn, $selQry );
?>

<!doctype html>
<html>
<head>
<meta charset='utf-8'>
<style>
.input{
	width:100%;	
}
.vtable{
	display:table;
}
.headcol{
	font-weight:bold;
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
}
</style>
<script language="javascript" type="text/javascript">
	function callsearch(){
		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
	}
	function callclear(){
			window.location="adminpage.php";
	}
</script>
</head>

<body background="images/wood_pattern.png">

<table width="100%" border="0">
                        <tr bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
                          <td width="16%" align="left" class="logotitle"><b><font size="+1">Competency </font></b>management </td>                        
                          <td width="61%"><input type="search"  name="inputsearch" class="input" placeholder="Enter Crew Detail" value="<?php echo h(\$_REQUEST["inputsearch"]); ?>"/></td>
                            <td width="15%" height="22" align="left"><input type="button" class="sbutton" onClick="return callsearch();" value="Search" style="height:20px; width:60px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" /></td>
                            <td width="8%" align="right" style="padding-right:10px;"><a href="demo/logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;"><em>Logout</em></a></td>
  </tr>
                        <tr >
                            <td height="21" align="center" class="logotitle">&nbsp;</td>
                            
                        </tr>
                    </table>
    <table width="100%" border="0">
        <tr >
            <td width="20%" rowspan="2">&nbsp;</td>
            <td width="60%" align="center" class="logotitle"><h3>Crew Details</h3></td>
            <td width="20%" height="30" align="right"><a href="javascript:;" style="text-decoration:none; color:black"><b>Add User</b></a></td>
        </tr>
    </table>
    <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
    <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" /></td>
    <table width="100%" border="0">
        <tr >
            <td width="40%">&nbsp;</td>
            <td width="60%" height="30" align="left">&nbsp;<input type="button" class="cbutton" onClick="return callclear();" value="Clear" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;"/></td>
        </tr>
    </table>
    </form>
<table id="vtable" class="vtable" width="100%" border="0" bordercolorlight="#A9ABFF" >
    <tr class="headcol">
        <td width="9%" height="39" align="left" valign="middle" class="table_th">Crew Code</td>
        <td width="9%" align="left" valign="middle" class="table_th">Crew name </td>
        <td width="9%" align="center" class="table_th">Vessel name </td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th">Vessel type</td>
        <td width="9%" align="left" valign="middle" class="table_th">Training assigned </td>
        <td width="9%" align="left" valign="middle" class="table_th">Attachment</td>
        <td width="9%" align="center" class="table_th">Assigned by</td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th">Assigned on</td>
        <td width="9%" align="left" valign="middle" class="table_th">Tentative comp. date</td>
        <td width="9%" align="center" class="table_th">Remarks</td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th">Result</td>
    </tr>
    <?php while ($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_NUMERIC)) {
  ?>
    <tr>
        <td width="9%" height="39" align="left" valign="middle" class="table_th"><?php echo $row[1];  ?></td>
        <td width="9%" align="left" valign="middle" class="table_th"><?php echo $row[2]; ?></td>
        <td width="9%" align="center" class="table_th"><?php echo $row[3]; ?></td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th"><?php echo $row[5]; ?></td>
        <td width="9%" align="left" valign="middle" class="table_th"><?php echo $row[5]; ?></td>
        <td width="9%" align="left" valign="middle" class="table_th"><?php echo $row[6]; ?></td>
        <td width="9%" align="center" class="table_th"><?php echo "sss"; ?></td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th"><?php echo "sss"; ?></td>
        <td width="9%" align="left" valign="middle" class="table_th"><?php echo "sss"; ?></td>
        <td width="9%" align="center" class="table_th"><?php echo "sss"; ?></td>
        <td width="9%" height="39" align="left" valign="middle" class="table_th"><?php echo "sss"; ?></td>
    </tr><?php } ?>
<!--    <tr>
        <td colspan="11" align="center" height="50" class="table_th">No Records</td>
    </tr>
    <tr>
        <td colspan="11" align="center" height="47" class="table_th">&nbsp;</td>
  </tr>
--></table>
</body>
</html>