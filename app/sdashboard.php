<?php
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
$admin_id=$_SESSION["SESS_ADM_ID"];
error_reporting(E_ERROR | E_PARSE);
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADM_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$name = $_SESSION["uname"];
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
function enc($eval){

	//$converter = new Encryption;
	//$encoded = $converter->encode($eval);
	
	
	$encoded = my_simple_crypt( $eval, 'e' );
	return $encoded;

}


function fn_vs($val){
$conn=estDBConnForcontinentalwhoswho();

$reason_arr = array(1=>'Sign off',2=>'Special Request',3=>'Followed by a training - to verify the effect of training',4=>'Completion of Probation period',5=>'As required by the office for purpose other than (A-D)',6=>'Mid-term');


$selQry111="select pur_app as dt from ".APPRAISAL." where p_id='".$val."' ";
$query111=showDBData( $conn, $selQry111 );

return $dt_val=$reason_arr[$query111[0]['dt']];


}


function fn_vj($val){
$conn=estDBConnForcontinentalwhoswho();

$selQry111="select CONVERT(date,app_to_dt) as dt from ".APPRAISAL." where p_id='".$val."' ";
$query111=showDBData( $conn, $selQry111 );

return $dt_val=$query111[0]['dt'];


}

//echo $_SESSION["uid"];
if($_SESSION["uid"]==5){

 $selQry1="select distinct a.*,c.id y_id from ".BASICDETAIL." a  join  ".USERASSIGN." b on a.id=b.p_id  left join ".RESULT." c on a.c_id=c.p_id and c.add_by='".$_SESSION["uname"]."' where a.stat='A' and a.c_id='".$_SESSION["rank"]."' order by a.fr_dt desc ";
$query1=showDBData( $conn, $selQry1 );

}else{

   $selQry1="select distinct a.*,c.id y_id from ".BASICDETAIL." a  join  ".USERASSIGN." b on a.id=b.p_id  left join ".RESULT." c on a.id=c.p_id and c.add_by='".$_SESSION["uname"]."' where a.stat='A' and b.u_id='".$_SESSION["SESS_ADM_ID"]."' order by a.fr_dt desc ";
$query1=showDBData( $conn, $selQry1 );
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
<script type="text/javascript" src="js/jquery.min.js"></script>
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
</style>
</head>

<body>
	<div id="popDiv3" class="ontop">
		<?php  $selQry4="select * from ".LOGINDETAILS." where usertype=(select usertype from appraisal.dbo.login_detail where id='".$_SESSION["SESS_ADM_ID"]."' )  and stat='A' ";
				$query4=showDBData( $conn, $selQry4 ); 
				?>
				<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" class="idval1" value="<?php echo attr($_SESSION["SESS_ADM_ID"]); ?>" />
				<input type="hidden" name="hdnFrmAddAction2" id="hdnFrmAddAction2" class="idval1" value="<?php echo attr($query4[0]["usertype"]); ?>" />
				
				<table border="1" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="50%">
							Select  Superintendent :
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
							<a href="#" onClick="someCall1('selufs','hdnFrmAddAction2')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv3')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			<div id="editadmin" class="ontop" >
		<table width="31%" align="center" border="0" style="margin-top:10%;" >
			<tr height="20%">
				<td width="100%" colspan="2" align="center" style="color:black;"><strong><?php echo "Edit Admin credentials"; ?></strong></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">Full name</td>
				<td width="65%"><input class="txtadd" id="txteditfullname" name="txteditfullname" type="text"   required /></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">User name</td>
				<td width="65%"><input class="txtadd" id="txtedituname" name="txtedituname" type="text"   readonly /></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">Password</td>
				<td width="65%"><input class="txtadd" id="txteditpass" name="txteditpass" type="text"   required /></td>
			</tr>
			<tr>
				<td colspan="2" align="center"><a href="#" onClick="get_adminresult('txteditfullname','txtedituname','txteditpass','editadmin')"><button>OK</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onClick="hide('editadmin')"><button>CLOSE</button></a></td>
			</tr>
		</table>
	</div>

<table width="100%" border="0">
	<tr >
		<td width="20%" ></td>
		<td width="60%" align="center" class="logotitle"><h1> Seafarer's Dashboard</h1></td>
		<td width="20%" align="right" > <a href="#" onClick="pop2('editadmin',<?php echo $admin_id;  ?>)"><?php echo "Welcome  ".$_SESSION["uname"];?></a> | <a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:#000000;"><em>Logout</em></a></td>
	</tr>
</table>
<div class="btn-block1" >
          
		  <a href="../feedback/Feedback_das.php"><input type="button" value="Feedback" style="height:28px; width:100px; background-color:#FFA500; border-color:#003500; color:#FFFFFF; font-weight:bold; cursor:pointer;align:right;"   /></a>
        </div>

<table width="100%" border="1">
  <tr>
    <th width="3%" scope="col">S.no</th>
    <th width="4%" scope="col">Code</th>
    <th width="15%" scope="col">Crew Name</th>
    <th width="15%" scope="col">Vessel Name</th>
    <th width="9%" scope="col">Rank</th>
    <th width="9%" scope="col">Sign-On <br>(From)</th>
    <th width="9%" scope="col">Sign-Off <br>(To)</th>
	<th width="13%" scope="col">Reason</th>
    <th width="20%" scope="col">Status</th>
  </tr>
  <?php  if($query1[0]['cr_cd']!=''){ 
					for($vkcount=0;$vkcount<count($query1);$vkcount++){   ?>
  <tr>
    <td><?php echo $vkcount+1; ?></td>
    <td><?php echo $query1[$vkcount]['cr_cd']; ?></td>
    <td><?php echo $query1[$vkcount]['fr_nme'].' ' .$query1[$vkcount]['ls_nme']; ?></td>
    <td><?php echo $query1[$vkcount]['vssl']; ?></td>
    <td><?php echo $query1[$vkcount]['rnk']; ?></td>
    <td><?php echo get_date($query1[$vkcount]['fr_dt']); ?></td>
    <td><?php echo get_date(fn_vj($query1[$vkcount]['id'])); ?></td>
	<td><?php echo fn_vs($query1[$vkcount]['id']); ?></td>
    <td align="center"><?php if($query1[$vkcount]['y_id']==''){ if($query1[$vkcount]['rnk']=='Master') { ?>
		<Button onClick="fn_pend_ms('<?php echo enc($query1[$vkcount]['id']);?>')" style="background-color:#0A33F5">Pending</Button> | <Button onClick="pop1('popDiv3',<?php echo $query1[$vkcount]['id'];?>)" style="background-color:#FF8C00">Nominate</Button>
	<?php } else {
	?><Button onClick="fn_pend('<?php echo enc($query1[$vkcount]['id']);?>')" style="background-color:#0A33F5">Pending</Button> | <Button onClick="pop1('popDiv3',<?php echo $query1[$vkcount]['id'];?>)" style="background-color:#FF8C00">Nominate</Button><?php 
	}}else{ 
	if($query1[$vkcount]['rnk']=='Master') {
	?><Button onClick="fn_done_ms('<?php echo enc($query1[$vkcount]['id']);?>')" style="background-color:#009900">Done</Button><?php } else { ?>
	<Button  onClick="fn_done('<?php echo enc($query1[$vkcount]['id']);?>')"style="background-color:#009900">Done</Button><?php } } ?>
	
	</td>
  </tr>
  <?php 
  }}else{ ?>
	<tr>
		<td colspan="8" align="center">No Records</td>
	</tr>
  <?php }
  ?>
</table>


</body>
</html>
<script  language="javascript" type="text/javascript" >

		function pop(div,value) {
			cId = value;
			document.getElementById(div).style.display = 'block';
		}
		function hide(div) {
			document.getElementById(div).style.display = 'none';
		}
		function someCall1(ee,ff){
			//alert(cId);
			M=document.getElementById(ee).value;
			F=document.getElementById(ff).value;
			//alert(F);
			//alert(M);
			$.ajax({
				url : "nominate.php",
				data : { "cId":cId, "typ": F,"u_id":M },
				type : "POST",
				datatype: "json",
				success: function(data){
				alert(data);
				if(data!=1){
				
				window.location="sdashboard.php";
				//window.location="usernamecreate.php?cId="+cId+"&country="+Country+"&name=";
				}else{
				
					alert('Something Went Wrong');
				}
					
				}
			});
		}	
		function fn_status(val){
			var tid=val;
					$.ajax({
					url : "ajstatus.php",
					data : { "tid":tid},
					type : "POST",
					datatype: "json",
						success: function(data){
							alert(data);
						}
				});
		//alert(val);
		}
		function pop1(div,value) {
			cId = value;
			
			document.getElementById(div).style.display = 'block';
		}
		function get_adminresult(fname,uname,pwd,div){
			fname=document.getElementById(fname).value;
			lname=document.getElementById(uname).value;
			rnk=document.getElementById(pwd).value;
			//alert(cId);
			$.ajax({
				url : "editadminuser.php",
				data : { "cId":cId, "fname": fname,  "lname": lname, "rnk": rnk},
				type : "POST",
				datatype: "json",
				success: function(data){
			
					//alert(data);
					window.location="logout.php";
				}
			});
		}
		function pop2(div,value) {
			cId = value;
			document.getElementById(div).style.display = 'block';
			
			$.ajax({
				url : "editadmindetails.php",
				data : { "cId":cId},
				type : "POST",
				datatype: "json",
				success: function(data){
					//alert(data);
					var returnedData = JSON.parse(data);
					//alert(returnedData.fname);
					$("#txteditfullname").val(returnedData.fname);
					$("#txtedituname").val(returnedData.uname);
					$("#txteditpass").val(returnedData.pwd);
					
					
					
				}
			});
	
	
		}
		
		function fn_pend(val){
		
		window.location="app.php?id="+val;
		}
		function fn_pend_ms(val){
		
		window.location="app_ms.php?id="+val;
		}
		function fn_done(val){
		
		window.location="app_view.php?id="+val;
		}
		function fn_done_ms(val){
		
		window.location="app_ms_view.php?id="+val;
		}

</script>