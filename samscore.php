<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$sql ="select distinct usertype from ".ADMIN." where c_id='".$_SESSION["SESS_ADMIN_ID"]."' ";
$query=showDBData($conn,$sql);

if($query[0]['usertype']!='admin'){
	header("Location:index.php");
}else{
$wConditon="";
if($_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$cfname=$_REQUEST["txtfname"];
	$clname=$_REQUEST["txtlname"];
	$rank=$_REQUEST["txtrank"];
	$cdc=$_REQUEST["txtcdc"];
	$serr="";
		$selQry1="select c_id from ".CREWDATA." where cdc_no =? /* Param: $cdc */ ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['c_id']!="") {
			 $serr="The CDC Detail is Already Given !!!!!!";
			
		}else{
			$insqry="insert into ".CREWDATA." (crew_name,lastname,Rank,cdc_no,usertype) values (?,?,?,?,?) ";
			$var = array($cfname,$clname, $rank, strtoupper($cdc),'user');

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
			
		}
}

if($_REQUEST["hdnFrmadAdd"]=="addadmincompleted"){
	$cfname=$_REQUEST["txtuname"];
	$clname=$_REQUEST["txtpass"];
		$selQry1="select c_id from ".ADMIN." where username =? /* Param: $cfname */  and password=? /* Param: $clname */ ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['c_id']!="") {
			$serr="The Crew Detail is Already Given !!!!!!";
			
		}else{
			$insqry="insert into ".ADMIN." (username,password,usertype,stat) values (?,?,?,?) ";
			$var = array($cfname,$clname,'admin','A');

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
			#addadmin {
				display:none;				
			}
			
			</style><?php
			
		}
}

$uname=$_SESSION["name"];
if($_REQUEST["name"]!="" && (strlen($_REQUEST["name"]))>3 ){
	$sname=$_REQUEST["name"];
	if($_REQUEST["name"]!=""){
		$wConditon.=" and ( t1.crew_id like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or (t1.crew_name+ ' ' +LTRIM(t1.lastname) LIKE '%".$_REQUEST["name"]."%') ";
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
	 $selQry="SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.lastname FROM
	 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname from ".CREWVIEW." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
	 ) a
	union
	SELECT b.c_id,b.crew_id,b.crew_name,b.vessel,b.DOJ,b.rank,b.cdc_no,b.id,b.lastname FROM
	 (select top 5000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.lastname from ".CREWDATA." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
	 ) b";
	$query=showDBData( $conn, $selQry );
}else{
	$sname=$_REQUEST["name"];  if($sname!=""){ ?>
	<script>
	$(function(){
alert('Please enter atleast four letter');
});
</script>
<?php }} 

