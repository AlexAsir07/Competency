<?php
error_reporting(0);
session_start();
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$conn=estDBConnForcontinentalwhoswho();

$tech_arr=array(1=>'Cooperation offered to Office in management of vessel. Communication - with Charterers, Owners, Agents, Synergy  ',2=>'Reporting to office - technical / machinery related matters, vessel condition, maintenance, voyage reports, deviations from planned operations, etc.',3=>'Port Operation- Prepare vessel for port arrival, Dealing with Stevedores, Surveyors, PSC inspectors, Security of vessel.',4=>'Control / Update - Survey status / Certificates',5=>'Maintenance-  Vessel seaworthiness, Cosmetic upkeep, Cleanliness and Hygiene on board, PMS compliance....');


$marine_arr=array(1=>'Safety Administration- Quality of Safety committee meetings and reports from vessel',2=>'Navigation: Bridge Team Management, Compliance with and implementation of safe Navigation practices on board',3=>'Port Operations- Moorings, Cargo planning, Cargo / Ballast operations, Initiative to protect Owners interests.',4=>'SMM - Compliance with check lists, procedures, PTW system / Preparation of Risk Assessments',5=>'Training of crew on board - Emergency preparedness of vessel, Crew training logs, Drill records,..',6=>'Compliance with regulatory requirements - MARPOL, STCW guidelines, Safety guidelines, Drug and Alcohol policy ...  ',7=>'Inter Departmental Co-operation and relations',8=>'Implementation of QHSE management system on board - Vessel performance vs Company`s KPI',9=>'Discipline',10=>'Punctuality / Time keeping',11=>'Dependability',12=>'Sobriety',13=>'Communication skills',14=>'Comradeship / Helpful',15=>'Ability to perform under pressure / Resilience');


$fpd_arr=array(1=>'Crew Management - Motivation of crew, crew morale, Dealing with Crew grievances.',2=>'Mentoring  Chief Officer, 2nd Officer, 3rd Officer and cadets on board for higher responsibilities.',3=>'Matters of Crew welfare on board are managed well.');


function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

 function tr_fn($tr_val){

$conn=estDBConnForcontinentalwhoswho();

$selQry8="select p_id,
stuff(
(
    select ','+ [tr_id] from  ".TRAINING." where p_id = t.p_id for XML path('')
),1,1,'') as remarks
from (select distinct p_id from  ".TRAINING." where stat='A' and p_id=$tr_val )t";
$query8=showDBData($conn,$selQry8);

//return count($query8);
	
	 $tr_in=str_replace(",","','",$query8[0]['remarks']);
	$selQry9="select * from ".SELECTTRAINING." where stat='A' and id in ('".$tr_in."') ";
	$query9=showDBData( $conn, $selQry9 );
	//return count($query9);
	for($o=0;$o<count($query9);$o++){
		 $trv_arr[]=$query9[$o]['tr_nme'];
	}
	 return $trv_in=implode(",",$trv_arr);
}

function get_t($dtval,$typ){

$conn=estDBConnForcontinentalwhoswho();
$selQry10="select * from ".REMARKS." where stat='A' and p_id=$dtval and type=? /* Param: $typ */ ";
$query10=showDBData( $conn, $selQry10 );
	if(! empty ($query10[0]['id'])){
		//return 1;
		for($c=0;$c<count($query10);$c++){
			$rem_arr[$c+1]=array("val"=>$query10[$c]['val'],"remarks"=>$query10[$c]['remarks']);
		}
		return $rem_arr;
	}else{
		return "";
	}
}

function get_cmt($dtval,$typ,$ud){
	if($typ=='Z'){
		$typ="T','M";
	}
$conn=estDBConnForcontinentalwhoswho();
$selQry11="select * from ".RESULT." where stat='A' and p_id=$dtval and typ_id in ('$typ') and add_by=? /* Param: $ud */ order by typ_id desc ";
$query11=showDBData( $conn, $selQry11 );
	if(! empty ($query11)){
		//return 1;
		for($c=0;$c<count($query11);$c++){
			$rem_arr[$c]=array("val"=>$query11[$c]['val'],"remarks"=>$query11[$c]['remarks'],"id"=>$query11[$c]['id']);
		}
		return $rem_arr;
	}else{
		return "";
	}

}

