<?php

include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";

require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;
$conn=estDBConnForcontinentalwhoswho();


//$str = $_REQUEST['id'];

//$id = my_simple_crypt( $str, 'd' );

$id=$_REQUEST['id'];

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   $date = date_format($date, 'd/m/Y');
		if($date=='01/01/1900'){
			return ""; 
		}else{
			return $date; 
		}
   }
}
function get_rnm($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select name from ".VISAOFFICE." where stat='1' and id = ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			
			return $query6[0]['name'];
	}else{
	return "";
	}
}
function get_nm($val){
	$conn=estDBConnForcontinentalwhoswho();
	
	if($val!=''){
	  $selQry6="select name from ".ENDORSEMENT." where stat='A' and id in ($val) ";
	$query6=showDBData( $conn, $selQry6 );
			for($iss=0;$iss<count($query6);$iss++){
				 $vss[]=$query6[$iss]['name'];
			}
			return implode(",",$vss);
	}else{
	return "";
	}
}

if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


$st_arr=array(7,8,9,10);

$date = date('Y-m-d H:i:s');
$date1 = date('d-M-Y');
$date2 = date('Y-m-d');



  $selQry2="select top 1 inv from ".FSE." where stat='A' order by inv desc";
$query2=showDBData( $conn, $selQry2 );

if($query2[0]['inv']!=0 || $query2[0]['inv']!='' || $query2[0]['inv']!=null){
	//echo "pp";
	
$inv="BW/INV/24-25/".sprintf('%05s', $query2[0]['inv']+1);
	$inum = $query2[0]['inv']+1;
}else{
	$inv="BW/INV/24-25/00001";
	$inum = 1;
}
     $selQry="SELECT a.*,c.name as flg,d.owner,d.address  FROM ".FSE." a   left join ".FLAGNAME." c on a.flag=c.id 
   left join ".FLAGVESSEL." d on a.vssl=d.name 
  where  a.stat='A' and a.id='".$id."' and (inv=0 or inv is null) ";
$getlvlResArr=showDBData( $conn, $selQry );

if($getlvlResArr[0]['id']!=""){
//echo "pp";


 $inum;
 $inv;

 $cname = $getlvlResArr[0]['name'];
 $ccode =$getlvlResArr[0]['cr_cd'];
 $crank =$getlvlResArr[0]['rnk'];
 $cvssl =$getlvlResArr[0]['vssl'];
 $cflag =$getlvlResArr[0]['flg'];
 $owner = $getlvlResArr[0]['owner'];
 $address = $getlvlResArr[0]['address'];
 $cdoj =get_date($getlvlResArr[0]['doj']);
 $capp =get_date($getlvlResArr[0]['add_on']);
 $qut =$getlvlResArr[0]['qut_num'];
 $req = get_rnm($getlvlResArr[0]["man_pic"]);
$des = get_nm($getlvlResArr[0]["ty_ed"]);

$comm = 0;
 $po = $getlvlResArr[0]['po'];




 $tt_amt = $getlvlResArr[0]['amt'];
$ser_amt = $getlvlResArr[0]['ser_ch'];

$tt_amt1 = $getlvlResArr[0]['amt']+$getlvlResArr[0]['ser_ch'];

$upsqry="update ".FSE."  set inv_dt = (?),inv_num = (?),inv = (?)  WHERE id='".$id."' ";
			 $var = array($date2,$inv,$inum);
				//print_r($var);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
				}else{
				}


$content = "
<html>
<head>
<style>

    table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
</style>
</head>

<body>

