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

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}



function get_training($values){
$conn=estDBConnForcontinentalwhoswho();
$arr = explode(",", $values);
 $val=implode(",",$arr);
//$val=$values;
if($val!==""){
      $selQry420="SELECT distinct STUFF(
             (SELECT ',' + app_tr 
              FROM ".APPTRAIN." where app_tr_id in ($val)
              FOR XML PATH (''))
             , 1, 1, '')  res FROM         ".APPTRAIN." a
WHERE a.app_tr_id in ($val) ";
 $selQry4201231=showDBData( $conn, $selQry420 );
 return $selQry4201231[0]['res'];
}else{
return "";
}

//if($getlvlResArr1[0]['res']!=""){
// return $getlvlResArr1[0]['res'];
// }
// else
// {
// return "";
// }
}


$selQry5="select * from ".ADMIN." where stat='A' and usertype in ('master','padmin') and c_id not in(39,47,58,63) and fullname is not null order by fullname asc";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".RES."  ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="SELECT CASE WHEN  vssl_name   = '' THEN 'AAA- No Vessel' ELSE  vssl_name  END AS vssl_name  FROM ".CREWVIEW."  group by vssl_name  order by vssl_name asc ";
$query8=showDBData( $conn, $selQry8 );



function get_wr($values){
		$conn=estDBConnForcontinentalwhoswho();
		$selQry5="select sum(cr_ans) as tp,sum(tot) as down from ".WRANSCUM." where c_id=$values ";
		$query5=showDBData( $conn, $selQry5 );
		if($query5[0]['tp']!=''){
			$total=number_format(($query5[0]['tp']/$query5[0]['down'])*100,2);
			return $total;
		}else{
			return "No written test";
		}
}

function get_or($values){
		$conn=estDBConnForcontinentalwhoswho();
		$selQry5="select sum(ans) as tp,sum(tot) as down from ".ORALTESTANS." where c_id=$values ";
		$query5=showDBData( $conn, $selQry5 );
		if($query5[0]['tp']!=''){
			$total=number_format(($query5[0]['tp']/$query5[0]['down'])*100,2);
			return $total;
		}else{
			return "Yet to be done";
		}
}



function get_training12($values){
$conn=estDBConnForcontinentalwhoswho();
$arr = explode(",", $values);
 $val=implode(",",$arr);
//$val=$values;
	if($val!==""){
		  $selQry420="SELECT distinct STUFF(
				 (SELECT ';' + app_tr 
				  FROM ".APPTRAIN." where app_tr_id in ($val)
				  FOR XML PATH (''))
				 , 1, 1, '')  res FROM         ".APPTRAIN." a
	WHERE a.app_tr_id in ($val) ";
	 $selQry4201231=showDBData( $conn, $selQry420 );
	 return $selQry4201231[0]['res'];
	}else{
	return "";
	}
}
function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'm/d/Y');
   }
}
function get_date1($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}
function get_date2($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'M');
   }
}
function get_date3($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'Y');
   }
}

$conidition="";


if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	if($_REQUEST["selrank1"]!=""){
	$rank= implode(",",$_REQUEST["selrank1"]);
	}
	if($_REQUEST["selvssl1"]!=''){
		$vessel= implode(",",$_REQUEST["selvssl1"]);
	}
	

	if(isset($_REQUEST["selcountry"]) && $_REQUEST["selcountry"]!="" ){
		$conidition.=" AND( a.country_id = '" .($_REQUEST["selcountry"])."')";
	}
	if(isset($_REQUEST["txtcrewname"]) && $_REQUEST["txtcrewname"]!="" ){
		$conidition.=" AND( a.crew_name like '%" .addslashes($_REQUEST["txtcrewname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.add_by = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvssl"]) && $_REQUEST["selvssl"]!="" ){
		$conidition.=" AND( a.result = '" .addslashes($_REQUEST["selvssl"])."')";
	}
	
	if(isset($rank) && $rank!="" ){
		$conidition.=" AND( c.id in  (" .($rank)."))";
	}
	if(isset($_REQUEST["selvssl1"]) && $_REQUEST["selvssl1"]!='' ){
		if($_REQUEST["selvssl1"]=='AAA- No Vessel'){
			$vvsl='';
		}else{
			$vvsl=implode("','",$_REQUEST["selvssl1"]);
		}
		$conidition.=" AND( e.Vessel  in  ('" .$vvsl."'))";
	}
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( CONVERT(date,a.add_date) between '" .showDate($_REQUEST["datepicker"])."' and  '" .showDate($_REQUEST["datepicker1"])."' )";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]==""){
		$conidition.=" AND( CONVERT(date,a.add_date) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker"]==""){
		$conidition.=" AND( CONVERT(date,a.add_date) = '" .showDate($_REQUEST["datepicker1"])."')";
	}
	
        $selQry="SELECT  a.c_id,a.crew_id,a.crew_name,c.rank,a.add_by,a.add_date,a.result,b.fullname,a.cdc_no,d.vssl_name vssl_name
              FROM ".CREWDETAILS." a   left join ".RANKMASTER." c on a.Rank=c.id  left join ".ADMIN." b on  a.add_by=b.username  left join ".CREWVIEW."  d on a.c_id=d.c_id   where a.c_id !='' and a.result is not null $conidition order by a.add_date desc";