function get_cmt1($dtval,$typ){
	if($typ=='Z'){
		$typ="T','M";
	}
$conn=estDBConnForcontinentalwhoswho();
$selQry12="select * from ".RESULT." where stat='A' and p_id=$dtval and typ_id in ('$typ') order by typ_id desc ";
$query12=showDBData( $conn, $selQry12 );
	  $ven= $query12[0]['id'];
	if($ven!=0){
		//return 1345;
		for($c=0;$c<count($query12);$c++){
			$rem_arr[$c]=array("val"=>$query12[$c]['val'],"remarks"=>$query12[$c]['remarks'],"id"=>$query12[$c]['id']);
		}
		return $rem_arr;
	}else{
		return "";
	}

}

function get_id($dec,$val,$us){
	$pd_arr=array(1=>"T",2=>"M",3=>"F",4=>"S",5=>"C",7=>"C");
	$d_val=$pd_arr[$val];
	$conn=estDBConnForcontinentalwhoswho();
	$selQry13="select * from ".REMARKS." where stat='A' and p_id=$dec and type=? /* Param: $d_val */ ";
	$query13=showDBData( $conn, $selQry13 );
	if(! empty ($query13[0]['id'])){
		$selQry14="select * from ".REMARKS." where stat='A' and p_id=$dec and type=? /* Param: $d_val */ and add_by=? /* Param: $us */ ";
		$query14=showDBData( $conn, $selQry14 );
		if($query13[0]['id']!=''){
		return "";
		}
		else{
		return 9;
		}
	}else{
		return "";
	}
}


$date = date('Y-m-d H:i:s');
$date1 = date('d-m-Y');

$str = $_REQUEST['id'];
 
//$converter = new Encryption;
//$decoded = $converter->decode($str);

$decoded = my_simple_crypt( $str, 'd' );

$u_t=$_SESSION["uid"];
$add_by=$_SESSION["uname"];

$selQry="select * from ".BASICDETAIL." where id=$decoded ";
$query=showDBData( $conn, $selQry );




$selQry2="select * from ".SELECTTRAINING." where stat='A'";
$query2=showDBData( $conn, $selQry2 );



$selQry4="select * from ".APPRAISAL." where stat='A' and p_id=$decoded ";
$query4=showDBData( $conn, $selQry4 );


$selQry5="select * from ".REMARKS." where stat='A' and p_id=$decoded ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".TRAINING." where stat='A' and p_id=$decoded ";
$query6=showDBData( $conn, $selQry6 );



//echo $_SESSION["uid"]."vijay";
$selQry1="select * from ".SIGNOFF." where stat='A' and id='".$query4[0]['pur_app']."' ";
$query1=showDBData( $conn, $selQry1 );

$selQry7="select b.Fullname,c.name from ".RESULT." a left join ".LOGINDETAILS." b on a.add_by=b.username left  join ".RANK."  c on b.rnk=c.id where a.stat='A' and a.p_id=$decoded and a.typ_id='T' ";
$query7=showDBData( $conn, $selQry7 );

$selQry77="select b.Fullname,c.name from ".RESULT." a left join ".LOGINDETAILS." b on a.add_by=b.username left  join ".RANK."  c on b.rnk=c.id where a.stat='A' and a.p_id=$decoded and a.typ_id='M' ";
$query77=showDBData( $conn, $selQry77 );


$selQry777="select b.Fullname,c.name from ".RESULT." a left join ".LOGINDETAILS." b on a.add_by=b.username left  join ".RANK."  c on b.rnk=c.id where a.stat='A' and a.p_id=$decoded and a.typ_id='F' ";
$query777=showDBData( $conn, $selQry777 );
$content = "


