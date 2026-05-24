<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Competency</title>
<link rel="icon" type="image/ico" href="images/favicon.ico">
<script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/ui.js"></script>
<style>
body{
	background: #e9e9e9;
}
.header{
	width:100%;
	border-style: solid;
    border-width: 5px;
	border-color:white;
	height:15%;
}
.body{
	width:100%;
}
.leftside{
	width:30%;
	float:left;
}
.rightside{
	width:70%;
	float:left;
}
.leftbody{
	width:70%;
	border-style: solid;
    border-width: 5px;
	border-color:white;
	margin-left:10%;
	margin-right:20%;
}
.left-page{
	width:100%;
	border-style: solid;
    border-width: 5px;
	border-color:white;
	margin-left:10%;
	margin-right:20%;
}
</style>
<script>
	$(function(){
	
	$(".sbutton").on('click',function(e){
		var value=$(".sbutton").val();
		if(value=="Start Test"){
			alert('are you ready');	
			window.location="newindex.html";
		}else{
			alert('You already finished');	
		}
		
	});
	
	});
</script>
</head>

<body>
    <div class="maindiv">
    	<header>
            <div class="header">Vijayakumar</div>
        </header>
        <div class="body">
        	<div class="leftside">Vijayakumar</div>
            <div class="rightside">
            	<div class="lefthead">
                </div>
                <div class="leftbody">
                <?php for($i=0;$i<6;$i++){  ?>
                <div class="left-page">
                    <div style="width:70%;float:left">
                        <h5><?php echo "xyz";?></h5>
                    </div>
                    <div  style="width:30%;float:left">
                        <input type="button" value="Start Test" class="sbutton" style="height:20px; width:100px; background-color:#2C90CD; border-color:#2C90CD; color:#FFFFFF; font-weight:bold; cursor:pointer;margin-bottom:1%" />
                    </div>
    
              </div>
                <?php }?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>