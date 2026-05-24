<?php

include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";

require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;
$conn=estDBConnForcontinentalwhoswho();
$str = $_REQUEST['id'];

$id = my_simple_crypt( $str, 'd' );
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}



$st_arr=array(7,8,9,10);

$date = date('Y-m-d H:i:s');
$date1 = date('d-M-Y');
$date2 = date('Y-m-d');



 $selQry2="select top 1 inv_num from ".VISADETAIL." where stat=1 order by inv_num desc";
$query2=showDBData( $conn, $selQry2 );

if($query2[0]['inv_num']!=0 || $query2[0]['inv_num']!=''){
	
	
$inv="AP/INV/24-25/".sprintf('%05s', $query2[0]['inv_num']+1);
	$inum = $query2[0]['inv_num']+1;
}else{
	$inv="AP/INV/24-25/00001";
	$inum = 1;
}
  $selQry="SELECT a.*,b.name as vi_country,c.name as vi_location,d.name as mann_pic,e.name as vi_req,f.name as vi_typ,g.name as vi_status,h.name as vi_vendor,i.name process,m.name as bill,m.address  FROM ".VISADETAIL." a  left join ".VISACOUNTRY." b on a.visa_contry=b.id  
left join ".VISALOCATION." c on a.visa_location=c.id
left join ".VISAOFFICE." d on a.man_pic=d.id
left join ".VISAREQUEST." e on a.visa_req=e.id
left join ".VISATYPE." f on a.visa_typ=f.id
left join ".VISASTATUS." g on a.status=g.id
left join ".VISAVENDOR." h on a.vendor=h.id
left join ".USTEAM." i on a.edit_by=i.username
left join ".VISACOMPANY." m on a.visa_comp=m.id
  where  a.stat='1' and a.id='".$id."' and (inv_num=0 or inv_num is null) ";
$getlvlResArr=showDBData( $conn, $selQry );

if($getlvlResArr[0]['id']!=""){

$totalamt = $getlvlResArr[0]['visa_ser_cr'];
$totalamt1= $getlvlResArr[0]['visa_cn_cr'];
$totalamt2=$getlvlResArr[0]['visa_cr'];
$totalamt3=$getlvlResArr[0]['visa_ins'];
$cname = $getlvlResArr[0]['crew_name']." - ".$getlvlResArr[0]['crew_id']."-".$getlvlResArr[0]['rnk']."/".$getlvlResArr[0]['vi_country']."-".$getlvlResArr[0]['vi_typ'];

$comm = 0;
$po = $getlvlResArr[0]['po_num'];
$qut = $getlvlResArr[0]['qut'];
$tx_val = $totalamt1 +$totalamt2;

$tx_val1 = $totalamt+$totalamt1 +$totalamt2 +$totalamt3;

$tx_am = $tx_val*(9/100);

$tt_amt = $tx_val1+$tx_am+$tx_am;

$date3 = $getlvlResArr[0]['add_on'];
$man_pic = $getlvlResArr[0]['mann_pic']; 
$bill= $getlvlResArr[0]['bill']; 
$bill_add= $getlvlResArr[0]['address']; 

$upsqry="update ".VISADETAIL."  set inv_dt = (?),inv_num = (?),inv = (?),comm_chrg = (?),othr_chrg = (?)   WHERE id='".$id."' ";
			 $var = array($date2,$inum,$inv,$comm,$tt_amt);
				//print_r($var);
			$quy1=sqlsrv_query($conn, $upsqry, $var);
				if($quy1){
				}else{
				}
					

function getIndianCurrency(float $number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
}



$content = "
<!doctype html>
<html>
<head>

<title>Untitled Document</title>

<style>

    table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}


</style>
</head>
<body >
<html>
<head>
</head>

<body>

