<?PHP
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

						$selQry121="SELECT   c_id  FROM ".CREWDETAILS." where c_id='".$_REQUEST['id']."'  ";
						$query121=showDBData( $conn, $selQry121 );
						if($query121[0]['c_id']!=''){

	   $selQry="SELECT distinct a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.tr_dt,a.sign_off_date FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.type='A' and t4.c_id=t1.c_id left join ".APPTRAINNEEDCUM." as t5 on t5.c_id=t1.c_id where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."'   
	 ) a
	union
	SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.tr_dt,b.sign_off_date FROM
	 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type and t4.type='C' and t4.c_id=t1.c_id where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."' 
	 ) b 
	 
	 
	 
	 
	 
	 
	 ";
	//echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
	else {
	
	    $selQry="SELECT  distinct a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.tr_dt,a.sign_off_date FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.c_id=t3.c_id and t4.type='A' and t4.c_id=t1.c_id left join ".APPTRAINNEEDCUM." as t5 on t5.c_id=t1.c_id where t2.stat='A' and t1.c_id='".$_REQUEST['id']."' 
	 ) a
	union
	SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.tr_dt,b.sign_off_date FROM
	 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,t4.tr_dt,'' sign_off_date FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type  and t4.c_id=t3.c_id and t4.type='C' and t4.c_id=t1.c_id where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."' 
	 ) b
	
	
	 ";
	 //echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
	 //echo $selQry;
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
								<td width="5%"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>">Home</a></td>
							</tr>
					  </table>
					</td>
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
					<th width="5%">Reviewed Date</th>
					<th width="5%">Completed Date</th>
					<th width="5%">Target Date</th>
					<th width="5%">File</th>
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
				<tr class="valid_cl" <?php if($query[$icount]['type']=='T'){?>bgcolor="#FF7777" <?php } else if ($query[$icount]['type']=='A'){ ?>bgcolor="#95FF95" <?php } else if ($query[$icount]['type']=='C'){ ?> bgcolor="#FF9900" <?php } ?>  >
					<td ><?php echo $icount+1; ?></td>
					<td ><?php echo $query[$icount]['tr_name']; ?></td>
					<td ><?php if($query[$icount]['type']=='T'){?>From Training Matrix <?php } else if ($query[$icount]['type']=='A'){ ?>From Appraisal  <?php } else if ($query[$icount]['type']=='C'){ ?>From Competency<?php } ?></td>
					<td ><?php echo $query[$icount]['fre']; ?></td>
					<td ><?php if($query[$icount]['type']=='A'){?><input type="text" readonly=""  name="dat1" value="<?php echo get_rdate($query[$icount]['tr_id'],$query[$icount]['c_id']);?>" > <?php } ?></td>

					<td ><?php if($query[$icount]['type']!='T'){?><input type="text" class="datepicker1" id="datepicker1<?php echo $icount; ?>" name="datepicker1" value="<?php echo get_date($query[$icount]['ed_dt']);?>" > <?php } ?></td>
					<td ><?php if($query[$icount]['type']!='T'){?><input type="text" class="datepicker2" id="datepicker2<?php echo $icount; ?>" name="datepicker2" value="<?php echo get_date($query[$icount]['tr_dt']);?>" > <?php } ?></td>
					
					<td ><?php if($query[$icount]['type']!='T'){?><input type="file" name="fileToUpload" id="fileToUpload<?php echo $icount; ?>" class="fileToUpload" value="<?php echo attr($query[$icount]['fl_nme']); ?>"><span class="flnmep<?php echo $query[$icount]['tr_id'].$query[$icount]['type'];?>"> <a href="upload/<?php echo $query[$icount]['fl_nme'];?>" target="_blank"><?php echo $query[$icount]['fl_nme'];?></a></span><?php } ?></td>
					<td ><?php if($query[$icount]['type']!='T'){?><input type="submit" value="UPLOAD" class="btn-upload" />  <?php } ?></td>
					
					
					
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
					<td align="left" valign="middle" >From Training Matrix</td> 
					<td   width="2%" align="left" valign="middle"  bgcolor="#95FF95"></td> 
					<td align="left" valign="middle" >From Appraisal</td> 
					<td  width="2%" align="left" valign="middle"  bgcolor="#FF9900"></td> 
					<td align="left" valign="middle" >From Competency</td> 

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
		
	</script>
<script src="js/ajax-upload.js"></script>






