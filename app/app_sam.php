<?php  
include "includes/common.php";
include "includes/enc.php";
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$conn=estDBConnForcontinentalwhoswho();

function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}

function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}


$date = date('Y-m-d H:i:s');
$date1 = date('d-m-Y');

$str = $_REQUEST['id'];
 
$converter = new Encryption;
$decoded = $converter->decode($str);

$selQry="select * from ".BASICDETAIL." where id=$decoded ";
$query=showDBData( $conn, $selQry );



$selQry1="select * from ".SIGNOFF." where stat='A'";
$query1=showDBData( $conn, $selQry1 );

$selQry2="select * from ".SELECTTRAINING." where stat='A'";
$query2=showDBData( $conn, $selQry2 );

$selQry3="select * from ".SELECTRESULT." where stat='A'";
$query3=showDBData( $conn, $selQry3 );


$selQry4="select * from ".APPRAISAL." where stat='A' and p_id=$decoded ";
$query4=showDBData( $conn, $selQry4 );


//echo "vk";


if(isset($_REQUEST["hdnFrmEditAction"]) && $_REQUEST["hdnFrmEditAction"]!="" && $_REQUEST["hdnFrmEditAction"]=="AddCompleted"){


	//echo "vijayakumar";
	//echo h(\$_REQUEST['selrank']);
	//print_r($_REQUEST['seltr']);
		$i_rnk=$_REQUEST['selrank'];
		$i_fr_dt=showDate($_REQUEST["datepicker"]);
		$i_to_dt=showDate($_REQUEST["datepicker1"]);
		$add_by=$_SESSION["uname"];
		
		//echo h(\$_REQUEST["datepicker"])."vijay";
		$insqry="insert into ".APPRAISAL." (p_id,pur_app,app_fr_dt,app_to_dt,add_by,add_on,stat) values (?,?,?,?,?,?,?) ";
		$var = array($decoded,$i_rnk,$i_fr_dt,$i_to_dt,$add_by,$date,'A');
		$quy=sqlsrv_query($conn, $insqry, $var);
			if($quy){
			//echo "vijay";
				for($i=1;$i<18;$i++){
					$tval=$_REQUEST['ans'.$i];
					$trmk=$_REQUEST['a'.$i];
			
				$insqry1="insert into ".REMARKS." (p_id,type,val,remarks,add_by,add_on,stat,a_id) values (?,?,?,?,?,?,?,?) ";
				$var1 = array($decoded,'T',$tval,$trmk,$add_by,$date,'A',$i);
				$quy1=sqlsrv_query($conn, $insqry1, $var1);
					if($quy1){
					
					
					}
				}
			
			
			}
			else{
				echo $error="Some error in detail";
			}

	
	
	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script type="text/javascript" src="searchable-option-list-master/sol.js"></script>
	<link rel="stylesheet" href="searchable-option-list-master/sol.css">

  <link rel="stylesheet" href="/resources/demos/style.css">
  <title>Chief Engineer Appraisal</title>
  
 <style>
	.ontop {
			height: 100%;
			width: 0;
			position: fixed;
			z-index: 1;
			top: 0;
			left: 0;
			background-color: #ECECEC;
			background-color: #ECECEC;
			overflow-x: hidden;
			transition: 0.9s;
			filter: alpha(opacity = 20);	
			}
 </style>
</head>

<body>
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
						<td colspan="2" align="center"><input type="button"  onclick="addcladbutton('add_tr','txttr')" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" onClick="closeaddbutton('add_tr')"  value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
					</tr>
				</table>
				</form>
			</div>

<div style="width:100%;border:thin;">
<form name="frmAdd" id="frmAdd" class="form login" method="post" enctype="multipart/form-data" >
  <?php echo csrf_field(); ?>
<input type="hidden" name="hdnFrmEditAction" id="hdnFrmEditAction" />
<table width="100%" border="0">
  <tr>
    <th scope="col" colspan="8"><img src="img/sy_logo.jpg" height="77" align="left" />&nbsp;
        <div align="center"><b>Performance Appraisal Form</b></div></th>
	 <th scope="col"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#003399;padding-left:200px"><em>Logout</em></a></th>
  </tr>
  <tr>
    <td width="15%">Vessel Name</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $query[0]['vssl'];?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Date</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $date1;?></td>
  </tr>
  <tr>
    <td colspan="9"><b> aa) Purpose of appraisal: </b></td>
  </tr>
  <?php if($query4[0]['p_id']!="" ){ ?>

  <tr>
    <td colspan="3"><select id="my-select" name="selrank" >
					
					<?php  
					for($vjcount=0;$vjcount<count($query1);$vjcount++){   ?>
					<option value="<?php echo attr($query1[$vjcount]['id']); ?>" <?php if($query1[$vjcount]['id']==$query4[0]['pur_app'] ){?> selected="selected" <?php }?> ><?php echo $query1[$vjcount]['name']; ?></option>
					<?php    } ?>
    </select></td>
  </tr>
  <tr>
    <td >Period of appraisal</td>
    <td>:</td>
    <td>From :&nbsp;
        <input  type="text" name="datepicker" id="datepicker" value="<?php echo get_date($query4[0]['app_fr_dt']); ?>" /></td>
    <td>To :&nbsp;
        <input  type="text" name="datepicker1" id="datepicker1" value="<?php echo get_date($query4[0]['app_to_dt']); ?>" /></td>
  </tr>
  <?php } else{ ?>
  <tr>
    <td colspan="3"><select id="my-select" name="selrank" >
					
					<?php  
					for($vjcount=0;$vjcount<count($query1);$vjcount++){   ?>
					<option value="<?php echo attr($query1[$vjcount]['id']); ?>" <?php if($query1[$vjcount]['id']==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> ><?php echo $query1[$vjcount]['name']; ?></option>
					<?php    } ?>
    </select></td>
  </tr>
  <tr>
    <td >Period of appraisal</td>
    <td>:</td>
    <td>From :&nbsp;
        <input  type="text" name="datepicker" id="datepicker" value="<?php echo h(\$_REQUEST['datepicker']); ?>" /></td>
    <td>To :&nbsp;
        <input  type="text" name="datepicker1" id="datepicker1" value="<?php echo h(\$_REQUEST['datepicker']); ?>" /></td>
  </tr>
  <?php } ?>
  <tr>
    <td >Name of the Appraisee</td>
    <td>:</td>
    <td><?php echo $query[0]['fr_nme'].''.$query[0]['ls_nme'];?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $query[0]['rnk']; ?></td>
  </tr>
  <tr>
    <td width="15%">Name of the Technical Dept Appraiser</td>
    <td width="1%">:</td>
    <td width="22%"><?php echo $_SESSION["fname"]; ?></td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%"><?php echo $_SESSION["rnk"]; ?></td>
  </tr>
    <tr>
    <td width="15%">Name of the MarineDivision Appraiser</td>
    <td width="1%">:</td>
    <td width="22%">&nbsp;</td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%">&nbsp;</td>
  </tr>
    <tr>
    <td width="15%">Name of the Fleet PersonalDept Appraiser</td>
    <td width="1%">:</td>
    <td width="22%">&nbsp;</td>
    <td width="17%">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="18%">&nbsp;</td>
    <td width="7%">Rank</td>
    <td width="1%">:</td>
    <td width="18%">&nbsp;</td>
  </tr>
    <tr>
    <td colspan="9"><b> bb)Performance Appraisal of ChiefEngineer:</b><br />aa)Notes for filling Performance Levels:<br />
