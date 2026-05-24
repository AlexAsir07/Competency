<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');





function enc($eval){

	$converter = new Encryption;
	$encoded = $converter->encode($eval);
	
	return $encoded;

}


function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}



$selQry1="select id from ".USPLANNER." order by id desc";
$query1=showDBData( $conn, $selQry1 );


$selQry5="select id,rank as name from ".RANKMASTER." where stat='A' ";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select id,name from ".USSTATUS." where stat='1' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select id,name from ".USVISATYPE." where stat='1' ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select id,name from ".USCOMPANY." where stat='1' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select id,name from ".USTEAM." where stat='1' ";
$query9=showDBData( $conn, $selQry9 );

$selQry4="select id,name from ".USAPPROVAL." where stat='1' ";
$query4=showDBData( $conn, $selQry4 );

$selQry3="select id,name from ".USLOCATION." where stat='1' ";
$query3=showDBData( $conn, $selQry3 );

$selQry2="select id,name from ".USCATEGORY." where stat='1' ";
$query2=showDBData( $conn, $selQry2 );


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
	
		$selQry55="select id from ".USPLANNER." where ppt_no='".$_REQUEST["txtpptnum"]."' and stat=1 ";
		$query55=showDBData( $conn, $selQry55 );

			if($query55[0]['id']==''){
		
			
				 $insqry="insert into ".USPLANNER." (us_ref_num,app_dt,app_name,ppt_no,app_dob,rnk,pln_ship,poj,doj,cmp_name,visa_typ,app_status,hnd_by,req_by,stat,add_by,add_on,rmk,visa_cat,appt_dt,appt_loc,sub_loc,ref_num) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["txtrefnum"],showDate($_REQUEST["datepicker"]),$_REQUEST["txtsname"],$_REQUEST["txtpptnum"],showDate($_REQUEST["datepicker1"]),$_REQUEST["selrnk"],$_REQUEST["txtplnship"],$_REQUEST["txtpoj"],showDate($_REQUEST["datepicker2"]),$_REQUEST["selcomp"],$_REQUEST['selvtyp'],$_REQUEST['selast'],$_REQUEST['selpteam'],$_REQUEST['txtreq'],"1",$_SESSION['name'],$date,$_REQUEST['txtrmk'],$_REQUEST["selvcat"],showDate($_REQUEST["datepicker3"]),$_REQUEST["selaloc"],$_REQUEST["selsloc"],$_REQUEST["txtref"]);
			//print_r($var);
			
			$quy1=sqlsrv_query($conn, $insqry, $var);
				if($quy1){
					?><script>alert('Successfully Entered');
					window.location="us_plnr.php";</script><?php
				}else{
					$succMsgVal1= "Error in adding";
				}
			}else{
				$succMsgVal1= "Passport Number is already added";
			}
			

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>COMPETENCY</title>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="css/style.css">
<script>
  $(function() {
    $( "#datepicker" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker1" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-70:+0",
     dateFormat:"dd/mm/yy"
    });
    $( "#datepicker2" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });
	$( "#datepicker3" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-0:+1",
     dateFormat:"dd/mm/yy"
    });

  });
  </script>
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; "> US VISA Application</td>
							</tr>
							<tr>
								<td align="right"><a href="us_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Application Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Letter Head Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtrefnum" name="txtrefnum" value="<?php echo h(\$_REQUEST['txtrefnum']);?>" /></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Seafarer Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtsname" name="txtsname" value="<?php echo h(\$_REQUEST['txtsname']);?>" /></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Passport Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="txtpptnum" name="txtpptnum" value="<?php echo h(\$_REQUEST['txtpptnum']);?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date Of Birth</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker1" name="datepicker1" value="<?php echo h(\$_REQUEST['datepicker1']);?>" >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Rank </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrnk" name="selrnk" id="selrnk" >
													  <option value="">Select Rank</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query5);$vmcount++){   ?>                                            <option value="<?php echo attr($query5[$vmcount]['id']); ?>" <?php if($query5[$vmcount]['id']==$_REQUEST['selrnk'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Appointment Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker3" name="datepicker3" value="<?php echo h(\$_REQUEST['datepicker3']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Appointment Location</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selaloc" name="selaloc" id="selaloc" >
													  <option value="">Select</option>

													  <?php  
														  for($vicount=0;$vicount<count($query3);$vicount++){   ?>                                            <option value="<?php echo attr($query3[$vicount]['id']); ?>" <?php if($query3[$vicount]['id']==$_REQUEST['selaloc'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vicount]['name']; ?></option>                                            <?php    } ?>
													</select >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Submission Location </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selsloc" name="selsloc" id="selsloc" >
													  <option value="">Select</option>
													  <?php  
														  for($vjcount=0;$vjcount<count($query3);$vjcount++){   ?>                                            <option value="<?php echo attr($query3[$vjcount]['id']); ?>" <?php if($query3[$vjcount]['id']==$_REQUEST['selsloc'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vjcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
											</tr>
											
											
											
											
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Planned Ship</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="txtplnship" name="txtplnship" value="<?php echo h(\$_REQUEST['txtplnship']);?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date of Joining</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo h(\$_REQUEST['datepicker2']);?>" >
                                                    </td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Port of Joining </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<input type="text" id="txtpoj" name="txtpoj" value="<?php echo h(\$_REQUEST['txtpoj']);?>" /></td>
											</tr>
											
											
											
											
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Company name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><select class="selcomp" name="selcomp" id="selcomp" >
													  <option value="">Select</option>
													  <?php  
														  for($vccount=0;$vccount<count($query8);$vccount++){   ?>                                            <option value="<?php echo attr($query8[$vccount]['id']); ?>" <?php if($query8[$vccount]['id']==$_REQUEST['selcomp'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vccount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Visa Type</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="selvtyp" name="selvtyp" id="selvtyp" >
													  <option value="">Select</option>
													  <?php  
														  for($vbcount=0;$vbcount<count($query7);$vbcount++){   ?>                                            <option value="<?php echo attr($query7[$vbcount]['id']); ?>" <?php if($query7[$vbcount]['id']==$_REQUEST['selvtyp'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vbcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">Visa Category</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="selvcat" name="selvcat" id="selvcat" >
													  <option value="">Select</option>
													  <?php  
														  for($vgcount=0;$vgcount<count($query2);$vgcount++){   ?>                                            <option value="<?php echo attr($query2[$vgcount]['id']); ?>" <?php if($query2[$vgcount]['id']==$_REQUEST['selvcat'] ){?> selected="selected" <?php }?> ><?php echo $query2[$vgcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
												
											</tr>
										    <tr>
											
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Processed By</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selpteam" name="selpteam" id="selpteam" >
													  <option value="">Select</option>
													  <?php  
														  for($vdcount=0;$vdcount<count($query9);$vdcount++){   ?>                                            <option value="<?php echo attr($query9[$vdcount]['id']); ?>" <?php if($query9[$vdcount]['id']==$_REQUEST['selpteam'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vdcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
											
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Requested By</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtreq" name="txtreq" value="<?php echo h(\$_REQUEST['txtreq']);?>" /></td>
                                              <td height="49" align="left" valign="middle" class="add_title">Application Status</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle">
												<select class="selast" name="selast" id="selast" >
													  <option value="">Select Status</option>
													  <option value="Open" <?php if($_REQUEST['selast'] =="Open" ){?> selected="selected" <?php }?> >Open</option>
													  
													  
													</select >	
											  </td>
										     
									      </tr>
										   
										   <tr>
											
										      <td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><textarea id="txtrmk" name="txtrmk" rows="3" cols="20" ><?php echo h(\$_REQUEST['txtrmk']); ?></textarea></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title" ><b>Reference Number</b><br><b><span style="color:#FF6600; font-size:11px; font-family:Arial, Helvetica, sans-serif;"><em>(kindly insert this in Letter Head.)</em></span></b></td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtref" name="txtref"   readonly /></td>
									      </tr>
										  
										  
										  
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Add" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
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
	$(document).ready(function(){
		
		
	//---------------------------------------------------------------------------Level Change  
		$("#selsloc").change(function()
		{
		var id=$(this).val();
		var name=$("#txtsname").val().toUpperCase();
		var name1 = name.substring(0, 3);
		var dob=$("#datepicker1").val();
		var dob1 = dob.substring(3, 5);
		var num=<?php echo $query1[0]['id']+1; ?>;
		var arr2=["","CHN","MUM","DEL","COK","HYD","KOL"];
		
		var dataString = name1+dob1+num+arr2[id];
		//alert(arr2[id]);
		
			
				//alert(dataString);
				
				
				$("#txtref").val(dataString);
				
			
		
		});
	
	
	});
	
	
	
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				var app_dt = $("#datepicker").val();
				var lh_num = $("#txtrefnum").val();
				var sea_name = $("#txtsname").val();
				var ppt_num = $("#txtpptnum").val();
				var dob = $("#datepicker1").val();
				var rank = $("#selrnk").val();
				var appt_dt = $("#datepicker3").val();
				var appt_loc = $("#selaloc").val();
				var sub_loc = $("#selsloc").val();
				
				var pln_shp = $("#txtplnship").val();
				var doj = $("#datepicker2").val();
				var poj = $("#txtpoj").val();
				var comp = $("#selcomp").val();
				var visa_typ = $("#selvtyp").val();
				
				var visa_cat = $("#selvcat").val();
				var pro_by = $("#selpteam").val();
				var req_by = $("#txtreq").val();
				var app_stat = $("#selast").val();
				var rmk = $("#txtrmk").val();
				
				
				if( app_dt === '') {
					alert('Please enter Application Date');
					$("#selst").focus();
				}
				else if( lh_num === '') {
					alert('Please enter LetterHead Number');
					$("#selst").focus();
				}
				else if( sea_name === '') {
					alert('Please enter Seafarer name');
					$("#selst").focus();
				}
				else if( ppt_num === '') {
					alert('Please enter Passport number');
					$("#selst").focus();
				}
				else if( dob === '') {
					alert('Please enter Date of Birth');
					$("#selst").focus();
				}
				else if( rank === '') {
					alert('Please select Rank');
					$("#selst").focus();
				}
				else if( appt_dt === '') {
					alert('Please enter Appointment Date');
					$("#selst").focus();
				}
				else if( appt_loc === '') {
					alert('Please enter Appointment Location');
					$("#selst").focus();
				}
				else if( sub_loc === '') {
					alert('Please select Submission Location');
					$("#selst").focus();
				}
				else if( pln_shp === '') {
					alert('Please enter Planned Ship');
					$("#selst").focus();
				}
				else if( doj === '') {
					alert('Please enter Date of Joining');
					$("#selst").focus();
				}
				else if( poj === '') {
					alert('Please enter Port Of Joining');
					$("#selst").focus();
				}
				else if( comp === '') {
					alert('Please Select Company');
					$("#selst").focus();
				}
				else if( visa_typ === '') {
					alert('Please Select Visa Type');
					$("#selst").focus();
				}
				else if( visa_cat === '') {
					alert('Please Select Visa Category');
					$("#selst").focus();
				}
				else if( pro_by === '') {
					alert('Please Select Process By');
					$("#selst").focus();
				}
				else if( req_by === '') {
					alert('Please enter Requested By');
					$("#selst").focus();
				}
				else if( app_stat === '') {
					alert('Please select Application Status');
					$("#selst").focus();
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
				window.location="add_us_plnr.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
