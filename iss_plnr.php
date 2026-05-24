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





$selQry5="select * from ".RISKLEVEL." where stat=1 ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".ISSUESUPERS." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".ISSUEVESSELTYPE." where stat=1 ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".ISSUECATEGORY." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".ISSUEDOC." where stat=1 ";
$query9=showDBData( $conn, $selQry9 );





function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.cr_id = '" .($_REQUEST["txtcrwid"])."')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.cr_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["gender"]) && $_REQUEST["gender"]!="" ){
		$conidition.=" AND( a.type = '" .addslashes($_REQUEST["gender"])."')";
	}
	
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.dept = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["typ"]) && $_REQUEST["typ"]!="" ){
		$conidition.=" AND( a.int_fr = '" .addslashes($_REQUEST["typ"])."')";
	}
	
	if(isset($_REQUEST["seloffice"]) && $_REQUEST["seloffice"]!="" ){
		$conidition.=" AND( a.offce = '" .addslashes($_REQUEST["seloffice"])."')";
	}
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( CONVERT(date,a.dt) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	
     $selQry="SELECT  a.id,a.dt,a.cr_nme,a.fl_name,a.cr_id,a.plan_by,a.pr,c.rank,b.typ,d.dept,e.name,f.office,a.tm_slt as tm,g.tm_slt,a.vssl,a.doa,a.int_off
              FROM ".INTERVIEWPLANNER." a   left join ".RANKMASTER." c on a.rank=c.id  left join ".INTERVIEWTYPE." b on  a.type=b.id  left join ".INTERVIEWDEPT."  d on a.dept=d.id  left join ".INTERVIEWFOR." e on a.int_fr=e.id  left join ".INTERVIEWOFFICE." f on a.offce=f.id left join ".INTERVIEWTIMESLOT."  g on a.tm_slt=g.id where a.id !='' and a.stat='A' $conidition order by a.dt desc";
$getlvlResArr=showDBData( $conn, $selQry );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Date,Crewname,CDC,Rank,Type,Department,Company,Planner,Office,Timeslot\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
$contents.=get_date($getlvlResArr[$iCount]['dt']).",";
$contents.=$getlvlResArr[$iCount]['cr_nme'].",";
$contents.=$getlvlResArr[$iCount]['cr_id'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";

$contents.=$getlvlResArr[$iCount]['typ'].",";
$contents.=$getlvlResArr[$iCount]['dept'].",";
$contents.=$getlvlResArr[$iCount]['name'].",";
$contents.=$getlvlResArr[$iCount]['plan_by'].",";
$contents.=$getlvlResArr[$iCount]['office'].",";
$contents.=$getlvlResArr[$iCount]['tm_slt']."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=interviewplanner-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["selct"]) && $_REQUEST["selct"]!="" ){
		$conidition.=" AND( a.iss_cat = '" .($_REQUEST["selct"])."')";
	}
	
	
	if(isset($_REQUEST["selvt"]) && $_REQUEST["selvt"]!="" ){
		$conidition.=" AND( a.vo = '" .($_REQUEST["selvt"])."')";
	}
	
	if(isset($_REQUEST["seldoc"]) && $_REQUEST["seldoc"]!="" ){
		$conidition.=" AND( a.doc = '" .($_REQUEST["seldoc"])."')";
	}
	
	
	if(isset($_REQUEST["selrl"]) && $_REQUEST["selrl"]!="" ){
		$conidition.=" AND( a.risk_lvl = '" .($_REQUEST["selrl"])."')";
	}
	
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( a.pic = '" .($_REQUEST["selpic"])."')";
	}
	
	
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		$conidition.=" AND( a.status = '" .($_REQUEST["selst"])."')";
	}
	
	
	
	
	
	
	

}
$selQry="SELECT a.*,b.name rname,c.name super,d.name vtype,e.name cat_name,f.name doc_name  FROM ".ISSUEPLANNER." a   left join ".RISKLEVEL." b on a.risk_lvl=b.id 
left join ".ISSUESUPERS." c on a.pic=c.id 
left join ".ISSUEVESSELTYPE." d on a.vo=d.id 
left join ".ISSUECATEGORY." e on a.iss_cat=e.id 
left join ".ISSUEDOC." f on a.doc=f.id 

  where  a.stat='1' $conidition order by a.date desc";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );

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
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	
    $( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
    $( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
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
												<td align="left"><b>Manning Issue Planner</b></td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="add_iss_plnr.php" class="addlink"><em>Add new</em></a></td>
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
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Window </td>
																		</tr>
																		
																			
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel Type</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selvt" name="selvt" id="selvt"  >
																				<option value="">Select</option>
																				<?php  
																					  for($vacount=0;$vacount<count($query7);$vacount++){   ?>
																				<option value="<?php echo attr($query7[$vacount]['id']); ?>" <?php if($query7[$vacount]['id']==$_REQUEST['selvt'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vacount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Issue Category</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selct" name="selct" id="selct"  >
																				<option value="">Select</option>
																				<?php  
																					  for($vbcount=0;$vbcount<count($query8);$vbcount++){   ?>
																				<option value="<?php echo attr($query8[$vbcount]['id']); ?>" <?php if($query8[$vbcount]['id']==$_REQUEST['selct'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vbcount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Risk Level</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrl" name="selrl" id="selrl"  >
																				<option value="">Select</option>
																				<?php  
																					  for($vccount=0;$vccount<count($query5);$vccount++){   ?>
																				<option value="<?php echo attr($query5[$vccount]['id']); ?>" <?php if($query5[$vccount]['id']==$_REQUEST['selrl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vccount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">PIC</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selpic" name="selpic" id="selpic"  >
																				<option value="">Select</option>
																				<?php  
																					  for($vdcount=0;$vdcount<count($query6);$vdcount++){   ?>
																				<option value="<?php echo attr($query6[$vdcount]['id']); ?>" <?php if($query6[$vdcount]['id']==$_REQUEST['selpic'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vdcount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">DOC</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><select class="seldoc" name="seldoc" id="seldoc"  >
																			<option value="">Select</option>
																				<?php  
																					  for($vlcount=0;$vlcount<count($query9);$vlcount++){   ?>
																				<option value="<?php echo attr($query9[$vlcount]['id']); ?>" <?php if($query9[$vlcount]['id']==$_REQUEST['seldoc'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vlcount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																		  <td height="49" align="left" valign="middle" class="add_title">Status</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="selst" name="selst" id="selst" >
													  <option value="">Select Status</option>
													  <option value="Open" <?php if($_REQUEST['selst']=="Open" ){?> selected="selected" <?php }?> >Open</option>
													  <option value="Closed" <?php if($_REQUEST['selst']=="Closed" ){?> selected="selected" <?php }?> >Closed</option>
													</select >	
											  </td>
																		</tr>
																		
																		
																		<tr>
																				<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																			</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" align="center" >
																	<table width="100%">
																	<?php if($getlvlResArr[0]["id"]!=""){ ?>
																		<tr>
																			<td align="right">Total Crew Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Date</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Source of Issue </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Vessel Type/Office </td>
																			<td width="13%" align="left" valign="middle" class="table_th">DOC</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Details of Issue/Feedbacks</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Issue Category </td>
																			<td width="7%" align="left" valign="middle" class="table_th">Risk Level </td>
																			<td width="9%" align="left" valign="middle" class="table_th">P.I.C</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Target Date</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Remarks</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Status</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><?php echo get_date($getlvlResArr[$iCount]["date"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["soi"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["vtype"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["doc_name"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["doi"]);  ?> </td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["cat_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["rname"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["super"]));?></td>
																			<td  valign="middle" class="table_td" ><?php echo get_date($getlvlResArr[$iCount]["tr_dt"]);?>
																			    </td>
																			<td  valign="middle" class="table_td" ><?php echo ucfirst(strtolower($getlvlResArr[$iCount]["rmk"]));?></td>
																			<td  valign="middle" class="table_td" ><?php echo ucfirst(strtolower($getlvlResArr[$iCount]["status"]));?></td>
													
																			<td width="7%" align="center"  valign="middle" class="table_td"><?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['SESS_ADMIN_ID']=='50' || $_SESSION['user']=='cmt'  ){ ?>
																			    <a href="view_iss_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">View</a> | 
																			    <a href="edit_iss_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a>
                                                                                <?php } else if ($_SESSION['user']=='master'){ ?>
																				 <a href="view_iss_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">View</a>
                                                                                <?php
																				} else { ?>
                                                                                <input class="active" type="checkbox" name="active5" id="active5" value="<?php echo $getlvlResArr[$iCount]["id"] ?>" checked="checked" />
																		  <?php } ?></td>
																			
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
			window.location="iss_plnr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				var date = $("#datepicker").val();
				if(date === '') {
					alert('Please Select Date');
					$("#datepicker").focus();
				}else{

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
					document.frmstate.submit();
				}
				
		}
		
		function callFrmSearchFun1(){
		

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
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
