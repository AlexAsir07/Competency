<?php


error_reporting(0);
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }



function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	$encoded = my_simple_crypt( $eval, 'e' );
	
	return $encoded;

}






function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

$conidition="";



/* if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" ){

	if(isset($_REQUEST["txtrnk"]) && $_REQUEST["txtrnk"]!="" ){
		$conidition.=" AND( a.rnk = '" .($_REQUEST["txtrnk"])."')";
	}
	
	
	if(isset($_REQUEST["txtwt"]) && $_REQUEST["txtwt"]!="" ){
		$conidition.=" AND( a.wel_nme = '" .($_REQUEST["txtwt"])."')";
	}
	
	if(isset($_REQUEST["txtss"]) && $_REQUEST["txtss"]!="" ){
		$conidition.=" AND( a.status = '" .($_REQUEST["txtss"])."')";
	}
	
	
	
	
	
	
	
	
	
	
	
	

} */
/*  $selQry="SELECT count(nullif(q1, 1)) as q1Yes,
       count(nullif(q1,2)) as q1No,
      count(nullif(q2, 1)) as q2Yes,
       count(nullif(q2, 2)) as q2No,
	  count(nullif(q3, 1)) as q3Yes,
       count(nullif(q3, 2)) as q3No,
	  count(nullif(q4, 1)) as q4Yes,
       count(nullif(q4, 2)) as q4No,
	  count(nullif(q5, 1)) as q5Yes,
       count(nullif(q5, 2)) as q5No,
	  count(nullif(q6, 1)) as q6Yes,
       count(nullif(q6, 2)) as q6No,
	  count(nullif(q7, 1)) as q7Yes,
       count(nullif(q7, 2)) as q7No  FROM ".DEBRIEFPLANNER." a   

  where  a.stat='1' $conidition ";
$getlvlResArr=showDBData( $conn, $selQry );
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );




$name_arr['Question'][0]=array('1. Do you have social get togethers onboard? Was there good harmony onboard?',$getlvlResArr[0]['q1Yes'],$getlvlResArr[0]['q1No']);
$name_arr['Question'][1]=array('2. Are you aware of the Mental wellness program and ‘We team services’ provided Manah wellness?',$getlvlResArr[0]['q2Yes'],$getlvlResArr[0]['q2No']);

$name_arr['Question'][2]=array('3. Have you witnessed or faced any insult, physical abuse, sexual harassment or threat from Seniors / colleagues or subordinates onboard?',$getlvlResArr[0]['q3Yes'],$getlvlResArr[0]['q3No']);
$name_arr['Question'][3]=array('4. Are you happy with the internet services onboard?',$getlvlResArr[0]['q4Yes'],$getlvlResArr[0]['q4No']);

$name_arr['Question'][4]=array('5. Did you have sufficient spares and stores supplied to your vessel in order to run it efficiently?',$getlvlResArr[0]['q5Yes'],$getlvlResArr[0]['q5No']);
$name_arr['Question'][5]=array('6. Do you feel comfortable to approach your seniors / office support team whenever you may need assistance?',$getlvlResArr[0]['q6Yes'],$getlvlResArr[0]['q6No']);

$name_arr['Question'][6]=array('7. Were you happy with the quality of food onboard? Are you happy with the services of Ocean Gourmet?',$getlvlResArr[0]['q7Yes'],$getlvlResArr[0]['q7No']);

//print_r($name_arr);
$ss= json_encode($name_arr['Question']);


echo $ss; */

 $selQry="SELECT distinct a.wel_nme,(select name from ".DEBRIEFTEAM." where id=a.wel_nme) Welfare,count(a.wel_nme) count  FROM ".DEBRIEFPLANNER." a 
 

  where  a.stat='1' and a.wel_nme!=0  $conidition  group by wel_nme";
$getlvlResArr=showDBData( $conn, $selQry );
for($vdcount=0;$vdcount<count($getlvlResArr);$vdcount++){ 
	$name_arr[$vdcount]['welfare']=$getlvlResArr[$vdcount]['Welfare'];
	$name_arr[$vdcount]['count']=$getlvlResArr[$vdcount]['count'];
}
echo json_encode($name_arr);
?>
