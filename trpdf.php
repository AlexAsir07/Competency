<?php 
        ob_start(); 
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

$cand_id=$_REQUEST['id'];
//$cand_id=1240;
	if($cand_id>50000){
						 $selQry121="SELECT   a.c_id,a.crew_id,a.crew_name,a.lastname,b.rank  FROM ".CREWDATA."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$cand_id."'  ";
						$query121=showDBData( $conn, $selQry121 );
	
	}else{
						 $selQry121="SELECT   a.c_id,a.crew_id,a.crew_name,a.lastname,b.rank  FROM ".CREWVIEW."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$cand_id."'  ";
						$query121=showDBData( $conn, $selQry121 );
						
						}
   ?> 
   <page backtop="10mm" backbottom="1mm" backleft="5mm" backright="5mm"> 
        <page_header> 
			<table  border="0"  style="margin-left:2m;margin-right:2m;width:200mm">
				<tr>
					<td align="center" style="  font-size:8px; width:4mm;"></td>
					<td style="width:10mm;vertical-align:top"  ><img src="images/bk_sy_logo.jpg" height="36" width="39"/></td>
					<td  align="center" style=" font-family:Arial, Helvetica, sans-serif; font-size:14px; font-weight:bold;width:140mm;">RECORD OF TRAINING </td>
					<td align="right" style="  font-size:9px; width:35mm;">Synergy Maritime Recruitment<br> Services Pvt. Ltd. Chennai </td>
					<td align="center" style="  font-size:8px; width:2mm;"></td>
				</tr>
				<tr>
					<td  colspan="2" style="font-family:Arial, Helvetica, sans-serif; font-size:17px; font-weight:bold" align="center">&nbsp;</td>
				</tr>
		</table>
        </page_header> 
        <page_footer> 
			<table height="31" style="width:200mm"   >
				<tr >
					<td  style="width:3mm;font-size:10px;" >&nbsp;</td>
					<td  style="width:30mm;font-size:10px;" >&nbsp; Form: M39 </td>
					<td style="width:130mm" >&nbsp;</td>
					<td  align="right" style="font-size:8px;color:#FF6600;width:30mm;padding-bottom:0px;">Rev: 0&nbsp;<br>
				  Date: 02 Jan 2017 &nbsp;</td>
				</tr>
		</table>
        </page_footer> 
   
			<table      style="border: 1px solid black;width:220mm">
			
				<tr>
					<td >
						<table  style="width:220mm" >
							<tr>
							<td width="169" height="36"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;width:20mm">Crew Code </td>
							<td width="236"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;width:35mm;text-decoration:underline;"><?php echo $query121[0]['crew_id']; ?></td>
							<td width="146"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;width:20mm">Name</td>
							<td width="260"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;width:35mm;text-decoration:underline;"><?php echo $query121[0]['crew_name'].'  '.$query121[0]['lastname']; ?></td>
							</tr>
							<tr>
							<td height="25"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;">Rank</td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;text-decoration:underline;"><?php echo $query121[0]['rank']; ?></td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;">Vessel Name </td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;text-decoration:underline;"></td>
							</tr>
							<tr>
							<td colspan="4">&nbsp;</td>
							</tr>
						
					  </table>
						<table  style="border: 1px solid black;width:220mm" >
							<tr>
								<td style="width:187mm"><b>List of Training to be completed before joining Ship:</b></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
							</tr>				
					  </table>
				  	</td>
				</tr>
				<tr>
					<td  >
						<table height="500"   style="border: 1px solid black;width:220mm;border-collapse: collapse; table-layout:fixed; ">
						<tr  style="width:220mm">
						<td    rowspan="2" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:3mm;">#</td>
						<td    rowspan="2" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:60mm;max-width:60mm;">Identified Trainings</td>
						<td   rowspan="2" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:20mm;">Source</td>
						<td  colspan="2" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;">Status</td>
						<td   rowspan="2" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:25mm;">Uploaded inShipPalm </td>
						<td   rowspan="2" align="center" valign="middle"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:45mm">Deviations/Remarks</td>
						</tr>
						<tr bgcolor="#FFFFFF">
						<td  height="32" align="center"  style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:5mm">Compeleted</td>
						<td align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:bold;border: 1px solid black;width:5mm">Not Compeleted </td>
						</tr>
					
						<?php  
							if($cand_id>50000){

							$selQry="SELECT a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.des FROM
						 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWDATA." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.c_id=t3.c_id and t4.type='A' where t2.stat='A' and t1.c_id='".$cand_id."'    
						 ) a
						union
						SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.des FROM
						 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type  and t4.c_id=t3.c_id and t4.type='C' where t2.stat='A'   and t1.c_id='".$cand_id."' 
						 ) b
						 union
						 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.des FROM
						 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,t4.title tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t4.remark des FROM ".CREWDATA." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   left join ".TRAININGFINISHED." t5 on t5.tr_id=t3.cr_id and t5.c_id=t1.c_id and t5.c_id='".$_REQUEST['id']."'  and t5.type='T' where t1.c_id='".$cand_id."' and t3.type in ('C') ) c
						
						
						 ";

							}else{
							
							$selQry="SELECT a.c_id,a.adm_id,a.tr_id,a.vssl_id,a.tr_name,a.crew_name,a.crew_id,a.cdc_no,a.type,a.st_dt,a.ed_dt,a.fl_nme,a.fre,a.des FROM
						 (select distinct  t1.c_id,t1.adm_id,(t1.tr_id) as tr_id,t1.vssl_id,t2.app_tr tr_name,(t3.crew_name +' '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'A' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des from ".APPTRAINNEED." as t1 left join ".APPTRAIN." t2 on t1.tr_id=t2.app_tr_id left join ".CREWVIEW." t3 on t3.c_id=t1.c_id left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.tr_id and t4.v_id=t1.vssl_id and t4.c_id=t3.c_id and t4.type='A' where t2.stat='A' and t1.c_id='".$cand_id."'    
						 ) a
						union
						SELECT b.c_id,b.adm_id,b.tr_id,b.vssl_id,b.tr_name,b.crew_name,b.crew_id,b.cdc_no,b.type,b.st_dt,b.ed_dt,b.fl_nme,b.fre,b.des FROM
						 ( select distinct t1.c_id,t1.adm_id,t1.vod_id tr_id,t1.v_type vssl_id,(t2.vod_name +'  ('+CONVERT(varchar(10), t2.vod_code) +') ') tr_name,(t3.crew_name +'  '+t3.lastname) crew_name,t3.crew_id,t3.cdc_no,'C' as type,t4.st_dt,t4.ed_dt,t4.fl_nme,'' fre,'' des FROM ".VODTR." t1 left join ".VODMT." t2 on t1.vod_id=t2.vod_id  left join ".CREWDETAILS." t3 on t3.c_id=t1.c_id  left join ".TRAININGFINISHED." t4 on t4.tr_id=t1.vod_id and t4.v_id=t1.v_type  and t4.c_id=t3.c_id and t4.type='C' where t2.stat='A'   and t1.c_id='".$cand_id."' 
						 ) b
						 union
						 SELECT c.c_id,c.adm_id,c.tr_id,c.vssl_id,c.tr_name,c.crew_name,c.crew_id,c.cdc_no,c.type,c.st_dt,c.ed_dt,c.fl_nme,c.fre,c.des FROM
						 ( SELECT t1.c_id,'' adm_id,t3.cr_id tr_id,'' vssl_id,t4.title tr_name,(t1.crew_name +'  '+t1.lastname) crew_name,t1.crew_id,t1.cdc_no,'T' as type,t5.st_dt,t5.ed_dt,t5.fl_nme,t4.freq as fre,t4.remark des FROM ".CREWVIEW." t1 join ".RANKMASTER." t2 on t1.Rank=t2.id join ".TRAININGMATRIX." t3 on t2.tr_id=t3.rnk_id join ".TRAININGMATRIXDETAIL." t4 on t3.cr_id=t4.p_id   left join ".TRAININGFINISHED." t5 on t5.tr_id=t3.cr_id and t5.c_id=t1.c_id and t5.c_id='".$_REQUEST['id']."'  and t5.type='T' where t1.c_id='".$cand_id."' and t3.type in ('C') ) c
						
						
						 ";
						 }
						 //echo $selQry;
						$query=showDBData( $conn, $selQry ); 
						 for($icount=0;$icount<21;$icount++) { ?>
						<tr bgcolor="#FFFFFF" height="18">
							<td height="18"  style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;"><?php echo $icount+1; ?> </td>
							<td style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;"><?php echo wordwrap(ucwords(strtolower($query[$icount]['tr_name'])), 35, "<br />\n"); ?></td>
							<td style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;" align="center"><?php if($query[$icount]['type']=='T'){?>Training Matrix <?php } else if ($query[$icount]['type']=='A'){ ?>Appraisal  <?php } else if ($query[$icount]['type']=='C'){ ?>Competency<?php } ?></td>
						  <td style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;" align="center"><input type="checkbox" align="middle"></td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;" align="center"><input type="checkbox" align="middle"></td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;" align="center"><input type="checkbox" align="middle"></td>
							<td  style="font-family:Arial, Helvetica, sans-serif; font-size:10px; font-weight:bold;border: 1px solid black;" ></td>
						</tr>
						
						
						
						<?php }?>
						
						
						
						
						
					  </table>
				  </td>
				</tr>
				<tr>
					<td><p style="font-size:9px;">* Safety Officer Course Will Include Risk Assessment and Incident Investigation Modules</p></td>
				</tr>
				<tr>
					<td width="686" >
						<table width="723" style="margin-left:2.5%;margin-right:2.5%" >
							<tr>
								<td width="715"><b>Special Remarks:</b></td>
							</tr>
							<tr>
								<td  width="715" height="128" style="border: 1px solid black;">&nbsp;</td>
									
							</tr>
					  </table>
				  </td>
				</tr>
				<tr>
					<td width="686" >
						<table width="598" height="88" align="center">
							<tr>
								<td width="2%" height="59"></td>
								<td width="32%" >____________________<br>Seafarer`s Signature</td>
								<td width="5%">&nbsp;&nbsp;</td>
								<td width="33%">____________________<br>Training Centre</td>
								<td width="6%">&nbsp;&nbsp;</td>
								<td width="22%">____________________<br>Competency Superintendent</td>
							</tr>
							<tr>
								<td height="21" colspan="6">Date:</td>
							</tr>
					  </table>
				  </td>
				</tr>
				
		</table>
   </page> 
   <?php 
        $content = ob_get_clean(); 
        require_once('html2pdf_v4.03/html2pdf.class.php'); 
        $pdf = new HTML2PDF('P','A4','en', false, 'ISO-8859-15'); 
        $pdf->writeHTML($content); 
        $pdf->Output(); 
   ?>