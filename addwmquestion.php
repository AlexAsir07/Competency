<?php
/*
* @version		$Id: stateAdd.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

//Check Admin Login
$date = date('Y-m-d H:i:s');

//Start : Get State Details to Edit
if($_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

					for($k=1;$k<5;$k++){
						 $valu[] = $_REQUEST["txtlvl".$k];
					}
			if( !in_array('Y',$valu) ){	
			   $succMsgVal="Give one correct answer"; 
			   
			}else{
				if(sanitize_filename($_FILES["userfile"]["name"])!=""){
				$imageNamevalue = sanitize_filename(sanitize_filename($_FILES["userfile"]["name"]));
				$uploaddir      = "images/";
				$uploadfile     = $uploaddir . $imageNamevalue;
				move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadfile);
				$insertFileName=$imageNamevalue;
				}
			
				$level= implode(",",$_REQUEST["txtlvel2"]);
				$dept= implode(",",$_REQUEST["txtdep"]);
				 $upsqry="insert into ".WRQUSMASTERMAN." (lvl_id,typ_id,rnk_id,shptyp_id,test_id,a_id,question,image_filename,stat,add_by,add_on) values (?,?,?,?,?,?,?,?,?,?,?) ";
				 $var = array($level,$dept,$_REQUEST["txtrnk"],$_REQUEST["txtshp"],$_REQUEST["txtlvl"],$_REQUEST["txttyp"],addslashes($_REQUEST["txtStatename"]),$insertFileName,'A',$_SESSION['name'],$date);
				 $quy1=sqlsrv_query($conn, $upsqry, $var);
				 if($quy1){
					 $selQry="select top 1 a.qus_id from ".WRQUSMASTERMAN." a  order by a.qus_id desc   " ;
					 $getStateResArr=showDBData($conn,$selQry);
					for($k=1;$k<5;$k++){
						 $upsqry1="insert into ".WROPTMAN."  (qus_id,options,answer) values (?,?,?) ";
						 $var1 = array($getStateResArr[0]['qus_id'],addslashes($_REQUEST["txtans".$k]),$_REQUEST["txtlvl".$k]);
						 //print_r($var1);
						 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
						
					}
					foreach ($_REQUEST['txtlvel2'] as $selectedlevel){
							
							
						foreach ($_REQUEST['txtdep'] as $selecteddept){
								
							 $upsqry="insert into ".WRQUSMAN." (qus_id,lvl_id,typ_id,rnk_id,shptyp_id,test_id,a_id,question,image_filename,stat,add_by,add_on) values (?,?,?,?,?,?,?,?,?,?,?,?) ";
							 $var = array($getStateResArr[0]['qus_id'],$selectedlevel,$selecteddept,$_REQUEST["txtrnk"],$_REQUEST["txtshp"],$_REQUEST["txtlvl"],$_REQUEST["txttyp"],addslashes($_REQUEST["txtStatename"]),$insertFileName,'A',$_SESSION['name'],$date);
							 $quy1=sqlsrv_query($conn, $upsqry, $var);
								
								
								
								
						}
					}
					
					$succMsgVal="Successfully added "; 
				}else{
					$succMsgVal="Some error in the questions"; 
				}
			}
$selQry5="select * from ".LEVEL." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".TYPE." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

//$selQry7="select * from ".SHIP."  where stat='A' and lvl_id in (0,$level) ";
$selQry7="select * from ".SHIP."  where stat='A'  ";
$query7=showDBData( $conn, $selQry7 );


$selQry8="select * from ".TEST." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".AREAS." where test_id='".$_REQUEST['txtlvl']."' and stat='A' ";
$query9=showDBData( $conn, $selQry9 );

$setTokenVal=time().rand(9, 999999);
}else {
//End : Get State Details to Edit

//Start : Get Edit State Details
//$selQry="select a.*,b.*,c.testname area,d.test_name func from ".WRQUS." a join ".WROPT." b on a.qus_id=b.qus_id  join ".AREAS." c on a.a_id=c.a_id join ".TEST." d on a.test_id=d.test_id where a.qus_id='".$_REQUEST["editIdVal"]."'" ;
//$getStateResArr=showDBData($conn,$selQry);
//End : Get Edit State Details



//$selQry7="select * from ".SHIP." where stat='A'";
//$query7=showDBData( $conn, $selQry7 );

$selQry5="select * from ".LEVEL." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>

</head>
<body bgcolor="#ECECEC">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1> </td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td height="300" align="center" valign="top">
				<table width="100%" border="1">
				  <tr>
					<td width="100%" valign="top">
						<table width="100%" border="0">
							<tr>
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Written Question </td>
							</tr>
							<tr>
								<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> | <a href="bulkdataman.php" class="addlink"><em>Bulk Entry</em></a> | <a href="wmquestion.php" class="addlink"><em>Back to Written Question</em></a></td>
							</tr>
							<tr>
								<td align="center">
									<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
									<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
									<input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
									
										<table width="87%" border="0"><?php
											if($succMsgVal!=""){?>
												<tr>
													<td align="center" valign="middle" class="succMag" colspan="9"><?php echo $succMsgVal;?></td>
												</tr><?php
											}?><?php 
											if($succMsgVal1!=""){?>
												<tr>
													<td align="center" valign="middle"colspan="9" style="color:#FF0000"><?php echo $succMsgVal1;?></td>
												</tr><?php
											}?>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Level</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><?php  if(count($_REQUEST['txtlvel2'])!=0) {   ?><select class="txtlvl2" name="txtlvel2[]" id="txtlvl2" multiple="multiple">
													<?php  
														  for($jcount=0;$jcount<count($query5);$jcount++){    ?>
													<option value="<?php echo attr($query5[$jcount]['lvl_id']); ?>" <?php if(in_array($query5[$jcount]['lvl_id'],$_REQUEST['txtlvel2']) ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['lvl_name']; ?></option>
													<?php    } ?>
											  </select ><?php    }else {?> <select class="txtlvl2" name="txtlvel2[]" id="txtlvl2" multiple="multiple">
													<?php  
														  for($jcount=0;$jcount<count($query5);$jcount++){   ?>
													<option value="<?php echo attr($query5[$jcount]['lvl_id']); ?>" <?php if($query5[$jcount]['lvl_id']==$_REQUEST['txtlvel2'] ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['lvl_name']; ?></option>
													<?php    } ?>
											  </select ><?php } ?></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title">Department</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><?php  if(count($_REQUEST['txtdep'])!=0) {   ?><select class="txtdep" name="txtdep[]" id="txtdep"  multiple="multiple" style="width: 200px">
													<option value="">Select Department</option>
													<?php foreach ($_REQUEST['txtdep'] as $selectedOption){
														  for($jcount=0;$jcount<count($query6);$jcount++){   if($query6[$jcount]['typ_id']==$selectedOption){
														  	 ?>
													<option value="<?php echo attr($query6[$jcount]['typ_id']); ?>" <?php if($query6[$jcount]['typ_id']==$selectedOption ){?> selected="selected" <?php }?> ><?php echo $query6[$jcount]['typ_name']; ?></option>
													<?php  } }} ?>
											  </select ><?php    }else {?> <select class="txtdep" name="txtdep[]" id="txtdep"  multiple="multiple" style="width: 200px">
													<option value="">Select Department</option></select><?php } ?></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="3%" align="left" valign="middle" class="add_title"></td>
												<td width="28%" align="left" valign="middle"></td>
<!--												<td width="9%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="3%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="txtrnk" name="txtrnk" id="txtrnk" style="width: 200px" >
													<option value="">Select Rank</option>
													
											  </select ><br /><span style="color:#FF6600; font-size:14px; font-family:Arial, Helvetica, sans-serif;"><em>Optional.</em></span></td>
-->											</tr>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="1%" align="left" valign="middle" class="add_title"></td>
												<td width="18%" align="left" valign="middle"></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="1%" align="left" valign="middle" class="add_title"></td>
												<td align="left" colspan="4" valign="middle"><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Hold down the Ctrl (windows) / Command (Mac) button to select multiple options.</em></span></td>
											</tr>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Shiptype</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="txtshp" name="txtshp" id="txtshp" >
													<option value="">Select Shiptype</option>
													<?php  
														  for($icount=0;$icount<count($query7);$icount++){   ?>
													<option value="<?php echo attr($query7[$icount]['shptyp_id']); ?>" <?php if($query7[$icount]['shptyp_id']==$_REQUEST['txtshp'] ){?> selected="selected" <?php }?> ><?php echo $query7[$icount]['shptyp_name']; ?></option>
													<?php    } ?>
											  </select ></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title">Function</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl" >
													<option value="">Select Function</option>
													<?php  
														  for($icount=0;$icount<count($query8);$icount++){   ?>
													<option value="<?php echo attr($query8[$icount]['test_id']); ?>" <?php if($query8[$icount]['test_id']==$_REQUEST['txtlvl'] ){?> selected="selected" <?php }?> ><?php echo $query8[$icount]['test_name']; ?></option>
													<?php    } ?>
											  </select ></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title">Area</td>
												<td width="3%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="txttyp" name="txttyp" id="txttyp" style="width: 200px" >
													<option value="">Select Area</option>
													<?php  
														  for($icount=0;$icount<count($query9);$icount++){   ?>
													<option value="<?php echo attr($query9[$icount]['a_id']); ?>" <?php if($query9[$icount]['a_id']==$_REQUEST['txttyp'] ){?> selected="selected" <?php }?> ><?php echo $query9[$icount]['testname']; ?></option>
													<?php    } ?>
											  </select ></td>
											</tr>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Question</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td colspan="6" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:100%; height:23px; font-size:14px" value="<?php echo attr($getStateResArr[0]['question']); ?>" /></td>
												<td width="28%" align="left" valign="middle" ></td>
											</tr>
											<tr>
												<td height="110" align="left" valign="middle" class="add_title">Image</td>
												<td align="left" valign="middle" class="add_title">:</td>
												<td colspan="7" align="left" valign="middle"><input type="file" name="userfile" id="userfile" size="67" style="height:30px;" ><br /><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>Extensions are .jpg,.gif,.png,.jpeg. </em></span></td>
											</tr>
											<?php   for($icount=1;$icount<5;$icount++) { ?>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Answer <?php echo $icount; ?></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td  align="left" colspan="5" valign="middle"><input type="text" name="txtans<?php echo $icount; ?>" id="txtStatename1" style="width:100%; height:23px; font-size:14px"  /></td>
												<td  align="left" valign="middle" ></td>
												<td colspan="2" align="left" valign="middle" >
												  <div align="left">
												    <select class="txtlvl1" name="txtlvl<?php echo $icount; ?>" id="selans<?php echo $icount; ?>"  >
												      <option value="">Select Answer</option>
												      <option value="Y" >Y</option>
												      <option value="N" selected="selected" >N</option>
											        </select >
										          </div></td>
											</tr>
											<?php    }?>
											
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Add" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="ajax-loader.gif" /></div></td>
											</tr>
									  </table>
									</form>		
								</td>
							</tr>
						</table>			
					</td>
				  </tr>
				</table>	
			</td>
		</tr>
		<tr>
			<td>&nbsp;<br>&nbsp;<br></td>
		</tr>
		<tr>
			<td valign="top">&nbsp;<br></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<script language="javascript" type="text/javascript">
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				var level = $("#txtlvl2").val();
				var type = $("#txtdep").val();
				var shiptype = $("#txtshp").val();
				var func = $("#txtlvel").val();
				var area = $("#txttyp").val();
				var question = $("#txtStatename").val();
				var myarray = [];
				for(var i=1;i<5;i++){
				myarray.push($("#selans"+i).val());
				}
				//alert(myarray);
				if(level === '') {
					alert('Please Select  Level');
					$("#txtlvl2").focus();
				}
				else if(type == null) {
					alert('Please Select Department');
					$("#txtdep").focus();
				}
				//else if(shiptype != '' && func === '' && area === '') {
//					alert('Please Select Function');
//					$("#txtshp").focus();
//				}
//				else if(shiptype != '' && func != '' && area === '') {
//					alert('Please Select Area');
//					$("#txtlvel").focus();
//				}
				else if(question === '') {
					alert('Please Enter Question');
					$("#txtStatename").focus();
				}
				else if(jQuery.inArray("Y", myarray)===-1){
					alert("Please Select Correct Answer");
				} 
				else
				{
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();
				}
		}
				//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="addwmquestion.php";
		}
		//---------------------------------------------------------------------------Level Change  
		$(".txtlvl2").change(function()
		{
		var id=$(this).val();
		var dataString = 'levelid='+ id;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtdep").html(html);
		$(".txtlvl").html('');
		$(".txtshp").html('');
		$(".txttyp").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Department Change
		$("#txtdep").change(function()
		{
		var typeid=$(this).val();
		var levelid=$("#txtlvl2").val();
		var dataString = 'levelid='+ levelid;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_rank.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtshp").html(html);
		$(".txtlvl").html('');
		$(".txttyp").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Shiptype Change
		$(".txtshp").change(function()
		{
		var id=$(this).val();
		var levelid=$("#txtlvl2").val();
		var typeid=$("#txtdep").val();
		var dataString = 'shipid='+ id +'&levelid='+levelid +'&typeid='+typeid;
		//alert(dataString);
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		//alert(html);
		$(".txtlvl").html(html);
		$(".txttyp").html('');
		} 
		});
		
		});
		
		//-------------------------------------------------------------------------Function Change
		$(".txtlvl").change(function()
		{
		var id=$(this).val();
		var dataString = 'id='+ id;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txttyp").html(html);
		} 
		});
		
		});		
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
