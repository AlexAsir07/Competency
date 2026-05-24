<?php


error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$rem_arr = array(1=>'Delivered',2=>'Not Delivered',3=>'Wrong Address',4=>'NA',5=>'In-active');
$comp_arr = array(1=>'FnP',2=>'Chocohollics');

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
if(isset($_REQUEST["selct"]) && $_REQUEST["selct"]!="" ){
		$conidition.=" AND( a.ranks = '" .($_REQUEST["selct"])."')";
	}
	
	
	if(isset($_REQUEST["txtsname"]) && $_REQUEST["txtsname"]!="" ){
		$conidition.=" AND( a.seafarer_name like '%" .($_REQUEST["txtsname"])."%')";
	}
	
	if(isset($_REQUEST["txtccode"]) && $_REQUEST["txtccode"]!="" ){
		$conidition.=" AND( a.crew_code like '%" .($_REQUEST["txtccode"])."%')";
	}
	
	
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( Month(a.date_of_anniversary) = '" .($_REQUEST["selpic"])."')";
	}
	
	
	
	$selQry="SELECT a.*,DATENAME(month,date_of_anniversary) 'Month'  FROM ".ANNVPLANNER." a   

  where  a.stat='1' $conidition ";
$getlvlResArr=showDBData( $conn, $selQry );
	

//echo "vijay";

//Enter the headings of the excel columns
$contents="Seafarer Name,Rank,Crew code,Anniversary Date,Month,Contact Number,Email id,Remark,Vendor\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){

$contents.=$getlvlResArr[$iCount]['seafarer_name'].",";
$contents.=$getlvlResArr[$iCount]['ranks'].",";
$contents.=$getlvlResArr[$iCount]['crew_code'].",";
$contents.=get_date($getlvlResArr[$iCount]['date_of_anniversary']).",";
$contents.=$getlvlResArr[$iCount]['month'].",";
$contents.=$getlvlResArr[$iCount]['contact_number'].",";
$contents.=$getlvlResArr[$iCount]['email_id'].",";
$contents.=$rem_arr[$getlvlResArr[$iCount]['rmk']].",";
$contents.=$comp_arr[$getlvlResArr[$iCount]['vendor_name']]."\n";


}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=anniversary_gift_data-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["selct"]) && $_REQUEST["selct"]!="" ){
		$conidition.=" AND( a.ranks = '" .($_REQUEST["selct"])."')";
	}
	
	
	if(isset($_REQUEST["txtsname"]) && $_REQUEST["txtsname"]!="" ){
		$conidition.=" AND( a.seafarer_name like '%" .($_REQUEST["txtsname"])."%')";
	}
	
	if(isset($_REQUEST["txtccode"]) && $_REQUEST["txtccode"]!="" ){
		$conidition.=" AND( a.crew_code like '%" .($_REQUEST["txtccode"])."%')";
	}
	
	
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( Month(a.date_of_anniversary) = '" .($_REQUEST["selpic"])."')";
	}
	
	
	
	
	
	
	
	
	

}
$selQry="SELECT a.*,DATENAME(month,date_of_anniversary) 'Month'  FROM ".ANNVPLANNER." a   

  where  a.stat='1' $conidition ";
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
												<td align="left"><b>Annivesary Tracker </b></td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp; </td>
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
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtsname" name="txtsname" value="<?php echo h(\$_REQUEST['txtsname']);?>" ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selct" name="selct" id="selct"  >
<option value="">Select</option>
																				<option value="Master" <?php if($_REQUEST['selct']=="Master" ){?> selected="selected" <?php }?> >Master</option>
<option value="Chief Officer" <?php if($_REQUEST['selct']=="Chief Officer" ){?> selected="selected" <?php }?> >Chief Officer</option>
<option value="Chief Engineer" <?php if($_REQUEST['selct']=="Chief Engineer" ){?> selected="selected" <?php }?> >Chief Engineer</option>
<option value="Second Engineer" <?php if($_REQUEST['selct']=="Second Engineer" ){?> selected="selected" <?php }?>>Second Engineer</option>												
																		  </select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Crew Code</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtccode" name="txtccode" value="<?php echo h(\$_REQUEST['txtccode']);?>" ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Month</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selpic" name="selpic" id="selpic"  >
																				<option value="">Select</option>
																				<option value="1" <?php if($_REQUEST['selpic']=="1" ){?> selected="selected" <?php }?> >Jan</option>
