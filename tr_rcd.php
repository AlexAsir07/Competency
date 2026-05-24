<?PHP
error_reporting(0);
ini_set('memory_limit', '512M');
ini_set('max_execution_time',6000);
$access_arr=array(100,3,87,160);

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();



	
	
$selQry6="select * from ".TRAININGMATRIXDETAIL." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A'  order by rank asc ";
$query7=showDBData( $conn, $selQry7 );

$selQry77="select distinct vessel_type from ".CREWTRDATA." where vessel_type!=''  order by vessel_type asc ";
$query77=showDBData( $conn, $selQry77 );

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

function get_date($date){

if($date==NULL ) {
  return ""; 
  } else {
  	$dat=date_format($date, 'Y-m-d');
		if($dat=='1900-01-01'){
			return "";
		}else{
		   return date_format($date, 'd/m/Y');
	   }
  }
}
function get_rdate($tr_id,$c_id){
$conn=estDBConnForcontinentalwhoswho();
 $selQry55="SELECT  b.tr_id,b.r_ed_date  FROM  ".APPTRAINNEEDCUM." b where  b.c_id='$c_id'  order by r_ed_date desc ";
$query55=showDBData( $conn, $selQry55 );
	for($i=0;$i<count($query55);$i++){
	$arr = explode(",", $query55[$i]['tr_id']);
		if(in_array($tr_id,$arr)){
		$r_val=$query55[$i]['r_ed_date'];
			if($r_val!=''){
			return date_format($r_val,'d/m/Y');
			exit;
			}else{
			return "";
			exit;
			}
		
		
		}

	}
}
function ger_rnk($code){
$conn=estDBConnForcontinentalwhoswho();

$selQry55="SELECT  b.rank  FROM  ".CREWVIEW." a left join ".RANKMASTER."  b on a.rank = b.id  where  a.c_id='$code'  
union
SELECT  b.rank  FROM  ".CREWDATA." a left join ".RANKMASTER."  b on a.rank = b.id  where  a.c_id='$code'
 ";
$query55=showDBData( $conn, $selQry55 );

return $query55[0]['rank'];

}

//function ger_type($code){
//$conn=estDBConnForcontinentalwhotwo();
//
//$selQry55="select top 1 vesseltype from vwCrewServiceRecords where crewxid=$code and companyname like '%synergy%'   order by fromdate desc
//
// ";
//$query55=showDBData( $conn, $selQry55 );
//
//return $query55[0]['vesseltype'];
//
//}
//
//function ger_vssl($code){
//$conn=estDBConnForcontinentalwhotwo();
//
//$selQry55="SELECT  vessel  FROM  vwcrewlist    where id=$code
// ";
//$query55=showDBData( $conn, $selQry55 );
//
//return $query55[0]['vessel'];
//
//}
//
//
//function ger_phone($code){
//$conn=estDBConnForcontinentalwhotwo();
//
//$selQry55="SELECT  top 1 Mobile  FROM  vwcrewlist    where id=$code
// ";
//$query55=showDBData( $conn, $selQry55 );
//
//return $query55[0]['Mobile'];
//
//}
//
//function ger_mail($code){
//$conn=estDBConnForcontinentalwhotwo();
//
//$selQry55="SELECT top 1 email  FROM  vw_Crew    where id=$code
// ";
//$query55=showDBData( $conn, $selQry55 );
//
//return $query55[0]['email'];
//
//}


