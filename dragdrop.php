<?php   

error_reporting(0);
include "includes/common.php";
$conn=estDBConnForcontinentalwhoswho();

if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }
$uname=$_SESSION["name"];

$time = date('H:i:s');
$selQry122="select  a.test_name  from ".TESTMAS." as a  where  test_id='".$_REQUEST['test']."' and  stat='A'   ";
$query122=showDBData( $conn, $selQry122 );

$selQry11="select  b.lvl_id,b.typ_id from ".CREWDETAILS." as a  left join ".RANKMASTER." b on a.Rank=b.id  where c_id='".$_SESSION["SESS_ADMIN_ID"]."' and stat='A' ";
$query11=showDBData( $conn, $selQry11 );


if($_REQUEST['editIdVal']==""){
$selQry="select  top 3 mqa_id,mans_ar  from ".MARR." as a  where  stat='A' and lvl_id='".$query11[0]['lvl_id']."' and typ_id='".$query11[0]['typ_id']."' ORDER BY newid() ";
$query=showDBData( $conn, $selQry );

$qus_id=array();
for($icou=0;$icou<count($query);$icou++){

$qus_id[]=$query[$icou]['mqa_id'];
	

}
$_SESSION['qus_id']=$qus_id;
$start=$qus_id[0];
$next=1;

}else {
$qus_id[]=$_SESSION['qus_id'];
$no=$_REQUEST['editIdVal'];
$start=$qus_id[0][$no];
$next=$_REQUEST['editIdVal']+1;
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<link rel="icon" type="image/ico" href="images/favicon.ico">
	<title>Competency</title>
	<style type="text/css">
		/* DEMO CSS */
		body{
			width:100%;
			margin:0px;
			padding:0px;
			font-family: Trebuchet MS, Lucida Sans Unicode, Arial, sans-serif;	/* Font to use */
		}
		#heading{
			height:100px;
		}
		
		/* END DEMO CSS */
		
		#dragScriptContainer{	/* BIG DIV containing HTML needed for the entire script */
			width:600px;
			margin:0 auto;
			border:1px solid #000;
			height:600px;
			margin-top:20px;
			padding:3px;
			-moz-user-select:no;
		}
		
		#questionDiv{	/* Big div for all the questions */
			float:left;
			height:92%;
			width:350px;
			border:1px solid #000;
			padding:2px;
		}
		#answerDiv{	/* Big div for all the answers */
			float:right;
			height:92%;
			width:200px;
			border:1px solid #000;
			padding:2px;	
		}
		
		#questionDiv div,#answerDiv div,#dragContent div{	/* General rules for small divs - i.e. specific questions and answers */
			width:170px;
			word-wrap: break-word;
			height:50px;	
			float:left;
			margin-right:2px;
			margin-bottom:2px;
			text-align:center;
		}
		
		#dragContent div{	/* Drag content div - i.e. specific answers when they are beeing dragged */
			border:1px solid #000;
		}
		
		#answerDiv .dragDropSmallBox{	/* Small answer divs */
			border:1px solid #000;
			cursor:pointer;
		}
		
		#questionDiv .dragDropSmallBox{	/* Small answer divs */
			border:1px solid #000;
			cursor:pointer;
			background-color:#E2EBED; /* Light blue background color */
		}
		
		#questionDiv div div{	/* DIV after it has been dragged from right to left box */
			margin:0px;
			border:0px;
			padding:0px;
			background-color:#FFF;
		}
		#questionDiv .destinationBox{	/* Small empty boxes for the questions - i.e. where answers could be dragged */
			border:0px;
			background-color:#DDD;
			width:160px;
			height:52px;
			
		
			
		}
	
		#dragContent div{
			background-color:#FFF;
		}
	
		#questionDiv .dragContentOver{	/* Mouse over question boxes - i.e. indicating where dragged element will be appended if mouse button is relased */
			border:1px solid #F00;
		}
		
		#answerDiv.dragContentOver{	/* Mouse over answer box - i.e. indicating where dragged element will be appended if mouse button is relased */
			border:1px solid #F00;
		}
		
		/* NEVER CHANGE THIS */
		#dragContent{
			position:absolute;
			display:none;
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
		.sub-head{
			margin-left: 9.5%;
			margin-right: 9.5%;
			width:81%;
			height: 75px;
			background:#F8F8F8;
			margin-top:1%;
		}
		.scr{
			margin-left: 9.5%;
			margin-right: 9.5%;
			width: 81%;
			background: #F8F8F8;
			top: 120px;
			bottom: 30px;
			position: absolute;
			overflow-y: scroll;
			left: 1px;
		}
		.main{
			width:100%;
			height:100%;
		}
		</style>
	<script type="text/javascript">

	/************************************************************************************************************
	(C) www.dhtmlgoodies.com, November 2005
	
	This is a script from www.dhtmlgoodies.com. You will find this and a lot of other scripts at our website.	
	
	Terms of use:
	You are free to use this script as long as the copyright message is kept intact. However, you may not
	redistribute, sell or repost it without our permission.
	
	Thank you!
	
	www.dhtmlgoodies.com
	Alf Magne Kalleland
	
	************************************************************************************************************/
		
	var shuffleQuestions = true;	/* Shuffle questions ? */
	var shuffleAnswers = true;	/* Shuffle answers ? */
	var lockedAfterDrag = false;	/* Lock items after they have been dragged, i.e. the user get's only one shot for the correct answer */
	
	function quizIsFinished()
	{
		// This function is called when everything is solved		
		
	}
	
	
	/* Don't change anything below here */
	var dragContentDiv = false;
	var dragContent = false;
	
	var dragSource = false;
	var dragDropTimer = -1;
	var destinationObjArray = new Array();
	var destination = false;
	var dragSourceParent = false;
	var dragSourceNextSibling = false;
	var answerDiv;
	var questionDiv;	
	var sourceObjectArray = new Array();
	var arrayOfEmptyBoxes = new Array();
	var arrayOfAnswers = new Array();
	
	function getTopPos(inputObj)
	{		
	  if(!inputObj || !inputObj.offsetTop)return 0;		
	  var returnValue = inputObj.offsetTop;
	  while((inputObj = inputObj.offsetParent) != null)returnValue += inputObj.offsetTop;
	  return returnValue;
	}
	
	function getLeftPos(inputObj)
	{
	  if(!inputObj || !inputObj.offsetLeft)return 0;	
	  var returnValue = inputObj.offsetLeft;
	  while((inputObj = inputObj.offsetParent) != null)returnValue += inputObj.offsetLeft;
	  return returnValue;
	}
		
	function cancelEvent()
	{
		return false;
	}
	
	function initDragDrop(e)
	{
		if(document.all)e = event;
		if(lockedAfterDrag && this.parentNode.parentNode.id=='questionDiv')return;
		dragContentDiv.style.left = e.clientX  + Math.max(document.documentElement.scrollLeft,document.body.scrollLeft) + 'px';
		dragContentDiv.style.top = e.clientY  + Math.max(document.documentElement.scrollTop,document.body.scrollTop) + 'px';
		dragSource = this;
		dragSourceParent = this.parentNode;
		dragSourceNextSibling = false;
		if(this.nextSibling)dragSourceNextSibling = this.nextSibling;
		if(!dragSourceNextSibling.tagName)dragSourceNextSibling = dragSourceNextSibling.nextSibling;
		
		dragDropTimer=0;
		timeoutBeforeDrag();
		
		return false;
	}
	
	function timeoutBeforeDrag(){
		if(dragDropTimer>=0 && dragDropTimer<10){
			dragDropTimer = dragDropTimer +1;
			setTimeout('timeoutBeforeDrag()',10);
			return;
		}
		if(dragDropTimer>=10){
			dragContentDiv.style.display='block';
			dragContentDiv.innerHTML = '';
			dragContentDiv.appendChild(dragSource);
		
			
		}		
	}
	
	function dragDropMove(e)
	{
		if(dragDropTimer<10){
			return;
		}
		
		if(document.all)e = event;
		
		var scrollTop = Math.max(document.documentElement.scrollTop,document.body.scrollTop);
		var scrollLeft = Math.max(document.documentElement.scrollLeft,document.body.scrollLeft);
		
		dragContentDiv.style.left = e.clientX + scrollLeft + 'px';
		dragContentDiv.style.top = e.clientY + scrollTop + 'px';
		
		var dragWidth = dragSource.offsetWidth;
		var dragHeight = dragSource.offsetHeight;
		

		var objFound = false;
		
		var mouseX = e.clientX + scrollLeft;
		var mouseY = e.clientY + scrollTop;
		
		destination = false;
		for(var no=0;no<destinationObjArray.length;no++){
			var left = destinationObjArray[no]['left'];
			var top = destinationObjArray[no]['top'];
			var width = destinationObjArray[no]['width'];
			var height = destinationObjArray[no]['height'];
			
			destinationObjArray[no]['obj'].className = 'destinationBox';
			var subs = destinationObjArray[no]['obj'].getElementsByTagName('DIV');
			if(!objFound && subs.length==0){
				if(mouseX < (left/1 + width/1) && (mouseX + dragWidth/1) >left && mouseY < (top/1 + height/1) && (mouseY + dragHeight/1) >top){
					destinationObjArray[no]['obj'].className='dragContentOver';
					destination = destinationObjArray[no]['obj'];					
					objFound = true;
				}		
			}	
		}
		
		sourceObjectArray['obj'].className='';
		
		if(!objFound){
			var left = sourceObjectArray['left'];
			var top = sourceObjectArray['top'];
			var width = sourceObjectArray['width'];
			var height = sourceObjectArray['height'];
						
			if(mouseX < (left/1 + width/1) && (mouseX + dragWidth/1) >left && mouseY < (top/1 + height/1) && (mouseY + dragHeight/1) >top){
				destination = sourceObjectArray['obj'];
				sourceObjectArray['obj'].className='dragContentOver';
			}
		}
		return false;
	}
	
	
	function dragDropEnd()
	{
		if(dragDropTimer<10){
			dragDropTimer = -1;
			return;
		}
		dragContentDiv.style.display='none';
		sourceObjectArray['obj'].style.backgroundColor = '#FFF';
		if(destination){
			destination.appendChild(dragSource);
			destination.className='destinationBox';
			
			// Check if position is correct, i.e. correct answer to the question
			
			if(!destination.id || destination.id!='answerDiv'){
				var previousEl = dragSource.parentNode.previousSibling;
				if(!previousEl.tagName)previousEl = previousEl.previousSibling;
				var numericId = previousEl.id.replace(/[^0-9]/g,'');
				var numericIdSource = dragSource.id.replace(/[^0-9]/g,'');
				if(numericId==numericIdSource){
					$("#hdnqus").val(numericId);
					
				}
				else{
					$("#hdnqus").val(numericId);			
			}
							
			}
			
			if(destination.id && destination.id=='answerDiv'){
				dragSource.className='dragDropSmallBox';
			}
			
		}else{
			if(dragSourceNextSibling)
				dragSourceNextSibling.parentNode.insertBefore(dragSource,dragSourceNextSibling);
			else
				dragSourceParent.appendChild(dragSource);
		}
		dragDropTimer = -1;
		dragSourceNextSibling = false;
		dragSourceParent = false;
		destination = false;
	}
	
	function checkAllAnswers()
	{	
		for(var no=0;no<arrayOfEmptyBoxes.length;no++){
			var sub = arrayOfEmptyBoxes[no].getElementsByTagName('DIV');
			if(sub.length==0)return;
			
			if(sub[0].className!='correctAnswer'){
				return;
			}	
			
		}	
		
		quizIsFinished();	
	}
	

	
	function resetPositions()
	{
		if(dragDropTimer>=10)return;
		
		for(var no=0;no<destinationObjArray.length;no++){
			if(destinationObjArray[no]['obj']){
				destinationObjArray[no]['left'] = getLeftPos(destinationObjArray[no]['obj'])
				destinationObjArray[no]['top'] = getTopPos(destinationObjArray[no]['obj'])	
			}		
			
		}
		sourceObjectArray['left'] = getLeftPos(answerDiv);
		sourceObjectArray['top'] = getTopPos(answerDiv);		
	}
	
	
	function initDragDropScript()
	{
		dragContentDiv = document.getElementById('dragContent');
		
		answerDiv = document.getElementById('answerDiv');
		answerDiv.onselectstart = cancelEvent;
		var divs = answerDiv.getElementsByTagName('DIV');
		var answers = new Array();
		
		for(var no=0;no<divs.length;no++){
			if(divs[no].className=='dragDropSmallBox'){
				divs[no].onmousedown = initDragDrop;
				answers[answers.length] = divs[no];
				arrayOfAnswers[arrayOfAnswers.length] = divs[no];
			}
			
		}	
		
		if(shuffleAnswers){
			for(var no=0;no<(answers.length*10);no++){
				var randomIndex = Math.floor(Math.random() * answers.length);
				answerDiv.appendChild(answers[randomIndex]);
			}		
		}
		
		sourceObjectArray['obj'] = answerDiv;
		sourceObjectArray['left'] = getLeftPos(answerDiv);
		sourceObjectArray['top'] = getTopPos(answerDiv);
		sourceObjectArray['width'] = answerDiv.offsetWidth;
		sourceObjectArray['height'] = answerDiv.offsetHeight;
		
		
		questionDiv = document.getElementById('questionDiv');
		
		questionDiv.onselectstart = cancelEvent;
		var divs = questionDiv.getElementsByTagName('DIV');
		
		var questions = new Array();
		var questionsOpenBoxes = new Array();
		

		for(var no=0;no<divs.length;no++){
			if(divs[no].className=='destinationBox'){
				var index = destinationObjArray.length;
				destinationObjArray[index] = new Array();
				destinationObjArray[index]['obj'] = divs[no];
				destinationObjArray[index]['left'] = getLeftPos(divs[no])
				destinationObjArray[index]['top'] = getTopPos(divs[no])
				destinationObjArray[index]['width'] = divs[no].offsetWidth;
				destinationObjArray[index]['height'] = divs[no].offsetHeight;
				questionsOpenBoxes[questionsOpenBoxes.length] = divs[no];
				arrayOfEmptyBoxes[arrayOfEmptyBoxes.length] = divs[no];
			}
			if(divs[no].className=='dragDropSmallBox'){
				questions[questions.length] = divs[no];
			}
				
		}
		
		if(shuffleQuestions){
			for(var no=0;no<(questions.length*10);no++){
				var randomIndex = Math.floor(Math.random() * questions.length);

				questionDiv.appendChild(questions[randomIndex]);			
				questionDiv.appendChild(questionsOpenBoxes[randomIndex]);		
				
				destinationObjArray[destinationObjArray.length] = destinationObjArray[randomIndex];
				destinationObjArray.splice(randomIndex,1);	
				
				questionsOpenBoxes[questionsOpenBoxes.length] = questionsOpenBoxes[randomIndex];
				questionsOpenBoxes.splice(randomIndex,1);
				questions[questions.length] = questions[randomIndex];
				questions.splice(randomIndex,1);	
				
				
			}		
		}
		
		questionDiv.style.visibility = 'visible';
		answerDiv.style.visibility = 'visible';
		
		document.documentElement.onmouseup = dragDropEnd;	
		document.documentElement.onmousemove = dragDropMove;	
		setTimeout('resetPositions()',150);
		window.onresize = resetPositions;
	}


	/* Reset the form */
	function dragDropResetForm()
	{
		for(var no=0;no<arrayOfAnswers.length;no++){
			arrayOfAnswers[no].className='dragDropSmallBox'
			answerDiv.appendChild(arrayOfAnswers[no]);			
		}	
	}
	
	window.onload = initDragDropScript;
	
	</script>
	

