<?php
error_reporting(0);
error_reporting(E_ERROR | E_PARSE);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$access_arr=array(1,3,579);
$new_array=array(100,409);
$master_arr=array(45,50,61,100,116,70,133,134,150,214,409);
$ms_ar=array(100,409);
$tr_arr=array(12,16,42,24,17);
$add_arr=array(112,70,4);
$rtr_arr=array(3,50,143,141,180,203,442,627,683,414);
$cmt_rn_arr=array(3,4,5,6,8,10,11,26,33,54,12,64,63,13,
14,
15,19,
20,22,25,34,36,37,38,39,47,55,56,62,29,32,30,44,46,1,23,9,40,18,21,28,27,42,65,16
);
$dns_arr=array(54);
$train_arr = array(63,64,66,24,12);


if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$admin_id=$_SESSION["SESS_ADMIN_ID"];
function viewqusfn($id){
	$conn=estDBConnForcontinentalwhoswho();
	  $selqry565="select b.test_id from ".WRANSCUM." as b where b.c_id='".$id."' and b.test_id not in (8,9) ";
	 $query565=showDBData( $conn, $selqry565 );
		if($query565[0]['test_id']!='')
		{
			return "1";
		}else{
			return "0";
		}
}
function ontrfn($id){
	$conn=estDBConnForcontinentalwhoswho();
	  $selqry565="select b.test_id from ".WRANSCUM." as b where b.c_id='".$id."' and b.test_id =9 ";
	 $query565=showDBData( $conn, $selqry565 );
		if($query565[0]['test_id']!='')
		{
			return "1";
		}else{
			return "0";
		}
}

$sql ="select distinct usertype from ".ADMIN." where c_id='".$admin_id."' ";
$query=showDBData($conn,$sql);
$date = date('Y-m-d H:i:s');
if($query[0]['usertype']=='user' ){
	header("Location:index.php");
}elseif($query[0]['usertype']=='data'){ $uname=$_SESSION["name"];
 ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
    
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
  <link rel="stylesheet" href="js/js/jquery-ui.css">
  
  <script src="js/js/jquery-3.6.0.js"></script>
  <script src="js/js/jquery-ui.js"></script>
<title>Competency</title>
<style>
.himage{
	margin-top:5px;
}
.vtable{
	background-color:#e2dcdc;
}
.input{
	width:100%
}
.logout{
}
#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
}
.gridcolor:nth-child(even) {
    background-color: #FFFFFF;
	
}
.headcol{ 
	font-weight:bold;
	font-family:Verdana, Geneva, sans-serif;
	font-size:16px;
}
.gridcolor{
	font-size:12px;
	font-family:Verdana, Geneva, sans-serif;
	font-weight:lighter;
	text-align:left;
	height:28px;
	overflow:auto;

}
.histr{ 
	font-weight:bold;
	font-family:Verdana, Geneva, sans-serif;
	font-size:16px;
}
.histr1{
	font-size:14px;
	font-family:Verdana, Geneva, sans-serif;
	font-weight:lighter;
	text-align:left;
	height:28px;	
	overflow:auto;

}

.histr1:hover{
	background-color:#8DC5F2;
}
.histr1 td{
	text-align:left;
	height:20px;

}
.histr1:nth-child(even) {
    background-color: #FFFFFF;
	
}

.histr td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}

.gridcolor tr:hover{
	background-color:#8DC5F2;
}
.gridcolor td{
	text-align:left;
	height:20px;

}
.headcol td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}
#addItems{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmAdd"]!="addcompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:20px;
	}
#addadmin{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmadAdd"]!="addadmincompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:20px;
	}
<?php if($_REQUEST["hdnFrmAdd"]=="addcompleted" && $serr=="" ){ ?>
.vtable{
}
<?php } elseif($_REQUEST["hdnFrmAddAction"]!="SearchFrmListing" and  $_REQUEST["name"]=="" ){ ?>
.vtable{
	display:none;
} .tabscr{
	display:none;
}

<?php }  ?>
.logotitle{
	border-left: thin solid #B3AFAF;
	
}
.addcrew hover{
	background-color:#8DC5F2;
	
}
.cimg{
}
.addcrew{
	margin-bottom:2px;
}
.txtadd{
	width:100%;
	height:auto;
}
.divtest {
	cursor:pointer;
}
.tab{
	margin-left:9.5%;
	margin-right:9.5%;
}
.tabscr{
	margin-left:9.5%;
	margin-right:9.5%;
	margin-top:1%;
	width:81%;
	height:75vh;
	overflow-y:auto;
	overflow-x:auto;
}
body{
		  /* Location of the image */
  background-image: url(images/cbback.jpg);
  
  /* Background image is centered vertically and horizontally at all times */
  background-position: center center;
  
  /* Background image doesn't tile */
  background-repeat: no-repeat;
  
  /* Background image is fixed in the viewport so that it doesn't move when 
	 the content's height is greater than the image's height */
  background-attachment: fixed;
  
  /* This is what makes the background image rescale based
	 on the container's size */
  background-size: cover;
  
  /* Set a background color that will be displayed
	 while the background image is loading */
  background-color: #464646;	
 }
.tabfix scroll{
	width:80.1%;
	position:fixed;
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
.hisdetail1{
	background-color:#B3AFAF;
}
.hisdetail{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;	
	height:70vh;
	overflow-y:auto;
	overflow-x:auto;
}
.ontop {
				z-index: 999;
				width: 100%;
				height: 100%;
				top: 0;
				left: 0;
				display: none;
				position: absolute;				
				background-color: #cccccc;
				color: #aaaaaa;
				opacity: .4;
				filter: alpha(opacity = 50);
			}
			#popup {
				width: 300px;
				height: 200px;
				position: absolute;
				color: #000000;
				background-color: #ffffff;
				/* To align popup window at the center of screen*/
				top: 50%;
				left: 50%;
				margin-top: -100px;
				margin-left: -150px;
			}
</style>
</head>
<body >
<header>
	    <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post" action="divadmin.php">
  <?php echo csrf_field(); ?>
   	    <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
        <table  class="tab "width="73%"  align="center" border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
        <tr>
        <td width="4%" align="right" >&nbsp;</td>                        
        <td width="41%" class="logotitle"></td>        
        <td width="3%" height="26" align="left" ></td>
        <td width="3%" height="26" align="left" ></td>
        <td width="3%" align="right" class="logotitle"><img src="images/canstock23090219.jpg"  height="22" /></td>
        <td width="12%" align="right" class="logotitle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' ){ ?><input type="button" class="userlog"  value="Login Detail"/><?php } ?></td>
        <td width="25%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
        <td width="9%" align="right" style="padding-right:10px;" class="logotitle"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
        </tr>
        </table>
        </form>
</header>
<div id="addCrewBtn" style="height:25px;padding-top:2px;padding-right:7.5%;" align="right">
  <a href="wquestion.php" style="text-decoration:none"> <input type="button" class="wqus" value="Written Question" /></a>
  <a href="oquestion.php" style="text-decoration:none"><input type="button" class="oqus" value="Oral Question"/></a>
</div>
<footer>
	<div id="footer" align="center" style="margin-top:2%">� 2015 Synergy Group. All rights reserved. </div>
</footer>

</body>
</html><?php }