$getlvlResArr=showDBData( $conn, $selQry );
//echo "vijay";

//Enter the headings of the excel columns
$contents="Crewid,Crewname,CDC,Rank,Written test,Oral test,Result,Interviewer,Interviewed date,vessel\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
$contents.=$getlvlResArr[$iCount]['crew_id'].",";
$contents.=$getlvlResArr[$iCount]['crew_name'].",";
$contents.=$getlvlResArr[$iCount]['cdc_no'].",";
$contents.=$getlvlResArr[$iCount]['rank'].",";

$contents.=get_wr($getlvlResArr[$iCount]['c_id']).",";
$contents.=get_or($getlvlResArr[$iCount]['c_id']).",";
$contents.=$getlvlResArr[$iCount]['result'].",";
$contents.=$getlvlResArr[$iCount]['fullname'].",";
$contents.=get_date1($getlvlResArr[$iCount]['add_date']).",";
$contents.=$getlvlResArr[$iCount]['vssl_name']."\n";

}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=crewreport-".date('d-m-Y').".csv");
print $contents;
exit;
}



$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	if($_REQUEST["selrank1"]!=""){
	$rank= implode(",",$_REQUEST["selrank1"]);
	}
	if($_REQUEST["selvssl1"]!=''){
		$vessel= implode(",",$_REQUEST["selvssl1"]);
	}
	

	if(isset($_REQUEST["selcountry"]) && $_REQUEST["selcountry"]!="" ){
		$conidition.=" AND( a.country_id = '" .($_REQUEST["selcountry"])."')";
	}
	if(isset($_REQUEST["txtcrewname"]) && $_REQUEST["txtcrewname"]!="" ){
		$conidition.=" AND( a.crew_name like '%" .addslashes($_REQUEST["txtcrewname"])."%')";
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$conidition.=" AND( a.add_by = '" .($_REQUEST["selrank"])."')";
	}
	if(isset($_REQUEST["selvssl"]) && $_REQUEST["selvssl"]!="" ){
		$conidition.=" AND( a.result = '" .addslashes($_REQUEST["selvssl"])."')";
	}
	
	if(isset($rank) && $rank!="" ){
		$conidition.=" AND( c.id in  (" .($rank)."))";
	}
	if(isset($_REQUEST["selvssl1"]) && $_REQUEST["selvssl1"]!='' ){
		if($_REQUEST["selvssl1"]=='AAA- No Vessel'){
			$vvsl='';
		}else{
			$vvsl=implode("','",$_REQUEST["selvssl1"]);
		}
		$conidition.=" AND( d.vssl_name  in  ('" .$vvsl."'))";
	}
	
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!="" && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!="" ){
		$conidition.=" AND( CONVERT(date,a.add_date) between '" .showDate($_REQUEST["datepicker"])."' and  '" .showDate($_REQUEST["datepicker1"])."' )";
	}
	if(isset($_REQUEST["datepicker"]) && $_REQUEST["datepicker"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]==""){
		$conidition.=" AND( CONVERT(date,a.add_date) = '" .showDate($_REQUEST["datepicker"])."')";
	}
	if(isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker1"]!=""  && isset($_REQUEST["datepicker1"]) && $_REQUEST["datepicker"]==""){
		$conidition.=" AND( CONVERT(date,a.add_date) = '" .showDate($_REQUEST["datepicker1"])."')";
	}
	
        $selQry="SELECT  a.c_id,a.crew_id,a.crew_name,c.rank,a.add_by,a.add_date,a.result,b.fullname,a.cdc_no,d.vssl_name vssl_name
              FROM ".CREWDETAILS." a   left join ".RANKMASTER." c on a.Rank=c.id  left join ".ADMIN." b on  a.add_by=b.username  left join ".CREWVIEW."  d on a.c_id=d.c_id   where a.c_id !='' and a.result is not null $conidition order by a.add_date desc";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );
	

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
<title>COMPETENCY-KPI</title>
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
	

  });
  </script>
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
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> &nbsp;| <a href="excel/MOL List.xls" class="addlink"><em>MOLTA Seafarers</em></a></td>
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
														<table width="100%" border="0">
															<tr>
																<td width="84%" align="center">
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search </td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">Start Date </td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" > </td>
																			<td width="23%" align="left" valign="middle">End Date </td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1"  value="<?php echo h(\$_REQUEST['datepicker1']);?>"></td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">Interviewer</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><select class="selrank" name="selrank" id="selrank" >
													<option value="">Select Interviewer</option>
													<?php  
														  for($jcount=0;$jcount<count($query5);$jcount++){   ?>
													<option value="<?php echo attr($query5[$jcount]['username']); ?>" <?php if($query5[$jcount]['username']==$_REQUEST['selrank']){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['fullname']; ?></option>
													<?php    } ?>
											  </select ></td>
																			<td width="23%" align="left" valign="middle">Result</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl" >
													<option value="">Select Result</option>
													<?php  
														  for($icount=0;$icount<count($query6);$icount++){   ?>
													<option value="<?php echo attr($query6[$icount]['result']); ?>" <?php if($query6[$icount]['result']==$_REQUEST['selvssl']){?> selected="selected" <?php }?> ><?php echo $query6[$icount]['result']; ?></option>
													<?php    } ?>
											  </select ></td>
																		</tr>
																		<tr>
																			<td width="15%" height="38" align="left" valign="middle" class="table_th">Country</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="38" align="left" valign="middle" class="table_th"><select id="selcountry" name="selcountry">
													<option value="">Select Country</option>
													<option value="1" <?php if($_REQUEST['selcountry']==1){?> selected="selected" <?php }?>>India</option>
													<option value="2" <?php if($_REQUEST['selcountry']==2){?> selected="selected" <?php }?>>Philippines</option>
							</select></td>
																			<td width="23%" align="left" valign="middle">Crew name</td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><input type="text" id="txtcrewname" name="txtcrewname"  value="<?php echo h(\$_REQUEST['txtcrewname']);?>" /></td>
																		</tr>
																		<tr>
																			<td width="15%" height="142" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="34%" height="142" align="left" valign="middle" class="table_th"><select class="selrank1" name="selrank1[]" id="selrank1" multiple="multiple"  size="10">
													<option value="">Select Rank</option>
													<?php  
														  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
													<option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if(in_array($query7[$vjcount]['id'],explode(",",$rank) )){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
													<?php    } ?>
											  </select ></td>
																			<td width="23%" align="left" valign="middle">Vessel</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="26%" align="left" valign="middle"><select class="selvssl1" name="selvssl1[]" id="selvssl1" multiple="multiple"  size="10" >
													<option value="">Select Vessel</option>
													<?php  
														  for($vicount=0;$vicount<count($query8);$vicount++){   ?>
													<option value="<?php if($query8[$vicount]['vssl_name']==''){echo 0;}else{echo $query8[$vicount]['vssl_name'];} ?>" <?php if(in_array($query8[$vicount]['vssl_name'],explode(",",$vessel))){?> selected="selected" <?php }?> ><?php echo $query8[$vicount]['vssl_name']; ?></option>
													<?php    } ?>
											  </select ></td>
																		</tr>
																		<tr>
																			<td align="left" colspan="6" valign="middle"><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Hold down the Ctrl (windows) / Command (Mac) button to select multiple options.</em></span></td>
																		</tr>
																		<tr>
																				<td height="40" colspan="6" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Submit" />
																			&nbsp;&nbsp;&nbsp;
																			<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																			</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" align="center" >
																	<table width="100%">
																	<?php if($getlvlResArr[0]["c_id"]!=""){ ?>
																		<tr>
																			<td align="right">Total Crew Count: <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>
																	<table width="100%" border="1" >
																		<tr>
																			<td width="5%"  align="left" valign="middle" class="table_th">No.</td>
																			<td width="5%" align="left" valign="middle" class="table_th">Crew ID</td>
																			<td width="15%" align="left" valign="middle" class="table_th">Crew name</td>
																			<td width="14%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width="20%" align="left" valign="middle" class="table_th">Result</td>
																			<td width="13%" align="left" valign="middle" class="table_th">Interviewer</td>
																			<td width="8%" align="left" valign="middle" class="table_th">SelectedOn</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Vessel</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Actions</td>
																		</tr>
																		<?php
																		
																		if($getlvlResArr[0]["c_id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td  align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_id"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_name"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["result"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo $getlvlResArr[$iCount]["fullname"];?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo get_date($getlvlResArr[$iCount]["add_date"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo ucfirst(strtolower($getlvlResArr[$iCount]["vssl_name"]));?></td>
																			<td  valign="middle" class="table_td" align="center"> <a href="a-page.php?id=<?php echo $getlvlResArr[$iCount]['c_id']?>" target="_blank">View</a></td>
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="9" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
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
			window.location="kpicrew.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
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
