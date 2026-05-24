<?php
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
  $selqry="select a.crew_name,a.crew_id,b.rank,a.cdc_no,a.result,a.re_result,f.fullname add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."' order by test_date desc) wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,e.remarks,a.lastname from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id left join   ".REMARKS." e  on a.c_id=e.c_id  left join ".ADMIN." f on  a.add_by=f.username where a.c_id='".$_REQUEST['id']."'   ";
$query=showDBData($conn,$selqry);
 $selqry1="select  top 3 c_id,retest_date,avg(convert(int,test_per)) wr_per  from   ".REWRTEST."   where  c_id='".$_REQUEST['id']."' and stat='A'  group by c_id,retest_date   order by  retest_date desc ";
$query1=showDBData($conn,$selqry1);

$selqry721="select  c_id,(SUM(ans)/sum(tot))*100 as mark  FROM ".ATTORALTESTANS." where c_id='".$_REQUEST['id']."'  group by c_id ";
$query721=showDBData($conn,$selqry721);


$selqry71="select top 3 c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by from   ".TESTDETAIL."   where  c_id='".$_REQUEST['id']."' order by ret_on desc ";
$query71=showDBData($conn,$selqry71);



$selqry11="select  top 1  a.c_id,a.or_pr,a.test_date,a.add_by,b.fullname  from   ".ORALREEVALUATION."  a left join ".ADMIN." b on  a.add_by=b.username   where  a.c_id='".$_REQUEST['id']."'  ";
$query11=showDBData($conn,$selqry11);


 $selqry2="select b.test_name,((a.cr_ans*100)/a.tot) as ans from   ".WRANSCUM." as a join ".TESTMAS." b  on a.test_id=b.test_id  where  a.c_id='".$_REQUEST['id']."'    ";
$query2=showDBData($conn,$selqry2);

$selqry3="select distinct y.id,y.c_id,y.remarks,z.fullname add_by,y.add_on from  ".REMARKS." y left join ".ADMIN." z on y.add_by=z.username where y.c_id='".$_REQUEST['id']."' and y.stat!='D' order by y.id desc ";
$query3=showDBData($conn,$selqry3);

$selqry35="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."'  and b.v_type=1 ";	
$query35=showDBData( $conn, $selqry35 );
$val_arr=array();
$val_arr1=array();
for($km=0;$km<count($query35);$km++){
	$val_arr[]=$query35[$km]['vod_code']."---->".$query35[$km]['vod_name'];
	$val_arr1[]=$query35[$km]['vod_id'];
}
$level= implode(",\n",$val_arr);
if($level=='---->'){
$level='No Trainings...';
}
$selqry38="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."' and b.v_type=2 ";	
$query38=showDBData( $conn, $selqry38 );
$val_arr2=array();
$val_arr21=array();
for($mm=0;$mm<count($query38);$mm++){
	$val_arr2[]=$query38[$mm]['vod_code']."---->".$query38[$mm]['vod_name'];
	$val_arr21[]=$query38[$mm]['vod_id'];
}
$level2= implode(",\n",$val_arr2);
if($level2=='---->'){
$level2='No Trainings...';
}
  $selqry381="select a.vod_code,a.vod_name,b.add_by,a.vod_id from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."' and b.v_type=3 ";	
$query381=showDBData( $conn, $selqry381 );
$val_arr3=array();
$val_arr31=array();
for($cm=0;$cm<count($query381);$cm++){
	$val_arr3[]=$query381[$cm]['vod_code']."---->".$query381[$cm]['vod_name'];
	$val_arr31[]=$query381[$cm]['vod_id'];
}
$level3= implode(",\n",$val_arr3);
if($level3=='---->'){
$level3='No Trainings...';
}
		  $selqry333="select a.ar_id,b.ar_name,c.rst_name,a.rmk from  ".ERECORD."  a  left join ".EAREA." b on a.ar_id=b.ar_id  left join ".ERESULT." c on a.rst_id=c.rst_id    where  a.c_id='".$_REQUEST['id']."'   and  a.stat='A'  order by a.ar_id asc  ";
	 	  $query333=showDBData( $conn, $selqry333 );