-	EXCEEDS EXPECTATION	- Performs over and above his job description, takes initiative in next rank job description<br />
-	MEETS EXPECTATION	- Performs as per job description described in SMM<br />
-	UNDER PERFORMANCE	- Needs Motivation / Training / Knowledge<br />
-	UNSUITABLE		- Beyond Motivation / Training / Knowledge level<br />
Notes for filling Explanation:<br />
-	When performance level is mentioned as Under Performance or Unsuitable, the next column should include more detailed remark with evidence or situation.<br />
-	When performance level is marked Under Performance, suggested corrective action / training need to be provided n the space provided in section cc). <br />
</td>
  </tr>
  <tr>
  	<td colspan="9">
		<table border="1" width="100%" style="border:1px solid black;">
			<tr>
				<td width="4%" rowspan="2">S.No</td>
				<td width="33%" rowspan="2">Job Requirement<br />
				  <br />

The items mentioned in this column are directly with reference to job description of Chief Engineer  as detailed in: 
<b>SMM Chapter 18.10</b>
Appraiser should refer to same for better understanding of appraise s job responsibilities.
			  </td>
				<td  align="center" colspan="4">Performance Level (Tick)				</td>
				<td width="34%" >Explanation			  </td>
			 
			</tr>
			<tr>
				<td width="7%" height="60">Exceeds Expectation</td>
				<td width="8%">Meets Expectation</td>
				<td width="7%">Under Performance</td>
				<td width="7%">Unsuitable</td>
				<td>If performance level has been indicated as
