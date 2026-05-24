<?php
/*
* @version		$Id: stateAdd.php january 25, 2010
* @package		TIL CRM
* @copyright	Copyright (C) www.TestProject.com All rights reserved.
*/

// Include the Data Base Connection and common settings File
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
//Check Admin Login
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


 //Date and name
$date = date('Y-m-d H:i:s');
$name = $_SESSION["name"];


//Start : Get State Details to Edit
if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){
			$rank= implode(",",$_REQUEST["txtdep"]);
			
			$insqry="insert into ".TEST." (shptyp_id,rank_id,test_name,stat,add_by,add_on) values (?,?,?,?,?,?) ";
			$var = array($_REQUEST["txtlvl"],$rank,$_REQUEST["txtStatename"],'A',$name,$date);
			//print_r($var);
			if(!sqlsrv_query($conn, $insqry, $var)){
				$succMsgVal1="The Function Name is Already Exists!!!";
			}else{
				foreach ($_REQUEST['txtdep'] as $selectedOption){	
				
					$selQry12="select test_id from ".TEST." where stat='A' order by test_id desc";
					$query12=showDBData( $conn, $selQry12 );
				
					$insqry1="insert into ".TESTMASTER." (shptyp_id,rank,t_id,test_id,test_name,stat) values (?,?,?,?,?,?) ";
					$var1 = array($_REQUEST["txtlvl"],$selectedOption,$_REQUEST["txttest"],$query12[0]['test_id'],$_REQUEST["txtStatename"],'A');
					if(!sqlsrv_query($conn, $insqry1, $var1)){
						$succMsgVal1="The Function Name is Already Exists!!!";
					}				
				
				}		
				$succMsgVal="Successfully added Function details";
			}
}
//End : Get State Details to Edit



$selQry8="select shptyp_id,shptyp_name from ".SHIP." where stat='A' ";
$query8=showDBData( $conn, $selQry8 );

$selQry9="select id,rank from ".RANKMASTER." where stat='A' ";
$query9=showDBData( $conn, $selQry9 );

$selQry10="select test_id,test_name from ".TESTMAS." where stat='A' ";
$query10=showDBData( $conn, $selQry10 );

$setTokenVal=time().rand(9, 999999);

$seftsidePanelVal=1;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="cache-control" content="no-cache">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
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
	.txtdep{
		height:150px;
	}
	
