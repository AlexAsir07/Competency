Id,FirstName,MiddleName,LastName,Code,RankName,DateofBirth,PlaceOfBirth,CountryName,Remarks,CrewImage,CrewAge,CurrentStatus,CrewinVessel,ReferedPerson



SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.result FROM
 (select top 5000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.result from cm.dbo.cpt_crew_detail as t1 join cm.dbo.cpt_rank_master as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !=''  order by t1.c_id asc
 ) a
union
SELECT b.c_id,b.crew_id,b.crew_name,b.vessel,b.DOJ,b.rank,b.cdc_no,b.id,b.result FROM
 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.result from cm.dbo.cpt_crew_view as t1 join cm.dbo.cpt_rank_master as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !=''  order by t1.c_id asc
 ) b  


<?php
error_reporting(0);
include "demo/includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
 $sql ="select distinct usertype from ".LOGINDETAILS." where c_id='".$_SESSION["SESS_ADMIN_ID"]."' ";
 $query=showDBData($conn,$sql);
if($query[0]['usertype']!='admin'){
	header("Location:demo/index.php");
}else{
$wConditon="";
if($_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$cname=$_REQUEST["txtname"];
	$rank=$_REQUEST["txtrank"];
	$cdc=$_REQUEST["txtcdc"];
		$selQry1="select c_id from ".CREWDATA." where cdc_no =? /* Param: $cdc */ ";
		$query1=showDBData( $conn, $selQry1 );
		if( $query1[0]['c_id']!="") {
			$serr="The Crew Detail is Already Given !!!!!!";
			
		}else{
			$insqry="insert into ".CREWDATA." (crew_name,Rank,cdc_no,usertype) values (?,?,?,?) ";
			$var = array($cname, $rank, strtoupper($cdc),'user');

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
			$sname=$_REQUEST["txtname"];
			if($_REQUEST["txtname"]!=""){
				$wConditon.=" and ( t1.crew_id like '%".$_REQUEST["txtname"]."%'";
			}
			if($_REQUEST["txtname"]!=""){
				$wConditon.=" or t1.crew_name like '%".$_REQUEST["txtname"]."%'";
			}
			if($_REQUEST["txtname"]!=""){
				$wConditon.=" or t1.vessel like '%".$_REQUEST["txtname"]."%'";
			}
			if($_REQUEST["txtname"]!=""){
				$wConditon.=" or t1.cdc_no like '%".$_REQUEST["txtname"]."%'";
			}
			if($_REQUEST["txtname"]!=""){
				$wConditon.=" or t1.Rank like '%".$_REQUEST["txtname"]."%' ) ";
			}
			
		}
}
$uname=$_SESSION["name"];
if($_REQUEST["name"]!=""){
	$sname=$_REQUEST["name"];
	if($_REQUEST["name"]!=""){
		$wConditon.=" and ( t1.crew_id like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.crew_name like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.vessel like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.cdc_no like '%".$_REQUEST["name"]."%'";
	}
	if($_REQUEST["name"]!=""){
		$wConditon.=" or t1.Rank like '%".$_REQUEST["name"]."%' ) ";
	}
}

$selQry="SELECT a.c_id,a.crew_id,a.crew_name,a.vessel,a.DOJ,a.rank,a.cdc_no,a.id,a.result FROM
 (select top 50000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.result from ".CREWVIEW." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
 ) a
union
SELECT b.c_id,b.crew_id,b.crew_name,b.vessel,b.DOJ,b.rank,b.cdc_no,b.id,b.result FROM
 (select top 5000 t1.c_id,t1.crew_id,t1.crew_name,t1.vessel,t1.DOJ,t11.rank,t1.cdc_no,t11.id,t1.result from ".CREWDATA." as t1 join ".RANKMASTER." as t11 on t1.Rank=t11.id where t1.usertype!='admin' and t1.c_id !='' $wConditon  order by t1.c_id asc
 ) b";
$query=showDBData( $conn, $selQry );

$selQry2="select id,rank from ".RANKMASTER." where stat='A' ";
$query2=sqlsrv_query( $conn, $selQry2 );
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
<title>Untitled Document</title>
<style>
.himage{
	margin-top:5px;
}
.vtable{
	background-color:#B3AFAF;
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
	vertical-align:middle;
	height:39px;
	overflow:auto;

}
.gridcolor:hover{
	background-color:#8DC5F2;
}
.gridcolor td{
	text-align:left;
	vertical-align:middle;
	height:39px;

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
<?php if($_REQUEST["hdnFrmAdd"]=="addcompleted"){ ?>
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
	width="81%";
	height:75vh;
	overflow:auto;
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
.tabfix{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
}
</style>
<script language="javascript" type="text/javascript">
$(function(){
	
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
		if(searchText == '') {
			alert('        No Value to search \nPlease type something to search');
			$("#inputsearch").focus();
		}else{

		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
		}
	});
	$(".input").on('dblclick',function(e){		
		var searchText = $("#inputsearch").val();
		if(searchText === '') {
			alert('        No Value to search \nPlease type something to search');
			$("#inputsearch").focus();
		}else{
		document.frmProductSearch.hdnFrmAddAction.value="SearchFrmListing";
		document.frmProductSearch.submit();
		}
	});
	$(".addcrew").on('click',function(){
		$("#addItems").show();
		$(".vtable").hide();
		$("#addCrewBtn").hide();
		$(".input").val('');
	});
	$(".cbutton").on('click',function(){
			window.location="divadmin.php";
	});
	$(".closecrewbutton").on('click',function(){
			window.location="divadmin.php";
	});
	$(".addclcrewbutton").on('click',function(e){
		var name = $("#txtname").val();
		var rank = $("#txtrank").val();
		var cdc = $("#txtcdc").val();
		if(name === '') {
			alert('Please Enter Crew Name');
			$("#txtname").focus();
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
		alert($("#hdnFrmAdd").val());
		document.formcrew.submit();
		}
	});
	$(".divtest").on('click',function(e){
		var r=confirm('Are you want to generate a username and password');
		if(r==true){
				alert($(".ss").val())
		}else{
			
		}
	});
	 $("td[contenteditable=true]").blur(function(){
        var field_userid = $(this).attr("id") ;
        var value = $(this).text() ;
        $.post('ajax.php' , field_userid + "=" + value, function(data){

				alert(data);

        });
	 });
});

</script>


</head>
<body >
<header>
	    <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post" action="divadmin.php">
  <?php echo csrf_field(); ?>
   	    <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
        <table  class="tab "width="81%"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
        <tr>
        <td width="9%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
        <td width="35%" class="logotitle"><input type="search"  name="name" class="input" id="inputsearch" placeholder="Enter Crew Detail" value="<?php echo attr($sname); ?>"/></td>        
        <td width="3%" height="26" align="left" ><input type="button" class="sbutton" value="Search" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callsearch;"/></td>
        <td width="3%" height="26" align="left" ><input type="button" class="cbutton" value="Clear" style="height:20px; width:60px; background-color:#0A0358; border-color:#0A0358; color:#FFFFFF; font-weight:bold; cursor:pointer;" onClick="return callclear;"/></td>
        <td width="2%" align="right" class="logotitle"><img src="images/canstock23090219.jpg"  height="22" /></td>  
        <td width="25%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
        <td width="21%" align="right" style="padding-right:10px;" class="logotitle"><a href="demo/logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
        </tr>
        </table>
        </form>
</header>
<div id="addCrewBtn" style="height:25px;padding-top:2px;padding-right:9.5%;" align="right">
  <input type="button" class="addcrew" value="+Add New Crew"/>
</div>
<div >
	<?php   if( $query[0]['c_id']!="") {?>
    <div class="tabfix" >
    <table id="vtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
        <tr class="headcol" bgcolor="#F0F0F0">
            <td width="10%">Crew Code</td>
            <td width="10%">Crew name </td>
            <td width="10%">Vessel name </td>
            <td width="10%">Vessel type</td>
            <td width="10%">Rank</td>
            <td width="10%">CDC No</td>
            <td width="10%">Written</td>
            <td width="10%">Orals</td> 
            <td width="10%">Result</td>
            <td width="10%">Remarks</td>
        </tr>
    </table>
    </div>
    <div class="tabscr">
    <table id="rtable" class="vtable" width="100%"  align="center"   style="border:0.2px thin #F0F0F0;"  >
        <?php for($icount=0;$icount<count($query);$icount++) { ?>
        <tr bgcolor="#F0F0F0" class="gridcolor" >
            <td width="10%"><?php echo $query[$icount]['crew_id'];  ?></td>
            <td width="10%"><?php echo $query[$icount]['crew_name']; ?></td>
            <td width="10%"><?php echo $query[$icount]['vessel']; ?></td>
            <td width="10%"><?php echo $query[$icount]['vessel']; ?></td>
            <td width="10%"><?php echo $query[$icount]['rank']; ?></td>
            <td width="10%"><?php echo $query[$icount]['cdc_no']; ?></td>
            <?php  
			
			 $selqry3="select distinct  a.c_id from ".LOGINDETAILS." as a   where  a.c_id='".$query[$icount]['c_id']."' ";
			 $query3=showDBData( $conn, $selqry3 );
			 if($query3[0]['c_id']==""){ ?>
            <td><a href="usernamecreate.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname; ?>"><?php echo "Start Test"; ?></a></td>
            <td></td>	
            <td></td>
            <td></td>
			<?php  }else{ 
			 $selqry4="select distinct a.c_id a,b.c_id b  from ".LOGINDETAILS." as a  join ".WRANSCUM." as b on a.c_id=b.c_id  where a.c_id='".$query[$icount]['c_id']."' and a.usertype='user' ";
			 $query4=showDBData( $conn, $selqry4 );
			 if($query4[0]['a']==""){ ?>
            <td>Test Inprogresss</td>
            <td></td>	
            <td></td>
            <td></td>
			 <?php  }else{ 
			$selqry5="select count(b.test_id) as count,sum(cr_ans) as scr,sum(tot) as total,(select count(a.test_id)  from ".TESTMASTER." as a where a.rank in('0','".$query[$icount]['id']."') and a.stat='A' )as id from ".WRANSCUM." as b where b.c_id='".$query[$icount]['c_id']."' ";
			$query5=showDBData( $conn, $selqry5 );
			if($query5[0]['count']!=$query5[0]['id']){  ?>	
            <td>Test Inprogresss</td>
            <td></td>	
            <td></td>
            <td></td>
			<?php  }else{
			 $selqry6="select distinct a.c_id a,b.c_id b,c.c_id c  from ".LOGINDETAILS." as a  join ".WRANSCUM." as b on a.c_id=b.c_id  join  ".ORALTESTANS." as c on a.c_id=c.c_id where a.c_id='".$query[$icount]['c_id']."' and a.usertype='user' ";
			 $query6=showDBData( $conn, $selqry6 );
			 if($query6[0]['a']==""){ ?>
            <td><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2) ?>%</td>
            <td><a href="demo/oraltest.php?id=<?php echo $query[$icount]['c_id'];?>&rank=<?php echo $query[$icount]['id'];?>&name=<?php echo $sname; ?>"><?php echo "Start Test"; ?></a></td>	
            <td></td>
            <td></td>
			<?php  }else{
			 $selqry7="select ((sum(ans)*100)/sum(tot)) as per from ".ORALTESTANS." where c_id='".$query[$icount]['c_id']."' ";
			 $query7=showDBData( $conn, $selqry7 );
					 ?>
            <td><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=1&name=<?php echo $sname; ?>"><?php echo number_format(($query5[0]['scr']*100)/$query5[0]['total'],2) ?>%</a></td>
            <td><a href="viewpage.php?id=<?php echo $query[$icount]['c_id'];?>&test=2&name=<?php echo $sname; ?>"><?php echo number_format($query7[0]['per'],2) ?>%</a></td>	
            <td contenteditable="true" id="<?php echo "result:".$query[$icount]['c_id'];?>"><?php echo $query[$icount]['result']; 
			 ?></td>
            <td align="center" valign="middle"><a href="remarkpage.php?id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo $sname ?>"><img src="images/remark1.jpg" width="10%" height="30px"></a></td>
            <?php }}} }?>	
        </tr><?php } ?>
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
            	<td width="25%" style="color:black;font-weight:bold">Crew Name</td>
                <td width="75%"><input class="txtadd" id="txtname" name="txtname" type="text" value="<?php echo attr($cname); ?>"  required /></td>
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
            	<td colspan="2" align="left"><input type="button" class="addclcrewbutton" value="Add" style="margin-left:25%; height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;" />&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" class="closecrewbutton" value="Close" style="margin-left:10%;height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;""/></td>
            </tr>
        </table>
        </form>
    </div>
    </center>
</div>
<footer>
	<div id="footer" align="center" style="margin-top:2%"><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
</footer>
</body>
</html><?php }?>