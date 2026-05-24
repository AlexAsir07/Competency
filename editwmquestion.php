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

if($_REQUEST["editIdVal"]==1){
	$prev=$_REQUEST["editIdVal"];
	$next=$_REQUEST["editIdVal"]+1;
}else{
	$prev=$_REQUEST["editIdVal"]-1;
	$next=$_REQUEST["editIdVal"]+1;
}

//Start : Get State Details to Edit
if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

				if(sanitize_filename($_FILES["userfile"]["name"])!=""){
				$imageNamevalue = sanitize_filename(sanitize_filename($_FILES["userfile"]["name"]));
				$uploaddir      = "images/";
				$uploadfile     = $uploaddir . $imageNamevalue;
				move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadfile);
				$insertFileName=$imageNamevalue;
				}else {
				$insertFileName=$_REQUEST['hdnFrmimg'];
				}

				$level= implode(",",$_REQUEST["txtlvel2"]);
				$dept= implode(",",$_REQUEST["txtdep"]);

			 $upsqry="update ".WRQUSMASTERMAN."  set lvl_id = (?),typ_id = (?),shptyp_id = (?),test_id = (?),a_id = (?),image_filename = (?) ,question = (?),edit_by=(?),edit_on=(?) WHERE qus_id='".$_REQUEST["editIdVal"]."' ";
			 $var = array($level,$dept,$_REQUEST["txtshp"],$_REQUEST["txtlvl"],$_REQUEST["txttyp"],$insertFileName,addslashes($_REQUEST["txtStatename"]),$_SESSION['name'],$date);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 if($quy1){
				for($k=1;$k<5;$k++){
					 $upsqry1="update ".WROPTMAN."  set options = (?),answer=(?) WHERE ans_id='".$_REQUEST["hdnansid".$k]."' ";
					 $var1 = array($_REQUEST["txtans".$k],$_REQUEST["txtlvl".$k]);
					 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
				}
				$sql ="delete  from  ".WRQUSMAN." where qus_id='".$_REQUEST['editIdVal']."' ";
				$query1=sqlsrv_query($conn,$sql);
				if (!$query1)
				{
					die('Error: ' . sqlsrv_errors());
				}else{
					foreach ($_REQUEST['txtlvel2'] as $selectedlevel){
							
							
						foreach ($_REQUEST['txtdep'] as $selecteddept){
								
							 $upsqry="insert into ".WRQUSMAN." (qus_id,lvl_id,typ_id,rnk_id,shptyp_id,test_id,a_id,question,image_filename,stat,add_by,add_on) values (?,?,?,?,?,?,?,?,?,?,?,?) ";
							 $var = array($_REQUEST['editIdVal'],$selectedlevel,$selecteddept,$_REQUEST["txtrnk"],$_REQUEST["txtshp"],$_REQUEST["txtlvl"],$_REQUEST["txttyp"],addslashes($_REQUEST["txtStatename"]),$insertFileName,'A',$_SESSION['name'],$date);
							 $quy1=sqlsrv_query($conn, $upsqry, $var);
								
								
								
								
						}
					}
				}
				$succMsgVal="Successfully updated ";
			}
}
//End : Get State Details to Edit




//Start : Get Edit State Details
$selQry="select a.*,b.*  from ".WRQUSMASTERMAN." a left join ".WROPTMAN." b on a.qus_id=b.qus_id   where a.qus_id='".$_REQUEST["editIdVal"]."' and a.stat='A' " ;
$getStateResArr=showDBData($conn,$selQry);
//End : Get Edit State Details



if($getStateResArr[0]['qus_id']=="" && $_REQUEST['o']=='n'){

$selQry22="select top 1 a.qus_id  from ".WRQUSMASTERMAN." a  where  a.stat='A' order by a.qus_id desc " ;
$getStateResArr22=showDBData($conn,$selQry22);

	if($getStateResArr22[0]['qus_id']<=$_REQUEST["editIdVal"]){
		$edit=$getStateResArr22[0]['qus_id'];
		header("Location:editwquestion.php?editIdVal=$edit&o=n");
	}else{
		$edit=$_REQUEST["editIdVal"]+1;
		header("Location:editwquestion.php?editIdVal=$edit&o=n");
	}

}elseif($getStateResArr[0]['qus_id']=="" && $_REQUEST['o']=='p'){
	$edit=$_REQUEST["editIdVal"]-1;
	header("Location:editwquestion.php?editIdVal=$edit&o=p");
}

$selQry5="select * from ".LEVEL." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".TYPE." where stat='A'  and lvl_id='".$getStateResArr[0]['lvl_id']."'";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".SHIP." where stat='A'  ";
$query7=showDBData( $conn, $selQry7 );


