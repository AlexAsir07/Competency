<?php
error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();
$uname=$_SESSION["name"];
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }


if($_REQUEST["hdnFrmAdd"]=="addcompleted"){
	$cname=$_REQUEST["txtremark"];
			$insqry="insert into ".REMARKS." (c_id,remarks,add_by) values (?,?,?) ";
			$var = array( $_REQUEST['id'],$cname,$_SESSION["name"] );
			//$insqry1="insert into Competency.dbo.cpt_login_detail (username,pasword,usertype) values (?,?,?) ";
			//$var1 = array($cname, $cdc,"user");

            if (!sqlsrv_query($conn, $insqry, $var) )
                 {
            die('Error: ' . sqlsrv_errors());
                 }
			$selqry3="select a.remarks,c.crew_name,c.cdc_no,a.add_by as aname from  ".REMARKS." as a , ".CREWDETAILS." as c  where  a.c_id='".$_REQUEST['id']."' and a.c_id=c.c_id     ";
			$query3=sqlsrv_query( $conn, $selqry3 );
			
			?><style>
			.addremark {
				display:none;				
			}
			
			</style><?php
}
	 $selqry3="select a.remarks,c.crew_name,c.cdc_no,a.add_by as aname from  ".REMARKS." as a , ".CREWDETAILS." as c  where  a.c_id='".$_REQUEST['id']."' and a.c_id=c.c_id     ";
	 $query3=sqlsrv_query( $conn, $selqry3 );
	
	 $selqry4="select tr_name from  ".TRAINING ."    ";
	 $query4=sqlsrv_query( $conn, $selqry4 );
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

</style>
<script language="javascript" type="text/javascript">
$(function(){

	$('.rebutton').on('click',function(){
		$('.ortest1').hide();
		$('.rebutton').hide();
		$('.orhead').hide();
		$('.addremark').show();
	});
	$('.tr1').on('click',function(){
		//var value=$(this).attr("value");
		var txt = $.trim($(this).text());
		var box = $(".txtre");
		box.val(box.val() + txt +',');		
		//$(".txtre").append(value+", ");
	});
	$(".addbutton").on('click',function(e){
		var name = $(".txtre").val();
		if(name === '') {
			alert('Please Enter Remark');
			$(".txtre").focus();
		}else{
			$("#hdnFrmAdd").val("addcompleted");
			alert($("#hdnFrmAdd").val());
			document.formcrew.submit();
		}
	});
	$(".closebutton").on('click',function(e){
	location.reload();	
	});
/*	$('.rebutton').on('click',function(){
		alert('vijay');
	});
*/});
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
            <td width="35%" >&nbsp;</td>        
            <td width="3%" height="26" align="left" >&nbsp;</td>
            <td width="3%" height="26" align="left" >&nbsp;</td>
            <td width="2%" align="right" >&nbsp;</td>  
            <td width="25%"  align="right" style="font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;font-size:14px" ><?php echo "Welcome  ".$uname;?></td>                        
            <td width="21%" align="right" style="padding-right:10px;" class="logotitle"><a href="divadmin.php?name=<?php echo h(\$_REQUEST['name']); ?>" >Close</a></td>
            </tr>
            </table>
            </form>
    </header>
        	<div class="orhead">Remarks</div>

	<div class="ortest">
    	<div class="ortest1" >
        	<?php  $i=1; $rr=sqlsrv_has_rows($query3); if($rr==true) { while ($row3 = sqlsrv_fetch_array($query3, SQLSRV_FETCH_NUMERIC) )  { ?>
        	<div class="ortest2" >
                <div style="margin-top:4px;">Remarks: <br>
                	<textarea style="width:99%" readonly><?php echo $row3[0]; ?></textarea>
                </div>
                <div>
                	By <?php echo $row3[3]; ?>
                </div>
            </div>
            <?php $i++; } } else { ?>
        	<div class="ortest2" >
                <div style="margin-top:4px;" align="center">
                	No Remarks....
                </div>
            </div>
            <?php }?>
			<div class="ortest1" >
				<div>
				<?php  $i=1;  while ($row4 = sqlsrv_fetch_array($query4, SQLSRV_FETCH_NUMERIC) )   { ?>
				<button class="tr1" value="<?php echo attr($row4[0]); ?>"><?php echo $row4[0];?></button>
				<?php $i++;} ?>
				</div>
			<form  id="formcrew" name="formcrew" method="post">
  <?php echo csrf_field(); ?>
			<input type="hidden" name="hdnFrmAdd" id="hdnFrmAdd" />
				<div align="left" style="padding-top:30px;"> Remark: </div>
				<div> <textarea style="width:99%" name="txtremark" class="txtre"></textarea> </div>
				<div align="center"><input type="submit" class="addbutton" value="Add"></div>
			</form>
        </div>
				</div>

    </div>
    <footer>
        <div id="footer" align="center" style="margin-top:2%"> 2015 Synergy Group. All rights reserved. </div>
    </footer>
</body>
</html>