else{

if($_REQUEST["er"]==4){
echo "<script type='text/javascript'>alert('more than three attempts not allowed');</script>"; 
}
$wConditon="";
if($_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$date = date('Y-m-d H:i:s');
	$cfname=$_REQUEST["txtfname"];
	$clname=$_REQUEST["txtlname"];
	$rank=$_REQUEST["txtrank"];
	$cdc=$_REQUEST["txtcdc"];
	$serr="";
		$selQry1="SELECT c_id, cdc_no FROM ".CREWVIEW." where cdc_no =? /* Param: $cdc */ UNION SELECT c_id,  cdc_no FROM ".CREWDATA." where cdc_no =? /* Param: $cdc */ ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['c_id']!="") {
			 $serr="The CDC number is already given !!!!!!";
			
		}else{
			$insqry="insert into ".CREWDATA." (crew_name,lastname,Rank,cdc_no,usertype,add_by,add_on,stat) values (?,?,?,?,?,?,?,?) ";
			$var = array($cfname,$clname, $rank, strtoupper($cdc),'user',$_SESSION["name"],$date,'A');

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
			$sname=$_REQUEST["txtfname"]." ".$_REQUEST["txtlname"];
			if($sname!=""){
				$wConditon.=" and ( t1.crew_id like '%".$sname."%'";
			}
			if($sname!=""){
				$wConditon.=" or (t1.crew_name+ ' ' +LTRIM(t1.lastname) LIKE '%".$sname."%')";
			}
			if($sname!=""){
				$wConditon.=" or (t1.crew_name+ ' ' +LTRIM(t11.Rank) LIKE '%".$sname."%')";
			}
			if($sname!=""){
				$wConditon.=" or t1.lastname like '%".$sname."%'";
			}
			if($sname!=""){
				$wConditon.=" or t1.vessel like '%".$sname."%'";
			}
			if($sname!=""){
				$wConditon.=" or t1.cdc_no like '%".$sname."%'";
			}
			if($sname!=""){
				$wConditon.=" or t11.Rank like '%".$sname."%' ) ";
			}
				  $selQry="SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.lastname,a.rnk FROM
	 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname,t1.Rank as rnk from ".CREWVIEW." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
	 ) a
	union
	SELECT b.c_id,b.crew_id,b.crew_name,b.vessel,b.DOJ,b.rank,b.cdc_no,b.id,b.lastname,b.rnk FROM
	 (select top 5000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname,t1.Rank as rnk from ".CREWDATA." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' and t1.stat='A' $wConditon  order by t1.c_id asc
	 ) b";
	$query=showDBData( $conn, $selQry );

		}
}elseif($_REQUEST["hdnFrmadAdd"]=="addadmincompleted"){
	$date = date('Y-m-d H:i:s');
	$fullname=$_REQUEST["txtfullname"];
	$cfname=$_REQUEST["txtuname"];
	$clname=$_REQUEST["txtpass"];
	$utype=$_REQUEST["txtuserty"];
	$umail = $_REQUEST["txtmail"];
		$selQry1="select c_id from ".ADMIN." where username =? /* Param: $cfname */   ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['c_id']!="") {
			$serr="The username is already taken !!!!!!";
			
		}else{
			$insqry="insert into ".ADMIN." (fullname,username,password,usertype,stat,add_by,add_on,mail) values (?,?,?,?,?,?,?,?) ";
			$var = array($fullname,$cfname,$clname,$utype,'A',$_SESSION["name"],$date,$umail);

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
			
			
			echo "<script type='text/javascript'>alert('Admin added successfully');</script>"; ?><style>
			#addadmin {
				display:none;				
			}
			
			</style>
			<?php
			
		}
}

$uname=$_SESSION["name"];
if($_REQUEST["name"]!="" ){
	$sname=$_REQUEST["name"];
	if($_REQUEST["name"]!=""){
		$wConditon.=" and ( t1.crew_id like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or (t1.c_id LIKE '%".$_REQUEST["name"]."%') ";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or (t1.crew_name+ ' ' +LTRIM(t1.lastname) LIKE '%".$_REQUEST["name"]."%') ";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or (t1.crew_name+ ' ' +LTRIM(t11.Rank) LIKE '%".$_REQUEST["name"]."%')";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.lastname like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.vessel like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.cdc_no like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t11.Rank like '%".$_REQUEST["name"]."%' ) ";
	}
	   $selQry="SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.lastname,a.rnk FROM
	 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname,t1.Rank as rnk from ".CREWVIEW." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
	 ) a
	union
	SELECT b.c_id,b.crew_id,b.crew_name,b.vessel,b.DOJ,b.rank,b.cdc_no,b.id,b.lastname,b.rnk FROM
	 (select top 5000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname,t1.Rank as rnk from ".CREWDATA." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' and t1.stat='A' $wConditon  order by t1.c_id asc
	 ) b";
	$query=showDBData( $conn, $selQry );
}else{
	$_REQUEST["name"];  if($_REQUEST["name"]!=""){ 
	$sname=$_REQUEST["name"];
	echo "<script type='text/javascript'>alert('Please enter atleast four letter');</script>";
	?><style>.vtable{
	display:none;
}
	</style><?php
 }} 
 
if(in_array($_SESSION["SESS_ADMIN_ID"],$master_arr) || in_array($_SESSION["SESS_ADMIN_ID"],$access_arr) || in_array($_SESSION["SESS_ADMIN_ID"],$add_arr) ){
 
$selQry2="select id,rank from ".RANKMASTER." where stat='A' ";
$query2=showDBData( $conn, $selQry2 );


}else {

$selQry2="select id,rank from ".RANKMASTER." where stat='A' and id not in (12,16,24,42) ";
$query2=showDBData( $conn, $selQry2 );

}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
	
	<link rel="icon" type="image/ico" href="images/favicon.ico">

  <meta name="viewport" content="width=device-width, initial-scale=1">
 
  <link rel="stylesheet" href="js/js/jquery-ui.css">
  
  <script src="js/js/jquery-3.6.0.js"></script>
  <script src="js/js/jquery-ui.js"></script>
	<title>Competency</title>
<style>
.himage{
	margin-top:5px;
}
.vtable{
	background-color:#e2dcdc;
}
.input{
	width:100%
}
.logout{
}
		.footer {
		  position: absolute;
		  right: 0;
		  bottom: 0;
		  left: 0;
		  padding: 0.5rem;
		  background-color: #efefef;
		  text-align: center;
		}
.gridcolor:nth-child(even) {
    background-color: #FFFFFF;
	
}
.headcol{ 
	font-weight:bold;
	font-family:Verdana, Geneva, sans-serif;
	font-size:16px;
}
.gridcolor{
	font-size:12px;
	font-family:Verdana, Geneva, sans-serif;
	font-weight:lighter;
	text-align:left;
	height:28px;
	overflow:auto;

}
.histr{ 
	font-weight:bold;
	font-family:Verdana, Geneva, sans-serif;
	font-size:16px;
}
.histr1{
	font-size:14px;
	font-family:Verdana, Geneva, sans-serif;
	font-weight:lighter;
	text-align:left;
	height:28px;	
	overflow:auto;

}

.histr1:hover{
	background-color:#8DC5F2;
}
.histr1 td{
	text-align:left;
	height:20px;

}
.histr1:nth-child(even) {
    background-color: #FFFFFF;
	
}

.histr td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}

.gridcolor tr:hover{
	background-color:#8DC5F2;
}
.gridcolor td{
	text-align:left;
	height:20px;

}
.headcol td{
	text-align:left;
	vertical-align:middle;
	height:39px;

}
#addItems{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmAdd"]!="addcompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:20px;
	}
#addadmin{
	width:100%;
	height:70vh;
<?php if($_REQUEST["hdnFrmadAdd"]!="addadmincompleted"){ ?>
	display:none;
	<?php } ?>
	margin-top:20px;
	}
