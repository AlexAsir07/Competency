<?php
// ============================================================================
// SECURITY WARNING: This file requires additional manual security review
// The following items need to be addressed:
// 1. Convert all SQL queries to use parameterized statements
// 2. Wrap all output in h() or attr() functions to prevent XSS
// 3. Sanitize all file uploads with sanitize_filename()
// 4. Add CSRF protection to all forms
// See SECURITY_FIXES.md for detailed instructions
// ============================================================================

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

function vkcc($value){
$conn=estDBConnForcontinentalwhoswho();

$selQry55="select  par from ".NMQUESTION." where p_q_id=$value and par!='' ";
$query55=showDBData( $conn, $selQry55 );

return  $query55[0]['par'];

}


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

				$upsqry12="update ".NMQUESTION."  set par = (?),edit_by=(?),edit_on=(?)  WHERE p_q_id='".$getStateResArr[0]['p_q_id']."' and par!='' ";
				$var12 = array(addslashes(($_REQUEST["txtpara"])),$_SESSION['name'],$date);
			 	$quy12=sqlsrv_query($conn, $upsqry12, $var12);


			 $upsqry="update ".NMQUESTION."  set fn_id = (?),typ_id= (?),image_filename = (?),qus = (?),edit_by=(?),edit_on=(?)  WHERE qus_id='".$_REQUEST["editIdVal"]."' ";
			 $var = array($_REQUEST["txtlvl"],$_REQUEST["txttyp"],$insertFileName,addslashes(($_REQUEST["txtStatename"])),$_SESSION['name'],$date);
				//print_r($var);
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 if($quy1 && $quy12){
				for($k=1;$k<5;$k++){
					 $upsqry1="update ".NMANSWER."  set options = (?),answer=(?) WHERE ans_id='".$_REQUEST["hdnansid".$k]."' ";
					 $var1 = array(strip_tags($_REQUEST["txtans".$k]),$_REQUEST["txtlvl".$k]);
					 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
				}
				$succMsgVal="Successfully updated ";
			}
}
//End : Get State Details to Edit


//Start : Get Edit State Details
$selQry="select a.*,b.*  from ".NMQUESTION." a left join ".NMANSWER." b on a.qus_id=b.qus_id   where a.qus_id='".$_REQUEST["editIdVal"]."' and a.stat='A' " ;
$getStateResArr=showDBData($conn,$selQry);
//End : Get Edit State Details





if($getStateResArr[0]['qus_id']=="" && $_REQUEST['o']=='n'){

$selQry22="select top 1 a.qus_id  from ".NMQUESTION." a  where  a.stat='A' order by a.qus_id desc " ;
$getStateResArr22=showDBData($conn,$selQry22);

	if($getStateResArr22[0]['qus_id']<=$_REQUEST["editIdVal"]){
		$edit=$getStateResArr22[0]['qus_id'];
		header("Location:editnm.php?editIdVal=$edit&o=n");
	}else{
		$edit=$_REQUEST["editIdVal"]+1;
		header("Location:editnm.php?editIdVal=$edit&o=n");
	}

}elseif($getStateResArr[0]['qus_id']=="" && $_REQUEST['o']=='p'){
	$edit=$_REQUEST["editIdVal"]-1;
	header("Location:editnm.php?editIdVal=$edit&o=p");
}

