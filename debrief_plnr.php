<?php


error_reporting(0);
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


$name_arr = array(1=>'Nutan',2=>'Sharon',3=>'Nida',4=>'Aswini',5=>'Muskaan',6=>'Arya',7=>'Shania');
$status_arr = array(1=>'Open',2=>'Close');
$remark_arr = array(0=>'',1=>'Yes',2=>'No');

$cur_date = date('Y-m-d');

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	$encoded = my_simple_crypt( $eval, 'e' );
	
	return $encoded;

}


$selQry8="select * from ".DEBRIEFQSTAT." where stat=1 ";
$query8=showDBData( $conn, $selQry8 );

$selQry7="select * from ".DEBRIEFSTAT." where stat=1 ";
$query7=showDBData( $conn, $selQry7 );


$selQry6="select * from ".DEBRIEFTEAM." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );

$selQry5="select distinct rnk from ".DEBRIEFPLANNER." where stat=1 order by rnk asc";
$query5=showDBData( $conn, $selQry5 );


$selQry4="select distinct vssl from ".DEBRIEFPLANNER."  where stat=1 ";
$query4=showDBData( $conn, $selQry4 );

$selQry10="select * from ".DEBRIEFTSTAT." where stat=1 ";
$query10=showDBData( $conn, $selQry10 );



function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	
	if(isset($_REQUEST["txtrnk"]) && $_REQUEST["txtrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["txtrnk"])."')";
	}
	
	if(isset($_REQUEST["txtvssl"]) && $_REQUEST["txtvssl"]!="" ){
		$conidition.=" AND( a.vssl = '" .($_REQUEST["txtvssl"])."')";
	}
	if(isset($_REQUEST["txtwt"]) && $_REQUEST["txtwt"]!="" ){
		$conidition.=" AND( a.wel_nme = '" .($_REQUEST["txtwt"])."')";
	}
	
	if(isset($_REQUEST["txtss"]) && $_REQUEST["txtss"]!="" ){
		$conidition.=" AND( a.status = '" .($_REQUEST["txtss"])."')";
	}
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( Month(a.sign_off_date) = '" .($_REQUEST["selpic"])."')";
	}
	if(isset($_REQUEST["txtname"]) && $_REQUEST["txtname"]!="" ){
		$conidition.=" AND( a.crew_name like '%" .addslashes($_REQUEST["txtname"])."%')";
	}
	
	
$selQry="SELECT a.*,DATENAME(month,sign_off_date) 'Month'  FROM ".DEBRIEFPLANNER." a   

  where  a.stat='1' $conidition ";
$getlvlResArr=showDBData( $conn, $selQry );
	

//echo "vijay";

//Enter the headings of the excel columns
$contents="No.,Seafarer Name,Sign Off Date,Rank,Crew code,Vessel,Vessel Type,DOC,Reviewer,Owner,1. Do you have social get togethers onboard Was there good harmony onboard,2. Are you aware of the Mental wellness program and `We team services` ?,3. Have you witnessed or faced any insult physical abuse sexual harassment or threat from Seniors colleagues or subordinates onboard,4. Are you happy with the internet services onboard,5. Did you have sufficient spares and stores supplied to your vessel in order to run it efficiently,6. Do you feel comfortable to approach your seniors  office support team whenever you may need assistance,7. Were you happy with the quality of food onboard Are you happy with the services of Ocean Gourmet,Remarks,Status Open Close,Welfare Officer Name\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
	$i=$iCount+1;