<table border='1' width='100%'>
	<tr>
		<td colspan='6' align='center' ><br><img src='https://competency.synergymarinegroup.com/images/aplogo.jpg' width='90' height='90'><br><b>ANCHORPOINT HOSPITALITY PRIVATE LIMITED</b><br></td>
		
	</tr>
	<tr>
		<td colspan='6' align='center' style='background-color:#BAE8FE;'>B 2601, Bridgewod, Hiranandani, Egattur, Padur, Kancheepuram, Tamil Nadu, India, 603103</td>
		
	</tr>
	<tr>
		<td colspan='6' align='center'><b>CIN - U55101KA2014PTC076899</b></td>
		
	</tr>
	<tr>
		<td colspan='6' align='center' style='background-color:#BAE8FE;' ><b>Invoice</b></td>
		
	</tr>
	<tr>
		<td colspan='2' align='center'><b>Invoice Details</b></td>
		<td colspan='4' align='center'><b>Details of Receiver / Billed to</b></td>
	</tr>
	<tr>
		<td >Invoice Date</td>
		<td>".$date1."</td>
		<td>GSTIN</td>
		<td colspan='3'>33AAUCS6460K1ZQ</td>
	</tr>
	<tr>
		<td >Invoice No	</td>
		<td>".$inv."</td>
		<td>Requested Date</td>
		<td colspan='3' >".get_date($date3)."</td>
		</tr>
	<tr>
		<td >Job ID</td>
		<td>".$qut."</td>
		<td >Requestor</td>
		<td colspan='3' >".$man_pic."</td>
	</tr>
	<tr>
		<td >PO No</td>
		<td>".$po."</td>
		<td rowspan='3'>Billed To</td>
		<td rowspan='3' colspan='3'>".$bill." <br> ".$bill_add."</td>
	
		
	</tr>
	<tr>
		<td >State of Supply & State code	</td>
		<td>Tamil Nadu & 33</td>
		
	</tr>
	<tr>
		<td >GSTIN	</td>
		<td>33AAMCA9719R1ZU</td>
		
	</tr>
	<tr>
		<td colspan='6' align='center'><b>Billing Details</b></td>
		
	</tr>
	<tr>
		<td ><b>SI no:</b></td>
		<td colspan='4'><b>Particulars</b></td>
		<td><b>Taxable Value</b></td>
		
		
	</tr>
	<tr>
		<td >1</td>
		<td colspan='4'>Visa fee for - ".strtoupper($cname)." </td>
		<td align='right'>".number_format((float)$totalamt, 2, '.', '')."</td>
		
	</tr>
	<tr>
		<td >2</td>
		<td colspan='4'>Visa Processing fee</td>
		<td align='right'>".number_format((float)$totalamt1, 2, '.', '')."</td>
		
	</tr>
	<tr>
		<td >3</td>
		<td colspan='4'>Courier and Miscellaneous Fee</td>
		<td align='right'>".number_format((float)$totalamt2, 2, '.', '')."</td>
		
	</tr>
	<tr>
		<td >4</td>
		<td colspan='4'>Insurance Fee</td>
		<td align='right'>".number_format((float)$totalamt3, 2, '.', '')."</td>
		
	</tr>";
				for($i=0;$i<3;$i++){
				$content.= "
	<tr height=25>
		<td ><br></td>
		<td colspan='4'></td>
		<td></td>
		
	</tr>";
				}
				$content.= "
	
	<tr>
		<td colspan='4' rowspan='6'>Amount in Words: <b>".ucfirst(getIndianCurrency($tt_amt))." only</b></td>
		<td >Sub-Total</td>
		<td align='right'>".number_format((float)$tx_val1, 2, '.', '')."</td>
		
	</tr>
	<tr>
		
		<td >Taxable Value</td>
		<td align='right'>".number_format((float)$tx_val, 2, '.', '')."</td>
		
	</tr>
	<tr>
		
		<td >CGST - 9%</td>
		<td align='right'>".number_format((float)$tx_am, 2, '.', '')."</td>
		
	</tr>
	<tr>
		<td >SGST - 9%</td>
		
		<td align='right'>".number_format((float)$tx_am, 2, '.', '')."</td>
		
	</tr>
	<tr>
		<td >IGST - 18%</td>
		
		<td align='right'>0.00</td>
		
	</tr>
	<tr>
		<td ><b>Total</b></td>
		
		<td align='right'><b>".number_format((float)$tt_amt, 2, '.', '')."</b></td>
		
	</tr>
	<tr>
		<td colspan='6' ><b>BENEFICIARY BANK DETAILS:</b><br> ANCHORPOINT
HOSPITALITY PRIVATE LIMITED. <br>Axis
Bank,Thoraipakkam Branch,Plot No. 172 - 173,
Chandrasekaran Avenue,Old Mahaballipurm Road,<br> Okkiyam
Thuraipakkam,Chennai, Tamil Nadu, Pin 600097. <br>Bank A.c
No: 924020032037860<br>IFSC CODE: UTIB0 001566 <br>SWIFT
CODE: AXISINBB423</td>

	</tr>
	<tr>
		<td colspan='6' align='left' style='font-size:10px;'><br>* System Generator Invoice. No Signature required.</td>
		
	</tr>
</table>

			
			</body>
			</html>      
";


   //echo $content;

//exit;
$filename =$cname;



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
 	}   else{
		
		?><script>alert('Invoice Already Generated');window.location="visa_plnr.php";</script><?php }
	

	
	?>