<html>
<head>

  <title>E- Appraisal</title>
  <style>
  	
	@media print
   {
     
	 body{
		font-family:'arial';
		overflow: hidden;
	}
	table {
		border-collapse: collapse;
		width: 100%;
	}
	td {
		padding: 4px;
		font-size: 10px;
	}
	.tbl1 {
			border-collapse:collapse;
			margin-left: 12px;
			margin-top: 8px;
			margin-top: 8px;
		}
   }
  </style>
</head>

<body style='font-family:'arial';font-size: 8px;'>





<table  style='border-collapse: collapse; width:840px;' cellpadding='0' cellspacing='0' border='1' >
  <tr>
   
		
        <th colspan='6' style='height:70px;'><img src='https://competency.synergymarinegroup.com/app/img/sy_logo.jpg' style='margin-left:10px;' height='60' align='left' >
		<b>Performance Appraisal Form</b>
		</th>


  </tr>
  <tr>
    <td  >Vessel Name</td>
    <td >:</td>
    <td >". $query[0]['vssl']."</td>
    <td   colspan='3'></td>
    
  </tr>
  <tr>
    <td colspan='6'> <b>aa) Purpose of appraisal: </b></td>
  </tr>
  <tr>
    <td colspan='6'>".$query1[0]['name']."</td>
  </tr>
  <tr>
    <td >Period of appraisal</td>
    <td>:</td>
    <td>From :&nbsp;
       ". get_date($query4[0]['app_fr_dt'])."</td>
    <td colspan='3'>To :&nbsp;
        ". get_date($query4[0]['app_to_dt'])."</td>
		
  </tr>
  <tr>
    <td >Name of the Appraisee</td>
    <td>:</td>
    <td>". $query[0]['fr_nme']."".$query[0]['ls_nme']."</td>
    <td >Rank</td>
    <td>:</td>
    <td >". $query[0]['rnk']."</td>
  </tr>
<tr>
    <td  style='width:280px;'>Name of the Technical Dept Appraiser</td>
    <td style='width:10px;'>:</td>
    <td style='width:180px;'>". $query7[0]['Fullname']."</td>
    <td style='width:80px;'>Rank</td>
    <td style='width:10px;'>:</td>
    <td style='width:280px;'>". $query7[0]['name']."</td>
  </tr>
    <tr>
    <td  >Name of the Marine Dept Appraiser</td>
    <td >:</td>
    <td >". $query77[0]['Fullname']."</td>
    <td >Rank</td>
    <td >:</td>
    <td >". $query77[0]['name']."</td>
  </tr>
   <tr>
    <td  >Name of the Fleet Dept Appraiser</td>
    <td >:</td>
    <td >". $query777[0]['Fullname']."</td>
    <td >Rank</td>
    <td >:</td>
    <td >". $query777[0]['name']."</td>
  </tr>
<tr>
    <td colspan='6'> </td>
  </tr>
<tr>
    <td colspan='6' style='width:840px;'> <b>bb)Performance Appraisal of Master :</b>
aa)Notes for filling Performance Levels:<br>
- EXCEEDS EXPECTATION - Performs over and above his job description, takes initiative in next rank job description<br>
- MEETS EXPECTATION - Performs as per job description described in SMM<br>
- UNDER PERFORMANCE - Needs Motivation / Training / Knowledge<br>
- UNSUITABLE - Beyond Motivation / Training / Knowledge level<br>
Notes for filling Explanation:<br>
- When performance level is mentioned as 'Under Performance' or 'Unsuitable', the next column should include more detailed
remark with evidence or situation.<br>
- When performance level is marked 'Under Performance', suggested corrective action / training need to be provided n the space
provided in section cc).</td>
  </tr>
  </table>
		<table border='1'  style='border-collapse:collapse;border:1px solid black;width:840px;'>
			<tr>
				<td rowspan='2'>S.No</td>
				<td   rowspan='2'>Job Requirement<br>
