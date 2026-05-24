<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$uname=$_SESSION["name"];
//function mint($time1,$time2){
//
////echo $time1;
//
//$val_t1=date_format($time1,'H:i:s');
//$val_t2=date_format($time2,'H:i:s');
//
//
//echo round(abs(strtotime($val_t1)-strtotime($val_t2)));
//
//}


function mint($older, $newer) { 
	if($older==''&&$newer==''){
		return 0;
	}else{
	  $H1 = $older->format('H'); 
	  $H2 = $newer->format('H'); 
	  $H = $H2 - $H1; 
	
	  $i1 = $older->format('i'); 
	  $i2 = $newer->format('i'); 
	  $i = $i2 - $i1; 
	
	  $s1 = $older->format('s'); 
	  $s2 = $newer->format('s'); 
	  $s = $s2 - $s1; 
	
	  if($s < 0) { 
		$i = $i -1; 
		$s = $s + 60; 
	  } 
	  if($i < 0) { 
		$H = $H - 1; 
		$i = $i + 60; 
	  } 
	  if($H < 0) { 
		$d = $d - 1; 
		$H = $H + 24; 
	  } 
	  $timespan_string = create_timespan_string( $H, $i, $s); 
	  return $timespan_string; 
	}
} 
function create_timespan_string( $H, $i, $s) 
{ 
  $timespan_string = ''; 
  $found_first_diff = false; 
  if($H >= 1 || $found_first_diff) { 
    $found_first_diff = true; 
    $timespan_string .= pluralize($H, 'hour').' '; 
  } 
  if($i >= 1 || $found_first_diff) { 
    $found_first_diff = true; 
    $timespan_string .= pluralize($i, 'minute').' '; 
  } 
  if($found_first_diff) { 
    $timespan_string .= 'and '; 
  } 
  $timespan_string .= pluralize($s, 'second'); 
  return $timespan_string; 
} 

function pluralize( $count, $text ) 
{ 
  return $count . ( ( $count == 1 ) ? ( " $text" ) : ( " ${text}s" ) ); 
} 

if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$selQry="select a.c_id,a.test_id, b.name testname,a.cr_ans,a.wr_ans,a.nt_ans,c.crew_fr,a.tot,a.test_st_time,a.test_ed_time from  ".NMWRITTENTT." as a  ,".NMTYPE." as b, ".NMMASTER." c  where a.c_id='".$_REQUEST['id']."' and a.test_id=b.id and a.c_id=c.id  order by  a.test_id asc ";
$query=showDBData( $conn, $selQry );
$uname=$_SESSION["name"];
//echo(rand(1,5));
?>
<!DOCTYPE html>
<html>
<head>
<title>Competency</title>
    <link rel="stylesheet" href="css/style.css">
	<link rel="icon" type="image/ico" href="images/favicon.ico">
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
		margin-top:1%;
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
	$(function(){
	
/*	$(".sbutton").on('click',function(e){
		var value=$(".sbutton").val();
		if(value=="Start Test"){
			var i=$(this).h5.va;
			alert('are you ready');	
			window.location="testpage.php";
		}else{
			alert('You already finished');	
		}
*/		
	//});
	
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
        <td width="3%"><a href="manuals.php?name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>               
      </tr>
    </table>
  </header>

    <div class="testhead">
    	<?php for($icount=0;$icount<count($query);$icount++){ ?>
   	  <div class="leftdiv">
                <div class="left-page">
                    <h5><?php echo $query[$icount]['testname'];?></h5>
                </div>
                <div class="right-page">
                         <div style="align-self:center;margin-top:12%;margin-bottom:12%;" >
                          <a href="nmviewtest.php?test=<?php echo $query[$icount]['test_id'];?>&id=<?php echo $query[$icount]['c_id'];?>&name=<?php echo h(\$_REQUEST['name']); ?>" ><img  src="images/click.png" width="60%" height="60" /></a>
						  </div>
                </div> 
                <div>
                    <p style="color:white;padding-left:6px;">Marks Obtain:<?php echo number_format(($query[$icount]['cr_ans']*100)/($query[$icount]['tot']),2)."%";?>  </p>
                </div>
                <div>
                    <p style="color:white;padding-left:6px;">Correct Answer:<?php echo $query[$icount]['cr_ans'];?>  & Wrong Answer:<?php echo $query[$icount]['wr_ans'];?> & Not Answer:<?php echo $query[$icount]['nt_ans'];?> </p>
					<p style="color:white;padding-left:6px;">Time Taken:<?php echo mint($query[$icount]['test_st_time'],$query[$icount]['test_ed_time']);?></p>
                </div>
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