$selQry8="select * from ".TEST." where stat='A' and  shptyp_id='".$getStateResArr[0]['shptyp_id']."' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".AREAS." where test_id='".$getStateResArr[0]['test_id']."' and stat='A' ";
$query9=showDBData( $conn, $selQry9 );

//$selQry10="select * from ".AREAS." where test_id='".$getStateResArr[0]['test_id']."' ";
//$query10=showDBData( $conn, $selQry10 );


$setTokenVal=time().rand(9,999999);

$seftsidePanelVal=1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="<?php echo WEBSITE_MAINPATH_CSS;?>mm_entertainment.css" rel="stylesheet" type="text/css" />

<?php //Start : Wysiwyg Editer Files ?>
<script type="text/javascript" src="htmlEditor/scripts/jquery-1.3.2.js"></script>
<script type="text/javascript" src="htmlEditor/scripts/jHtmlArea-0.7.5.js"></script>
<link rel="Stylesheet" type="text/css" href="htmlEditor/style/jHtmlArea.css" />
<script type="text/javascript">
	$(function() {
		$("textarea").htmlarea(); // Initialize jHtmlArea's with all default values
		//window.setTimeout(function() { $("form").submit(); }, 3000);
	});
</script>
<?php //End : Wysiwyg Editer Files ?>
<style>
.popupWrapper{
	display: none;
	position: absolute;
	width: 100%;
	height: 100%;
	left:0;
	top:0;
	background-color:rgba(0, 0, 0, 0.5);
}
.imgWrapper{
	display: none;
	margin:0 auto;
	width:500px;
	/*height: 300px;*/
	margin-top:100px;
}
.imgWrapper img{
	width:100%;
	height:100%;
}

