<?php
// ============================================================================
// SECURITY WARNING: This file requires additional manual security review
// The following items need to be addressed:
// 1. Convert all SQL queries to use parameterized statements
// 2. Wrap all output in h() or attr() functions to prevent XSS
// 3. Sanitize all file uploads with sanitize_filename()
// 4. Add CSRF protection to all forms
// See SECURITY_FIXES.md for detailed instructions
// ============================================================================

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$uname=$_SESSION["name"];
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$date = date('Y-m-d H:i:s');

function get_appname($val){
$conn=estDBConnForcontinentalwhoswho();
	$selQry7="select app_tr from ".APPTRAIN." where stat='A'  and app_tr_id=$val  ";
	$query7=showDBData( $conn, $selQry7 );
	if($query7[0]['app_tr']!=''){
		return $query7[0]['app_tr'];
	}else{
		return null;
	}
}

if(isset($_REQUEST["hdnFrmadAdd"]) && $_REQUEST["hdnFrmadAdd"]=="addadmincompleted"){

				$selQry220="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type in ('2','3') ";
				$query220=showDBData( $conn, $selQry220 );
				$vod_arr=array();
				for($vk=0;$vk<count($query220);$vk++){
					$vod_arr[]=$query220[$vk]['vod_id'];
				
				}
				
				$selQry290="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type='1' ";
				$query290=showDBData( $conn, $selQry290 );
				if($query290[0]['c_id']!=""){
					$sql ="delete  from  ".VODTR." where c_id='".$_REQUEST['id']."' and v_type='1' ";
					$query1=sqlsrv_query($conn,$sql);
				}
				if($_REQUEST['option12']!=""){
					foreach ($_REQUEST['option12'] as $selectedlevel){
					//echo $selectedlevel;
					if(!in_array($selectedlevel,$vod_arr)){
					$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
					$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel,$_SESSION["name"],$date,"1" );
						if (!sqlsrv_query($conn, $insqry, $var) )
						 {
							die('Error: ' . sqlsrv_errors());
						 }
					}
					}
				}
				if($_REQUEST['option13']!=""){
					foreach ($_REQUEST['option13'] as $selectedlevel1){
						if($_REQUEST['option12']==""){
							if(!in_array($selectedlevel1,$vod_arr)){
							$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
							$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date ,"1");
							if (!sqlsrv_query($conn, $insqry, $var) )
								 {
									die('Error: ' . sqlsrv_errors());
								 }
							}
						}
						else if( !in_array($selectedlevel1,$_REQUEST['option12'])){
							if(!in_array($selectedlevel1,$vod_arr)){

						$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
						$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date,"1" );
						if (!sqlsrv_query($conn, $insqry, $var) )
							 {
								die('Error: ' . sqlsrv_errors());
							 }
						}
						}
					}
				}
}


if(isset($_REQUEST["hdnFrmadAdd"]) && $_REQUEST["hdnFrmadAdd"]=="addadmincompleted1"){

				$selQry220="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type in ('1','3') ";
				$query220=showDBData( $conn, $selQry220 );
				$vod_arr=array();
				for($vk=0;$vk<count($query220);$vk++){
					$vod_arr[]=$query220[$vk]['vod_id'];
				
				}
				//echo "vijay";
				$selQry290="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type='2'  ";
				$query290=showDBData( $conn, $selQry290 );
				if($query290[0]['c_id']!=""){
					 $sql ="delete  from  ".VODTR." where c_id='".$_REQUEST['id']."' and v_type='2' ";
					$query1=sqlsrv_query($conn,$sql);
				}
				if($_REQUEST['option12']!=""){
					foreach ($_REQUEST['option12'] as $selectedlevel){
					//echo $selectedlevel;
					if(!in_array($selectedlevel,$vod_arr)){
					$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
					$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel,$_SESSION["name"],$date,"2" );
						if (!sqlsrv_query($conn, $insqry, $var) )
						 {
							die('Error: ' . sqlsrv_errors());
						 }
					}
					}
				}
				if($_REQUEST['option13']!=""){
					foreach ($_REQUEST['option13'] as $selectedlevel1){
						if($_REQUEST['option12']==""){
							if(!in_array($selectedlevel1,$vod_arr)){
							$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
							$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date ,"2");
							if (!sqlsrv_query($conn, $insqry, $var) )
								 {
									die('Error: ' . sqlsrv_errors());
								 }
								 }
						}
						else if( !in_array($selectedlevel1,$_REQUEST['option12'])){
							if(!in_array($selectedlevel1,$vod_arr)){
						$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
						$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date,"2" );
						if (!sqlsrv_query($conn, $insqry, $var) )
							 {
								die('Error: ' . sqlsrv_errors());
							 }
							 }
						}
					}
				}
}


