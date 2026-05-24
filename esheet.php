<?php 
ini_set('max_execution_time', 300);
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();//ERECORD
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$ar_arr1=array(1,2,3,4,5);
$test_arr[1]=array(1,3);
$test_arr[2]=array(2,3);

$eval=$_REQUEST['dt'];
$cr_id=$_REQUEST['id'];
$uname=$_SESSION["name"];
$byname=$_SESSION["SESS_ADMIN_ID"];
$date = date('Y-m-d H:i:s');

if($cr_id>500000){

			$selQry121="SELECT   b.lvl_id,dept  FROM ".CREWDATA."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$cr_id."'  ";
			$query121=showDBData( $conn, $selQry121 );

}else{
			$selQry121="SELECT   b.lvl_id,dept  FROM ".CREWVIEW."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$cr_id."'  ";
			$query121=showDBData( $conn, $selQry121 );

}
if($query121[0]['lvl_id']==3  ){
			 $l_val=2;
}else{
			 $l_val=$query121[0]['lvl_id'];
}
			//print_r($test_arr[$l_val]);
			 $ar_val=implode(",",$test_arr[$l_val]);

		  $selqry="select f_id,f_name from  ".EFUNCTION."   where  t_id='".$eval."'   and  stat='A'  order by f_id asc  ";
	 	  $query=showDBData( $conn, $selqry );
		  
//		  $selqry2="select a.ar_id,b.ar_name,c.rst_name,a.rmk from  ".ERECORD."  a  left join ".EAREA." b on a.ar_id=b.ar_id  left join ".ERESULT." c on a.rst_id=c.rst_id    where  a.c_id='".$cr_id."'   and  a.stat='A'  order by a.ar_id asc  ";
//	 	  $query2=showDBData( $conn, $selqry2 );

if($_REQUEST["hdnFrmAdd"]=="SearchFrmListing" ){
$ar_arr=$_REQUEST['vk'];
				if($_REQUEST['vk']!=""){
				$area= implode(",",$_REQUEST['vk']);
					//foreach ($_REQUEST['vk'] as $selectedlevel){
					
		  $selqry3="select ar_id,ar_name from  ".EAREA."   where  ar_id in ($area)   and  stat='A'  order by ar_id asc  ";
	 	  $query3=showDBData( $conn, $selqry3 );
					
//					
//					echo $insqry="insert into ".ERECORD." (c_id,ar_id,add_by,add_on,stat) values (?,?,?,?,?) ";
//					$var = array($cr_id,$selectedlevel,$byname,$date,'A');
//					print_r($var);
//					$quy1=sqlsrv_query($conn, $insqry, $var);
//					
//						if($quy1){
//							echo "vk";
//						}else{
//							die('Error: ' . sqlsrv_errors());
//						}
					
										
					//}
				}
//print_r($_REQUEST["vk"]);


}
//print_r($ar_arr);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>COMPETENCY</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<link rel="stylesheet" type="text/css" href="assets/jquery.multiselect.css" />
<link rel="stylesheet" type="text/css" href="assets/style.css" />
<link rel="stylesheet" type="text/css" href="assets/prettify.css" />
<link rel="stylesheet" type="text/css" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1/themes/ui-lightness/jquery-ui.css" />
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1/jquery-ui.min.js"></script>
<script type="text/javascript" src="assets/jquery.multiselect.js"></script>
<script type="text/javascript" src="assets/prettify.js"></script>
<script type="text/javascript">
$(function(){

	var $callback = $("#callback");
	
	$("select").multiselect({
		click: function(event, ui){
			$callback.text(ui.value + ' ' + (ui.checked ? 'checked' : 'unchecked') );
		},
		beforeopen: function(){
			$callback.text("Select about to be opened...");
		},
		open: function(){
			$callback.text("Select opened!");
		},
		beforeclose: function(){
			$callback.text("Select about to be closed...");
		},
		close: function(){
			$callback.text("Select closed!");
		},
		checkAll: function(){
			$callback.text("Check all clicked!");
		},
		uncheckAll: function(){
			$callback.text("Uncheck all clicked!");
		},
		optgrouptoggle: function(event, ui){
			var values = $.map(ui.inputs, function(checkbox){
				return checkbox.value;
			}).join(", ");
			
			$callback.html("<strong>Checkboxes " + (ui.checked ? "checked" : "unchecked") + ":</strong> " + values);
		}
	});

});
</script>
<style>
.tab{
	margin-left:9.5%;
	margin-right:9.5%;
}
body{
		  /* Location of the image */
    
  /* Background image is centered vertically and horizontally at all times */
  background-position: center center;
  
  /* Background image doesn't tile */
  background-repeat: no-repeat;
  
  /* Background image is fixed in the viewport so that it doesn't move when 
	 the content's height is greater than the image's height */
  background-attachment: fixed;
  
  /* This is what makes the background image rescale based
	 on the container's size */
  background-size: cover;
  
  /* Set a background color that will be displayed
	 while the background image is loading */
  background-color: #CCCCCC;	
 }