$contents.=$i.",";
$contents.=trim($getlvlResArr[$iCount]['name']).",";
$contents.=trim(get_date($getlvlResArr[$iCount]["sign_off_date"])).",";
$contents.=$getlvlResArr[$iCount]['rnk'].",";
$contents.=$getlvlResArr[$iCount]['code'].",";
$contents.=$getlvlResArr[$iCount]['vssl'].",";
$contents.=$getlvlResArr[$iCount]['vssl_typ'].",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['doc'])).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['reviewer'])).",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['owner'])).",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q1']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q2']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q3']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q4']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q5']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q6']].",";
$contents.=$remark_arr[$getlvlResArr[$iCount]['q7']].",";
$contents.=str_replace(array("\r", "\n",","),"",trim($getlvlResArr[$iCount]['rmk'])).",";
$contents.=$status_arr[$getlvlResArr[$iCount]['status']].",";
$contents.=$name_arr[$getlvlResArr[$iCount]['wel_nme']].",";
$contents.=$getlvlResArr[$iCount]['vendor_name']."\n";


}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=debrief_data-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["txtrnk"]) && $_REQUEST["txtrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["txtrnk"])."')";
	}
	
	
	if(isset($_REQUEST["txtwt"]) && $_REQUEST["txtwt"]!="" ){
		$conidition.=" AND( a.wel_nme = '" .($_REQUEST["txtwt"])."')";
	}
	if(isset($_REQUEST["txttag"]) && $_REQUEST["txttag"]!="" ){
		$conidition.=" AND( a.tag = '" .($_REQUEST["txttag"])."')";
	}
	
	if(isset($_REQUEST["txtss"]) && $_REQUEST["txtss"]!="" ){
		if($_REQUEST["txtss"]=="NULL"){
		$conidition.=" AND( a.status  is NULL)";
		}else{
		$conidition.=" AND( a.status = '" .($_REQUEST["txtss"])."')";
		}
	}
	
	if(isset($_REQUEST["selpic"]) && $_REQUEST["selpic"]!="" ){
		$conidition.=" AND( Month(a.sign_off_date) = '" .($_REQUEST["selpic"])."')";
	}
	
	if(isset($_REQUEST["txtname"]) && $_REQUEST["txtname"]!="" ){
		$conidition.=" AND( a.name like '%" .addslashes($_REQUEST["txtname"])."%')";
	}
	
	if(isset($_REQUEST["txtvssl"]) && $_REQUEST["txtvssl"]!="" ){
		$conidition.=" AND( a.vssl = '" .($_REQUEST["txtvssl"])."')";
	}
	
	
	
	
	
	
	

}
$selQry="SELECT top 2000 a.*,DATENAME(month,sign_off_date) 'Month'  FROM ".DEBRIEFPLANNER." a   

  where  a.stat=1 and a.source!=5 and a.source!=6 $conidition order by sign_off_date desc ";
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
<link rel="icon" type="image/ico" href="./images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
<script>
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
												<td align="left"><b>De-breifing Tracker </b></td>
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
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Welfare Team</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="txtwt" name="txtwt" id="txtwt"  >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query6);$vdcount++){   ?>                                            <option value="<?php echo attr($query6[$vdcount]['id']); ?>" <?php if($query6[$vdcount]['id']==$_REQUEST['txtwt'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="txtrnk" name="txtrnk" id="txtrnk" multiple >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query5);$vdcount++){   ?>                                            <option value="<?php echo attr($query5[$vdcount]['rnk']); ?>" <?php if($query5[$vdcount]['rnk']==$_REQUEST['txtrnk'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vdcount]['rnk']; ?></option>                                            <?php    } ?>
													</select ></td>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Status</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="txtss" name="txtss" id="txtss"  >
													  <option value="">Select </option>
													  <option value="NULL" <?php if($_REQUEST['txtss']=="NULL" ){?> selected="selected" <?php }?> >New</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query7);$vdcount++){   ?>                                            <option value="<?php echo attr($query7[$vdcount]['id']); ?>" <?php if($query7[$vdcount]['id']==$_REQUEST['txtss'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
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
																		<td width="9%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
																			<td width="3%" align="left" valign="middle" class="add_title">:</td>
																			<td width="28%" align="left" valign="middle"><input type="text" id="txtname" name="txtname" value="<?php echo h(\$_REQUEST['txtname']);?>" ></td>
																		<td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="txtvssl" name="txtvssl" id="txtvssl" >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query4);$vdcount++){   ?>                                            <option value="<?php echo attr($query4[$vdcount]['vssl']); ?>" <?php if($query4[$vdcount]['vssl']==$_REQUEST['txtvssl'] ){?> selected="selected" <?php }?> ><?php echo $query4[$vdcount]['vssl']; ?></option>                                            <?php    } ?>
													</select ></td>

																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Tag</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="txttag" name="txttag" id="txttag" >
													  <option value="">Select </option>
													  <?php  
														  for($vycount=0;$vycount<count($query10);$vycount++){   ?>                                            <option value="<?php echo attr($query10[$vycount]['name']); ?>" <?php if($query10[$vycount]['name']==$_REQUEST['txttag'] ){?> selected="selected" <?php }?> ><?php echo $query10[$vycount]['name']; ?></option>                                            <?php    } ?>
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
																			<td width="3%" align="left" valign="middle" class="table_th">Seafarer Name</td>
																			<td width="3%" align="left" valign="middle" class="table_th">Signoff Date</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Rank </td>
																			<td width="9%" align="left" valign="middle" class="table_th">Crew code</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Vessel</td>
																			<td width="7%" align="left" valign="middle" class="table_th">Vessel Type</td>
																			<td width="7%" align="left" valign="middle" class="table_th">DOC </td>
																			
																			<td width="7%" align="left" valign="middle" class="table_th">Tag</td>
																			<td width="9%" align="left" valign="middle" class="table_th">Owner</td>
																			
																			
																			
																			<td width="7%" align="left" valign="middle" class="table_th">1. Do you have social get togethers onboard? Was there good harmony onboard?</td>
								<td width="7%" align="left" valign="middle" class="table_th">2. Are you aware of the Mental wellness program and `We team services` ? </td>
								<td width="7%" align="left" valign="middle" class="table_th">3. Have you witnessed or faced any insult, physical abuse, sexual harassment or threat from Seniors / colleagues or subordinates onboard? </td>
								<td width="7%" align="left" valign="middle" class="table_th">4.	Are you happy with the internet services onboard?</td>
								<td width="7%" align="left" valign="middle" class="table_th">5. Did you have sufficient spares and stores supplied to your vessel in order to run it efficiently?</td>
								<td width="7%" align="left" valign="middle" class="table_th">6.	Do you feel comfortable to approach your seniors / office support team whenever you may need assistance?</td>
								<td width="7%" align="left" valign="middle" class="table_th">7.	Were you happy with the quality of food onboard? Are you happy with the services of Ocean Gourmet?</td>
<td width="7%" align="left" valign="middle" class="table_th">Remarks
</td>
<td width="7%" align="left" valign="middle" class="table_th">Status(Open/Close)
</td>
<td width="7%" align="left" valign="middle" class="table_th">Welfare Officer Name
</td>
<td width="7%" align="left" valign="middle" class="table_th">Date
</td>											
<td width="7%" align="left" valign="middle" class="table_th">Actions
</td>								
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left"  valign="middle" class="table_td"><?php echo $getlvlResArr[$iCount]["name"];?></td>
																			<td align="left"  valign="middle" class="table_td"><?php echo get_date($getlvlResArr[$iCount]["sign_off_date"]); ?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rnk"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["code"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo $getlvlResArr[$iCount]["vssl"];  ?></td>
																			<td align="left" valign="middle" class="table_td"><?php echo stripslashes($getlvlResArr[$iCount]["vssl_typ"]);  ?> </td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["doc"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ($getlvlResArr[$iCount]["tag"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["owner"]));?></td>
																			
																			<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q1'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
																			</td>
																			<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q2'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select >
																			</td>


<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q3'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>


<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q4'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>


<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q5'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>

<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q6'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
<td  valign="middle" class="table_td" ><select class="txtq1" name="txtq1" id="txtq1" disabled >
													  <option value="">Select </option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query8);$vdcount++){   ?>                                            <option value="<?php echo attr($query8[$vdcount]['id']); ?>" <?php if($query8[$vdcount]['id']==$getlvlResArr[$iCount]['q7'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>

<td  valign="middle" class="table_td" ><?php echo $getlvlResArr[$iCount]["rmk"];?></td>



																			
													
																			<td width="7%" align="center"  valign="middle" class="table_td"><select class="txtstatus" name="txtstatus" id="txtstatus"  disabled>
													  <option value="">Select </option>
													  <?php  
														  for($vbcount=0;$vbcount<count($query7);$vbcount++){   ?>                                            <option value="<?php echo attr($query7[$vbcount]['id']); ?>" <?php if($query7[$vbcount]['id']==$getlvlResArr[$iCount]['status'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vbcount]['name']; ?></option>                                            <?php    } ?>
													</select > </td>
																				
		<td  valign="middle" class="table_td" >
			<select class="txtwel" name="txtwel" id="txtwel"  disabled>
													  <option value="">Select </option>
													  <?php  
														  for($vbwcount=0;$vbwcount<count($query6);$vbwcount++){   ?>                                            <option value="<?php echo attr($query6[$vbwcount]['id']); ?>" <?php if($query6[$vbwcount]['id']==$getlvlResArr[$iCount]['wel_nme'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vbwcount]['name']; ?></option>                                            <?php    } ?>
													</select >
	
<?php  $id=enc($getlvlResArr[$iCount]["id"]);?></td>	
					<td align="left"  valign="middle" class="table_td"><?php echo get_date($getlvlResArr[$iCount]["edit_on"]); ?></td>
					<td width="7%" align="center"  valign="middle" class="table_td">
					
					
																			     
																			    <a href="edit_debrief_plnr.php?id=<?php echo $id; ?>" target="_blank">Edit</a> 
                                                                                
					
					</td>														
																			
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="20" align="center" height="50" class="table_th">No Records</td>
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
			window.location="debrief_plnr.php";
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
					url: "deajax.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						//window.location.reload(true);
					}
				});
			});	
			
			$('.selwf').change(function(){
				$.ajax({
					url: "deajax1.php",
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
					url: "deajax2.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
						//window.location.reload(true);
					}
				});
			});

			$('.selrmk').change(function(){
				$.ajax({
					url: "deajax3.php",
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
	
</body>
</html>
