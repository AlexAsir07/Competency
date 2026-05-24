<?php
error_reporting(0);
include "includes/common.php";
$time = date('H:i:s');
$te_arr = array(16,17,24,42,65,68);
$dc_arr = array(12,63,64);
$mrank_arr=array(4,5,6,10,11,26,33);

$test_arr=array(4,3);
$test_id=7;
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$val=rand(1,1);

$selQry11="select  b.lvl_id,b.typ_id,b.id,a.country_id,b.id rnk_id from ".CREWDETAILS." as a  left join ".RANKMASTER." b on a.Rank=b.id  where c_id='".$_SESSION["SESS_ADMIN_ID"]."' and b.stat='A' ";
$query11=showDBData( $conn, $selQry11 );

$query11[0]['country_id'];
if($query11[0]['country_id']==1 || $query11[0]['country_id']==''){
//echo "india";

$selQry121="select  *  from ".WTEMP." as a   where test_id='".$_REQUEST['test']."' and c_id= '".$_SESSION["SESS_ADMIN_ID"]."' ";
$query121=showDBData( $conn, $selQry121 );

if($query121[0]['qus_id']!=''){
//echo "vijay";
for($mj=0;$mj<count($query121);$mj++){
	$qus_arr[]=$query121[$mj]['qus_id'];
}
$qus_id_arr= implode(",",$qus_arr);	
	if($query11[0]['rnk_id']==44){
	$selQry="select   distinct '1' a,a.qus_id,a.qus question,a.image_filename from ".TOSQUESTION." as a  where a.qus_id in($qus_id_arr)  and  a.stat='A'  ";
	$query=showDBData( $conn, $selQry );
	}
	else if(in_array($query11[0]['rnk_id'],$dc_arr)){
	$selQry="select   distinct '1' a,a.qus_id,a.qus question,a.image_filename from ".DCQUESTION." as a  where a.qus_id in($qus_id_arr)  and  a.stat='A'  ";
	$query=showDBData( $conn, $selQry );
	}
	else if($query11[0]['rnk_id']==54){
	$selQry="select   distinct '1' a,a.fn_id,a.qus_id,a.par,a.qus question,a.image_filename from ".DNSQUESTION." as a  where a.qus_id in($qus_id_arr)  and  a.stat='A'  order by fn_id asc ";
	$query=showDBData( $conn, $selQry );
	
	}

	else if(in_array($query11[0]['rnk_id'],$te_arr)){
	$selQry="select   distinct '1' a,a.qus_id,a.qus question,a.image_filename from ".EDQUESTION." as a  where a.qus_id in($qus_id_arr)  and  a.stat='A'  ";
	$query=showDBData( $conn, $selQry );
	}
	
	else{
	 
	$selQry="select   distinct '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where a.qus_id in($qus_id_arr)  and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and  a.stat='A'  ";
	$query=showDBData( $conn, $selQry );
	}
}
else
{
//echo "kumar";

$selQry12="select  distinct test_id  from ".TESTMASTER." as a   where t_id='".$_REQUEST['test']."' and stat='A' ";
$query12=showDBData( $conn, $selQry12 );
	for($m=0;$m<count($query12);$m++){
		$test_arr1[]=$query12[$m]['test_id'];
	}
	
if($_REQUEST['test']==1)
{
	 $selQry="select  top 12  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where test_id =1 and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and  stat='A' ORDER BY newid() ";
	$query=showDBData( $conn, $selQry );
}

else if(in_array($query11[0]['rnk_id'],$dc_arr)){


	//$total=75;
	$values_arr=array ( 1  => 40 , 2  => 40 , 3  => 10 , 4 => 10 );
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$per_val=0;
	//$area_arr=array();
	//$keys = array_keys($values_arr);
		//if(in_array($rank,$keys)){
			foreach ($values_arr as $key =>  $values){
			
			$qus_count=$values;
			
			
			$wConditon.="select * from (select  top 100  '1' a,a.qus_id,a.qus question,a.image_filename from ".DCQUESTION." as a  where  stat='A' ORDER BY newid()) e  ";
			
			

			
			}
//print_r($wCondito);
//$area= implode(" Union ",$wCondito);

//echo $area;//=str_replace(","," Union ",$area);

//			$area= implode(",",$area_arr);
//			
//			$rem=$total-$per_val;
//			$wConditon.="select * from (select  top $rem  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".DCQUESTION." as a  where a_id not in (".$area.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			
			//$wConditon= $wConditon1." Union ".$wConditon2." Union".$wConditon3." Union".$wConditon4;
			
			$wConditon;
			
			$query=showDBData( $conn, $wConditon );



//}

}

else if($query11[0]['rnk_id']==54){


	//$total=75;
	//$values_arr=array ( 1  => 40 , 2  => 40 , 3  => 10 , 4 => 10 );
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$per_val=0;
	//$area_arr=array();
	//$keys = array_keys($values_arr);
		//if(in_array($rank,$keys)){
//			foreach ($values_arr as $key =>  $values){
//			
//			$qus_count=$values;
//			
//			if($key!=4){
//			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".DCQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e union all ";
//			}else{
//			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".DCQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e  ";
//			}
//			
//			
//			}
//print_r($area_arr);

//			$area= implode(",",$area_arr);
//			
//			$rem=$total-$per_val;
						//$wConditon.="select * from (select  top 40  '1' a,a.qus_id,a.qus question,a.image_filename from ".DCQUESTION." as a  where fn_id in (1,2,3,4)  and stat='A' ORDER BY newid()) e union all ";

			 $wConditon.="select * from (select  top 30  '1' a,a.qus_id,a.qus question,a.image_filename from ".DNSQUESTION." as a  where  stat='A' ORDER BY newid()) e   ";
			//echo "lk";
			  $wConditon;
			$query=showDBData( $conn, $wConditon );
			

//select  * from [competency_management].[dbo].[cpt_dns_qus] where qus_id in 
//(select  top 5  qus_id from [competency_management].[dbo].[cpt_dns_qus] order by newid()) order by fn_id

//}

}

else if(in_array($query11[0]['rnk_id'],$te_arr)){


	$total=75;
	$values_arr=array ( 1  => 70 , 2  => 30   );
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$per_val=0;
	//$area_arr=array();
	//$keys = array_keys($values_arr);
		//if(in_array($rank,$keys)){
			foreach ($values_arr as $key =>  $values){
			
			$qus_count=$values;
			
			if($key!=2){
			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".EDQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e union all ";
			}else{
			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".EDQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e  ";
			}
			
			
			}
//print_r($area_arr);

//			$area= implode(",",$area_arr);
//			
//			$rem=$total-$per_val;
//			$wConditon.="select * from (select  top $rem  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where a_id not in (".$area.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			
			
			$wConditon;
			$query=showDBData( $conn, $wConditon );



//}

}

else if(in_array($query11[0]['rnk_id'],$mrank_arr)){


			$wConditon="select * from (select  top 30  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m  ";
			
			
			 $wConditon;
			$query=showDBData( $conn, $wConditon );



//}

}



elseif(in_array($_REQUEST['test'],$test_arr) && $query11[0]['lvl_id']!=3)
{
	$rank=$query11[0]['id'];
	
	$total=50;
//	$values_arr=array ( 19  => array ( '27,28,29,37'=> 40
//										 ), 36  => array ( '25,26' => 40
//										 ));
//									 
//									 
////print_r($values_arr);
//	$wConditon="";  
//	$per_val=0;
//	$area_arr=array();
//	$keys = array_keys($values_arr);
//		if(in_array($rank,$keys)){
//			foreach ($values_arr[$rank] as $key =>  $values){
//			
//			$qus_count=round(($values/100)*$total);
//			
//			
//			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where a_id in (".$key.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and stat='A' ORDER BY newid()) e union all ";
//
//			$area_arr[]=$key;
//			$per_val+=$qus_count;
//			
//			
//			}
////print_r($area_arr);
//
//			$area= implode(",",$area_arr);
//			
//			$rem=$total-$per_val;
//			$wConditon.="select * from (select  top $rem  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where a_id not in (".$area.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
//			
//			
//			$wConditon;
//			$query=showDBData( $conn, $wConditon );
//		
//		}
//		else
		{
			 $wConditon="select * from (select  top 50  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			$query=showDBData( $conn, $wConditon );
		}
		//echo $wConditon;
//
//
//
//
//
//
//
//
//
//
//$selQry="select  top 50  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where test_id in(".implode(",",$test_arr).") and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ";
//$query=showDBData( $conn, $selQry );

}
elseif($_REQUEST['test']==$test_id)
{
	 $selQry="select  top 40   '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where (test_id is null or test_id=0 or test_id!=1) and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and stat='A' ORDER BY newid() ";
	$query=showDBData( $conn, $selQry );

}
else if($query11[0]['rnk_id']==44){


	$total=75;
	$values_arr=array ( 1  => 40 , 2  => 20 , 3  => 10,  5  => 5  );
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$per_val=0;
	//$area_arr=array();
	//$keys = array_keys($values_arr);
		//if(in_array($rank,$keys)){
			foreach ($values_arr as $key =>  $values){
			
			$qus_count=$values;
			
			if($key!=5){
			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".TOSQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e union all ";
			}else{
			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.qus question,a.image_filename from ".TOSQUESTION." as a  where fn_id in (".$key.")  and stat='A' ORDER BY newid()) e  ";
			}
			
			
			}
//print_r($area_arr);

//			$area= implode(",",$area_arr);
//			
//			$rem=$total-$per_val;
//			$wConditon.="select * from (select  top $rem  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where a_id not in (".$area.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			
			
			$wConditon;
			$query=showDBData( $conn, $wConditon );



}
else
{
	$selQry="select  top 15   '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where (test_id is null or test_id=0 or test_id!=1) and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and stat='A' ORDER BY newid() ";
	$query=showDBData( $conn, $selQry );
}

}
$selQry2="select  distinct test_name testname from ".TESTMAS."   where test_id='".$_REQUEST['test']."' 
 ";