Under Performance or Unsuitable   
Provide a detailed remark with evidence / situation.
</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="6"><b>Technical Department</b></td>
			</tr>
			<tr class="td">
				<td>1</td>
				<td>Technical advice to Master</td>
				<td ><input class="tvk" type="radio" id="ans1" name="ans1" value="1" /></td>
				<td ><input class="tvk" type="radio" id="ans1" name="ans1" value="2" /></td>
				<td ><input class="tvk" type="radio" id="ans1" name="ans1" value="3" /></td>
				<td ><input class="tvk" type="radio" id="ans1" name="ans1" value="4" /></td>
				<td ><textarea class="tvk" id="a1" name="a1" style="width:100%" ></textarea></td>
			</tr>
			<tr class="td">
				<td>2</td>
				<td>Reporting to office - technical / machinery related matters, vessel condition, maintenance, voyage reports, deviations from planned operations, etc.</td>
				<td><input class="tvk" type="radio" id="ans2" name="ans2" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans2" name="ans2" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans2" name="ans2" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans2" name="ans2" value="4" /></td>
				<td><textarea class="tvk" id="a2" name="a2" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>3</td>
				<td>Operations / Maintenance of machinery (Deck/Engine)</td>
				<td><input class="tvk" type="radio" id="ans3" name="ans3" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans3" name="ans3" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans3" name="ans3" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans3" name="ans3" value="4" /></td>
				<td><textarea class="tvk" id="a3" name="a3" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>4</td>
				<td>Maintenance of Fixed FFA + all Deck machinery</td>
				<td><input class="tvk" type="radio" id="ans4" name="ans4" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans4" name="ans4" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans4" name="ans4" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans4" name="ans4" value="4" /></td>
				<td><textarea class="tvk" id="a4" name="a4" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>5</td>
				<td>Control / Update  Survey status / Certificates</td>
				<td><input class="tvk" type="radio" id="ans5" name="ans5" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans5" name="ans5" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans5" name="ans5" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans5" name="ans5" value="4" /></td>
				<td><textarea class="tvk" id="a5" name="a5" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>6</td>
				<td>PMS  Follow up PMS / Regular updates including spares (including Deck Department)</td>
				<td><input class="tvk" type="radio" id="ans6" name="ans6" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans6" name="ans6" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans6" name="ans6" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans6" name="ans6" value="4" /></td>
				<td><textarea class="tvk" id="a6" name="a6" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>7</td>
				<td>Bunkering operations / Fuel management</td>
				<td><input class="tvk" type="radio" id="ans7" name="ans7" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans7" name="ans7" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans7" name="ans7" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans7" name="ans7" value="4" /></td>
				<td><textarea class="tvk" id="a7"  name="a7" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>8</td>
				<td>LO management  Ensuring sufficient stock on board</td>
				<td><input class="tvk" type="radio" id="ans8" name="ans8" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans8" name="ans8" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans8" name="ans8" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans8" name="ans8" value="4" /></td>
				<td><textarea class="tvk" id="a8" name="a8" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>9</td>
				<td>Handling requests for shore service / repairs</td>
				<td><input class="tvk" type="radio" id="ans9" name="ans9" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans9" name="ans9" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans9" name="ans9" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans9" name="ans9" value="4" /></td>
				<td><textarea class="tvk" id="a9" name="a9" style="width:100%"></textarea></td>
			</tr>
			<tr class="td">
				<td>10</td>
				<td>Prepare / maintain / follow up  DD repair lists</td>
				<td><input class="tvk" type="radio" id="ans10" name="ans10" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans10" name="ans10" value="2" /></td>
				<td><input class="tvk" type="radio" id="ans10" name="ans10" value="3" /></td>
				<td><input class="tvk" type="radio" id="ans10" name="ans10" value="4" /></td>
				<td><textarea class="tvk" id="a10" name="a10" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td colspan="6"><b>Fleet Personal Department</b></td>
			</tr>
			<tr>
				<td>1</td>
				<td>Crew Management - Motivation of crew, crew morale, Dealing with Crew grievances.</td>
				<td><input class="fvk" type="radio" id="cans1" name="cans1" value="1" /></td>
				<td><input class="fvk" type="radio" id="cans1" name="cans1" value="2" /></td>
				<td><input class="fvk" type="radio" id="cans1" name="cans1" value="3" /></td>
				<td><input class="fvk" type="radio" id="cans1" name="cans1" value="4" /></td>
				<td><textarea class="fvk" id="ca1" name="ca1" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>2</td>
				<td>Mentoring  2ND Engineer, 3rd Engineer, 4th Engineer and cadets on board for higher responsibilities.</td>
				<td><input class="fvk" type="radio" id="cans2" name="cans2" value="1" /></td>
				<td><input class="fvk" type="radio" id="cans2" name="cans2" value="2" /></td>
				<td><input class="fvk" type="radio" id="cans2" name="cans2" value="3" /></td>
				<td><input class="fvk" type="radio" id="cans2" name="cans2" value="4" /></td>
				<td><textarea class="fvk" id="ca2" name="ca2" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td colspan="6"><b>Marine Division</b></td>
			</tr>
			<tr>
				<td>1</td>
				<td>Safety in engine room</td>
				<td><input class="mvk" type="radio" id="mans1" name="mans1" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans1" name="mans1" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans1" name="mans1" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans1" name="mans1" value="4" /></td>
				<td><textarea class="mvk" id="ma1" name="ma1" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>2</td>
				<td>Documentation  Maintenance of files / records</td>
				<td><input class="mvk" type="radio" id="mans2" name="mans2" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans2" name="mans2" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans2" name="mans2" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans2" name="mans2" value="4" /></td>
				<td><textarea class="mvk" id="ma2" name="ma2" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>3</td>
				<td>Administration  Junior Engineers and Engine Ratings / Specific job training/ Rest hours mgmt.</td>
				<td><input class="mvk" type="radio" id="mans3" name="mans3" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans3" name="mans3" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans3" name="mans3" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans3" name="mans3" value="4" /></td>
				<td><textarea class="mvk" id="ma3" name="ma3" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>4</td>
				<td>SMM  Compliance with check lists, procedures, PTW system / Preparation of Risk Assessments</td>
				<td><input class="mvk" type="radio" id="mans4" name="mans4" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans4" name="mans4" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans4" name="mans4" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans4" name="mans4" value="4" /></td>
				<td><textarea class="mvk" id="ma4" name="ma4" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>5</td>
				<td>Engine room and machinery spaces maintained in a safe and environmentally friendly condition</td>
				<td><input class="mvk" type="radio" id="mans5" name="mans5" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans5" name="mans5" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans5" name="mans5" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans5" name="mans5" value="4" /></td>
				<td><textarea class="mvk" id="ma5" name="ma5" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>6</td>
				<td>Compliance with regulatory requirements - MARPOL, STCW guidelines, Safety guidelines, Drug and Alcohol policy ...  </td>
				<td><input class="mvk" type="radio" id="mans6" name="mans6" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans6" name="mans6" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans6" name="mans6" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans6" name="mans6" value="4" /></td>
				<td><textarea class="mvk" id="ma6" name="ma6" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>7</td>
				<td>Inter Departmental Co-operation and relations</td>
				<td><input class="mvk" type="radio" id="mans7" name="mans7" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans7" name="mans7" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans7" name="mans7" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans7" name="mans7" value="4" /></td>
				<td><textarea class="mvk" id="ma7" name="ma7" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>8</td>
				<td>Implementation of QHSE management system on board - Vessel performance vs Company's KPI</td>
				<td><input class="mvk" type="radio" id="mans8" name="mans8" value="1" /></td>
				<td><input class="mvk" type="radio" id="mans8" name="mans8" value="2" /></td>
				<td><input class="mvk" type="radio" id="mans8" name="mans8" value="3" /></td>
				<td><input class="mvk" type="radio" id="mans8" name="mans8" value="4" /></td>
				<td><textarea class="mvk" id="ma8" name="ma8" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td></td>
				<td colspan="6"> Other General Areas<br />
