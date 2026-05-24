<?PHP
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$selqry="select a.crew_name,b.rank,a.cdc_no,a.result,f.fullname add_by,a.add_date,(select ((sum(cr_ans)*100)/sum(tot)) from ".WRANSCUM." where c_id='".$_REQUEST['id']."') ans,(select top 1 test_date from ".WRANSCUM." where c_id='".$_REQUEST['id']."') wr_date,(select ((sum(ans)*100)/sum(tot)) from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as res,(select top 1 test_date from ".ORALTESTANS." where c_id='".$_REQUEST['id']."') as or_date,e.remarks,a.lastname from  ".CREWDETAILS." a  join  ".RANKMASTER." b  on a.Rank=b.id left join   ".REMARKS." e on a.c_id=e.c_id  left join ".ADMIN." f on  a.add_by=f.username where a.c_id='".$_REQUEST['id']."' ";
$query=showDBData($conn,$selqry);
$selqry1="select top 3 c_id,wr_test,or_test,remark,result,wr_date,or_date,res_date,res_by from   ".TESTDETAIL."   where  c_id='".$_REQUEST['id']."' order by ret_on desc ";
$query1=showDBData($conn,$selqry1);
$selqry2="select b.test_name,((a.cr_ans*100)/a.tot) as ans from   ".WRANSCUM." as a join ".TESTMAS." b  on a.test_id=b.test_id  where  a.c_id='".$_REQUEST['id']."'    ";
$query2=showDBData($conn,$selqry2);

$selqry3="select c_id,
stuff(
(
    select ','+ [remarks] from  ".REMARKS." where c_id = t.c_id for XML path('')
),1,1,'') as remarks
from (select distinct c_id from  ".REMARKS." where c_id='".$_REQUEST['id']."' )t";
$query3=showDBData($conn,$selqry3);