<?php if($_REQUEST["hdnFrmAdd"]=="addcompleted" && $serr=="" ){ ?>
.vtable{
}
<?php } elseif($_REQUEST["hdnFrmAddAction"]!="SearchFrmListing" and  $_REQUEST["name"]=="" ){ ?>
.vtable{
	display:none;
} .tabscr{
	display:none;
}

<?php }  ?>
.logotitle{
	border-left: thin solid #B3AFAF;
	
}
.addcrew hover{
	background-color:#8DC5F2;
	
}
.cimg{
}
.addcrew{
	margin-bottom:2px;
}
.txtadd{
	width:100%;
	height:auto;
}
.divtest {
	cursor:pointer;
}
.tab{
	margin-left:15.5%;
	margin-right:9.5%;
}
.tabscr{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
	margin-top:1%;
	height:75vh;
	overflow-y:auto;
	overflow-x:auto;
}
body{
		  /* Location of the image */
  background-image: url(images/cbback.jpg);
  
  /* Background image is centered vertically and horizontally at all times */
  /*background-position: center center;
  
  /* Background image doesn't tile */
  background-repeat: no-repeat;
  
  /* Background image is fixed in the viewport so that it doesn't move when 
	 the content's height is greater than the image's height */
  background-attachment: fixed;
  
  /* This is what makes the background image rescale based
	 on the container's size */
  background-size: cover;
  
  /* Set a background color that will be displayed
	 while the background image is loading */
  background-color: #464646;	
 }
.tabfix scroll{
	width:80.1%;
	position:fixed;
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
.hisdetail1{
	background-color:#B3AFAF;
}
.hisdetail{
	margin-left:9.5%;
	margin-right:9.5%;
	width:80%;	
	height:70vh;
	overflow-y:auto;
	overflow-x:auto;
}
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
			#popup {
				width: 35%;
				height: 25%;
				position: absolute;
				color: #000000;
				background-color: #003399;
				/* To align popup window at the center of screen*/
				top: 50%;
				left: 40%;
				margin-top: -100px;
				margin-left: -150px;
			}
			.txtres{
				width:100%;
			
			}



</style>


