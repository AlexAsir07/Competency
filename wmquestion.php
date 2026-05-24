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


$selQry5="select * from ".LEVEL." where stat='A'";
$query5=showDBData( $conn, $selQry5 );


//Start:Get Delete Data
if(isset($_REQUEST["deleteId"]) && $_REQUEST["deleteId"]!=""){
			 $upsqry="update ".WRQUSMASTER."  set stat = (?) WHERE qus_id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var = array('R');
			 $quy1=sqlsrv_query($conn, $upsqry, $var);
			 
			 $upsqry1="update ".WRQUS."  set stat = (?) WHERE qus_id='".$_REQUEST["deleteId"]."' and stat='A' ";
			 $var1 = array('R');
			 $quy2=sqlsrv_query($conn, $upsqry1, $var1);
			 
			//mysql_query("UPDATE ".CREWDETAILS." SET $field_name = '$val' WHERE c_id = $user_id") or mysql_error();
			if ($quy1 && $quy2)
			{
				$succMsgVal="Successfully deleted ";
			}else{
				die('Error: ' . sqlsrv_errors());
			}
}
//End:Get Delete Data


$conidition="";
//Start:Get State Details
if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing" || $_REQUEST["txtStatename"]!=""){
	if(isset($_REQUEST["txtlvl"]) && $_REQUEST["txtlvl"]!="" ){
		$conidition.=" AND( a.lvl_id = '" .addslashes($_REQUEST["txtlvl"])."')";
	}
	if(isset($_REQUEST["txtdep"]) && $_REQUEST["txtdep"]!="" ){
		$conidition.=" AND( a.typ_id = '" .addslashes($_REQUEST["txtdep"])."')";
	}
	if(isset($_REQUEST["txtshptyp"]) && $_REQUEST["txtshptyp"]!="" ){
		$conidition.=" AND( a.shptyp_id = '" .addslashes($_REQUEST["txtshptyp"])."')";
	}
	if(isset($_REQUEST["txtfunc"]) && $_REQUEST["txtfunc"]!="" ){
		$conidition.=" AND( a.test_id = '" .addslashes($_REQUEST["txtfunc"])."')";
	}
	if(isset($_REQUEST["txtarea"]) && $_REQUEST["txtarea"]!="" ){
		$conidition.=" AND( a.a_id = '" .addslashes($_REQUEST["txtarea"])."')";
	}
	
	if(isset($_REQUEST["txtStatename"]) && $_REQUEST["txtStatename"]!="" ){
		$conidition.=" AND( a.question like '%" .addslashes($_REQUEST["txtStatename"])."%')";
	}
	
