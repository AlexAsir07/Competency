<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
$date1=date('Y-m-d');

//$deck_arr=array("2016-08-02","2016-08-05","2016-08-09","2016-08-12","2016-08-16","2016-08-19","2016-08-23","2016-08-26","2016-08-30","2016-09-02");


//$deck_val=3;
//$engine_val=3;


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

$selQry5="select * from ".INTERVIEWTYPE." where stat='A'";
$query5=showDBData( $conn, $selQry5 );

$selQry6="select * from ".INTERVIEWDEPT." where stat='A' ";
$query6=showDBData( $conn, $selQry6 );

$selQry7="select * from ".RANKMASTER." where stat='A' ";
$query7=showDBData( $conn, $selQry7 );

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1  order by shptyp_name desc";
$query128=showDBData( $conn, $selQry128 );

$selQry129="select * from ".TRAININGMATRIXDET." where stat='A'    ";
$query129=showDBData( $conn, $selQry129 );




$selQry8="select * from ".INTERVIEWFOR." where stat='A'  ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select * from ".INTERVIEWOFFICE." where stat='A'  ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select * from ".INTERVIEWTIMESLOT." where stat='A'  ";
$query10=showDBData( $conn, $selQry10 );


$selQry11="SELECT  vssl_name  FROM ".VESSELMASTER." order by vssl_name asc";
$query11=showDBData( $conn, $selQry11 );