</head>
<body >
<div style="width:100%;">
	<div id="editItems" class="ontop">
			<table width="31%" align="center" border="0" style="margin-top:10%;" >
				<tr height="20%">
					<td width="100%" colspan="2" align="center" style="color:black;"><?php echo $serr; ?></td>
				</tr>
				<tr height="20%">
	
					<td width="35%" style="color:black;font-weight:bold">Crew First Name</td>
					<td width="65%"><input class="txtadd" id="txtfnameedit" name="txtfnameedit" type="text" value="<?php echo attr($cfname); ?>"  required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Crew Last Name</td>
					<td width="65%"><input class="txtadd" id="txtlnameedit" name="txtlnameedit" type="text" value="<?php echo attr($clname); ?>"  required /></td>
				</tr>
				<tr>
					<td style="color:black;font-weight:bold">Rank</td>
					<td><select class="txtadd" name="txtrankedit" id="txtrankedit" >
																	<option value="">Select Rank</option><?php
																	for($ijcount=0;$ijcount<count($query2);$ijcount++) {?>
																			<option value="<?php echo attr($query2[$ijcount]['id']); ?>"  <?php if($query2[$ijcount]['id']== $_REQUEST["txtrank"]){?> selected="selected" <?php }?>><?php echo $query2[$ijcount]['rank'];?></option><?php
																		}?>
														</select></td>
				</tr>
				<tr>
					<td style="color:black;font-weight:bold">CDC No</td>
					<td><input class="txtadd" id="txtcdcedit" type="text" name="txtcdcedit" value="<?php echo attr($cdc); ?>" required /></td>
				</tr>
				<tr>
					<td colspan="2" align="left"><a href="#" onClick="get_result('txtfnameedit','txtlnameedit','txtrankedit','txtcdcedit','editItems')"><button>OK</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onClick="hide('editItems')"><button>CLOSE</button></a></td>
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
	
	<div id="popDiv" class="ontop">
				<table border="0" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="35%">
							Select your country :
						</td>
						<td>
							<select id="selcountry" name="selcountry">
								<option value="1">India</option>
								<option value="2">Philippines</option>
								<option value="1">Myanmar</option>
							</select>
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="35%">
							Enter CES Mark :
						</td>
						<td> 
							<input type="number" name="tnumber" id="tnumber" >
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="35%">
							Select Rank :
						</td>
						<td> 
							<select id="selrankces" name="selrankces" >
																<option value="">Select Rank</option><?php
																	for($ijcount=0;$ijcount<count($query2);$ijcount++) {?>
																		<option value="<?php echo attr($query2[$ijcount]['id']); ?>"  <?php if($query2[$ijcount]['id']== $_REQUEST["txtrank"]){?> selected="selected" <?php }?>><?php echo $query2[$ijcount]['rank'];?></option><?php
																	}?>
							</select>
						</td>
					</tr>
					
					<tr>
						<td>
							<a href="#" onClick="someCall('selcountry','tnumber','selrankces')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			
		<div id="popDiv22" class="ontop">
				<table border="0" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="35%">
							Select your country :
						</td>
						<td>
							<select id="selcountry" name="selcountry">
								<option value="1">India</option>
								<option value="2">Philippines</option>
								<option value="1">Myanmar</option>
							</select>
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="35%">
							Select Test Type :
						</td>
						<td>
							<select id="seltype" name="seltype">
								<option value="8" selected="selected">CES</option>
								<option value="9">Online Test</option>
							</select>
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="35%">
							Enter Mark :
						</td>
						<td> 
							<input type="number" name="ttnumber" id="ttnumber" >
						</td>
					</tr>
					
					
					<tr>
						<td>
							<a href="#" onClick="someCall22('selcountry','ttnumber','seltype')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv22')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>	
			
			
			
	<div id="popDiv1" class="ontop">
				<table border="0" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="35%">
							Select your country :
						</td>
						<td>
							<select id="selcountry1" name="selcountry1">
								<option value="1">India</option>
								<option value="2">Philippines</option>
								<option value="1">Myanmar</option>
							</select>
						</td>
					</tr>
					<tr>
						<td style="color:#FF0000" width="35%">
							Select Shiptype :
						</td>
						<td>
							<select id="selcountry" name="selcountry">
								<option value="1">ALL</option>
								<option value="2">BULK CARRIER</option>
								<option value="3">CONTAINER CARRIER</option>
								<option value="4">OIL/CHEM TANKER</option>
								<option value="5">LPG CARRIER</option>
								
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall1('selcountry1')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv1')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			
	<div id="popDiv2" class="ontop">
				<table border="0" id="popup" align="center" >
					<tr>
						<td style="color:#FF0000" width="35%">
							Select your country :
						</td>
						<td>
							<select id="selcountry12" name="selcountry12">
								<option value="1">India</option>
								<option value="2">Philippines</option>
								<option value="1">Myanmar</option>
							</select>
						</td>
					</tr>
					<?php  ?>
					<tr>
						<td style="color:#FF0000" width="35%">
							Select Promotion Rank :
						</td>
						<td>
							<select id="selrank12" name="selrank12">
								<option value="">Select Rank</option><?php
																	for($ijcount=0;$ijcount<count($query2);$ijcount++) {?>
																		<option value="<?php echo attr($query2[$ijcount]['id']); ?>"  <?php if($query2[$ijcount]['id']== $_REQUEST["txtrank"]){?> selected="selected" <?php }?>><?php echo $query2[$ijcount]['rank'];?></option><?php
																	}?>
							</select>
						</td>
					</tr>
					<?php  ?>
					<tr>
						<td style="color:#FF0000" width="35%">
							Select Shiptype :
						</td>
						<td>
							<select id="selcountry" name="selcountry">
								<option value="1">ALL</option>
								<option value="2">BULK CARRIER</option>
								<option value="3">CONTAINER CARRIER</option>
								<option value="4">OIL/CHEM TANKER</option>
								<option value="5">LPG CARRIER</option>
								
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<a href="#" onClick="someCall2('selcountry12','selrank12')"><button>OK</button></a>
						</td>
						<td>
							<a href="#" onClick="hide('popDiv2')"><button>CLOSE</button></a>
						</td>
					</tr>
				</table>
			</div>
			
			
			
	<header>
			<form name="frmProductSearch" id="frmProductSearch" class="form login" method="post" action="divadmin.php">
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
			<table  class="tab "width="75%" align="center"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
				<tr>
				<td width="9%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
				<td width="35%" class="logotitle"><input type="text"  name="name" class="input" id="inputsearch" placeholder="Enter Crew Detail minimum four letters" value="<?php echo attr($sname); ?>" ></td>        
				<td width="3%" height="26" align="left" ><input type="button" class="sbutton" value="Search" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callsearch;"/></td>
				<td width="3%" height="26" align="left" ><input type="button" class="cbutton" value="Clear" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callclear;"/></td>
				<td width="2%" align="right" class="logotitle"><img src="images/canstock23090219.jpg"  height="22" /></td>
				<td width="12%" align="right" class="logotitle"><?php if($_SESSION['user']=='master'  && in_array($_SESSION["SESS_ADMIN_ID"],$access_arr)){ ?><input type="button" class="userlog"  value="Login Detail"/><?php } ?></td>
				<td width="25%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
				<td width="9%" align="right" style="padding-right:10px;" class="logotitle"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
				</tr>
			</table>
			</form>
	</header>
	<div id="addCrewBtn" style="height:25px;padding-top:2px;padding-right:7.5%;" align="right">
	  <?php if($_SESSION['user']=='master'  && in_array($_SESSION["SESS_ADMIN_ID"],$access_arr)){ ?>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	<a href="iss_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Manning Issue Planner"/></a>
	<a href="us_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="US VISA"/></a>
	<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	 <a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
	<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <a href="datapage.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Menu"/></a>
	  <a href="annv_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Annivesary Planner"/></a>
	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
	<a href="debrief_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="DEBRIEF"/></a> 
	  <a href="kpicrew.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Crew Record"/></a>
	  <a href="appadd.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Appraisal Trainings"/></a>
	  <a href="././././././feedback/FeedbackDashboard.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Feedback"/></a>
	  <a href="././././././feedback/FeedbackDashboardobl.php"  style="text-decoration:none"> <input type="button" class="wqus" value="OBL Feedback"/></a>
	  <a href="https://competency.synergymarinegroup.com/app/"  style="text-decoration:none"> <input type="button" class="wqus" value="E-appraisal"/></a>
	  <a href="manuals.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Navios Manuals"/></a>


	  <input type="button" class="mercrew" value="Merge Crew"/>
	  <input type="button" class="uptcrew" value="Update Crew From Server"/>
	  <input type="button" class="addadmin" value="+Add New Admin"/>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	  <a href="data.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Tr. Entrance"/></a>
	   <?php }else if($_SESSION['user']=='master' && in_array($_SESSION["SESS_ADMIN_ID"],$master_arr)){ ?>
	  <a href="appadd.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Appraisal Trainings"/></a>
	  
	<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
 <a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  
	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
	<a href="us_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="US VISA"/></a>
	  <a href="datapage.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Menu"/></a>
	  <a href="kpicrew.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Crew Record"/></a>
	  <a href="././././././feedback/FeedbackDashboard.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Feedback"/></a>
	  <a href="././././././feedback/FeedbackDashboardobl.php"  style="text-decoration:none"> <input type="button" class="wqus" value="OBL Feedback"/></a>
	  <a href="https://competency.synergymarinegroup.com/app/"  style="text-decoration:none"> <input type="button" class="wqus" value="E-appraisal"/></a>

	  <input type="button" class="addadmin" value="+Add New Admin"/>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	   <?php }else if($_SESSION['user']=='master'  && in_array($_SESSION["SESS_ADMIN_ID"],$ms_ar)){ ?>
	 
	  	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
		<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
 <a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	  <a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <a href="kpicrew.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Crew Record"/></a>
	  <a href="././././././feedback/FeedbackDashboard.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Feedback"/></a>
	  <a href="././././././feedback/FeedbackDashboardobl.php"  style="text-decoration:none"> <input type="button" class="wqus" value="OBL Feedback"/></a>
	  <a href="manuals.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Navios Manuals"/></a>
	  
	  <input type="button" class="addadmin" value="+Add New Admin"/>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	 
	  
	   <?php }else if($_SESSION['user']=='master' ){ ?>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
		 <a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
<a href="iss_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Manning Issue Planner"/></a>
<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
<a href="us_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="US VISA"/></a>

	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <a href="kpicrew.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Crew Record"/></a>
	  <a href="././././././feedback/FeedbackDashboard.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Feedback"/></a>
	  <a href="././././././feedback/FeedbackDashboardobl.php"  style="text-decoration:none"> <input type="button" class="wqus" value="OBL Feedback"/></a>
	  <a href="manuals.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Navios Manuals"/></a>
	 
	  	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
	 <a href="http://competency.synergymarinegroup.com/app/"  style="text-decoration:none"> <input type="button" class="wqus" value="E-appraisal"/></a>
	  <input type="button" class="addadmin" value="+Add New Admin"/>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	  <?php }else if($_SESSION['user']=='Interviewer'){ ?>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	   <?php }else if($_SESSION['user']=='super'){ ?>
<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
<a href="iss_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Manning Issue Planner"/></a>
	  <a href="kpicrew.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Crew Record"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	  
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
 	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	 <?php } else if ($_SESSION['user']=='training'){ ?>
	  	<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  	  <a href="tr_rcd_new.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training"/></a>
		  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	<a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	  <a href="appadd.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Appraisal Trainings"/></a>
	<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
<input type="button" class="addcrew" value="+Add New Crew"/>
	   <?php }  else if ($_SESSION['user']=='flag'){ ?>
	  
	  	
		 <a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
		<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	  
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
	<?php }  else if ($_SESSION['user']=='db_danish'){ ?>
	  
	  	<a href="debrief_plnr_danish.php"  style="text-decoration:none"> <input type="button" class="wqus" value="DEBRIEF"/></a> 
		 
	  
	 <?php }  else if ($_SESSION['user']=='db_manila'){ ?>
	  
	  	<a href="debrief_plnr_manila.php"  style="text-decoration:none"> <input type="button" class="wqus" value="DEBRIEF"/></a> 
		 
	  
	 
	<?php }  else if ($_SESSION['user']=='psycho'){ ?>
	  
	  	<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
		 

	<?php }  else if ($_SESSION['user']=='cmt'){ ?>
	 <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	  	<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	<a href="iss_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Manning Issue Planner"/></a>	 
	<a href="annv_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Annivesary Planner"/></a>	 
	<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	<a href="debrief_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="DEBRIEF"/></a>  
	  	
	  
	<?php }  else if ($_SESSION['user']=='qms'){ ?>
	  <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	 <a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	<a href="iss_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Manning Issue Planner"/></a>	 

	  
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>

	<?php }  else if ($_SESSION['user']=='qmshead'){ ?>
	  <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	

	  <?php }  else if ($_SESSION['user']=='visa_ot'){ ?>
	 
	<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	 
		

	<?php }  else if ($_SESSION['user']=='visa'){ ?>
	  
	  
		 
	<a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
	   <a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	  <a href="us_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="US VISA"/></a>

	   <?php }else if($_SESSION['user']!='admin' &&$_SESSION["SESS_ADMIN_ID"]==112){ ?>
	  
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	  <a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	  
	   <?php }else if ($_SESSION['user']=='madmin'){ ?>
	

		<?php }else if ($_SESSION['user']=='flagacc'){ ?>
		<a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
	

		<?php }else if ($_SESSION['user']=='visaacc'){ ?>
		<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>

		<?php }	else if($_SESSION['user']!='admin'){ ?>
	  <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	  <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
		<a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <a href="././././././feedback/FeedbackDashboard.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Feedback"/></a>
	  <a href="././././././feedback/FeedbackDashboardobl.php"  style="text-decoration:none"> <input type="button" class="wqus" value="OBL Feedback"/></a>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	  <?php }else if ($_SESSION['user']=='admin'){ ?>
	  <a href="dms.php"  style="text-decoration:none"> <input type="button" class="wqus" value="QMS"/></a>
<a href="visa_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="VISA REQUEST"/></a>
<a href="psy_plnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Psychometric"/></a>
	  <a href="intplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Interview Planner"/></a>
	  <a href="trplaner.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner"/></a>
	  <a href="pjfplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="PJF Planner"/></a>
	 <a href="fseplnr.php"  style="text-decoration:none"> <input type="button" class="wqus" value="FSE"/></a>
	 <a href="trplaner_man.php"  style="text-decoration:none"> <input type="button" class="wqus" value="Training Planner - Manila"/></a>
	  <input type="button" class="addcrew" value="+Add New Crew"/>
	

	<?php }  ?>
 	</div>
	<div >
		<?php   if( $query[0]['c_id']!="") {?>
		<div class="tabscr">
		
		<table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
			<thead>
				<tr class="headcol" bgcolor="#F0F0F0">
					<th width="6%">ID</th>
					<th width="23%">Crew name </th>
					<th width="15%">Rank</th>
					<th width="8%">CDC No</th>
					<th width="12%" class="toggleSort">Written</th>
					<th width="7%">Orals</th> 
					<th width="14%">Result</th>
					<th width="5%">Remarks</th>
					<th width="10%">Profile</th>
				</tr>
			</thead>
			<?php for($icount=0;$icount<count($query);$icount++) { ?>
			<tbody bgcolor="#F0F0F0" class="gridcolor">
				<tr  >
					<?php  
					
					  $selqry3="select distinct  b.c_id,a.username as u,a.password as p,b.country_id as con_id , b.Rank as rnk,b.crew_name as fname,b.lastname as lname from ".CREWDETAILS." as b left join ".LOGINDETAILS." a on a.c_id=b.c_id   where  b.c_id='".$query[$icount]['c_id']."' ";
					 $query3=showDBData( $conn, $selqry3 );
					 if($query3[0]['c_id']==""){
						
						 ?>
					<td width="6%"><?php if($query[$icount]['crew_id']!='') { echo $query[$icount]['crew_id'];  }else { ?><a href="#" onClick="pop1('editItems',<?php echo $query[$icount]['c_id'];  ?>)"><?php echo "Edit"; ?></a><?php } ?></td>
					<td width="20%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>"  target="_blank" ><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?></a></td>
					<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
					<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
					
					<td width="15%" class="writtenStart"><table border="0"><tr><td><?php if(in_array($query[$icount]['rnk'],$cmt_rn_arr)) { if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' || $_SESSION['user']=='padmin' || $_SESSION['user']=='admin'){ ?><a href="#" onClick="pop('popDiv1',<?php echo $query[$icount]['c_id'];  ?>)"><?php echo "Start Test"; ?></a> | <a href="#" onClick="pop('popDiv2',<?php echo $query[$icount]['c_id'];  ?>)"><?php echo "Promotion Test"; ?></a><?php  } }
					else if (in_array($query[$icount]['rnk'],$train_arr)) { if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' || $_SESSION['user']=='padmin'){ ?><a href="#" onClick="pop('popDiv22',<?php echo $query[$icount]['c_id'];  ?>)"><?php echo "Enter Mark"; ?></a><?php  } }
					
					
					
					

?></td></tr></table>
					
					
					</td>
					
					
					<td width="7%"></td>	
					<td width="14%"></td>
					<td width="5%"></td>
					<td width="10%"></td>
					 <?php  }else{ 
					     $selqry5="select count(distinct b.test_id) as count,sum(cr_ans) as scr,sum(tot) as total,(select top 1 a.test_date from ".WRANSCUM." as a   where a.c_id='".$query[$icount]['c_id']."' order by test_date desc)as t_date,(select count(distinct a.t_id)  from ".TESTMASTER." as a where a.rank in('0','".$query3[0]['rnk']."') and a.stat='A' )as id ,(select distinct '1'  from ".ORALTESTANS."  where c_id='".$query[$icount]['c_id']."' ) as val from ".WRANSCUM." as b where b.c_id='".$query[$icount]['c_id']."' ";
					$query5=showDBData( $conn, $selqry5 );
					
					if(($query5[0]['count']!=$query5[0]['id']) && $query5[0]['val']=="" ){
						
						
						
						     $selqry6="select distinct a.c_id a,b.c_id b,c.c_id c from ".CREWDETAILS." as a  left join ".WRANSCUM." as b on a.c_id=b.c_id left  join  ".ORALTESTANS." as c on a.c_id=c.c_id where a.c_id='".$query[$icount]['c_id']."' and a.usertype='user' ";
						 $query6=showDBData( $conn, $selqry6 );
						 if($query6[0]['c']==""){  
						 //echo "kk";
						 ?>
						<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
						<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>" target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>				</td>
						<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
						<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
						
						<td width="7%" class="writtenMark"><?php if($query5[0]['count']!='0') { echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%"; }else{  ?> <a href="man_logout.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>"  target="_blank" class="tooltip"> <?php echo "Test Inprogress"; ?> </a><?php } ?></td>
						
						<td width="7%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer'){ ?><div class="ajoral" id="ajoral_<?php echo $query[$icount]['c_id'];?>">Start Test</div><?php  } elseif ($_SESSION['user']=='padmin' && $_SESSION["SESS_ADMIN_ID"]!=39){?><div class="ajoral" id="ajoral_<?php echo $query[$icount]['c_id'];?>">Start Test</div><?php } ?></td>	
						<?php  $selqry7="select result  as res ,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".CREWDETAILS."  where c_id='".$query[$icount]['c_id']."'  ";
										 $query7=showDBData( $conn, $selqry7 ); ?>
						<td width="14%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><select class="txtres" name="txtres" id="txtres" >
										<option value="">Select Result</option>
										<?php  
										   
										if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
											$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
											$query8=sqlsrv_query( $conn, $selQry8 );
										}else{
											$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
											$query8=sqlsrv_query( $conn, $selQry8 );
										}
									   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
										<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
										<?php    } ?>
										</select><?php } ?></td>
						<td width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
						<td width="10%"><?php if(in_array($_SESSION['SESS_ADMIN_ID'],$rtr_arr) ){ ?> <a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> <?php }
						 
						 
						 else { ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a><?php } ?></td>
						<?php  }
						
						 else if($query6[0]['b']=="" && $query6[0]['c']!=""){ 
						 //echo "kc";  
						 ?>
						  
										<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
										<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>" target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>
										</td>
										<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
										<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
										<td width="7%" class="writtenMark">No Written Test</td>
										<td width="7%"><?php  
														   $selqry7="select ((sum(ans)*100)/sum(tot)) as per,test_date,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."'  group by test_date";
														 $query7=showDBData( $conn, $selqry7 ); ?>
														 <a href="oralpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>" title="<?php echo date_format($query7[0]['test_date'],'d/m/Y'); ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
										<td width="14%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><select class="txtres" name="txtres" id="txtres" >
														<option value="">Select Result</option>
														<?php  
														if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
															$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
															$query8=sqlsrv_query( $conn, $selQry8 );
														}else{
															$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
															$query8=sqlsrv_query( $conn, $selQry8 );
														}
													   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
														<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
														<?php    } ?>
														</select><?php } ?></td>
										<td width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
										<td width="10%"><?php if(in_array($_SESSION['SESS_ADMIN_ID'],$rtr_arr)){ ?> <a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> <?php }
						 else if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' && !in_array($query3[0]['rnk'],$tr_arr)){ ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;<?php }
						 elseif ($_SESSION['user']=='padmin' && !in_array($query3[0]['rnk'],$tr_arr)){ ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;<?php }
						 else { ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a><?php } ?></td>
										<?php  }				
						
						
						
						
						
						
						else{ 
						//echo "kd";
										   $selqry7="select ((sum(ans)*100)/sum(tot)) as per,test_date,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."' group by test_date ";
										 $query7=showDBData( $conn, $selqry7 );
								 ?>
						<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
						<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>"  target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>
						</td>
						<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
						<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
						
						<td width="7%" class="writtenMark"><?php  if($query5[0]['count']!='0') {  if (viewqusfn($query[$icount]['c_id'])==1){ ?> <a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=3&name=<?php echo $sname; ?>" ><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%";?></a><?php  } else if (ontrfn($query[$icount]['c_id'])==1){
							
							echo number_format(($query5[0]['scr']),2);
						}
						else { echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%";  }}else{  echo "Test Inprogress";  } ?></td>
						
						
						<td width="7%"><a href="oralpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>" title="<?php echo date_format($query7[0]['test_date'],'d/m/Y'); ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
						<td width="14%" ><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><select class="txtres" name="txtres" id="txtres" >
										<option value="">Select Result</option>
										<?php  if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
											$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
											$query8=sqlsrv_query( $conn, $selQry8 );
										}else{
											$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
											$query8=sqlsrv_query( $conn, $selQry8 );
										}
									   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
										<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
										<?php    } ?>
										</select><?php } ?></td>
						<td  width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
					<td  width="10%" >&nbsp;<a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>
					<?php if(in_array($_SESSION['SESS_ADMIN_ID'],$rtr_arr)){ ?>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> 
					<?php } ?></td>
						<?php }
					
					}
					 
					else{
						
					   $selqry6="select distinct a.c_id a,b.c_id b,c.c_id c from ".CREWDETAILS." as a  left join ".WRANSCUM." as b on a.c_id=b.c_id left  join  ".ORALTESTANS." as c on a.c_id=c.c_id where a.c_id='".$query[$icount]['c_id']."' and a.usertype='user' ";
					 $query6=showDBData( $conn, $selqry6 );
					 if($query6[0]['c']==""){  ?>
					<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
					<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>" target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>				</td>
					<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
					<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
					
						<td width="7%" class="writtenMark"><?php  if($query5[0]['count']!='0') {  if (viewqusfn($query[$icount]['c_id'])==1){ ?> <a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=3&name=<?php echo $sname; ?>" ><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%";?></a><?php  }else if (ontrfn($query[$icount]['c_id'])==1){
							
							echo number_format(($query5[0]['scr']),2);
						}


						else { echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%";  }}else{  echo "Test Inprogress";  } ?></td>
						
						
					<td width="7%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer'){ ?><div class="ajoral" id="ajoral_<?php echo $query[$icount]['c_id'];?>">Start Test</div><?php  } elseif ($_SESSION['user']=='padmin' && $_SESSION["SESS_ADMIN_ID"]!=39){?><div class="ajoral" id="ajoral_<?php echo $query[$icount]['c_id'];?>">Start Test</div><?php } ?></td>	
					<td width="14%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ 
					   $selqry7="select result   as res,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."'  ";
									 $query7=showDBData( $conn, $selqry7 );
					?><select class="txtres" name="txtres" id="txtres" >
									<option value="">Select Result</option>
									<?php  
									 
									if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
										$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
										$query8=sqlsrv_query( $conn, $selQry8 );
									}else{
										$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
										$query8=sqlsrv_query( $conn, $selQry8 );
									}
								   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
									<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
									<?php    } ?>
									</select><?php } ?></td>
					<td width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
					<td width="10%"><?php if(in_array($_SESSION['SESS_ADMIN_ID'],$rtr_arr)){ ?> <a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> <?php }
					
					 else { ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a><?php } ?></td>
					<?php  }
					
					 else if($query6[0]['b']=="" && $query6[0]['c']!=""){   ?>
					  
									<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
									<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>" target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>
									</td>
									<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
									<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
									<td width="7%" class="writtenMark">No Written Test</td>
									<td width="7%"><?php  
													    $selqry7="select ((sum(ans)*100)/sum(tot)) as per,test_date,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."'  group by test_date";
													 $query7=showDBData( $conn, $selqry7 ); ?>
													 <a href="oralpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>" title="<?php echo date_format($query7[0]['test_date'],'d/m/Y'); ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
									<td width="14%"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><select class="txtres" name="txtres" id="txtres" >
													<option value="">Select Result</option>
													<?php  
													if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
														$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
														$query8=sqlsrv_query( $conn, $selQry8 );
													}else{
														$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
														$query8=sqlsrv_query( $conn, $selQry8 );
													}
												   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
													<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
													<?php    } ?>
													</select><?php } ?></td>
									<td width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
									<td width="10%"><?php if(in_array($_SESSION['SESS_ADMIN_ID'],$rtr_arr)){ ?> <a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> <?php }
					 else if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' && !in_array($query3[0]['rnk'],$tr_arr)){ ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;<?php }
					 elseif ($_SESSION['user']=='padmin' && !in_array($query3[0]['rnk'],$tr_arr)){ ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;<?php }
					 else { ?><a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a><?php } ?></td>
									<?php  }				
					
					
					
					
					
					
					else{ 
									  $selqry7="select ((sum(ans)*100)/sum(tot)) as per,test_date,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res,(select re_result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as re_res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."' group by test_date ";
									 $query7=showDBData( $conn, $selqry7 );
							 ?>
					<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
					<td width="28%"><a href="training_id_new.php?id=<?php echo $query[$icount]['c_id']; ?>&name=<?php echo $sname; ?>"  target="_blank" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']))." ".ucfirst(strtolower($query[$icount]['lastname'])); ?> </a>
					</td>
					<td width="15%" class="dbvk"><?php echo $query[$icount]['rank']; ?></td>
					<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
					
					
					<td width="7%" class="writtenMark"><?php if($query5[0]['count']!='0') { if (viewqusfn($query[$icount]['c_id'])==1){ ?> <a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=3&name=<?php echo $sname; ?>" ><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%";?></a><?php  }
					else if (ontrfn($query[$icount]['c_id'])==1){
							
							echo number_format(($query5[0]['scr']),2);
						}

					else { echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2)."%"; }}else{  echo "Test Inprogress";  } ?></td>
					
					
					<td width="7%"><a href="oralpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>" title="<?php echo date_format($query7[0]['test_date'],'d/m/Y'); ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
					<td width="14%" ><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><select class="txtres" name="txtres" id="txtres" >
									<option value="">Select Result</option>
									<?php  if($query7[0]['re_res']=='' or $query7[0]['re_res']==NULL){
										$selQry8="select result from ".RES."  where id not in (10,11,12,13)  ";
										$query8=sqlsrv_query( $conn, $selQry8 );
									}else{
										$selQry8="select result from ".RES."  where id in  (10,11,12,13) ";
										$query8=sqlsrv_query( $conn, $selQry8 );
									}
								   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
									<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
									<?php    } ?>
									</select><?php } ?></td>
					<td  width="5%" align="center" valign="middle"><?php if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' or $_SESSION['user']=='padmin'){ ?><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a><?php } ?></td>
				<td  width="10%" >&nbsp;<a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a><?php if($_SESSION["SESS_ADMIN_ID"]==3 ||$_SESSION["SESS_ADMIN_ID"]==50 ||$_SESSION["SESS_ADMIN_ID"]==203 ){ ?>&nbsp;|&nbsp;<a href="retest_new.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a> <?php }  ?></td>
					<?php }} }?>	
				</tr>
			</tbody><?php } ?>
		<!--    <tr>
				<td colspan="11" align="center" height="50" class="table_th">No Records</td>
			</tr>
			<tr>
				<td colspan="11" align="center" height="47" class="table_th">&nbsp;</td>
		  </tr>
		-->
		</table>
		<?php }else { ?>
		</div>
		<table class="vtable"  width="100%"   style="border:0.2px thin #F0F0F0; background:none;"  >
			<tr><td align="center" valign="middle" style="color:#FFFFFF;">No Records </td> </tr>
		</table>
		<?php } ?>
	   </div>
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
				<td width="65%"><input class="txtadd" id="txtfname" name="txtfname" type="text" value="<?php echo attr($cfname); ?>"  required /></td>
			</tr>
			<tr height="20%">
				<td width="35%" style="color:black;font-weight:bold">Crew Last Name</td>
				<td width="65%"><input class="txtadd" id="txtlname" name="txtlname" type="text" value="<?php echo attr($clname); ?>"  required /></td>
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
				<td style="color:black;font-weight:bold">CDC No</td>
				<td><input class="txtadd" id="txtcdc" type="text" name="txtcdc" value="<?php echo attr($cdc); ?>" required /></td>
			</tr>
			<tr>
				<td colspan="2" align="left"><input type="button" class="addclcrewbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closecrewbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
			</tr>
		</table>
		</form>
	</div>
	</center>

	<center>
		<div id="addadmin" >
			<form class="formadmin" id="formadmin" name="formadmin" method="post" >
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
			<table width="31%" align="center" border="0" style="margin-top:10%;" >
				<tr height="20%">
					<td width="100%" colspan="2" align="center" style="color:black;"><?php echo $serr; ?></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Full name</td>
					<td width="65%"><input class="txtadd" id="txtfullname" name="txtfullname" type="text"   required /></td>
				</tr>
				<tr height="20%">
					<td width="35%" style="color:black;font-weight:bold">Email Id</td>
					<td width="65%"><input class="txtadd" id="txtmail" name="txtmail" type="text"   required /></td>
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
					<option value="padmin">Print Admin</option>
					<option value="data">Data Entry</option>
					<option value="admin">Admin</option>
					<option value="training">Training</option>
					<option value="flag">Flag</option>
					<option value="Interviewer">Interviewer</option>
					<option value="qms">Qms</option>
					<option value="visa">VISA</option>
					<option value="cmt">CMT</option>
					<option value="psycho">Psychometric</option>
					<option value="db_danish">Debrief Danish</option>
					<option value="db_manila">Debrief Manila</option>
					
					<option value="visa_ot">Visa Others</option>
					<?php   if($_SESSION['user']=='master' || $_SESSION['user']=='Interviewer' &&  in_array($_SESSION["SESS_ADMIN_ID"],$access_arr) ){ ?>
					<option value="master">Master</option> <?php } ?>
					</select></td>
				</tr>
				<tr>
					<td colspan="2" align="left"><input type="button" class="addcladbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closeaddbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;"/></td>
				</tr>
			</table>
			</form>
		</div>
	</center>
	<center>
		<div id='loadingmessage' style='display:none'>
			<img src="images/ajax-loader.gif"/>
	
	
		</div>  
	</center>
	<center>
		<div class="hisdetail" style="display:none">
			<div class="hisdetail1">
			<?php $sqlqur ="select distinct top 200 username,user_ip,log_in,log_out from ".HISTORY."  order by log_in desc";
				  $qur=showDBData($conn,$sqlqur);
				  
	  ?>
				<table  width="100%"  align="center" class="histab" style="border:0.2px thin #FFFFFF;">
					<tr class="histr" bgcolor="#F0F0F0">
						<td>S.No</td> 
						<td>Username</td> 
						
						<td>User IP</td>
						<td>Login Time</td>
						<td>Logout Time</td>
					</tr>
					<?php for($kcount=0;$kcount<count($qur);$kcount++) { ?>
					<tr class="histr1" bgcolor="#F0F0F0">
						<td><?php echo $kcount+1; ?></td> 
						<td><?php echo $qur[$kcount]['username']; ?></td>
						
						<td><?php echo $qur[$kcount]['user_ip']; ?></td>
						<td><?php echo date_format($qur[$kcount]['log_in'], 'd-M-Y H:i:s');  ?></td>
						<td><?php if($qur[$kcount]['log_out']==""){ echo "Working";}else{ echo date_format($qur[$kcount]['log_out'], 'd-M-Y H:i:s'); }  ?></td>
					</tr>
					<?php } ?>
				</table>
			</div>
		</div>
	</center>
		
	<div class="footer"> © 2024 Synergy Group. All rights reserved. Version 2.2.0 </div></div>

