<?php

$ans_arr=array(6=>'A',7=>'B',8=>'C',9=>'D');
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
	error_reporting(0);
	ini_set('max_execution_time',0);
	if(isset($_REQUEST["hiddenaction"]) && $_REQUEST["hiddenaction"]=="actioncompleted"){
		$fileNamevalue = time().sanitize_filename(sanitize_filename($_FILES["filename"]["name"]));
		$uploaddir      = "csv_store/";
		$uploadfile     = $uploaddir . $fileNamevalue;
		move_uploaded_file($_FILES['filename']['tmp_name'], $uploadfile);
		$setNumVal=0;
		$csv_file = $uploaddir . $fileNamevalue;
		if (($getfile = fopen($csv_file, "r")) !== FALSE){
		
$i=	1;
			$data = fgetcsv($getfile, NULL, ",");
while (($data = fgetcsv($getfile, NULL, ",")) !== FALSE){			
$str = implode(",", $data);
			$slice = explode(";", $str);

			
$selQry1="select  distinct id  from ".LEVELMASTER."   where name='".$slice[0]."' ";
$query1=showDBData( $conn, $selQry1 );
			
$selQry2="select  distinct id  from ".TYPEMASTER."   where name='".$slice[1]."' ";
$query2=showDBData( $conn, $selQry2 );
			
$selQry3="select  distinct shptyp_id from ".SHIP."   where shptyp_name ='".$slice[2]."' ";
$query3=showDBData( $conn, $selQry3 );
			
			
$selQry4="select  distinct test_id from ".TESTMASTER."   where test_name='".$slice[3]."' ";
$query4=showDBData( $conn, $selQry4 );
			
			
$selQry5="select  distinct a_id  from ".AREAS."   where testname='".$slice[4]."' ";
$query5=showDBData( $conn, $selQry5 );
			
	 	$i."_".$slice[0]."_".$slice[1]."_".$slice[2]."_".$slice[3]."_".$slice[4]."_".$slice[5]."_".$slice[6]."_".$slice[7]."_".$slice[8]."_".$slice[9]."<br>";
				$upsqry="insert into ".WRQUSMASTERMAN." (lvl_id,typ_id,shptyp_id,test_id,a_id,question,stat) values (?,?,?,?,?,?,?) ";
				 $var = array($query1[0]['id'],$query2[0]['id'],$query3[0]['shptyp_id'],$query4[0]['test_id'],$query5[0]['a_id'],addslashes($slice[5]),'A');
				 //print_r($var);

//echo $i.$query4[0]['test_id']."_".$query5[0]['a_id']."<br>";
				$quy1=sqlsrv_query($conn, $upsqry, $var);
				 if($quy1){
					 $selQry="select top 1 a.qus_id from ".WRQUSMASTERMAN." a  order by a.qus_id desc   " ;
					 $getStateResArr=showDBData($conn,$selQry);
					for($k=6;$k<10;$k++){
					
					if($ans_arr[$k]==$slice[10]){
					
						$answer='Y';
					}else{
						$answer='N';
					}
						 $upsqry1="insert into ".WROPTMAN."  (qus_id,options,answer) values (?,?,?) ";
						 $var1 = array($getStateResArr[0]['qus_id'],addslashes($slice[$k]),$answer);
						 //print_r($var1);
						 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
						
					}
				$level= explode(",",$query1[0]['id']);
				$dept= explode(",",$query2[0]['id']);
					foreach ($level as $selectedlevel){
							
							
						foreach ($dept as $selecteddept){
								
							 $upsqry="insert into ".WRQUSMAN." (qus_id,lvl_id,typ_id,shptyp_id,test_id,a_id,question,stat) values (?,?,?,?,?,?,?,?) ";
							 $var = array($getStateResArr[0]['qus_id'],$selectedlevel,$selecteddept,$query3[0]['shptyp_id'],$query4[0]['test_id'],$query5[0]['a_id'],addslashes($slice[5]),'A');
							 $quy1=sqlsrv_query($conn, $upsqry, $var);
								
								
								
								
						}
					}
					
					$succMsgVal="Successfully added "; 
				}else{
					$succMsgVal="Some error in the questions"; 
				}			
			
			
			
			
			
			
	$i++;		
					
}
		}else{
			echo "ERROR OCCURED";
		}
	}	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