$content = "
<!doctype html>
<html>
<head>

<title>Untitled Document</title>

<style>

    
.bor{
border: 1px solid black;
height:99.5%;
background-color: white;
background-position: 50% 50%;
background-repeat:repeat;
background-attachment: fixed;
font-size: 14px;
}
.tbl1 {
    border-collapse:collapse;
	margin-left: 12px;
	margin-top: 8px;
	margin-top: 8px;
}

.tbl1 td {
    border: 1px solid black;
}
}

.tbl1 td.none {
    border-style:none;
}


#footer {
   position:absolute;
   bottom:10;
   width:100%;
   font-size:8px;
}
div.container {
   position:absolute;
   bottom:100;
    width:100%;
}

div.div1 {
	text-align:left;
    float: left;
    width: 40%;
}

div.div2 {
	text-align:right;
    float: right;
    width: 55%;
}

</style>
</head>
<body style=''>
<div class='bor'>      <table  class='table1' align='center' border='0'>          <tr>              <td width='45' valign='middle'><img src='https://competency.synergymarinegroup.com/img/sy_logo.jpg' width='45' height='45'></td>              <td align='center' ><h1>Competency Report</h1></td>          </tr>      </table><strong>&nbsp;Crew Profile:</strong>
			<table class='tbl1'>
				<tr >
					<td>Crew name</td>
					<td>".ucfirst($query[0]['crew_name'])."&nbsp;".ucfirst($query[0]['lastname'])."</td>
				</tr>
				<tr>
					<td>Rank</td>
					<td>".$query[0]['rank']."</td>
				</tr>
				<tr>
					<td>CDC No.</td>
					<td>".$query[0]['cdc_no']."</td>
				</tr>";
				if($query[0]['crew_id']!=''){
				$content.= "<tr>
					<td>Crew Code</td>
					<td>".$query[0]['crew_id']."</td>
				</tr>";}
			$content.= "
			</table>";
			
			
		if($query71[0]['c_id']==''){
		}else{
			for($icount=0;$icount<count($query71);$icount++){
			$k=$icount+1;
			if($query71[$icount]['wr_test']=='.00' ){
			}elseif($query71[$icount]['or_test']!='.00'){
    	$content.= "<br><strong>&nbsp;Previous Test Detail : </strong><br>";
    		$content.= "<strong>&nbsp;".$k.".</strong>
			<table class='tbl1'>
					<tr>
						<td>Written Test (over all)</td>
						<td>".$query71[$icount]['wr_test']."%</td>
						<td>Oral Test (over all)</td>
						<td>".$query71[$icount]['or_test']."%</td>
					</tr>
					<tr>
						<td>Written Test On</td>
						<td>".date_format($query71[$icount]['wr_date'], 'd-M-Y H:i:s')."</td>
						<td>Oral Test On</td>";
						if ($query71[$icount]['or_date']!=null){
						$content.= "<td>".  date_format($query71[$icount]['or_date'], 'd-M-Y H:i:s') ."</td>";
						}else {
						$content.= "<td></td>";
						}
						$content.= "
					</tr>
					<tr>
						<td colspan='4'>Remarks:</td>       
					</tr>
					<tr>
						<td colspan='4'>".$query71[$icount]['remark']."</td>       
					</tr>
					<tr>
						<td>Result</td>
						<td colspan='3' >".$query71[$icount]['result']."</td>
					</tr>
					<tr>
						<td>By</td>
						<td >".$query71[$icount]['res_by']."</td>
						<td >On</td>";
						if ($query71[$icount]['res_date']!=null){
						$content.= "<td >".date_format($query71[$icount]['res_date'], 'd-M-Y H:i:s')."</td>";
						}else {
						$content.= "<td></td>";
						}
						$content.= "
						
					</tr>
				</table>
	 ";
			}else{
			$content.= "<br><strong>&nbsp;Previous Test Detail : </strong><br>";
    		$content.= "<strong>&nbsp;".$k.".</strong>
			<table class='tbl1'>
					<tr>
						<td>Written Test (over all)</td>
						<td>".$query71[$icount]['wr_test']."%</td>
						<td>Written Test On</td>
						<td>".date_format($query71[$icount]['wr_date'], 'd-M-Y H:i:s')."</td>
					</tr>
					</table>
	 ";
			
			}
				}
		}
			
			
			
		if($query1[0]['c_id']==''){
		}else{
    	$content.= "<br><strong>&nbsp;Previous Test Detail : </strong><br>";
			for($icount=0;$icount<count($query1);$icount++){
			$k=$icount+1;
			{
			$content.= "<strong>&nbsp;".$k.".</strong><table class='tbl1'>
					<tr>
						<td>Written Test (over all)</td>
						<td>".$query1[$icount]['wr_per']."%</td>
						<td>Written Test On</td>
						<td>".date_format($query1[$icount]['retest_date'], 'd-M-Y H:i:s')."</td>
					</tr>
				</table>
					 ";
	 			}
				}
		}
		if($query11[0]['c_id']!=''){
		
		
    	$content.= "<br><strong>&nbsp;Previous Orals Detail : </strong><br>
				<table class='tbl1'>
					<tr>
						<td>Oral Test </td>
						<td>".substr($query11[0]['or_pr'], 0, 4)."%</td>
						<td>Oral Test On</td>
						<td>".date_format($query11[0]['test_date'], 'd-M-Y H:i:s')."</td>
					</tr>
					<tr>
						<td><strong>Result</strong></td>
						<td colspan='3' ><strong>".$query[0]['re_result']." </strong></td>
					</tr>
					<tr>
						<td>By</td>
						<td >".$query11[0]['fullname']."</td>
						<td >On</td>
						<td >".date_format($query11[0]['test_date'], 'd-M-Y H:i:s')."</td>
					</tr>

				</table>
				<br><strong>&nbsp;Training - To Be Completed Before Re-evaluation:</strong>
				<table class='tbl1'>				
					<tr>
						<td ><strong>".$level3."</strong></td>       
					</tr> 				
				</table>

					 ";

		
		
		}
			$content.= "<br><strong>&nbsp;Current Test Detail :</strong>";
			if($query[0]['ans']==''){
			$content.= "<table class='tbl1'>          <tr>              <td colspan='2'>Oral Test (over all)</td>              <td colspan='2'><strong>".number_format($query[0]['res'],2)."%</strong></td>          </tr>          <tr>              <td colspan='2'>Oral Test On</td>              <td colspan='2'>".date_format($query[0]['or_date'], 'd-M-Y H:i:s')."</td>          </tr>";
				if($query[0]['result']!=''){
				$content.= "<tr>
				                    <td><strong>Result</strong></td>              <td colspan='3' ><strong>".$query[0]['result']." </strong></td>          </tr>          <tr>              <td>By</td>              <td >".$query[0]['add_by']."</td>
					<td >On</td>
					<td >".date_format($query[0]['add_date'], 'd-M-Y H:i:s')."</td>          </tr>";
				}          $content.= "		      </table>";
			}else{
		
			$content.= "<table class='tbl1'>          <tr>              <td>Written Test (over all)</td>              <td><strong>".number_format($query[0]['ans'],2)."%</strong></td>";
				if($query[0]['res'] !=''  ){

			$content.= "<td>Oral Test (over all)</td>              <td><strong>".number_format($query[0]['res'],2)."%</strong></td>";
				}
			$content.= "
			</tr>          <tr>              <td>Written Test On</td>              <td>".date_format($query[0]['wr_date'], 'd-M-Y H:i:s')."</td> ";
				if($query[0]['res'] !=''  ){
			
            $content.= "<td>Oral Test On</td>              <td>".date_format($query[0]['or_date'], 'd-M-Y H:i:s')."</td> 
				";}
			$content.= "

			</tr>";
									for($jcount=0;$jcount<count($query2);$jcount++){
	$content.= "<tr>
						<td >Test name</td> 
						<td ><strong>".$query2[$jcount]['test_name']."</strong></td>       
						<td >Marks (%)</td> 
						<td ><strong>".number_format($query2[$jcount]['ans'],2)."%</strong></td>       
					</tr>";
					}
				if($query[0]['result']!=''){
				$content.= "<tr>
				                    <td><strong>Result</strong></td>              <td colspan='3' ><strong>".$query[0]['result']." </strong></td>          </tr>          <tr>              <td>By</td>              <td >".$query[0]['add_by']."</td>
					<td >On</td>
					<td >".date_format($query[0]['add_date'], 'd-M-Y H:i:s')."</td>          </tr>";
				}     $content.= " </table>";
			}
			if($query3[0]['remarks']!=''){
		$content.= "
			<br><strong>&nbsp;REMARKS:</strong>
			<br><table class='tbl1'>";
				for($mcount=0;$mcount<count($query3);$mcount++){          $content.= "<tr>              <td colspan='4'><strong>".nl2br($query3[$mcount]['remarks'])."</strong></td>                 </tr>           <tr>              <td>By</td>              <td >".$query3[$mcount]['add_by']."</td>
					<td >On</td>
					";
						if($query3[$mcount]['add_on']!=''){
						$content.= "
						
						<td >".date_format($query3[$mcount]['add_on'], 'd-M-Y H:i:s')."</td>
						";
						}
						$content.= "

					   
					
					</tr>";

				}      $content.= "</table>";
			}
			if($level!='No Trainings...' || $level2 !='No Trainings...' ){
				$content.= "
			<br><strong>&nbsp;Training - To Be Completed Prior Joining:</strong>
			<table class='tbl1'>				
				<tr>
					<td ><strong>".$level."</strong></td>       
				</tr> 				
			</table>
			<br><strong>&nbsp;Training - To Be Completed Onboard Within 1 Year:</strong>
			<table class='tbl1'>				
				<tr>
					<td ><strong>".$level2."</strong></td>       
				</tr> 				
			</table>
			&nbsp;*Candidate to retain proof of onboard training completion.
			<br>
			";
			 }elseif ($level3 !='No Trainings...' && $query[0]['re_result']==''){
			
				$content.= "
			<br><strong>&nbsp;Training - To Be Completed Before Re-evaluation:</strong>
			<table class='tbl1'>				
				<tr>
					<td ><strong>".$level3."</strong></td>       
				</tr> 				
			</table>";
			
			
			}
			
		if($query333[0]['ar_id']!=''){	
		$content.= "
			<br><strong>&nbsp;FUNCTIONS & AREA:</strong>
			<br><table class='tbl1' width='90%'>
			<tr>
				<td><b>Area</b></td>
				<td><b>Assessement</b></td>
				<td><b>Remark</b></td>
			</tr>
			
			";
				for($jk=0;$jk<count($query333);$jk++){          $content.= "<tr>
					<td>". wordwrap(ucwords(strtolower($query333[$jk]['ar_name'])), 40, '<br />\n')."</td>
					<td>".$query333[$jk]['rst_name']."</td>
					<td>". wordwrap(ucwords(strtolower($query333[$jk]['rmk'])),45, '<br />\n')."</td>          </tr>";
				}
		$content.= "</table>";			
			
			}
		$content.= "	
			</div>
		<div id='footer' align='center'> &copy;2022 Synergy Group. All rights reserved. </div>
<table width='100%' style='   position:absolute;bottom:20;'>
	<tr>
		<td width='100%' style='font-size:8px;'>* This is a system generated report hence signature is not required. </td>
	</tr>


</table>

			
			</body>
			</html>      
";


    //echo $content;

$filename = $query[0]['crew_name'].$query[0]['lastname'];





 	   


use Dompdf\Dompdf;
use Dompdf\Options;
require_once 'dompdf1/autoload.inc.php';
$options = new Options();
$options->set('isRemoteEnabled', TRUE);
$dompdf = new Dompdf($options);
$contxt = stream_context_create([ 
    'ssl' => [ 
        'verify_peer' => FALSE, 
        'verify_peer_name' => FALSE,
        'allow_self_signed'=> TRUE
    ] 
]);
$dompdf->setHttpContext($contxt);

$dompdf->loadHtml($content);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream($filename,array("Attachment"=>0));
	?>

