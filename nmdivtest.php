<?php
error_reporting(0);
include "includes/common.php";
$time = date('H:i:s');
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_NMADMIN_ID"]=="" ){?><script>window.location="navios_login.php";</script><?php }

$selQry11="SELECT distinct a.id,a.crew_fr,a.crew_ls,b.rank,a.cdc,d.name,a.code,a.type  FROM ".NMMASTER." a  left join ".RANKMASTER." b on a.rank=b.id  left join ".NMTYPE." d on a.type=d.id  where a.id='".$_SESSION["SESS_NMADMIN_ID"]."' ";
$query11=showDBData( $conn, $selQry11 );



$selQry121="select  *  from ".NMWTEMP."    where test_id='".$query11[0]['type']."' and c_id= '".$_SESSION["SESS_NMADMIN_ID"]."' ";
$query121=showDBData( $conn, $selQry121 );

if($query121[0]['qus_id']!=''){
//echo "vijay";
for($mj=0;$mj<count($query121);$mj++){
	$qus_arr[]=$query121[$mj]['qus_id'];
}
$qus_id_arr= implode(",",$qus_arr);	
	 
	$selQry="select   distinct '1' a,a.qus_id,a.qus,a.image_filename,a.typ_id from ".NMQUESTION." as a  where a.qus_id in($qus_id_arr)  and typ_id='".$query11[0]['type']."' and  a.stat='A'  ";
	$query=showDBData( $conn, $selQry );
}
else
{
//echo "kumar";

	$selQry="select     '1' a,a.qus_id,a.qus,a.image_filename,a.typ_id from ".NMQUESTION." as a  where   typ_id='".$query11[0]['type']."'  and stat='A' ORDER BY a.qus_id asc ";
	$query=showDBData( $conn, $selQry );

}

$uname=$_SESSION["nmname"];

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Competency</title>

<link rel="icon" type="image/ico" href="images/favicon.ico">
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
    </div>

    <div class="scr" >
			<div class="border" style="background:#F9F4F4" >
				<div class="header"><h4><?php  echo $query11[0]['name'];  ?>  </h4>       
				</div>
				<form class="formcrew" id="formcrew" name="formcrew" method="post" action="nmexam.php" >
  <?php echo csrf_field(); ?>
				<?php  if($query[0]['a']==1){ 
					   $j=1; for($icount=0;$icount<count($query);$icount++) { 
						if($query121[0]['qus_id']==''){
							$insqry="insert into ".NMWTEMP." (test_id,qus_id,c_id) values (?,?,?) ";
							$var = array($query[$icount]['typ_id'],$query[$icount]['qus_id'],$_SESSION["SESS_NMADMIN_ID"]);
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
							<h3> <?php echo $j; ?>. <?php echo (stripslashes($query[$icount]['qus'])); ?></h3>
							<input type="hidden" name="hdnFrmAddAction1" id="hdnFrmAddAction1" class="idval1" value="<?php echo attr($time); ?>" />
							<input type="hidden" name="hdnFrmAddid" id="hdnFrmAddid"  value="<?php echo attr($_SESSION["SESS_NMADMIN_ID"]); ?>" />
							<input type="hidden" name="hdnFrmAddAction" id="hdnFrmAddAction" class="idval" value="<?php echo attr($j); ?>" />
							<input type="hidden" name="hdnqusval<?php echo $j; ?>" id="hdnqusval<?php echo $j; ?>" value="<?php echo attr($query[$icount]['qus_id']); ?>" />
							<input type="hidden" name="hdntestval" id="hdntestval" value="<?php echo attr($query[$icount]['typ_id']); ?>" />
							<div class="options" viewsource="no">
							  <ul>
							  <?php 
							  		
							  		$selQry1="select options,answer,ans_id from ".NMANSWER."  where qus_id='".$query[$icount]['qus_id']."' and options!='' order by ans_id asc  ";
									$query1=showDBData( $conn, $selQry1 );
									
									
									$selQry66="select ans_id from ".NMWTEMP."  where qus_id='".$query[$icount]['qus_id']."' and c_id='".$_SESSION["SESS_NMADMIN_ID"]."' ";
									$query66=showDBData( $conn, $selQry66 );
									$i=1;
									for ($kj=0;$kj<count($query1);$kj++) {
									 ?>
								   <li><input type="radio" onClick="return callAddValidFun(<?php echo $query[$icount]['qus_id']; ?>,<?php echo $query1[$kj]['ans_id']; ?>,<?php echo $_SESSION["SESS_NMADMIN_ID"]; ?>);" name="radio<?php echo $j; ?>"  class="radio<?php echo $j; ?>" id="<?php echo $j.$i; ?>" value="<?php echo attr($query1[$kj]['ans_id']."_".$query1[$kj]['answer']); ?>" <?php if($query1[$kj]['ans_id']==$query66[0]['ans_id']){?> checked="checked"<?php } ?> /><label for="<?php echo $j.$i; ?>"><?php echo $query1[$kj]['options']; ?></label></li>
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
</div>
<footer>
        <div id="footer" align="center" >&nbsp;2015 Synergy Group. All rights reserved. </div>
</footer>
<script type="text/javascript" src="js/jquery.min.js"></script>

<script language="javascript" type="text/javascript">
		function callAddValidFun(q_id,ans_id,c_id){
		
		var dataString = 'qus_id='+ q_id +'&ans_id='+ans_id +'&c_id='+c_id;
		$.ajax
		({
		type: "POST",
		url: "nm_temp_wrt.php",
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
