<?php
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
error_reporting(E_ERROR | E_PARSE);
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }


$reason_arr = array(1=>'Sign off',2=>'Special Request',3=>'Followed by a training - to verify the effect of training',4=>'Completion of Probation period',5=>'As required by the office for purpose other than (A-D)',6=>'Mid-term');
$name = $_SESSION["name"];
function get_date($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd/m/Y');
   }
}
function get_date1($date){

if($date==NULL) {
  return ""; 
  } else {
		 $date1=date_format($date,'Y-m-d');
		 $date2 = strtotime(date("Y-m-d", strtotime($date1)) . " +4 month");
		return $date3 = date('d/m/Y',$date2);
		//return $date;
	}
}
function get_date2($date){

if($date==NULL) {
  return ""; 
  } else {
   return date_format($date, 'd-M-Y');
   }
}
function showDate($date) {
   if(empty($date)) return ' ';
   $value=explode('/',$date);
   return $value[2].'-'.$value[1].'-'.$value[0]; 
}


function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	$encoded = my_simple_crypt( $eval, 'e' );
	
	return $encoded;

}

function fn_vj($val){
$conn=estDBConnForcontinentalwhoswho();

$selQry111="select CONVERT(date,app_to_dt) as dt from ".APPRAISAL." where p_id='".$val."' ";
$query111=showDBData( $conn, $selQry111 );

return $dt_val=$query111[0]['dt'];


}


function get_id($dec,$val){
	$pd_arr=array(1=>"T",2=>"M",3=>"F",4=>"S",5=>"C",7=>"C");
	$d_val=$pd_arr[$val];
	$conn=estDBConnForcontinentalwhoswho();
	$selQry13="select * from ".RESULT." where stat='A' and p_id=$dec and typ_id=? /* Param: $d_val */ ";
	$query13=showDBData( $conn, $selQry13 );
	if($query13[0]['id']!=''){
		return 1;
	}else{
		return 0;
	}
}

function get_id1($dec,$val){
	$pd_arr=array(1=>"T",2=>"M",3=>"F",4=>"S",5=>"C",7=>"C");
	$d_val=$pd_arr[$val];
	$conn=estDBConnForcontinentalwhoswho();
	$selQry13="select * from ".RESULT." where stat='A' and p_id=$dec and typ_id=? /* Param: $d_val */ ";
	$query13=showDBData( $conn, $selQry13 );
	if($query13[0]['id']!=''){
		return "Done";
	}else{
		return "Pending";
	}
}

function get_remark($val){
	$conn=estDBConnForcontinentalwhoswho();
	 $selQry13="select * from ".REM."  where stat='A' and id=? /* Param: $val */ ";
	$query13=showDBData( $conn, $selQry13 );
	if($query13[0]['id']!=''){
		return $query13[0]['name'];
	}else{
		return "";
	}
}



function get_name($dec,$val){
	//$pd_arr=array(1=>"T",2=>"M",3=>"F",4=>"S",5=>"C",7=>"C");
	//$d_val=$pd_arr[$val];
	$conn=estDBConnForcontinentalwhoswho();
	$selQry133="select distinct Fullname from  ".USERASSIGN." b left join ".LOGINDETAILS." c on b.u_id=c.id where b.p_id=$dec and b.typ='$val' ";
	$query133=showDBData( $conn, $selQry133 );
	
	//return $selQry133;
		return $query133[0]['Fullname'];
}






if($_REQUEST["hdnFrmAddAction"]=="ExportExcel" ){
	$conn=estDBConnForcontinentalwhoswho();
if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition=" AND  (a.fr_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%'";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" or a.ls_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtvslname"]) && $_REQUEST["txtvslname"]!="" ){
		$conidition.=" and a.vssl like '%" .addslashes($_REQUEST["txtvslname"])."%'";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		if($_REQUEST["selst"]!=30){
		$conidition.=" and a.rem = " .$_REQUEST["selst"]." ";
		
		}else{
		$conidition.=" and a.rem is null ";
		}
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		
		$conidition.=" and a.rnk = '" .addslashes($_REQUEST["selrank"])."'";
	}
	if(isset($_REQUEST["txtcrcode"]) && $_REQUEST["txtcrcode"]!="" ){
		$conidition.=" and a.cr_cd like '%" .addslashes($_REQUEST["txtcrcode"])."%'";
	}
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" and a.avl = '" .addslashes($_REQUEST["dept"])."'";
	}
	if(isset($_REQUEST["selrs"]) && $_REQUEST["selrs"]!="" ){
		$conidition.=" and b.pur_app = '" .addslashes($_REQUEST["selrs"])."'";
	}
	 $selQry1="select distinct a.*,b.pur_app from ".BASICDETAIL."  a  left join  ".APPRAISAL."  b on a.id=b.p_id  where a.stat='A'  $conidition ";
	$query1=showDBData( $conn, $selQry1 );
	//echo "vijay";

