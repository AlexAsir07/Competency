<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');
$date2=date("Y-m-d",strtotime("-90 day"));


function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}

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


function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

$selQry5="select * from ".ROOMMASTER." where stat='A'";
$query5=showDBData( $conn, $selQry5 );






if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
	
		 $selQry6="select * from ".ROOMDETAIL." where stat='A' and dt_mt= '".showDate($_REQUEST["datepicker"])."' and room_id='".$_REQUEST["selrank"]."'  
and  ((st_time between '".$_REQUEST["txtsttm"]."' and '".$_REQUEST["txtedtm"]."'  or   ed_time between '".$_REQUEST["txtsttm"]."' and '".$_REQUEST["txtedtm"]."' ) or  (st_time < '".$_REQUEST["txtsttm"]."' and  ed_time >'".$_REQUEST["txtedtm"]."'))
 ";
		$query6=showDBData( $conn, $selQry6 );	 
			
			if($query6[0]['room_id']==''){
				$insqry="insert into ".ROOMDETAIL." ([room_id],[dt_mt],[st_time],[ed_time],[pic],[reason],[stat],[add_on],[add_by]) values (?,?,?,?,?,?,?,?,?) ";
				$var = array($_REQUEST["selrank"],showDate($_REQUEST["datepicker"]),$_REQUEST["txtsttm"],$_REQUEST["txtedtm"],$_REQUEST["txtplrname"],$_REQUEST['txtprem'],'A',$date,$_SESSION['name']);
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
						window.location="room_plnr.php";</script><?php
					}else{
						$succMsgVal1= "Error in adding";
					}
			}else{
				$succMsgVal1= "Room is already blocked on the below duration.";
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Meeting </td>
							</tr>
							<tr>
								<td align="right"><a href="room_plnr.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Date</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><input type="text" id="datepicker" name="datepicker" value="<?php echo h(\$_REQUEST['datepicker']);?>" ></td>
											  <td width="11%" height="39" align="left" valign="middle" class="add_title">Start Time</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="time" id="txtsttm" name="txtsttm" value="<?php echo h(\$_REQUEST['txtsttm']);?>" /></td>
												
												<td width="11%" height="39" align="left" valign="middle" class="add_title">End Time</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="time" id="txtedtm" name="txtedtm" value="<?php echo h(\$_REQUEST['txtedtm']);?>" /></td>
												
											</tr>
										    
										   
                                             
										   
											<tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Room</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="18%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
                                                    <option value="">Select Room</option>
                                                    <?php  
														  for($vjcount=0;$vjcount<count($query5);$vjcount++){   ?>
                                                    <option value="<?php echo attr($query5[$vjcount]['id']); ?>" <?php if($query5[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query5[$vjcount]['room_name']; ?></option>
                                                    <?php    } ?>
                                                  </select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">PIC</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtplrname" name="txtplrname" value="<?php echo h(\$_REQUEST['txtplrname']);?>" /></td>
											
											<td width="11%" height="39" align="left" valign="middle" class="add_title">Title</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><textarea id="txtprem" name="txtprem"><?php echo h(\$_REQUEST['txtprem']);?></textarea></td>
											  
											  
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
				  <tr>
			<p>* No Future Date Booking.</p>
			<p>* Complete the Meeting within the timeline.</p>
			<p>* Please lock the room and handover the key to concern team.</p>
			<p>* Keep the room neat & clean.</p>
		</tr>
				</table>	
			</td>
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
				var date = $("#datepicker").val();
				var st_time = $("#txtsttm").val();
				var ed_time =$("#txtedtm").val();
				var room_id = $("#selrank").val();
				var pic = $("#txtplrname").val();
				var reason = $("#txtprem").val();
				var today = new Date();
				var dd = today.getDate()-1;
				var dd1 = today.getDate();
				var mm = today.getMonth()+1; //January is 0!
				var yyyy = today.getFullYear();
				var hour    = today.getHours();
				var minute    = today.getMinutes();
				var tm = hour+':'+minute;
				const myArray = st_time .split(":");
				
				//alert(st_time);
				
				if(dd<10) {
					dd='0'+dd
				} 
				
				if(mm<10) {
					mm='0'+mm
				} 
				var res = date.split("/");
				
				today = dd+'/'+mm+'/'+yyyy;
				today1 = dd1+'/'+mm+'/'+yyyy;
				//alert(today1);
				//document.write(today);							
				var myarray = [];
				//alert(res[1]);
				if(date === '') {
					alert('Please Select Date');
					$("#datepicker").focus();
				}
				else if( yyyy>res[2]    ) {
					alert('Please select correct Year');
					$("#datepicker").focus();
				}
				else if( mm>res[1]   && yyyy>=res[2]  ) {
					alert('Please select correct Month');
					$("#datepicker").focus();
				}
				
				else if( dd>=res[0]  &&  mm==res[1] ) {
					alert('No Back Date');
					$("#datepicker").focus();
				}
				else if( dd1<res[0]  &&  mm==res[1] ) {
					alert('Please select current Day');
					$("#datepicker").focus();
				}


				else if(st_time === '') {
					//alert(today);
					alert('Please Select Start time');
					$("#txtsttm").focus();
				}
				
				else if(date === today1 &&  myArray[0]<hour ) {
					//alert(today);
					alert('Please Select Correct Start time');
					$("#txtsttm").focus();
				}
				else if( myArray[0]==hour && myArray[1]<minute) {
					//alert(today);
					alert('Please Select Correct time');
					$("#txtsttm").focus();
				}
				else if(ed_time === '') {
					//alert(today);
					alert('Please Select End time');
					$("#txtedtm").focus();
				}
				else if(st_time > ed_time) {
					//alert(today);
					alert('Please Select correct End time');
					$("#txtedtm").focus();
				}
				
								
				
				else if( room_id === '') {
					alert('Please Select Room');
					$("#selrank").focus();
				}
				
				else if( pic === '') {
					alert('Please enter the PIC name');
					$("#txtplrname").focus();
				}
				
				else if( reason === '') {
					alert('Please enter the purpose');
					$("#txtprem").focus();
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
				window.location="add_room_plnr.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