S 	 Satisfactory 		 No issues<br />
N 	 Needs improvement 	 If marked, then please provide reason(s)<br />
</td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td>S</td>
				<td>N</td>
				<td colspan="3">If N - Provide a detailed remark with evidence or situation.</td>
			</tr>
			<tr>
				<td>9</td>
				<td>Discipline </td>
				<td><input class="tvk" type="radio" id="ans11" name="ans11" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans11" name="ans11" value="2" /></td>
				<td colspan="3"><textarea class="tvk" id="sa1" name="a11" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>10</td>
				<td>Punctuality / Time keeping</td>
				<td><input class="tvk" type="radio" id="ans12" name="ans12" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans12" name="ans12" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a12" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>11</td>
				<td>Dependability </td>
				<td><input class="tvk" type="radio" id="ans13" name="ans13" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans13" name="ans13" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a13" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>12</td>
				<td>Sobriety </td>
				<td><input class="tvk" type="radio" id="ans14" name="ans14" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans14" name="ans14" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a14" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>13</td>
				<td>Communication skills </td>
				<td><input class="tvk" type="radio" id="ans15" name="ans15" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans15" name="ans15" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a15" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>14</td>
				<td>Comradeship / Helpful </td>
				<td><input class="tvk" type="radio" id="ans16" name="ans16" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans16" name="ans16" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a16" style="width:100%"></textarea></td>
			</tr>
			<tr>
				<td>15</td>
				<td>Ability to perform under pressure / Resilience </td>
				<td><input class="tvk" type="radio" id="ans17" name="ans17" value="1" /></td>
				<td><input class="tvk" type="radio" id="ans17" name="ans17" value="2" /></td>
				<td colspan="3"><textarea class="tvk" name="a17" style="width:100%"></textarea></td>
			</tr>
		</table>
	</td>
  </tr>