//Enter the headings of the excel columns
$contents="S.no,Id,First name,Last name,From Date,To date,Code,Rank,Vessel,Type,Technical,Status,Marine,Status,Fleet,Status,Remark\n";
//Mysql query to get records from datanbase
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

//While loop to fetch the records
for($iCount=0;$iCount<count($query1);$iCount++){
$contents.=($iCount+1).",";
$contents.=$query1[$iCount]['id'].",";
$contents.=$query1[$iCount]['fr_nme'].",";
$contents.=$query1[$iCount]['ls_nme'].",";
$contents.=get_date($query1[$iCount]['fr_dt']).",";
$contents.=get_date($query1[$iCount]['to_dt']).",";

$contents.=$query1[$iCount]['cr_cd'].",";
$contents.=$query1[$iCount]['rnk'].",";
$contents.=$query1[$iCount]['vssl'].",";
$contents.=$reason_arr[$query1[$iCount]['pur_app']].",";
$contents.=get_name($query1[$iCount]['id'],'T').",";
$contents.=get_id1($query1[$iCount]['id'],1).",";
$contents.=get_name($query1[$iCount]['id'],'M').",";
$contents.=get_id1($query1[$iCount]['id'],2).",";
$contents.=get_name($query1[$iCount]['id'],'F').",";
$contents.=get_id1($query1[$iCount]['id'],3).",";
$contents.=get_remark($query1[$iCount]['rem'])."\n";
}

// remove html and php tags etc.
$contents = strip_tags($contents); 

//header to make force download the file
header("Content-Disposition: attachment; filename=crewreport-".date('d-m-Y').".csv");
print $contents;
exit;
}


if($_REQUEST["hdnFrmAddAction"]=="SearchFrmListing"){
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition=" AND  (a.fr_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%'";
	}
	if(isset($_REQUEST["txtcrwname"]) && $_REQUEST["txtcrwname"]!="" ){
		$conidition.=" or a.ls_nme like '%" .addslashes($_REQUEST["txtcrwname"])."%')";
	}
	if(isset($_REQUEST["txtvslname"]) && $_REQUEST["txtvslname"]!="" ){
		$conidition.=" and a.vssl like '%" .addslashes($_REQUEST["txtvslname"])."%'";
	}
	if(isset($_REQUEST["selst"]) && $_REQUEST["selst"]!="" ){
		if($_REQUEST["selst"]!=30){
		$conidition.=" and a.rem = " .$_REQUEST["selst"]." ";
		
		}else{
		$conidition.=" and a.rem is null ";
		}
	}
	if(isset($_REQUEST["selrank"]) && $_REQUEST["selrank"]!="" ){
		
		$conidition.=" and a.rnk = '" .addslashes($_REQUEST["selrank"])."'";
	}
	if(isset($_REQUEST["txtcrcode"]) && $_REQUEST["txtcrcode"]!="" ){
		$conidition.=" and a.cr_cd like '%" .addslashes($_REQUEST["txtcrcode"])."%'";
	}
	if(isset($_REQUEST["dept"]) && $_REQUEST["dept"]!="" ){
		$conidition.=" and a.avl = '" .addslashes($_REQUEST["dept"])."'";
	}
	if(isset($_REQUEST["selrs"]) && $_REQUEST["selrs"]!="" ){
		$conidition.=" and b.pur_app = '" .addslashes($_REQUEST["selrs"])."'";
	}
	

}
	if($_REQUEST["selsrtnm"]!="" && $_REQUEST["selsrtor"]!=""){
	
		$conidition1="  ORDER BY ? /* SECURITY: Validate REQUEST["selsrtnm"] against whitelist */."  ".$_REQUEST["selsrtor"]."";
	
	}else{
		$conidition1="order by a.fr_dt desc ";
	}


 $selQry1="select distinct top 500  a.*,b.pur_app from ".BASICDETAIL."  a  left join  ".APPRAISAL."  b on a.id=b.p_id  where a.stat='A'  $conidition  $conidition1";
