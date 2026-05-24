<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
//$id=50005;
$id=$_SESSION["SESS_ADMIN_ID"];
$uname=$_SESSION["name"];
$selQry="select   mqus_id,a_ans_arr,ans_arr,rgt_wrg,tot_qus  from ".MRES."   where   c_id=? /* Param: $id */  ";
$query=showDBData( $conn, $selQry );
  ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="icon" type="image/ico" href="images/favicon.ico">
<title>Competency</title>
    <script type="text/javascript" src="js/jquery.min.js"></script>
	<style>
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
		.sub-head{
			margin-left: 9.5%;
			margin-right: 9.5%;
			width:81%;
			height: 55px;
			background:#F8F8F8;
			margin-top:1%;
		}
		.scr{
			margin-left: 9.5%;
			margin-right: 9.5%;
			width: 81%;
			background: #F8F8F8;
			top: 100px;
			bottom: 30px;
			position: absolute;
			overflow-y: scroll;
			left: 1px;
		}
		.main{
			width:100%;
			height:100%;
		}	
		.header{
			width:100%;
			height:60;
			background: #eeeeee;
		}
		.header{
			background-color:#8CF19E;
			text-align:center;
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
            <td width="14%" align="right" style="padding-right:10px;" class="logotitle"><a href="userpage.php?id=<?php echo h(\$_REQUEST['id']); ?>&test=1&name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>
            </tr>
            </table>
            </form>
    </header>
    <div class="scr" >
	<div class="header"><h4>Match the following</h4> </div>
		<?php for($icount=0;$icount<count($query);$icount++){
		
		$qus_val=$query[$icount]['mqus_id'];
		$selQry1="select mqus from ".MQUS."  where mqus_id=? /* Param: $qus_val */ and  stat='A'  ";
		$query1=showDBData( $conn, $selQry1 );
		
		$selQry2="select  mans from ".MANS."  where mqus_id=? /* Param: $qus_val */ and  stat='A'  ";
		$query2=showDBData( $conn, $selQry2 );
		
		?>
		<table border="1" align="center" width="60%" style="margin-top:20px;margin-bottom:20px;">
			<tr>
				<td colspan="2"><strong>Question no: <?php echo $icount+1; ?></strong></td>
			</tr>
			<tr>
				<td width="40%"><strong>Question</strong></td>
				<td width="40%"><strong>Options</strong></td>
			</tr>
			
		<?php
		for($jcount=0;$jcount<count($query2);$jcount++) { ?>
			<tr>
				<td><?php echo $query1[$jcount]['mqus']; ?></td>
				<td><?php echo ($jcount+1).".".$query2[$jcount]['mans']; ?></td>
			</tr>
		<?php } ?>
			<tr>
				<td>Correct Answer :<strong><?php echo $query[$icount]['a_ans_arr']; ?></strong></td>
				<td>Your Answer :<strong><?php echo $query[$icount]['ans_arr']; ?></strong> &nbsp;<?php if($query[$icount]['rgt_wrg']==$query[$icount]['tot_qus']){ ?><img src="images/correct.png" width="31" height="31"><?php }else{ ?><img src="images/Buttons-accept-and-delete.jpg" width="31" height="31"><?php } ?></td>
			</tr>
		</table>
		
		<?php }
	?>
	</div>

</div>





























