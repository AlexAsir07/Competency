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

$selQry545="SELECT top 1 p_q_id as dd  FROM  ".NMQUESTION." where fn_id=55 and stat='A' order by p_q_id desc";
$query545=showDBData( $conn, $selQry545 );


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
			$p_id=($_REQUEST["gender"]+$query545[0]['dd']);
			//echo $query545[0]['p_q_id'];
				 $upsqry="insert into ".NMQUESTION." (fn_id,typ_id,qus,image_filename,stat,add_by,add_on,p_q_id,par) values (?,?,?,?,?,?,?,?,?) ";
				 $var = array($_REQUEST["txtlvl"],$_REQUEST["txttyp"],addslashes(($_REQUEST["txtStatename"])),$insertFileName,'A',$_SESSION['name'],$date,$p_id,addslashes($_REQUEST["txtpara"]));
				 //print_r($var);
				 $quy1=sqlsrv_query($conn, $upsqry, $var);
				 if($quy1){
					 $selQry="select top 1 a.qus_id from ".NMQUESTION." a  order by a.qus_id desc   " ;
					 $getStateResArr=showDBData($conn,$selQry);
					for($k=1;$k<5;$k++){
						 $upsqry1="insert into ".NMANSWER."  (qus_id,options,answer) values (?,?,?) ";
						 $var1 = array($getStateResArr[0]['qus_id'],addslashes(strip_tags($_REQUEST["txtans".$k])),$_REQUEST["txtlvl".$k]);
						 //print_r($var1); $text = str_replace(' ', '_', $text); iconv('UTF-8', 'ISO-8859-1', $val)
						 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
						
					}
					
					$succMsgVal="Successfully added "; 
				}else{
					$succMsgVal="Some error in the questions"; 
				}
			}
$selQry5="select * from ".NMFUNCTION." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".NMTYPE." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$setTokenVal=time().rand(9, 999999);
}else {
//End : Get State Details to Edit

//Start : Get Edit State Details
//$selQry="select a.*,b.*,c.testname area,d.test_name func from ".WRQUS." a join ".WROPT." b on a.qus_id=b.qus_id  join ".AREAS." c on a.a_id=c.a_id join ".TEST." d on a.test_id=d.test_id where a.qus_id='".$_REQUEST["editIdVal"]."'" ;
//$getStateResArr=showDBData($conn,$selQry);
//End : Get Edit State Details



//$selQry7="select * from ".SHIP." where stat='A'";
//$query7=showDBData( $conn, $selQry7 );

$selQry5="select * from ".NMFUNCTION." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".NMTYPE." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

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
								<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a>  | <a href="wnm.php" class="addlink"><em>Back to Written Question</em></a></td>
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
												<td width="18%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl" >
													<?php  
														  for($jcount=0;$jcount<count($query5);$jcount++){    ?>
													<option value="<?php echo attr($query5[$jcount]['id']); ?>" <?php if(($query5[$jcount]['id']==$_REQUEST['txtlvl']) ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['fn_nme']; ?></option>
													<?php    } ?>
											  </select ></td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title">Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											    <td width="18%" align="left" valign="middle"><select class="txttyp" name="txttyp" id="txttyp" >
                                                  <?php  
														  for($kjcount=0;$kjcount<count($query6);$kjcount++){    ?>
                                                  <option value="<?php echo attr($query6[$kjcount]['id']); ?>" <?php if(($query6[$kjcount]['id']==$_REQUEST['txttyp']) ){?> selected="selected" <?php }?> ><?php echo $query6[$kjcount]['name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="10%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="10%" align="left" valign="middle" class="add_title"></td>
												<td width="20%" align="left" valign="middle"></td>
<!--												<td width="9%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="3%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="txtrnk" name="txtrnk" id="txtrnk" style="width: 200px" >
													<option value="">Select Rank</option>
													
											  </select ><br /><span style="color:#FF6600; font-size:14px; font-family:Arial, Helvetica, sans-serif;"><em>Optional.</em></span></td>
-->											</tr>
										    <tr class="vkqus">
												<td width="13%" height="39" align="left" valign="middle" class="add_title">New Question</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="radio" name="gender" value="1" class="vktype" > Yes
  <input type="radio" name="gender" value="0" class="vktype1"  checked> No</td>
												<td width="9%" height="39" align="left" valign="middle" class="add_title">&nbsp;</td>
												<td width="1%" align="left" valign="middle" class="add_title">&nbsp;</td>
											 	<td width="18%" align="left" valign="middle">&nbsp;</td>
												<td width="10%" height="39" align="left" valign="middle" class="add_title"></td>
												<td width="10%" align="left" valign="middle" class="add_title"></td>
												<td width="20%" align="left" valign="middle"></td>
											</tr>
										    <tr class="vkpara">
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Paragraph</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td colspan="6" align="left" valign="middle"><textarea name="txtpara" id="txtpara" class="txtpara" style="width:100%;  font-size:14px"><?php echo $getStateResArr[0]['question']; ?></textarea></td>
												<td width="20%" align="left" valign="middle" ></td>
											</tr>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Question</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td colspan="6" align="left" valign="middle"><textarea name="txtStatename" id="txtStatename" style="width:100%;  font-size:14px"><?php echo $getStateResArr[0]['question']; ?></textarea></td>
												<td width="20%" align="left" valign="middle" ></td>
											</tr>
											<tr>
												<td height="110" align="left" valign="middle" class="add_title">Image</td>
												<td align="left" valign="middle" class="add_title">:</td>
												<td colspan="7" align="left" valign="middle"><input type="file" name="userfile" id="userfile" size="67" style="height:30px;" ><br /><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>Extensions are .jpg,.gif,.png,.jpeg. </em></span></td>
											</tr>
											<?php   for($icount=1;$icount<5;$icount++) { ?>
										    <tr>
												<td width="13%" height="39" align="left" valign="middle" class="add_title">Option  <?php echo $icount; ?></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td  align="left" colspan="5" valign="middle"><input type="text" name="txtans<?php echo $icount; ?>" id="txtStatename1" style="width:100%; height:23px; font-size:14px"  /></td>
												<td  align="left" valign="middle" > &nbsp;Answer</td>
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

				window.location="addnm.php";
		}
		
				//---------------------------------------------------------------------------Level Change  
		$(".txtlvl").change(function()
		
		{
		var id=$(this).val();
		
		//alert(id);
		
		if(id==55){
			
			$('.vkqus').show();
		}
		});
		
		//---------------------------------------------------------------------------Type Change  
		$(".vktype").click(function()
		{
		var id=$(this).val();
		
		//alert(id);
		
		
			
			$('.vkpara').show();
		
		});	
		
		//---------------------------------------------------------------------------Type Change  
		$(".vktype1").click(function()
		{
		var id=$(this).val();
		
		//alert(id);
		
		
			
			$('.vkpara').hide();
		
		});		
		
		$( document ).ready(function() {
			var id=$('.txtlvl').val();
			if(id==5){
			$('.vkqus').show();
			$('.vkpara').hide();
			}else{
			$('.vkpara').hide();
			$('.vkqus').hide();
			}
			
		});
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