if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){


//			if((!in_array(showDate($_REQUEST["datepicker"]),$master_arr))){
//			echo "vk";
//			}else{
//			
//			echo "ck";
//			}

		
		//echo $fileNamevalue;
		//exit;
		//echo "vijayakumar";
			$selqry44="select  dept,lvl_id from  ".RANKMASTER ."  where stat='A' and  id='".$_REQUEST["selrank"]."'  ";
			$query44=showDBData( $conn, $selqry44 );
			

			

				$dept=$query44[0]['dept'];


			
			$selqry4="select count(course_dt_id) as val from  ".TRAININGPLANNER ."  where stat='A' and course_dt_id='".$_REQUEST["selslot"]."'   ";
			$query4=showDBData( $conn, $selqry4 );
			
			$selqry445="select seat from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."'   ";
			$query445=showDBData( $conn, $selqry445 );
			
			 $selqry412="select c.p_id,c.title from  ".TRAININGPLANNER ." a 
			left join 
			".TRAININGCALENDAR ." b on a.course_dt_id =b.id 
			left join 
			".TRAININGMATRIXDET ." c on a.course_id =c.p_id 
			
			where a.stat='A' and a.cdc ='".$_REQUEST["txtcrwid"]."'
			and (( b.start_date <= (select start_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."' )  and b.end_date >= (select start_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."') )
			 or ( b.start_date <= (select end_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."')  and b.end_date >= (select end_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."')))
			 union
			 select id p_id,'PJF' title from  ".PJFPLANNER ."
				where c_id='".$_REQUEST["txtcode"]."' and
				date between (select start_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."')  and
				(select end_date from  ".TRAININGCALENDAR ."  where stat='A' and id='".$_REQUEST["selslot"]."') 
			 ";
			$query412=showDBData( $conn, $selqry412 );
			

			if($query412[0]['p_id']==''){
			
			
			if ($query4[0]['val']<$query445[0]['seat']  ){
			
			
				$insqry="insert into ".TRAININGPLANNER." (code,cr_fname,cr_lname,cdc,rank,dept,plan_by,add_by,add_on,stat,vssl_typ,vssl_name,course_id,indos,course_dt_id,remarks,mobile,email,airport,tr_cnt,ah_code) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["txtcode"],$_REQUEST["txtcrwfname"],$_REQUEST["txtcrwlname"],$_REQUEST["txtcrwid"],$_REQUEST["selrank"],$dept,$_REQUEST["txtplrname"],$_SESSION['name'],$date,'A',$_REQUEST['selvsl'],$_REQUEST['selvssl'],$_REQUEST["seltr"],$_REQUEST["txtindos"],$_REQUEST['selslot'],$_REQUEST['txtrmks'],$_REQUEST['txtmobile'],$_REQUEST['txtemail'],$_REQUEST['txtairport'],$_REQUEST['seltc'],$_REQUEST['txtahid']);
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
						window.location="trplaner.php";</script><?php
					}else{
						$succMsgVal1= "Error in adding";
					}
				
			
			}else{
					
						$succMsgVal1= "Alloted Seats Exceeded";
					
			}
			}else{
				$succMsgVal1= "Seafarer is planned for - ".$query412[0]['title']." on the Course duration.";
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
<link rel="icon" type="image/ico" href="./images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="./css/style.css">
<script>
  $(function() {
    $( "#datepicker" ).datepicker({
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
					    <td align="right" colspan="2" style="padding-right:10px;"><a href="./logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="./mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="./images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td height="300" align="center" valign="top">
				<table width="100%" border="1">
				  <tr>
					<td width="100%" valign="top">
						<table width="100%" border="0">
							<tr>
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Training Planner </td>
							</tr>
							<tr>
								<td align="right"><a href="./trplaner.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Code Int/Ext </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="txtcode" name="txtcode" value="<?php echo h(\$_REQUEST['txtcode']);?>" ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Firstname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwfname" name="txtcrwfname" value="<?php echo h(\$_REQUEST['txtcrwfname']);?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Lastname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtcrwlname" name="txtcrwlname" value="<?php echo h(\$_REQUEST['txtcrwlname']);?>" /></td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">CDC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtcrwid" name="txtcrwid" value="<?php echo h(\$_REQUEST['txtcrwid']);?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Rank</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
                                                    <option value="">Select Rank</option>
                                                    <?php  
														  for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
                                                    <option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['rank']; ?></option>
                                                    <?php    } ?>
                                                  </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Vessel Type </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="selrank" name="selvsl" id="selvsl" >
													  <option value="">Select Vessel</option>
													  <?php  
														  for($vmcount=0;$vmcount<count($query128);$vmcount++){   ?>                                            <option value="<?php echo attr($query128[$vmcount]['shptyp_id']); ?>" <?php if($query128[$vmcount]['shptyp_id']==$_REQUEST['selvsl'] ){?> selected="selected" <?php }?> ><?php echo $query128[$vmcount]['shptyp_name']; ?></option>                                            <?php    } ?>
													</select >												</td>
											</tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Indos no </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="16%" align="left" valign="middle"><input type="text" id="txtindos" name="txtindos" value="<?php echo h(\$_REQUEST['txtindos']);?>" /></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Vessel</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selvssl" name="selvssl" id="selvssl"  >
                                                  <option value="">Select Vessel</option>
												  <option value="Yet to Assign">Yet to Assign</option>
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query11);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query11[$vlcount]['vssl_name']); ?>" <?php if($query11[$vlcount]['vssl_name']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vlcount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Training</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><select class="seltr" name="seltr" id="seltr" >
                                                  <option value="">Select Training</option>
                                                  <?php  
														  for($vbcount=0;$vbcount<count($query129);$vbcount++){   ?>
                                                  <option value="<?php echo attr($query129[$vbcount]['p_id']); ?>" <?php if($query129[$vbcount]['p_id']==$_REQUEST['seltr'] ){?> selected="selected" <?php }?> ><?php echo $query129[$vbcount]['title']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
										    </tr>
										    <tr>
                                              <td height="49" align="left" valign="middle" class="add_title">Available Slot</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><select class="selslot" name="selslot" id="selslot" >
                                                <option value="">Select Slot</option>
                                                <?php  
												if($query130[0]['id']!=''){
														  for($vpcount=0;$vpcount<count($query130);$vpcount++){  
														  
														   ?>
                                                <option value="<?php echo attr($query130[$vpcount]['id']); ?>" <?php if($query130[$vpcount]['id']==$_REQUEST['selslot'] ){?> selected="selected" <?php }?> ><?php echo $query130[$vpcount]['shptyp_name']; ?></option>
                                                <?php    }} ?>
                                              </select ></td>
										      <td height="49" align="left" valign="middle" class="add_title">Planned by</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="text" id="txtplrname" name="txtplrname" value="<?php echo attr($_SESSION["full"]); ?>" readonly /></td>
										      <td height="49" align="left" valign="middle" class="add_title">Remarks</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><textarea id="txtrmks" name='txtrmks'><?php echo h(\$_REQUEST['txtrmks']);?></textarea></td>
									      </tr>
										  <tr>
                                              <td height="49" align="left" valign="middle" class="add_title">Mobile</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="text" id="txtmobile" name="txtmobile" value="<?php echo h(\$_REQUEST['txtmobile']);?>" /></td>
										      <td height="49" align="left" valign="middle" class="add_title">Email</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="text" id="txtemail" name="txtemail" value="<?php echo h(\$_REQUEST['txtemail']);?>" /></td>
										      <td height="49" align="left" valign="middle" class="add_title">Airport</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="text" id="txtairport" name="txtairport" value="<?php echo h(\$_REQUEST['txtairport']);?>" /></td>
									      </tr>
									      <tr>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Training Center</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle">
													<select class="seltc" name="seltc" id="seltc" >
													  <option value="">Select</option>
													<option value="Chennai">Chennai</option>
													<option value="Mumbai">Mumbai</option>
													<option value="Kolkata">Kolkata</option>
													<option value="Delhi">Delhi</option>

													  </select >												</td>
												<td height="49" align="left" valign="middle" class="add_title">AHOY INT/EXT ID</td>
										      		<td align="left" valign="middle" class="add_title">:</td>
										      		<td align="left" valign="middle"><input type="text" id="txtahid" name="txtahid" value="<?php echo h(\$_REQUEST['txtahid']);?>" /></td>

											</tr>
										  
											<tr>
												<td height="23" colspan="9" align="center"><div id="submitDivId" style="display:block;"><input type="button" value="Add" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();"  />&nbsp;&nbsp;<input type="button" value="Reset" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();"  /></div><div id="lodingDivId" style="display:none;"><img src="./images/ajax-loader.gif" /></div></td>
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
		$("#txtcode").change(function()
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
				//alert(data[0]);
				
				$("#txtcrwfname").val(data[0]);
				$("#txtcrwlname").val(data[1]);
				$("#selrank").val(data[2]);
				$("#txtemail").val(data[6]);
				$("#txtmobile").val(data[5]);
				$("#txtindos").val(data[4]);
				$("#txtcrwid").val(data[3]);
			}
			});
		
		});
	
	
	});
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				var code = $("#txtcode").val();
				var cr_nme = $("#txtcrwfname").val();
				var cr_l_nme=$("#txtcrwlname").val();
				var cr_id = $("#txtcrwid").val();
				var rnk = $("#selrank").val();
				var vsl = $("#selvsl").val();
				var fil = /^[a-zA-Z0-9]{3,20}$/;
				var training = $("#seltr").val();
				var time_slot = $("#selslot").val();
				var plannedby = $("#txtplrname").val();
				var ind=$("#txtindos").val();
				var vtyp=$("#selvssl").val();
				var phone = $("#txtmobile").val();
				var email = $("#txtemail").val();
				var airport = $("#txtairport").val();
				var tr_c = $("#seltc").val();
				var ah_id = $("#txtahid").val();
				//var file_type = $("#flname")[0].files[0].type;
				//alert(uploadfile);
				
				
				if(code === '') {
					alert('Please enter code');
					$("#txtcode").focus();
				}
				
				
//				else if(dd < res[0] && mm > res[1] ) {
//					alert('Please select correct date');
//					$("#datepicker").focus();
//				}
				
				
				
				
//				else if(hour >= 17) {
//					alert("After 5'o clock no insertion");
//					$("#datepicker").focus();
//				}

				else if(cr_nme === '') {
					//alert(today);
					alert('Please enter name');
					$("#txtcrwfname").focus();
				}
				/* else if(cr_l_nme === '') {
					//alert(today);
					alert('Please enter name');
					$("#txtcrwlname").focus();
				} */
				
				//else if(cr_id === '') {
				//	alert('Please Enter code');
				//	$("#txtcrwid").focus();
				//}
				
								
				
				else if( rnk === '') {
					alert('Please Select Rank');
					$("#selrank").focus();
				}
				
				else if( vsl === '') {
					alert('Please Select Vessel Type');
					$("#selvsl").focus();
				}
				
				
				//else if( ind === '') {
				//	alert('Please enter INDOS no.');
				//	$("#selvsl").focus();
				//}
				else if( vtyp === '') {
					alert('Please Select Vessel');
					$("#selvsl").focus();
				}
				else if( training === '') {
					alert('Please Select Training name');
					$("#selvsl").focus();
				}
				
				else if( time_slot === '') {
					alert('Please Select time slot');
					$("#selvsl").focus();
				}
				
				
				
				else if( plannedby === '') {
					alert('Please Enter your name');
					$("#txtplrname").focus();
				}
				else if( phone === '') {
					alert('Please Enter mobile number');
					$("#txtmobile").focus();
				}else if( email === '') {
					alert('Please Enter email');
					$("#txtemail").focus();
				
				}else if( tr_c  === '') {
					alert('Please select the Training Center');
					$("#seltc").focus();
				}
				else if( ah_id === '') {
					alert('Please Enter AHOY ID');
					$("#txtahid").focus();
				}
				/* else if( tr_c=== '') {
					alert('Please Enter nearest airport');
					$("#txtairport").focus();
				} */
				
				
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
				window.location="addtrplaner.php";
		}
						//---------------------------------------------------------------------------Level Change  
		$(".seltr").change(function()
		{
		var id=$(this).val();
		var dataString = 'tr_id='+ id;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_slot.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
			//alert(html);
		$(".selslot").html(html);
		} 
		});
		
		});
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="./errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="./errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