$selQry2="select id,rank from ".RANKMASTER." where stat='A' ";
$query2=sqlsrv_query( $conn, $selQry2 );
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
    <script type="text/javascript" src="js/jquery.min.js"></script>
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
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
	font-size:16px;
}
.gridcolor{
	font-size:14px;
	font-family:Constantia, "Lucida Bright", "DejaVu Serif", Georgia, serif;
	font-weight:lighter;
	text-align:left;
	height:28px;
	overflow:auto;

}
.histr{ 
	font-weight:bold;
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
	font-size:16px;
}
.histr1{
	font-size:14px;
	font-family:Constantia, "Lucida Bright", "DejaVu Serif", Georgia, serif;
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

.gridcolor:hover{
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
	width:81%;
	height:75vh;
	overflow-y:auto;
	overflow-x:auto;
}
body{
		  /* Location of the image */
  background-image: url(images/wback.jpg);
  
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
</style>


</head>
<body >
<header>
	    <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post" action="divadmin.php">
  <?php echo csrf_field(); ?>
   	    <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
        <table  class="tab "width="81%"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
        <tr>
        <td width="9%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
        <td width="35%" class="logotitle"><input type="text"  name="name" class="input" id="inputsearch" placeholder="Enter Crew Detail minimum four letters" value="<?php echo attr($sname); ?>" ></td>        
        <td width="3%" height="26" align="left" ><input type="button" class="sbutton" value="Search" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callsearch;"/></td>
        <td width="3%" height="26" align="left" ><input type="button" class="cbutton" value="Clear" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callclear;"/></td>
        <td width="2%" align="right" class="logotitle"><img src="images/canstock23090219.jpg"  height="22" /></td>
        <td width="12%" align="right" class="logotitle"><input type="button" class="userlog"  value="Login Detail"/></td>
        <td width="25%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
        <td width="9%" align="right" style="padding-right:10px;" class="logotitle"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
        </tr>
        </table>
        </form>
</header>
<div id="addCrewBtn" style="height:25px;padding-top:2px;padding-right:9.5%;" align="right">
  <input type="button" class="uptcrew" value="Update Crew From Server"/>
  <input type="button" class="addadmin" value="+Add New Admin"/>
  <input type="button" class="addcrew" value="+Add New Crew"/>
</div>
<div >
	<?php   if( $query[0]['c_id']!="") {?>
    <div class="tabscr">
    <table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
		<thead>
			<tr class="headcol" bgcolor="#F0F0F0">
				<th width="6%">ID</th>
				<th width="28%">Crew name </th>
				<th width="15%">Rank</th>
				<th width="8%">CDC No</th>
				<th width="7%">Written</th>
				<th width="7%">Orals</th> 
				<th width="14%">Result</th>
				<th width="5%">Remarks</th>
				<th width="10%">Profile</th>
			</tr>
		</thead>
        <?php for($icount=0;$icount<count($query);$icount++) { ?>
		<tbody bgcolor="#F0F0F0" class="gridcolor">
			<tr >
				<?php  
$selqry7="select c_id,((sum(ans)*100)/sum(tot)) as per,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."' ";
				 $query7=showDBData( $conn, $selqry7 );
				 	if($query7[0]['c_id']!=""){
						 ?>
				<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
				<td width="28%"><a href="javascript:;" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']." ".$query[$icount]['lastname'])); ?> <span>
					<strong>User name:</strong><?php echo $query3[0]['u']; ?><br />
					<strong>Password:</strong><?php echo $query3[0]['p'] ?><br />
					</span></a>
				</td>
				<td width="15%"><?php echo $query[$icount]['rank']; ?></td>
				<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
				<td width="7%"><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=1&name=<?php echo $sname; ?>"><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2) ?>%</a></td>
				<td width="7%"><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
				<td width="14%" ><select class="txtres" name="txtres" id="txtres" >
								<option value="">Select Result</option>
								<?php  $selQry8="select result from ".RES."  ";
									   $query8=sqlsrv_query( $conn, $selQry8 );
									   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
								<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
								<?php    } ?>
								</select></td>
				<td  width="5%" align="center" valign="middle"><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a></td>
				<td  width="10%" >&nbsp;<a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a></td>
				
				
				
				
								 $selqry3="select distinct  a.c_id,a.username as u,a.password as p from ".LOGINDETAILS." as a   where  a.c_id='".$query[$icount]['c_id']."' ";
				 $query3=showDBData( $conn, $selqry3 );
				 if($query3[0]['c_id']==""){ ?>
				<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
				<td width="28%"><?php echo ucfirst(strtolower($query[$icount]['crew_name']." ".$query[$icount]['lastname'])); ?></td>
				<td width="15%"><?php echo $query[$icount]['rank']; ?></td>
				<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
				<td width="7%"><a href="usernamecreate.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname; ?>"><?php echo "Start Test"; ?></a></td>
				<td width="7%"></td>	
				<td width="14%"></td>
				<td width="5%"></td>
				<td width="10%"></td>
				 <?php  }else{ 
				$selqry5="select count(b.test_id) as count,sum(cr_ans) as scr,sum(tot) as total,(select count(a.test_id)  from ".TESTMASTER." as a where a.rank in('0','".$query[$icount]['id']."') and a.stat='A' )as id from ".WRANSCUM." as b where b.c_id='".$query[$icount]['c_id']."' ";
				$query5=showDBData( $conn, $selqry5 );
				if($query5[0]['count']!=$query5[0]['id']){  ?>
				<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
				<td width="28%"><a href="javascript:;" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']." ".$query[$icount]['lastname'])); ?> <span>
					<strong>User name:</strong><?php echo $query3[0]['u']; ?><br />
					<strong>Password:</strong><?php echo $query3[0]['p'] ?><br />
					</span></a>
				</td>
				<td width="15%"><?php echo $query[$icount]['rank']; ?></td>
				<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
				<td width="7%">Test Inprogresss</td>
				<td width="7%"></td>	
				<td width="14%"></td>
				<td width="5%"></td>
				<td width="10%"></td>
				<?php  }else{
				 $selqry6="select distinct a.c_id a,b.c_id b,c.c_id c from ".LOGINDETAILS." as a  join ".WRANSCUM." as b on a.c_id=b.c_id  join  ".ORALTESTANS." as c on a.c_id=c.c_id where a.c_id='".$query[$icount]['c_id']."' and a.usertype='user' ";
				 $query6=showDBData( $conn, $selqry6 );
				 if($query6[0]['a']==""){ ?>
				<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
				<td width="28%"><a href="javascript:;" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']." ".$query[$icount]['lastname'])); ?> <span>
					<strong>User name:</strong><?php echo $query3[0]['u']; ?><br />
					<strong>Password:</strong><?php echo $query3[0]['p'] ?><br />
					</span></a>
				</td>
				<td width="15%"><?php echo $query[$icount]['rank']; ?></td>
				<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
				<td width="7%"><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=1&name=<?php echo $sname; ?>"><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2) ?>%</a></td>
				<td width="7%"><a href="oraltest.php?id=<?php echo $query[$icount]['c_id'];?>&rank=<?php echo $query[$icount]['id'];?>&name=<?php echo $sname; ?>"><?php echo "Start Test"; ?></a></td>	
				<td width="14%"></td>
				<td width="5%"></td>
				<td width="10%"></td>
				<?php  }else{
				 $selqry7="select ((sum(ans)*100)/sum(tot)) as per,(select result from ".CREWDETAILS." where c_id='".$query[$icount]['c_id']."' ) as res from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."' ";
				 $query7=showDBData( $conn, $selqry7 );
						 ?>
				<td width="6%"><?php echo $query[$icount]['crew_id'];  ?></td>
				<td width="28%"><a href="javascript:;" class="tooltip"><?php echo ucfirst(strtolower($query[$icount]['crew_name']." ".$query[$icount]['lastname'])); ?> <span>
					<strong>User name:</strong><?php echo $query3[0]['u']; ?><br />
					<strong>Password:</strong><?php echo $query3[0]['p'] ?><br />
					</span></a>
				</td>
				<td width="15%"><?php echo $query[$icount]['rank']; ?></td>
				<td width="8%"><?php echo $query[$icount]['cdc_no']; ?></td>
				<td width="7%"><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=1&name=<?php echo $sname; ?>"><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2) ?>%</a></td>
				<td width="7%"><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
				<td width="14%" ><select class="txtres" name="txtres" id="txtres" >
								<option value="">Select Result</option>
								<?php  $selQry8="select result from ".RES."  ";
									   $query8=sqlsrv_query( $conn, $selQry8 );
									   while ($row8 = sqlsrv_fetch_array($query8, SQLSRV_FETCH_NUMERIC)){   ?>
								<option value="<?php echo attr($query[$icount]['c_id'].":".$row8[0]); ?>" <?php if($row8[0]==$query7[0]['res'] ){?> selected="selected" <?php }?>><?php echo $row8[0];?></option>
								<?php    } ?>
								</select></td>
				<td  width="5%" align="center" valign="middle"><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg"  height="20px"></a></td>
				<td  width="10%" >&nbsp;<a href="a-page.php?id=<?php echo $query[$icount]['c_id']?>" target="_blank">Print</a>&nbsp;|&nbsp;<a href="retest.php?id=<?php echo $query[$icount]['c_id']?>&name=<?php echo $sname; ?>" class="confirmation">Re-Test</a></td>
				<?php }} }?>	
			</tr>
		</tbody><?php } ?>
    <!--    <tr>
            <td colspan="11" align="center" height="50" class="table_th">No Records</td>
        </tr>
        <tr>
            <td colspan="11" align="center" height="47" class="table_th">&nbsp;</td>
      </tr>
    --></table><?php }else { ?>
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
            	<td width="100%" colspan="2" align="center" style="color:white;"><?php echo $serr; ?></td>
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
																	while ($row2 = sqlsrv_fetch_array($query2, SQLSRV_FETCH_NUMERIC)){?>
																		<option value="<?php echo attr($row2[0]); ?>"  <?php if($row2[0]== $_REQUEST["selStateName"]){?> selected="selected" <?php }?>><?php echo $row2[1];?></option><?php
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
            	<td width="100%" colspan="2" align="center" style="color:white;"><?php echo $serr; ?></td>
            </tr>
        	<tr height="20%">
            	<td width="35%" style="color:black;font-weight:bold">User name</td>
                <td width="65%"><input class="txtadd" id="txtuname" name="txtuname" type="text"   required /></td>
            </tr>
        	<tr height="20%">
            	<td width="35%" style="color:black;font-weight:bold">Password</td>
                <td width="65%"><input class="txtadd" id="txtuname" name="txtpass" type="text"   required /></td>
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
			<?php $sqlqur ="select top 200 username,password,user_type,user_ip,log_in,log_out from ".HISTORY."  order by log_in desc";
				  $qur=showDBData($conn,$sqlqur);
				  
	  ?>
				<table  width="100%"  align="center" class="histab" style="border:0.2px thin #FFFFFF;">
					<tr class="histr" bgcolor="#F0F0F0">
						<td>S.No</td> 
						<td>Username</td> 
						<td>Password</td> 
						<td>User Type</td>
						<td>User IP</td>
						<td>Login Time</td>
						<td>Logout Time</td>
					</tr>
					<?php for($kcount=0;$kcount<count($qur);$kcount++) { ?>
					<tr class="histr1" bgcolor="#F0F0F0">
						<td><?php echo $kcount+1; ?></td> 
						<td><?php echo $qur[$kcount]['username']; ?></td>
						<td><?php echo $qur[$kcount]['password']; ?></td> 
						<td><?php echo $qur[$kcount]['user_type']; ?></td>
						<td><?php echo $qur[$kcount]['user_ip']; ?></td>
						<td><?php echo date_format($qur[$kcount]['log_in'], 'd-M-Y H:i:s');  ?></td>
						<td><?php if($qur[$kcount]['log_out']==""){ echo "Working";}else{ echo date_format($qur[$kcount]['log_out'], 'd-M-Y H:i:s'); }  ?></td>
					</tr>
					<?php } ?>
				</table>
			</div>
		</div>
    </center>
	
</div>
<footer>
	<div id="footer" align="center" style="margin-top:2%"> 2015 Synergy Group. All rights reserved. </div>
</footer>

<script language="javascript" type="text/javascript">
		var h = m = s = 0;
		var timeInit = setInterval( function(){
			stopWatch();
		},1000);
		
		function stopWatch(){
			var temph = (h.toString().length == 1) ? ("0"+h) : h ;
			var tempm = (m.toString().length == 1) ? ("0"+m) : m ;
			var temps = (s.toString().length == 1) ? ("0"+s) : s ;
			$('.time').text(  temph+":"+tempm+":"+temps);
		
			s++;
		
			if( s == 60 ){  s = 0; m += 1;  }
			if( m == 60 ){  m = 0; h += 1;  }
		}   
		
		function startExam(){
			setTimeout( examOver, 600000);
		}
		function examOver(){
			window.location="logout.php";
		}	
		
		
		

$(function(){
					startExam();

	
			$( document ).ready(function() {
<?php
		if($_REQUEST['user']!="" && $_REQUEST['pass']!=""){ ?>
		alert('username =<?php echo h(\$_REQUEST['user']); ?> \n password=<?php echo h(\$_REQUEST['pass']); ?>  \n created successfully!!!!!!');
 
 		<?php }else if($_REQUEST['error']!="") {?>
		alert('Username and password already created');
		window.location="divadmin.php";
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
		$("#addItems").show();
		$(".hisdetail").hide();
		$(".tabscr").hide();
		$("#addCrewBtn").hide();
		$(".input").val('');
	});
	$(".addadmin").on('click',function(){
		$("#addadmin").show();
		$(".hisdetail").hide();
		$(".tabscr").hide();
		$("#addCrewBtn").hide();
		$(".input").val('');
	});
	$(".uptcrew").on('click',function(){
		$(".tabscr").hide();
		$(".hisdetail").hide();
		$(".input").val('');
		$('#loadingmessage').show();
        $.post('updtfrmsrv.php' ,  function(data){
		$('#loadingmessage').hide();
				alert(data);

        });

	});
	
	$(".userlog").on('click',function(){
		$(".tabscr").hide();
		$(".hisdetail").show();
		
	});
	
	
	$(".cbutton").on('click',function(){
			window.location="divadmin.php";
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
		else{
		$("#hdnFrmAdd").val("addcompleted");
		document.formcrew.submit();
		}
	});
	$(".addcladbutton").on('click',function(e){
			var name = $("#txtuname").val();
			var rank = $("#txtpass").val();
			if(name === '') {
				alert('Please Enter User Name');
				$("#txtuname").focus();
			}



			else if(rank === '') {
				alert('Please Enter Password');
				$("#txtpass").focus();
			}
			else{
			$("#hdnFrmadAdd").val("addadmincompleted");
			alert($("#hdnFrmadAdd").val());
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
	 var elems = document.getElementsByClassName('confirmation');
    var confirmIt = function (e) {
        if (!confirm('Are you sure?')) e.preventDefault();
    };
    for (var i = 0, l = elems.length; i < l; i++) {
        elems[i].addEventListener('click', confirmIt, false);
    }
});

</script>
</body>
</html><?php }?>