<option value="2" <?php if($_REQUEST['selpic']=="2" ){?> selected="selected" <?php }?> >Feb</option>	
<option value="3" <?php if($_REQUEST['selpic']=="3" ){?> selected="selected" <?php }?> >Mar</option>												
<option value="4" <?php if($_REQUEST['selpic']=="4" ){?> selected="selected" <?php }?> >Apr</option>													
<option value="5" <?php if($_REQUEST['selpic']=="5" ){?> selected="selected" <?php }?> >May</option>
<option value="6" <?php if($_REQUEST['selpic']=="6" ){?> selected="selected" <?php }?> >Jun</option>	
<option value="7" <?php if($_REQUEST['selpic']=="7" ){?> selected="selected" <?php }?> >Jul</option>													
<option value="8" <?php if($_REQUEST['selpic']=="8" ){?> selected="selected" <?php }?> >Aug</option>
<option value="9" <?php if($_REQUEST['selpic']=="9" ){?> selected="selected" <?php }?> >Sep</option>	
<option value="10" <?php if($_REQUEST['selpic']=="10" ){?> selected="selected" <?php }?> >Oct</option>
<option value="11" <?php if($_REQUEST['selpic']=="11" ){?> selected="selected" <?php }?> >Nov</option>
<option value="12" <?php if($_REQUEST['selpic']=="12" ){?> selected="selected" <?php }?> >Dec</option>	
																				
																		  </select ></td>
																			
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
																			<td width="10%" align="left" valign="middle" class="table_th">Seafarer Name</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Crew code</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Anniversary Date</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Month </td>
																			<td width="7%" align="left" valign="middle" class="table_th">Contact Number </td>
																			<td width="7%" align="left" valign="middle" class="table_th">Email id </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Address</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Pincode</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Remarks</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Vendor Name </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Remarks -24</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Vendor Name - 24 </td>
																			
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><?php echo $getlvlResArr[$iCount]["seafarer_name"];?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["ranks"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_code"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["date_of_anniversary"]);  ?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["Month"]);  ?> </td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["contact_number"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo (($getlvlResArr[$iCount]["email_id"]));?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["address"]));?></td>
																			<td  valign="middle" class="table_td" ><?php echo $getlvlResArr[$iCount]["pin_code"];?>
																			    </td>
																			<td  valign="middle" class="table_td" >
																			<?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['user']=='cmt'  ){ ?>																			
			<select class="seltm" name="seltm" id="seltm"     disabled >
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>" >Select</option>
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":1"); ?>"
	<?php if($getlvlResArr[$iCount]["rmk"]==1){ ?> selected="selected"  disabled <?php } ?> >Delivered</option>
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":2"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk"]==2){ ?> selected="selected"  disabled <?php } ?> > Not Delivered</option>                                                                              
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":3"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk"]==3){ ?> selected="selected"  disabled <?php } ?> > Wrong Address</option>                                                                             
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":4"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk"]==4){ ?> selected="selected"  disabled <?php } ?> > NA</option>
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":5"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk"]==5){ ?> selected="selected"  disabled <?php } ?> > In-active</option>                                                                           </select>																
														
<?php } else {?>
 
<?php } ?></td>
																			
													
																			<td width="7%" align="center"  valign="middle" class="table_td"> <?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['user']=='cmt'  ){ ?>																			
			<select class="selvn" name="selvn" id="selvn"    disabled >
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>" >Select</option>
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":1"); ?>" 
	 <?php if($getlvlResArr[$iCount]["vendor_name"]==1){ ?> selected="selected"  disabled <?php } ?> > FnP</option>  
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":2"); ?>" 
	 <?php if($getlvlResArr[$iCount]["vendor_name"]==2){ ?> selected="selected"  disabled <?php } ?> > Chocohollics</option>                                                                             
                                                                                  
                                                                                </select>																
														
<?php } else {?>
 
<?php } ?>
                                                                                </td>
																				<td  valign="middle" class="table_td" >
																			<?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['user']=='cmt'  ){ ?>																			
			<select class="seltm" name="seltm" id="seltm"   <?php if($getlvlResArr[$iCount]["rmk1"]!=''){ ?>  disabled <?php } ?>>
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>" >Select</option>
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":1"); ?>"
	<?php if($getlvlResArr[$iCount]["rmk1"]==1){ ?> selected="selected"  disabled <?php } ?> >Delivered</option>
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":2"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk1"]==2){ ?> selected="selected"  disabled <?php } ?> > Not Delivered</option>                                                                              
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":3"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk1"]==3){ ?> selected="selected"  disabled <?php } ?> > Wrong Address</option>                                                                             
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":4"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk1"]==4){ ?> selected="selected"  disabled <?php } ?> > NA</option>
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":5"); ?>" 
	 <?php if($getlvlResArr[$iCount]["rmk1"]==5){ ?> selected="selected"  disabled <?php } ?> > In-active</option>                                                                           </select>																
														
<?php } else {?>
 
<?php } ?></td>
																			
													
																			<td width="7%" align="center"  valign="middle" class="table_td"> <?php if($_SESSION['SESS_ADMIN_ID']=='3' || $_SESSION['user']=='cmt'  ){ ?>																			
			<select class="selvn" name="selvn" id="selvn"   <?php if($getlvlResArr[$iCount]["vendor_name1"]==1){ ?>  disabled <?php } ?>>
                                                                                  <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":0"); ?>" >Select</option>
     <option value="<?php echo attr($getlvlResArr[$iCount]["id"].":1"); ?>" 
	 <?php if($getlvlResArr[$iCount]["vendor_name1"]==1){ ?> selected="selected"  disabled <?php } ?> > FnP</option>  
	<option value="<?php echo attr($getlvlResArr[$iCount]["id"].":2"); ?>" 
	 <?php if($getlvlResArr[$iCount]["vendor_name1"]==2){ ?> selected="selected"  disabled <?php } ?> > Chocohollics</option>                                                                             
                                                                                  
                                                                                </select>																
														
<?php } else {?>
 
<?php } ?>
                                                                                </td>
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="15" align="center" height="50" class="table_th">No Records</td>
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
			window.location="annv_plnr.php";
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
		$(function(){
		
			$('.seltm').change(function(){
				$.ajax({
					url: "aajax3.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						//window.location.reload(true);
					}
				});
			});	
			
			$('.selst').change(function(){
				$.ajax({
					url: "aajax1.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						//window.location.reload(true);
					}
				});
			});	
			
			
			$('.selvn').change(function(){
				$.ajax({
					url: "aajax2.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						//window.location.reload(true);
					}
				});
			});	
		});
		
	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="./crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="./crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