if(isset($_REQUEST["txtlvl"]) && $_REQUEST["txtlvl"]!="" ){	
$selQry6="select * from ".TYPE." where stat='A' and lvl_id='".($_REQUEST["txtlvl"])."' ";
$query6=showDBData( $conn, $selQry6 );
}
if(isset($_REQUEST["txtdep"]) && $_REQUEST["txtdep"]!="" ){
$selQry7="select * from ".SHIP."  where stat='A' ";
$query7=showDBData( $conn, $selQry7 );
}
if(isset($_REQUEST["txtshptyp"]) && $_REQUEST["txtshptyp"]!="" ){
	$selqry4="select * from  ".RANKMASTER." where  lvl_id in (".$_REQUEST['txtlvl'].") and typ_id  in (".$_REQUEST['txtdep'].") and stat='A' ";
	$query4=showDBData( $conn, $selqry4 );
	for($icou=0;$icou<count($query4);$icou++){
	
	$qus_id[]=$query4[$icou]['id'];
		
	
	}
	$rank= implode(",",$qus_id);	
	$selQry8="select distinct test_id,test_name from  ".TESTMASTER." where  shptyp_id='".$_REQUEST['txtshptyp']."' and rank in($rank) and stat='A' ";
	$query8=showDBData( $conn, $selQry8 );
}
if(isset($_REQUEST["txtfunc"]) && $_REQUEST["txtfunc"]!="" ){
$selQry9="select * from ".AREAS." where  stat='A' and test_id='".($_REQUEST["txtfunc"])."' ";
$query9=showDBData( $conn, $selQry9 );
}

}
$selQry="SELECT distinct a.qus_id,a.question,a.image_filename,b.testname as area,c.test_name func,f.shptyp_name shp,d.lvl_name as level,e.typ_name as dept  FROM ".WRQUSMAN." a left join ".AREAS." b on a.a_id=b.a_id left join ".TEST." c on a.test_id=c.test_id  left join ".SHIP." f on a.shptyp_id=f.shptyp_id left join ".LEVEL." d on a.lvl_id=d.lvl_id left join ".TYPE." e on a.typ_id=e.typ_id where a.stat='A' and a.qus_id !='' $conidition order by a.qus_id asc ";
$getlvlResArr=showDBData( $conn, $selQry ); 
$setTokenVal=time().rand(9, 999999);
$seftsidePanelVal=1;
//End:Get State Details?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
<title>Written Question</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<link href="<?php echo WEBSITE_MAINPATH_CSS;?>mm_entertainment.css" rel="stylesheet" type="text/css" />
</head>
<body bgcolor="#ECECEC">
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
					    <td align="right" style="padding-right:10px;"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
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
												<td width="99%" height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Written Question Manangment </td>
											</tr>
											<tr>
												<td align="right"><a href="divadmin.php" class="addlink"><em>Home</em></a>&nbsp; |&nbsp;<a href="addwmquestion.php" class="addlink"><em>Add</em></a> </td>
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
																	<table width="70%" border="0">
																		<tr>
																			<td height="38" colspan="6" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Level</td>
																		</tr>

																		<tr>
																			<td width="8%" height="39" align="left" valign="middle" class="add_title">Level</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																		  <td width="41%" align="left" valign="middle">
																				 <select class="txtlvl" name="txtlvl" id="txtlvl" style="width:80%;" >
																				 <option value="">Select Level</option>
																				<?php  
																					  for($jcount=0;$jcount<count($query5);$jcount++){   ?>
																				<option value="<?php echo attr($query5[$jcount]['lvl_id']); ?>" <?php if($query5[$jcount]['lvl_id']==$_REQUEST['txtlvl'] ){?> selected="selected" <?php }?> ><?php echo $query5[$jcount]['lvl_name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																			<td width="11%" height="39" align="left" valign="middle" class="add_title">Department</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="38%" align="left" valign="middle"><select class="txtdep" name="txtdep" id="txtdep"   style="width: 80%;">
																				<option value="">Select Department</option>
																				<?php 
																					  for($jcount=0;$jcount<count($query6);$jcount++){   
																						 ?>
																				<option value="<?php echo attr($query6[$jcount]['typ_id']); ?>" <?php if($query6[$jcount]['typ_id']==$_REQUEST['txtdep'] ){?> selected="selected" <?php }?> ><?php echo $query6[$jcount]['typ_name']; ?></option>
																				<?php  } ?>
																		  </select ></td>
																		</tr>
																		<tr>
																			<td width="8%" height="39" align="left" valign="middle" class="add_title">Shiptype</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="41%" align="left" valign="middle"><select class="txtshptyp" name="txtshptyp" id="txtshptyp" style="width:80%;">
                                                                              <option value="">Select Shiptype</option>
                                                                              <?php  
																					  for($icount=0;$icount<count($query7);$icount++){   ?>
                                                                              <option value="<?php echo attr($query7[$icount]['shptyp_id']); ?>" <?php if($query7[$icount]['shptyp_id']==$_REQUEST['txtshptyp'] ){?> selected="selected" <?php }?> ><?php echo $query7[$icount]['shptyp_name']; ?></option>
                                                                              <?php    } ?>
                                                                            </select ></td>
																			<td width="11%" height="39" align="left" valign="middle" class="add_title">Function</td>
																			<td width="1%" align="left" valign="middle" class="add_title">:</td>
																			<td width="38%" align="left" valign="middle"><select class="txtfunc" name="txtfunc" id="txtfunc" style="width:80%;" >
																				<option value="">Select Function</option>
																				<?php  
																					  for($icount=0;$icount<count($query8);$icount++){   ?>
																				<option value="<?php echo attr($query8[$icount]['test_id']); ?>" <?php if($query8[$icount]['test_id']==$_REQUEST['txtfunc'] ){?> selected="selected" <?php }?> ><?php echo $query8[$icount]['test_name']; ?></option>
																				<?php    } ?>
																		  </select ></td>
																		</tr>
																		<tr>
																			<td width="8%" height="38" align="left" valign="middle" class="table_th">Area</td>
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																			<td width="41%" height="38" align="left" valign="middle" class="table_th"><select class="txtarea" name="txtarea" id="txtarea"  style="width:80%;">
													<option value="">Select Area</option>
													<?php  
														  for($icount=0;$icount<count($query9);$icount++){   ?>
													<option value="<?php echo attr($query9[$icount]['a_id']); ?>" <?php if( $query9[$icount]['a_id']==$_REQUEST['txtarea']){?> selected="selected" <?php }?> ><?php echo $query9[$icount]['testname']; ?></option>
													<?php    } ?>
											  </select ></td>
																			<td width="11%" align="left" valign="middle">Question</td>
																			
																			<td width="1%" align="center" valign="middle" class="table_th">:</td>
																		  <td width="38%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:80%; height:23px; font-size:14px; "  value="<?php echo strip_tags(stripslashes($_REQUEST["txtStatename"])); ?>" /></td>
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
																	<table width="100%" border="1"  >
																		<tr>
																			<td width="5%" height="39" align="left" valign="middle" class="table_th">No.</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Level</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Department</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Shiptype</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Function</td>
																			<td width="10%" align="left" valign="middle" class="table_th">Area</td>
																			<td width"35%" align="left" valign="middle" class="table_th">Question</td>
																			<td width="10%" align="center" class="table_th">Actions</td>
																		</tr>
																		<?php
																		if($getlvlResArr[0]["qus_id"]!=""){
																		for($iCount=0;$iCount<count($getlvlResArr);$iCount++){?>
																		<tr>
																			<td height="28" align="left" valign="middle" class="table_td"><?php echo $iCount+1;?>.</td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["level"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["dept"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["shp"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["func"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["area"]);?></td>
																			<td align="left" valign="middle" class="table_td"> <?php echo stripslashes($getlvlResArr[$iCount]["question"]);?></td>
																			<td align="center"><a href="editwmquestion.php?editIdVal=<?php echo $getlvlResArr[$iCount]["qus_id"];?>&sname=<?php echo h(\$_REQUEST["txtStatename"]); ?>" class="table_td">Edit</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="wmquestion.php?deleteId=<?php echo $getlvlResArr[$iCount]["qus_id"];?>&txtStatename=<?php echo h(\$_REQUEST["txtStatename"]); ?>" onClick="return confirm('Are you want to delete this Question?');" class="table_td">Delete</a></td>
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
			window.location="wmquestion.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
				$("#lodingDivId").show();
				$("#submitDivId").hide();
			document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
			document.frmstate.submit();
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

	</script>
	<?php //Start : Page Error Msg Tool Tip Files ?>
	<link rel="stylesheet" id="current-theme" href="../crm/product/errorTollTip/errPopup.css"type="text/css" media="screen">
	<script type="text/javascript" charset="utf-8" src="../crm/product/errorTollTip/errPopup.js"></script>
	<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