</body>
	<script language="javascript" type="text/javascript">
	
	
	
	
	$(function(){
				//startExam();
	$(".ajoral").css('cursor','pointer');
	
		$( document ).ready(function() {
	<?php
	if($_REQUEST['user']!="" && $_REQUEST['pass']!=""){ ?>
	alert('username =<?php echo h(\$_REQUEST['user']); ?> \n password=<?php echo h(\$_REQUEST['pass']); ?>  \n created successfully!!!!!!');
	
	<?php }else if($_REQUEST['error']=="already") {?>
	alert('Username and password already created');
	window.location="divadmin.php";
	<?php }else if ($_REQUEST['error']=="notest"){ ?>
	alert('There is no test for this rank');
	window.location="divadmin.php?name=<?php echo h(\$_REQUEST['name'])  ?>";
	<?php } ?>
		});
	$(".sbutton").on('click',function(e){	
	var searchText = $("#inputsearch").val();
	var searchlen = $("#inputsearch").val().length;
	if(searchText == '') {
		alert('        No Value to search \nPlease type something to search');
		$("#inputsearch").focus();
	}else{
		if(searchlen<4)
		{
		alert('Please enter atleast four letter');
		$("#inputsearch").focus();
		}else{
		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
		}
	}
	});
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
	$(".addadmin").on('click',function(){
	$("#addadmin").show();
	$(".hisdetail").hide();
	$(".tabscr").hide();
	$("#addCrewBtn").hide();
	$(".input").val('');
	});
	
	$(".mercrew").on('click',function(){
	$(".tabscr").hide();
	$(".hisdetail").hide();
	$(".input").val('');
	$('#loadingmessage').show();
	$.post('merge.php' ,  function(data){
	$('#loadingmessage').hide();
			alert(data);
	
	});
	
	});
	
	$(".uptcrew").on('click',function(){
	$(".tabscr").hide();
	$(".hisdetail").hide();
	$(".input").val('');
	$('#loadingmessage').show();
	//$.post('updtfrmsrv1.php' ,  function(data){
	//$('#loadingmessage').hide();
			//alert(data);
	
	//});
	
	});
	
	$(".userlog").on('click',function(){
	$(".tabscr").hide();
	$(".hisdetail").show();
	
	});
	
	
	$(".cbutton").on('click',function(){
		window.location="divadmin.php";
	});
	$('#txtcdc').keyup(function() {
	$(this).val($(this).val().toUpperCase());
	});
	
	
	$(".closecrewbutton").on('click',function(){
	$("#addItems").hide();
	$("#addCrewBtn").show();
	});
	$(".closeaddbutton").on('click',function(){
	$("#addadmin").hide();
	$("#addCrewBtn").show();
	});
	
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
	$(".addcladbutton").on('click',function(e){
		var fname=$("#txtfullname").val();
		var name = $("#txtuname").val();
		var rank = $("#txtpass").val();
		var pass = $("#txtuserty").val();
		var mail = $("#txtmail").val();
		//alert(fname);
		if(name === '') {
			alert('Please Enter User Name');
			$("#txtuname").focus();
		}
		else if(pass === '') {
			alert('Please Enter Usertype');
			$("#txtuserty").focus();
		}
		else if(fname === '') {
			alert('Please Enter full name');
			$("#txtfname").focus();
		}
	
		else if(rank === '') {
			alert('Please Enter Password');
			$("#txtpass").focus();
		}
		else if(mail === '') {
			alert('Please Enter Mail');
			$("#txtmail").focus();
		}
		else{
		$("#hdnFrmadAdd").val("addadmincompleted");
		document.formadmin.submit();
		}
	});	
	
	$(".divtest").on('click',function(e){
	var r=confirm('Are you want to generate a username and password');
	if(r==true){
			alert($(".ss").val())
	}else{
		
	}
	});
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
	$(".ajoral").on('click',function(e){
		var transaction_id = $(this).attr('id').replace('ajoral_','');
				$.ajax({
					url: "ajax1.php",
					type: "post",
					data: {c_id:transaction_id},
					success: function(data){
						//alert(data);
						if(data==0){
						
							window.location="oralpage.php?id="+transaction_id+"&name=<?php echo $sname; ?>";
							
						}else{
							alert('Written test score must be greater than 60% for Management & Operational level.\n Written test score must be greater than 40% for Support level.\n  then only oral test will be active..');
						}
						
					}
				});
				//alert();
			});
			
	$(".dbvk").dblclick(function(e){
        window.open('http://shippalm.synergymarinegroup.com/shippalm/shippalm/Crewing/CrewList.aspx', '_blank');
    });	
			
			
				 
			
	var elems = document.getElementsByClassName('confirmation');
	var confirmIt = function (e) {
	if (!confirm('Are you sure?')) e.preventDefault();
	};
	for (var i = 0, l = elems.length; i < l; i++) {
	elems[i].addEventListener('click', confirmIt, false);
	}
	console.log('script loaded');
	$(".vtable").on('click', '.toggleSort', function(){
	console.log('sort');
	var start = $('.vtable').find('.writtenStart').parents('tr');
	var test = $('.vtable').find('.writtenTest').parents('tr');
	var mark = $('.vtable').find('.writtenMark').parents('tr');
	$(this).toggleClass('asend');
	if($(this).hasClass('asend')){
		$('.vtable').prepend(start);
		$('.vtable').prepend(test);
		$('.vtable').prepend(mark);
	}else{
		$('.vtable').prepend(mark);
		$('.vtable').prepend(test);
		$('.vtable').prepend(start);
	}
	});
	
	});
	
	</script>
	
	<script type="text/javascript">
	var cId = "";
	var Country ="";
		function pop(div,value) {
			cId = value;
			document.getElementById(div).style.display = 'block';
		}
		
		function pop1(div,value) {
			cId = value;
			document.getElementById(div).style.display = 'block';
			
			$.ajax({
				url : "edituserdetails.php",
				data : { "cId":cId},
				type : "POST",
				datatype: "json",
				success: function(data){
					//alert(data);
					var returnedData = JSON.parse(data);
					//alert(returnedData.fname);
					$("#txtfnameedit").val(returnedData.fname);
					$("#txtlnameedit").val(returnedData.lname);
					$("#txtrankedit").val(returnedData.rnk);
					$("#txtcdcedit").val(returnedData.cdc);
					
					
					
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
		
		
		
		
		function someCall(country,mark,rank){
			Country=document.getElementById(country).value;
			Mark=document.getElementById(mark).value;
			Crank=document.getElementById(rank).value;
			//alert(Mark);
			$.ajax({
				url : "checkcountry.php",
				data : { "cId":cId, "country": Country , "mark": Mark ,"rank": Crank  },
				type : "POST",
				datatype: "json",
				success: function(data){
				if(data=='Yes'){
				window.location="usernamecreate.php?cId="+cId+"&country="+Country+"&mark="+Mark+"&rank="+Crank+"&name=<?php echo $sname; ?>";
				}else{
				
				
				}
					//alert(data);
				}
			});
		}	
		
		function someCall22(country,mark,rank){
			Country=document.getElementById(country).value;
			Mark=document.getElementById(mark).value;
			Crank=document.getElementById(rank).value;
			//alert(Mark);
			$.ajax({
				url : "checkcountry.php",
				data : { "cId":cId, "country": Country , "mark": Mark ,"rank": Crank  },
				type : "POST",
				datatype: "json",
				success: function(data){
				if(data=='Yes'){
				window.location="usernamecreateonline.php?cId="+cId+"&country="+Country+"&mark="+Mark+"&rank="+Crank+"&name=<?php echo $sname; ?>";
				}else{
				
				
				}
					//alert(data);
				}
			});
		}	
		
		
		function get_result(fname,lname,rnk,cdc,div){
			fname=document.getElementById(fname).value;
			lname=document.getElementById(lname).value;
			rnk=document.getElementById(rnk).value;
			cdc=document.getElementById(cdc).value;
			//alert(cId);
			$.ajax({
				url : "edituser.php",
				data : { "cId":cId, "fname": fname,  "lname": lname, "rnk": rnk, "cdc": cdc},
				type : "POST",
				datatype: "json",
				success: function(data){
			
					//alert(data);
					window.location="divadmin.php?name=<?php echo $sname; ?>";
				}
			});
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
	
		
		function someCall1(country){
			Country=document.getElementById(country).value;
			//alert(cId);
			$.ajax({
				url : "checkcountry.php",
				data : { "cId":cId, "country": Country },
				type : "POST",
				datatype: "json",
				success: function(data){
				if(data=='Yes'){
				window.location="usernamecreate2.php?cId="+cId+"&country="+Country+"&name=<?php echo $sname; ?>";
				//pusernamecreate.php
				}else{
				
				
				}
					//alert(data);
				}
			});
		}	
		
		function someCall2(country,rank){
			Country=document.getElementById(country).value;
			Rank=document.getElementById(rank).value;
			//alert(cId);
			$.ajax({
				url : "checkcountry.php",
				data : { "cId":cId, "country": Country , "rank": Rank},
				type : "POST",
				datatype: "json",
				success: function(data){
				if(data=='Yes'){
				window.location="pusernamecreate.php?cId="+cId+"&country="+Country+"&rank="+Rank+"&name=<?php echo $sname; ?>";
				}else{
				
				
				}
					//alert(data);
				}
			});
		}			
				
		function hide(div) {
			document.getElementById(div).style.display = 'none';
		}
		//To detect escape button
		document.onkeydown = function(evt) {
			evt = evt || window.event;
			if (evt.keyCode == 27) {
				hide('popDiv');
			}
		};
	</script>

</html><?php }?>