$query1=showDBData( $conn, $selQry1 );


$selQry7="select * from ".REM."  where stat='A'  ";
$query7=showDBData( $conn, $selQry7 );

$selQry2="select * from ".LOGINDETAILS." where usertype=1 and stat='A' ";
$query2=showDBData( $conn, $selQry2 );

$selQry3="select * from ".LOGINDETAILS." where usertype=2 and stat='A' ";
$query3=showDBData( $conn, $selQry3 );

$selQry4="select * from ".LOGINDETAILS." where usertype=3 and stat='A' ";
$query4=showDBData( $conn, $selQry4 );

$selQry11="select * from ".SIGNOFF." where stat='A'";
$query11=showDBData( $conn, $selQry11 );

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

<title>Dashboard</title>
<style>
			.ontop {
				z-index: 999;
				width: 100%;
				height: 100%;
				top: 0;
				left: 0;
				display: none;
				position: absolute;				
				background-color:#ECECEC;
				color: #ffffff;
				opacity: .9;
				filter: alpha(opacity = 20);
			}
#circle {
      width: 20px;
      height: 20px;
      -webkit-border-radius: 10px;
      -moz-border-radius: 10px;
      border-radius: 10px;
      background: red;
    }
#ccircle {
      width: 20px;
      height: 20px;
      -webkit-border-radius: 10px;
      -moz-border-radius: 10px;
      border-radius: 10px;
      background: green;
	  color:white;
    }
#addadmin{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmadAdd"]!="addadmincompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:-400px;
	}
.tableadd{
display:none;
}	
#serviceBox
{
    width:100%;
}
.serviceBox1, .serviceBox2, .serviceBox3, .serviceBox4,.serviceBox5 {
	float:left;
	width:20%;
	height: 250px;
	background-color: white;
	border: 1px solid #bdbdbd;
	-webkit-border-radius: 5px;
	border-radius: 5px;
	-moz-box-shadow: 0 0 10px #bdbdbd;
	-webkit-box-shadow: 0 0 10px #bdbdbd;
	box-shadow: 0 0 10px #bdbdbd;
}	
	
	</style>
<script type="text/javascript">
    $(function() {
	
		
		$( "#datepicker" ).datepicker({
			changeMonth:true,
			changeYear:true,
			yearRange:"-30:+30",
			dateFormat:"yy-mm-dd"
		});
		$( "#datepicker1" ).datepicker({
			changeMonth:true,
			changeYear:true,
			yearRange:"-30:+30",
			dateFormat:"yy-mm-dd"
		});
	
	});
	
	
</script>	
</head>

<body>
	<div id="popDiv" class="ontop">

				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Enter Email address :
						</td>
						<td>
							<input type="text" id="txtemailadd" name="txtemailadd" value="<?php echo h(\$_REQUEST['txtemailadd']);?>" >
						</td>
					</tr>
					
					
					
					

					<tr>
						<td>
							<a href="#" onClick="someCall('txtemailadd')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>

	<div id="popDiv1" class="ontop">
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Select Techincal Superintendent :
						</td>
						<td>
							<select id="seluts" name="seluts">
								<option value="">Select</option>
								<?php
									for($i=0;$i<count($query2);$i++){
								?>
								<option value="<?php echo attr($query2[$i]['id']); ?>"><?php echo $query2[$i]['Fullname']; ?></option>
								<?php }?>
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall1('seluts')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv1')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
	<div id="popDiv2" class="ontop">
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Select Marine Superintendent :
						</td>
						<td>
							<select id="selums" name="selums">
								<option value="">Select</option>
								<?php
									for($j=0;$j<count($query3);$j++){
								?>
								<option value="<?php echo attr($query3[$j]['id']); ?>"><?php echo $query3[$j]['Fullname']; ?></option>
								<?php }?>
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall1('selums')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv2')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
	<div id="popDiv3" class="ontop">
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Select Fleet Superintendent :
						</td>
						<td>
							<select id="selufs" name="selufs">
								<option value="">Select</option>
								<?php
									for($k=0;$k<count($query4);$k++){
								?>
								<option value="<?php echo attr($query4[$k]['id']); ?>"><?php echo $query4[$k]['Fullname']; ?></option>
								<?php }?>
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall1('selufs')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv3')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			
	<div id="popDiv4" class="ontop">
				<table border="1" id="popup" align="center" >
					
					<tr>
						<td>
							<a href="#" onClick="someCall2('selts')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv4')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			
	<div id="popDiv5" class="ontop">
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Select Appraisal Date :
						</td>
						<td>
							<input  type="text" class="tvk" name="datepicker1" id="datepicker1"  />
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="50%">
							Select Appraisal Reason :
						</td>
						<td>
							<select id="selsr1" name="selsr1">
								<option value="">Select</option>
								<?php
									for($ka=0;$ka<count($query11);$ka++){
								?>
								<option value="<?php echo attr($query11[$ka]['id']); ?>"><?php echo $query11[$ka]['name']; ?></option>
								<?php }?>
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall3('datepicker1','selsr1')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv5')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
	<div id="popDiv6" class="ontop">
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%" colspan="2">
							Are you want to generate one more Appraisal for the Seafarer ?
						</td>
						
					</tr>
					
					<tr>
						<td>
							<a href="#" onClick="someCall4()"><button>YES</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv6')"><button>NO</button></a>
						</td>
					</tr>
				</table>
			</div>