</head>

<body>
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
        <td width="14%" align="right" style="padding-right:10px;" class="logotitle"><a href="logout.php" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; text-decoration:underline; color:black;">Logout</a></td>
        </tr>
        </table>
        </form>
    </header>
    <div class="sub-head">
        <div class="time">Don't Click Back Button</div>
        <div class="mar"><strong><center>Match the Following</center></strong></div>
        <div class="mar"><strong><center>Drag and Drop the answers</center></strong></div>
    </div>
    <div class="scr" >

	<form class="formcrew" id="formcrew" name="formcrew" method="post" action="abc.php" >
  <?php echo csrf_field(); ?>
	<div id="dragScriptContainer">
	<input type="hidden" name="hdnqusval" id="hdnqusval" value="<?php echo attr($start); ?>" />
	<input type="hidden" name="hdnqusval1" id="hdnqusval1" value="<?php echo attr($time); ?>" />
	<input type="hidden" name="hdnqus[]" id="hdnqus"  />
	<div><div align="left"><strong>Question</strong></div> <div align="right"><strong>Answer</strong></div></div>		
	<div id="questionDiv">
		
		<?php  $selQry1="select mqus from ".MQUS."  where mqus_id=? /* Param: $start */ and  stat='A'  ";
			   $query1=showDBData( $conn, $selQry1 );
			   for($jcount=0;$jcount<count($query1);$jcount++) { 
			   $i=$jcount+1;
				 ?>
			<div class="dragDropSmallBox"  data-qusId="<?php echo $i; ?>"  id="q<?php echo $i; ?>"><?php echo $query1[$jcount]['mqus']  ?></div>
			<div class="destinationBox"></div>
		<?php  } ?>
		</div>
		<div id="answerDiv">
		<?php  $selQry2="select mans_id,mans from ".MANS."  where mqus_id=? /* Param: $start */ and  stat='A'  ";
			   $query2=showDBData( $conn, $selQry2 );
			   for($kcount=0;$kcount<count($query2);$kcount++) { 
			   $k=$kcount+1;
				 ?>
			<div class="dragDropSmallBox" data-ansId="<?php echo $query2[$kcount]['mans_id']; ?>" id="a<?php echo $query2[$kcount]['mans_id']; ?>"><?php echo $query2[$kcount]['mans']; ?></div>
		<?php  } ?>
		</div>
	</div>
	<div id="dragContent"></div>
	<table width="100%">
	<tr>
													
													<td height="23"  align="right"><?php if($next<3){ ?>
													<a href="javascript:;" class="nextQuestion"><img src="images/next.jpg" height="50"  width="100" /></a><br />
													<span style="color:#FF6600; font-size:16px; font-family:Arial, Helvetica, sans-serif;"><em>Next Question</em></span><?php  }else{ ?><a href="javascript:;" class="lastqus">Submit & Close</a><?php } ?> </td>
													
													
												</tr>
	</table>										
	</form>
	</div>