<table border='1' width='100%'>
	<tr>
		<td  colspan='2' align='center' ><img src='https://competency.synergymarinegroup.com/images/picture2.jpg' /></td>
		<td colspan='2' align='right' ><h3>Big Waves International Shipping LLC</h3>Office No: 1001 & 1002 | 10th Floor ,Al Hilal Business Tower | Al Hilal City, P.O. Box No: 2467 | Fujairah | U.A.E </td>
		
	</tr>
	<tr>
		<td colspan='4' align='center' style='color:#1f7058;'><b>INVOICE</b></td>
		
	</tr>
	<tr>
		<td colspan='2' style='background-color:#1f7058;color:white;' align='center' ><b>BILL TO</b></td>
		
		<td style='background-color:#1f7058;color:white;' align='center' ><b>INVOICE #</b></td>
		<td style='background-color:#1f7058;color:white;' align='center'><b>DATE</b></td>
	</tr>
	<tr>
		<td colspan='2'>".$owner."</td>
		
		<td align='center'>".$inv."</td>
		<td align='center'>".$date1."</td>
	</tr>
	<tr>
		<td rowspan='4' >Address</td>
		<td rowspan='4' style='font-size:12px;'>".$address."</td>
		<td style='background-color:#1f7058;color:white;' align='center' ><b>Job ID</b></td>
		<td style='background-color:#1f7058;color:white;' align='center'><b>Po No.</b></td>
	</tr>
	<tr>
		<td  align='center'>".$qut."</td>
		<td  align='center'>".$po."</td>
	</tr>
	<tr>
		<td  style='background-color:#1f7058;color:white;' align='center'><b>Requestor</b></td>
		<td  style='background-color:#1f7058;color:white;' align='center'><b>Application Date</b></td>
	</tr>
	<tr>
		<td  align='center'>".$req."</td>
		<td  align='center'>".$capp."</td>
	</tr>
	<tr>
		<td  >Crew Name</td>
		<td   >".$cname."</td>
		<td  >Crew Code</td>
		<td   >".$ccode."</td>
		
	</tr>
	<tr>
		<td  >Flag</td>
		<td  >".$cflag."</td>
		<td  >Rank</td>
		<td   >".$crank."</td>
		
	</tr>
	<tr>
		<td  >Vessel</td>
		<td  >".$cvssl."</td>
		<td  >DOJ</td>
		<td  >".$cdoj."</td>
	</tr>
	
	<tr>
		<td  style='background-color:#1f7058;color:white;' align='center' ><b>S.no</b></td>
		<td colspan='2' style='background-color:#1f7058;color:white;' align='center'><b>Description</b></td>
		<td  style='background-color:#1f7058;color:white;' align='center'><b>USD</b></td>
	</tr>
	<tr>
		<td   >1</td>
		<td colspan='2' >Flag charges of ".$des."</td>
		<td  align='right'>".$tt_amt."</td>
	</tr>";
	if($ser_amt!=null or $ser_amt!=0){
	$content.= "<tr>
		<td   ><br>2</td>
		<td colspan='2' >Service Charge</td>
		<td align='right' >".$ser_amt."</td>
	</tr>";
	}
	$content.= "
	<tr>
		<td   ><br></td>
		<td colspan='2' ></td>
		<td  ></td>
	</tr>
	<tr>
		<td   ><br></td>
		<td colspan='2' ></td>
		<td  ></td>
	</tr>
	<tr>
		<td   ><br></td>
		<td colspan='2' ></td>
		<td  ></td>
	</tr>
	<tr>
		<td   ><br></td>
		<td  colspan='2' ></td>
		<td  ></td>
	</tr>
	<tr>
		
		<td colspan='3' align='right'><b>Total in USD</b></td>
		<td  align='right'><b>".$tt_amt1."</b></td>
	</tr>
	<tr>
		
		<td colspan='4' align='right'><br></td>
		
	</tr>
	<tr>
		<td colspan='4' align='center' style='background-color:#1f7058;color:white;'><b>Our Banking Details for Remittance</b></td>
		
	</tr>
	<tr>
		<td colspan='2' style='background-color:#cbf2e7;' align='center'>Total balance in our favour </td>
		<td  colspan='2' style='background-color:#cbf2e7;' align='center'>".$tt_amt1."</td>
	</tr>
	<tr>
		<td colspan='2'  align='center'>Transaction Currency </td>
		<td  colspan='2'  align='center'>USD</td>
	</tr>
	<tr>
		<td colspan='2' style='background-color:#cbf2e7;' align='center'>Account Name / Beneficiary Name</td>
		<td  colspan='2' style='background-color:#cbf2e7;' align='center'>Bigwaves International Shipping LLC</td>
	</tr>
	<tr>
		<td colspan='2'  align='center'>Account No</td>
		<td  colspan='2'  align='center'>52698048</td>
	</tr>
	
	<tr>
		<td colspan='2' style='background-color:#cbf2e7;' align='center'>IBAN No</td>
		<td  colspan='2' style='background-color:#cbf2e7;' align='center'>GB72CITI18500852698048</td>
	</tr>
	<tr>
		<td colspan='2'  align='center'>Bank Code / Routing Number</td>
		<td  colspan='2'  align='center'>185008</td>
	</tr>
	<tr>
		<td colspan='2' style='background-color:#cbf2e7;' align='center'>SWIFTBIC Code</td>
		<td  colspan='2' style='background-color:#cbf2e7;' align='center'>CITIGB2L</td>
	</tr>
	<tr>
		<td colspan='2'  align='center'>Bank Name</td>
		<td  colspan='2'  align='center'>CITIBANK, N.A.</td>
	</tr>
	<tr>
		<td colspan='2' style='background-color:#cbf2e7;' align='center'>Bank Address</td>
		<td  colspan='2' style='background-color:#cbf2e7;' align='center'>Citibank N.A. Citigroup Centre 25 Canada Square, 
Canary Wharf London E14 5LB, United Kingdom</td>
	</tr>
</table>


</body>
</html>
";


   //echo $content;

//exit;
$filename ='vk';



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
$dompdf->stream($filename,array('Attachment'=>0));
 

}  else{
		
		?><script>alert('Invoice Already Generated');window.location="fseplnr.php";</script><?php }
	
	?>

