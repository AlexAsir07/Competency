<?php
error_reporting(0);
session_start();
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$uname=$_SESSION["name"];
$cname=$_REQUEST['name'];
$tr_id= array(9,10,11,12);
$rnk_ar= array(16,17,24,42,65,68);
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


$selQry300="select  top 1 a.crew_name,a.lastname,b.rank,b.tr_id,b.dept dt from ".CREWDETAILS."  a left join  ".RANKMASTER." b on a.Rank=b.id  where a.c_id ='".$_REQUEST['id']."' ";
$query300=showDBData( $conn, $selQry300 );

$selQry555="select (AVG(ans_id)*10) as aver from ".OTEMP." where ans_id is not null and c_id='".$_REQUEST["id"]."' ";
$query555=showDBData( $conn, $selQry555 );


$selQry11="select  a.Rank,a.country_id from ".CREWDETAILS." as a     where a.c_id='".$_REQUEST['id']."'  ";
$query11=showDBData( $conn, $selQry11 );

$country_id=$query11[0]['country_id'];

if($country_id==2){

//echo "sachin";
$u_id=$_REQUEST['id'];

if($query11[0]['Rank']==''){

	$rank_val=$_REQUEST['rank'];

}else if($query11[0]['Rank']==$_REQUEST['rank']){

	$rank_val=$_REQUEST['rank'];

}else if(in_array($query11[0]['Rank'],$rnk_ar)){

	$rank_val=19;


}else{

	$rank_val=$query11[0]['Rank'];

}

	
	$values_arr=array (2=> array ( '116'=> 10 ,'114'=> 10
										 ),
3=> array ( '116'=> 10 ,'117'=> 10
										 ),
22=> array ( '116'=> 10 ,'117'=> 10
										 ),
34=> array ( '116'=> 10 ,'114'=> 10
										 ),
37=> array ( '116'=> 10 ,'117'=> 10
										 ));
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$total=30;
	$per_val=0;
	$area_arr=array();
	$keys = array_keys($values_arr);
	//print_r($keys);
$selQry121="select  *  from ".OTEMP." as a   where  c_id= '".$u_id."' ";
$query121=showDBData( $conn, $selQry121 );

if($query121[0]['qus_id']!=''){
//echo "vijay";
for($mj=0;$mj<count($query121);$mj++){
	$qus_arr[]=$query121[$mj]['qus_id'];
}
$qus_id_arr= implode(",",$qus_arr);	 

 $selqry3="select distinct a.rqus_id,a.qus,a.ans from  ".ORALTESTMAN." as a   where  a.rqus_id in($qus_id_arr)  and a.stat='A' ";
$query3=showDBData( $conn, $selqry3 );

}
else
{	

//echo "kumar";
		if(in_array($rank_val,$keys)){
			foreach ($values_arr[$rank_val] as $key =>  $values){
					
			$qus_count=$values;
			
			
			$wConditon.="select * from (select top $qus_count a.rqus_id,a.qus,a.ans from  ".ORALTESTMAN." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and a.a_id in (".$key.") ORDER BY newid() ) e union all ";

			$area_arr[]=$key;
			$per_val+=$qus_count;
			
			
			}
//print_r($area_arr);

			$area= implode(",",$area_arr);
			
			$rem=$total-$per_val;
			$wConditon.="select * from (select top $rem a.rqus_id,a.qus,a.ans from  ".ORALTESTMAN." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and a.a_id not in (".$area.") ORDER BY newid() ) m ";
			
			
			  $wConditon;
			$query3=showDBData( $conn, $wConditon );
		
		}else{
		
		

 $selqry3="select top 20 a.rqus_id,a.qus,a.ans from  ".ORALTESTMAN." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' ORDER BY newid()";
$query3=showDBData( $conn, $selqry3 );


		}
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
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
 
.popupWrapper{
	display: none;
	position: absolute;
	width: 100%;
	height: 100%;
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
	height:100%;
}

</style>
<script language="javascript" type="text/javascript">

</script>


</head>
<body >
    <header>
            <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
            <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
            <table  class="tab "width="81%"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
            <tr>
            <td width="20%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
            <td width="20%" ><b><?php echo $query300[0]['crew_name'].$query300[0]['lastname']; ?> | <?php echo $query300[0]['rank']; ?></b></td>        
            <td width="27%" height="26" align="left" ><a href="images/Recruitment Interview Questionnaire- Guidelines.pdf"  target="_blank">Reference-1</a> | <a href="images/Basic Question bank.pdf" target="_blank"> Reference-2  </a> |<a href="images/Third Engineer Competency.pdf" target="_blank"> 3/E   </a> | <a href="images/Fourth Engineer Competencies.pdf" target="_blank"> 4/E  </a></td>
            <td width="1%" height="26" align="left" >&nbsp;</td>
            <td width="1%" align="right" >&nbsp;</td>  
            <td width="12%"  align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
            <td width="19%" align="right" style="padding-right:10px;" class="logotitle"><a href="oralpage.php?name=<?php echo h(\$_REQUEST['name']); ?>&id=<?php echo h(\$_REQUEST['id']);?>" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">close</a></td>
            </tr>
            </table>
            </form>
    </header>
        	<div align="center"> Oral Test</div>

	<div class="ortest">
        <form action="oraltestres.php?name=<?php echo h(\$_REQUEST['name']); ?>" id="formcrew" name="formcrew" method="post">
		<?php if($query3[0]['rqus_id']!=''){ ?>
    	<div class="ortest1" >
        	<?php  $i=1; for($k=0;$k<count($query3);$k++)  {
						if($query121[0]['qus_id']==''){
							$insqry="insert into ".OTEMP." (qus_id,c_id) values (?,?) ";
							$var = array($query3[$k]['rqus_id'],$u_id);
							//print_r($var);
							if(!sqlsrv_query($conn, $insqry, $var))
							{
								//echo $succMsgVal1="Already Exists!!!";
							}else{
								//echo $succMsgVal="Successfully added fse details";
							}
						}
						$selQry66="select ans_id from ".OTEMP."  where qus_id='".$query3[$k]['rqus_id']."' and c_id='".$u_id."' ";
						$query66=showDBData( $conn, $selQry66 );
						
			 ?>
            <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" value="<?php echo attr($i); ?>" />
            <input type="hidden" name="hdnqusval<?php echo $i; ?>" id="hdnqusval<?php echo $i; ?>" value="<?php echo attr($query3[$k]['rqus_id']); ?>" />
            <input type="hidden" name="hdntestval" id="hdntestval" value="<?php echo attr($u_id); ?>" />
        	<div class="ortest2" >
            	<div style="margin-top:4px;"><?php echo $i.".".$query3[$k]['qus']; ?>&nbsp;<?php if($query3[$k]['image_filename']!='') {?><img src="images/" width="84" height="93" class="triggerImgPopup" /><?php } ?></div><br><br>
                <div style="margin-top:6px;">Answer:<strong><?php echo $query3[$k]['ans']; ?></strong></div><br><br>
                <div style="margin-top:4px;">
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "2.5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="bavg<?php echo $i; ?>" value="2.50" <?php if($query66[0]['ans_id']=='2.50')  {?> checked="checked" <?php } ?>><label for="bavg<?php echo $i; ?>">Poor</label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="avg<?php echo $i; ?>" value="5.00"  <?php if($query66[0]['ans_id']=='5.00')  {?> checked="checked" <?php } ?>><label for="avg<?php echo $i; ?>">Average </label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "7.5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="vgud<?php echo $i; ?>" value="7.50"  <?php if($query66[0]['ans_id']=='7.50')  {?> checked="checked" <?php } ?>><label for="vgud<?php echo $i; ?>">Good </label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "10"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="exc<?php echo $i; ?>" value="10.00"  <?php if($query66[0]['ans_id']=='10.00')  {?> checked="checked" <?php } ?>><label for="exc<?php echo $i; ?>">Excellent </label>
                </div>
                <div style="margin-top:4px;">Remarks: <br>
                	<textarea style="width:99%" name="txt<?php echo $i; ?>"></textarea>
                </div>
            </div>
            <?php $i++; } ?>
			<div align="center"><input type="submit" value="Submit"></div>
			

        </div>
    	<?php } else { ?>
		<div>No questions for this rank ..we are inprogress..</div>
		<?php } ?>
        </form>
    </div>
	<div class="popupWrapper">
		<div class="imgWrapper">
			<img class="" src="">
			<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
		</div>
</div>
    <footer>
        <div id="footer" align="center" style="margin-top:2%"><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
    </footer>
</body>
	<script language="javascript" type="text/javascript">

		function callAddValidFun(q_id,ans_id,c_id){
		
		var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
		$.ajax
		({
		type: "POST",
		url: "temp_or.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
			//alert(html);
		} 
		});
			//alert(c_id);
		}
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
</script>
</html> <?php 

}
else
{

//echo "dravid";

$u_id=$_REQUEST['id'];

if($query11[0]['Rank']==''){

	$rank_val=$_REQUEST['rank'];

}else if($query11[0]['Rank']==$_REQUEST['rank']){

	$rank_val=$_REQUEST['rank'];
	
}else if(in_array($query11[0]['Rank'],$rnk_ar)){

	$rank_val=19;


}else{

	$rank_val=$query11[0]['Rank'];

}

	
	$values_arr=array (2=> array ( '116'=> 10 ,'114'=> 10
										 ),
3=> array ( '116'=> 10 ,'117'=> 10
										 ),
22=> array ( '116'=> 10 ,'117'=> 10
										 ),
34=> array ( '116'=> 10 ,'114'=> 10
										 ),
37=> array ( '116'=> 10 ,'117'=> 10
										 ));
									 
									 
//print_r($values_arr);
	$wConditon="";  
	$total=30;
	$per_val=0;
	$area_arr=array();
	$keys = array_keys($values_arr);
	//print_r($keys);
$selQry121="select  *  from ".OTEMP." as a   where  c_id= '".$u_id."' ";
$query121=showDBData( $conn, $selQry121 );

if($query121[0]['qus_id']!=''){
//echo "vijay";
for($mj=0;$mj<count($query121);$mj++){
	$qus_arr[]=$query121[$mj]['qus_id'];
}
$qus_id_arr= implode(",",$qus_arr);	 

$selqry3="select distinct a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a   where  a.rqus_id in($qus_id_arr)  and a.stat='A' ";
$query3=showDBData( $conn, $selqry3 );

}
else
{	
//echo"santhosh";
//		if(in_array($rank_val,$keys)){
//			foreach ($values_arr[$rank_val] as $key =>  $values){
//					
//			$qus_count=$values;
//			
//			
//			$wConditon.="select * from (select top $qus_count a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and a.a_id in (".$key.") ORDER BY newid() ) e union all ";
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
//			$wConditon.="select * from (select top $rem a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and a.a_id not in (".$area.") ORDER BY newid() ) m ";
//			
//			
//			$wConditon;
//			$query3=showDBData( $conn, $wConditon );

	if(in_array($query300[0]['tr_id'],$tr_id)){
		//echo "vijay";
//local	
//$wConditon.="select * from ( select  a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and shptyp_id=1 and a.rqus_id in (2969,2968,2967,2966,2965,2964,2963,2962) ) e union all ";

//server
$wConditon.="select * from ( select  a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and shptyp_id=1 and a.rqus_id in (2942,2941,2940,2939,2938,2937,2936,2935,2934,2933) ) e union all ";

$wConditon.="select * from ( select top 20 a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and shptyp_id=1 ORDER BY newid() ) f ";

	//echo $wConditon;
$query3=showDBData( $conn, $wConditon );
	
		
		}else{
		
		

		$selqry3="select top 20 a.rqus_id,a.qus,a.ans from  ".ORALTEST." as a  left join ".RANKMASTER." c  on  a.lvl_id=c.lvl_id and a.typ_id=c.typ_id  where c.id='".$rank_val."'   and a.stat='A' and shptyp_id=1 ORDER BY newid()";
		$query3=showDBData( $conn, $selqry3 );


}
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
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
 
.popupWrapper{
	display: none;
	position: absolute;
	width: 100%;
	height: 100%;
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
	height:100%;
}

</style>
<script language="javascript" type="text/javascript">

</script>


</head>
<body >
    <header>
            <form name="frmProductSearch" id="frmProductSearch" class="form login" method="post">
  <?php echo csrf_field(); ?>
            <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" />
            <table  class="tab "width="81%"  border="0" height="30" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
            <tr>
            <td width="9%" align="right" ><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
            <td width="35%" ><b><?php echo $query300[0]['crew_name'].$query300[0]['lastname']; ?> | <?php echo $query300[0]['rank']; ?></b></td>        
            <td width="1%" height="26" align="left" >&nbsp;</td>
            <td width="5%" height="26" align="left" ><b><input type="text" name="txtper" class="txtper" id="txtper" readonly="" value="<?php echo attr($query555[0]['aver']); ?>">%</b></td>
            <td width="27%" height="26" align="left" ><a href="images/Recruitment Interview Questionnaire- Guidelines.pdf" target="_blank">Reference-1</a> | <a href="images/Basic Question bank.pdf" target="_blank"> Reference-2 </a> |<a href="images/Third Engineer Competency.pdf" target="_blank"> 3/E   </a> | <a href="images/Fourth Engineer Competencies.pdf" target="_blank"> 4/E  </a></td>
            <td width="25%"  align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
            <td width="21%" align="right" style="padding-right:10px;" class="logotitle"><a href="oralpage.php?name=<?php echo h(\$_REQUEST['name']); ?>&id=<?php echo h(\$_REQUEST['id']);?>" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">close</a></td>
            </tr>
            </table>
            </form>
    </header>
        	<div align="center"> Oral Test</div>

	<div class="ortest">
        <form action="oraltestres.php?name=<?php echo h(\$_REQUEST['name']); ?>" id="formcrew" name="formcrew" method="post">
		<?php if($query3[0]['rqus_id']!=''){ ?>
    	<div class="ortest1" >
        	<?php  $i=1; for($k=0;$k<count($query3);$k++)  {
						if($query121[0]['qus_id']==''){
							$insqry="insert into ".OTEMP." (qus_id,c_id) values (?,?) ";
							$var = array($query3[$k]['rqus_id'],$u_id);
							//print_r($var);
							if(!sqlsrv_query($conn, $insqry, $var))
							{
								//echo $succMsgVal1="Already Exists!!!";
							}else{
								//echo $succMsgVal="Successfully added fse details";
							}
						}
						$selQry66="select ans_id from ".OTEMP."  where qus_id='".$query3[$k]['rqus_id']."' and c_id='".$u_id."' ";
						$query66=showDBData( $conn, $selQry66 );
			 ?>
            <input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" value="<?php echo attr($i); ?>" />
            <input type="hidden" name="hdnqusval<?php echo $i; ?>" id="hdnqusval<?php echo $i; ?>" value="<?php echo attr($query3[$k]['rqus_id']); ?>" />
            <input type="hidden" name="hdntestval" id="hdntestval" value="<?php echo attr($u_id); ?>" />
            <input type="hidden" name="hdndt" id="hdndt" value="<?php echo attr($query300[0]['dt']); ?>" />
        	<div class="ortest2" >
            	<div style="margin-top:4px;"><?php if($query3[$k]['qus']!='') { echo $i.".".$query3[$k]['qus']; ?>&nbsp;<?php if($query3[$k]['image_filename']!='') {?><img src="images/" width="84" height="93" class="triggerImgPopup" /><?php } } else { echo $i.".";?><textarea style="width:99%" name="txt<?php echo $i; ?>"></textarea><?php } ?></div><br><br>
                <div style="margin-top:6px;">Answer:<strong><?php echo stripslashes($query3[$k]['ans']); ?></strong></div><br><br>
                <div style="margin-top:4px;">
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "2.5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="bavg<?php echo $i; ?>" value="2.50" <?php if($query66[0]['ans_id']=='2.50')  {?> checked="checked" <?php } ?>><label for="bavg<?php echo $i; ?>">Poor</label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="avg<?php echo $i; ?>" value="5.00"  <?php if($query66[0]['ans_id']=='5.00')  {?> checked="checked" <?php } ?>><label for="avg<?php echo $i; ?>">Average </label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "7.5"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="vgud<?php echo $i; ?>" value="7.50"  <?php if($query66[0]['ans_id']=='7.50')  {?> checked="checked" <?php } ?>><label for="vgud<?php echo $i; ?>">Good </label>
					 
                     <input type="radio" onClick="return callAddValidFun(<?php echo $query3[$k]['rqus_id']; ?>,<?php echo "10"; ?>,<?php echo $u_id; ?>);" name="score<?php echo $i; ?>" id="exc<?php echo $i; ?>" value="10.00"  <?php if($query66[0]['ans_id']=='10.00')  {?> checked="checked" <?php } ?>><label for="exc<?php echo $i; ?>">Excellent </label>
                </div>
                <div style="margin-top:4px;"><?php if($query3[$k]['qus']!='') { ?>Remarks: <br>
                	<textarea style="width:99%" name="txt<?php echo $i; ?>"></textarea> <?php } ?>
                </div>
            </div>
            <?php $i++; } ?>
			<div align="center"><input type="submit" value="Submit"></div>
			

        </div>
    	<?php } else { ?>
		<div>No questions for this rank ..we are inprogress..</div>
		<?php } ?>
        </form>
    </div>
	<div class="popupWrapper">
		<div class="imgWrapper">
			<img class="" src="">
			<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
		</div>
</div>
    <footer>
        <div id="footer" align="center" style="margin-top:2%"><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
    </footer>
</body>
	<script language="javascript" type="text/javascript">

		function callAddValidFun(q_id,ans_id,c_id){
		
		var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
		$.ajax
		({
		type: "POST",
		url: "temp_or.php",
		data: dataString,
		cache: false,
		success: function(html)
		{
			//alert(html);
			$("#txtper").val(html);
		} 
		});
			//alert(c_id);
		}
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
</script>
</html><?php }  ?>