$query2=showDBData( $conn, $selQry2 );

$uname=$_SESSION["name"];

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Competency</title>

<link rel="icon" type="image/ico" href="images/favicon.ico">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<style>
.scr{
	margin-left: 9.5%;
	margin-right: 9.5%;
	width: 81%;
	background: #F8F8F8;
	top: 85px;
	bottom: 30px;
	position: absolute;
	overflow-y: scroll;
	left: 1px;
}
body{
    margin: 0;
    padding: 0;
    font-family: arial;
    background: #e9e9e9;
	overflow:scroll;
}
.body{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
}
.header{
	background-color:#8CF19E;
	text-align:center;
}
.main{
	width:100%;
	height:100%;
}
.logotitle{
	border-left: thin solid #B3AFAF;
	
}

.sub-head{
	margin-left: 9.5%;
	margin-right: 9.5%;
	width:81%;
	height: 35px;
	background:#F8F8F8;
	margin-top:1%;
}
.header{
	width:100%;
	height:60;
	background: #eeeeee;
}
.body{
	margin-top:5%;
	margin-bottom:1%;
}
.wrapper{
	width:100%;
	border: 1px solid #b8b8b8;
	background: #eeeeee;
	overflow: hidden;
	padding: 10px 0 30px;
}

.content h3{
	text-align: left;

}
.options{
	width: 45%;
	float: left;

}
.options ul{
	list-style-type: none;

}
.options ul li{
	padding: 10px;

}
.options ul li label{
	padding: 10px;
	font-size: 12px;
}
.img{
	width: 200px;
	height: 202px;
	border: 1px solid ;


}
.picture{
   width: 50%;
	float: left;
}
.time{
	width: 150px;
	height: 25px;
	border: 1px solid #b8b8b8;
	float: left;
	
}
.next{
	padding: 07px 30px;
	color: #ffffff;
	background: #54cd65;
	border-radius: 5px;
	cursor: pointer;
	float: left;
	margin: 10px 50px;

}
.popupWrapper{
	display: none;
	position: absolute;
	width: 100%;
	/*height: 100%;*/
	left:0;
	top:0;
	background-color:rgba(0, 0, 0, 0.5);
}
.imgWrapper{
	display: none;
	margin:0 auto;
	width:500px;
	/*height: 300px;*/
	margin-top:100px;
}
.imgWrapper img{
	width:100%;
}
.input{
	width:100%
}
.mar{
	float:left;
	width:60%;
	height:27px;
	padding-top:8px;
	
}
.border{
	width:81%;
	margin-left:9.5%;
	margin-right:9.5%;
}
#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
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

