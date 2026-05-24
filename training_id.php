<?PHP
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

						 $selQry121="SELECT   a.c_id,a.crew_name,a.lastname,b.rank  FROM ".CREWDATA."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$_REQUEST['id']."'  ";
						$query121=showDBData( $conn, $selQry121 );
						if($query121[0]['c_id']!=''){
							$crewname=$query121[0]['crew_name']." ".$query121[0]['lastname'];
							$crewrank=$query121[0]['rank'];

	   $selQry="SELECT a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.des,a.tt FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des,'' tt from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.type='A' where t2.stat='A' and t1.c_id='".$_REQUEST['id']."'    
	 ) a
	union
	SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.des,b.tt FROM
	 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des,'' tt FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type and t4.type='C' where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."' 
	 ) b
	 union
	 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.des,c.tt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,t4.title tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t4.remark des,t4.type tt FROM ".CREWDETAILS." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   left join ".TRAININGFINISHED." t5 on t5.tr_id=t3.cr_id  and t5.c_id='".$_REQUEST['id']."' and t5.type='T' where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C') ) c
	 
	 
	 
	 
	 ";
	// echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
	else {
	
						$selQry122="SELECT   a.c_id,a.crew_name,a.lastname,b.rank  FROM ".CREWVIEW."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$_REQUEST['id']."'  ";
						$query122=showDBData( $conn, $selQry122 );

							$crewname=$query122[0]['crew_name']." ".$query122[0]['lastname'];
							$crewrank=$query122[0]['rank'];

	
	    $selQry="SELECT a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.des,a.tt FROM
	 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des,'' tt from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.c_id=t3.c_id and t4.type='A' where t2.stat='A' and t1.c_id='".$_REQUEST['id']."'    
	 ) a
	union
	SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.des,b.tt FROM
	 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des,'' tt FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type  and t4.c_id=t3.c_id and t4.type='C' where t2.stat='A'   and t1.c_id='".$_REQUEST['id']."' 
	 ) b
	 union
	 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.des,c.tt FROM
	 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,t4.title tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t4.remark des,t4.type tt FROM ".CREWVIEW." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   left join ".TRAININGFINISHED." t5 on t5.tr_id=t3.cr_id and t5.c_id=t1.c_id and t5.c_id='".$_REQUEST['id']."'  and t5.type='T' where t1.c_id='".$_REQUEST['id']."' and t3.type in ('C') ) c
	
	
	 ";
	 //echo $selQry;
	$query=showDBData( $conn, $selQry ); 
	}
function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}
function get_date1($date,$month){

if($date==NULL) {
  return ""; 
  } else {
  	if($month=='' || $month=='NA'){
		return "No Due date";
	}else{
		$n_d=date_format($date, 'Y-m-d');
	
			//return $n_d;
		//$vk=strtotime("+5 months", ($date));
		//return $vk;
	   //return date_format($vk, 'd/m/Y');
	   $effectiveDate = date('d/m/Y', strtotime("+$month months", strtotime($n_d)));
	   return $effectiveDate;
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
								<td width="20%"><b>Name : <?php echo $crewname; ?></b></td>
								<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Training Identified List </td>
								<td width="20%"><b>Rank : <?php echo $crewrank; ?></b></td>
								<td width="5%"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>">Home</a></td>
							</tr>
							<tr>
								<td colspan="9" align="right"><a href="trpdf.php?id=<?php echo h(\$_REQUEST['id']);?>" target="_blank"><img src="images/pdf.png" width="25px;" height="25px;"></a></td>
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
					<th width="25%">Training Identified</th>
					<th width="10%">Type</th>
					<th width="25%">Description</th>
					<th width="15%">Source</th>
					<th width="5%">Frequency</th> 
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
					<td ><?php echo $query[$icount]['tt']; ?></td>
					<td ><?php echo $query[$icount]['des']; ?></td>
					<td ><?php if($query[$icount]['type']=='T'){?>From Training Matrix <?php } else if ($query[$icount]['type']=='A'){ ?>From Appraisal  <?php } else if ($query[$icount]['type']=='C'){ ?>From Competency<?php } ?></td>
					<td ><?php echo $query[$icount]['fre']; ?></td>
					
					
					
					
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






