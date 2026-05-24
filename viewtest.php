<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$te_arr = array(16,17,24,42);
$c_id=$_REQUEST['id'];

$selQry5="select a.country_id,CONVERT(date, b.add_on) date1,c.id rnk_id from ".CREWDETAILS." a  left join ".LOGINDETAILS." b on a.c_id=b.c_id left join ".RANKMASTER." c on a.Rank=c.id  where  a.c_id=$c_id ";
$query5=showDBData( $conn, $selQry5 );


$new_date=date_format($query5[0]['date1'],'Y-m-d');
$country_id=$query5[0]['country_id'];

if($country_id==2 && $new_date>='2015-08-12')
{$sf_id=$_REQUEST['id'];



$selQry="select  a.ans_id,a.qus_id,b.question,b.image_filename,a.ans,c.crew_name,d.test_name testname,e.options  from ".WRANS." as a left join ".WRQUSMASTERMAN." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id left join ".TESTMAS." as d on a.test_id=d.test_id left join  ".WROPTMAN." e on a.ans_id=e.ans_id  where d.test_id='".$_REQUEST['test']."' and a.c_id='".$sf_id."'  ";
$query=showDBData( $conn, $selQry );

$uname=$_SESSION["name"];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<title>Competency</title>
    <script type="text/javascript" src="js/jquery.min.js"></script>
<style>
.scr{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
	background:#F8F8F8;
	top:50px;
	bottom:30px;
	position:absolute;
	overflow-y:scroll;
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
	width:100%;
}
.header{
	width:100%;
	height:60;
	background: #eeeeee;
}
.body{
	margin-top:10%;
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
	width: 100%;
	float: left;

}
.options ul{
	list-style-type: none;

}
.options ul li{
	padding: 5px;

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
	margin-left:9.5%;
	margin-top:1%;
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
	left:0;
	top:0;
	background-color:gray;
}
.imgWrapper{
	display: none;
	margin:0 auto;
	width:500px;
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
	width:60%
}
.border{
	width:81%;
	margin-left:9.5%;
	margin-right:9.5%;
}
	#footer {
	margin-left:9.4%;
	margin-right:9.5%;
	bottom:0;
	width: 81.1%;
	position: absolute;
	height: 30px;   /* Height of the footer */
	color: #0024BD;
	font-size: 9px;
	left: 2px;
	bottom::2px;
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
            <td width="14%" align="right" style="padding-right:10px;" class="logotitle"><a href="viewpage.php?id=<?php echo $sf_id; ?>&test=1&name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>
            </tr>
            </table>
            </form>
    </header>
    <div class="scr" >
        <div class="border" style="background:#F9F4F4" >
          <div class="header"><h4><?php echo  $query[0]['testname']?>  </h4>       
            </div>
            <form class="formcrew" id="formcrew" name="formcrew" method="post" action="divadmin.php" >
  <?php echo csrf_field(); ?>
            <?php  $j=1; for($icount=0;$icount<count($query);$icount++) { ?>
			<div class="body">
                <div class="wrapper">
                    <div class="content">
							<h3> <?php echo $j; ?>. <?php echo $query[$icount]['question']; ?></h3>
						<?php if($query[$icount]['image_filename']!=""){ ?>
							<div class="picture" align="right">
								<div class="img" >
									<img src="images/<?php echo $query[$icount]['image_filename']; ?>" width="200" height="202" class="triggerImgPopup">
								</div>
							</div>
						<?php }?>
							<div class="options">
							  <ul>
									<li><label  style="vertical-align:central"><h3>Seafarer Answer: </h3><strong><?php echo $query[$icount]['options']; ?></strong></label><?php if($query[$icount]['ans']=='Y'){ ?><img src="images/correct.png" width="31" height="31"><?php }elseif($query[$icount]['ans']=='N'){ ?><img src="images/Buttons-accept-and-delete.jpg" width="31" height="31"><?php }else { ?><img src="images/notas.png" width="31" height="31"><?php } ?></li>
							  <?php if($query[$icount]['ans']!='Y' or $query[$icount]['options']==''){
							  
									$selQry1="select  options  from ".WROPTMAN."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
									$query1=showDBData( $conn, $selQry1 );
									
									?>
									<li><label  style="vertical-align:central"><h3>Correct Answer: </h3><strong><?php echo $query1[0]['options']; ?></strong></label></li>
								   <?php } 
									 $selQry4="select  options  from ".WROPTMAN."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' ";
									$query4=showDBData( $conn, $selQry4 );
									
								   ?>
									<li><label  style="vertical-align:central"><h3>Other Options: </h3><strong><?php for($kcount=0;$kcount<count($query4);$kcount++) { echo ($kcount+1)." ) ".$query4[$kcount]['options']."<br>"; }?></strong></label></li>
							  </ul>
							</div>

                    </div>
                </div>
            </div>
            <?php $j++; } ?>
            </form>
        </div>
    </div>
</div>
    <footer>
        <div id="footer" align="center" ><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
    </footer>
		<div class="popupWrapper">
				<div class="imgWrapper">
					<img class="" src="">
					<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
				</div>
		</div>
<script type="text/javascript" src="js/jquery.min.js"></script>
<script>
	
	$(function(){
		
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
	});
</script>
</body>
</html>
<?php }
else
{
if($query5[0]['rnk_id']==44){

 $selQry="select  a.ans_id,a.qus_id,b.qus question,a.ans,c.crew_name,'General Ship Knowledge' testname,e.options  from ".WRANS." as a left join ".TOSQUESTION." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id  left join  ".TOSANSWER." e on a.ans_id=e.ans_id  where a.test_id='".$_REQUEST['test']."' and a.c_id='".$c_id."'  ";

}

else if($query5[0]['rnk_id']==12){

	$selQry="select  a.ans_id,a.qus_id,b.qus question,a.ans,c.crew_name,'General Ship Knowledge' testname,e.options  from ".WRANS." as a left join ".DCQUESTION." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id  left join  ".DCANSWER." e on a.ans_id=e.ans_id  where a.test_id='".$_REQUEST['test']."' and a.c_id='".$c_id."'  ";

}


else if($query5[0]['rnk_id']==54){

	$selQry="select  a.ans_id,a.qus_id,b.qus question,a.ans,c.crew_name,'General Ship Knowledge' testname,e.options  from ".WRANS." as a left join ".DNSQUESTION." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id  left join  ".DNSANSWER." e on a.ans_id=e.ans_id  where a.test_id='".$_REQUEST['test']."' and a.c_id='".$c_id."'  ";

}



else if(in_array($query5[0]['rnk_id'],$te_arr)){

	$selQry="select  a.ans_id,a.qus_id,b.qus question,a.ans,c.crew_name,'General Ship Knowledge' testname,e.options  from ".WRANS." as a left join ".EDQUESTION." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id  left join  ".EDANSWER." e on a.ans_id=e.ans_id  where a.test_id='".$_REQUEST['test']."' and a.c_id='".$c_id."'  ";

}


else{

$selQry="select  a.ans_id,a.qus_id,b.question,a.ans,c.crew_name,d.test_name testname,e.options  from ".WRANS." as a left join ".WRQUSMASTER." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id left join ".TESTMAS." as d on a.test_id=d.test_id left join  ".WROPT." e on a.ans_id=e.ans_id  where d.test_id='".$_REQUEST['test']."' and a.c_id='".$c_id."'  ";

}

//$selQry="select  a.ans_id,a.qus_id,b.question,b.image_filename,a.ans,c.crew_name,d.test_name testname,e.options  from ".WRANS." as a left join ".WRQUSMASTER." as b on a.qus_id=b.qus_id left join  ".CREWDETAILS." as c  on  a.c_id=c.c_id left join ".TESTMAS." as d on a.test_id=d.test_id left join  ".WROPT." e on a.ans_id=e.ans_id  where d.test_id='".$_REQUEST['test']."' and a.c_id='".$sf_id."'  ";
$query=showDBData( $conn, $selQry );

$uname=$_SESSION["name"];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<title>Competency</title>
    <script type="text/javascript" src="js/jquery.min.js"></script>
<style>
.scr{
	margin-left:9.5%;
	margin-right:9.5%;
	width:81%;
	background:#F8F8F8;
	top:50px;
	bottom:30px;
	position:absolute;
	overflow-y:scroll;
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
	width:100%;
}
.header{
	width:100%;
	height:60;
	background: #eeeeee;
}
.body{
	margin-top:10%;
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
	width: 100%;
	float: left;

}
.options ul{
	list-style-type: none;

}
.options ul li{
	padding: 5px;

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
	margin-left:9.5%;
	margin-top:1%;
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
	left:0;
	top:0;
	background-color:gray;
}
.imgWrapper{
	display: none;
	margin:0 auto;
	width:500px;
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
	width:60%
}
.border{
	width:81%;
	margin-left:9.5%;
	margin-right:9.5%;
}
	#footer {
	margin-left:9.4%;
	margin-right:9.5%;
	bottom:0;
	width: 81.1%;
	position: absolute;
	height: 30px;   /* Height of the footer */
	color: #0024BD;
	font-size: 9px;
	left: 2px;
	bottom::2px;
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
		<td width="14%" align="right" style="padding-right:10px;" class="logotitle"><a href="viewpage.php?id=<?php echo $c_id; ?>&test=1&name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>
		</tr>
		</table>
		</form>
	</header>
	<div class="scr" >
	<div class="border" style="background:#F9F4F4" >
	  <div class="header"><h4><?php echo  $query[0]['testname']?>  </h4>       
		</div>
		<form class="formcrew" id="formcrew" name="formcrew" method="post" action="divadmin.php" >
  <?php echo csrf_field(); ?>
		<?php  $j=1; for($icount=0;$icount<count($query);$icount++) { ?>
			<div class="body">
			<div class="wrapper">
				<div class="content">
					<h3> <?php echo $j; ?>. <?php echo (stripslashes($query[$icount]['question'])); ?></h3>
					<?php if($query[$icount]['image_filename']!=""){ ?>
						<div class="picture" align="right">
							<div class="img" >
								<img src="images/<?php echo $query[$icount]['image_filename']; ?>" width="200" height="202" class="triggerImgPopup">
							</div>
						</div>
					<?php }?>
					<div class="options">
					  <ul>
						<li><label  style="vertical-align:central"><h3>Seafarer Answer: </h3><strong><?php echo $query[$icount]['options']; ?></strong></label><?php if($query[$icount]['ans']=='Y'){ ?><img src="images/correct.png" width="31" height="31"><?php }elseif($query[$icount]['ans']=='N'){ ?><img src="images/Buttons-accept-and-delete.jpg" width="31" height="31"><?php }else { ?><img src="images/notas.png" width="31" height="31"><?php } ?></li>
					  <?php if($query[$icount]['ans']!='Y' or $query[$icount]['options']==''){
					  
						  		if($query5[0]['rnk_id']==44){
								$selQry1="select  options  from ".TOSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
                                $query1=showDBData( $conn, $selQry1 );
						  		}else if($query5[0]['rnk_id']==12){
								$selQry1="select  options  from ".DCANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
                                $query1=showDBData( $conn, $selQry1 );
						  		}else if($query5[0]['rnk_id']==54){
								$selQry1="select  options  from ".DNSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
                                $query1=showDBData( $conn, $selQry1 );
						  		}
								else if(in_array($query5[0]['rnk_id'],$te_arr)){
								$selQry1="select  options  from ".EDANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
                                $query1=showDBData( $conn, $selQry1 );
								
								}else{
								$selQry1="select  options  from ".WROPT."  where qus_id='".$query[$icount]['qus_id']."' and answer='Y' ";
                                $query1=showDBData( $conn, $selQry1 );
								}
							
							?>
						<li><label  style="vertical-align:central"><h3>Correct Answer: </h3><strong><?php echo $query1[0]['options']; ?></strong></label></li>
						   <?php } 
						   						  		if($query5[0]['rnk_id']==44){

								$selQry4="select  options  from ".TOSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' and ans_id!='' ";
                                $query4=showDBData( $conn, $selQry4 );
							} else if($query5[0]['rnk_id']==12){

								 $selQry4="select  options  from ".DCANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' and ans_id!='' ";
                                $query4=showDBData( $conn, $selQry4 );
								 
							} else if($query5[0]['rnk_id']==54){

								 $selQry4="select  options  from ".DNSANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' and ans_id!='' ";
                                $query4=showDBData( $conn, $selQry4 );
								 
							}else if(in_array($query5[0]['rnk_id'],$te_arr)){
								 $selQry4="select  options  from ".EDANSWER."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' and ans_id!='' ";
                                $query4=showDBData( $conn, $selQry4 );
							
							}else{
							

							 $selQry4="select  options  from ".WROPT."  where qus_id='".$query[$icount]['qus_id']."' and answer!='Y' and ans_id!='".$query[$icount]['ans_id']."' and ans_id!='' ";
							$query4=showDBData( $conn, $selQry4 );
							}
						   ?>
						<li><label  style="vertical-align:central"><h3>Other Options: </h3><strong><?php for($kcount=0;$kcount<count($query4);$kcount++) { echo ($kcount+1)." ) ".$query4[$kcount]['options']."<br>"; }?></strong></label></li>
					  </ul>
				   </div>
	
				</div>
			</div>
		</div>
		<?php $j++; } ?>
		</form>
	</div>
	</div>
	</div>
	<footer>
	<div id="footer" align="center" ><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
	</footer>
	<div class="popupWrapper">
			<div class="imgWrapper">
				<img class="" src="">
				<div  style="margin-top:20px;color:white">- Click the image to normal</div>  
			</div>
	</div>
<script type="text/javascript" src="js/jquery.min.js"></script>
<script>
	
	$(function(){
		
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show().find('img').attr('src', $(this).attr('src') );
		   $('#footer').hide();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
	});
</script>
</body>
</html> <?php

 } ?>