<table width="100%" border="0">
<tr >
<td width="20%" ></td>
<td width="60%" align="center" class="logotitle"><h1>Seafarer's Feedback Dashboard</h1></td>
<td width="20%" align="right" > <a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#000000;"><em> Logout</em></a></td>
</tr>
</table>
<form name="frmstate" id="frmstate" class="form login" method="post">
  <?php echo csrf_field(); ?>
<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
<table width="80%" border="0" align="center" class="tabscr">
	<tr>
		<td height="38" colspan="9" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:15px; color:#cc3300; font-weight:bold; font-style:oblique;">Search Window </td>
	</tr>
	<tr>
		<td width="10%" height="39" align="left" valign="middle" class="add_title">Crewname</td>
		<td width="0%" align="left" valign="middle" class="add_title">:</td>
	  <td width="21%" align="left" valign="middle"><input type="text" id="txtcrwname" name="txtcrwname" value="<?php echo h(\$_REQUEST['txtcrwname']);?>" ></td>
		<td width="14%" height="39" align="left" valign="middle" class="add_title">Vessel name</td>
		<td width="1%" align="left" valign="middle" class="add_title">:</td>
	  <td width="17%" align="left" valign="middle"><input type="text" id="txtvslname" name="txtvslname" value="<?php echo h(\$_REQUEST['txtvslname']);?>" ></td>
		<td width="5%" height="39" align="left" valign="middle" class="add_title">Status</td>
		<td width="0%" align="left" valign="middle" class="add_title">:</td>
		<td width="32%" align="left" valign="middle"><select class="selst" name="selst" id="selst"  >
		<option value="">Select Status</option>
		<option value="30" <?php if(30==$_REQUEST['selst'] ){?> selected="selected" <?php }?>>Not done</option>
		<?php  
		for($vjcount=0;$vjcount<count($query7);$vjcount++){   ?>
		<option value="<?php echo attr($query7[$vjcount]['id']); ?>" <?php if($query7[$vjcount]['id']==$_REQUEST['selst'] ){?> selected="selected" <?php }?> ><?php echo $query7[$vjcount]['name']; ?></option>
		<?php    } ?>
	  </select ></td>
	</tr>
	<tr>
		<td width="10%" height="39" align="left" valign="middle" class="add_title">Rank</td>
		<td width="0%" align="left" valign="middle" class="add_title">:</td>
		<td width="21%" align="left" valign="middle"><select class="selrank" name="selrank" id="selrank"  >
		<option value="">Select Rank</option>
		<option value="Master" <?php if('Master'==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> >Master</option>
		<option value="Chief Engineer" <?php if('Chief Engineer'==$_REQUEST['selrank'] ){?> selected="selected" <?php }?> >Chief Engineer</option>
	  </select ></td>
		<td width="14%" height="39" align="left" valign="middle" class="add_title">Feedback Int.</td>
		<td width="1%" align="left" valign="middle" class="add_title">:</td>
		<td width="17%" align="left" valign="middle"><input type="radio" name="dept" id="dept" value="2" <?php if(2==$_REQUEST['dept']){?>  checked <?php }?> >Yes &nbsp;
		<input type="radio" name="dept" value="1" <?php if(1==$_REQUEST['dept']){?>  checked <?php }?> >No
	  </td>
		<td width="5%" height="39" align="left" valign="middle" class="add_title">Crew code</td>
		<td width="0%" align="left" valign="middle" class="add_title">:</td>
	  <td width="32%" align="left" valign="middle"><input type="text" id="txtcrcode" name="txtcrcode" value="<?php echo h(\$_REQUEST['txtcrcode']);?>" ></td>
	</tr>
	

	<tr>
		<td height="40" colspan="9" align="center" valign="middle" class="table_th"><div id="submitDivId" style="display:block;"><input name="button" type="button" style="height:28px; width:100px; background-color:#FB7D00; border-color:#FB7D00; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callFrmSearchFun();" value="Search" />
		&nbsp;&nbsp;&nbsp;
		<input name="button" type="button" style="height:28px; width:100px; background-color:#A0A0A0; border-color:#A0A0A0; color:#000; font-weight:bold; cursor:pointer;" onClick="return callResetSearchFrm();" value="Reset" /></div><div id="lodingDivId" style="display:none;"><img src="images/ajax-loader.gif" /></div></td>
	</tr>
</table>
</form>
																	<table width="100%"  class="tabscr" >
																	<?php if($query1[0]["id"]!=""){ ?>
																		<tr>
																			<td align="right"></td>
																			<td align="right"><a href="javascript:;" onClick="return callFrmexportFun();" ><img src="img/excel.png" height="30px;" width="30px;"/></a></td>
																		</tr>
																	<?php	}?>
																	</table>

<table width="100%" border="1" class="tabscr">
  <tr>
    <th width="5%" scope="col">S.no</th>
    <th width="6%" scope="col">Code</th>
    <th width="18%" scope="col">Crew Name</th>
    <th width="20%" scope="col">Vessel Name</th>
    <th width="8%" scope="col">Rank</th>
    <th width="11%" scope="col">Sign-On<br>(From)</th>
    <th width="11%" scope="col">Sign-Off<br>(To)</th>
    <th width="11%" scope="col">Iniziated On</th>
	<th width="11%" scope="col">Reason</th>
    <th width="24%" scope="col">Progress</th>
    <th width="11%" scope="col">Remark</th>
    <th width="11%" scope="col">Status</th>
    
  </tr>
  <?php  			if($query1[0]['id']!=''){
					for($vkcount=0;$vkcount<count($query1);$vkcount++){   ?>
  <tr>
    <td><?php echo $vkcount+1; ?></td>
    <td><?php echo $query1[$vkcount]['cr_cd']; ?></td>
    <td><?php echo $query1[$vkcount]['fr_nme'].' ' .$query1[$vkcount]['ls_nme']; ?></td>
    <td><?php echo $query1[$vkcount]['vssl']; ?></td>
    <td><?php echo $query1[$vkcount]['rnk']; ?></td>
    <td><?php echo get_date($query1[$vkcount]['fr_dt']); ?></td>
    <td onDblClick="pop3('popDiv5',<?php echo $query1[$vkcount]['id'];?>)"><?php echo get_date(fn_vj($query1[$vkcount]['id'])); ?></td>
    <td><?php echo get_date($query1[$vkcount]['edit_on']); ?></td>
	<td><?php echo $reason_arr[$query1[$vkcount]['pur_app']]; ?></td>
    <td align="center"><?php if($query1[$vkcount]['avl']==1){  ?>
	
	<Button style="background-color:#FD0000" onClick="pop('popDiv',<?php echo $query1[$vkcount]['id'];?>,<?php echo showDate(get_date($query1[$vkcount]['fr_dt'])); ?>)">Start</Button><?php }
	else{ ?><Button style="background-color:#009900">Done</Button><?php } ?>
	</td>
	<td><select class="txtres" name="txtres" id="txtres" <?php if($query1[$vkcount]['rem']==2) {?> disabled="disabled" <?php } ?> >
										<option value="">Select Remark</option>
										<?php  
										 
											$selQry8="select * from ".REM."  where stat='A'  ";
											$query8=sqlsrv_query( $conn, $selQry8 );
										
									   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
										<option value="<?php echo attr($query1[$vkcount]['id'].":".$row8[0]); ?>" <?php if($row8[0]==$query1[$vkcount]['rem'] ){?> selected="selected" <?php }?>><?php echo $row8[1];?></option>
										<?php    } ?>
										</select></td>
	<td></td>
	
	
	
  </tr>
  <?php 
  }}else{
  ?>
  <tr>
    <td colspan="11" align="center">No Records</td>
  </tr>
</table>
<?php } ?>
	


			<form class="formadmin" id="formadmin" name="formadmin" method="post" >
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
			<table width="31%" align="center" border="0" style="margin-top:10%;" class="tableadd" >
				<tr height="20%">
					<td width="100%" colspan="2" align="center" style="color:black;"><?php echo $serr; ?></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Full name</td>
					<td width="65%"><input class="txtadd" id="txtfullname" name="txtfullname" type="text"   required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Email Id</td>
					<td width="65%"><input class="txtadd" id="txtemail" name="txtemail" type="text"   required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">User name</td>
					<td width="65%"><input class="txtadd" id="txtuname" name="txtuname" type="text"   required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Password</td>
					<td width="65%"><input class="txtadd" id="txtpass" name="txtpass" type="text"   required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Usertype</td>
					<td width="65%"><select class="txtadd" id="txtuserty" name="txtuserty"  >
					<option value="">Select Usertype</option>
					<option value="1">Techincal</option>
					<option value="2">Marine</option>
					<option value="3">Fleet</option>
					
					</select></td>
				</tr>
				<tr>
					<td colspan="2" align="left"><input type="button" class="addcladbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closeaddbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
				</tr>
			</table>
			</form>
		</div>
		
