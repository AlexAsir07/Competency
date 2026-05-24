<?php

include "demo/includes/dbconnection.php";
$conn=estDBConnForcontinentalwhoswho();
$json = array();
$selQry="SELECT distinct
    qus_id
FROM Competency.dbo.cpt_questions_bank t1";
$query=sqlsrv_query( $conn, $selQry );
while($row=sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC))
	$json[]=$row;
$jsonv=json_encode($json);



?>
<!DOCTYPE html>
<html>
<head>
    <title>Test</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: arial;
            background: #e4e4e4;
        }
        .wrapper{
            width: 90%;
            margin: 0 auto;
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
            height: 200px;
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
            margin: 10px 50px;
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
            height: 100%;
            left:0;
            top:0;
            background-color: rgba(0, 0, 0, 0.7);
        }
        .imgWrapper{
            display: none;
            margin:0 auto;
            width:300px;
            height: 300px;
            margin-top:100px;
        }
        .imgWrapper img{
            width:100%;
        }
    </style>

    <script type="text/javascript" src="js/jquery.min.js"></script>
</head>
<body>
<div class="wrapper">
    <div class="content">
        <h3>1. The hydraulic oil returns to the hydraulic tank in a ........................................................................... .</h3>
       <div class="options">
          <ul>
              <li><input type="radio" name="options" id="option1"><label for="option1">Open circuit</label></li>
              <li> <input type="radio" name="options" id="option2"><label for="option2">Closed circuit</label></li>
              <li> <input type="radio" name="options" id="option3"><label for="option3">Neither (a) or (b).</label></li>
              <li> <input type="radio" name="options" id="option4"><label for="option4">Both (a) and (b).</label></li>
          </ul>
       </div>
        <div class="picture">
            <div class="img">
                <img src="images/author.png" width="200" height="202" class="triggerImgPopup">
            </div>
        </div>
    </div>
    <div class="footer">
        <div class="time"></div>
        <div class="next">Next</div>
    </div>
</div>
<div class="popupWrapper">
    <div class="imgWrapper">
        <img class="" src="images/author.png">
    </div>
</div>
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
		setTimeout( examOver, 10000);
	}
	function examOver(){
		alert('Test Over');
	}
	
	var QuestionJSON =<?php echo $jsonv; ?> ;
	var questionNum = 0;
	$(function(){
		
		startExam();
		
		$('.triggerImgPopup').click(function(){
		   $('.popupWrapper').show().find('.imgWrapper').show();
		});
		
		$('.imgWrapper').click(function(){
			$('.popupWrapper').hide().find('.imgWrapper').hide();
		});
		
		$('.footer .next').click(function(){
			questionNum++;
			alert(QuestionJSON);
			if( QuestionJSON.question.length == questionNum ){
				examOver();
				questionNum = 0;
			}
			$('.content h3').text( QuestionJSON.question[questionNum] );
			for( var i = 0; i < $('.options>ul>li label').length; i++){
				$('.options>ul>li label').eq(i).text(QuestionJSON.option[questionNum][i]);	
			};
		});
	});
</script>
</body>
</html>