$conidition="";
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){
	
	

	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$rank= implode(",",$_REQUEST["selrank"]);
		$conidition.=" AND( t2.id in  (" .($rank)."))";
	}
	if(isset($_REQUEST["selcr"]) && $_REQUEST["selcr"]!="" ){
		$course= implode(",",$_REQUEST["selcr"]);
		$conidition.=" AND( t4.p_id in  (" .($course)."))";
	}
	if(isset($_REQUEST["selvssltyp"]) && $_REQUEST["selvssltyp"]!="" ){
		$vessel= implode("','",$_REQUEST["selvssltyp"]);
		$conidition.=" AND( t1.vessel_type in  ('" .$vessel."'))";
	}
	
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!=""){
		$conidition.=" AND ( t1.crew_name+ ' ' +LTRIM(t1.lastname) LIKE '%".$_REQUEST["txtcrwname"]."%')";
	}
	if(isset($_REQUEST["txtcrwcode"]) && $_REQUEST["txtcrwcode"]!="" ){
		$conidition.=" AND( t1.crew_id like '%" .addslashes($_REQUEST["txtcrwcode"])."%')";
	}
	if(isset($_REQUEST["txtstatee"]) && $_REQUEST["txtstatee"]!="" ){
		$conidition.=" AND( t1.statename like '%" .addslashes($_REQUEST["txtstatee"])."%')";
	}
	if(isset($_REQUEST["txtcite"]) && $_REQUEST["txtcite"]!="" ){
		$conidition.=" AND( t1.cityname like '%" .addslashes($_REQUEST["txtcite"])."%')";
	}


	if(isset($_REQUEST["txttsfr"]) && $_REQUEST["txttsfr"]!="" && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]!="" ){
		$conidition.=" AND( t5.tr_dt between '" .showDate($_REQUEST["txttsfr"])."' and  '" .showDate($_REQUEST["txttsto"])."' )";
	}
	if(isset($_REQUEST["txttsfr"]) && $_REQUEST["txttsfr"]!=""  && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]==""){
		$conidition.=" AND( t5.tr_dt = '" .showDate($_REQUEST["txttsfr"])."')";
	}
	if(isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]!=""  && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsfr"]==""){
		$conidition.=" AND( t5.tr_dt = '" .showDate($_REQUEST["txttsto"])."')";
	}
	
	if(isset($_REQUEST["txtcdfr"]) && $_REQUEST["txtcdfr"]!="" && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]!="" ){
		$conidition.=" AND( t5.ed_dt between '" .showDate($_REQUEST["txtcdfr"])."' and  '" .showDate($_REQUEST["txtcdto"])."' )";
	}
	if(isset($_REQUEST["txtcdfr"]) && $_REQUEST["txtcdfr"]!=""  && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]==""){
		$conidition.=" AND( t5.ed_dt = '" .showDate($_REQUEST["txtcdfr"])."')";
	}
	if(isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]!=""  && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdfr"]==""){
		$conidition.=" AND( t5.ed_dt = '" .showDate($_REQUEST["txtcdto"])."')";
	}
	
	
}

	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by c.ed_dt desc ";
	}

	
	     $selQry="
	  SELECT   top 1000 c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.tr_dt,c.sign_off_date,c.rmk,c.tref_id,c.exp_dt,c.flight,c.accom,c.cab,c.pjf,c.sr_offr,c.vssl_name,c.status,c.mobile,c.email,c. vessel_type,c.lt_sg_dt,c.statename,c.cityname FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date ,t5.rmk,t5.tref_id,t5.exp_dt,t5.flight,t5.accom,t5.cab,t5.pjf,t5.sr_offr,t1.vssl_name,t1.status,t1.mobile,t1.email,t1.vessel_type,t1.lt_sg_dt,t1.statename,t1.cityname FROM ".CREWTRDATA." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id=t1.c_id and a.type in ('T','C1')
    ORDER BY a.st_dt DESC
    ) AS t5
	 
	 
	  where  t3.type in ('C','C1') and t1.active='active'  and t1.status !='Not Known'
and t1.crew_id not like '%ext%'
 and  t1.crew_id not like '%syn%' and t1.crew_id not like '%ph%'
 and t1.crew_id not like '%mm%' and t1.crew_id not like '%c%'
 and t1.crew_id not like '%d%'  and t1.crew_id not like '%a%'
  and t1.crew_id not like '%v%'  and t1.crew_id not like '%s%'
   and t1.crew_id not like '%m%'  $conidition  ) c  $conidition1
	 
	 
	 
	 
	 
	 ";
	//echo $selQry;
	//exit;
	$query=showDBData( $conn, $selQry ); 	
	
	
	
