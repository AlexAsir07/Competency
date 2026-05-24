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






$selQry5="select * from ".ROOMMASTER." where stat='A'";
$query5=showDBData( $conn, $selQry5 );







function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

function get_time($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'H:i');
   }
}


$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	
	if($_REQUEST["selgrp"]!=""){
		$selQry131="select * from ".GROUP." where stat='A' and grp_id='" .($_REQUEST["selgrp"])."'  ";
		$query131=showDBData( $conn, $selQry131 );
		
		$vs_id = $query131[0]['vssl_id'];
		$vss_qry= "'".str_replace(",","','",$vs_id)."'";
		$rnk_id = $query131[0]['rank_id'];
		$rnk_qry= "'".str_replace(",","','",$rnk_id)."'";
			$conidition.=" AND( a.vessel in ($vss_qry))";
			$conidition.=" AND( a.rank in  ($rnk_qry))";
		//exit;
	}

	if(isset($_REQUEST["txtcrwid"]) && $_REQUEST["txtcrwid"]!="" ){
		$conidition.=" AND( a.c_id like '%" .($_REQUEST["txtcrwid"])."%')";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.crew_fname like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtplrname"]) && $_REQUEST["txtplrname"]!="" ){
		$conidition.=" AND( a.plan_by like '%" .addslashes($_REQUEST["txtplrname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.rank = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvs"]) && $_REQUEST["selvs"]!="" ){
		$conidition.=" AND( a.vessel = '" .($_REQUEST["selvs"])."')";
	}
	if(isset($_REQUEST["selrankg"]) && $_REQUEST["selrankg"]!="" ){
		$conidition.=" AND a.rank in (" .($_REQUEST["selrankg"]).")";
	}
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" AND( a.ice = '" .addslashes($_REQUEST["dept"])."')";
	}
	if(isset($_REQUEST["selvsl"]) && $_REQUEST["selvsl"]!="" ){
		$conidition.=" AND( a.vessel_type = '" .addslashes($_REQUEST["selvsl"])."')";
	}
	
	
	
	
	
	
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( a.date = '" .showDate($_REQUEST["datepicker"])."' )";
	}
	
         $selQry="SELECT a.id,a.[c_id],a.[crew_fname],a.[crew_lname],a.[ice],a.[vessel],a.[date],a.[plan_by],a.[mobile],a.[email],c.rank,b.shptyp_name,a.promotion,a.premark,a.type,a.apprl FROM ".PJFPLANNER." a  left join  ".RANKMASTER." c on a.rank=c.id left join ".SHIP." b on a.vessel_type=b.shptyp_id  
	  where a.id !='' and a.stat='A' $conidition order by a.add_on desc";
$getlvlResArr=showDBData( $conn, $selQry );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Date,Crewname,Code,Rank,Ice,Type,Promotion,Email,Mobile,VesselType,Vessel,Planned by,Remarks\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.


	
$contents.=date_format($getlvlResArr[$iCount]['date'],'d/M/Y').",";
$contents.=$getlvlResArr[$iCount]['crew_fname']." ".$getlvlResArr[$iCount]['crew_lname'].",";
$contents.=$getlvlResArr[$iCount]['c_id'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";
$contents.=$ice.",";
$contents.=$type.",";
$contents.=$promotion.",";
$contents.=$getlvlResArr[$iCount]['email'].",";
$contents.=$getlvlResArr[$iCount]['mobile'].",";
$contents.=$getlvlResArr[$iCount]['shptyp_name'].",";
$contents.=$getlvlResArr[$iCount]['vessel'].",";
$contents.=$getlvlResArr[$iCount]['plan_by'].",";
$contents.=$getlvlResArr[$iCount]['premark']."\n";



// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=trainingplanner-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	
	

	
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" AND( a.pic like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.room_id = '" .($_REQUEST["selrank"])."')";
	}
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" ){
		$conidition.=" AND( a.dt_mt = '" .showDate($_REQUEST["datepicker"])."' )";
	}
	if($conidition!=''){
            $selQry="SELECT a.id,a.room_id,a.dt_mt,a.st_time,a.ed_time,a.pic,a.reason,c.room_name FROM ".ROOMDETAIL." a  left join  ".ROOMMASTER." c on a.room_id=c.id 
	  where a.id !='' and a.stat='A' $conidition order by a.dt_mt desc";
	  
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
}
	

}



//echo get_training('1,2,3,4');

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<link rel="icon" type="image/ico" href="./images/favicon.ico">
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
					    <td align="right" style="padding-right:10px;"><a href="./logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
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
												<td align="left"><b>Room Booking Details:</b></td>
											</tr>
											<tr>
												<td align="right"><a href="./divadmin.php" class="addlink"><em>Home</em></a> &nbsp; | &nbsp; <a href="./add_room_plnr.php" class="addlink"><em>Add new</em></a> </td>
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
																			<td width="13%" height="39" align="left" valign="middle" class="add_title"> Date </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">PIC</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Room</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
																				<option value="">Select Room</option>
																				<?php  
																					  for($vjcount=0;$vjcount<count($query5);$vjcount++){   ?>
																				<option value="<?php echo attr($query5[$vjcount]['id']); ?>" <?php if($query5[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vjcount]['room_name']; ?></option>
																				<?php    } ?>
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
																			<td align="right">Total Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="./images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="2%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="5%" align="left" valign="middle" class="table_th">Date </td>
																			<td width="4%" align="left" valign="middle" class="table_th">Room name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Start Time</td>
																			<td width="10%" align="left" valign="middle" class="table_th">End Time</td>
																			<td width="9%" align="left" valign="middle" class="table_th">PIC</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Purpose</td>
																			
																			<td width="7%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
																			
																			?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["dt_mt"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["room_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo get_time($getlvlResArr[$iCount]["st_time"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_time($getlvlResArr[$iCount]["ed_time"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["pic"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["reason"]);  ?></td>
																			<td width="7%" align="center"  valign="middle" class="table_td"><?php if($_SESSION['SESS_ADMIN_ID']=='3'  ){ ?>
																			     
																			    <a href="./edit_room_plnr.php?id=<?php echo $getlvlResArr[$iCount]["id"] ?>" target="_blank">Edit</a> |
                                                                                <input class="active" type="checkbox" name="active5" id="active5" value="<?php echo $getlvlResArr[$iCount]["id"] ?>" checked="checked" />
                                                                                <?php
																				}  ?>
                                                                                </td>
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="18" align="center" height="50" class="table_th">No Records</td>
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
			window.location="room_plnr.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				//var date = $("#datepicker").val();
				//if(date === '') {
				//	alert('Please Select Date');
				//	$("#datepicker").focus();
				//}else{

					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.hdnFrmAddAction1.value="SearchFrmListing1";
					document.frmstate.submit();
				//}
				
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
		$(function(){
		
			
			
				$(".active").on('click',function(e){
				
					var check_active = $(this).is(':checked') ? 1 : 0;
					var check_id = $(this).attr('value');

						
					$.ajax({
						url: "inactive.php",
						type: "post",
						data: {id: check_id, active: check_active},
						success: function(response){
							//alert(response);
							if($.trim(response)=="NO"){
								alert('Unauthorised to delete');
								window.location.reload(true);
							}else{
								alert('Updated');
								window.location.reload(true);
							}
							
							//adds the echoed response to our container
							//alert('Updated');
							//window.location.reload(true);
						}
					});				
				
				});
			 		
					
				
				});
				
				
		
		
		
	</script>
	
</body>
</html>
