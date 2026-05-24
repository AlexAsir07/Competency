<?php  

//index.php
error_reporting(0);
include "includes/common.php";
include "includes/enc.php";
include "includes/crpyt.php";
$conn=estDBConnForcontinentalwhoswho();
if($_SESSION["SESS_ADMIN_ID"]=="" ){?><script>window.location="index.php";</script><?php }

$selQry6="select * from ".DEBRIEFTEAM." where stat=1 ";
$query6=showDBData( $conn, $selQry6 );


?>  
<!DOCTYPE html>  
<html>  
    <head>  
        <title>Debrief Report</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-1.12.4.js"></script> 
    </head>  
    <body> 
        <br /><br />
        <div class="container">  
            <h3 align="center">Debrief Report</h3>  
            <br />  
            
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-md-9">
                            <h3 class="panel-title">Data</h3>
                        </div>
                        <div class="col-md-3">
                            <select name="year" class="form-control" id="year">
                                <option value="">Select </option>
                            <?php  
														  for($vdcount=0;$vdcount<count($query6);$vdcount++){   ?>                                            <option value="<?php echo attr($query6[$vdcount]['id']); ?>" <?php if($query6[$vdcount]['id']==$_REQUEST['year'] ){?> selected="selected" <?php }?> ><?php echo $query6[$vdcount]['name']; ?></option>                                            <?php    } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div id="chart_area" style="width: 1000px; height: 620px;"></div>
                </div>
            </div>
        </div>  
    </body>  
</html>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
google.charts.load('current', {packages: ['corechart', 'bar']});
google.charts.setOnLoadCallback();

function load_monthwise_data(year, title)
{
    var temp_title = title + ' '+year+'';
    $.ajax({
        url:"chart_data.php",
        method:"POST",
        data:{year:year},
        dataType:"JSON",
        success:function(data)
        {
            drawMonthwiseChart(data, temp_title);
        }
    });
}

function drawMonthwiseChart(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Welfare Team');
    data.addColumn('number', 'Count');
    $.each(jsonData, function(i, jsonData){
        var month = jsonData.welfare;
        var profit = jsonData.count;
        data.addRows([[month, profit]]);
    });
    var options = {
        title:chart_main_title,
        hAxis: {
            title: "Welfare Team"
        },
        vAxis: {
            title: 'Count'
        }
    };

    var chart = new google.visualization.ColumnChart(document.getElementById('chart_area'));
    chart.draw(data, options);
}

</script>

<script>
    
$(document).ready(function(){

    $('#year').change(function(){
        var year = $(this).val();
        if(year != '')
        {
            load_monthwise_data(year, 'Welfare Team ');
        }
    });

});

</script>