</style>
</head>

<body >
<div class="main" >
    <header>
        <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
        
        <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
        <table width="81%" align="center"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
        <tr>
        <td width="14%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
        <td width="35%" class="logotitle">&nbsp;</td>        
        <td width="1%" height="26" align="left" >&nbsp;</td>
        <td width="2%" height="26" align="left" >&nbsp;</td>
        <td width="1%" align="right" >&nbsp;</td>  
        <td width="33%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
        <td width="14%" align="right" style="padding-right:10px;" class="logotitle"></td>
        </tr>
        </table>
        </form>
    </header>
	<?php    if($query[0]['qus_id']=="") { ?>
	<div style="color:#FFFFFF"> Currently working !!!!!!!!GP rating ranks only working!!!!!!!!!!!</div>
	<?php } else {?>
    <div class="sub-head">
        <div class="time"></div>
		<?php if(in_array($_REQUEST['test'],$test_arr) && $query11[0]['lvl_id']!=3){  ?>
<!--        <div class="mar"><strong><marquee>The test will be finished in 60 minutes automatically....</marquee></strong></div>
-->		<?php  }else{ ?>
<!--        <div class="mar"><strong><marquee>The test will be finished in 15 minutes automatically....</marquee></strong></div>
-->		<?php  } ?>
    </div>

    <div class="scr" >
			<div class="border" style="background:#F9F4F4" >
				<div class="header"><h4><?php  echo $query2[0]['test_name'];  ?>  </h4>       
				</div>
				<form class="formcrew" id="formcrew" name="formcrew" method="post" action="exam.php" >
  <?php echo csrf_field(); ?>
				<?php  if($query[0]['a']==1){ 
					   $j=1; for($icount=0;$icount<count($query);$icount++) { 
						if($query121[0]['qus_id']==''){
							$insqry="insert into ".WTEMP." (test_id,qus_id,c_id) values (?,?,?) ";
							$var = array($_REQUEST['test'],$query[$icount]['qus_id'],$_SESSION["SESS_ADMIN_ID"]);
							//print_r($var);
							if(!sqlsrv_query($conn, $insqry, $var))
							{
								//echo $succMsgVal1="Already Exists!!!";
							}else{
								//echo $succMsgVal="Successfully added fse details";
							}
						}
					   ?>
					<div class="body">
					<div class="wrapper">
						<div class="content">
							<?php if($query11[0]['rnk_id']==54 && $query[$icount]['fn_id']==5 &&  $query[$icount]['par']!=""){ ?>
								<h3>Paragraph: <br> <?php echo (stripslashes($query[$icount]['par'])); ?></h3>
							<?php } ?>
							<h3> <?php echo $j; ?>. <?php echo (stripslashes($query[$icount]['question'])); ?></h3>
							<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" class="idval1" value="<?php echo attr($time); ?>" />
							<input type="hidden" name="hdnFrmAddid" id="hdnFrmAddid"  value="<?php echo attr($_SESSION["SESS_ADMIN_ID"]); ?>" />
							<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" class="idval" value="<?php echo attr($j); ?>" />
							<input type="hidden" name="hdnqusval<?php echo $j; ?>" id="hdnqusval<?php echo $j; ?>" value="<?php echo attr($query[$icount]['qus_id']); ?>" />
							<input type="hidden" name="hdntestval" id="hdntestval" value="<?php echo h(\$_REQUEST['test']); ?>" />
							<div class="options" viewsource="no">
							  <ul>
							  <?php 
							  		if($query11[0]['rnk_id']==44){
									$selQry1="select options,answer,ans_id from ".TOSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									}else if(in_array($query11[0]['rnk_id'],$dc_arr)){
									$selQry1="select options,answer,ans_id from ".DCANSWER."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									}else if($query11[0]['rnk_id']==54){
									$selQry1="select options,answer,ans_id from ".DNSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									}
									else if(in_array($query11[0]['rnk_id'],$te_arr)){
									$selQry1="select options,answer,ans_id from ".EDANSWER."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									}
									
									else{
							  		$selQry1="select options,answer,ans_id from ".WROPT."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									}
									$selQry66="select ans_id from ".WTEMP."  where qus_id='".$query[$icount]['qus_id']."' and c_id='".$_SESSION["SESS_ADMIN_ID"]."' ";
									$query66=showDBData( $conn, $selQry66 );
									$i=1;
									for ($kj=0;$kj<count($query1);$kj++) {
									 ?>
								   <li><input type="radio" onClick="return callAddValidFun(<?php echo $query[$icount]['qus_id']; ?>,<?php echo $query1[$kj]['ans_id']; ?>,<?php echo $_SESSION["SESS_ADMIN_ID"]; ?>);" name="radio<?php echo $j; ?>"  class="radio<?php echo $j; ?>" id="<?php echo $j.$i; ?>" value="<?php echo attr($query1[$kj]['ans_id']."_".$query1[$kj]['answer']); ?>" <?php if($query1[$kj]['ans_id']==$query66[0]['ans_id']){?> checked="checked"<?php } ?> /><label for="<?php echo $j.$i; ?>"><?php echo $query1[$kj]['options']; ?></label></li>
							   <?php $i++; }?>   
							  </ul>
						   </div>
						   <?php if($query[$icount]['image_filename']!="NULL" && $query[$icount]['image_filename']!="") {?>
							<div class="picture">
								<div class="img">
									<img src="images/<?php echo $query[$icount]['image_filename']; ?>" width="200" height="202" class="triggerImgPopup">
								</div>
								<div  style="margin-top:20px;">+ Click the image to enlarge</div>
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
										
			
				<?php $j++; } }?>
				<div align="center"><input type="submit" class="subutton" value="Submit" style="height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;margin-bottom:2%"></div>
				</form>
			</div>
    </div>
    
    <div class="popupWrapper">
            <div class="imgWrapper">
                <img class="" src="">
                <div  style="margin-top:20px;color:white">- Click the image to normal</div>  
    </div>
  </div>
     <?php } ?>               
</div>
<footer>
        <div id="footer" align="center" >©&nbsp;2015 Synergy Group. All rights reserved. </div>
</footer>
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script>
<?php if($query11[0]['rnk_id']==44){ ?>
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
		setTimeout( examOver, 5401500);
		
	}
	function examOver(){
		document.formcrew.submit();
		//alert('vijay');
	}
	$(function(){
		
		startExam();
	});	
	<?php } else if($query11[0]['rnk_id']==54){ ?>
    var h = m = s = 0;
	//alert('vijay');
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
	
	function startExam1(){
		setTimeout( examOver, 3000833);
		
	}
	function examOver(){
		document.formcrew.submit();
		//alert('vijay');
	}
	$(function(){
		
		startExam1();
	});	 



	<?php } ?>
</script>

<script language="javascript" type="text/javascript">
		function callAddValidFun(q_id,ans_id,c_id){
		
		var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
		$.ajax
		({
		type: "POST",
		url: "temp_wrt.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
			//alert(html);
		} 
		});
			//alert(c_id);
		}
	$(function(){
		
		
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
		$('.subutton').click(function(){
			var k=0;
			
				var val=<?php  echo count($query);?>;
			for(var i=1;i<=val;i++){
				var str1='radio';
				var str2=i;
				var res = str1.concat(str2);
				if ($("." + res).is(':checked')) {
						  k=k+1;
						}

			};
			if(k!=val){
				alert('Check some of the questions you didn`t answer!! ');
				return false;
			}else{
			
				document.formcrew.submit();
			}

		});
		
		/*$.ajax({
			type: "POST",
			url: "some.php",
			data: { name: "John", location: "Boston" }
		}).done(function( msg ) {
			alert( "Data Saved: " + msg );
		});
		*/
		
		
	});
</script>

</body>
</html>

<?php } else { 

//echo "Philip";

$selQry12="select  distinct test_id  from ".TESTMASTER." as a   where t_id='".$_REQUEST['test']."' and stat='A' ";
$query12=showDBData( $conn, $selQry12 );
	for($m=0;$m<count($query12);$m++){
		$test_arr[]=$query12[$m]['test_id'];
	}
	
$selQry121="select  *  from ".WTEMP." as a   where test_id='".$_REQUEST['test']."' and c_id= '".$_SESSION["SESS_ADMIN_ID"]."' ";
$query121=showDBData( $conn, $selQry121 );

if($query121[0]['qus_id']!=''){
//echo "vijay";
for($mj=0;$mj<count($query121);$mj++){
	$qus_arr[]=$query121[$mj]['qus_id'];
}
$qus_id_arr= implode(",",$qus_arr);	 
$selQry="select   distinct '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where a.qus_id in($qus_id_arr)  and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and  a.stat='A'  ";
$query=showDBData( $conn, $selQry );

}
else
{
//echo "kumar";
	
	
if($_REQUEST['test']==1)
{
	$selQry="select  top 12  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where test_id =1 and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and  stat='A' ORDER BY newid() ";
	$query=showDBData( $conn, $selQry );
}
elseif(in_array($_REQUEST['test'],$test_arr) && $query11[0]['lvl_id']!=3)
{
	$rank=$query11[0]['id'];
	
	$total=50;
	$values_arr=array ( 19  => array ( '27,28,29,37'=> 40
										 ), 36  => array ( '25,26' => 40
										 ));
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$per_val=0;
	$area_arr=array();
	$keys = array_keys($values_arr);
		if(in_array($rank,$keys)){
			foreach ($values_arr[$rank] as $key =>  $values){
			
			$qus_count=round(($values/100)*$total);
			
			
			$wConditon.="select * from (select  top $qus_count  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where a_id in (".$key.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and stat='A' ORDER BY newid()) e union all ";

			$area_arr[]=$key;
			$per_val+=$qus_count;
			
			
			}
//print_r($area_arr);

			$area= implode(",",$area_arr);
			
			$rem=$total-$per_val;
			$wConditon.="select * from (select  top $rem  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where a_id not in (".$area.") and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			
			
			 $wConditon;
			$query=showDBData( $conn, $wConditon );
		
		}
		
		else if(in_array($query11[0]['rnk_id'],$mrank_arr)){
		
		
					 $wConditon="select * from (select  top 30  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m  ";
					
					
					 $wConditon;
					$query=showDBData( $conn, $wConditon );
		
		
		
		//}
		
		}
		else
		{
			 $wConditon="select * from (select  top 50  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ) m ";
			$query=showDBData( $conn, $wConditon );
		}
//
//
//
//
//
//
//
//
//
//
//$selQry="select  top 50  '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUS." as a  where test_id in(".implode(",",$test_arr).") and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and  stat='A' ORDER BY newid() ";
//$query=showDBData( $conn, $selQry );

}
else
{
	 $selQry="select  top 15   '1' a,a.qus_id,a.question,a.image_filename,a.image_extn from ".WRQUSMAN." as a  where (test_id is null or test_id=0 or test_id!=1) and  lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' and shptyp_id='1' and stat='A' ORDER BY newid() ";
	$query=showDBData( $conn, $selQry );
}

}
$selQry2="select  distinct test_name testname from ".TESTMAS."   where test_id='".$_REQUEST['test']."' 
 ";
