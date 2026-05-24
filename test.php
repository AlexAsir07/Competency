<?php


ini_set('max_execution_time',6000);

include "includes/common.php";
$conn=estDBConnForcontinentalwhosone();


$selQry="select  shptyp_id,shptyp_name from   cmworking.dbo.cpt_shiptype_detail  where rnk_id='8'  ";
$query=showDBData( $conn, $selQry );

$selQry1="select  fnc_id,fnc_name from   cmworking.dbo.cpt_function_detail  where shptyp_id='36'  ";
$query1=showDBData( $conn, $selQry1 );


$selQry2="select  area_id,area_name from   cmworking.dbo.cpt_area_detail  where fnc_id='36'  ";
$query2=showDBData( $conn, $selQry2 );



?>


<!DOCTYPE html>
<html>
<head>
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <title>Table</title>
    <style>
       body{
           margin: 0;
           padding: 0;
           font-family: arial;
       }
       ul,ol{
           list-style-type: none;
       }
        .wrapper{
            width: 90%;
            margin: 0 auto;
            background-color: #ececec;
            overflow: hidden;
        }
        .radio-btn{
            float: left;
            overflow: hidden;
            margin: 10px 0;
        }
        .sel-btn{
            float: right;
            margin: 10px ;
        }
        .radio-btn input{
            margin: 10px;
        }
        .fun-check{
            clear: both;
        }
        .che-sec{
            float: left;
            padding: 10px 20px;
        }
        .ok-area,.ok-only{
            clear: both;
            margin: 10px;
        }
    </style>
</head>
<body>
	 <div class="sec-radio">
		<div>Ship Type: </div>
        <div class="radio-btn">
			<?php for($icount=0;$icount<count($query);$icount++) { ?>
            <input type="radio" value="<?php echo attr($query[$icount]['shptyp_id']); ?>" name="check1" id="<?php echo "rd".$query[$icount]['shptyp_id']; ?>"><label for="<?php echo "rd".$query[$icount]['shptyp_id']; ?>"><?php echo $query[$icount]['shptyp_name']; ?></label>
			<?php }?>
        </div>
    </div>
	<div class="ok-area">
		<button id="submit" >Ok</button>
	</div>
	<div class="chked1" >
		<div class="fun-check">
		<div>Functions: </div>
			<div class="che-sec">
			<?php for($jcount=0;$jcount<count($query1);$jcount++) { ?>
				<input type="checkbox" class="chkone" name="checked" value="<?php echo attr($query1[$jcount]['fnc_id']); ?>"  id="<?php echo "chk1".$query1[$jcount]['fnc_id']; ?>"><label for="<?php echo "chk1".$query1[$jcount]['fnc_id']; ?>"><?php echo $query1[$jcount]['fnc_name']; ?></label>
			<?php }?>	
			</div>
			<div class="ok-area">
				<button id="sub1">Ok</button>
				<button>Area</button>
			</div>
		</div>
	</div>
	<div class="chked2" >
		<div class="fun-sel-ok">
		<div>Area: </div>
			<?php for($kcount=0;$kcount<count($query2);$kcount++) { ?>
				<input type="checkbox" class="chktwo" name="checked1" value="<?php echo attr($query2[$kcount]['area_id']); ?>"  id="<?php echo "chk2".$query2[$kcount]['area_id']; ?>"><label for="<?php echo "chk2".$query2[$kcount]['area_id']; ?>"><?php echo $query2[$kcount]['area_name']; ?></label>
			<?php }?>	
			<div class="ok-only">
				<button id="sub2">Ok</button>
	
			</div>
		</div>
	</div>
<script>
	

$(function(){

	$("#submit").click(function(){		
        alert($('input[name=check1]:checked').val());
	});
$('#sub1').click(function() {
    var sel = $('.chkone:checked').map(function(_, el) {
        return $(el).val();
    }).get();
    
    alert(sel);
});

$('#sub2').click(function() {
    var sel = $('.chktwo:checked').map(function(_, el) {
        return $(el).val();
    }).get();
    
    alert(sel);
});
	
	
});

</script>	
</body>
</html>