</table>
<table width="100%">
	<tr>
		<td>cc)Training needs identified basis above input:</td>
	</tr>
	<tr>
		<td ><select id="my-select0" name="seltr[]" multiple="multiple" style="width:60%">
					<?php  
					for($vmcount=0;$vmcount<count($query2);$vmcount++){   ?>
					<option value="<?php echo attr($query2[$vmcount]['id']); ?>" <?php if($query2[$vmcount]['id']==$_REQUEST['selres'] ){?> selected="selected" <?php }?> ><?php echo $query2[$vmcount]['tr_nme']; ?></option>
					<?php    } ?>
        </select>
	  &nbsp; <input class="ask" type="button" onClick="pop3('add_tr')" value="ADD" /></td></tr>
</table>
<table width="100%">
	<tr>
		<td colspan="3">dd) Vessel Superintendent's Comments:</td>
	</tr>
	<tr>
		
	  <td width="100%"><textarea class="vk" id="vrmk" style="width:100%"></textarea></td>
	</tr>
</table>
<table width="100%">
	<tr>
		<td >ee) FPD Superintendent's Comments :</td>
	</tr>
	<tr>
		<td colspan="3">Basis above appraisal, would you recommend </td>
	</tr>
	<tr>
		<td width="33%"><select class="fvk" name="selres" id="selres"  >
                                                  <option value="">Select Result</option>
					<?php  
					for($vkcount=0;$vkcount<count($query3);$vkcount++){   ?>
					<option value="<?php echo attr($query3[$vkcount]['id']); ?>" <?php if($query3[$vkcount]['id']==$_REQUEST['selres'] ){?> selected="selected" <?php }?> ><?php echo $query3[$vkcount]['name']; ?></option>
					<?php    } ?>
	  
	  </select></td>
	  <td width="7%">Comment :</td>
	  <td width="60%"><textarea class="fvk" id="frmk" style="width:100%"></textarea></td>
	</tr>