$selQry5="select * from ".NMFUNCTION." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".NMTYPE." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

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
								<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a> | <a href="wnm.php?txtStatename=<?php echo h(\$_REQUEST['sname']); ?>" class="addlink"><em>Back to Written Question</em></a></td>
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
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Level</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl"  >
													<option value="">Select Level</option>
													<?php  
														  for($kcount=0;$kcount<count($query5);$kcount++){   ?>
													<option value="<?php echo attr($query5[$kcount]['id']); ?>" <?php if(($query5[$kcount]['id']==$getStateResArr[0]['fn_id']) ){?> selected="selected" <?php }?> ><?php echo $query5[$kcount]['fn_nme']; ?></option>
													<?php    } ?>
													</select ></td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Type</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="33%" align="left" valign="middle"><select class="txttyp" name="txttyp" id="txttyp"  >
                                                  <option value="">Select Level</option>
                                                  <?php  
														  for($kjcount=0;$kjcount<count($query6);$kjcount++){   ?>
                                                  <option value="<?php echo attr($query6[$kjcount]['id']); ?>" <?php if(($query6[$kjcount]['id']==$getStateResArr[0]['typ_id']) ){?> selected="selected" <?php }?> ><?php echo $query6[$kjcount]['name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="15%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="2%" align="left" valign="middle" class="add_title"></td>
												<td width="33%" align="left" valign="middle"></td>
											</tr>
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Image</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="5" align="left" valign="middle"><input type="file" name="userfile" id="userfile" size="67" style="height:30px;" value="images/<?php echo $getStateResArr[0]['image_filename'];?>"><br /><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>Extensions are .jpg,.gif,.png,.jpeg. </em></span></td>
												<td  align="left" valign="middle" ></td>
												<td width="33%" align="left" valign="middle" ><?php if($getStateResArr[0]['image_filename']!=""){ ?><img src="images/<?php echo $getStateResArr[0]['image_filename'];?>" width="84" height="93" class="triggerImgPopup" /><?php } ?></td>
											</tr>
											<div class="popupWrapper">
													<div class="imgWrapper">
														<img class="" src="">
														<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
													</div>
											</div>
										    <tr class="vkpar">
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Paragraph</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="5" align="left" valign="middle"><textarea name="txtpara" id="txtpara" style="width:100%; height:60%; font-size:14px"><?php if($getStateResArr[0]['par']=="" && $getStateResArr[0]['fn_id']==55){ echo nl2br(stripslashes(vkcc($getStateResArr[0]['p_q_id'])));}else{ echo nl2br(stripslashes($getStateResArr[0]['par'])); }?></textarea> </td>
												<td  align="left" valign="middle" ></td>
												<td width="33%" align="left" valign="middle" ></td>
											</tr>
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Question</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="5" align="left" valign="middle"><textarea name="txtStatename" id="txtStatename" style="width:100%; height:60%; font-size:14px"><?php echo nl2br(stripslashes($getStateResArr[0]['qus'])); ?></textarea> </td>
												<td  align="left" valign="middle" ></td>
												<td width="33%" align="left" valign="middle" ></td>
											</tr>
											<tr>
												<td colspan="8" align="left" valign="middle" ></td>
											</tr>
											<?php  $i=1; for($icount=0;$icount<count($getStateResArr);$icount++) { ?>
											<input type="hidden" name="hdnansid<?php echo $i; ?>" id="hdnansid" value="<?php echo attr($getStateResArr[$icount]['ans_id']); ?>" />
										    <tr>
												<td width="15%" height="39" align="left" valign="middle" class="add_title">Option <?php echo $i; ?></td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" align="left" colspan="5" valign="middle"><input type="text" name="txtans<?php echo $i; ?>"  style="width:100%; height:23px; font-size:14px" value="<?php echo attr($getStateResArr[$icount]['options']); ?>" /></td>
												<td  align="left" valign="middle" ></td>
												<td width="33%" align="left"  valign="middle" ><select class="txtlvl4" name="txtlvl<?php echo $i; ?>" id="txtlvl4" >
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
												<td height="23" colspan="7" align="left"><a href="editnm.php?editIdVal=<?php echo $prev;?>&o=p&sname=<?php echo h(\$_REQUEST['sname']); ?>" ><img src="images/previous.jpg" height="50"  width="100" /></a><br /><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Previous Question</em></span></td>
												<td height="23"  colspan="2"align="right"><a href="editnm.php?editIdVal=<?php echo $next; ?>&o=n&sname=<?php echo h(\$_REQUEST['sname']); ?>"><img src="images/next.jpg" height="50"  width="100" /></a><br /><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Next Question</em></span></td>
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
				window.location="editnm.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";
		}
		//-------------------------------------------------------------------------Function Change
		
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
		$( document ).ready(function() {
			var id=$('.txtlvl').val();
			if(id==55){
			$('.vkpar').show();
			}else{
			$('.vkpar').hide();
			}
			
		});
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
