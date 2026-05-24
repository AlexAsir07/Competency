<?php
/*
* @version		$Id:stateMgmt.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

//Check Admin Login


$selQry5="select * from ".NMTYPE." where stat='A'";
$query5=showDBData( $conn, $selQry5 );
$selQry2="select id,rank from ".RANKMASTER." where stat='A' ";
$query2=showDBData( $conn, $selQry2 );



//Start:Get Delete Data
if(isset($_REQUEST["deleteId"]) && $_REQUEST["deleteId"]!=""){
			 $upsqry="update ".NMQUESTION."  set stat = (?) WHERE qus_id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var = array('R');
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 
			 
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
			if ($quy1 )
			{
				$succMsgVal="Successfully deleted ";
			}else{
				die('Error: ' . sqlsrv_errors());
			}
}
//End:Get Delete Data

//=============================================================================
if($_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$date = date('Y-m-d H:i:s');
	$cfname=$_REQUEST["txtfname"];
	$clname=$_REQUEST["txtlname"];
	$code=$_REQUEST["txtcde"];
	$cdc=$_REQUEST["txtcdc"];
	$rank=$_REQUEST["txtrank"];
	$type=$_REQUEST["txttyp1"];
	$serr="";
		$selQry1="SELECT id, cdc FROM ".NMMASTER." where cdc =? /* Param: $cdc */ and type=? /* Param: $type */ ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['id']!="") {
			 $serr="This Manual Test Already started/completed";
			
		}else{
			$insqry="insert into ".NMMASTER." (crew_fr,crew_ls,rank,cdc,type,code,add_by,add_on) values (?,?,?,?,?,?,?,?) ";
			$var = array($cfname,$clname, $rank, strtoupper($cdc),$type,$code,$_SESSION["name"],$date);

			//$insqry1="insert into Competency.dbo.cpt_login_detail (username,pasword,usertype) values (?,?,?) ";
			//$var1 = array($cname, $cdc,"user");

            if (!sqlsrv_query($conn, $insqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
            //if (!sqlsrv_query($conn, $insqry1, $var1) )
            //     {
           // die('Error: ' . sqlsrv_errors());
            //     }
			?><style>
			#addItems {
				display:none;				
			}
			
			</style><?php
			$serr="Added Successfully";

		}
}


//============================================================================

$conidition="";
//Start:Get State Details
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" || $_REQUEST["txtStatename"]!=""){
	if(isset($_REQUEST["txtlvl"]) && $_REQUEST["txtlvl"]!="" ){
		$conidition.=" AND( a.type = '" .addslashes($_REQUEST["txtlvl"])."')";
	}
	
	if(isset($_REQUEST["txtccname"]) && $_REQUEST["txtccname"]!="" ){
		$conidition.=" AND (a.crew_fr+ ' ' +LTRIM(a.crew_ls) LIKE '%".$_REQUEST["txtccname"]."%')";
	}
	if(isset($_REQUEST["txtccdc"]) && $_REQUEST["txtccdc"]!="" ){
		$conidition.=" AND( a.cdc like '%" .addslashes($_REQUEST["txtccdc"])."%')";
	}
	if(isset($_REQUEST["txtccde"]) && $_REQUEST["txtccde"]!="" ){
		$conidition.=" AND( a.code like '%" .addslashes($_REQUEST["txtccde"])."%')";
	}

}
$selQry="SELECT distinct a.id,a.crew_fr,a.crew_ls,b.rank,a.cdc,d.name,a.code  FROM ".NMMASTER." a  left join ".RANKMASTER." b on a.rank=b.id  left join ".NMTYPE." d on a.type=d.id  where  a.id !='' $conidition order by a.id asc ";
$getlvlResArr=showDBData( $conn, $selQry ); 
$params = array();
$options =  array( "Scrollable" => SQLSRV_CURSOR_KEYSET );
$stmt = sqlsrv_query( $conn, $selQry , $params, $options );

$setTokenVal=time().rand(9, 999999);
$seftsidePanelVal=1;



//End:Get State Details
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
<style>
#addItems{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmAdd"]!="addcompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:20px;
	}