if(isset($_REQUEST["hdnFrmadAdd"]) &&  $_REQUEST["hdnFrmadAdd"]=="addadmincompleted2"){

				$selQry220="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type in ('1','2') ";
				$query220=showDBData( $conn, $selQry220 );
				$vod_arr=array();
				for($vk=0;$vk<count($query220);$vk++){
					$vod_arr[]=$query220[$vk]['vod_id'];
				
				}
				//echo "vijay";
				$selQry290="select  * from ".VODTR."   where c_id='".$_REQUEST['id']."' and v_type='3'  ";
				$query290=showDBData( $conn, $selQry290 );
				if($query290[0]['c_id']!=""){
					 $sql ="delete  from  ".VODTR." where c_id='".$_REQUEST['id']."' and v_type='3' ";
					$query1=sqlsrv_query($conn,$sql);
				}
				if($_REQUEST['option12']!=""){
					foreach ($_REQUEST['option12'] as $selectedlevel){
					//echo $selectedlevel;
					if(!in_array($selectedlevel,$vod_arr)){
					$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
					$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel,$_SESSION["name"],$date,"3" );
						if (!sqlsrv_query($conn, $insqry, $var) )
						 {
							die('Error: ' . sqlsrv_errors());
						 }
					}
					}
				}
				if($_REQUEST['option13']!=""){
					foreach ($_REQUEST['option13'] as $selectedlevel1){
						if($_REQUEST['option12']==""){
							if(!in_array($selectedlevel1,$vod_arr)){
							$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
							$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date ,"3");
							if (!sqlsrv_query($conn, $insqry, $var) )
								 {
									die('Error: ' . sqlsrv_errors());
								 }
								 }
						}
						else if( !in_array($selectedlevel1,$_REQUEST['option12'])){
							if(!in_array($selectedlevel1,$vod_arr)){
						$insqry="insert into ".VODTR." (c_id,adm_id,vod_id,add_by,add_on,v_type) values (?,?,?,?,?,?) ";
						$var = array( $_REQUEST['id'],$_SESSION["SESS_ADMIN_ID"],$selectedlevel1,$_SESSION["name"],$date,"3" );
						if (!sqlsrv_query($conn, $insqry, $var) )
							 {
								die('Error: ' . sqlsrv_errors());
							 }
							 }
						}
					}
				}
}