</style>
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Edit Written Question </td>
							</tr>
							<tr>
								<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> | <a href="wmquestion.php?txtStatename=<?php echo h(\$_REQUEST['sname']); ?>" class="addlink"><em>Back to Written Question</em></a></td>
							</tr>
							<tr>
								<td align="center">
									<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
									<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
									<input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
									<input type="hidden" name="hdnFrmimg" id="hdnFrmimg" value="<?php echo attr($getStateResArr[0]['image_filename']); ?>" />
									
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
												<td width="10%" height="39" align="left" valign="middle" class="add_title">Level</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtlvl2" name="txtlvel2[]" id="txtlvl2" multiple="multiple" >
													<option value="">Select Level</option>
													<?php  
														  for($kcount=0;$kcount<count($query5);$kcount++){   ?>
													<option value="<?php echo attr($query5[$kcount]['lvl_id']); ?>" <?php if(in_array($query5[$kcount]['lvl_id'],explode(",",$getStateResArr[0]['lvl_id'])) ){?> selected="selected" <?php }?> ><?php echo $query5[$kcount]['lvl_name']; ?></option>
													<?php    } ?>
													</select ></td>
												<td width="10%" height="39" align="left" valign="middle" class="add_title">Department</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtdep" name="txtdep[]" id="txtdep"  multiple="multiple"   style="width: 200px">
													<option value="">Select Department</option>
													<?php  if($getStateResArr[0]['typ_id']!="" || $getStateResArr[0]['typ_id']!=0){
														  for($jcount=0;$jcount<count($query6);$jcount++){  ?>
													<option value="<?php echo attr($query6[$jcount]['typ_id']); ?>" <?php if(in_array($query6[$jcount]['typ_id'],explode(",",$getStateResArr[0]['typ_id']))){?> selected="selected" <?php }?>><?php echo $query6[$jcount]['typ_name']; ?></option>
													<?php   } } ?>
													</select ></td>
												<td width="10%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="2%" align="left" valign="middle" class="add_title"></td>
												<td width="20%" align="left" valign="middle"></td>
											</tr>
										    <tr>
												<td width="10%" height="39" align="left" valign="middle" class="add_title">Shiptype</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><select class="txtshp" name="txtshp" id="txtshp" >
													<option value="">Select Shiptype</option>
													<?php  if($getStateResArr[0]['shptyp_id']!="" || $getStateResArr[0]['shptyp_id']!=0){
														  for($icount=0;$icount<count($query7);$icount++){   ?>
													<option value="<?php echo attr($query7[$icount]['shptyp_id']); ?>" <?php if($query7[$icount]['shptyp_id']==$getStateResArr[0]['shptyp_id'] ){?> selected="selected" <?php }?> ><?php echo $query7[$icount]['shptyp_name']; ?></option>
													<?php   } } ?>
													</select ></td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Function</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="33%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl" >
													<option value="">Select Function</option>
													<?php  if($getStateResArr[0]['test_id']!="" || $getStateResArr[0]['test_id']!=0){
														  for($icount=0;$icount<count($query8);$icount++){   ?>
													<option value="<?php echo attr($query8[$icount]['test_id']); ?>" <?php if($query8[$icount]['test_id']==$getStateResArr[0]['test_id'] ){?> selected="selected" <?php }?>><?php echo $query8[$icount]['test_name']; ?></option>
													<?php    }} ?>
													</select ></td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Area</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="33%" align="left" valign="middle"><select class="txttyp" name="txttyp" id="txttyp" style="width:200px" >
													<option value="">Select Area</option>
													<?php  if($getStateResArr[0]['a_id']!="" || $getStateResArr[0]['a_id']!=0){
														  for($jcount=0;$jcount<count($query9);$jcount++){  ?>
													<option value="<?php echo attr($query9[$jcount]['a_id']); ?>" <?php if($query9[$jcount]['a_id']==$getStateResArr[0]['a_id'] ){?> selected="selected" <?php }?>><?php echo $query9[$jcount]['testname']; ?></option>
													<?php  } }  ?>
													</select ></td>
											</tr>
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Image</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="5" align="left" valign="middle"><input type="file" name="userfile" id="userfile" size="67" style="height:30px;" value="images/<?php echo $getStateResArr[0]['image_filename'];?>"><br /><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>Extensions are .jpg,.gif,.png,.jpeg. </em></span></td>
												<td  align="left" valign="middle" ></td>
												<td width="10%" align="left" valign="middle" ><?php if($getStateResArr[0]['image_filename']!=""){ ?><img src="images/<?php echo $getStateResArr[0]['image_filename'];?>" width="84" height="93" class="triggerImgPopup" /><?php } ?></td>
											</tr>
											<div class="popupWrapper">
													<div class="imgWrapper">
														<img class="" src="">
														<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
													</div>
											</div>
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Question</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="5" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:100%; height:23px; font-size:14px" value="<?php echo stripslashes($getStateResArr[0]['question']); ?>" /></td>
												<td  align="left" valign="middle" ></td>
												<td width="10%" align="left" valign="middle" ></td>
											</tr>
											<?php  $i=1; for($icount=0;$icount<count($getStateResArr);$icount++) { ?>
											<input type="hidden" name="hdnansid<?php echo $i; ?>" id="hdnansid" value="<?php echo attr($getStateResArr[$icount]['ans_id']); ?>" />
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Answer <?php echo $i; ?></td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" colspan="5" valign="middle"><input type="text" name="txtans<?php echo $i; ?>"  style="width:100%; height:23px; font-size:14px" value="<?php echo attr($getStateResArr[$icount]['options']); ?>" /></td>
												<td  align="left" valign="middle" ></td>
												<td width="10%" align="left"  valign="middle" ><select class="txtlvl4" name="txtlvl<?php echo $i; ?>" id="txtlvl4" >
													<option value="">Select Level</option>
													<option value="Y" <?php if($getStateResArr[$icount]['answer']=='Y' ){?> selected="selected" <?php }?>>Y</option>
													<option value="N" <?php if($getStateResArr[$icount]['answer']=='N' ){?> selected="selected" <?php }?>>N</option>
													</select ></td>
											</tr>
											<?php   $i++; }?>
											
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="ajax-loader.gif" /></div></td>
											</tr>
											<tr>
												<td height="23" colspan="7" align="left"><a href="editwquestion.php?editIdVal=<?php echo $prev;?>&o=p&sname=<?php echo h(\$_REQUEST['sname']); ?>" ><img src="images/previous.jpg" height="50"  width="100" /></a><br /><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Previous Question</em></span></td>
												<td height="23"  colspan="2"align="right"><a href="editwquestion.php?editIdVal=<?php echo $next; ?>&o=n&sname=<?php echo h(\$_REQUEST['sname']); ?>"><img src="images/next.jpg" height="50"  width="100" /></a><br /><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Next Question</em></span></td>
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
				$("#lodingDivId").show();
				$("#submitDivId").hide();
				$("#hdnFrmEditAction").val("AddCompleted")
				document.frmAdd.submit();
		}
				//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="editwmquestion.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";
		}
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
		
		///
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
		//---------------------------------------------------------------------------Shiptype Change
		$(".txtshp").change(function()
		{
		var id=$(this).val();
		var levelid=$("#txtlvl2").val();
		var typeid=$("#txtdep").val();
		var dataString = 'shipid='+ id +'&levelid='+levelid +'&typeid='+typeid;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_city.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtlvl").html(html);
		$(".txttyp").html('');
		} 
		});
		
		});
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

	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