a.tooltip {outline:none; }
a.tooltip strong {line-height:30px;}
a.tooltip:hover {text-decoration:none;} 
a.tooltip span {
    z-index:10;display:none; padding:14px 20px;
    margin-top:-30px; margin-left:28px;
    width:300px; line-height:16px;
}
a.tooltip:hover span{
    display:inline; position:absolute; color:#111;
    border:1px solid #DCA; background:#fffAF0;}
.callout {z-index:20;position:absolute;top:30px;border:0;left:-12px;}
    
/*CSS3 extras*/
a.tooltip span
{
    border-radius:4px;
    box-shadow: 5px 5px 8px #CCC;
}
	
</style>
</head>
<body bgcolor="#ECECEC">
	<center>
	<div id="addItems" >
		<form class="formcrew" id="formcrew" name="formcrew" method="post" >
  <?php echo csrf_field(); ?>
		<input type="hidden" name="hdnFrmAdd" id="hdnFrmAdd" />
		<table width="31%" align="center" border="0" style="margin-top:10%;" >
			<tr height="20%">
				<td width="100%" colspan="2" align="center" style="color:black;"><?php echo $serr; ?></td>
			</tr>
			<tr height="20%">
	
				<td width="35%" style="color:black;font-weight:bold">Crew First Name</td>
				<td width="65%"><input class="txtadd" id="txtfname" name="txtfname" type="text"  required /></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">Crew Last Name</td>
				<td width="65%"><input class="txtadd" id="txtlname" name="txtlname" type="text"   required /></td>
			</tr>
			<tr height="20%">
	
				<td width="35%" style="color:black;font-weight:bold">Crew Code</td>
				<td width="65%"><input class="txtadd" id="txtcde" name="txtcde" type="text"   required /></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">CDC</td>
				<td width="65%"><input class="txtadd" id="txtcdc" name="txtcdc" type="text"   required /></td>
			</tr>
			<tr>
				<td style="color:black;font-weight:bold">Rank</td>
				<td><select class="txtadd" name="txtrank" id="txtrank" >

																<option value="">Select Rank</option><?php
																	for($ijcount=0;$ijcount<count($query2);$ijcount++) {?>
																		<option value="<?php echo attr($query2[$ijcount]['id']); ?>"  <?php if($query2[$ijcount]['id']== $_REQUEST["txtrank"]){?> selected="selected" <?php }?>><?php echo $query2[$ijcount]['rank'];?></option><?php
																	}?>
													</select></td>
			</tr>
			<tr>
				<td style="color:black;font-weight:bold">Type</td>
				<td><select class="txtadd" name="txttyp1" id="txttyp1" >

																<option value="">Select Rank</option><?php
																	for($ijkcount=0;$ijkcount<count($query5);$ijkcount++) {?>
																		<option value="<?php echo attr($query5[$ijkcount]['id']); ?>"  <?php if($query5[$ijkcount]['id']== $_REQUEST["txttyp1"]){?> selected="selected" <?php }?>><?php echo $query5[$ijkcount]['name'];?></option><?php
																	}?>
													</select></td>
			</tr>
			<tr>
				<td colspan="2" align="left"><input type="button" class="addclcrewbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closecrewbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
			</tr>
		</table>
		</form>
	</div>
	</center>

	<table width="100%" border="0" cellspacing="0" cellpadding="0" >
		<tr bgcolor="#999999">
			<td>
				<table width="100%" border="0">
					<tr bgcolor="#999999">
						<td width="20%" rowspan="2"></td>
					    <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1></td>
					    <td width="20%" height="30" align="center">&nbsp;</td>
					</tr>
					<tr bgcolor="#999999">
						<td height="32" align="center" class="logotitle">&nbsp;</td>
					    <td align="right" style="padding-right:10px;"><a href="data.php" ><em>Home</em></a>&nbsp; |&nbsp;<a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0"></td>
		</tr>
		<tr>
			<td  align="center" valign="top">
				<table width="100%" border="0">
					  <tr>
						<td>
							<table width="100%" border="1">
								<tr>
								
									<td width="100%" valign="top">	
										<table width="100%" align="right" border="0">
											<tr>
												<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Manuals </td>
											</tr>
											<tr>
												<td align="right"><input type="button" class="addcrew" value="+Add Test"/> </td>
											</tr>
											<?php
											if($succMsgVal!=""){?>
											<tr>
												<td align="center" valign="middle" class="succMag"><?php echo $succMsgVal;?></td>
											</tr>
											<?php
											}?>
											<tr>
												<td  align="center"></td>
											</tr>
											<tr>
												<td align="center">
													<form name="frmstate" id="frmstate" class="form login" method="post">
  <?php echo csrf_field(); ?>
													<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
														<table width="100%" border="0">
															<tr>
																<td width="84%" align="center">
																	<table width="76%" height="125" border="0">
																		<tr>
																			<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search</td>
																		</tr>
																		<tr>
																			<td width="8%" height="39" align="left" valign="middle" class="add_title">Type</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="41%" align="left" valign="middle">
																				 <select class="txtlvl" name="txtlvl" id="txtlvl" style="width:80%;" >
																				 <option value="">Select Type</option>
																				<?php  
																					  for($jcount=0;$jcount<count($query5);$jcount++){   ?>
																				<option value="<?php echo attr($query5[$jcount]['id']); ?>" <?php if($query5[$jcount]['id']==$_REQUEST['txtlvl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Code </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="38%" align="left" valign="middle"><input type="text" name="txtccde" id="txtccde" style="width:80%; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtccde"])); ?>" /></td>
																		</tr>
																		<tr>
																			<td width="8%" height="39" align="left" valign="middle" class="add_title">CDC</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="41%" align="left" valign="middle"><input type="text" name="txtccdc" id="txtccdc" style="width:80%; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtccdc"])); ?>" /></td>
																			<td width="11%" height="39" align="left" valign="middle" class="add_title">Crew Name </td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="38%" align="left" valign="middle"><input type="text" name="txtccname" id="txtccname" style="width:80%; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtccname"])); ?>" /></td>
																		</tr>
																		<tr>
																			<td height="40" colspan="6" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Submit" />
																		&nbsp;&nbsp;&nbsp;
																		<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
																		</tr>
																  </table>
																</td>
															</tr>
															<tr>
																<td width="84%" height="70%" align="center" >


																	<table width="100%">
																	<?php if($getlvlResArr[0]["qus_id"]!=""){ ?>
																		<tr>
																			<td align="right">Total : <b><?php   echo sqlsrv_num_rows($stmt); ?></b></td>
																			
																		</tr>
																	<?php	}?>
																	</table>


																	<table width="100%" border="1"  >
																		<tr>
																			<td width="5%" height="39" align="left" valign="middle" class="table_th">No.</td>
																			<td width="25%" align="left" valign="middle" class="table_th">Name</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Code</td>
																			<td width"35%" align="left" valign="middle" class="table_th">CDC</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Rank</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Type</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Test</td>
																			<td width="10%" align="center" class="table_th">Actions</td>
																		</tr>
																		<?php
																		if($getlvlResArr[0]["id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){
																			$selQry55="select * from ".NMLOGIN." where c_id='".$getlvlResArr[$iCount]["id"]."' ";
																			$query55=showDBData( $conn, $selQry55 );
																		?>
																		<tr>
																			<?php 
																			$selQry8="select distinct a.id a,b.c_id b,c.c_id c from ".NMMASTER." a left join  ".NMLOGIN." b on a.id=b.c_id    left join ".NMWRITTEN ." c  on a.id=c.c_id where a.id='".$getlvlResArr[$iCount]["id"]."' ";
																			$query8=showDBData( $conn, $selQry8 );
																			if($query8[0]['a']!='' && $query8[0]['b']==NULL && $query8[0]['c']==NULL){
																			  ?>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["crew_fr"].$getlvlResArr[$iCount]["crew_ls"]);?> </td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["code"]);?></td>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $getlvlResArr[$iCount]["cdc"];?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["name"]);?></td>
																			  
																			  
																			<td height="28" align="center" valign="middle" class="table_td"><button onclick="someCall(<?php echo $iCount+1;?>)">Start</button></td>
																			<td align="center"></td>
																			<?php } elseif($query8[0]['a']!='' && $query8[0]['b']!='' && $query8[0]['c']==NULL){  
																			
																			
																			?>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <a href="javascript:;" class="tooltip"><?php echo stripslashes($getlvlResArr[$iCount]["crew_fr"].$getlvlResArr[$iCount]["crew_ls"]);?><span><strong>User name:</strong><?php echo $query55[0]['username']; ?><br />
										<strong>Password:</strong><?php echo $query55[0]['password'] ?><br />  </span></a></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["code"]);?></td>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $getlvlResArr[$iCount]["cdc"];?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["name"]);?></td>
																			
																			
																			
																			<td height="28" align="center" valign="middle" class="table_td">Test Inprogress</td>
																			<td align="center"></td>
																			<?php } else {  
																			$selQry22="select (cr_ans*100/tot) Per from ".NMWRITTENTT." where c_id='".$getlvlResArr[$iCount]["id"]."'  ";
																			$query22=showDBData( $conn, $selQry22 );
																			?>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"><a href="javascript:;" class="tooltip"><?php echo stripslashes($getlvlResArr[$iCount]["crew_fr"].$getlvlResArr[$iCount]["crew_ls"]);?><span><strong>User name:</strong><?php echo $query55[0]['username']; ?><br />
										<strong>Password:</strong><?php echo $query55[0]['password'] ?><br />  </span></a></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["code"]);?></td>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $getlvlResArr[$iCount]["cdc"];?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["rank"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["name"]);?></td>
																			
																			
																			<td height="28" align="center" valign="middle" class="table_td"><a  href="nmviewpage.php?id=<?php echo $getlvlResArr[$iCount]['id'];?>"><?php echo $query22[0]['Per']." %";?></a></td>
																			<td align="center"></td>
																			
																			<?php } ?>
																		</tr>
																		<?php
																		}
																		}else{?>
																		<tr>
																			<td colspan="8" align="center" height="50" class="table_th">No Records</td>
																		</tr>
																		<?php
	
																		}?>
																	</table>
																</td>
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
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="manuals.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
		}
		function someCall(country){
				cId=country;
				//alert(cId);
				$.ajax({
					url : "usernamecreate1.php",
					data : { "cId":cId },
					type : "POST",
					datatype: "json",
					success: function(data){
						alert(data);
					if(data==0){
						alert('Created Successfully');
						window.location="manuals.php";
					}else{
						alert('Already created');
					
					}
						//alert(data);
					}
				});
				}

				//---------------------------------------------------------------------------Level Change  
		$(".txtlvl").change(function()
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
		$(".txtfunc").html('');
		$(".txtshptyp").html('');
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Department Change
		$("#txtdep").change(function()
		{
		var typeid=$(this).val();
		var levelid=$("#txtlvl").val();
		var dataString = 'levelid='+ levelid;
		
		$.ajax
		({
		type: "POST",
		url: "ajax_rank.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
		$(".txtshptyp").html(html);
		$(".txtfunc").html('');
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//---------------------------------------------------------------------------Shiptype Change
		$(".txtshptyp").change(function()
		{
		var id=$(this).val();
		var levelid=$("#txtlvl").val();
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
		$(".txtfunc").html(html);
		$(".txtarea").html('');
		} 
		});
		
		});
		
		//-------------------------------------------------------------------------Function Change
		$(".txtfunc").change(function()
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
		$(".txtarea").html(html);
		} 
		});
		});		
		
		
		//----------------------------------------------------------------
		$(".addcrew").on('click',function(){
	
			$(".hisdetail").hide();
			$(".tabscr").hide();
			$("#addCrewBtn").hide();
			$(".input").val('');
			$("#txtfname ").val('');
			$("#txtlname").val('');
			$("#txtrank").val('');
			$("#txtcdc").val('');
			$("#addItems").show();
		
		});
		//---------------------------------------------------------------------
		$(".closecrewbutton").on('click',function(){
			$("#addItems").hide();
		});
		
		//------------------------------------------------------------------------------------
		$(".addclcrewbutton").on('click',function(e){
			var name = $("#txtfname").val();
			var rank = $("#txtrank").val();
			var cdc = $("#txtcdc").val();
			var fil = /^[a-zA-Z0-9]{3,20}$/;
			if(name === '') {
				alert('Please Enter Crew Name');
				$("#txtfname").focus();
			}
			else if(rank === '') {
				alert('Please Enter Rank');
				$("#txtrank").focus();
			}
			
			else if(cdc === '') {
				alert('Please Enter CDC No.');
				$("#txtcdc").focus();
			}
			else if(!fil.test(cdc)) {
						alert('Space is not allowed in cdc');
						$("#txtStatecode").focus();
						return false;
			}
			else{
			$("#hdnFrmAdd").val("addcompleted");
			document.formcrew.submit();
			}
		});
	</script>
</body>
</html>