</style>
</head>
<body onLoad="prettyPrint();" bgcolor="#FFFFFF">
		<header>
				<form name="frmProductSearch" id="frmProductSearch" class="form login" method="post" action="divadmin.php?name=<?php echo h(\$_REQUEST['name']);?>
  <?php echo csrf_field(); ?>">
				<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
				<table  class="tab "width="81%"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF" >
				<tr>
				<td width="9%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
				<td width="35%" class="logotitle"></td>        
				<td width="3%" height="26" align="left" ></td>
				<td width="3%" height="26" align="left" ></td>
				<td width="2%" align="right" class="logotitle"></td>
				<td width="12%" align="right" class="logotitle"></td>
				<td width="25%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
				<td width="9%" align="right" style="padding-right:10px;" class="logotitle"><a href="remarkpage.php?id=<?php echo h(\$_REQUEST['id']);?>&name=<?php echo h(\$_REQUEST['name']);?>&dt=<?php echo h(\$_REQUEST['dt']); ?>" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Close</a></td>
				</tr>
				</table>
				</form>
		</header>
		<form id="formcrew" name="formcrew" method="post">
  <?php echo csrf_field(); ?>
		<input type="hidden" name="hdnFrmAdd" id="hdnFrmAdd" />
		<br>
		<br>
			<b style="color:#FF0000">Functions and Area:&nbsp;</b><select multiple="multiple" size="10" name="vk[]">
			
			
			<?php for($i=0;$i<count($query);$i++){   ?>
			<optgroup label="<?php echo $query[$i]['f_name'];?>">
				<?php   
				  $selqry1="select ar_id,ar_name from  ".EAREA."   where  f_id='".$query[$i]['f_id']."' and l_id in($ar_val)   and  stat='A'  order by ar_id asc  ";
				  $query1=showDBData( $conn, $selqry1 );
					for($j=0;$j<count($query1);$j++){
					  if($query1[$j]['ar_id']!=""){
				?>
				<option  value="<?php echo attr($query1[$j]['ar_id']); ?>" <?php if (!empty($ar_arr))
		{if(in_array($query1[$j]['ar_id'],$ar_arr) ){ ?> selected="selected" <?php }}?>><?php echo $query1[$j]['ar_name'];?></option >
				<?php }  else{ ?>
			
				<option  value='0' disabled="disabled">No Areas </option >

			<?php  }}  ?> 
			</optgroup>
			<?php  } ?>
			</select>
		
		<input type="submit" value="Select"  onClick="return callFrmSearchFun();">
		</form>
		<br>
        <form action="eresult.php" id="formeval" name="formeval" method="post">
  <?php echo csrf_field(); ?>
            <input type="hidden" name="hdncrid" id="hdncrid" value="<?php echo attr($cr_id); ?>" />
            <input type="hidden" name="hdncrnm" id="hdncrnm" value="<?php echo h(\$_REQUEST['name']); ?>" />
		<table style="width:100%;border: 1px solid black;border-collapse: collapse;" bgcolor="#FFFFFF">
			<tr>
				<td style="width:5%;border: 1px solid black;"><b>S.No</b></td>
				<td style="width:25%;border: 1px solid black;"><b>Function/Area Name</b></td>
				<td style="width:25%;border: 1px solid black;"><b>Result</b></td>
				<td style="width:45%;border: 1px solid black;"><b>Remarks</b></td>
			</tr>
			<?php if($query3[0]['ar_id']!=""){
					for($j=0;$j<count($query3);$j++){?>
            <input type="hidden" name="hdnarid<?php echo $j; ?>" id="hdnarid<?php echo $j; ?>" value="<?php echo attr($query3[$j]['ar_id']); ?>" />
            <input type="hidden" name="hdncount" id="hdncount" value="<?php echo count($query3); ?>" />
					
					
			<tr>
				<td style="border: 1px solid black;"><?php echo $j+1;?></td>
				<td style="border: 1px solid black;"><?php echo $query3[$j]['ar_name'];?></td>
				<td style="border: 1px solid black;">
					<input type="radio" name="e_val<?php echo $j; ?>" value="1" id="bavg<?php echo $j; ?>"><label for="bavg<?php echo $j; ?>">Poor</label>
					<input type="radio" name="e_val<?php echo $j; ?>" value="2" id="avg<?php echo $j; ?>"><label for="avg<?php echo $j; ?>">Average</label>
					<input type="radio" name="e_val<?php echo $j; ?>" value="3" id="gud<?php echo $j; ?>"><label for="gud<?php echo $j; ?>">Good</label>
					<input type="radio" name="e_val<?php echo $j; ?>" value="4" id="exc<?php echo $j; ?>"><label for="exc<?php echo $j; ?>">Excellent</label></td>
				<td style="border: 1px solid black;"><textarea  style="width:99%;height:20px;" name="txt<?php echo $j; ?>"></textarea></td>
			</tr>
			
			<?php }?>
		</table>
		<br>
		<div style="width:100%;" align="center">
		<input type="submit" value="Submit" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;"  />
		</div>
		</form>			
			<?php }else{?>
			<tr>
				<td style="border: 1px solid black;" colspan="4" align="center">Select Area</td>
				
			</tr>
		</table>
		</form>
			<?php }?>
		

</body>
	<script language="javascript" type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="esheet.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				
			document.formcrew.hdnFrmAdd.value="SearchFrmListing";
			document.formcrew.submit();
		}
				//--------------------------------------------------------------------------------Ajax Result
		function callAddValidFun(q_id,ans_id,c_id){
		
			var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
			$.ajax
			({
			type: "POST",
			url: "temp_or.php",
			data: dataString,
			cache: false,
			success: function(html)
			{
				//alert(html);
				$("#txtper").val(html);
			} 
			});
			//alert(c_id);
		}
		
		
	</script>
</html>
