<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
ini_set('max_execution_time', 300);
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$cur_date = date('Y-m-d');

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}





$selQry5="select id,rank as name from ".RANKMASTER." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select id,name from ".USSTATUS." where stat='1' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select id,name from ".USVISATYPE." where stat='1' ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select id,name from ".USCOMPANY." where stat='1' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select id,name from ".USTEAM." where stat='1' ";
$query9=showDBData( $conn, $selQry9 );

$selQry4="select id,name from ".USAPPROVAL." where stat='1' ";
$query4=showDBData( $conn, $selQry4 );

$selQry3="select id,name from ".USLOCATION." where stat='1' ";
$query3=showDBData( $conn, $selQry3 );

$selQry2="select id,name from ".USCATEGORY." where stat='1' ";
$query2=showDBData( $conn, $selQry2 );




function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.app_name like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtlh"]) && $_REQUEST["txtlh"]!="" ){
		$conidition.=" AND( a.us_ref_num like '%" .addslashes($_REQUEST["txtlh"])."%')";
	}
	if(isset($_REQUEST["txtppt"]) && $_REQUEST["txtppt"]!="" ){
		$conidition.=" AND( a.ppt_no like '%" .addslashes($_REQUEST["txtppt"])."%')";
	}
	if(isset($_REQUEST["selrnk"]) && $_REQUEST["selrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrnk"])."')";
	}
	if(isset($_REQUEST["selpteam"]) && $_REQUEST["selpteam"]!="" ){
		$conidition.=" AND( a.hnd_by = '" .addslashes($_REQUEST["selpteam"])."')";
	}
	
	if(isset($_REQUEST["selsign"]) && $_REQUEST["selsign"]!="" ){
		$conidition.=" AND( a.sign_by = '" .addslashes($_REQUEST["selsign"])."')";
	}
	
	
	
	
	
	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by a.app_dt desc ";
	}
	
	//if($conidition!=''){
		$selQry="SELECT a.*,b.rank,c.name as process,d.name as sign  FROM ".USPLANNER." a  left join ".RANKMASTER." b on a.rnk=b.id  
		left join ".USTEAM." c on a.hnd_by=c.id
		left join ".USAPPROVAL." d on a.sign_by=d.id
		  where  a.stat='1' $conidition $conidition1 ";
		$getlvlResArr=showDBData( $conn, $selQry );
		$params = array();
		$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
		$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Application Date,Letter Head No.,Reference Number,Seafarer Name,Passport No.,Rank,Processed By,Signed By\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
$contents.=get_date($getlvlResArr[$iCount]['app_dt']).",";
$contents.=$getlvlResArr[$iCount]['us_ref_num'].",";
$contents.=$getlvlResArr[$iCount]['ref_num'].",";
$contents.=$getlvlResArr[$iCount]['app_name'].",";
$contents.=$getlvlResArr[$iCount]['ppt_no'].",";

$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['rank'])).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['process'])).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['sign']))."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=USVISA-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.app_name like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtlh"]) && $_REQUEST["txtlh"]!="" ){
		$conidition.=" AND( a.us_ref_num like '%" .addslashes($_REQUEST["txtlh"])."%')";
	}
	if(isset($_REQUEST["txtppt"]) && $_REQUEST["txtppt"]!="" ){
		$conidition.=" AND( a.ppt_no like '%" .addslashes($_REQUEST["txtppt"])."%')";
	}
	if(isset($_REQUEST["selrnk"]) && $_REQUEST["selrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["selrnk"])."')";
	}
	if(isset($_REQUEST["selpteam"]) && $_REQUEST["selpteam"]!="" ){
		$conidition.=" AND( a.hnd_by = '" .addslashes($_REQUEST["selpteam"])."')";
	}
	
	if(isset($_REQUEST["selsign"]) && $_REQUEST["selsign"]!="" ){
		$conidition.=" AND( a.sign_by = '" .addslashes($_REQUEST["selsign"])."')";
	}
	
	
	
	
	
	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by a.app_dt desc ";
	}
	
	//if($conidition!=''){
		$selQry="SELECT a.*,b.rank,c.name as process,d.name as sign  FROM ".USPLANNER." a  left join ".RANKMASTER." b on a.rnk=b.id  
		left join ".USTEAM." c on a.hnd_by=c.id
		left join ".USAPPROVAL." d on a.sign_by=d.id
		  where  a.stat='1' $conidition $conidition1 ";
		$getlvlResArr=showDBData( $conn, $selQry );
		$params = array();
		$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
		$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