The items mentioned in this column are directly with
reference to job description of Master as detailed in:
<b>SMM Chapter 18.10</b> Appraiser should refer to same
for better understanding of appraise s job
responsibilities.
			  </td>
				<td   align='center' colspan='4'>Performance Level (Tick)				</td>
				<td   >Explanation			  </td>
			 
			</tr>
			<tr>
				<td   >Exceeds Expectation</td>
				<td >Meets Expectation</td>
				<td   >Under Performance</td>
				<td  >Unsuitable</td>
				<td  >If performance level has been
indicated as 'Under Performance'
or 'Unsuitable' - Provide a
detailed remark with evidence /
situation.
</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan='6'><b>Technical Department</b></td>
			</tr>";
			$rm_val=get_t($decoded,'T');
			for($i=1;$i<6;$i++){ 
			$content.=	"<tr class='td'>
				<td style='width:20px;'>". $i ."</td>
				<td style='width:220px;'>". $tech_arr[$i] ."</td>
				<td style='width:40px;'>"; if($rm_val[$i]['val']==1){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	" </td>
				<td style='width:40px;'>"; if($rm_val[$i]['val']==2){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"  </td>
				<td style='width:40px;'>"; if($rm_val[$i]['val']==3){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"  </td>
				<td style='width:40px;'>"; if($rm_val[$i]['val']==4){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"  </td>
				<td style='width:190px;'>". wordwrap($rm_val[$i]['remarks'],60,'<br>\n') ."</td>
			</tr>";
		 }
		  
		$content.=	"	<tr>
				<td>&nbsp;</td>
				<td colspan='6'><b>Fleet Personal   Department</b></td>
			</tr>";
			if($query5[0]['id']!='' && get_t($decoded,'F')!='' ){ 
			$rv_val=get_t($decoded,'F');
			for($j=1;$j<4;$j++){ 
			$content.=	"<tr class='td'>
				<td>". $j ."</td>
				<td  >". $fpd_arr[$j] ."</td>
				<td >"; if($rv_val[$j]['val']==1){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >"; if($rv_val[$j]['val']==2){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >"; if($rv_val[$j]['val']==3){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; } 
				$content.=	"</td>
				<td  >"; if($rv_val[$j]['val']==4){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td  >". wordwrap($rv_val[$j]['remarks'],60,'<br>\n')  ."</td>
			</tr>";
		 }}
		$content.=	"	<tr>
				<td>&nbsp;</td>
				<td colspan='6'><b>Marine Department</b></td>
			</tr>";
			if($query5[0]['id']!='' && get_t($decoded,'M')!='' ){ 
			$rk_val=get_t($decoded,'M');
			for($k=1;$k<9;$k++){ 
			$content.=	"<tr class='td'>
				<td>". $k ."</td>
				<td  >". $marine_arr[$k] ."</td>
				<td >"; if($rk_val[$k]['val']==1){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >"; if($rk_val[$k]['val']==2){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >"; if($rk_val[$k]['val']==3){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td  >"; if($rk_val[$k]['val']==4){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >". wordwrap($rk_val[$k]['remarks'],60,'<br>\n') ."</td>
			</tr>";
		 }}
			
			$content.=	"<tr>
				<td></td>
				<td colspan='6'> Other General Areas
S - Satisfactory - No issues
N - Needs improvement - If marked, then please provide reason(s)

</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td>S</td>
				<td>N</td>
				<td colspan='3'></td>
			</tr>";
			$rj_val=get_t($decoded,'M');
			if($query5[0]['id']!=''  && get_t($decoded,'M')!='' ){ 
			$vk=1;
		for($l=9;$l<16;$l++){	
		
$content.=	"			<tr>
				<td>". $vk ."</td>
				<td width='110'>". $marine_arr[$l] ."</td>
				<td >"; if($rj_val[$l]['val']==2){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td >"; if($rj_val[$l]['val']==3){ $content.=	"<img src='https://competency.synergymarinegroup.com/app/img/check.jpg' width='10' height='10' align='middle' >"; }  $content.=	"</td>
				<td colspan='3' width='130'>". wordwrap($rj_val[$l]['remarks'],60,'<br>\n') ."</td>
			</tr>";	
			++$vk;		
			}
			}
		$content.=	"


	<tr >
		<td colspan='7'></td>
	</tr>
	<tr >
		<td colspan='7'><b>". tr_fn($query6[0]['p_id']) ."</b></td>
	</tr>

	<tr >
		<td colspan='7' >dd) Vessel Superintendent`s Comments:</td>
	</tr>";
		if(get_cmt1($decoded,'Z')!=''){
		//print_r(get_cmt($decoded,'Z',$add_by));
		if(get_cmt($decoded,'Z',$add_by)!=''){
			$cmt_tr=get_cmt($decoded,'Z',$add_by);

$content.=	"	<tr>
		
	  <td  colspan='7' style='height:30px;'><b>".$cmt_tr[0]['remarks']."</b></td>
	</tr>"; } }
	$cmt_vr=get_cmt1($decoded,'Z');
		//echo count($cmt_vr);
		for($d=0;$d<count($cmt_vr);$d++){
			if($cmt_vr[$d]['id']!=$cmt_tr[0]['id']){
	
$content.=	"	<tr >
		
	  <td colspan='7' style='height:30px;'><b>".$cmt_vr[$d]['remarks']."</b></td>
	</tr>";
	}}
	 if(get_cmt1($decoded,'F')){ 
		$cmt_fr=get_cmt1($decoded,'F');
			$selQry3="select * from ".SELECTRESULT." where stat='A' and id='".$cmt_fr[0]['val']."'  ";
			$query3=showDBData( $conn, $selQry3 );
		
		
		
$content.=	"	<tr>
		<td colspan='7'>ee) FPD Superintendent`s Comments :</td>
	</tr>
	<tr>
		<td colspan='7'>Basis above appraisal, would you recommend </td>
	</tr>
	<tr>
		<td colspan='2'><b>".$query3[0]['name']."</b></td>
		<td >Comment :</td>
		<td colspan='4' style='height:30px;'><b>". wordwrap($cmt_fr[0]['remarks'],60,'<br>\n') ."</b></td>
	</tr>";
}
		//print_r(get_cmt($decoded,'Z',$add_by));
		
			$cmt_tr=get_cmt($decoded,'C',$add_by);
$content.=	"	<tr>
		<td colspan='7' >ff) Appraisee`s Comments :</td>
	</tr>
	<tr>
		
	  <td colspan='7' style='height:30px;'><b>".$cmt_tr[0]['remarks']."</b></td>
	</tr>";

	
		//print_r(get_cmt($decoded,'Z',$add_by));
		
			$cmt_tr=get_cmt($decoded,'S',$add_by);
$content.=	"	<tr>
		<td colspan='7'>gg)Senior management remarks ( if any ): <br>
			[ Applicable only in case the seafarer is declared not suitable for re-employment in section dd) & ee)]</td>
	</tr>
	<tr>
		
	  <td colspan='7' style='height:30px;'>".$cmt_tr[0]['remarks']."</td>
	</tr>";

$content.=	"	

</table>

<table width='100%' style='   position:absolute;bottom:20;'>
	<tr>
		<td width='100%' style='font-size:10px;'>* This is a system generated report hence signature is not required. </td>
		<td width='100%' style='font-size:10px;color:#FFFFFF;'>* This is a system generated report hence signature is not required. </td>
	</tr>
	<br>
	<tr>
		<td width='30%' style='font-size:10px;'>Original:  Synergy</td>
		<td width='60%' style='font-size:10px;'>AD-12</td>
		<td width='30%' style='font-size:10px;'><div>Edition No.2 / Rev.No.0

</div>
Date: 08-Nov-22
</td>
	</tr>
</table>

</body>
</html>



";



//echo $content;


$filename = $query[0]['fr_nme'].$query[0]['ls_nme'];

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
$dompdf->setPaper('A4', 'landscape');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream($filename,array("Attachment"=>0));




?>