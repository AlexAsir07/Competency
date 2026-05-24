<?PHP
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

						$selQry121="SELECT   c_id  FROM ".CREWVIEW." where c_id='".$_REQUEST['id']."'  ";
						$query121=showDBData( $conn, $selQry121 );
						if($query121[0]['c_id']!=''){

	   $selQry="SELECT distinct a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.tr_dt,a.sign_off_date,a.rmk,a.tref_id,a.exp_dt FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date,t4.rmk,t4.tref_id,t4.exp_dt from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.type='A' and t4.c_id=t1.c_id left join ".APPTRAINNEEDCUM." as t5 on t5.c_id=t1.c_id where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."'   
	 ) a
	
	 
	 union
	 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.tr_dt,c.sign_off_date,c.rmk,c.tref_id,c.exp_dt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date ,t5.rmk,t5.tref_id,t5.exp_dt FROM ".CREWVIEW." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id='".$_REQUEST['id']."' and a.type='T'
    ORDER BY a.st_dt DESC
    ) AS t5
	 
	 
	  where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C') ) c
	 
	 union
	 SELECT d.c_id,d.adm_id,d.tr_id,d.vssl_id,d.tr_name,d.crew_name,d.crew_id,d.cdc_no,d.type,d.st_dt,d.ed_dt,d.fl_nme,d.fre,d.tr_dt,d.sign_off_date,d.rmk,d.tref_id,d.exp_dt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'C1' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date ,t5.rmk,t5.tref_id,t5.exp_dt FROM ".CREWVIEW." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id='".$_REQUEST['id']."' and a.type='C1'
    ORDER BY a.st_dt DESC
    ) AS t5
	   where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C1') ) d
	 
	 
	 
	 ";
	//echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
	else {
	
	    $selQry="SELECT  distinct a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.tr_dt,a.sign_off_date,a.rmk,a.tref_id,a.exp_dt FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date,t4.rmk,t4.tref_id,t4.exp_dt from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWDATA." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.c_id=t3.c_id and t4.type='A' and t4.c_id=t1.c_id left join ".APPTRAINNEEDCUM." as t5 on t5.c_id=t1.c_id where t2.stat='A' and t1.c_id='".$_REQUEST['id']."' 
	 ) a
	
	 union
	 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.tr_dt,c.sign_off_date,c.rmk,c.tref_id,c.exp_dt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date,t5.rmk,t5.tref_id,t5.exp_dt FROM ".CREWDATA." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id='".$_REQUEST['id']."' and a.type='T'
    ORDER BY a.st_dt DESC
    ) AS t5  where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C') ) c
	
	
		 union
	 SELECT d.c_id,d.adm_id,d.tr_id,d.vssl_id,d.tr_name,d.crew_name,d.crew_id,d.cdc_no,d.type,d.st_dt,d.ed_dt,d.fl_nme,d.fre,d.tr_dt,d.sign_off_date,d.rmk,d.tref_id,d.exp_dt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,(t4.title +' | '+ t4.remark +' | '+ t4.type) tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'C1' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t5.tr_dt,'' sign_off_date,t5.rmk,t5.tref_id,t5.exp_dt FROM ".CREWDATA." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   OUTER APPLY 
    (SELECT TOP 1 *
    FROM ".TRAININGFINISHED." a
    WHERE a.tr_id=t3.cr_id  and a.c_id='".$_REQUEST['id']."' and a.type='C1'
    ORDER BY a.st_dt DESC
    ) AS t5   where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C1') ) d

	 ";
	 //echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
	//echo $selQry;
	
	
if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){

	
	
	

//Enter the headings of the excel columns
$contents="S.no,Seafarer Name,Code,Training Identified,Source,Duration,Reviewed Date,Completed Date,Target Date\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($query);$iCount++){

	if($query[$iCount]['type']=='T'){
		$tsr="From Training Matrix ";
	} else if ($query[$iCount]['type']=='A'){ 
		$tsr="From Appraisal"; 
	} else if ($query[$iCount]['type']=='C'){
		$tsr="From Competency";
	} 
	
$a_val=$iCount+1;

$contents.=$a_val.",";
$contents.=$query[$iCount]['crew_name'].",";
$contents.=$query[$iCount]['crew_id'].",";
$contents.=str_replace(",",":",$query[$iCount]['tr_name']).",";
$contents.=$tsr.",";
$contents.=$query[$iCount]['fre'].",";
$contents.=get_rdate($query[$iCount]['tr_id'],$query[$iCount]['c_id']).",";
$contents.=get_date($query[$iCount]['ed_dt']).",";
$contents.=get_date($query[$iCount]['tr_dt'])."\n";
}

// remove html and php tags etc.
$contents = strip_tags($contents);

//echo $contents;


//header to make force download the file
header("Content-Disposition: attachment; filename=TrainingIdentified-".date('d-m-Y H:m:s').".csv");
print $contents;
exit;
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

