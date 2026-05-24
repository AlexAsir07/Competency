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

function get_id($date){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 c_id from ".CREWVIEW." where crew_id='".$date."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['c_id'];
}
function get_rank($id){
	$conn=estDBConnForcontinentalwhoswho();
	$selQry555="select top 1 rank from ".RANKMASTER." where id='".$id."' ";
	$query555=showDBData( $conn, $selQry555 );	
	return $query555[0]['rank'];
}

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
    $val = $value[2].'-'.$value[1].'-'.$value[0]; 
	if($val=='1900-01-01'){
		return '';
	}else{
		return $val;
	}
}

$selQry5="select * from ".FLAG." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".PIC." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".ENDORSEMENT." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

$selQry8="select * from ".POPIC." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );




if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
	

			$selQry1="select * from ".FSE." where stat='A' and cr_cd='".$_REQUEST["txtcrwid"]."' and flag ='".$_REQUEST["selvssl"]."'  and ty_ed ='".$_REQUEST["selend"]."'";
			$query1=showDBData( $conn, $selQry1 );
				if($query1[0]['id']==''){
			
			
				$insqry="insert into ".FSE." (cr_cd,name,l_name,rnk,vssl,flag,ty_ed,doa,ex_cra,f_trm,status,sft_vssl,rft_vssl,pic,stat,rem,add_by,add_on,po,cost,pic_po,curr,vendor_code) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["txtcrwid"],$_REQUEST["txtcrwname"],$_REQUEST["txtcrwname2"],$_REQUEST["selrank"],$_REQUEST["txtmob"],$_REQUEST["selvssl"],$_REQUEST["selend"],showDate($_REQUEST["txtdoa"]),showDate($_REQUEST["txtcra"]),showDate($_REQUEST["txtrft"]),$_REQUEST["txteml"],showDate($_REQUEST["txtsft"]),showDate($_REQUEST["txtrftv"]),$_REQUEST["selacc"],'A',$_REQUEST["txtprem"],$_SESSION['name'],$date,$_REQUEST["txtpo"],$_REQUEST["txtcost"],$_REQUEST["selaccpo"],$_REQUEST["txtcurr"],$_REQUEST["txtvencode"]);
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
						window.location="fseplnr.php";</script><?php
					}else{
						$succMsgVal1= "Error in adding";
					}
				
				}else{
					
					$succMsgVal1= "Already Exists!";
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
    $( "#txtdoa" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
  
	$( "#txtcra" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtrft" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtsft" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
     dateFormat:"dd/mm/yy"
    });
	$( "#txtrftv" ).datepicker({
     changeMonth:true,
     changeYear:true,
     yearRange:"-30:+30",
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
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="fseplnr.php" class="addlink" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Home</em></a>  | <a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Flag State Endorsement </td>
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
												
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Code/Ext ID</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo h(\$_REQUEST['txtcrwid']);?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Firstname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname"  value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Lastname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtcrwname2" name="txtcrwname2" value="<?php echo h(\$_REQUEST['txtcrwname2']);?>" /></td>
												
											</tr>
											
											<tr>
											
											  <td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><input type="text" id="selrank" name="selrank" class="selrank" value="<?php echo h(\$_REQUEST['selrank']);?>" />
                                                    </td>
												  <td width="12%" height="39" align="left" valign="middle" class="add_title">Status </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle" ><input type="text" id="txteml" name="txteml" value="<?php echo h(\$_REQUEST['txteml']);?>" /></td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Name</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtmob" name="txtmob" value="<?php echo h(\$_REQUEST['txtmob']);?>" /></td>
											</tr>
											
										    <tr>
												
											<td width="12%" height="39" align="left" valign="middle" class="add_title">Flag</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                  <option value="">Select Flag</option>
												 
												  
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query5);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query5[$vlcount]['id']); ?>" <?php if($query5[$vlcount]['id']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vlcount]['name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Type of Endorsement
 </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select  name="selend" id="selend" >
													  <option value="">Select Type</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query7);$vmcount++){   ?>                                            <option value="<?php echo attr($query7[$vmcount]['id']); ?>" <?php if($query7[$vmcount]['id']==$_REQUEST['selend'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vmcount]['name']; ?></option>                                            <?php    } ?>
													</select >												</td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date of Application
</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtdoa" name="txtdoa" value="<?php echo h(\$_REQUEST['txtdoa']);?>" ></td>
												
												
											</tr>
										    <tr>
												
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Expiry of CRA</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle">
												<input type="text" id="txtcra" name="txtcra" value="<?php echo h(\$_REQUEST['txtcra']);?>" readonly >
												</td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Receipt of Full Term </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
														<input type="text" id="txtrft" name="txtrft" value="<?php echo h(\$_REQUEST['txtrft']);?>" >																				</td>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">Shipment of FT to vessel </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle">
											  <input type="text" id="txtsft" name="txtsft" value="<?php echo h(\$_REQUEST['txtsft']);?>" >
											  
											  </td>
	
											</tr>
										   
                                             
										
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Receipt of FT by vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtrftv" name="txtrftv" value="<?php echo h(\$_REQUEST['txtrftv']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Accountability</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><select class="selacc" name="selacc" id="selacc" >
													  <option value="">Select</option>
													  <?php  
														  for($vycount=0;$vycount<count($query6);$vycount++){   ?>                                            <option value="<?php echo attr($query6[$vycount]['name']); ?>" <?php if($query6[$vycount]['name']==$_REQUEST['selacc'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vycount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
													<td width="12%" height="39" align="left" valign="middle" class="add_title">Accountability - PO Coordinator</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><select class="selaccpo" name="selaccpo" id="selaccpo" >
													  <option value="">Select</option>
													  <?php  
														  for($vrcount=0;$vrcount<count($query8);$vrcount++){   ?>                                            <option value="<?php echo attr($query8[$vrcount]['name']); ?>" <?php if($query8[$vrcount]['name']==$_REQUEST['selaccpo'] ){?> selected="selected" <?php }?> ><?php echo $query8[$vrcount]['name']; ?></option>                                            <?php    } ?>
													</select ></td>
											
											
											  
											  </tr>
											  <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PO Number</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtpo" name="txtpo" value="<?php echo h(\$_REQUEST['txtpo']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Cost</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtcost" name="txtcost" value="<?php echo h(\$_REQUEST['txtcost']);?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Remarks</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><textarea id="txtprem" name="txtprem"><?php echo h(\$_REQUEST['txtprem']);?></textarea></td>
											
											
											  
											  </tr>
											  
											  
											   <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Currency</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtcurr" name="txtcurr" value="<?php echo h(\$_REQUEST['txtcurr']);?>" readonly></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vendor Code</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtvencode" name="txtvencode" value="<?php echo h(\$_REQUEST['txtvencode']);?>" readonly></td>
												
											
											
											  
											  </tr>
										    <tr>
												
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
		
		$("#dvtr").hide();
	//---------------------------------------------------------------------------Level Change  
		$("#txtcrwid").change(function()
		{
		var id=$(this).val();
		var dataString = 'id='+ id;
		//alert(id);
		
			$.ajax
			({
			type: "POST",
			url: "ajax_id.php",
			data: dataString,
			cache: false,
			dataType: "json",
			success: function(data) {
				//alert(data[7]);
				if(data[7]===null){
					var tr_data='';
				}else{
					var tr_data=data[7];
				}
				//alert(tr_data);
				
				//alert(dataString1);
				$("#txtcrwname").val(data[0]);
				$("#txtcrwname2").val(data[1]);
				$(".selrank").val(data[10]);
				$("#txteml").val(data[8]);
				$("#txtmob").val(data[9]);
				
				//$("#txtcrwname").val(data[0]);
				//$("#txtcrwname2").val(data[1]);
			}
			});
		
		});
		
		$("#selvssl").change(function()
		{
		var id=$(this).val();
		var dataString = 'id='+ id;
		//alert(id);
		
			$.ajax
			({
			type: "POST",
			url: "ajax_flag.php",
			data: dataString,
			cache: false,
			dataType: "json",
			success: function(data) {
				//alert(data[7]);
				
				
				//alert(dataString1);
				$("#txtcurr").val(data[0]);
				$("#txtvencode").val(data[1]);
				
			}
			});
		
		});
		
		$("#txtdoa").change(function()
		{
			var id=$(this).val();
			var dataString = 'id='+ id;
		//alert(id);
		
			$.ajax
			({
			type: "POST",
			url: "ajax_id1.php",
			data: dataString,
			cache: false,
			dataType: "json",
			success: function(data) {
				$("#txtcra").val(data[0]);
				}
			});
		});
	
	});
	
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				
				var cr_nme = $("#txtcrwname").val();
				var cr_l_nme=$("#txtcrwname2").val();
				var cr_id = $("#txtcrwid").val();
				var rnk = $("#selrank").val();
				var flag = $("#selvssl").val();
				var end = $("#selend").val();
				
				
				var doa = $("#txtdoa").val();
				var cra = $("#txtcra").val();
				var rft = $("#txtrft").val();
				
				var sft = $("#txtsft").val();
				var rftv = $("#txtrftv").val();
				
				var status = $("#txteml").val();
				var vsl = $("#txtmob").val();
				
				var plannedby = $("#selacc").val();
				var po = $("#selaccpo").val();
				
				
				
			
				
				if( cr_id === '') {
					alert('Please enter crew code');
					$("#txtcrwid").focus();
				}
				
				
				else if(cr_nme === '') {
					
					alert('Please enter name');
					$("#txtcrwname").focus();
				}
				else if(cr_l_nme === '') {
					//alert(today);
					alert('Please enter last name');
					$("#txtcrwname2").focus();
				}
				
				
								
				
				else if( rnk === '') {
					alert('Please Select Rank');
					$("#selrank").focus();
				}
				
				
				else if(status === '') {
					alert('Please Select status');
					$("#txteml").focus();
				}
				else if( vsl === '') {
					alert('Please Select Vessel');
					$("#txtmob").focus();
				}
				else if( flag === '') {
					alert('Please Select flag');
					$("#selvssl").focus();
				}
				
				
				
				
				
				else if( end === '') {
					alert('Please Select Endorsement');
					$("#selend").focus();
				}
				
				
				else if( doa === '') {
					alert('Please Enter  Date of Application');
					$("#txtdoa").focus();
				}
				else if( cra === '') {
					alert('Please Enter Expiry of CRA');
					$("#txtcra").focus();
				}
				/* else if( rft === '') {
					alert('Please Enter  Receipt of Full Term');
					$("#txtrft").focus();
				}
				else if( sft === '') {
					alert('Please Enter Shipment of FT to vessel');
					$("#txtsft").focus();
				}else if( rftv === '') {
					alert('Please Enter  Receipt of FT by vessel');
					$("#txtrftv").focus();
				} */
				
				
				
				
				else if( plannedby === '') {
					alert('Please Select Accountability');
					$("#selacc").focus();
				}
				else if( po === '') {
					alert('Please Select PO Accountability');
					$("#selaccpo").focus();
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
				window.location="addfse.php";
		}
		
		
	
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