if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	
$conidition="";

	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		$rank= implode(",",$_REQUEST["selrank"]);
		$conidition.=" AND( t2.id in  (" .($rank)."))";
	}
	if(isset($_REQUEST["selcr"]) && $_REQUEST["selcr"]!="" ){
		$course= implode(",",$_REQUEST["selcr"]);
		$conidition.=" AND( t4.p_id in  (" .($course)."))";
	}
	if(isset($_REQUEST["selvssltyp"]) && $_REQUEST["selvssltyp"]!="" ){
		$vessel= implode("','",$_REQUEST["selvssltyp"]);
		$conidition.=" AND( t1.vessel_type in  ('" .$vessel."'))";
	}
	
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!=""){
		$conidition.=" AND ( t1.crew_name+ ' ' +LTRIM(t1.lastname) LIKE '%".$_REQUEST["txtcrwname"]."%')";
	}
	if(isset($_REQUEST["txtcrwcode"]) && $_REQUEST["txtcrwcode"]!="" ){
		$conidition.=" AND( t1.crew_id like '%" .addslashes($_REQUEST["txtcrwcode"])."%')";
	}

	if(isset($_REQUEST["txttsfr"]) && $_REQUEST["txttsfr"]!="" && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]!="" ){
		$conidition.=" AND( t5.tr_dt between '" .showDate($_REQUEST["txttsfr"])."' and  '" .showDate($_REQUEST["txttsto"])."' )";
	}
	if(isset($_REQUEST["txttsfr"]) && $_REQUEST["txttsfr"]!=""  && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]==""){
		$conidition.=" AND( t5.tr_dt = '" .showDate($_REQUEST["txttsfr"])."')";
	}
	if(isset($_REQUEST["txttsto"]) && $_REQUEST["txttsto"]!=""  && isset($_REQUEST["txttsto"]) && $_REQUEST["txttsfr"]==""){
		$conidition.=" AND( t5.tr_dt = '" .showDate($_REQUEST["txttsto"])."')";
	}
	
	if(isset($_REQUEST["txtcdfr"]) && $_REQUEST["txtcdfr"]!="" && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]!="" ){
		$conidition.=" AND( t5.ed_dt between '" .showDate($_REQUEST["txtcdfr"])."' and  '" .showDate($_REQUEST["txtcdto"])."' )";
	}
	if(isset($_REQUEST["txtcdfr"]) && $_REQUEST["txtcdfr"]!=""  && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]==""){
		$conidition.=" AND( t5.ed_dt = '" .showDate($_REQUEST["txtcdfr"])."')";
	}
	if(isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdto"]!=""  && isset($_REQUEST["txtcdto"]) && $_REQUEST["txtcdfr"]==""){
		$conidition.=" AND( t5.ed_dt = '" .showDate($_REQUEST["txtcdto"])."')";
	}
	
	

	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
	$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by c.ed_dt desc ";
	}

	
	   $selQry="
	 SELECT   top 1000 c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.tr_dt,c.sign_off_date,c.rmk,c.tref_id,c.exp_dt,c.flight,c.accom,c.cab,c.pjf,c.sr_offr,c.vssl_name,c.status,c.mobile,c.email,c.vessel_type,c.lt_sg_dt,c.statename,c.cityname FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date ,t5.rmk,t5.tref_id,t5.exp_dt,t5.flight,t5.accom,t5.cab,t5.pjf,t5.sr_offr,t1.vssl_name,t1.status,t1.mobile,t1.email,t1.vessel_type,t1.lt_sg_dt,t1.statename,t1.cityname FROM ".CREWTRDATA." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id=t1.c_id and a.type in ('T','C1')
    ORDER BY a.st_dt DESC
    ) AS t5
	 
	 
	  where  t3.type in ('C','C1') and t1.active='active'  and t1.status !='Not Known'