$query2=showDBData( $conn, $selQry2 );

$uname=$_SESSION["name"];

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Competency</title>

<link rel="icon" type="image/ico" href="images/favicon.ico">

  <meta name="viewport" content="width=device-width, initial-scale=1">
 
  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<style>
.scr{
	margin-left: 9.5%;
	margin-right: 9.5%;
	width: 81%;
	background: #F8F8F8;
	top: 85px;
	bottom: 30px;
	position: absolute;
	overflow-y: scroll;
	left: 1px;
}
body{
    margin: 0;
    padding: 0;
    font-family: arial;
    background: #e9e9e9;
	overflow:scroll;
}
.body{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
}
.header{
	background-color:#8CF19E;
	text-align:center;
}
.main{
	width:100%;
	height:100%;
}
.logotitle{
	border-left: thin solid #B3AFAF;
	
}

.sub-head{
	margin-left: 9.5%;
	margin-right: 9.5%;
	width:81%;
	height: 35px;
	background:#F8F8F8;
	margin-top:1%;
}
.header{
	width:100%;
	height:60;
	background: #eeeeee;
}
.body{
	margin-top:5%;
	margin-bottom:1%;
}
.wrapper{
	width:100%;
	border: 1px solid #b8b8b8;
	background: #eeeeee;
	overflow: hidden;
	padding: 10px 0 30px;
}

