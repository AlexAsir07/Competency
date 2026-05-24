<?php

// Include the Data Base Connection and common settings File
include "includes/common.php";
//include "includes/enc.php";

$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
header('Content-Type: text/html; charset=ISO-8859-1');
//Check Admin Login
$date = date('Y-m-d H:i:s');


//$deck_arr=array("2016-08-02","2016-08-05","2016-08-09","2016-08-12","2016-08-16","2016-08-19","2016-08-23","2016-08-26","2016-08-30","2016-09-02");
$engine_arr=array("2017-12-18","2017-12-19","2017-12-20");
$deck_arr=array("2017-09-08","2017-09-15","2017-09-22","2017-09-29","2017-09-11","2017-09-13","2017-10-06","2017-10-13","2017-10-20","2017-10-27","2017-11-03","2017-11-10","2017-11-17","2017-11-24","2017-12-01","2017-12-08","2017-12-15","2017-12-22","2017-12-29","2017-09-27","2017-09-28","2017-10-03","2017-10-04","2017-10-05","2017-10-06");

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

$selQry128="select * from ".SHIP." where stat='A' and shptyp_id!=1 ";
$query128=showDBData( $conn, $selQry128 );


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
		$fileNamevalue = time().sanitize_filename(sanitize_filename($_FILES["flname"]["name"]));
		$uploaddir      = "CV/";
		$uploadfile     = $uploaddir . $fileNamevalue;
		move_uploaded_file($_FILES['flname']['tmp_name'], $uploadfile);
		
		//echo $fileNamevalue;
		//exit;
		//echo "vijayakumar";
			$selqry44="select  dept,lvl_id from  ".RANKMASTER ."  where stat='A' and  id='".$_REQUEST["selrank"]."'  ";
			$query44=showDBData( $conn, $selqry44 );
			
			if($_REQUEST["selrank"]==26){
				$stat='A';
			}else{
				$stat='A';
			}
			
			$selqry42="SELECT cdc_no  FROM ".CREWVIEW." where cdc_no='".$_REQUEST["txtcrwid"]."' 
						union  
					   SELECT cdc_no  FROM ".CREWDATA." where cdc_no='".$_REQUEST["txtcrwid"]."' ";
			$query42=showDBData( $conn, $selqry42 );
			
			if($query42[0]['cdc_no']==''){
				
				$insqry231="insert into ".CREWDATA." (crew_name,lastname,Rank,cdc_no,usertype,add_by,add_on,stat) values (?,?,?,?,?,?,?,?) ";
				$var231 = array($_REQUEST["txtcrwname"],$_REQUEST["txtcrwname2"],$_REQUEST["selrank"], strtoupper($_REQUEST["txtcrwid"]),'user',$_SESSION["name"],$date,'A');
				$quy231=sqlsrv_query($conn, $insqry231, $var231);
				if($quy231){
					//echo "vijay";
				}
			
			}
			//exit;

				$dept=$query44[0]['dept'];


			
			$selqry4="select count(dt) as val from  ".INTERVIEWPLANNER ."  where stat='A' and dt='".showDate($_REQUEST["datepicker"])."' and  dept='".$dept."'  ";
			$query4=showDBData( $conn, $selqry4 );
			
			 $selqry12="SELECT COUNT(a.id) id_val from  ".INTERVIEWPLANNER ." a left join ".RANKMASTER ." b on a.rank=b.id where a.dept=1 and b.lvl_id=3 and a.stat='A' and dt='".showDate($_REQUEST["datepicker"])."'  ";
			$query12=showDBData( $conn, $selqry12 );
			
			
			if ($query4[0]['val']<=11 && $dept==1 ){
			
			
			
				$insqry="insert into ".INTERVIEWPLANNER." (dt,cr_nme,cr_id,rank,type,dept,int_fr,plan_by,offce,add_by,add_on,stat,pr,fl_name,vssl_typ,vssl,doa,ind,int_off) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array(showDate($_REQUEST["datepicker"]),$_REQUEST["txtcrwname"],$_REQUEST["txtcrwid"],$_REQUEST["selrank"],$_REQUEST["gender"],$dept,$_REQUEST["typ"],$_REQUEST["txtplrname"],$_REQUEST['seloffice'],$_SESSION['name'],$date,$stat,$_REQUEST["ans"],$fileNamevalue,$_REQUEST['selvsl'],$_REQUEST['selvssl'],showDate($_REQUEST["datepicker2"]),$_REQUEST["txtindos"],$_REQUEST['selinoffice']);
				//print_r($var);
				$quy1=sqlsrv_query($conn, $insqry, $var);
					if($quy1){
						?><script>alert('Successfully Entered');
						window.location="intplaner.php";</script><?php
					}else{
						$succMsgVal1= "Error in adding";
					}
				
			}else if ($query4[0]['val']<=11 && $dept==2  ){
			
				$insqry="insert into ".INTERVIEWPLANNER." (dt,cr_nme,cr_id,rank,type,dept,int_fr,plan_by,offce,add_by,add_on,stat,pr,fl_name,vssl_typ,vssl,doa,ind,int_off) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ";
				$var = array(showDate($_REQUEST["datepicker"]),$_REQUEST["txtcrwname"],$_REQUEST["txtcrwid"],$_REQUEST["selrank"],$_REQUEST["gender"],$dept,$_REQUEST["typ"],$_REQUEST["txtplrname"],$_REQUEST['seloffice'],$_SESSION['name'],$date,$stat,$_REQUEST["ans"],$fileNamevalue,$_REQUEST['selvsl'],$_REQUEST['selvssl'],showDate($_REQUEST["datepicker2"]),$_REQUEST["txtindos"],$_REQUEST['selinoffice']);
			//print_r($var);
			
			$quy1=sqlsrv_query($conn, $insqry, $var);
				if($quy1){
					?><script>alert('Successfully Entered');
					window.location="intplaner.php";</script><?php
				}else{
					$succMsgVal1= "Error in adding";
				}
			
			}else{
					if($dept==1){
						$succMsgVal1= "Not allowing to insert more than 11  per day for Deck. ";	
					}else{
						$succMsgVal1= "Not allowing to insert more than 11  per day for Engine.";
					}
					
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
								<td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Interview Planner </td>
							</tr>
							<tr>
								<td align="right"><a href="intplaner.php" class="addlink"><em>Home</em></a> </td>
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
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Crew Firstname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="18%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Lastname </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="text" id="txtcrwname2" name="txtcrwname2" value="<?php echo h(\$_REQUEST['txtcrwname2']);?>" /></td>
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
												  <option value="Molta Vessel">Molta Vessel</option>
                                                  <?php  
														  for($vlcount=0;$vlcount<count($query11);$vlcount++){   ?>
                                                  <option value="<?php echo attr($query11[$vlcount]['vssl_name']); ?>" <?php if($query11[$vlcount]['vssl_name']==$_REQUEST['selvssl'] ){?> selected="selected" <?php }?> ><?php echo $query11[$vlcount]['vssl_name']; ?></option>
                                                  <?php    } ?>
                                                </select ></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">Dat of Aval. </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td width="28%" align="left" valign="middle"><input type="text" id="datepicker2" name="datepicker2" value="<?php echo h(\$_REQUEST['datepicker2']);?>"></td>
											</tr>
										    <tr>
                                              <td height="49" align="left" valign="middle" class="add_title">Promotion Test</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" id="ans" name="ans" value="1" />
										        Yes &nbsp;
										        <input type="radio" name="ans" value="2" checked="checked" />
										        No</td>
										      <td height="49" align="left" valign="middle" class="add_title">Interview for</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" name="typ" id="typ" value="<?php echo attr($query8[0]['id']); ?>" checked="checked" />
                                                  <?php echo $query8[0]['name']; ?> &nbsp;
                                                  <input type="radio" name="typ" value="<?php echo attr($query8[1]['id']); ?>" />
                                                  <?php echo $query8[1]['name']; ?></td>
										      <td height="49" align="left" valign="middle" class="add_title">Interview Type</td>
										      <td align="left" valign="middle" class="add_title">:</td>
										      <td align="left" valign="middle"><input type="radio" id="gender" name="gender" value="<?php echo attr($query5[0]['id']); ?>" checked="checked" />
                                                  <?php echo $query5[0]['typ']; ?> &nbsp;
                                                  <input type="radio" name="gender" value="<?php echo attr($query5[1]['id']); ?>" />
                                                  <?php echo $query5[1]['typ']; ?>
                                                  <input type="radio" name="gender" value="<?php echo attr($query5[2]['id']); ?>" />
                                                  <?php echo $query5[2]['typ']; ?> </td>
									      </tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Office</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle"><select class="seloffice" name="seloffice" id="seloffice"  >                                          <option value="">Select Office</option>                                          <?php  
														  for($vlcount=0;$vlcount<count($query9);$vlcount++){   ?>                                          <option value="<?php echo attr($query9[$vlcount]['id']); ?>" <?php if($query9[$vlcount]['id']==$_REQUEST['seloffice'] ){?> selected="selected" <?php }?> ><?php echo $query9[$vlcount]['office']; ?></option>                                          <?php    } ?>                                        </select ></td>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Planned by</td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
												<td align="left" valign="middle" ><input type="text" id="txtplrname" name="txtplrname" value="<?php echo h(\$_REQUEST['txtplrname']);?>" /></td>
												<td width="11%" height="39" align="left" valign="middle" class="add_title">CV / Appraisal </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="28%" align="left" valign="middle"><input type="file" class="flname" name="flname" id="flname"  />
										      <span>Upload only PDF Files.</span></td>
										    </tr>
										    <tr>
												<td width="12%" height="39" align="left" valign="middle" class="add_title">Interviewer Location </td>
												<td width="1%" align="left" valign="middle" class="add_title">:</td>
											  <td width="16%" align="left" valign="middle" colspan="7"><select class="selinoffice" name="selinoffice" id="selinoffice"  >                                          <option value="">Select Office</option>   
										<option value="Chennai">Chennai</option> <option value="Mumbai">Mumbai</option> <option value="Delhi">Delhi</option> 	<option value="Kochi">Kochi</option>   
											                                         
														                                     </select ></td>
												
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
		function callAddValidFun(){
				//--------------------------------------------------------------------------------State Name
				var date = $("#datepicker").val();
				var cr_nme = $("#txtcrwname").val();
				var cr_l_nme=$("#txtcrwname2").val();
				var cr_id = $("#txtcrwid").val();
				var rnk = $("#selrank").val();
				var vsl = $("#selvsl").val();
				var fil = /^[a-zA-Z0-9]{3,20}$/;
				var typ = $("#gender").val();
				var dept = $("#dept").val();
				var fr = $("#typ").val();
				var plannedby = $("#txtplrname").val();
				var office = $("#seloffice").val();
				var avl=$("#datepicker2").val();
				var ind=$("#txtindos").val();
				var vtyp=$("#selvssl").val();
				var today = new Date();
				var dd = today.getDate();
				var mm = today.getMonth()+1; //January is 0!
				var yyyy = today.getFullYear();
				var hour    = today.getHours();
				var uploadfile =$("#flname").val();
				//var file_type = $("#flname")[0].files[0].type;
				//alert(uploadfile);
				
				if(dd<10) {
					dd='0'+dd
				} 
				
				if(mm<10) {
					mm='0'+mm
				} 
				var res = date.split("/");
				
				today = dd+'/'+mm+'/'+yyyy;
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
					alert('Please select correct Day');
					$("#datepicker").focus();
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
					$("#txtcrwname").focus();
				}
				else if(cr_l_nme === '') {
					//alert(today);
					alert('Please enter name');
					$("#txtcrwname2").focus();
				}
				
				else if(cr_id === '') {
					alert('Please Enter CDC No.');
					$("#txtcrwid").focus();
				}
				else if(!fil.test(cr_id)) {
							alert('Space is not allowed in cdc');
							$("#txtcrwid").focus();
				}
								
				
				else if( rnk === '') {
					alert('Please Select Rank');
					$("#selrank").focus();
				}
				
				else if( vsl === '') {
					alert('Please Select Vessel Type');
					$("#selvsl").focus();
				}
				
				
				else if( ind === '') {
					alert('Please enter INDOS no.');
					$("#selvsl").focus();
				}
				else if( vtyp === '') {
					alert('Please Select Vessel');
					$("#selvsl").focus();
				}
				else if( avl === '') {
					alert('Please Select Date of Avail.');
					$("#selvsl").focus();
				}
				
				
				
				
				else if(office === '') {
					alert('Please Select Office');
					$("#seloffice").focus();
				}
				else if( plannedby === '') {
					alert('Please Enter your name');
					$("#txtplrname").focus();
				}
				
				else if(uploadfile==''){
					alert('Please Upload CV/Appraisal file');
					$("#flname").focus();
				
				}
				
				else if (uploadfile!='' )
				{
					var file_type = $("#flname")[0].files[0].type;
					if( file_type!='application/pdf'){
					alert('Please Upload PDF file');
					$("#flname").focus();
					}
					else{
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();
					}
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
				window.location="addintplaner.php";
		}
		
	</script>
	
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