and t1.crew_id not like '%ext%'
 and  t1.crew_id not like '%syn%' and t1.crew_id not like '%ph%'
 and t1.crew_id not like '%mm%' and t1.crew_id not like '%c%'
 and t1.crew_id not like '%d%'  and t1.crew_id not like '%a%'
  and t1.crew_id not like '%v%'  and t1.crew_id not like '%s%'
   and t1.crew_id not like '%m%'  $conidition  ) c  $conidition1
	 
	 
	 
	 
	 ";
	//echo $selQry;
	//exit;
	$query=showDBData( $conn, $selQry ); 	
	//echo "vijay";
	
	//exit;

//Enter the headings of the excel columns
$contents="S.no,Seafarer Name,Code,Rank,Statename,Cityname,Training ,Vessel,Type,Duration,Remark,Completed Date,Expiry Date,Target Date,Training Effectiveness,Flight,Accomodation,Cab,PJF,Sourcing officer\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($query);$iCount++){

	
$a_val=$iCount+1;

$contents.=$a_val.",";
$contents.=$query[$iCount]['crew_name'].",";
$contents.=$query[$iCount]['crew_id'].",";
$contents.=ger_rnk($query[$iCount]['c_id']).",";
$contents.=$query[$iCount]['statename'].",";
$contents.=$query[$iCount]['cityname'].",";
$contents.=$query[$iCount]['tr_name'].",";
$contents.=$query[$iCount]['vssl_name'].",";
$contents.=$query[$iCount]['vessel_type'].",";
$contents.=$query[$iCount]['fre'].",";
$contents.=$query[$iCount]['rmk'].",";

$contents.=get_date($query[$iCount]['ed_dt']).",";
$contents.=get_date($query[$iCount]['exp_dt']).",";
$contents.=get_date($query[$iCount]['tr_dt']).",";
$contents.=$query[$iCount]['tref_id'].",";
$contents.=$query[$iCount]['flight'].",";
$contents.=$query[$iCount]['accom'].",";
$contents.=$query[$iCount]['cab'].",";
$contents.=$query[$iCount]['pjf'].",";
$contents.=$query[$iCount]['sr_offr']."\n";
}

// remove html and php tags etc.
$contents = strip_tags($contents);

//echo $contents;