//}
	

}else{
	
$selQry="SELECT top 2500 a.*,b.rank,c.name as process,d.name as sign  FROM ".USPLANNER." a  left join ".RANKMASTER." b on a.rnk=b.id  
left join ".USTEAM." c on a.hnd_by=c.id
left join ".USAPPROVAL." d on a.sign_by=d.id
  where  a.stat='1'  order by a.app_dt desc,id desc";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
<script>
  $(function() {
    $( "#datepicker" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-70:+0",
     dateFormat:"dd/mm/yy"
    });
    $( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker3" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });

  });
  </script>
  <style>
  .table_th{
  	font-weight:bold;
  }
  
  </style>
</head>
<body bgcolor="#ECECEC">
	<table width="100%" border="0" cellspacing="0" cellpadding="0" >
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1></td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
						<td height="32" align="center" class="logotitle">&nbsp;</td>
					    <td align="right" style="padding-right:10px;"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
			<td  align="center" valign="top">
				<table width="100%" border="0">
					  <tr>
						<td>
							<table width="100%" border="1">
								<tr>
								
									<td width="100%" valign="top">	
										<table width="100%" align="right" border="0">
											<tr>
												<td align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:35px;  font-weight:bold;  "><b>Record of US VISA Application</b></td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> <?php if($_SESSION["user"]=='visa' || $_SESSION["SESS_ADMIN_ID"]=='3') {?>&nbsp; | &nbsp; <a href="add_us_plnr.php" class="addlink"><em>Add new application</em></a> <?php } ?></td>
											</tr>
											<?php
											if($succMsgVal!=""){?>
											<tr>
												<td align="center" valign="middle" class="succMag"><?php echo $succMsgVal;?></td>
											</tr>
											<?php
											}?>
											<tr>
												<td  align="center"></td>
											</tr>
											<tr>
												<td align="center">
													<form name="frmstate" id="frmstate" class="form login" method="post">
  <?php echo csrf_field(); ?>
													<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
													<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" />
														<table width="100%" border="0">
															<tr>
																<td width="84%" align="center">
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Status of US VISA Application </td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Letterhead No.</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtlh" name="txtlh" value="<?php echo h(\$_REQUEST['txtlh']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Passport No.</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><input type="text" id="txtppt" name="txtppt" value="<?php echo h(\$_REQUEST['txtppt']);?>" ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrnk" name="selrnk" id="selrnk" >
													  <option value="">Select Rank</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query5);$vmcount++){   ?>                                            <option value="<?php echo attr($query5[$vmcount]['id']); ?>" <?php if($query5[$vmcount]['id']==$_REQUEST['selrnk'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Processed by</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selpteam" name="selpteam" id="selpteam" >
													  <option value="">Select</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query9);$vdcount++){   ?>                                            <option value="<?php echo attr($query9[$vdcount]['id']); ?>" <?php if($query9[$vdcount]['id']==$_REQUEST['selpteam'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Signed by</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="selsign" name="selsign" id="selsign" >
													  <option value="">Select</option>
													  <?php  
														  for($vecount=0;$vecount<count($query4);$vecount++){   ?>                                            <option value="<?php echo attr($query4[$vecount]['id']); ?>" <?php if($query4[$vecount]['id']==$_REQUEST['selsign'] ){?> selected="selected" <?php }?> ><?php echo $query4[$vecount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Sort</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle" colspan="8"><select class="selsrtnm" name="selsrtnm" id="selsrtnm"  >
																				<option value="">Select Field</option>
																				<option value="a.app_dt" <?php if($_REQUEST['selsrtnm']=="a.app_dt" ){?> selected="selected" <?php }?> >Application Date</option>
																				<option value="a.app_name" <?php if($_REQUEST['selsrtnm']=="a.app_name" ){?> selected="selected" <?php }?> >Seafarer Name</option>
																				<option value="a.rnk" <?php if($_REQUEST['selsrtnm']=="a.rnk" ){?> selected="selected" <?php }?> >Rank</option>
																				<option value="a.hnd_by" <?php if($_REQUEST['selsrtnm']=="a.hnd_by" ){?> selected="selected" <?php }?> >Processed By</option>
																				<option value="a.sign_by" <?php if($_REQUEST['selsrtnm']=="a.sign_by" ){?> selected="selected" <?php }?> >Signed By</option>

																		  </select >
																			  <select class="selsrtor" name="selsrtor" id="selsrtor"  >
                                                                                <option value="">Select Sort</option>
																				<option value="asc" <?php if($_REQUEST['selsrtor']=="asc" ){?> selected="selected" <?php }?> >ASCENDING ORDER</option>
																				<option value="desc" <?php if($_REQUEST['selsrtor']=="desc" ){?> selected="selected" <?php }?>>DESCENDING ORDER</option>

                                                                              </select ></td>
																			
																		</tr>
																		<tr>
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="./images/ajax-loader.gif" /></div></td>
																			</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" align="center" >
																	<table width="100%">
																	<?php if($getlvlResArr[0]["id"]!=""){ ?>
																		<tr>
																			<td align="right">Total Application Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Application Date</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Letterhead No. </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Seafarer Name</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Passport No.</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Processed By</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Signed By</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Ref. No.</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><?php echo get_date($getlvlResArr[$iCount]["app_dt"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["us_ref_num"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["app_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["ppt_no"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["rank"]);  ?> </td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["process"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["sign"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["ref_num"]));?></td>
													
																			<td width="7%" align="center"  valign="middle" class="table_td">
																			<?php if($_SESSION["user"]=='visa' || $_SESSION["SESS_ADMIN_ID"]=='3') {?>
																			<a href="edit_us_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a> | <?php } ?> <a href="view_us_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">View</a> </td>
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="14" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
																	<br /><br />
																
																</td>
															</tr>
														</table>
													</form>
												</td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
					  </tr>
				 </table>
			</td>
		</tr>
		<tr>
			<td>&nbsp;<br>&nbsp;<br></td>
		</tr>
		<tr>
			<td valign="top">&nbsp;<br></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<script language="javascript" type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="us_plnr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				var date = $("#datepicker").val();
				

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					
					document.frmstate.submit();
				
				
		}
		
		
		
		function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		
		
		
		
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="./crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="./crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