.content h3{
	text-align: left;

}
.options{
	width: 45%;
	float: left;

}
.options ul{
	list-style-type: none;

}
.options ul li{
	padding: 10px;

}
.options ul li label{
	padding: 10px;
	font-size: 12px;
}
.img{
	width: 200px;
	height: 202px;
	border: 1px solid ;


}
.picture{
   width: 50%;
	float: left;
}
.time{
	width: 150px;
	height: 25px;
	border: 1px solid #b8b8b8;
	float: left;
	
}
.next{
	padding: 07px 30px;
	color: #ffffff;
	background: #54cd65;
	border-radius: 5px;
	cursor: pointer;
	float: left;
	margin: 10px 50px;

}
.popupWrapper{
	display: none;
	position: absolute;
	width: 100%;
	/*height: 100%;*/
	left:0;
	top:0;
	background-color:rgba(0, 0, 0, 0.5);
}
.imgWrapper{
	display: none;
	margin:0 auto;
	width:500px;
	/*height: 300px;*/
	margin-top:100px;
}
.imgWrapper img{
	width:100%;
}
.input{
	width:100%
}
.mar{
	float:left;
	width:60%;
	height:27px;
	padding-top:8px;
	
}
.border{
	width:81%;
	margin-left:9.5%;
	margin-right:9.5%;
}
#footer {
   position:absolute;
   bottom:0;
   width:100%;
   height:2%;   /* Height of the footer */
   color:#0024BD;
   font-size:9px;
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

