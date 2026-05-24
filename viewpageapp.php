<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$uname=$_SESSION["name"];





if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }



	
	
	$selqry3="select distinct b.qus,a.ans mark,b.ans ,a.remarks,c.crew_name,c.cdc_no,c.result from  ".ATTORALTESTANS." as a ,".ATTORALTEST." as b, ".CREWDETAILS." as c where  a.c_id='".$_REQUEST['id']."' and a.rqus_id=b.rqus_id  and a.c_id=c.c_id ";
	$query3=showDBData( $conn, $selqry3 );
	
	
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
		top:94px;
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
				<td width="9%" align="right" ><img src="images/cm.jpg" width="255" height="34" class="cimg" /></td>                        
				<td width="25%" >&nbsp;</td>        
				<td width="3%" height="26" align="left" >&nbsp;</td>
				<td width="13%" height="26" align="left" ></td>
				<td width="2%" align="right" >&nbsp;</td>  
				<td width="25%"  align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
				<td width="21%" align="right" style="padding-right:10px;" class="logotitle"><?php if($query3[0]['result']=='Re-evaluate after training' or $query3[0]['result']=='Re-evaluation Interview') { ?><a href="reoraltest.php?id=<?php echo h(\$_REQUEST['id']);?>&re=<?php echo $query3[0]['result'];?>&name=<?php echo h(\$_REQUEST['name']); ?>">Re-Test</a> | <?php } ?> <a href="oralpage.php?name=<?php echo h(\$_REQUEST['name']); ?>&id=<?php echo h(\$_REQUEST['id']);?>" >Close</a></td>
				</tr>
				</table>
				</form>
		</header>
				<div class="orhead"> Oral Test</div>
					<div class="ortest">
			<form  id="formcrew" name="formcrew" method="post">
  <?php echo csrf_field(); ?>
			<div class="ortest1" >
				<?php  $i=1; for($kjcount=0;$kjcount<count($query3);$kjcount++)  { ?>
				<div class="ortest2" >
					<div style="margin-top:4px;"><?php if($query3[$kjcount]['qus']!='') {  echo $i.".".$query3[$kjcount]['qus']; } else{ echo $i.".".$query3[$kjcount]['remarks']; ?> <?php } ?></div><br><br>
					<div style="margin-top:6px;">Answer:<strong><?php echo $query3[$kjcount]['ans']; ?></strong></div><br><br>
					<div style="margin-top:4px;">Mark:<?php echo $query3[$kjcount]['mark']; ?></div>
					<div style="margin-top:4px;"><?php if($query3[$kjcount]['qus']!='') { ?>Remarks: <br>
						<textarea style="width:99%" readonly><?php echo $query3[$kjcount]['remarks']; ?></textarea>
					<?php } ?>
					</div>
				</div>
				<?php $i++; } ?>
			</div>
			</form>
					<div class="orhead"></div>
	
		</div>
		<footer>
			<div id="footer" align="center" style="margin-top:2%">&nbsp;2015 Synergy Group. All rights reserved. </div>
		</footer>
	</body>
	</html>
	<?php 
	
	
	
	

?>