</div>
<script src="//code.jquery.com/jquery-1.11.2.min.js"></script>
<script>
$(function(){
	$('.nextQuestion').click(function(){
		var questionId = $('#hdnqusval').val();                               
		var answerArray = [];
		$("#questionDiv .destinationBox").each(function(){
			answerArray.push( $(this).find('.dragDropSmallBox').attr('data-ansId') );
		});
		var questionArray = [];
		$("#questionDiv .dragDropSmallBox").each(function(){
			questionArray.push( $(this).attr('data-qusId') );
		});
		console.log(answerArray);
		$.ajax({
		  method: "POST",
		  url: "abc.php",
		  data: { qusId: questionId, ansId: answerArray ,qus: questionArray}
		})
	   .done(function( msg ) {
	   		if( msg==1 ){
	   			location.href = 'dragdrop.php?editIdVal=<?php echo $next;?>'; 
			}else{  
				alert('drag and drop your answer');
			}
			/*$.ajax({
			  method: "POST",
			  url: "dragdrop.php",
			  data: { editIdVal: msg }
			})
		   .done(function( msg ) {
			 console.log( msg );
		   });*/
	   });
	});


	$('.lastqus').click(function(){
		var questionId = $('#hdnqusval').val();
		var answerArray = [];
		var time=$('#hdnqusval1').val();;
		$("#questionDiv .destinationBox").each(function(){
			answerArray.push( $(this).find('.dragDropSmallBox').attr('data-ansId') );
		});
		var questionArray = [];
		$("#questionDiv .dragDropSmallBox").each(function(){
			questionArray.push( $(this).attr('data-qusId') );
		});
		var testid=2;
		console.log(answerArray);
		$.ajax({
		  method: "POST",
		  url: "abc1.php",
		  data: { qusId: questionId, ansId: answerArray ,qus: questionArray,test_id:testid,time:time}
		})
	   .done(function( msg ) {
	   		if( msg ==1){
				location.href = 'userpage.php';  
			}else{  
				alert(msg);
			}
			/*$.ajax({
			  method: "POST",
			  url: "dragdrop.php",
			  data: { editIdVal: msg }
			})
		   .done(function( msg ) {
			 console.log( msg );
		   });*/
	   });
	});
	
		$(window).on("navigate", function (event, data) {
		  var direction = data.state.direction;
		  if (direction == 'back') {
			location.href = 'dragdrop.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']);?>'; 
		  }
		  if (direction == 'forward') {
			location.href = 'dragdrop.php?editIdVal=<?php echo h(\$_REQUEST['editIdVal']);?>'; 
		  }
		});	
		
});
</script>
</body>
</html>