</body>	
</html>

<script type="text/javascript">
				//--------------------------------------------------------------------------------Page Refresh
		function callResetSearchFrm(){
			window.location="Feed_dash.php";
		}
				//--------------------------------------------------------------------------------Page Search
		function callFrmSearchFun(){
		
				
					$("#lodingDivId").show();
					$("#submitDivId").hide();
					document.frmstate.hdnFrmAddAction.value="SearchFrmListing";
					document.frmstate.submit();
				
		}
				function callFrmexportFun(){
			document.frmstate.hdnFrmAddAction.value="ExportExcel";
			document.frmstate.submit();
		}
		$(".addadmin").on('click',function(){
			$("#addadmin").show();
			$(".tableadd").show();
			
			$(".tabscr").hide();
			$("#addCrewBtn").hide();
			$(".input").val('');
		});

		function pop(div,value,dt1) {
			cId = value;
			frdt= dt1;
			document.getElementById(div).style.display = 'block';
		}
		function pop1(div,typ,value) {
			cId = value;
			Typ = typ;
			document.getElementById(div).style.display = 'block';
		}
		
		function pop2(div,typ,value) {
			cId = value;
			Typ = typ;
			document.getElementById(div).style.display = 'block';
		}
		function pop3(div,value) {
			cId = value;
			document.getElementById(div).style.display = 'block';
		}
		
		
		function hide(div) {
			document.getElementById(div).style.display = 'none';
			window.location="dashboard.php";
		}
		function someCall(a){
			A=document.getElementById(a).value;
			
			//alert(frdt);
		
		
		$.ajax({
				url : "userdash.php",
				data : { "cId":cId, "t": A },
				type : "POST",
				datatype: "json",
				success: function(data){
				alert(data);
				if(data!=1){
				
				window.location="Feed_dash.php";
				//window.location="usernamecreate.php?cId="+cId+"&country="+Country+"&name=";
				}else{
				
					alert('Something Went Wrong');
				}
					
				}
			});
		
		
		}	
		
		
		$('.txtres').change(function(){
				$.ajax({
					url: "ajax.php",
					type: "post",
					data: {option: $(this).find("option:selected").val()},
					success: function(data){
	
						//adds the echoed response to our container
						alert(data);
					}
				});
			});	

		
		$(".closeaddbutton").on('click',function(){
			$("#addadmin").hide();
			$(".tableadd").hide();
			$(".tabscr").show();
			$("#addCrewBtn").show();
		});	
		


</script>