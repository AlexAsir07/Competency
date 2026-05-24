<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$ip = getenv("REMOTE_ADDR") ;
$te_arr = array(16,17,24,42);

//$_SESSION["SESS_ADMIN_ID"];  and user_ip !='$ip'
 $selQry="select distinct c.t_id test_id,b.test_name,c.rank from  ".CREWDETAILS." as a   left join  ".TESTMASTER." c  on  c.rank =a.Rank  left join ".TESTMAS." b on c.t_id=b.test_id   where a.c_id='".$_SESSION["SESS_ADMIN_ID"]."' and   c.stat='A'  ";
$query=showDBData( $conn, $selQry );

$uname=$_SESSION["name"];


//$idletime=60;//after 60 seconds the user gets logged out
//if (time()-$_SESSION['timestamp']>$idletime){
//	header("Location:logout.php");
//}else{
//    $_SESSION['timestamp']=time();
//}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Competency</title>
	<link rel="icon" type="image/ico" href="images/favicon.ico">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/ui.js"></script>
    <style>
	html,body{
		width:100%;
		height:100%;
	}
	.logotitle{
	border-right: thin solid #B3AFAF;
	font-size:14px;
	font-family:Constantia, "Lucida Bright", "DejaVu Serif", Georgia, serif;
	font-style:normal;
	font-weight:normal;
	}
	.input{
	width:100%;
	}
	#footer {
	margin-left:9.4%;
	margin-right:9.5%;
	width: 81.1%;
	position: absolute;
	bottom:0px;
	height: 2%;   /* Height of the footer */
	color: #0024BD;
	font-size: 9px;
	left: 2px;
	}
	.testhead{
		width:81%;
		margin-left:9.5%;
		margin-right:9.5%;
		border: 1px solid #cdcdcd;
		background: #F7F7F7;
		overflow:auto;
		height:85vh;
}
	.leftdiv{
		width:40%;
		margin-top:2%;
		margin-bottom:1%;
		margin-left:6.5%;
		float:left;
		border: 1px solid #cdcdcd;
		background:#043343;
		border-radius: 2.5%;
		box-shadow: 10px 10px 5px #888888;
	}
	.rightdiv{
	width:50%;
	margin-left:3%;
		margin-top:2%;
	float:left;
    border: 1px solid #cdcdcd;
    background: #ffffff;
}
.left-page{
    margin-left: 2%;
	    float: left;
		width:75%;
		color:white;
}
.right-page{
	    float: left;
		width:20%;
}
.tab{
	margin-left:9.5%;
	margin-right:9.5%;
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
    <script>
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
		
		});
	</script>
</head>
<body >
<div >
  <header>
    <table  class="tab" width="81.5%"  border="0" height="26" bgcolor="#FFFFFF" bordercolor="#FFFFFF" bordercolordark="#FFFFFF">
      <tr>
         <td width="10%" align="right" class="logotitle"><img src="images/cm.jpg" width="172" height="24" class="cimg" /></td>                        
        <td width="26%" class="logotitle">&nbsp;</td>        
        <td width="3%" height="26" align="left" class="logotitle" >Home</td>
        <td width="4%" height="26" align="left" class="logotitle" >Profile</td>
        <td width="4%" height="26" align="left" class="logotitle">Progress</td>
        <td width="5%" height="26" align="left" class="logotitle">Programs</td>
        <td width="6%" height="26" align="left" class="logotitle">Discussion</td>
        <td width="20%" class="logotitle" align="left" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?>  </td>        
        <td width="3%"><a href="logout1.php" style="font-family:Arial, Helvetica, sans-serif font-size:14px; text-decoration:underline; color:black;">Logout</a></td>               
      </tr>
    </table>
  </header>
  <div class="time" style="display:none"></div>
  <div class="mar" style="color:#FFFFFF"><marquee>You should get minimum 60% in each test.</marquee></div>
    <div class="testhead">
    	<?php for($icount=0;$icount<count($query);$icount++){ ?>
   	  <div class="leftdiv">
      			<?php  
				$selQry1="select test_id test_id,cr_ans,tot from ".WRANSCUM."  where test_id='".$query[$icount]['test_id']."'  and c_id='".$_SESSION['SESS_ADMIN_ID']."' ";
				$query1=showDBData( $conn, $selQry1 );
				 if( $query1[0]['test_id']!="") { { if($query[$icount]['test_id']!=2) { for($jcount=0;$jcount<count($query1);$jcount++) {?>
                <div class="left-page">
                    <h5><?php echo $query[$icount]['test_name'];?></h5>
                    <p><?php echo number_format(($query1[$jcount]['cr_ans']*100/$query1[$jcount]['tot']),2); ?> %</p>
                </div>
            	<div class="right-page">
                 <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
				 <?php if($query[0]['rank']!=12 && $query[0]['rank']!=54  && !in_array($query[0]['rank'],$te_arr)){ ?>
				 <a href="viewtestuser.php?test=<?php echo $query[$icount]['test_id'];?>"><img  src="images/done.jpg" width="60%" height="60" /></a>
				 
				 
				 <?php } else {?>
				 <img  src="images/done.jpg" width="60%" height="60" />
				 <?php } ?>
				 </div>
                 </div>
				 <?php } }elseif($query[$icount]['test_id']==2) { 
				 
				 
				$selQry8="select sum(rgt_wrg) as mark,sum(tot_qus) as tot ,count(tot_qus) as num from ".MRES."  where  c_id='".$_SESSION['SESS_ADMIN_ID']."' ";
				$query8=showDBData( $conn, $selQry8 ); 
				
				if($query8[0]['num']>2) { ?>
                <div class="left-page">
                    <h5><?php echo $query[$icount]['test_name'];?></h5>
                    <p><?php echo number_format(($query8[0]['mark']/$query8[0]['tot'])*100,2); ?> %</p>
                </div>
            	<div class="right-page">
                 <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
				 <a href="viewdraguser.php?test=<?php echo $query[$icount]['test_id'];?>"><img  src="images/done.jpg" width="60%" height="60" /></a>
				 </div>
                 </div>		
				<?php } else {  ?>	
				
                <div class="left-page">
                    <h5><?php echo $query[$icount]['test_name'];?></h5>
                    <p>0%</p>
                </div>
                <div class="right-page">
                         <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
                          <a href="dragdrop.php?test=<?php echo $query[$icount]['test_id'];?>" ><img  src="images/click.png" width="60%" height="60" /></a></div>
                    </div> 
      </div> 
				
				
				
				
				
				<?php } } }} else {?>				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
				 
                <div class="left-page">
                    <h5><?php echo $query[$icount]['test_name'];?></h5>
                    <p>0%</p>
                </div>
                <div class="right-page">
                         <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
                         <?php  if($query[$icount]['test_id']==2){ ?><a href="dragdrop.php?test=<?php echo $query[$icount]['test_id'];?>" ><img  src="images/click.png" width="60%" height="60" /></a><?php }else{ ?><a href="divtest.php?test=<?php echo $query[$icount]['test_id'];?>" ><img  src="images/click.png" width="60%" height="60" /></a><?php } ?></div>
                    </div> <?php } ?>
      </div> 
      <?php } ?>
    </div>
    
    <footer>
        <div id="footer" align="center" style="margin-top:2%"><img src="images/00A9-500x500.png"/>&nbsp;2015 Synergy Group. All rights reserved. </div>
  </footer>
  <!---- Content -->
    
</div>
</body>
</html>