if(isset($_REQUEST["hdnFrmEdt"]) && $_REQUEST["hdnFrmEdt"]=="editcompleted"){
	$cname=$_REQUEST["txteditremark"];
//			 $selqry77="delete  from  ".REMARKS ."  where c_id='".$_REQUEST['id']."' and add_by='".$_SESSION['name']."'   ";
//			 $query77=sqlsrv_query( $conn, $selqry77 );
	
			$insqry="update  ".REMARKS."  set remarks=(?),m_on=(?),stat=(?) where id='".$_REQUEST['hdnFrmEdit']."'  ";
			$var = array($cname,$date,"U");
			//$insqry1="insert into Competency.dbo.cpt_login_detail (username,pasword,usertype) values (?,?,?) ";
			//$var1 = array($cname, $cdc,"user");

            if (!sqlsrv_query($conn, $insqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
			//echo $insqry;
                 }
			$selqry3="select a.remarks,c.crew_name,c.cdc_no,a.add_by as aname,a.m_on from  ".REMARKS." as a , ".CREWDETAILS." as c  where  a.c_id='".$_REQUEST['id']."' and a.c_id=c.c_id and a.stat!='D'     ";
			$query3=showDBData( $conn, $selqry3 );
			
			?><style>
			.addremark {
				display:none;				
			}
			
			</style><?php
}

if(isset($_REQUEST["hdnFrmAdd"]) && $_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$cname=$_REQUEST["txtremark"];
//			 $selqry77="delete  from  ".REMARKS ."  where c_id='".$_REQUEST['id']."' and add_by='".$_SESSION['name']."'   ";
//			 $query77=sqlsrv_query( $conn, $selqry77 );
	
			$insqry="insert into ".REMARKS." (c_id,remarks,add_by,add_on,m_on,s_on,stat) values (?,?,?,?,?,?,?) ";
			$var = array( $_REQUEST['id'],$cname,$_SESSION["name"],$date,$date,$date,'I' );
			//$insqry1="insert into Competency.dbo.cpt_login_detail (username,pasword,usertype) values (?,?,?) ";
			//$var1 = array($cname, $cdc,"user");

            if (!sqlsrv_query($conn, $insqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
			//echo $insqry;
                 }
			$selqry3="select a.remarks,c.crew_name,c.cdc_no,a.add_by as aname,a.m_on from  ".REMARKS." as a , ".CREWDETAILS." as c  where  a.c_id='".$_REQUEST['id']."' and a.c_id=c.c_id  and a.stat!='D'    ";
			$query3=showDBData( $conn, $selqry3 );
			
			?><style>
			.addremark {
				display:none;				
			}
			
			</style><?php
}

	 $selqry3="select a.id,a.remarks,c.crew_name,c.cdc_no,a.add_by as aname,a.m_on from  ".REMARKS." as a , ".CREWDETAILS." as c  where  a.c_id='".$_REQUEST['id']."' and a.c_id=c.c_id  and a.stat!='D'     ";
	 $query3=showDBData( $conn, $selqry3 );
	
	 $selqry4="select tr_name from  ".TRAINING ."  where stat='A'   ";
	 $query4=showDBData( $conn, $selqry4 );
	 
	$selqry35="select a.vod_code,a.vod_name,b.add_by,a.vod_id,b.v_type from ".VODMT."  a left join ".VODTR." b on a.vod_id=b.vod_id where b.c_id='".$_REQUEST['id']."'  ";	
	$query35=showDBData( $conn, $selqry35 );
	$val_arr=array();
	$val_arr1=array();
	for($km=0;$km<count($query35);$km++){
		$val_arr[]=$query35[$km]['vod_code']."---->".$query35[$km]['vod_name'];
		$val_arr1[$query35[$km]['vod_id']]=$query35[$km]['v_type'];
	}
	$level= implode(",\n",$val_arr);
//$level1= implode(",",$val_arr1);
//print_r($val_arr1);

	$selqry40="select tr_id from ".APPTRAINNEEDCUM."  where c_id='".$_REQUEST['id']."'  ";	
	$query40=showDBData( $conn, $selqry40 );
	$app_val=explode(',',$query40[0]['tr_id']);
	//echo count($app_val);
	if($query40[0]['tr_id']!=''){
		for($ijk=0;$ijk<count($app_val);$ijk++){
			$val_app[]=get_appname($app_val[$ijk]);
		}
		$level_app= implode(",\n",$val_app);
	}



$selQry45="SELECT
distinct c.a_id,c.testname
  FROM ".ORALTESTANS." a left join ".ORALTEST." b on a.rqus_id=b.rqus_id left join  ".AREAS." c on b.a_id=c.a_id where a.c_id='".$_REQUEST['id']."' and a.ans<7.50
  
  Union 
  
  SELECT  distinct c.a_id,c.testname FROM ".WRANS." a left join ".WRQUS."  b on a.qus_id=b.qus_id     left join ".AREAS." c  on b.a_id=c.a_id    where a.c_id='".$_REQUEST['id']."'  and a.ans!='Y' and c.a_id is not null";
$query45=showDBData( $conn, $selQry45 );
  
	 
$selQry44="SELECT
distinct e.vod_id,e.vod_code,e.vod_name
  FROM ".ORALTESTANS." a left join ".ORALTEST." b on a.rqus_id=b.rqus_id left join  ".AREAS." c on b.a_id=c.a_id left join ".VODAREA." d on c.a_id=d.area_id left join ".VODMT." e on d.vod_id=e.vod_id where a.c_id='".$_REQUEST['id']."' and a.ans<7.50 and c.a_id is not null and e.vod_code is not null
  
  Union 
  
  SELECT  distinct e.vod_id,e.vod_code,e.vod_name  FROM ".WRANS." a left join ".WRQUS."  b on a.qus_id=b.qus_id     left join ".AREAS." c  on b.a_id=c.a_id  left join ".VODAREA." d on c.a_id=d.area_id left join ".VODMT." e on d.vod_id=e.vod_id  where a.c_id='".$_REQUEST['id']."'  and a.ans!='Y' and c.a_id is not null and e.vod_code is not null
  ";
$query44=showDBData( $conn, $selQry44 );
for($vkcount=0;$vkcount<count($query44);$vkcount++){
	$vkval_arr[]=$query44[$vkcount]['vod_id'];

}

//print_r($vkval_arr);
$vk_val=implode(',',$vkval_arr);

if($vk_val!=''){
$selQry299="select  * from ".VODMT."   where stat='A' and vod_id not in  ($vk_val) ";
$query299=showDBData( $conn, $selQry299 );
}else{
$selQry299="select  * from ".VODMT."   where stat='A' and vod_id not in  ('$vk_val') ";
$query299=showDBData( $conn, $selQry299 );
}

$selQry300="select  top 1 a.crew_name,a.lastname,b.rank,b.tr_id,b.dept dt from ".CREWDETAILS."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id ='".$_REQUEST['id']."' ";
$query300=showDBData( $conn, $selQry300 );

  $selQry421="SELECT  distinct a.type,c.name  FROM ".TRAININGMATRIX." a  left join   ".TRAININGMATRIXDETAIL." b  on a.cr_id=b.p_id left join  ".TRAININGTYPE." c on a.type=c.s_name where a.rnk_id='".$query300[0]['tr_id']."'  and a.type!='C' and a.type!='P' and a.type!='N' order by a.type asc";
$query421=showDBData( $conn, $selQry421 );
  
	 
?>


<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>
<script type="text/javascript" src="htmlEditor/scripts/jquery-1.3.2.js"></script>
<script type="text/javascript" src="htmlEditor/scripts/jHtmlArea-0.7.5.js"></script>
<link rel="Stylesheet" type="text/css" href="htmlEditor/style/jHtmlArea.css" />
	
	
<title>Competency</title>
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
   width:100%;
   bottom:0;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
}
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
.ortest{
	top:60;
	bottom:2;
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
	background:#F9F5F6;
	height:85vh;
	position:absolute;
	overflow-y:scroll;

}
.ortest2{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
	margin-top:2%;
	margin-bottom:2%;
	background:#F5E6E7;
}
.ortest1{
	margin-bottom:1%;
	height:80%;	
}
.orhead{
	margin-top:1%;
	text-align:center;	
	color:#FBF7F7;
}
.addremark{
	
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
.multiselect {
    width:80%;
    height:18em;
    border:solid 1px #c0c0c0;
    overflow:auto;
}
 
.multiselect label {
    display:block;
}
 
.multiselect-on {
    color:#ffffff;
    background-color:#000099;
}
#parent {
    overflow: hidden;
    border: 1px solid red
}
.right {
    width: 46%;
    float: left;
    height:20em;
    background: #888;
}
.left {
    width:54%;
    float: left;
    height:20em;
    overflow: hidden;
    background: #ccc
}
.oddRow {
            margin-top: 5px;
            background-color: #FF0000;
        }

.evenRow{
            margin-top: 5px;
            background-color: #9FFF9D;
        }
.oddevenRow {
            margin-top: 5px;
            background-color: #FF9900;
}
.editremark{	
 display: none;
 }

</style>

<script language="javascript" type="text/javascript">
$(function(){

	$('.rebutton').on('click',function(){
		$('.ortest1').hide();
		$('.rebutton').hide();
		$('.orhead').hide();
		$('.rebutton').hide();
		$('.trbutton').hide();
		$('.tmbutton').hide();
		$('.addremark').show();
		$('.addtr').hide();
	});
	
	$('.trbutton').on('click',function(){
		$('.ortest1').hide();
		$('.rebutton').hide();
		$('.orhead').hide();
		$('.tmbutton').hide();
		$('.trbutton').hide();
		$('.addtrain').show();
		$('.addtr').hide();
	});
	$('.tmbutton').on('click',function(){
		$('.ortest1').hide();
		$('.rebutton').hide();
		$('.orhead').hide();
		$('.tmbutton').hide();
		$('.trbutton').hide();
		$('.addtrain').hide();
		$('.addtr').show();
		
	});
	
	$('.tr1').on('click',function(){
		var txt = $.trim($(this).text());
		var box = $(".txtre");
		box.val(box.val() + txt +',');		
	
	});
	$(".addbutton").on('click',function(e){
		var name = $(".txtre").val();
		//alert(name);
		if(name === '') {
			alert('Please Enter Remark');
			$(".txtre").focus();
		}else{
			$("#hdnFrmAdd").val("addcompleted");
			//alert($("#hdnFrmAdd").val());
			document.formcrew.submit();
		}
	});
	$(".editbutton").on('click',function(e){
		var name1 = $(".txteditremark").val();
		if(name1 === '') {
			alert('Please Enter Remark');
			$(".txteditremark").focus();
		}else{
			$("#hdnFrmEdt").val("editcompleted");
			//alert($("#hdnFrmAdd").val());
			document.formcrew.submit();
		}
	});
	
	$(".closebutton").on('click',function(e){
	location.reload();	
	});
	

});



</script>
<script type="text/javascript">

		function pop1(div,value) {
			$(".remrk").hide();
			cId = value;
			document.getElementById(div).style.display = 'block';
			
			$.ajax({
				url : "editremarkdetails.php",
				data : { "cId":cId},
				type : "POST",
				datatype: "json",
				success: function(data){
					//alert(data);
					var returnedData = JSON.parse(data);
					//alert(returnedData.fname);
					$("#txteditremark").val(returnedData.remark);
					$("#hdnFrmEdit").val(returnedData.id);
					
				}
			});


		}
		
		
		function pop2(value,id,name) {
			cId = value;
			Id=id;
			Name=name;
				//alert(Name);
			$.ajax({
				url : "delremarkdetails.php",
				data : { "cId":cId},
				type : "POST",
				datatype: "json",
				success: function(data){
					window.location="remarkpage.php?id="+Id+"&name="+Name+"";
					
				}
			});


		}
		

</script>
</head>
<body >

    <header>
            <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
            <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
            <table  class="tab "width="81%"  border="0" height="20" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
            <tr>
            <td width="9%" align="right" ><img src="images/cm.jpg" width="255" height="34" class="cimg" /></td>
            <td width="2%" align="right" >&nbsp;</td>  
            <td width="42%" ><b><?php echo $query300[0]['crew_name'].$query300[0]['lastname']; ?> | <?php echo $query300[0]['rank']; ?></b></td>        
            <td width="1%" height="26" align="left" ></td>
            <td width="1%" height="26" align="left" ></td>
            <td width="20%"  align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
            <td width="21%" align="right" style="padding-right:10px;" class="logotitle"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>
            </tr>
            </table>
            </form>
    </header>
        	<div class="orhead">Remarks</div>

	<div class="ortest">
        <div class="editremark" id="editremark" >
			<div>
			<?php  $i=1;  for ($vjcount=0;$vjcount<count($query4);$vjcount++)   { ?>
			<button class="tr1" value="<?php echo attr($query4[$vjcount]['tr_name']); ?>"><?php echo $query4[$vjcount]['tr_name'];?></button>
			<?php $i++;} ?>
			</div>
        <form  id="formeditcrew" name="formeditcrew" method="post">
  <?php echo csrf_field(); ?>
        <input type="hidden" name="hdnFrmEdt" id="hdnFrmEdt" />
        <input type="hidden" name="hdnFrmEdit" id="hdnFrmEdit" />
            <div align="left" style="padding-top:30px;"> Remark: </div>
            <div> <textarea style="width:99%" name="txteditremark" rows="10" id="txteditremark" class="txteditremark"></textarea> </div>
            <div align="center"><input type="submit" class="editbutton" value="Update"><input type="submit" class="closebutton" value="Close"></div>
        </form>
        </div>
		<div class="remrk">
			<div>
				<button class="rebutton">Add Remark</button> &nbsp;  <button class="trbutton">Requried CBT Trainings</button>  <a href="esheet.php?id=<?php echo h(\$_REQUEST['id']);?>&name=<?php echo h(\$_REQUEST['name']);?>&dt=<?php echo $query300[0]['dt']; ?>"><button class="ebutton">Functions & Area</button></a> 
			</div> 
			<div class="ortest1" >
				<?php  $i=1;  if($query3[0]['remarks']!='') { for ($kjcount=0;$kjcount<count($query3);$kjcount++)   { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;">Remarks: <br>
						<textarea style="width:99%"  readonly="readonly"><?php echo $query3[$kjcount]['remarks']; ?></textarea>
					</div>
					<div>
						By <?php echo $query3[$kjcount]['aname']; ?>  &nbsp; <?php if($query3[$kjcount]['m_on']!='') { echo date_format($query3[$kjcount]['m_on'], 'd-M-Y H:i:s'); } ?>  &nbsp;  <?php if($query3[$kjcount]['aname']==$_SESSION['name']) { ?><a  href="javascript:;" class="buttupt" onClick="pop1('editremark',<?php echo $query3[$kjcount]['id']; ?>)"><button>Edit</button></a> &nbsp;  <a  href="javascript:;"  onClick="pop2(<?php echo $query3[$kjcount]['id']; ?>,<?php echo h(\$_REQUEST['id']);?>,'<?php echo h(\$_REQUEST['name']);?>')" ><button class="buttdel">Delete</button></a> <?php } ?>
					</div>
				</div>
				<?php $i++; } } else { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;" align="center">
						No Remarks....
					</div>
				</div>
				<?php }?>
				<?php if ($level!='---->') { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;">Recommended Trainings : <br>
						<textarea style="width:99%;" rows="10"  readonly="readonly"><?php echo $level; ?></textarea>
					</div>
					<div>
						&nbsp;
					</div>
				</div>
				<?php } else { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;" align="center">
						No Recommended Trainings....
					</div>
				</div>
				<?php }?>
				<?php if ($level_app!='') { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;">Appraisal Trainings : <br>
						<textarea style="width:99%;" rows="10" readonly="readonly" ><?php echo $level_app; ?></textarea>
					</div>
					<div>
						&nbsp;
					</div>
				</div>
				<?php } else { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;" align="center">
						No Appraisal Trainings....
					</div>
				</div>
				<?php }?>
				
			</div>
		</div>
		
        <div class="editremark" style="display:none">
			<div>
			<?php  $i=1;  for ($vjcount=0;$vjcount<count($query4);$vjcount++)   { ?>
			<button class="tr1" value="<?php echo attr($query4[$vjcount]['tr_name']); ?>"><?php echo $query4[$vjcount]['tr_name'];?></button>
			<?php $i++;} ?>
			</div>
        <form  id="formeditcrew" name="formeditcrew" method="post">
  <?php echo csrf_field(); ?>
        <input type="hidden" name="hdnFrmEdit" id="hdnFrmEdit" />
            <div align="left" style="padding-top:30px;"> Remark: </div>
            <div> <textarea style="width:99%" name="txteditremark" rows="10" id="txteditremark" class="txteditremark"></textarea> </div>
            <div align="center"><input type="submit" class="editbutton" value="Add"><input type="submit" class="closebutton" value="Close"></div>
        </form>
        </div>
		
        <div class="addremark" style="display:none">
			<div>
			<?php  $i=1;  for ($vjcount=0;$vjcount<count($query4);$vjcount++)   { ?>
			<button class="tr1" value="<?php echo attr($query4[$vjcount]['tr_name']); ?>"><?php echo $query4[$vjcount]['tr_name'];?></button>
			<?php $i++;} ?>
			</div>
        <form  id="formcrew" name="formcrew" method="post">
  <?php echo csrf_field(); ?>
        <input type="hidden" name="hdnFrmAdd" id="hdnFrmAdd" />
            <div align="left" style="padding-top:30px;"> Remark: </div>
            <div> <textarea style="width:99%" name="txtremark" rows="10" id="txtremark" class="txtre"></textarea> </div>
            <div align="center"><input type="submit" class="addbutton" value="Add"><input type="submit" class="closebutton" value="Close"></div>
        </form>
        </div>
		
        <div class="addtr" style="display:none">
        <form  id="formcrew" name="formcrew" method="post">
  <?php echo csrf_field(); ?>
        <input type="hidden" name="hdnFrmAdd" id="hdnFrmAdd" />
            <div align="left" style="padding-top:30px;"> Training Matrix: </div>
            <div class="cat"> 
			<?php for($vm1count=0;$vm1count<count($query421);$vm1count++){ ?>
					<br><br><label><b><?php echo $query421[$vm1count]['name'];?></b></label><br><br>
					<?php
					
					 $selQry422="SELECT  a.cr_id crd,b.title  FROM ".TRAININGMATRIX." a  left join   ".TRAININGMATRIXDETAIL." b  on a.cr_id=b.p_id  where a.rnk_id='".$query300[0]['tr_id']."'  and a.type='".$query421[$vm1count]['type']."' ";
					$query422=showDBData( $conn, $selQry422 );
					
						for ($vmcount=0;$vmcount<count($query422);$vmcount++)   {?>
				<label><input type="checkbox" id="trmr" name="trmr[]" value="<?php echo attr($query422[$vmcount]['crd']); ?>" ><?php echo $query422[$vmcount]['title']; ?></label>
			<?php } }?>	
			</div>
            <div align="center"><input type="submit" class="addtrng" value="Add"><input type="submit" class="closebutton" value="Close"></div>
        </form>
        </div>
		
		<form class="formadmin" id="formadmin" name="formadmin" method="post" >
  <?php echo csrf_field(); ?>
		<input type="hidden" name="hdnFrmadAdd" id="hdnFrmadAdd" />
			<div class="addtrain" style="display:none">
				<div>Weak Area :</div>
				<div>
				<textarea style="width:90%" rows="8"  readonly="readonly"><?php for($kjcount=0;$kjcount<count($query45);$kjcount++) { $i=$kjcount+1; echo $i.")".$query45[$kjcount]['testname']."&nbsp;"; } ?></textarea>
				
				</div>
				<div id="parent">
					<div class="left">
						<div>Recommended Trainings :</div>
						<div class="multiselect">
						<?php if($query44[0]['vod_code']!=''){ 
							for($kcount=0;$kcount<count($query44);$kcount++) { ?>
							<label <?php if($val_arr1[$query44[$kcount]['vod_id']]==1){ ?> class="oddRow" <?php }else if($val_arr1[$query44[$kcount]['vod_id']]==2){?> class="evenRow" <?php } elseif($val_arr1[$query299[$kjcount]['vod_id']]==3) { ?> class="oddevenRow"  <?php } ?>><input type="checkbox" name="option12[]"  value="<?php echo attr($query44[$kcount]['vod_id']); ?>" <?php if(array_key_exists($query44[$kcount]['vod_id'],$val_arr1) ){?>  checked="checked" <?php } ?>/><?php echo $query44[$kcount]['vod_code']." _ ".$query44[$kcount]['vod_name']; ?> </label>
						<?php } }?>
						</div>
					</div>
					<div class="right">
						<div>All Trainings :</div>
						<div class="multiselect">
						<?php for($kjcount=0;$kjcount<count($query299);$kjcount++) { ?>
							<label  <?php if($val_arr1[$query299[$kjcount]['vod_id']]==1){ ?> class="oddRow" <?php }else if($val_arr1[$query299[$kjcount]['vod_id']]==2){?> class="evenRow" <?php } elseif($val_arr1[$query299[$kjcount]['vod_id']]==3) { ?> class="oddevenRow"  <?php  }?>><input type="checkbox" name="option13[]"  value="<?php echo attr($query299[$kjcount]['vod_id']); ?>" <?php if(array_key_exists($query299[$kjcount]['vod_id'],$val_arr1)){?>  checked="checked" <?php } ?>/><?php echo $query299[$kjcount]['vod_code']." _ ".$query299[$kjcount]['vod_name']; ?></label>
						<?php } ?>
						</div>
					</div>
				</div>
				<div align="center"><input type="submit" class="addcladbutton2" value="Re-evaluation" style="background-color:#FF9900">&nbsp;<input type="submit" class="addcladbutton" value="Pre Joining" style="background-color:#FF0000">&nbsp;<input type="submit" class="addcladbutton1" value="Onboard" style="background-color:#00FF00">&nbsp;<input type="submit" class="closebutton" value="Close" style="background-color:#FFFF00"></div>
			</div>
        </form>
		
    </div>
    <footer>
        <div id="footer" align="center" style="margin-top:2%">© 2015 Synergy Group. All rights reserved. </div>
    </footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script  type="text/javascript">
jQuery.fn.multiselect = function() {
    $(this).each(function() {
        var checkboxes = $(this).find("input:checkbox");
        checkboxes.each(function() {
            var checkbox = $(this);
            // Highlight pre-selected checkboxes
            if (checkbox.prop("checked"))
                    checkbox.parent().addClass("multiselect-on");
 
            // Highlight checkboxes that the user selects
            checkbox.click(function() {
                if (checkbox.prop("checked"))
                    checkbox.parent().addClass("multiselect-on");
                else
                    checkbox.parent().removeClass("multiselect-on");
            });
        });
    });
};
$(function() {
     $(".multiselect").multiselect();
});
	$(".addcladbutton").on('click',function(e){
			$("#hdnFrmadAdd").val("addadmincompleted");
			document.formadmin.submit();
	});	
	$(".addcladbutton1").on('click',function(e){
			$("#hdnFrmadAdd").val("addadmincompleted1");
			document.formadmin.submit();
	});	
	$(".addcladbutton2").on('click',function(e){
			$("#hdnFrmadAdd").val("addadmincompleted2");
			document.formadmin.submit();
	});	
	$(".addtrng").on('click',function(e){
			$("#hdnFrmadAdd").val("addtraining");
			document.formadmin.submit();
	});	
	
	
	
	
</script>
</body>
</html>