//header to make force download the file
header("Content-Disposition: attachment; filename=TrainingIdentified-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
}
	



 ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
	 <script type="text/javascript" src="js/jquery.min.js"></script>
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
	<script>
	  $(function() {
		$( ".datepicker" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});
		$( ".datepicker1" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});
		$( ".datepicker2" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});
		$( ".datepicker3" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});	
		
		$( "#txttsfr" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});
		$( "#txttsto" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});	
		
		$( "#txtcdfr" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});
		$( "#txtcdto" ).datepicker({
		 changeMonth:true,
		 changeYear:true,
		 yearRange:"-30:+30",
		 dateFormat:"dd/mm/yy"
		});	
		
	  });
	  </script>
	<style>
	.valid_cl {
	font-size:12px;
	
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
<body>
		<form name="frmstate" id="frmstate" class="form login" method="post">
  <?php echo csrf_field(); ?>
		<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
			<table width="100%" border="0">
				<tr>
					<td width="84%" align="center">
						<table width="100%" border="0">
							<tr>
								<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Training Identified List </td>
								<td width="5%"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>">Home</a></td>
							</tr>
					  </table>
					</td>
				</tr>
				<tr>
																<td width="84%" align="center">
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Window </td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Crew code </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwcode" name="txtcrwcode" value="<?php echo h(\$_REQUEST['txtcrwcode']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Crewname</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
																		</tr>
																		<?php if(in_array($_SESSION["SESS_ADMIN_ID"],$access_arr) ){?>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">State </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtstatee" name="txtstatee" value="<?php echo h(\$_REQUEST['txtstatee']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">city</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcite" name="txtcite" value="<?php echo h(\$_REQUEST['txtcite']);?>" ></td>
																		</tr>
																		<?php }?>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Rank</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank[]" id="selrank"  multiple="multiple"  size="5" >
																				<option value="">Select Rank</option>
																				<?php  
																					  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
																				<option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if(in_array($query7[$vjcount]['id'],explode(",",$rank) )){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Course</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"> <select class="selcr" name="selcr[]" id="selcr" multiple="multiple"  size="5" >
																				<option value="">Select Course</option>
																				<?php  
																					  for($vjkcount=0;$vjkcount<count($query6);$vjkcount++){   ?>
																				<option value="<?php echo attr($query6[$vjkcount]['p_id']); ?>" <?php if(in_array($query6[$vjkcount]['p_id'],explode(",",$course) )){?> selected="selected" <?php }?> ><?php echo $query6[$vjkcount]['title']; ?></option>
																				<?php    } ?>
																		  </select >
							  												</td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Target Date From</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txttsfr" name="txttsfr" value="<?php echo h(\$_REQUEST['txttsfr']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">To</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txttsto" name="txttsto" value="<?php echo h(\$_REQUEST['txttsto']);?>" ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Completed Date From</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcdfr" name="txtcdfr" value="<?php echo h(\$_REQUEST['txtcdfr']);?>" ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">To</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><input type="text" id="txtcdto" name="txtcdto" value="<?php echo h(\$_REQUEST['txtcdto']);?>" ></td>
																		</tr>
																		<tr>
																			<td width="13%" height="39" align="left" valign="middle" class="add_title">Vessel Type </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="18%" align="left" valign="middle"><select class="selvssltyp" name="selvssltyp[]" id="selvssltyp" multiple="multiple"  size="5" >
																				<option value="">Select Type</option>
																				<?php  
																					  for($vgkcount=0;$vgkcount<count($query77);$vgkcount++){   ?>
																				<option value="<?php echo attr($query77[$vgkcount]['vessel_type']); ?>" <?php if(in_array($query77[$vgkcount]['vessel_type'],explode("','",$vessel) ) ){?> selected="selected" <?php }?> ><?php echo $query77[$vgkcount]['vessel_type']; ?></option>
																				<?php    } ?>
																				
																				
																		  </select ></td>
																			<td width="9%" height="39" align="left" valign="middle" class="add_title">Sort by </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="18%" align="left" valign="middle"> <select class="selsrtnm" name="selsrtnm" id="selsrtnm"  >
																				<option value="">Select Field</option>
																				<option value="c.crew_name" <?php if($_REQUEST['selsrtnm']=="c.crew_name" ){?> selected="selected" <?php }?> >Crew Name</option>
																				<option value="c.ed_dt" <?php if($_REQUEST['selsrtnm']=="c.ed_dt" ){?> selected="selected" <?php }?> >Completed Date</option>
																				<option value="c.tr_dt" <?php if($_REQUEST['selsrtnm']=="c.tr_dt" ){?> selected="selected" <?php }?> >Target Date</option>
																				<option value="c.exp_dt" <?php if($_REQUEST['selsrtnm']=="c.exp_dt" ){?> selected="selected" <?php }?> >Expiry Date</option>

																		  </select >
																			  <select class="selsrtor" name="selsrtor" id="selsrtor"  >
                                                                                <option value="">Select Sort</option>
																				<option value="asc" <?php if($_REQUEST['selsrtor']=="asc" ){?> selected="selected" <?php }?> >ASCENDING ORDER</option>
																				<option value="desc" <?php if($_REQUEST['selsrtor']=="desc" ){?> selected="selected" <?php }?>>DESCENDING ORDER</option>

                                                                              </select >							  												</td>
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
				  <td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
			  </tr>
			</table>
		</form>
		<?php   if( $query[0]['c_id']!="") {?>
		<table width="100%" border="1" id="customers"  >
			<thead>
				<tr >
					<th width="2%">S.no</th>
					<th width="15%" >Crew Code | Name</th>
					<th width="5%">Rank</th>
					<?php if(in_array($_SESSION["SESS_ADMIN_ID"],$access_arr) ){?>
					<th width="5%">Contact</th>
					<th width="5%">Residence</th>
					<?php }?>
					<th width="35%">Training Identified</th>
					<th width="5%">Vessel</th>
					<th width="5%">Type</th>
					<th width="5%">Duration</th>
					<th width="5%">Remark</th>
					<th width="5%" >Completed Date</th>
					<th width="5%" >Expiry Date</th>
					<th width="5%">Target Date</th>
					<th width="5%">Tr. Effectiveness</th>
					<th width="5%">Effectiveness File</th>
					<th width="5%">Flight</th>
					<th width="5%">Accomodation</th>
					<th width="5%">Cab</th>
					<th width="5%">PJF</th>
					<th width="5%">Sourcing officer</th>
					<th>Profile</th>
				</tr>
			</thead>
			<?php for($icount=0;$icount<count($query);$icount++) { 

//echo date_format($query[$icount]['ed_dt'], 'Y-m-d');
						if(get_date($query[$icount]['ed_dt'])!=NULL  ){
						if((get_date($query[$icount]['exp_dt'])=='01/01/1900' || get_date($query[$icount]['exp_dt'])=='') && (get_date($query[$icount]['ed_dt'])!='01/01/1900') || (get_date($query[$icount]['ed_dt'])!='') )	 {
						//echo get_date($query[$icount]['ed_dt'])."vk";
						//if(get_date($query[$icount]['ed_dt'])!='01/01/1900'){	
						if($query[$icount]['fre']!=''){
						$dat=date_format($query[$icount]['ed_dt'], 'Y-m-d');
						$d = strtotime("+".$query[$icount]['fre']." months",strtotime($dat));
						 $exp_dt =  date("d/m/Y",$d);
						}else{
							 $exp_dt ="";
						}			
						//echo get_date(date("Y-m-d",$d)); 
						} else {	
						
					 $exp_dt =  get_date($query[$icount]['exp_dt']); }
					}else{
						 $exp_dt ="";
					}
					
					?>
        <form class="frmUpload" action="" method="post">
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnc_id" id="hdnc_id" value="<?php echo attr($query[$icount]['c_id']); ?>" />
			<input type="hidden" name="hdntr_id" id="hdntr_id" value="<?php echo attr($query[$icount]['tr_id']); ?>"/>
			<input type="hidden" name="hdnv_id" id="hdnv_id" value="<?php echo attr($query[$icount]['vssl_id']); ?>"/>
			<input type="hidden" name="hdntype" id="hdntype"value="<?php echo attr($query[$icount]['type']); ?>" />
			<input type="hidden" name="hdnfl" id="hdnfl" value="" />
			
			<tbody >
				  <tr >
					<td ><?php echo $icount+1; ?></td>
					<td ><?php echo $query[$icount]['crew_name']; ?> | <?php echo $query[$icount]['crew_id']; ?></td>
					<td ><?php echo  ger_rnk($query[$icount]['c_id']); ?></td>
					<?php if(in_array($_SESSION["SESS_ADMIN_ID"],$access_arr) ){?>
					<td ><?php echo  $query[$icount]['mobile'] ." | ". $query[$icount]['email']; ?></td>
					<td ><?php echo  $query[$icount]['statename'] ." | ". $query[$icount]['cityname']; ?></td>
					<?php }?>
					<td ><?php echo $query[$icount]['tr_name']; ?></td>
					<td ><?php echo  $query[$icount]['vssl_name']; ?></td>
					<td ><?php echo  $query[$icount]['vessel_type']; ?></td>
					
					<td ><?php echo $query[$icount]['fre']; ?></td>
					<td ><input type="text" class="rmk" id="rmk<?php echo $icount; ?>" name="rmk" value="<?php echo attr($query[$icount]['rmk']); ?>"  ></td>

					<td ><?php if($query[$icount]['type']!='G'){?><input type="text" class="datepicker1" id="datepicker1<?php echo $icount; ?>" name="datepicker1" value="<?php 
						if(get_date($query[$icount]['ed_dt'])=='01/01/1900')	 { echo ""; } else {	
						
					echo get_date($query[$icount]['ed_dt']); }?>"  > <?php } ?></td>
					<td ><?php if($query[$icount]['type']!='K'){?><input type="text" class="datepicker3" id="datepicker3<?php echo $icount; ?>" name="datepicker3" value="<?php echo attr($exp_dt); ?>"  > <?php } ?>
					
					
					</td>
					<td ><?php if($query[$icount]['type']!='K'){?><input type="text" class="datepicker2" id="datepicker2<?php echo $icount; ?>" name="datepicker2" value="<?php 
						if(get_date($query[$icount]['tr_dt'])=='01/01/1900')	 { echo ""; } else {	
						
					echo get_date($query[$icount]['tr_dt']); }?>"  > <?php } ?>
					
					
					</td>
					<td>
					<select class="seloffice" name="seloffice" id="seloffice"  >
																			<option value="">Select </option>
																				
																				<option value="1" <?php  if($query[$icount]['tref_id']==1 ){?> selected="selected" <?php }?> >Sent</option>
																				<option value="2" <?php if($query[$icount]['tref_id']==2 ){?> selected="selected" <?php }?> >Received</option>
																				
																		  </select >
					</td>
					
					<td ><?php if($query[$icount]['type']!='G'){?><input type="file" name="fileToUpload" id="fileToUpload<?php echo $icount; ?>" class="fileToUpload" value="<?php echo attr($query[$icount]['fl_nme']); ?>"><span class="flnmep<?php echo $query[$icount]['tr_id'].$query[$icount]['type'];?>"> <a href="upload/<?php echo $query[$icount]['fl_nme'];?>" target="_blank"><?php echo $query[$icount]['fl_nme'];?></a></span><?php } ?></td>
					
					<td ><input type="text" class="flght" id="flght<?php echo $icount; ?>" name="flght" value="<?php echo attr($query[$icount]['flight']); ?>"  ></td>
					<td ><input type="text" class="acco" id="acco<?php echo $icount; ?>" name="acco" value="<?php echo attr($query[$icount]['accom']); ?>"  ></td>
					<td ><input type="text" class="cab" id="cab<?php echo $icount; ?>" name="cab" value="<?php echo attr($query[$icount]['cab']); ?>"  ></td>
					<td ><input type="text" class="pjf" id="rmk<?php echo $icount; ?>" name="pjf" value="<?php echo attr($query[$icount]['pjf']); ?>"  ></td>
					<td ><input type="text" class="sroff" id="sroff<?php echo $icount; ?>" name="sroff" value="<?php echo attr($query[$icount]['sr_offr']); ?>"  ></td>
					
					
					<td ><?php if($query[$icount]['type']!='G'){?><input type="submit" value="UPLOAD" class="btn-upload" />  <?php } ?></td>
					
					
					
				</tr>
			</tbody>
			</form>
			<?php } ?>
		</table><?php }else { ?>
		<table class="vtable"  width="100%"   style="border:0.2px thin #F0F0F0; background:none;"  >
			<tr><td align="center" valign="middle" style="color:#FFFFFF;">No Records </td> </tr>
		</table>
		<?php } ?>
        <div class="upload-msg">		
		</div>
		
</body>
</html>
	<script language="javascript" type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="tr_rcd.php";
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
function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("customers");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}

		
	</script>
<script src="js/ajax-upload1.js"></script>