</table>
<table width="100%">
	<tr>
		<td >ff) Appraisee's Comments :</td>
	</tr>
	<tr>
		
	  <td width="100%"><textarea class="avk" id="armk" style="width:100%"></textarea></td>
	</tr>
</table>
<table width="100%">
	<tr>
		<td >gg)Senior management remarks ( if any ):</td>
	</tr>
	<tr>
		
	  <td width="100%"><textarea class="svk" id="srmk" style="width:100%"></textarea></td>
	</tr>
</table>

<div align="center"><input type="button" value="Submit" align="middle" style="height:28px; width:100px; background-color:#006200; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer; " onClick="return callAddValidFun();"  /></div>
</form>
</div>
</body>
</html>
<script type="text/javascript">
    $(function() {
	var rid=<?php echo $_SESSION["uid"]; ?>;
	if(rid==1){
		$(".fvk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	else if(rid==2){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	else if(rid==3){
	
		$(".tvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	else if(rid==4){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".avk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	else if(rid==5){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	else if(rid==6){
	
	}
	else if(rid==7){
	
		$(".tvk").attr('disabled',true);
		$(".fvk").attr('disabled',true);
		$(".vk").attr('disabled',true);
		$(".mvk").attr('disabled',true);
		$(".svk").attr('disabled',true);
		$(".ask").attr('disabled',true);
	}
	
	
	
	
        // initialize sol
        $('#my-select').searchableOptionList();
		$('#my-select0').searchableOptionList();
    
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
	
	
  });
  		function pop3(div) {
				//document.getElementById(div).style.display = 'block';
				document.getElementById(div).style.width = "100%";
			//alert(div);	

		}
		function closeaddbutton(div){
			document.getElementById(div).style.width = "0%";
			//alert('vijay');	
		}
		function addcladbutton(div1,div2){
			//document.getElementById(div1).style.width = "0%";
			//alert('vijay');	
			var tid=document.getElementById(div2).value;
			$.ajax({
				url : "adddetails.php",
				data : { "tid":tid},
				type : "POST",
				datatype: "json",
				success: function(data){
				//var obj = JSON.parse(data);
				//alert(obj.dat);			
			//$('<option>').val('40').text('999').appendTo('#my-select0');	
			document.getElementById(div1).style.width = "0%";			
				}
				
						});

			//alert(number);
		}

  		function callAddValidFun(){
		
				var date1 = $("#datepicker").val();
				var date2 = $("#datepicker1").val();
				var res = $("#selres").val();
				var rnk = $("#selrank").val();
//				if(date1 === '') {
//					//alert(today);
//					alert('Please enter From Date');
//					$("#datepicker").focus();
//				}
//				else if(date2 === '') {
//					//alert(today);
//					alert('Please enter To Date');
//					$("#datepicker1").focus();
//				}
//				else if(rnk === '') {
//					alert('Please select Sign-off reason');
//					$("#selrank").focus();
//				}
//				
//				
//				else if(res === '') {
//					alert('Please select Result');
//					$("#selres").focus();
//				}
//				else
//				{
//					$("#lodingDivId").show();
//					$("#submitDivId").hide();
//					$("#hdnFrmEditAction").val("AddCompleted")
//					document.frmAdd.submit();
//				}
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					$("#hdnFrmEditAction").val("AddCompleted")
					document.frmAdd.submit();

		}

  </script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
</body>
</html>