</style>
</head>
<body bgcolor="#ECECEC">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr bgcolor="#999999">
    <td><table width="100%" border="0">
      <tr bgcolor="#999999">
        <td width="20%" rowspan="2"></td>
        <td width="60%" align="center" class="logotitle"><h1>Competency Management</h1></td>
        <td width="20%" height="30" align="center">&nbsp;</td>
      </tr>
      <tr bgcolor="#999999">
        <td align="right" colspan="2" style="padding-right:10px;"><a href="product/logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#FFFFFF;"><em>Logout</em></a></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td bgcolor="#cc3300" height="2"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0" /></td>
  </tr>
  <tr>
    <td><img src="mm_spacer.gif" alt="" width="1" height="2" border="0" /></td>
  </tr>
  <tr>
    <td bgcolor="#cc3300" height="1"><img src="images/mm_spacer.gif" alt="" width="1" height="2" border="0" /></td>
  </tr>
  <tr>
    <td height="300" align="center" valign="top"><table width="100%" border="1">
      <tr>
        <td width="100%" valign="top"><table width="100%" border="0">
          <tr>
            <td height="49" align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:22px; color:#cc3300; font-weight:bold; font-style:oblique;">Add Function </td>
          </tr>
          <tr>
            <td align="right"><a href="datapage.php" class="addlink"><em>Home</em></a> | <a href="fncMgmt.php" class="addlink"><em>Back to Function Management</em></a></td>
          </tr>
          <tr>
            <td align="center"><form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
              <input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
              <input type="hidden" name="hdnFrmTokenVal" id="hdnFrmTokenVal" value="<?php echo attr($setTokenVal); ?>" />
              <table width="87%" border="0">
                <?php
											if($succMsgVal!=""){?>
                <tr>
                  <td align="center" valign="middle" class="succMag" colspan="12"><?php echo $succMsgVal;?></td>
                </tr>
                <?php
											}?>
                <?php 
											if($succMsgVal1!=""){?>
                <tr>
                  <td align="center" valign="middle"colspan="12" style="color:#FF0000"><?php echo $succMsgVal1;?></td>
                </tr>
                <?php
											}?>
                <tr>
                  <td width="15%" height="283" align="left" valign="middle" class="add_title">Shiptype Name</td>
                  <td width="2%" align="left" valign="middle" class="add_title">:</td>
                  <td width="20%" align="left" valign="middle"><select class="txtlvl" name="txtlvl" id="txtlvl" >
                    <option value="">Select Shiptype</option>
                    <?php  
														  for($icount=0;$icount<count($query8);$icount++){   ?>
                    <option value="<?php echo attr($query8[$icount]['shptyp_id']); ?>"><?php echo $query8[$icount]['shptyp_name']; ?></option>
                    <?php    } ?>
                  </select >
                  </td>
                  <td width="15%" height="283" align="left" valign="middle" class="add_title">Testname Name</td>
                  <td width="2%" align="left" valign="middle" class="add_title">:</td>
                  <td width="20%" align="left" valign="middle"><select class="txttest" name="txttest" id="txttest" >
                    <option value="">Select Testname</option>
                    <?php  
														  for($kcount=0;$kcount<count($query10);$kcount++){   ?>
                    <option value="<?php echo attr($query10[$kcount]['test_id']); ?>"><?php echo $query10[$kcount]['test_name']; ?></option>
                    <?php    } ?>
                  </select >
                  </td>
                  <td width="15%" height="283" align="left" valign="middle" class="add_title">Rank Name</td>
                  <td width="2%" align="left" valign="middle" class="add_title">:</td>
                  <td width="20%" align="left" valign="middle"><select class="txtdep" name="txtdep[]" id="txtdep" multiple="multiple" size="10">
                    <?php   
														  for($jcount=0;$jcount<count($query9);$jcount++){   ?>
                    <option value="<?php echo attr($query9[$jcount]['id']); ?>"><?php echo $query9[$jcount]['rank']; ?></option>
                    <?php    } ?>
                  </select >
                  </td>
                  <td width="10%" align="left" valign="middle">Function Name</td>
                  <td width="2%" align="left" valign="middle" class="add_title">:</td>
                  <td width="38%" align="left" valign="middle"><input type="text" name="txtStatename" id="txtStatename" style="width:500px; height:23px; font-size:14px" /></td>
                </tr>
                <tr>
                  <td width="13%" height="39" align="left" valign="middle" class="add_title"></td>
                  <td width="1%" align="left" valign="middle" class="add_title"></td>
                  <td width="18%" align="left" valign="middle"></td>
                  <td width="9%" height="39" align="left" valign="middle" class="add_title"></td>
                  <td width="1%" align="left" colspan="4" valign="middle" class="add_title"></td>
                  <td align="left" colspan="4" valign="middle"><span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Hold down the Ctrl (windows) / Command (Mac) button to select multiple options.</em></span></td>
                </tr>
                <tr>
                  <td height="23" colspan="12" align="center"><div id="submitDivId" style="display:block;">
                    <input name="button" type="button" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callAddValidFun();" value="Add"  />
                    &nbsp;&nbsp;
                    <input name="button" type="button" style="height:28px; width:100px; background-color:#8F8F8F; border-color:#606060; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callBackFun();" value="Back"  />
                  </div>
                            <div id="lodingDivId" style="display:none;"><img src="ajax-loader.gif" /></div></td>
                </tr>
              </table>
            </form></td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;<br />
      &nbsp;<br /></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;<br /></td>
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
				window.location="fncMgmt.php";
		}
	</script>
<?php //Start : Page Error Msg Tool Tip Files ?>
<link rel="stylesheet" id="current-theme" href="errorTollTip/errPopup.css" type="text/css" media="screen">
<script type="text/javascript" charset="utf-8" src="errorTollTip/errPopup.js"></script>
<?php //End : Page Error Msg Tool Tip Files ?>
</body>
</html>
