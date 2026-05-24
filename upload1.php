<?php


include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
error_reporting(0);
$add_by=$_SESSION['name'];
$date = date('Y-m-d H:i:s');
function showDate($date) {
   if(empty($date)){
   
    return '';
	
	}
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

//$c_id=456;
$c_id=$_REQUEST['hdnc_id'];
$tr_id=$_REQUEST['hdntr_id'];
$v_id=$_REQUEST['hdnv_id'];
$type=$_REQUEST['hdntype'];
$rmk=$_REQUEST['rmk'];

$flight=$_REQUEST['flght'];
$accomodation=$_REQUEST['acco'];
$cab=$_REQUEST['cab'];
$pjf=$_REQUEST['pjf'];
$sourcingofficer=$_REQUEST['sroff'];

$tref_id=$_REQUEST['seloffice'];

$file2=$_REQUEST['hdnfl'];

if(showDate($_REQUEST['datepicker'])=='--'){
$st_date='';
}else{ 
$st_date=showDate($_REQUEST['datepicker']);


}

if(showDate($_REQUEST['datepicker1'])=='--'){
$ed_date='';
}else{ 
$ed_date=showDate($_REQUEST['datepicker1']);


}

if(showDate($_REQUEST['datepicker2'])=='--'){
$tr_date='';
}else{ 
$tr_date=showDate($_REQUEST['datepicker2']);


}

if(showDate($_REQUEST['datepicker3'])=='--'){
$exp_date='';
}else{ 
$exp_date=showDate($_REQUEST['datepicker3']);


}


$stat='A';



if($c_id!=''){
	$msg = array();
	$uploaded = FALSE;
	
	
	$file = $_FILES["fileToUpload"];
	//$file_extension = strtolower(end(explode(".", $file["name"])));
	//file size condition can be included here   -- && ($file["size"] < 100000)

				$sourcePath = $file['tmp_name']; //  source path of the file
				$targetPath = 'upload/'.$file['name']; // Target path where file is to be stored
				move_uploaded_file($sourcePath,$targetPath) ; // Moving Uploaded file
				$msg['msg'] = 'Data Uploaded Successfully...!!';
				$msg['fld'] = $tr_id.$type;
				$uploaded = TRUE;
				
				$selQry6="select * from ".TRAININGFINISHEDNEW." where  c_id=? /* Param: $c_id */ and tr_id=? /* Param: $tr_id */ and v_id=? /* Param: $v_id */ and type=? /* Param: $type */ ";
				$query6=showDBData( $conn, $selQry6 );
				if($query6[0]['c_id']!=''){
				
					if($file['name']==''){
					$msg['flnme'] = $query6[0]['fl_nme'];
					$fln=$file2;
					
					}else{
					$msg['flnme'] = $file['name'];
					$fln=$file['name'];
					}
					$upsqry="update ".TRAININGFINISHEDNEW."  set st_dt = (?),ed_dt = (?),tr_dt = (?), fl_nme=(?),edit_by=(?),edit_on=(?),stat = (?),rmk=(?), tref_id=(?), exp_dt=(?), flight=(?), accom=(?), cab=(?), pjf=(?), sr_offr=(?)   WHERE c_id=? /* Param: $c_id */ and tr_id=? /* Param: $tr_id */ and v_id=? /* Param: $v_id */ and type=? /* Param: $type */ ";
					$var = array($st_date,$ed_date,$tr_date,$fln,$add_by,$date,$stat,$rmk,$tref_id,$exp_date,$flight,$accomodation,$cab,$pjf,$sourcingofficer);
					$quy1=sqlsrv_query($conn, $upsqry, $var);
					if($quy1){	
						echo json_encode($msg);		
						//echo $msg;
					}else {
						$msg['msg'] = $var;
						echo json_encode($msg);	
					}
				
				
				}else{
				
		
					if($file['name']==''){
					$msg['flnme'] = $file2;
					$fln=$file2;
					
					}else{
					$msg['flnme'] = $file['name'];
					$fln=$file['name'];
					}
		
		
				
				
					$insqry1="insert into ".TRAININGFINISHEDNEW." (c_id,tr_id,v_id,type,st_dt,ed_dt,tr_dt,fl_nme,add_by,add_on,stat,rmk,tref_id,exp_dt,flight,accom,cab,pjf,sr_offr) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
					$var1 = array($c_id,$tr_id,$v_id,$type,$st_date,$ed_date,$tr_date,$fln,$add_by,$date,$stat,$rmk,$tref_id,$exp_date,$flight,$accomodation,$cab,$pjf,$sourcingofficer);
					
					$quy2=sqlsrv_query($conn, $insqry1, $var1);
					if($quy2){				
						echo json_encode($msg);	
					}else{
						$msg['msg'] = $var1;
						echo json_encode($msg);	
					}
				}
}else{

				$msg['msg'] = 'Please upload the document';
				$msg['fld'] = $tr_id.$type;
				echo json_encode($msg);	
				
				}

//die();
?>