function ger_vssl($code){
$conn=estDBConnForcontinentalwhoswho();

$selQry55="SELECT  a.vssl_name  FROM  ".CREWVIEW." a   where  a.c_id='$code'  
union
SELECT  a.vessel vssl_name  FROM  ".CREWDATA." a   where  a.c_id='$code'
 ";
$query55=showDBData( $conn, $selQry55 );

return $query55[0]['vssl_name'];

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
	  });
	  </script>
	<style>
	.valid_cl {
	font-size:12px;
	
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
								<td width="15%"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>">Home</a> | <a href="trplaner.php?name=<?php echo h(\$_REQUEST['name']); ?>" target="_blank">Training Planner</a></td>
							</tr>
					  </table>
					</td>
				</tr>
				<tr>
																			<td align="center"><b> Crew Name : <a href='https://shippalm.synergymarinegroup.com/shippalm/shippalm/Crewing/Profile/CrewHome.aspx' target="_blank"><?php echo $query[0]['crew_name']; ?></a> |  Crew code : <?php echo $query[0]['crew_id']; ?>  |  Rank : <?php echo ger_rnk($_REQUEST['id']); ?>  |  Present/Last Vessel : <?php echo ger_vssl($_REQUEST['id']); ?> </b></td>
			  </tr>
				
				<tr>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="images/excel.jpg" height="30px;" width="30px;"/></a></td>
			  </tr>
			</table>
		</form>
		<?php   if( $query[0]['c_id']!="") {?>
		<table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
			<thead>
				<tr class="headcol" bgcolor="#F0F0F0">
					<th width="2%">S.no</th>
					<th width="35%">Training Identified</th>
					<th width="15%">Source</th>
					<th width="5%">Duration</th>
					<th width="5%">Remark</th>
					<th width="5%">Reviewed Date</th>
					<th width="5%">Completed Date</th>
					<th width="5%">Expiry Date</th>
					<th width="5%">Target Date</th>
					<th width="5%">Tr. Effectiveness</th>
					<th width="5%">Effectiveness File</th>
					<th>Profile</th>
				</tr>
			</thead>
			<?php for($icount=0;$icount<count($query);$icount++) { ?>
        <form class="frmUpload" action="" method="post">
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnc_id" id="hdnc_id" value="<?php echo attr($query[$icount]['c_id']); ?>" />
			<input type="hidden" name="hdntr_id" id="hdntr_id" value="<?php echo attr($query[$icount]['tr_id']); ?>"/>
			<input type="hidden" name="hdnv_id" id="hdnv_id" value="<?php echo attr($query[$icount]['vssl_id']); ?>"/>
			<input type="hidden" name="hdntype" id="hdntype"value="<?php echo attr($query[$icount]['type']); ?>" />
			<input type="hidden" name="hdnfl" id="hdnfl"value="<?php echo attr($query[$icount]['fl_nme']); ?>" />
			
			<tbody bgcolor="#F0F0F0" class="gridcolor">
				<tr class="valid_cl"    <?php if($query[$icount]['type']=='T'){ ?> bgcolor="#FF7777" <?php } else if ($query[$icount]['type']=='A'){ ?> bgcolor="#95FF95" <?php }  else if ($query[$icount]['type']=='C'){ ?> bgcolor="#FF9900" <?php }   else if ($query[$icount]['type']=='C1'){ ?> bgcolor="#0099FF" <?php } ?> >
					<td ><?php echo $icount+1; ?></td>
					<td ><?php echo $query[$icount]['tr_name']; ?></td>
					<td ><?php if($query[$icount]['type']=='T'){?>From Training Matrix <?php } else if ($query[$icount]['type']=='A'){ ?>From Appraisal  <?php } else if ($query[$icount]['type']=='C'){ ?>From Competency<?php } ?></td>
					<td ><?php echo $query[$icount]['fre']; ?></td>
					<td ><input type="text" class="rmk" id="rmk<?php echo $icount; ?>" name="rmk" value="<?php echo attr($query[$icount]['rmk']); ?>"  ></td>
					<td ><?php if($query[$icount]['type']=='A'){?><input type="text" readonly=""  name="dat1" value="<?php 
						if(get_rdate($query[$icount]['tr_id'],$query[$icount]['c_id'])=='01/01/1900')	 { echo ""; } else {
					
					
					echo get_rdate($query[$icount]['tr_id'],$query[$icount]['c_id']); }?>" > <?php } ?></td>

					<td ><?php if($query[$icount]['type']!='G'){?><input type="text" class="datepicker1" id="datepicker1<?php echo $icount; ?>" name="datepicker1" value="<?php 
						if(get_date($query[$icount]['ed_dt'])=='01/01/1900')	 { echo ""; } else {	
						
					echo get_date($query[$icount]['ed_dt']); }?>"  > <?php } ?></td>
					<td ><?php if($query[$icount]['type']!='K'){?><input type="text" class="datepicker3" id="datepicker3<?php echo $icount; ?>" name="datepicker3" value="<?php 
						if(get_date($query[$icount]['exp_dt'])=='01/01/1900')	 { echo ""; } else {	
						
					echo get_date($query[$icount]['exp_dt']); }?>"  > <?php } ?>
					
					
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
					
					<td ><?php if($query[$icount]['type']!='G'){?><input type="file" name="fileToUpload" id="fileToUpload<?php echo $icount; ?>" class="fileToUpload" value=""><span class="flnmep<?php echo $query[$icount]['tr_id'].$query[$icount]['type'];?>"> <a href="upload/<?php echo $query[$icount]['fl_nme'];?>" target="_blank"><?php echo $query[$icount]['fl_nme'];?></a></span><?php } ?></td>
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
		<div>
			<table width="100%"    >
				<tr>
					<td  width="2%" align="left" valign="middle"  bgcolor="#FF7777"></td> 
					<td align="left" valign="middle" >From Training Matrix (Compulsory, to be completed prior joining vessel)</td> 
					<td  width="2%" align="left" valign="middle"  bgcolor="#0099FF"></td> 
					<td align="left" valign="middle" >From Training Matrix (To complete within 1 year of joining)</td> 
					<td   width="2%" align="left" valign="middle"  bgcolor="#95FF95"></td> 
					<td align="left" valign="middle" >From Appraisal</td> 
					

				</tr>
			</table>
		</div>
</body>
</html>
	<script language="javascript" type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="training_id.php";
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
<script src="js/ajax-upload.js"></script>