</style>
</head>

<body >
<div class="main" >
        <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
        
        <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
        <table width="81%" align="center"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
        <tr>
        <td width="14%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
        <td width="35%" class="logotitle">&nbsp;</td>        
        <td width="1%" height="26" align="left" >&nbsp;</td>
        <td width="2%" height="26" align="left" >&nbsp;</td>
        <td width="1%" align="right" >&nbsp;</td>  
        <td width="33%" class="logotitle" align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
        <td width="14%" align="right" style="padding-right:10px;" class="logotitle"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
        </tr>
        </table>
        </form>
    </header>
	<?php    if($query[0]['qus_id']=="") { ?>
	<div style="color:#FFFFFF"> Currently working !!!!!!!!GP rating ranks only working!!!!!!!!!!!</div>
	<?php } else {?>
    <header>
    <div class="sub-head">
        <div class="time"></div>
		<?php if(in_array($_REQUEST['test'],$test_arr) && $query11[0]['lvl_id']!=3){  ?>
<!--        <div class="mar"><strong><marquee>The test will be finished in 60 minutes automatically....</marquee></strong></div>
-->		<?php  }else{ ?>
<!--        <div class="mar"><strong><marquee>The test will be finished in 15 minutes automatically....</marquee></strong></div>
-->		<?php  } ?>
    </div>

    <div class="scr" >
			<div class="border" style="background:#F9F4F4" >
				<div class="header"><h4><?php  echo $query2[0]['test_name'];  ?>  </h4>       
				</div>
				<form class="formcrew" id="formcrew" name="formcrew" method="post" action="exam.php" >
  <?php echo csrf_field(); ?>
				<?php  if($query[0]['a']==1){ 
					   $j=1; for($icount=0;$icount<count($query);$icount++) { 
						if($query121[0]['qus_id']==''){
							$insqry="insert into ".WTEMP." (test_id,qus_id,c_id) values (?,?,?) ";
							$var = array($_REQUEST['test'],$query[$icount]['qus_id'],$_SESSION["SESS_ADMIN_ID"]);
							//print_r($var);
							if(!sqlsrv_query($conn, $insqry, $var))
							{
								//echo $succMsgVal1="Already Exists!!!";
							}else{
								//echo $succMsgVal="Successfully added fse details";
							}
						}
					   ?>
					<div class="body">
					<div class="wrapper">
						<div class="content">
							<h3> <?php echo $j;?>. <?php echo $query[$icount]['question']; ?></h3>
							<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" class="idval1" value="<?php echo attr($time); ?>" />
							<input type="hidden" name="hdnFrmAddid" id="hdnFrmAddid"  value="<?php echo attr($_SESSION["SESS_ADMIN_ID"] ?>" />
							<input type="hidden" name="hdnFrmAdd33" id="hdnFrmAdd33" class="idval" value="<?php echo count($query)); ?>" />
							<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" class="idval" value="<?php echo attr($j); ?>" />
							<input type="hidden" name="hdnqusval<?php echo $j; ?>" id="hdnqusval<?php echo $j; ?>" value="<?php echo attr($query[$icount]['qus_id']); ?>" />
							<input type="hidden" name="hdntestval" id="hdntestval" value="<?php echo h(\$_REQUEST['test']); ?>" />
							<div class="options" viewsource="no">
							  <ul>
							  <?php  $selQry1="select options,answer,ans_id from ".WROPTMAN."  where qus_id='".$query[$icount]['qus_id']."' and options!=''  ";
									$query1=showDBData( $conn, $selQry1 );
									$selQry66="select ans_id from ".WTEMP."  where qus_id='".$query[$icount]['qus_id']."' and c_id='".$_SESSION["SESS_ADMIN_ID"]."' ";
									$query66=showDBData( $conn, $selQry66 );
									$i=1;
									for ($kj=0;$kj<count($query1);$kj++) {
									?>
								   <li><input type="radio" onClick="return callAddValidFun(<?php echo $query[$icount]['qus_id']; ?>,<?php echo $query1[$kj]['ans_id']; ?>,<?php echo $_SESSION["SESS_ADMIN_ID"]; ?>);" name="radio<?php echo $j; ?>"  class="radio<?php echo $j; ?>" id="<?php echo $j.$i; ?>" value="<?php echo attr($query1[$kj]['ans_id']."_".$query1[$kj]['answer']); ?>" <?php if($query1[$kj]['ans_id']==$query66[0]['ans_id']){?> checked="checked"<?php } ?> /><label for="<?php echo $j.$i; ?>"><?php echo $query1[$kj]['options']; ?></label></li>
							   <?php $i++; }?>   
							  </ul>
						   </div>
						   <?php if($query[$icount]['image_filename']!="NULL" && $query[$icount]['image_filename']!="") {?>
							<div class="picture">
								<div class="img">
									<img src="images/<?php echo $query[$icount]['image_filename']; ?>" width="200" height="202" class="triggerImgPopup">
								</div>
								<div  style="margin-top:20px;">+ Click the image to enlarge</div>
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
										
			
				<?php $j++; } }?>
				<div align="center"><input type="submit" class="subutton" value="Submit" style="height:20px; width:60px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;margin-bottom:2%"></div>
				</form>
			</div>
    </div>
    
    <div class="popupWrapper">
            <div class="imgWrapper">
                <img class="" src="">
                <div  style="margin-top:20px;color:white">- Click the image to normal</div>  
    </div>
  </div>
     <?php } ?>               
</div>
<footer>
        <div id="footer" align="center" >©&nbsp;2015 Synergy Group. All rights reserved. </div>
</footer>


 

  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script language="javascript" type="text/javascript">
		function callAddValidFun(q_id,ans_id,c_id){
		
		var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
		$.ajax
		({
		type: "POST",
		url: "temp_wrt.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
			//alert(html);
		} 
		});
			//alert(c_id);
		}
	$(function(){
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
		$('.footer .next').click(function(){
			questionNum++;
			if( QuestionJSON.question.length == questionNum ){
				examOver();
				questionNum = 0;
			}
			$('.content h3').text( QuestionJSON.question[questionNum] );
			for( var i = 0; i < $('.options>ul>li label').length; i++){
				$('.options>ul>li label').eq(i).text(QuestionJSON.option[questionNum][i]);	
			};
		});
		$('.subutton').click(function(){
			var k=0;
			
				var val=<?php  echo count($query);?>;
			for(var i=0;i<=val;i++){
				var str1='radio';
				var str2=i;
				var res = str1.concat(str2);
				if ($("." + res).is(':checked')) {
						  k=k+1;
						}

			};
			if(k!==val){
				alert('Check some of the questions you didn`t answer!! ');
				return false;
			}else{
			
				document.formcrew.submit();
			}

		});
		
		
		
		/*$.ajax({
			type: "POST",
			url: "some.php",
			data: { name: "John", location: "Boston" }
		}).done(function( msg ) {
			alert( "Data Saved: " + msg );
		});
		*/
	});
</script>

</body>
</html>
<?php } ?>