$content = '
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<style>

    
.bor{
border: 1px solid black;
height:98%;
background-color: white;
background-position: 50% 50%;
background-repeat: no-repeat;
background-attachment: fixed;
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
   bottom:0;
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
<body>
<div class="bor">      <table  class="table1" align="center" border="0">          <tr>              <td width="45" valign="middle"><img src="images/sy_logo.jpg" width="45" height="25"></td>              <td align="center" ><h1>Competency Report</h1></td>          </tr>      </table><br><strong>&nbsp;Crew Profile:</strong>
			<table class="tbl1">
				<tr >
					<td>Crew name</td>
					<td>'.ucfirst($query[0]['crew_name']).'&nbsp;'.ucfirst($query[0]['lastname']).'</td>
				</tr>
				<tr>
					<td>Rank</td>
					<td>'.$query[0]['rank'].'</td>
				</tr>
				<tr>
					<td>CDC No.</td>
					<td>'.$query[0]['cdc_no'].'</td>
				</tr>
			</table>';
		if($query1[0]['c_id']==""){
		}else{
			for($icount=0;$icount<count($query1);$icount++){
			$k=$icount+1;
			if($query1[$icount]['wr_test']=='.00'){
			}elseif($query1[$icount]['or_test']!=""){
    	$content.=	'<br><strong>&nbsp;Previous Test Detail : </strong><br>';
    		$content.=	'<strong>&nbsp;'.$k.'.</strong>
			<table class="tbl1">
					<tr>
						<td>Written Test (over all)</td>
						<td>'.$query1[$icount]['wr_test'].'%</td>
						<td>Oral Test (over all)</td>
						<td>'.$query1[$icount]['or_test'].'%</td>
					</tr>
					<tr>
						<td>Written Test On</td>
						<td>'.date_format($query1[$icount]['wr_date'], 'd-M-Y H:i:s').'</td>
						<td>Oral Test On</td>
						<td>'.date_format($query1[$icount]['or_date'], 'd-M-Y H:i:s').'</td>
					</tr>
					<tr>
						<td colspan="4">Remarks:</td>       
					</tr>
					<tr>
						<td colspan="4">'.$query1[$icount]['remark'].'</td>       
					</tr>
					<tr>
						<td>Result</td>
						<td colspan="3" >'.$query1[$icount]['result'].'</td>
					</tr>
					<tr>
						<td>By</td>
						<td >'.$query1[$icount]['res_by'].'</td>
						<td >On</td>
						<td >'.date_format($query1[$icount]['res_date'], 'd-M-Y H:i:s').'</td>
					</tr>
				</table>
	 ';
			}
			else{
			$content.=	'<strong>&nbsp;'.$k.'.</strong><table class="tbl1">
					<tr>
						<td>Written Test (over all)</td>
						<td>'.$query1[$icount]['wr_test'].'%</td>
						<td>Written Test On</td>
						<td>'.date_format($query1[$icount]['wr_date'], 'd-M-Y H:i:s').'</td>
					</tr>
				</table>
					 ';
	 			}
				}
		}
			$content.='<br><strong>&nbsp;Current Test Detail :</strong>';
			if($query[0]['ans']==""){
			$content.='<table class="tbl1">          <tr>              <td colspan="2">Oral Test (over all)</td>              <td colspan="2"><strong>'.number_format($query[0]['res'],2).'%</strong></td>          </tr>          <tr>              <td colspan="2">Oral Test On</td>              <td colspan="2">'.date_format($query[0]['or_date'], 'd-M-Y H:i:s').'</td>          </tr>
				<tr>              <td colspan="4"><strong>Remarks:</strong></td>                 </tr>          <tr>              <td colspan="4">'.$query3[0]['remarks'].'</td>                 </tr>           <tr>              <td colspan="2" ><strong>Result</strong></td>              <td colspan="2" ><strong>'.$query[0]['result'].' as '.$query[0]['rank'].'</strong></td>          </tr>          <tr>              <td>By</td>              <td >'.$query[0]['add_by'].'</td>
					<td >On</td>
					<td >'.date_format($query[0]['add_date'], 'd-M-Y H:i:s').'</td>          </tr>      </table>';
			}else{
		
			$content.='<table class="tbl1">          <tr>              <td>Written Test (over all)</td>              <td><strong>'.number_format($query[0]['ans'],2).'%</strong></td>              <td>Oral Test (over all)</td>              <td><strong>'.number_format($query[0]['res'],2).'%</strong></td>          </tr>          <tr>              <td>Written Test On</td>              <td>'.date_format($query[0]['wr_date'], 'd-M-Y H:i:s').'</td>              <td>Oral Test On</td>              <td>'.date_format($query[0]['or_date'], 'd-M-Y H:i:s').'</td>          </tr>';
									for($jcount=0;$jcount<count($query2);$jcount++){
	$content.=	'<tr>
						<td >Test name</td> 
						<td ><strong>'.$query2[$jcount]['test_name'].'</strong></td>       
						<td >Marks (%)</td> 
						<td ><strong>'.number_format($query2[$jcount]['ans'],2).'%</strong></td>       
					</tr>';
					}
$content.=	'<tr>              <td colspan="4"><strong>Remarks:</strong></td>                 </tr>          <tr>              <td colspan="4">'.$query3[0]['remarks'].'</td>                 </tr>           <tr>              <td><strong>Result</strong></td>              <td colspan="3" ><strong>'.$query[0]['result'].' as '.$query[0]['rank'].'</strong></td>          </tr>          <tr>              <td>By</td>              <td >'.$query[0]['add_by'].'</td>
					<td >On</td>
					<td >'.date_format($query[0]['add_date'], 'd-M-Y H:i:s').'</td>          </tr>      </table>';
			}
		$content.='<div id="footer" align="center"> ? 2015 Synergy Group. All rights reserved. </div>
<table width="100%" style="   position:absolute;bottom:100;">
	<tr>
		<td width="30%"><strong>Crewing Superintendent :</strong></td>
		<td width="20%">_________________________</td>
		<td width="30%"><strong>Competency Management :</strong></td>
		<td width="20%">______________________________</td>
	</tr>


</table>
			</div>
			</body>
			</html>      
';


    


include "html2pdf_v4.03/html2pdf.class.php" ;
ob_clean();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
 $html2pdf = new HTML2PDF('P','A4','fr');
    $html2pdf->WriteHTML($content);
    $html2pdf->Output($query[0]['crew_name'].$query[0]['lastname'].".pdf");
	
	
	?>