</head>
<body>
<table align="center" width="60%" height="897"   style="border-style:solid; border-color:#000000"> 
	<form name="csvfile" action="" method="POST" enctype="multipart/form-data"  onsubmit="return validation();" >
  <?php echo csrf_field(); ?>
	<input type="hidden" name="hiddenaction" id="hiddenaction">
		<tr>
			<td height="101" colspan="3" align="center" style="font-weight:bold; font-size:28px; text-decoration:underline">Questions Bulk Entry</td>
		</tr>
		<tr>
			<td height="38" colspan="3">
				<p>
					<?php 
						if (!empty($message))
							{
								echo "<div  style=font-weight:bold align=center >"."<font color=#336600>" ."<h2>". $message ."</h2>". "</font>"."</div>";
								echo "<div  style=font-weight:bold align=center >"."<font color=#336600>" ."<h2>"."Total number of records=".$tot."</h2>". "</font>"."</div>";
								echo "<div  style=font-weight:bold align=center >"."<font color=#336600>" ."<h2>"."Total number of success records=".$success."</h2>". "</font>"."</div>";
								echo "<div  style=font-weight:bold align=center >"."<font color=#336600>" ."<h2>"."Total number of incorrect records=".$error."</h2>". "</font>"."</div>";

						} 
					?>
				</p>
			</td>
		</tr>
		<tr>
			<td width="43%" height="60" align="right" style="font-weight:bold">Select file to be upload</td>
			<td width="8%" align="center" style="font-weight:bold;">:</td>
			<td width="49%" align="left"  valign="bottom"><input type="file" name="filename" id="filename"><br /><font style="font-size:14px; font-weight:bold">Note:</font>needs to be in .csv format</td>
		</tr>
		<tr>
			<td height="44" align="center" ></td>
			<td height="44" align="right" ><input type="button" value="Back"  onclick="back()"></td>
			<td align="center"  ><input type="submit" value="Upload" name="uploadfile"></td>
		</tr>
		<tr>
			<td height="22" colspan="3" style="font-size:18px; font-weight:bold; text-decoration:underline" align="center"><p>Notes</p> </td>
		</tr>
		<tr>
			<td colspan="3" height="617" valign="middle"  align="center">
				<p><br />
				<span style="font-size:19px; font-weight:font-weight:bold">Please go through the instructions carefully before attempting to upload master data into the database.</span><br />
				<p align="left"><span> 1. Only use this link to upload multiple questions  for single data entry, please refer the portal for questions upload.</span></p>
				<p align="left"><span>2. The file needs to be in the csv format.
				</span></p>
				<p align="left"><span>3. The data pertaining to each of the tables will need to be carefully vetted against potential duplication to avoid data discrepancy in the portal.No validation
				on input data is possible and hence the data that is uploaded needs to be absolutely unique data.
				</span></p>
				<p align="left"><span>4.</span><span> The coding structure should have been followed in naming the various codes given to various elements in the columns.
				</span></p>
				<p align="left"><span>5. Please refer to the csv template provided to enter details appropriately. If the data for a particular field is not available, do skip to the next column
				leaving the existing field as blank. Do not attempt to skip over blanks.</span></p>
				<p align="left"><span> 6. Once the file has been submitted for upload, please wait patiently and do not close the window or press the refresh button on the browser until the "Upload 
				Success" text appears on your screen.</span></p>
				<p align="left"><span> 7. Should you face any problems while uploading the file, please contact the system administrator for more details with the error message or symptoms in hand. This should help address/rectify the error.</span></p>
				<p align="left"><span> 8. Provide exhaustive information as requested before uploading data since it will not be feasible to upload missing data at a later instance.</span></p></td>
		</tr>
	</form>
</table>
</body>
</html>
<script type="text/javascript">
	//--------------------------------------------------------->FILEUPLOAD
    function validation(){
        var fileupload = document.getElementById('filename');
        var fileName = fileupload.value;
        var ext = fileName.substring(fileName.lastIndexOf('.') + 1);
		if(ext =="CSV" || ext=="csv"){
			document.csvfile.hiddenaction.value="actioncompleted";			   
			document.csvfile.submit();
		}else{
			alert("Upload CSVFILE only");
			return false;
		}
    }
	function back(){
		window.location="addwmquestion.php";
	}
	function view(){
		window.location="thoughtfocusview.php?uid=<?php echo h(\$_REQUEST["uid"])?>";
	}
</script>

