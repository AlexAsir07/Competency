<?php
/*
* @version		$Id: stateAdd.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
	error_reporting(0);

include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

//Start : Get State Details to Edit
if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){

//$selQry9="select * from ".APPTRAINNEEDCUM."  where c_id='".$_REQUEST['editIdVal']."' and vssl_id='".$_REQUEST["txtshp"]."' ";
//$query9=showDBData( $conn, $selQry9 );

$selQry9="select * from ".APPTRAINNEEDCUM."  where c_id='".$_REQUEST['editIdVal']."' ";
$query9=showDBData( $conn, $selQry9 );
if($query9[0]['c_id']!=""){

//				$sql ="delete  from  ".APPTRAINNEEDCUM." where c_id='".$_REQUEST['editIdVal']."' ";
//				$qury1=sqlsrv_query($conn,$sql);
//				
//				$sql1 ="delete  from  ".APPTRAINNEED." where c_id='".$_REQUEST['editIdVal']."' ";
//				$qury2=sqlsrv_query($conn,$sql1);
				
				$sql ="delete  from  ".APPTRAINNEEDCUM." where c_id='".$_REQUEST['editIdVal']."' ";
				$qury1=sqlsrv_query($conn,$sql);
				
				$sql1 ="delete  from  ".APPTRAINNEED." where c_id='".$_REQUEST['editIdVal']."' ";
				$qury2=sqlsrv_query($conn,$sql1);

}
			$c_count=$_REQUEST['hdnFrmcount'];
			for($km=0;$km<$c_count;$km++){
			if($_REQUEST["option13".$km]==''){
			$training='';
			}else{
			$training= implode(",",$_REQUEST["option13".$km]);
			}
			$st_date= showDate($_REQUEST["datepicker".$km]);
			$ed_date= showDate($_REQUEST["datepicker1".$km]);
			$sign_date= showDate($_REQUEST["datepicker2".$km]);
			
			$insqry="insert into ".APPTRAINNEEDCUM." (c_id,r_st_date,r_ed_date,sign_off_date,vssl_id,Sign_id,tr_id,adm_id,add_by,add_on,app_name,app_rnk) values (?,?,?,?,?,?,?,?,?,?,?,?) ";
			$var = array($_REQUEST['editIdVal'],$st_date,$ed_date,$sign_date,$_REQUEST["txtshp".$km],$_REQUEST["txtlvl".$km],$training,$_SESSION['SESS_ADMIN_ID'],$_SESSION['name'],$date,$_REQUEST["txtappname".$km],$_REQUEST["txtrnk".$km]);
//			print_r($var);


			$quy1=sqlsrv_query($conn, $insqry, $var);
			if($quy1){
			if($_REQUEST["option13".$km]!=''){
				foreach ($_REQUEST['option13'.$km] as $selectedtype){
				
					$insqry1="insert into ".APPTRAINNEED." (c_id,tr_id,adm_id,vssl_id) values (?,?,?,?) ";
					$var1 = array($_REQUEST['editIdVal'],$selectedtype,$_SESSION['SESS_ADMIN_ID'],$_REQUEST["txtshp".$km]);
					$quy2=sqlsrv_query($conn, $insqry1, $var1);
				}
			}
				$succMsgVal="Successfully added ";
				header("Location:appadd.php");
			}else{
			
				$succMsgVal="Not inserted ";
			}
			
			}

}



$selQry="SELECT a.c_id,a.lastname,a.crew_id,a.crew_name,b.rank FROM ".CREWVIEW." a  left join ".RANKMASTER." b on a.Rank=b.id  where a.c_id='".$_REQUEST['editIdVal']."'  ";
$getlvlResArr=showDBData( $conn, $selQry );

$selQry5="select * from ".VESSEL." where stat='A' order by vssl_name asc";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".SIGNOFF." where stat='A' order by sign_name asc ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".APPTRAIN." where stat='A'  order by app_tr asc ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".APPTRAINNEEDCUM." where c_id='".$_REQUEST['editIdVal']."' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".APPRANK." where stat='A'  order by rnk_nm asc";
$query9=showDBData( $conn, $selQry9 );


$setTokenVal=time().rand(9, 999999);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Appraisal Trainings</title>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="mm_entertainment.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script>
  $(function() {
    $( "#datepicker" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	
	$( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });

  });
  </script>
  <style>
.multiselect {
    width:80%;
    height:18em;
    border:solid 1px #c0c0c0;
    overflow:auto;
}
 
.multiselect label {
    display:block;
}
 
.multiselect-on {
    color:#ffffff;
    background-color:#000099;
}
	.ontop {
		z-index: 999;
		width: 100%;
		height: 130%;
		top: 0;
		left: 0;
		display: none;
		position: absolute;				
		background-color:#ECECEC;
		color: #ffffff;
		opacity: .9;
		filter: alpha(opacity = 20);
	}
	.add_title{
		color:#000000;
	
	
	}
  </style>
</head>
<body bgcolor="#ECECEC">

	<div id="add_vssl" class="ontop" >
				<form class="formadmin" id="formadmin" name="formadmin" method="post"  enctype="multipart/form-data">
  <?php echo csrf_field(); ?>
				<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
				<table width="31%" align="center" border="0" style="margin-top:10%;" >
					<tr height="20%">
						<td width="100%" colspan="2" align="center" style="color:black;"><strong>Add Vessel name</strong></td>
					</tr>
					<tr height="20%">
						<td width="35%" style="color:black;font-weight:bold">Vessel name :</td>
						<td width="65%"><input type="type" name="txtvssl" id="txtvssl"  /></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><input type="button" class="addcladbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closeaddbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
					</tr>
				</table>
				</form>
			</div>
	<div id="add_engg" class="ontop" >
				<form class="formadmin" id="formadmin" name="formadmin" method="post"  enctype="multipart/form-data">
  <?php echo csrf_field(); ?>
				<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
				<table width="31%" align="center" border="0" style="margin-top:10%;" >
					<tr height="20%">
						<td width="100%" colspan="2" align="center" style="color:black;"><strong>Add Review Reason</strong></td>
					</tr>
					<tr height="20%">
						<td width="35%" style="color:black;font-weight:bold">Review Reason</td>
						<td width="65%"><input type="type" name="txtengg" id="txtengg"  /></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><input type="button" class="addcladbutton1" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closeaddbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
					</tr>
				</table>
				</form>
			</div>
	<div id="add_tr" class="ontop" >
				<form class="formadmin" id="formadmin" name="formadmin" method="post"  enctype="multipart/form-data">
  <?php echo csrf_field(); ?>
				<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
				<table width="31%" align="center" border="0" style="margin-top:10%;" >
					<tr height="20%">
						<td width="100%" colspan="2" align="center" style="color:black;"><strong>Add Training</strong></td>
					</tr>
					<tr height="20%">
						<td width="35%" style="color:black;font-weight:bold">Training name</td>
						<td width="65%"><input type="type" name="txttr" id="txttr"  /></td>
					</tr>
					<tr>
						<td colspan="2" align="center"><input type="button" class="addcladbutton2" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closeaddbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
					</tr>
				</table>
				</form>
			</div>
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Appraisal Trainings</td>
							</tr>
							<tr>
								<td align="right"><a href="appadd.php" class="addlink"><em>Back to Appraisal </em></a></td>
							</tr>
							<tr>
								<td align="center">
									<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
									<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
									<input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
									<input type="hidden" name="hdnFrmcount" id="hdnFrmcount" value="<?php echo count($query8);?>" />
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><input type="text" value="<?php echo attr($getlvlResArr[0]['crew_id']); ?>" readonly />
													</td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="20%" align="left" valign="middle"><input type="text" value="<?php echo attr($getlvlResArr[0]['crew_name']." ".$getlvlResArr[0]['lastname']); ?>" readonly /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="21%" align="left" valign="middle"><input type="text"  value="<?php echo attr($getlvlResArr[0]['rank']); ?>" readonly /></td>
											</tr>
											<?php for($ijcount=0;$ijcount<count($query8);$ijcount++){  ?>

											<tr>
												<td colspan="9"><strong>Appraisal <?php echo $ijcount+1;?>:</strong></td>
											
											</tr>
											<tr>
												<td   align="left" valign="middle" class="add_title">Review Start Date</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><input type="text" id="datepicker" name="datepicker<?php echo $ijcount;?>" value="<?php if($query8[$ijcount]['r_st_date']!=""){if(date_format($query8[$ijcount]['r_st_date'],'d/m/Y')=='01/01/1900'){ echo "";} else {echo date_format($query8[$ijcount]['r_st_date'],'d/m/Y');}} ?>"></td>
												<td  align="left" valign="middle" class="add_title">Review End Date</td>
												<td align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1<?php echo $ijcount;?>" value="<?php if($query8[$ijcount]['r_ed_date']!=""){ if(date_format($query8[$ijcount]['r_ed_date'],'d/m/Y')=='01/01/1900'){ echo "";} else { echo date_format($query8[$ijcount]['r_ed_date'],'d/m/Y');}}?>"></td>
												<td  align="left" valign="middle" class="add_title">Sign Off Date</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2<?php echo $ijcount;?>" value="<?php if($query8[$ijcount]['sign_off_date']!=""){ if(date_format($query8[$ijcount]['sign_off_date'],'d/m/Y')=='01/01/1900'){ echo "";} else { echo date_format($query8[$ijcount]['sign_off_date'],'d/m/Y'); }} ?>"></td>
											</tr>
										    <tr>
												<td  height="39" align="left" valign="middle" class="add_title">Vessel name</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><select class="txtshp" name="txtshp<?php echo $ijcount;?>" id="txtshp" >
													<option value="">Select Vessel</option>
													<?php  
														  for($icount=0;$icount<count($query5);$icount++){   ?>
													<option value="<?php echo attr($query5[$icount]['v_id']); ?>" <?php if($query5[$icount]['v_id']==$query8[$ijcount]['vssl_id'] ){?> selected="selected" <?php }?> ><?php echo $query5[$icount]['vssl_name']; ?></option>
													<?php    } ?> 
												</select ><input type="button" onClick="pop1('add_vssl')" value="ADD" /></td>
												<td  height="39" align="left" valign="middle" class="add_title">Reason for review</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><select class="txtlvl" name="txtlvl<?php echo $ijcount;?>" id="txtlvl" >
													<option value="">Select Reason</option>
													<?php  
														  for($icount=0;$icount<count($query6);$icount++){   ?>
													<option value="<?php echo attr($query6[$icount]['sign_id']); ?>" <?php if($query6[$icount]['sign_id']==$query8[$ijcount]['Sign_id'] ){?> selected="selected" <?php }?> ><?php echo $query6[$icount]['sign_name']; ?></option>
													<?php    } ?>
											  </select ><input type="button" onClick="pop2('add_engg')" value="ADD" /></td>
												<td  height="39" align="left" valign="middle" class="add_title"></td>
												<td  align="left" valign="middle" class="add_title"></td>
												<td  align="left" valign="middle"></td>
											</tr>
										    <tr>
												<td width="15%" height="44" align="left" valign="middle" class="add_title">Trainings</td>
												<td width="2%" align="left" valign="middle" class="add_title">:</td>
												<td width="38%" colspan="7" align="left" valign="middle"><div class="multiselect"><?php for($kjcount=0;$kjcount<count($query7);$kjcount++) { ?>
					<label><input type="checkbox" name="option13<?php echo $ijcount;?>[]"  value="<?php echo attr($query7[$kjcount]['app_tr_id']); ?>" <?php if(in_array($query7[$kjcount]['app_tr_id'],explode(',',$query8[$ijcount]['tr_id']))){?>  checked="checked" <?php } ?> /><?php echo $query7[$kjcount]['app_tr']; ?></label>
				<?php } ?></div><input type="button" onClick="pop3('add_tr')" value="ADD" /></td>
											</tr>
										    <tr>
												<td  height="39" align="left" valign="middle" class="add_title">Name of Appraiser</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><input type="text" id="txtappname" class="txtappname" name="txtappname<?php echo $ijcount;?>"  value="<?php echo attr($query8[$ijcount]['app_name'] ?>"/></td>
												<td  height="39" align="left" valign="middle" class="add_title">Appraiser's Rank</td>
												<td  align="left" valign="middle" class="add_title">:</td>
												<td  align="left" valign="middle"><select class="txtrnk" name="txtrnk<?php echo $ijcount); ?>" id="txtrnk" >
													<option value="">Select Rank</option>
													<?php  
														  for($icount=0;$icount<count($query9);$icount++){   ?>
													<option value="<?php echo attr($query9[$icount]['rnk_id']); ?>" <?php if($query9[$icount]['rnk_id']==$query8[$ijcount]['app_rnk'] ){?> selected="selected" <?php }?> ><?php echo $query9[$icount]['rnk_nm']; ?></option>
													<?php    } ?>
											  </select ></td>
												<td  height="39" align="left" valign="middle" class="add_title"></td>
												<td  align="left" valign="middle" class="add_title"></td>
												<td  align="left" valign="middle"></td>
											</tr>
											
											<?php  } ?>
											
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Update" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
//				var level = $("#txtlvl2").val();
//				var type = $("#txtdep").val();
//				var shiptype = $("#txtshp").val();
//				var func = $("#txtlvel").val();
//				var area = $("#txttyp").val();
//				var question = $("#txtStatename").val();
//				var myarray = [];
//				//alert(myarray);
//				if(level === '') {
//					alert('Please Select  Level');
//					$("#txtlvl2").focus();
//				}
//				else if(type == null) {
//					alert('Please Select Department');
//					$("#txtdep").focus();
//				}
//				//else if(shiptype != '' && func === '' && area === '') {
////					alert('Please Select Function');
////					$("#txtshp").focus();
////				}
////				else if(shiptype != '' && func != '' && area === '') {
////					alert('Please Select Area');
////					$("#txtlvel").focus();
////				}
//				else if(question === '') {
//					alert('Please Enter Question');
//					$("#txtStatename").focus();
//				}
//				else
//				{
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();
//				}
		}				
		//--------------------------------------------------------------------------------Page Refresh
		function callBackFun(){ 
				window.location="appedit.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";
		}
		
		function pop2(div) {
			document.getElementById(div).style.display = 'block';
		
		
		}
		function pop1(div) {
				document.getElementById(div).style.display = 'block';
				

		}
		function pop3(div) {
				document.getElementById(div).style.display = 'block';
				

		}
		function hide(div) {
			document.getElementById(div).style.display = 'none';
		}
		function pop4(div,id) {
			cId = id;
			document.getElementById(div).style.display = 'block';
			
			$.ajax({
				url : "editadmindetails.php",
				data : { "cId":cId},
				type : "POST",
				datatype: "json",
				success: function(data){
					//alert(data);
					var returnedData = JSON.parse(data);
					//alert(returnedData.fname);
					$("#txteditfullname").val(returnedData.fname);
					$("#txtedituname").val(returnedData.uname);
					$("#txteditpass").val(returnedData.pwd);
					
					
					
				}
			});
				

		}
	$(".closeaddbutton").on('click',function(){
		window.location="appedit.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";	
	});
		
	$(".addcladbutton").on('click',function(e){
			var id=$("#txtvssl").val();
				$.ajax({
					url : "adddetails.php",
					data : { "id":id},
					type : "POST",
					datatype: "json",
					success: function(data){
		window.location="appedit.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";	
					}
				});
	});	
	
	$(".addcladbutton1").on('click',function(e){
			var eid=$("#txtengg").val();
				$.ajax({
					url : "adddetails.php",
					data : { "eid":eid},
					type : "POST",
					datatype: "json",
					success: function(data){
		window.location="appedit.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";	
					}
				});
	});	
	
	$(".addcladbutton2").on('click',function(e){
			var tid=$("#txttr").val();
				$.ajax({
					url : "adddetails.php",
					data : { "tid":tid},
					type : "POST",
					datatype: "json",
					success: function(data){
		window.location="appedit.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']); ?>";	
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
